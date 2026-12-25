CREATE DATABASE  bibliotheque;
USE  bibliotheque;
CREATE TABLE categories(
    id INT auto_increment PRIMARY KEY ,
    nom varchar(50) NOT NULL,
    description varchar (150)
    );
    
create table livres (
    id INT auto_increment PRIMARY KEY ,
    titre varchar (100) not null,
    auteur varchar (100) not null,
    annee_publication int ,
    prix decimal(6,2),
    disponible boolean,
    categorie_id int,
    foreign key (categorie_id) references categories(id)
    );
    
insert into categories (nom,description) values
('Informatique','Livres sur la programmation'),
('Roman','Romans et littérature'),
('Science','Livres Scientifique');

insert into livres (titre,auteur,annee_publication,prix,disponible,categorie_id) values
('PHP pour débutants','Jean Martin',2022,120,1,1),
('Apprendre SQL','Sara Ali',2023,150,1,1),
('Le Petit Prince','Antoine de Saint-Exupéry',1943,80,1,1),
('Les Misérables','Victor Hugo',1862,100,0,2),
('L’univers','Marc Dupont',2021,200,1,3),
('javaScript moderne','Paul Bernard',2024,180,0,1),
('La science du vivant','Nadia Karim',2020,130,1,3);

select * from livres;

select titre,auteur from livres;

select * from livres 
where prix > 120 ;

select * from livres 
where disponible = true;

select * from livres
where annee_publication >2020;

select * from livres
where prix between 100 and 180;

select * from livres
where titre like'%javaScript%';

select * from livres 
order by prix desc
limit 3;

select count(*) as nbLivres
from livres;

use bibliotheque;


SELECT AVG(prix) AS prix_moyen
FROM livres;

select max(prix) as prixMax
from livres;


select categorie_id , max(prix) as prixMax
from livres
group by categorie_id;

select count(*) as nb_disponible
from livres
where disponible = 1;

select categorie_id , count(*) as nbLivres
from livres 
group by categorie_id
having count(*) > 2 ;








    
