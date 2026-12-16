-- Run this ONCE if your database was created before the proof photo feature.
-- New installs do not need it: lost_and_found.sql already has the column.
USE campus_lost_found;

ALTER TABLE claims ADD COLUMN proof_image VARCHAR(80) NULL AFTER verification_notes;
