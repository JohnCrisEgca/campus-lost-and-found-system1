<?php
declare(strict_types=1);

/** MODEL: all database queries for the "items" table. */
final class ItemModel
{
    public const CATEGORIES = [
        'Electronics',
        'Bags & wallets',
        'Clothing',
        'Books & stationery',
        'Keys & ID cards',
        'Other',
    ];

    public function __construct(private PDO $db)
    {
    }

    // ----- CREATE -----

    public function create(array $item): int
    {
        $statement = $this->db->prepare(
            'INSERT INTO items (item_name, report_type, category, location_text, date_reported, description)
             VALUES (:item_name, :report_type, :category, :location_text, :date_reported, :description)'
        );
        $statement->execute($item);
        return (int) $this->db->lastInsertId();
    }

    // ----- READ -----

    /** One page of items that match the search box and filters. */
    public function search(array $filters, int $limit, int $offset): array
    {
        [$where, $params] = $this->filterSql($filters);
        // $limit and $offset are integers, so they are safe to place in the SQL.
        $statement = $this->db->prepare(
            "SELECT * FROM items {$where}
             ORDER BY (status = 'Open') DESC, date_reported DESC, id DESC
             LIMIT {$limit} OFFSET {$offset}"
        );
        $statement->execute($params);
        return $statement->fetchAll();
    }

    public function count(array $filters): int
    {
        [$where, $params] = $this->filterSql($filters);
        $statement = $this->db->prepare("SELECT COUNT(*) FROM items {$where}");
        $statement->execute($params);
        return (int) $statement->fetchColumn();
    }

    public function find(int $id): ?array
    {
        $statement = $this->db->prepare('SELECT * FROM items WHERE id = :id');
        $statement->execute(['id' => $id]);
        return $statement->fetch() ?: null;
    }

    /** Reports that are not claimed yet. Claimed items leave the staff list; their claim stays under Recent decisions. */
    public function unclaimed(): array
    {
        return $this->db->query(
            "SELECT * FROM items WHERE status <> 'Claimed' ORDER BY created_at DESC, id DESC"
        )->fetchAll();
    }

    /** Numbers shown at the top of the home page. */
    public function stats(): array
    {
        $row = $this->db->query(
            "SELECT COUNT(*) AS total_count,
                    SUM(status = 'Open') AS open_count,
                    SUM(status = 'Claimed') AS claimed_count
             FROM items"
        )->fetch();

        return [
            'total' => (int) $row['total_count'],
            'open' => (int) $row['open_count'],
            'claimed' => (int) $row['claimed_count'],
        ];
    }

    // ----- UPDATE -----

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

    // ----- DELETE -----

    /** Claim requests of the item are deleted too (ON DELETE CASCADE). */
    public function delete(int $id): bool
    {
        $statement = $this->db->prepare('DELETE FROM items WHERE id = :id');
        $statement->execute(['id' => $id]);
        return $statement->rowCount() > 0;
    }

    /** Builds the WHERE part of the search. User text is always sent as a parameter. */
    private function filterSql(array $filters): array
    {
        $sql = 'WHERE 1 = 1';
        $params = [];

        if ($filters['q'] !== '') {
            $sql .= ' AND (item_name LIKE :name OR location_text LIKE :location OR description LIKE :details)';
            $params['name'] = $params['location'] = $params['details'] = '%' . $filters['q'] . '%';
        }
        if (in_array($filters['type'], ['Lost', 'Found'], true)) {
            $sql .= ' AND report_type = :type';
            $params['type'] = $filters['type'];
        }
        if (in_array($filters['category'], self::CATEGORIES, true)) {
            $sql .= ' AND category = :category';
            $params['category'] = $filters['category'];
        }
        if (in_array($filters['status'], ['Open', 'Claimed'], true)) {
            $sql .= ' AND status = :status';
            $params['status'] = $filters['status'];
        }

        return [$sql, $params];
    }
}
