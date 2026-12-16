create table utilisateur(
id int primary key ,
nom varchar(20) not null ,
prenom varchar (20) not null ,
email varchar (50) not null unique,
mot_de_passe varchar (50) not null );

create table if not exists auteur(
id int auto_increment primary key ,
nom varchar (50) not null ,
prenom varchar (50) not null ,
image_profil varchar(80) );

create table categorie (
id int auto_increment primary key ,
libelle varchar (50) not null ,
couleur varchar (50) default 'blue' );

create table if not exists article (
id int auto_increment primary key ,
titre varchar (100) not null ,
contenu text not null ,
image varchar (255) default null ,
date_creation datetime not null default current_timestamp ,
categorie_id int not null ,
auteur_id int not null ,
CONSTRAINT fk_article_categorie FOREIGN KEY (categorie_id) REFERENCES categorie(id) ON DELETE CASCADE,
CONSTRAINT fk_article_auteur FOREIGN KEY (auteur_id) REFERENCES auteur(id) ON DELETE CASCADE
);






