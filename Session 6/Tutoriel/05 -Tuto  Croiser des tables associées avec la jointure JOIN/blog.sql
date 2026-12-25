USE blog_n1;

SELECT article.titre, categorie.libelle, categorie.couleur
FROM article
JOIN categorie ON article.categorie_id = categorie.id;


SELECT a.*, c.libelle AS categorie_libelle, c.couleur AS categorie_couleur
FROM article a
JOIN categorie c ON a.categorie_id = c.id;


SELECT a.*, c.libelle AS categorie_libelle, c.couleur AS categorie_couleur
FROM article a
JOIN categorie c ON a.categorie_id = c.id
ORDER BY a.date_creation DESC
LIMIT 6;