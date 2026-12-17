CREATE TABLE categorie ( 
id          INTEGER PRIMARY KEY AUTOINCREMENT, 
nom         TEXT NOT NULL, 
description TEXT, 
image       TEXT 
); 

INSERT INTO categorie (nom, description, image) VALUES 
('Femmes',  'Des détails soignés, du jour au soir.','women-01.jpg'), 
('Hommes',  'Des basiques solides et quelques audaces.', 'men-02.jpg'), 
('Enfants', 'Confortable, résistant, prêt pour la récré.','kid-01.jpg'); 

CREATE TABLE produits(
id          INTEGER PRIMARY KEY AUTOINCREMENT,
nom         TEXT NOT NULL,
prix        REAL NOT NULL,
description TEXT ,
photo       TEXT ,
categorie_id INTEGER NOT NULL,
FOREIGN KEY (categorie_id) REFERENCES categorie(id)
);

