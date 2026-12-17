<?php
declare(strict_types=1);

/** MODEL: all database queries for the "claims" table. */
final class ClaimModel
{
    public function __construct(private PDO $db)
    {
    }

    /** Save a claim request. Returns false if the item is no longer open. */
    public function create(int $itemId, array $claim): bool
    {
        // A transaction keeps the check and the insert together.
        $this->db->beginTransaction();
        try {
            $item = $this->db->prepare('SELECT status FROM items WHERE id = :id FOR UPDATE');
            $item->execute(['id' => $itemId]);
            if ($item->fetchColumn() !== 'Open') {
                $this->db->rollBack();
                return false;
            }

            $statement = $this->db->prepare(
                'INSERT INTO claims (item_id, claimant_name, contact_info, verification_notes, proof_image)
                 VALUES (:item_id, :claimant_name, :contact_info, :verification_notes, :proof_image)'
            );
            $statement->execute($claim + ['item_id' => $itemId]);
            $this->db->commit();
            return true;
        } catch (Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack(); // undo everything if something failed
            }
            throw $exception;
        }
    }

    public function find(int $id): ?array
    {
        $statement = $this->db->prepare('SELECT * FROM claims WHERE id = :id');
        $statement->execute(['id' => $id]);
        return $statement->fetch() ?: null;
    }

    /** File names of the proof photos that belong to one item's claims. */
    public function proofFilesForItem(int $itemId): array
    {
        $statement = $this->db->prepare(
            'SELECT proof_image FROM claims WHERE item_id = :id AND proof_image IS NOT NULL'
        );
        $statement->execute(['id' => $itemId]);
        return $statement->fetchAll(PDO::FETCH_COLUMN);
    }

    /** Claims still waiting for a staff decision, oldest first. */
    public function pending(): array
    {
        return $this->db->query(
            "SELECT c.*, i.item_name, i.report_type, i.location_text
             FROM claims c
             JOIN items i ON i.id = c.item_id
             WHERE c.claim_status = 'Pending'
             ORDER BY c.created_at ASC, c.id ASC"
        )->fetchAll();
    }

    public function pendingCount(): int
    {
        return (int) $this->db->query(
            "SELECT COUNT(*) FROM claims WHERE claim_status = 'Pending'"
        )->fetchColumn();
    }

    /** The latest 20 claims that were already approved or declined. */
    public function history(): array
    {
        return $this->db->query(
            "SELECT c.*, i.item_name
             FROM claims c
             JOIN items i ON i.id = c.item_id
             WHERE c.claim_status <> 'Pending'
             ORDER BY c.created_at DESC, c.id DESC
             LIMIT 20"
        )->fetchAll();
    }

    /**
     * Approve one claim. All three changes happen together or not at all:
     * other claims for the item are declined, the item is marked Claimed,
     * and this claim is marked Approved.
     */
    public function approve(int $claimId): bool
    {
        $this->db->beginTransaction();
        try {
            $find = $this->db->prepare(
                "SELECT c.item_id
                 FROM claims c
                 JOIN items i ON i.id = c.item_id
                 WHERE c.id = :id AND c.claim_status = 'Pending' AND i.status = 'Open'
                 FOR UPDATE"
            );
            $find->execute(['id' => $claimId]);
            $itemId = $find->fetchColumn();
            if ($itemId === false) {
                $this->db->rollBack();
                return false;
            }

            $this->db->prepare(
                "UPDATE claims SET claim_status = 'Rejected'
                 WHERE item_id = :item_id AND claim_status = 'Pending'"
            )->execute(['item_id' => $itemId]);

            $this->db->prepare("UPDATE items SET status = 'Claimed' WHERE id = :id")
                ->execute(['id' => $itemId]);

            $this->db->prepare(
                "UPDATE claims SET claim_status = 'Approved', date_claimed = :today WHERE id = :id"
            )->execute(['today' => date('Y-m-d'), 'id' => $claimId]);

            $this->db->commit();
            return true;
        } catch (Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack(); // undo everything if something failed
            }
            throw $exception;
        }
    }

    public function reject(int $claimId): bool
    {
        $statement = $this->db->prepare(
            "UPDATE claims SET claim_status = 'Rejected' WHERE id = :id AND claim_status = 'Pending'"
        );
        $statement->execute(['id' => $claimId]);
        return $statement->rowCount() > 0;
    }
}
