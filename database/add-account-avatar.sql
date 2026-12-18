-- Run once for an existing database created before profile photos were added.
ALTER TABLE accounts ADD COLUMN avatar_path VARCHAR(255) NOT NULL DEFAULT '';
