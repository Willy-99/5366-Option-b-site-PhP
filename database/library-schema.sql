USE tomtroc;

-- Ajoute la colonne seulement si la base existante ne l'a pas encore.
SET @has_book_status = (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'books'
      AND COLUMN_NAME = 'status'
);

SET @add_book_status_sql = IF(
    @has_book_status = 0,
    'ALTER TABLE books ADD COLUMN status VARCHAR(24) NOT NULL DEFAULT ''available'' AFTER is_available',
    'SELECT 1'
);

PREPARE add_book_status_statement FROM @add_book_status_sql;
EXECUTE add_book_status_statement;
DEALLOCATE PREPARE add_book_status_statement;

-- Reprend les anciens booléens pour initialiser le nouveau statut sans écraser
-- les statuts déjà choisis lors d'une nouvelle exécution de ce script.
UPDATE books
SET status = 'unavailable'
WHERE is_available = 0
  AND status = 'available';

SET @has_status_index = (
    SELECT COUNT(*)
    FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'books'
      AND INDEX_NAME = 'idx_books_status_created'
);

SET @add_status_index_sql = IF(
    @has_status_index = 0,
    'CREATE INDEX idx_books_status_created ON books (status, created_at)',
    'SELECT 1'
);

PREPARE add_status_index_statement FROM @add_status_index_sql;
EXECUTE add_status_index_statement;
DEALLOCATE PREPARE add_status_index_statement;
