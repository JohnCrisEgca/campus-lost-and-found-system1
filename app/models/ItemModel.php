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
            'INSERT INTO items (item_name, report_type, category, location_text, date_reported, description,
                                reporter_contact, item_photo)
             VALUES (:item_name, :report_type, :category, :location_text, :date_reported, :description,
                     :reporter_contact, :item_photo)'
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
            "SELECT id, item_name, report_type, category, location_text, date_reported, description,
                    item_photo, status, created_at
             FROM items {$where}
             ORDER BY date_reported DESC, id DESC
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

    /** Public item details exclude reporter contact information. */
    public function findPublic(int $id): ?array
    {
        $statement = $this->db->prepare(
            'SELECT id, item_name, report_type, category, location_text, date_reported,
                    description, item_photo, status, created_at
             FROM items WHERE id = :id'
        );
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

    /** Staff-only aggregate statistics for reports received this month and the leading category. */
    public function staffStats(): array
    {
        $monthStart = date('Y-m-01');
        $nextMonth = (new DateTimeImmutable('first day of next month'))->format('Y-m-d');
        $found = $this->db->prepare(
            "SELECT COUNT(*) FROM items
             WHERE report_type = 'Found' AND date_reported >= :month_start AND date_reported < :next_month"
        );
        $found->execute(['month_start' => $monthStart, 'next_month' => $nextMonth]);
        $topCategory = $this->db->query(
            'SELECT category, COUNT(*) AS report_count
             FROM items GROUP BY category
             ORDER BY report_count DESC, category ASC LIMIT 1'
        )->fetch();

        return [
            'found_this_month' => (int) $found->fetchColumn(),
            'top_category' => $topCategory['category'] ?? null,
            'top_category_count' => (int) ($topCategory['report_count'] ?? 0),
        ];
    }

    // ----- UPDATE -----

    public function update(int $id, array $item): void
    {
        $statement = $this->db->prepare(
            'UPDATE items
             SET item_name = :item_name, report_type = :report_type, category = :category,
                 location_text = :location_text, date_reported = :date_reported, description = :description,
                 reporter_contact = :reporter_contact, item_photo = :item_photo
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
        // The public board only lists open reports. Claimed items leave the board.
        $sql = "WHERE status = 'Open'";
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

        return [$sql, $params];
    }
}
