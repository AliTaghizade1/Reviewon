-- MySQL/MariaDB only. Select the target database before running this file.
-- Safe to rerun; columns and index are added only when missing.
SET @database_name = DATABASE();

SET @migration_sql = IF(
    (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
     WHERE TABLE_SCHEMA = @database_name AND TABLE_NAME = 'users' AND COLUMN_NAME = 'name') = 0,
    'ALTER TABLE `users` ADD COLUMN `name` VARCHAR(255) DEFAULT NULL',
    'DO 0'
);
PREPARE migration_statement FROM @migration_sql;
EXECUTE migration_statement;
DEALLOCATE PREPARE migration_statement;

SET @migration_sql = IF(
    (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
     WHERE TABLE_SCHEMA = @database_name AND TABLE_NAME = 'comments' AND COLUMN_NAME = 'offset_x') = 0,
    'ALTER TABLE `comments` ADD COLUMN `offset_x` INT NOT NULL DEFAULT 0',
    'DO 0'
);
PREPARE migration_statement FROM @migration_sql;
EXECUTE migration_statement;
DEALLOCATE PREPARE migration_statement;

SET @migration_sql = IF(
    (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
     WHERE TABLE_SCHEMA = @database_name AND TABLE_NAME = 'comments' AND COLUMN_NAME = 'offset_y') = 0,
    'ALTER TABLE `comments` ADD COLUMN `offset_y` INT NOT NULL DEFAULT 0',
    'DO 0'
);
PREPARE migration_statement FROM @migration_sql;
EXECUTE migration_statement;
DEALLOCATE PREPARE migration_statement;

SET @migration_sql = IF(
    (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
     WHERE TABLE_SCHEMA = @database_name AND TABLE_NAME = 'comments' AND COLUMN_NAME = 'parent_comment_id') = 0,
    'ALTER TABLE `comments` ADD COLUMN `parent_comment_id` CHAR(36) DEFAULT NULL',
    'DO 0'
);
PREPARE migration_statement FROM @migration_sql;
EXECUTE migration_statement;
DEALLOCATE PREPARE migration_statement;

SET @migration_sql = IF(
    (SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS
     WHERE TABLE_SCHEMA = @database_name AND TABLE_NAME = 'comments'
       AND INDEX_NAME = 'idx_comments_parent_comment_id') = 0,
    'CREATE INDEX `idx_comments_parent_comment_id` ON `comments` (`parent_comment_id`)',
    'DO 0'
);
PREPARE migration_statement FROM @migration_sql;
EXECUTE migration_statement;
DEALLOCATE PREPARE migration_statement;
