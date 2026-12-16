use blog_n1;
insert into auteur values (1,'Ali', 'Madani', 'author.jpg');

INSERT INTO utilisateur (id, nom, prenom, email, mot_de_passe) VALUES
(1,'Admin', 'Super', 'admin@blog.local', '$2y$10$e3MG7k/3i2t');

INSERT INTO categorie (libelle, couleur) VALUES
('Développement', 'bleu'),
('UI / UX', 'rose'),
('Management', 'vert');

INSERT INTO article (titre, contenu, image, date_creation, categorie_id, auteur_id) VALUES
('Le métier de développeur et ses principales missions', 'Le développeur crée des applications...', 'article-example.png', '2026-02-14 10:00:00', 1, 1),
('Design UI/UX : Les bases pour commencer', 'L’expérience utilisateur est primordiale...', 'article-example.png', '2026-02-15 14:30:00', 2, 1);

select * from categorie;
select id , titre , contenu from article;