# Journal de travail : TD E-commerce FlightPHP, partie 1 (site public)

> Fichier à remplir **pendant** le TD (et non à la fin) et à rendre à la racine du dépôt Git, sous le nom `JOURNAL-DE-TRAVAIL-partie1.md`. La partie 2 aura son propre journal.
> Chaque ligne doit permettre d'identifier **qui** a fait **quoi**, **quand**, avec **quel commit** et **quel prompt**.
> Supprimer les lignes d'exemple (marquées *Exemple*) avant le rendu.

---

## 1. Identification

| Champ | Valeur |
|---|---|
| Promotion / groupe | DSP6 |
| Date du TD | 17/12/2026 |
| Dépôt Git (URL) | https://github.com/nomena69/ecommerce-20261217.git |
| Branche rendue | `main` |
| Dernier commit rendu (hash) | a52e96a
 |
| Lien vers le dépôt public ou accès donné à l'enseignant | https://github.com/nomena69/ecommerce-20261217.git |

### Membres du groupe

| N° | Nom | Prénom | Numéro d'étudiant | E-mail | Identifiant Git (pseudo et e-mail des commits) |
|---|---|---|---|---|---|
| 1 | RAZAFINDRALAMBO | Tafita Helinombana Mahay | 4651  | helinombana@gmail.com | Helinombana |
| 2 | RAJAONSON | Nomena Frédéric | 4866 | nomena.rajaonson7@gmail.com | nomena69 |

> L'identifiant Git doit correspondre aux auteurs des commits (`git config user.name` et `git config user.email`). Chaque membre fait ses propres commits depuis son compte.

---

## 2. Répartition des tâches

Une ligne par étape de la partie 1 (étapes 0 à 3). Le statut prend l'une des valeurs : `à faire`, `en cours`, `terminé`, `non fait`.

| Étape | Tâche | Responsable principal | Aide apportée par | Statut | Commits (hash courts) |
|---|---|---|---|---|---|
| 0 | Installation FlightPHP, layout, header, footer, extraction du CSS (`style.css`), chemins `/assets/images` | E2 | Gemini | Terminé | b23e3f2 |
| 1 | Table `categorie`, menu, bande, vignettes et footer issus de la base | E1 | Gemini | Terminé | f4bc415 |
| 2 | Table `produit`, page `/produits` et filtre par catégorie, nouveautés de l'accueil | E2 | Gemini | Terminé | e46a0cf|
| 3 | Fiche produit dynamique (prix, quantité et total), produits similaires | E1 | Gemini | Partiel | eb937b4 |

---

## 3. Journal chronologique

Une entrée par séance de travail et par personne. Écrire l'entrée au moment du travail.

| Date | Début | Fin | Auteur | Étape | Travail réalisé | Fichiers touchés | Commit(s) | Résultat (OK, partiel, bloqué) |
|---|---|---|---|---|---|---|---|---|
| 17/12/2026 | 9h10 | 10h10  | RAJAONSON Nomena Frédéric | 0 | Création de la structure Flight, séparation des styles, header et footer | home.php, products.php, single-products.php  | b23e3f2  | OK  |
| 17/12/2026 | 9h | 11h | RAZAFINDRALAMBO Tafita Helinombana Mahay | 1 | Categorie realiser et dynamique via la base | categorie.php, home.php, footer.php, header.php, index.php | f4bc415 | ok |
| 17/12/2026 | 11h | 12h | RAJAONSON Nomena Frédéric | 2 | Table `produit`, page `/produits` et filtre par catégorie, nouveautés de l'accueil | products.php , index.php , home.php | e46a0cf | ok |
| 17/12/2026 | 11h | 12h | 	RAZAFINDRALAMBO Tafita Helinombana Mahay | 3 | mettre le singular product fonctionnel et dynamique avec la base et les autres pages |  produit.php, products.php, single-product.php ,index.php | eb937b4 | partiel |

---

## 4. Journal des prompts (usage d'une IA)

Tout prompt envoyé à une IA (ChatGPT, Claude, Copilot, Gemini, etc.) est consigné ici, y compris les questions courtes. Le prompt est copié **tel quel**. Si aucune IA n'a été utilisée, l'écrire clairement : « Aucune IA utilisée ».

Un bloc par prompt. Copier le modèle.

### Prompt n° 1

- **Date et heure :** 9h11
- **Auteur :** RAJAONSON Nomena Frédéric
- **Outil et modèle :** Gemini
- **Étape concernée :** 0
- **Objectif visé :** séparer le css, les header et footer

**Prompt envoyé :**

```text
extrais le css de toute ces pages, de sorte à ce qu'il n y ait que du css propre, mets les dans un fichier style.css situé dans un dossier assets. Aussi il y a des les headers et footers qui se repetent sur chaque page, separe les des pages aussi, mets les dans des fichiers header.html et footer.html qu'on va include sur chaque page
```

**Réponse de l'IA (résumé en 2 à 5 lignes) :**

> il a mis les styles dans un style.css et crée les classes nécessaires dans la balises des pages. Il a crée des pages footer.html et header.html séparé qu'on inclus dans les pages

**Utilisation de la réponse :** `utilisée telle quelle`

- **Modifications faites par l'étudiant et raison :** Aucune
- **Vérification :**  comparaison avec les pages initiales dans le template 
- **Fichier(s) et commit concernés :** index.html, products.html, single-products.html, b23e3f2
- **Explication personnelle :** ya pas vraiment de fonctionnalité mais juste le style a été extraits des pages et les header et footer aussi 

### Prompt n° 2

- **Date et heure :** 9hh30
- **Auteur :** RAJAONSON Nomena Frédéric
- **Outil et modèle :** Gemini
- **Étape concernée :** 0
- **Objectif visé :** adapter les étapes de séparations css, header et footer dans la structure flight

**Prompt envoyé :**

```text
du coup ma structure de fichiers est comme ca en fait, du coup il faudrait que Avec Flight, le header et le footer sont écrits une seule fois puis injectés dans un layout. Arrange les pages , les imports de styles dans layout et fait que ca suive la structure flight
```

**Réponse de l'IA (résumé) :**
il a adapté et changé légerement le contenu de page pour s'adapter à flight, les liens en routes, et injecter les style et header et footer dans layout.php et il a cree la fonction page qui permet de charger les header footer et body sur les pages, et les routes qui mènent aux pages tout en chargent les affichages
> ...

**Utilisation de la réponse :** `utilisée telle quelle`

- **Modifications faites par l'étudiant et raison :** Aucune
- **Vérification :** Tester tous les liens, comparer avec les pages initiales du templates, lire le code
- **Fichier(s) et commit concernés :** index.php, products.php, single-products.php, layout.php, footer.php, header.php, index.php, b23e3f2
- **Explication personnelle :** Le code prépare Flight et la base SQLite, puis crée une petite fonction page() qui récupère le header, le contenu de la page demandée et le footer pour tout mettre dans le layout, pendant que les routes (Flight::route) disent quelle page afficher selon l'URL visitée.


### Prompt n° 3

- **Date et heure :** 9h50
- **Auteur :** RAZAFINDRALAMBO Tafita Helinombana Mahay
- **Outil et modèle :** Gemini
- **Étape concernée :** 1
- **Objectif visé :** utiliser la base de donnees sqlite avec du code php pour rendre les liens et affichage des categories de maniere dynamique a la base
**Prompt envoyé :**

```text
2.3 Séparer header, footer et contenu 

Dans le template, le header et le footer sont recopiés dans chacune des trois pages. Chaque 

page se découpe en trois parties : le header (bandeau d'annonce, logo, menu, bouton Panier), 

le contenu propre à la page et le footer. Avec Flight, le header et le footer sont écrits une seule 

fois puis injectés dans un layout. 

// dans une route 

Flight::render('partials/header', ['categories' => $cats], 'header'); 

Flight::render('partials/footer', [], 'footer'); 

Flight::render('home', [], 'contenu'); 

Flight::render('layout', ['titre' => 'Accueil']); 

  

// app/views/layout.php 

<!DOCTYPE html><html lang="fr"><head> 

  <meta charset="utf-8"><title><?= htmlspecialchars($titre) ?> - Hexashop</title> 

  <!-- copier ici les 3 balises <link> Google Fonts du template --> 

  <link rel="stylesheet" href="/assets/css/style.css"> 

</head> 

<body> 

  <?= $header ?> 

  <?= $contenu ?> 

  <?= $footer ?> 

</body></html> 

Pour éviter de répéter ces 4 lignes dans chaque route, écrire une fonction de rendu commune, 

par exemple page($vue, $donnees). 

 

 

explique moi cette partie
```

**Réponse de l'IA (résumé) :**
Pour eviter de repeter en copier coller le meme bloc de code , et de modifier un par un dans le cas d'une demande de modifiacation , il est preferable de n'avoir qu'un seul fichier que l'on pourrait "inclure dans les autres pages" en gardant le HTML dans un variable recuperable (sans perdre la variable que tu voulais envoyer a la base) pour une meilleur flexibiliter
> ...

**Utilisation de la réponse :** `comprehension de l'utiliter de la fonction page pour mieux comprendre pourquoi je devais ajouter des fonctions en elle et quelle variable elle permettait de recuperer pour pouvoir rendre dynamique les footer `

- **Modifications faites par l'étudiant et raison :** Aucune
- **Vérification :** Tester tous les liens, comparer avec les pages initiales du templates, lire le code
- **Fichier(s) et commit concernés :** categorie.php, home.php, footer.php, header.php, shop.db, style.css, index.php, f4bc415
- **Explication personnelle :** Chaque render envoie une variable aux pages concernees que je n'aurais qu'a boucler dans les pages concercnees . variables qui sont recuperer via la fonction de liste_categorie qui se connecte a la base et fait une requete pour obtenir les donees.

*(ajouter autant de blocs que nécessaire)*

### Récapitulatif des prompts

| N° | Auteur | Étape | Utilisation (telle quelle, modifiée, rejetée) | Commit |
|---|---|---|---|---|
| 1 | E2 | Adaptation des pages en vues Flight (`layout.php`, `header.php`, `footer.php`, fonction `page()`) | utilisée telle quelle | b23e3f2 |
| 2 | E2 | Création des données SQL et des méthodes dans `ProduitModel.php` / `produit.php` (`tous_les_produits`, `produits_par_categorie`, `derniers_produits`) | modifiée (enlevé `bindValue` et adapté les IDs des catégories) |  |
| 3 | E1 | Vérification des liens dans `header.php`, `footer.php` et tests des pages après passage à Flight | utilisée telle quelle |  |

---

## 5. Difficultés rencontrées

| Date | Auteur | Étape | Problème (message d'erreur exact) | Cause trouvée | Solution appliquée | Source utilisée (cours, documentation, IA, camarade) |
|---|---|---|---|---|---|---|
| 2026-12 | E1 | Mise en place du layout et des routes Flight | Certaines pages ou liens ne menaient pas au bon endroit au début | Les anciens liens HTML du template n'étaient pas tous changés en routes Flight | Vérification des liens dans les vues et harmonisation des routes | cours / IA |
| 2026-12 | E2 | Filtrage par catégorie (`/categorie/@id`) | Images cassées (ne s'affichent pas sur les pages de catégories) | Dans la base SQLite le chemin était `assets/images/...` sans `/` devant, donc le navigateur cherchait dans `/categorie/assets/images/...` | Ajout d'une condition PHP pour mettre `/` devant `photo` si elle ne commence pas par `/` | IA |
| 2026-12 | E2 | Retour sur le filtre « Tout » | Erreur / page introuvable en cliquant sur « Tout » | Le lien pointait vers `/produits` alors que la route déclarée dans `index.php` était `/products` | Remplacement du lien par `/products` dans `products.php` | IA |
| 2026-12 | E2 | Redirection vers la fiche d'un produit | Le clic sur un produit dans `home.php` ne charge pas le bon produit | La route `GET /product` n'avait pas de paramètre `@id` ni d'appel à `produit_par_id()` | Ajout du chargement du produit via l'identifiant dans `index.php` | IA |

---

## 6. Contribution et compréhension

### Contribution de chaque membre

Coller ici le résultat de la commande suivante, exécutée à la fin du TD :

```text
git shortlog -sne --all

     8  Helinombana <helinombana@gmail.com>
     6  nomena69 <nomena.rajaonson7@gmail.com>
```
    
| Membre | Nombre de commits | Part estimée du travail (%) | Parties réalisées |
|---|---|---|---|
| E1 | 8 | 55% | Etape 1, 3 |
| E2 | 6 | 45%| Etape 0, 2 |

  ### Questions de compréhension (réponses individuelles, 3 lignes maximum)

  | Question | Réponse de l'étudiant 1 | Réponse de l'étudiant 2 |
|---|---|---|
| Pourquoi les chemins `assets/images/...` du template ont-ils été remplacés par `/assets/images/...` ? | Parce que quand on va sur `/categorie/1`, sans le `/` le navigateur croit que les images sont dans un dossier `/categorie/` et du coup elles s'affichent plus. Avec le `/` au début ça repart toujours de la racine du site. | Sans le slash, dès qu'il y a un sous-chemin dans l'URL comme `/categorie/2`, le navigateur cherche pas au bon endroit. Le `/` force à partir du début du dossier public. |
| Pourquoi les styles écrits en ligne dans les pages du template ont-ils été regroupés dans `style.css` avec des variables CSS ? | Pour pas avoir à répéter le même code CSS partout dans chaque page. Avec un seul fichier et des variables, si on veut changer une couleur ou une taille on change qu'à un seul endroit. | C'est plus propre à lire et plus facile à modifier quand on travaille à deux, au lieu de chercher les styles un peu partout dans les balises HTML. |
| Pourquoi utilise-t-on une requête préparée au lieu de concaténer l'identifiant dans le SQL ? | Pour éviter que quelqu'un tape du SQL bizarre dans l'URL à la place de l'id et casse ou lise notre base de données (les injections SQL). La requête préparée protège ça. | Parce que coller directement l'id dans la chaîne SQL c'est dangereux pour la sécurité. Avec `:id` ou `?`, PDO gère ça proprement et ça évite les piratages. |
| Quelle partie du code a été la plus difficile à écrire, et pourquoi ? | La partie où il faut passer les données de `index.php` vers `home.php` pour les nouveautés par catégorie, parce qu'il y avait une boucle dans une boucle et je me perdais un peu avec les tableaux et les IDs. | Comprendre comment Flight assemble `header`, `footer`, le contenu et `layout` avec la fonction `page()`, et aussi vérifier que les bons chemins et noms de routes correspondent partout. |

  ---

## 7. Auto-évaluation

| Étape | Terminé (oui, partiel, non) | Reste à faire ou limites connues |
|---|---|---|
| 0 | oui | |
| 1 | oui | |
| 2 | oui | |
| 3 | partiel | produit inexistant |

---

## 8. Liste de contrôle avant rendu

- [x] Le dépôt est accessible à l'enseignant (public ou accès accordé)
- [x] Le lien du dépôt et le hash du dernier commit sont renseignés (section 1)
- [x] Tous les membres ont des commits à leur nom
- [ ] Les messages de commit suivent le format `[etape-N] description courte`
- [x] Le fichier `sql/schema.sql` crée la base et insère des données de test (catégories et produits)
- [ ] Le projet démarre avec `composer install` puis `php -S localhost:8000 -t public`
- [x] Les pages d'accueil, de liste et de fiche sont fidèles à `index.html`, `products.html` et `single-product.html` (couleurs, polices, images)
- [ ] Les chemins des images et des feuilles CSS commencent par `/` et les styles sont dans `public/assets/css/`
- [ ] Les sections 2, 3, 4 et 6 sont remplies
- [ ] Chaque prompt IA figure dans la section 4, avec son auteur
- [x] Les lignes d'exemple ont été supprimées
