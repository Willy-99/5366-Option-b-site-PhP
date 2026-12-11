USE tomtroc;

INSERT INTO users (pseudo, email, password_hash) VALUES
    ('CamilleClubLit', 'camille@example.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.'),
    ('Alexlecture', 'alexlecture@example.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.'),
    ('Hugo1990_12', 'hugo1990@example.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.'),
    ('Juju1432', 'juju1432@example.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.'),
    ('Christiane75014', 'christiane75014@example.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.'),
    ('Hamzalecture', 'hamzalecture@example.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.'),
    ('Lou&Ben50', 'louben50@example.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.'),
    ('Lolobzh', 'lolobzh@example.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.'),
    ('Sas634', 'sas634@example.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.'),
    ('ML95', 'ml95@example.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.'),
    ('Verogo33', 'verogo33@example.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.'),
    ('AnnikaBrahms', 'annikabrahms@example.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.'),
    ('Victoirefabr912', 'victoirefabr912@example.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.'),
    ('Lotrfanclub67', 'lotrfanclub67@example.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.')
ON DUPLICATE KEY UPDATE pseudo = VALUES(pseudo);

UPDATE users SET avatar_path = 'public/images/avatar_04.jpg' WHERE pseudo = 'CamilleClubLit';
UPDATE users SET avatar_path = 'public/images/avatar_05.jpg' WHERE pseudo = 'Hugo1990_12';
UPDATE users SET avatar_path = 'public/images/avatar_06.jpeg' WHERE pseudo = 'Juju1432';

-- Convertit les quatre anciens livres de démonstration vers les livres de la maquette.
UPDATE books SET title = 'Esther', author = 'Alabaster'
WHERE title = 'Les heures tranquilles' AND author = 'Élise Moreau';

UPDATE books SET title = 'The Kinfolk Table', author = 'Nathan Williams'
WHERE title = 'Là où l’on revient' AND author = 'Noé Bernard';

UPDATE books SET title = 'Wabi Sabi', author = 'Beth Kempton'
WHERE title = 'La couleur du silence' AND author = 'Mila Perrin';

UPDATE books SET title = 'Milk & honey', author = 'Rupi Kaur'
WHERE title = 'Un été à soi' AND author = 'Louis Arnaud';

-- Les lignes ci-dessous servent à mettre à jour ou insérer les livres sans doublons.
DROP TEMPORARY TABLE IF EXISTS sample_books;
CREATE TEMPORARY TABLE sample_books (
    owner_email VARCHAR(190) NOT NULL,
    title VARCHAR(180) NOT NULL,
    author VARCHAR(160) NOT NULL,
    genre VARCHAR(80) NOT NULL,
    description TEXT NULL,
    image_path VARCHAR(255) NULL,
    cover_color VARCHAR(24) NOT NULL,
    sort_order SMALLINT UNSIGNED NOT NULL
);

INSERT INTO sample_books (owner_email, title, author, genre, description, image_path, cover_color, sort_order) VALUES
    ('camille@example.test', 'Esther', 'Alabaster', 'Photographie', NULL, 'public/images/Esther.jpg', 'sage', 0),
    ('alexlecture@example.test', 'The Kinfolk Table', 'Nathan Williams', 'Cuisine', NULL, 'public/images/frosty-ilze-tfYL1j1jKNo-unsplash 1.png', 'terracotta', 1),
    ('alexlecture@example.test', 'Wabi Sabi', 'Beth Kempton', 'Bien-être', NULL, 'public/images/wabi_sabi.png', 'blue', 2),
    ('hugo1990@example.test', 'Milk & honey', 'Rupi Kaur', 'Poésie', NULL, 'public/images/milkhoneybook.jpg', 'yellow', 3),
    ('juju1432@example.test', 'Delight!', 'Justin Rossow', 'Non renseigné', NULL, 'public/images/Delight!.jpg', 'sage', 4),
    ('christiane75014@example.test', 'Milwaukee Mission', 'Elder Cooper Low', 'Non renseigné', NULL, 'public/images/milwaukee mission.jpg', 'sage', 5),
    ('hamzalecture@example.test', 'Minimalist Graphics', 'Julia Schonlau', 'Non renseigné', NULL, 'public/images/minimalist graphics.jpeg', 'sage', 6),
    ('hugo1990@example.test', 'Hygge', 'Meik Wiking', 'Non renseigné', NULL, 'public/images/hygge.jpeg', 'sage', 7),
    ('louben50@example.test', 'Innovation', 'Matt Ridley', 'Non renseigné', NULL, 'public/images/Innovation.jpeg', 'sage', 8),
    ('lolobzh@example.test', 'Psalms', 'Alabaster', 'Non renseigné', NULL, 'public/images/Psalms.jpeg', 'sage', 9),
    ('sas634@example.test', 'Thinking, Fast & Slow', 'Daniel Kahneman', 'Non renseigné', NULL, 'public/images/Thinking Fast and Slow.jpeg', 'sage', 10),
    ('ml95@example.test', 'A Book Full Of Hope', 'Rupi Kaur', 'Non renseigné', NULL, 'public/images/A Bool Full Of Hope.jpeg', 'sage', 11),
    ('verogo33@example.test', 'The Subtle Art Of Not Giving A F*ck', 'Mark Manson', 'Non renseigné', NULL, 'public/images/The Subtle Art Of Not Giving A F_ck.jpeg', 'sage', 12),
    ('annikabrahms@example.test', 'Narnia', 'C.S Lewis', 'Non renseigné', NULL, 'public/images/Narnia.jpeg', 'sage', 13),
    ('victoirefabr912@example.test', 'Company Of One', 'Paul Jarvis', 'Non renseigné', NULL, 'public/images/Company Of One.jpeg', 'sage', 14),
    ('lotrfanclub67@example.test', 'The Two Towers', 'J.R.R Tolkien', 'Non renseigné', NULL, 'public/images/The Two Towers.jpeg', 'sage', 15);

UPDATE books AS book
INNER JOIN sample_books AS sample
    ON sample.title = book.title
   AND sample.author = book.author
INNER JOIN users AS owner ON owner.email = sample.owner_email
SET book.owner_id = owner.id,
    book.genre = sample.genre,
    book.description = sample.description,
    book.image_path = sample.image_path,
    book.cover_color = sample.cover_color,
    book.is_available = 1,
    book.status = 'available',
    book.created_at = NOW() - INTERVAL sample.sort_order MINUTE;

INSERT INTO books (owner_id, title, author, genre, description, image_path, cover_color, is_available, created_at)
SELECT
    owner.id,
    sample.title,
    sample.author,
    sample.genre,
    sample.description,
    sample.image_path,
    sample.cover_color,
    1,
    NOW() - INTERVAL sample.sort_order MINUTE
FROM sample_books AS sample
INNER JOIN users AS owner ON owner.email = sample.owner_email
WHERE NOT EXISTS (
    SELECT 1
    FROM books AS existing_book
    WHERE existing_book.title = sample.title
      AND existing_book.author = sample.author
);

-- Description complète du livre The Kinfolk Table.
UPDATE books
SET description = CONCAT(
        'J''ai récemment plongé dans les pages de ''The Kinfolk Table'' et j''ai été enchanté par cette œuvre captivante. Ce livre va bien au-delà d''une simple collection de recettes ; il célèbre l''art de partager des moments authentiques autour de la table.',
        CHAR(10), CHAR(10),
        'Les photographies magnifiques et le ton chaleureux captivent dès le départ, transportant le lecteur dans un voyage à travers des recettes et des histoires qui mettent en avant la beauté de la simplicité et de la convivialité.',
        CHAR(10), CHAR(10),
        'Chaque page est une invitation à ralentir, à savourer et à créer des souvenirs durables avec les êtres chers.',
        CHAR(10), CHAR(10),
        '''The Kinfolk Table'' incarne parfaitement l''esprit de la cuisine et de la camaraderie, et il est certain que ce livre trouvera une place spéciale dans le cœur de tout amoureux de la cuisine et des rencontres inspirantes.'
    )
WHERE title = 'The Kinfolk Table'
  AND author = 'Nathan Williams';

DROP TEMPORARY TABLE sample_books;
