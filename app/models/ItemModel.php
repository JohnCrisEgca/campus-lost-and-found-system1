<?php
declare(strict_types=1);

final class ItemModel
{
    public function __construct(private PDO $db)
    {
    }

    public function search(array $filters = [], int $limit = 9, int $offset = 0): array
    {
        [$where, $params] = $this->filterSql($filters);
        // $limit and $offset are typed ints, so they are safe to place in the SQL directly.
        $statement = $this->db->prepare(
            "SELECT id, item_name, report_type, category, location_text, date_reported,
                    description, status, created_at
             FROM items {$where}
             ORDER BY (status = 'Open') DESC, date_reported DESC, id DESC
             LIMIT {$limit} OFFSET {$offset}"
        );
        $statement->execute($params);
        return $statement->fetchAll();
    }

    public function countSearch(array $filters = []): int
    {
        [$where, $params] = $this->filterSql($filters);
        $statement = $this->db->prepare("SELECT COUNT(*) FROM items {$where}");
        $statement->execute($params);
        return (int) $statement->fetchColumn();
    }

    private function filterSql(array $filters): array
    {
        $query = $filters['q'] ?? '';
        $type = $filters['type'] ?? '';
        $category = $filters['category'] ?? '';
        $status = $filters['status'] ?? '';
        $sql = 'WHERE 1 = 1';
        $params = [];

        if ($query !== '') {
            $sql .= ' AND (item_name LIKE :item_query OR location_text LIKE :location_query OR description LIKE :description_query)';
            $params['item_query'] = '%' . $query . '%';
            $params['location_query'] = '%' . $query . '%';
            $params['description_query'] = '%' . $query . '%';
        }
        if (in_array($type, ['Lost', 'Found'], true)) {
            $sql .= ' AND report_type = :type';
            $params['type'] = $type;
        }
        if ($category !== '' && in_array($category, self::categories(), true)) {
            $sql .= ' AND category = :category';
            $params['category'] = $category;
        }
        if (in_array($status, ['Open', 'Claimed'], true)) {
            $sql .= ' AND status = :status';
            $params['status'] = $status;
        }

        return [$sql, $params];
    }

    public function stats(): array
    {
        $row = $this->db->query(
            "SELECT COUNT(*) AS total,
                    SUM(status = 'Open') AS open,
                    SUM(report_type = 'Found' AND status = 'Open') AS found
             FROM items"
        )->fetch();

        return [
            'total' => (int) ($row['total'] ?? 0),
            'open' => (int) ($row['open'] ?? 0),
            'found' => (int) ($row['found'] ?? 0),
        ];
    }

    public function create(array $item): int
    {
        $statement = $this->db->prepare(
            'INSERT INTO items (item_name, report_type, category, location_text, date_reported, description)
             VALUES (:item_name, :report_type, :category, :location_text, :date_reported, :description)'
        );
        $statement->execute($item);
        return (int) $this->db->lastInsertId();
    }

    public function find(int $id): ?array
    {
        $statement = $this->db->prepare('SELECT * FROM items WHERE id = :id');
        $statement->execute(['id' => $id]);
        $item = $statement->fetch();
        return $item ?: null;
    }

    public function allItems(): array
    {
        return $this->db->query(
            'SELECT id, item_name, report_type, category, location_text, date_reported, status
             FROM items ORDER BY created_at DESC, id DESC'
        )->fetchAll();
    }

    public function update(int $id, array $item): void
    {
        $statement = $this->db->prepare(
            'UPDATE items
             SET item_name = :item_name, report_type = :report_type, category = :category,
                 location_text = :location_text, date_reported = :date_reported, description = :description
             WHERE id = :id'
        );
        $statement->execute($item + ['id' => $id]);
    }

    public function delete(int $id): bool
    {
        $statement = $this->db->prepare('DELETE FROM items WHERE id = :id');
        $statement->execute(['id' => $id]);
        return $statement->rowCount() > 0;
    }

    public function requestClaim(int $itemId, array $claim): bool
    {
        $this->db->beginTransaction();
        try {
            $lock = $this->db->prepare("SELECT status FROM items WHERE id = :id FOR UPDATE");
            $lock->execute(['id' => $itemId]);
            if ($lock->fetchColumn() !== 'Open') {
                $this->db->rollBack();
                return false;
            }

            $statement = $this->db->prepare(
                'INSERT INTO claims (item_id, claimant_name, contact_info, verification_notes, claim_status)
                 VALUES (:item_id, :claimant_name, :contact_info, :verification_notes, \'Pending\')'
            );
            $statement->execute([
                'item_id' => $itemId,
                'claimant_name' => $claim['claimant_name'],
                'contact_info' => $claim['contact_info'],
                'verification_notes' => $claim['verification_notes'],
            ]);
            $this->db->commit();
            return true;
        } catch (Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $exception;
        }
    }

    public function pendingClaims(): array
    {
        return $this->db->query(
            "SELECT c.id, c.claimant_name, c.contact_info, c.verification_notes, c.created_at,
                    i.item_name, i.report_type, i.location_text
             FROM claims c
             JOIN items i ON i.id = c.item_id
             WHERE c.claim_status = 'Pending'
             ORDER BY c.created_at ASC"
        )->fetchAll();
    }

    public function reviewedClaims(int $limit = 20): array
    {
        return $this->db->query(
            "SELECT c.claimant_name, c.contact_info, c.claim_status, c.date_claimed, c.created_at,
                    i.item_name
             FROM claims c
             JOIN items i ON i.id = c.item_id
             WHERE c.claim_status <> 'Pending'
             ORDER BY c.created_at DESC, c.id DESC
             LIMIT {$limit}"
        )->fetchAll();
    }

    public function reviewClaim(int $claimId, string $decision): bool
    {
        if (!in_array($decision, ['Approved', 'Rejected'], true)) {
            return false;
        }

        $this->db->beginTransaction();
        try {
            $statement = $this->db->prepare(
                "SELECT item_id FROM claims WHERE id = :id AND claim_status = 'Pending' FOR UPDATE"
            );
            $statement->execute(['id' => $claimId]);
            $itemId = $statement->fetchColumn();
            if ($itemId === false) {
                $this->db->rollBack();
                return false;
            }

            if ($decision === 'Approved') {
                $item = $this->db->prepare("SELECT status FROM items WHERE id = :id FOR UPDATE");
                $item->execute(['id' => $itemId]);
                if ($item->fetchColumn() !== 'Open') {
                    $this->db->rollBack();
                    return false;
                }

                $this->db->prepare(
                    "UPDATE claims SET claim_status = 'Rejected' WHERE item_id = :item_id AND claim_status = 'Pending'"
                )->execute(['item_id' => $itemId]);
                $this->db->prepare(
                    "UPDATE items SET status = 'Claimed' WHERE id = :id"
                )->execute(['id' => $itemId]);
                $this->db->prepare(
                    "UPDATE claims SET claim_status = 'Approved', date_claimed = :claimed WHERE id = :id"
                )->execute(['claimed' => date('Y-m-d'), 'id' => $claimId]);
            } else {
                $this->db->prepare(
                    "UPDATE claims SET claim_status = 'Rejected' WHERE id = :id"
                )->execute(['id' => $claimId]);
            }

            $this->db->commit();
            return true;
        } catch (Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $exception;
        }
    }

    public static function categories(): array
    {
        return ['Electronics', 'Bags & wallets', 'Clothing', 'Books & stationery', 'Keys & ID cards', 'Other'];
    }
}
