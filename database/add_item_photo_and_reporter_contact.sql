-- Run this ONCE if campus_lost_found was created before item photos/contact details.
-- New installations already have both columns in lost_and_found.sql.
USE campus_lost_found;

ALTER TABLE items
    ADD COLUMN item_photo VARCHAR(80) NULL AFTER description,
    ADD COLUMN reporter_contact VARCHAR(100) NOT NULL DEFAULT '' AFTER item_photo;
