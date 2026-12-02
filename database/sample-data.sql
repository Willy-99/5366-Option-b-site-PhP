USE tomtroc;

INSERT INTO users (pseudo, email, password_hash) VALUES
    ('CamilleClubLit', 'camille@example.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.'),
    ('Alexlecture', 'alexlecture@example.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.'),
    ('Hugo1990_12', 'hugo1990@example.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.')
ON DUPLICATE KEY UPDATE pseudo = VALUES(pseudo);

-- Réattribue les livres de démonstration déjà présents et met à jour leurs visuels.
UPDATE books AS book
INNER JOIN users AS owner ON owner.email = 'camille@example.test'
SET book.owner_id = owner.id,
    book.title = 'Esther',
    book.author = 'Alabaster',
    book.genre = 'Photographie',
    book.description = 'Un livre proposé à l’échange par un membre de TomTroc.',
    book.image_path = 'public/images/book-esther-alabaster.png',
    book.cover_color = 'sage',
    book.is_available = 1,
    book.created_at = NOW()
WHERE (book.title = 'Les heures tranquilles' AND book.author = 'Élise Moreau')
   OR (book.title = 'Esther' AND book.author = 'Alabaster');

UPDATE books AS book
INNER JOIN users AS owner ON owner.email = 'alexlecture@example.test'
SET book.owner_id = owner.id,
    book.title = 'The Kinfolk Table',
    book.author = 'Nathan Williams',
    book.genre = 'Cuisine',
    book.image_path = 'public/images/frosty-ilze-tfYL1j1jKNo-unsplash 1.png',
    book.cover_color = 'terracotta',
    book.is_available = 1,
    book.created_at = NOW() - INTERVAL 1 MINUTE
WHERE (book.title = 'Là où l’on revient' AND book.author = 'Noé Bernard')
   OR (book.title = 'The Kinfolk Table' AND book.author = 'Nathan Williams');

UPDATE books AS book
INNER JOIN users AS owner ON owner.email = 'alexlecture@example.test'
SET book.owner_id = owner.id,
    book.title = 'Wabi Sabi',
    book.author = 'Beth Kempton',
    book.genre = 'Bien-être',
    book.description = 'Un livre proposé à l’échange par un membre de TomTroc.',
    book.image_path = 'public/images/book-wabi-sabi.png',
    book.cover_color = 'blue',
    book.is_available = 1,
    book.created_at = NOW() - INTERVAL 2 MINUTE
WHERE (book.title = 'La couleur du silence' AND book.author = 'Mila Perrin')
   OR (book.title = 'Wabi Sabi' AND book.author = 'Beth Kempton');

UPDATE books AS book
INNER JOIN users AS owner ON owner.email = 'hugo1990@example.test'
SET book.owner_id = owner.id,
    book.title = 'Milk & honey',
    book.author = 'Rupi Kaur',
    book.genre = 'Poésie',
    book.description = 'Un livre proposé à l’échange par un membre de TomTroc.',
    book.image_path = 'public/images/book-milk-and-honey.png',
    book.cover_color = 'yellow',
    book.is_available = 1,
    book.created_at = NOW() - INTERVAL 3 MINUTE
WHERE (book.title = 'Un été à soi' AND book.author = 'Louis Arnaud')
   OR (book.title = 'Milk & honey' AND book.author = 'Rupi Kaur');

UPDATE books AS book
INNER JOIN users AS owner ON owner.email = 'hugo1990@example.test'
SET book.owner_id = owner.id,
    book.author = 'Meik Wiking',
    book.genre = 'Bien-être',
    book.is_available = 1
WHERE book.title = 'Hygge';

-- Ajoute les livres manquants sans créer de doublons lors d'une nouvelle importation.
INSERT INTO books (owner_id, title, author, genre, description, image_path, cover_color, is_available, created_at)
SELECT users.id, sample.title, sample.author, sample.genre, sample.description, sample.image_path, sample.cover_color, 1, sample.created_at
FROM users
INNER JOIN (
    SELECT 'camille@example.test' AS email, 'Esther' AS title, 'Alabaster' AS author, 'Photographie' AS genre, 'Un livre proposé à l’échange par un membre de TomTroc.' AS description, 'public/images/book-esther-alabaster.png' AS image_path, 'sage' AS cover_color, NOW() AS created_at
    UNION ALL
    SELECT 'alexlecture@example.test', 'The Kinfolk Table', 'Nathan Williams', 'Cuisine', 'Un livre proposé à l’échange par un membre de TomTroc.', 'public/images/frosty-ilze-tfYL1j1jKNo-unsplash 1.png', 'terracotta', NOW() - INTERVAL 1 MINUTE
    UNION ALL
    SELECT 'alexlecture@example.test', 'Wabi Sabi', 'Beth Kempton', 'Bien-être', 'Un livre proposé à l’échange par un membre de TomTroc.', 'public/images/book-wabi-sabi.png', 'blue', NOW() - INTERVAL 2 MINUTE
    UNION ALL
    SELECT 'hugo1990@example.test', 'Milk & honey', 'Rupi Kaur', 'Poésie', 'Un livre proposé à l’échange par un membre de TomTroc.', 'public/images/book-milk-and-honey.png', 'yellow', NOW() - INTERVAL 3 MINUTE
    UNION ALL
    SELECT 'hugo1990@example.test', 'Hygge', 'Meik Wiking', 'Bien-être', 'Un livre proposé à l’échange par un membre de TomTroc.', NULL, 'sage', NOW() - INTERVAL 4 MINUTE
) AS sample ON sample.email = users.email
WHERE NOT EXISTS (
    SELECT 1
    FROM books AS existing_book
    WHERE existing_book.title = sample.title
      AND existing_book.author = sample.author
);

-- Description complète et image haute définition de la fiche The Kinfolk Table.
UPDATE books
SET description = CONCAT(
        'J''ai récemment plongé dans les pages de ''The Kinfolk Table'' et j''ai été enchanté par cette œuvre captivante. Ce livre va bien au-delà d''une simple collection de recettes ; il célèbre l''art de partager des moments authentiques autour de la table.',
        CHAR(10), CHAR(10),
        'Les photographies magnifiques et le ton chaleureux captivent dès le départ, transportant le lecteur dans un voyage à travers des recettes et des histoires qui mettent en avant la beauté de la simplicité et de la convivialité.',
        CHAR(10), CHAR(10),
        'Chaque page est une invitation à ralentir, à savourer et à créer des souvenirs durables avec les êtres chers.',
        CHAR(10), CHAR(10),
        '''The Kinfolk Table'' incarne parfaitement l''esprit de la cuisine et de la camaraderie, et il est certain que ce livre trouvera une place spéciale dans le cœur de tout amoureux de la cuisine et des rencontres inspirantes.'
    ),
    image_path = 'public/images/frosty-ilze-tfYL1j1jKNo-unsplash 1.png'
WHERE title = 'The Kinfolk Table'
  AND author = 'Nathan Williams';
