-- Optional demo records. Import this AFTER lost_and_found.sql.
-- Import it only once, or the records will be doubled.
USE campus_lost_found;

INSERT INTO items (item_name, report_type, category, location_text, date_reported, description) VALUES
('Blue water bottle', 'Found', 'Other', 'Library, 2nd floor', '2026-12-01', 'Blue bottle with a sticker on the side.'),
('Black backpack', 'Lost', 'Bags & wallets', 'Canteen', '2026-12-02', 'Black backpack with two notebooks inside.'),
('Scientific calculator', 'Found', 'Electronics', 'Room 204', '2026-12-03', 'Gray calculator with initials on the back.'),
('Gray hoodie', 'Found', 'Clothing', 'Gymnasium', '2026-12-04', 'Size medium, left on the bleachers.'),
('Student ID card', 'Lost', 'Keys & ID cards', 'Main gate', '2026-12-05', 'ID card with a green lanyard.'),
('Math textbook', 'Found', 'Books & stationery', 'Study area', '2026-12-07', 'Algebra book with a plastic cover.'),
('Wireless earbuds', 'Lost', 'Electronics', 'Computer laboratory', '2026-12-08', 'White charging case.'),
('House keys', 'Found', 'Keys & ID cards', 'Parking area', '2026-12-09', 'Three keys on a red keychain.'),
('Brown wallet', 'Lost', 'Bags & wallets', 'Registrar office', '2026-12-10', 'Small brown leather wallet.'),
('Umbrella', 'Found', 'Other', 'Guard house', '2026-12-11', 'Dark blue folding umbrella.'),
('Flash drive', 'Lost', 'Electronics', 'Room 301', '2026-12-12', '32GB with a silver cap.'),
('Pencil case', 'Found', 'Books & stationery', 'Room 105', '2026-12-14', 'Pink pencil case with pens.');

-- One waiting claim, so the staff desk has something to show.
INSERT INTO claims (item_id, claimant_name, contact_info, verification_notes)
SELECT id, 'Sample Student', 'student@example.com', 'My initials are written under the bottle.'
FROM items WHERE item_name = 'Blue water bottle' LIMIT 1;
