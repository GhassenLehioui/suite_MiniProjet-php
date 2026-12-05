# Nexora — Mini-projet (suite) : programmation côté serveur avec PHP

Suite du mini-projet JavaScript : la landing page Nexora est désormais générée par **PHP** et branchée sur une base **MySQL** via **PDO**. Le thème visuel et les modules JavaScript existants sont conservés.

## Les onze exercices

| # | Thème | Mise en œuvre | Fichiers |
|---|-------|---------------|----------|
| 1 | Affichage et variables | `echo`/`<?= ?>`, échappement `e()`, année et salutation dynamiques | `index.php`, `includes/functions.php` |
| 2 | Tableaux | Services, équipe, statistiques et témoignages dans des tableaux associatifs parcourus avec `foreach` | `data/*.php`, `index.php` |
| 3 | Structures de contrôle | `if/elseif/else` (salutation), `switch` (statut d'ouverture), `foreach`, conditions d'affichage | `includes/functions.php`, `index.php` |
| 4 | Fichiers externes | `require`/`include`, configuration externe, journal `storage/messages.log` (`file_put_contents`) | `config/`, `includes/`, `actions/contact.php` |
| 5 | Formulaires — contact | Méthode POST, validation et nettoyage côté serveur, valeurs conservées, motif Post/Redirect/Get | `actions/contact.php`, `includes/functions.php` |
| 6 | Formulaires — newsletter | Second formulaire, `filter_var`, e-mail unique | `actions/newsletter.php` |
| 7 | Cookies — préférences | Thème clair/sombre et fenêtre CTA mémorisés via `setcookie()` | `actions/preferences.php`, `js/modules/theme.js`, `js/modules/modal.js` |
| 8 | Cookies — visites | Compteur de visites, dernière visite, dernier sujet choisi | `index.php`, `actions/contact.php` |
| 9 | Sessions — flash et CSRF | Messages flash, anciennes valeurs, erreurs, jeton CSRF, délai anti-spam | `includes/bootstrap.php`, `includes/functions.php` |
| 10 | Sessions — administration | Connexion (`password_verify`, `session_regenerate_id`), page protégée, déconnexion | `admin/login.php`, `admin/logout.php` |
| 11 | PDO / MySQL | Connexion PDO, requêtes préparées, insertion, filtre, pagination, mise à jour, suppression | `config/database.php`, `sql/schema.sql`, `admin/index.php` |

> Le découpage en onze exercices est une proposition qui couvre les quatre thèmes demandés (formulaires, cookies, sessions, PDO/MySQL). Si votre énoncé en impose un autre, ces fichiers s'adaptent facilement.

## Installation (XAMPP / WAMP / Laragon)

1. Copier le dossier dans `htdocs` (ou `www`), par exemple `htdocs/suite_MiniProjet`.
2. Démarrer **Apache** et **MySQL**.
3. Dans phpMyAdmin, importer `sql/schema.sql` (crée la base `nexora`, les tables et le compte administrateur).
4. Vérifier les identifiants MySQL dans `config/config.php` (par défaut `root` sans mot de passe).
5. Ouvrir <http://localhost/suite_MiniProjet/>.

Sans XAMPP, le serveur intégré de PHP suffit : `php -S localhost:8000` dans le dossier du projet (extensions `pdo_mysql` et `mbstring` activées).

**Administration** : `/admin/` — identifiant `admin`, mot de passe `admin123` (compte de démonstration, à changer).

## Arborescence

```
suite_MiniProjet-main/
├── index.php
├── style.css
├── .htaccess
├── actions/
│   ├── contact.php          # formulaire de contact (POST)
│   ├── newsletter.php       # inscription newsletter
│   └── preferences.php      # cookies thème / CTA (appelé en JS)
├── admin/
│   ├── index.php            # liste, filtre, pagination, suppression
│   ├── login.php
│   └── logout.php
├── config/
│   ├── config.php           # réglages (base, cookies, journal)
│   └── database.php         # fonction db() : connexion PDO
├── data/                    # tableaux : services, équipe, témoignages, statistiques, sujets
├── includes/                # bootstrap (session), fonctions, header, footer
├── sql/schema.sql           # base MySQL
├── storage/                 # journal messages.log (accès web interdit)
├── js/                      # main.js + modules (voir ci-dessous)
└── images/
```

## Sécurité mise en place

- requêtes préparées PDO (pas de concaténation SQL) ;
- échappement systématique avec `e()` (`htmlspecialchars`) ;
- jeton CSRF sur tous les formulaires POST ;
- mots de passe hachés (`password_hash` / `password_verify`) ;
- cookies `HttpOnly` et `SameSite=Lax`, régénération de l'identifiant de session à la connexion ;
- fichiers de configuration, de données et de journal protégés (`.htaccess`, `index.php` de blocage).

## Structure générale

- `index.php` : page principale générée côté serveur (remplace `index.html`).
- `style.css` : mise en page responsive, thèmes clair/sombre, animations CSS et styles des composants.
- `js/main.js` : point d'entrée JavaScript chargé par `index.html`.
- `js/modules/` : ensemble des modules spécialisés.
- `images/` : ressources graphiques utilisées par la page.

## Rôle détaillé de chaque fichier JavaScript

### `js/main.js`

`main.js` est le fichier principal qui coordonne le chargement de tous les comportements interactifs.

Ses responsabilités sont :

- importer les fonctions d'initialisation de chaque module ;
- attendre l'événement `DOMContentLoaded` afin que le DOM soit entièrement disponible ;
- lancer `initTheme()` pour appliquer le thème ;
- lancer `initNavigation()` pour gérer le menu et le défilement du header ;
- lancer `initUI()` pour activer les composants généraux de l'interface ;
- lancer `initReveal()` pour les animations d'apparition ;
- lancer `initCounters()` pour les statistiques animées ;
- lancer `initTestimonials()` pour le carrousel ;
- lancer `initContactForm()` pour la validation du formulaire ;
- lancer `initModal()` pour la fenêtre CTA.

Ce fichier ne contient pas la logique détaillée de chaque fonctionnalité : il sert d'orchestrateur entre `index.html` et les modules du dossier `js/modules/`.

### `js/modules/contact-form.js`

Ce module gère entièrement le formulaire de contact.

Ses responsabilités sont :

- obtenir les champs nom, adresse e-mail et message ;
- vérifier que le nom contient entre 2 et 80 caractères ;
- vérifier que l'adresse e-mail respecte un format valide ;
- vérifier que le message contient entre 15 et 1 500 caractères ;
- afficher les erreurs sous les champs concernés ;
- ajouter l'attribut `aria-invalid` pour aider les technologies d'assistance ;
- déplacer le focus vers le premier champ invalide lors de l'envoi ;
- afficher un état de chargement sur le bouton d'envoi ;
- laisser PHP afficher la confirmation ou les erreurs serveur (message flash en session).

La validation navigateur reste en place ; si les champs sont valides, le formulaire est envoyé à `actions/contact.php` (validation PHP + enregistrement PDO).

### `js/modules/counters.js`

Ce module anime les statistiques affichées sur la page.

Les éléments concernés portent l'attribut `data-counter`. Ils peuvent aussi utiliser `data-suffix` pour ajouter un symbole ou une unité, par exemple `%`, `+` ou `K`.

Ses responsabilités sont :

- lire la valeur cible et le suffixe de chaque compteur ;
- observer l'entrée du compteur dans la zone visible ;
- démarrer l'animation uniquement lorsque l'élément devient visible ;
- utiliser une interpolation fluide basée sur `requestAnimationFrame()` ;
- afficher directement la valeur finale lorsque le navigateur prend en compte `prefers-reduced-motion: reduce` ;
- gérer les navigateurs qui ne prennent pas en charge `IntersectionObserver`.

### `js/modules/modal.js`

Ce module gère la fenêtre modale d'appel à l'action.

Ses responsabilités sont :

- afficher automatiquement la fenêtre après environ cinq secondes ;
- empêcher plusieurs affichages simultanés ;
- mémoriser dans un **cookie** (via `actions/preferences.php`) que l'utilisateur a fermé la proposition ;
- fermer la fenêtre lorsque l'utilisateur clique sur son bouton de fermeture ;
- fermer la fenêtre lors d'un clic sur l'arrière-plan ;
- fermer la fenêtre avec la touche Échap ;
- garder le focus dans la fenêtre lorsque celle-ci est ouverte ;
- restaurer le focus sur l'élément actif avant l'ouverture ;
- envoyer vers la section de contact lorsqu'un lien associé est utilisé.

Si `localStorage` n'est pas disponible, le module continue de fonctionner sans mémorisation.

### `js/modules/navigation.js`

Ce module gère le comportement de navigation de l'en-tête.

Ses responsabilités sont :

- ouvrir et fermer le menu responsive ;
- mettre à jour `aria-expanded` et `aria-label` du bouton du menu ;
- ajouter ou retirer les classes nécessaires à l'état ouvert ;
- fermer le menu après le clic sur un lien ;
- fermer le menu avec la touche Échap ;
- ajouter une classe lorsque la page a défilé au-delà de 20 pixels ;
- masquer automatiquement le header lorsqu'on descend dans la page ;
- réafficher le header lorsqu'on remonte ou lorsque le menu mobile est ouvert ;
- utiliser `requestAnimationFrame()` afin de limiter les traitements pendant le défilement.

### `js/modules/preferences.js`

Petit module qui envoie une préférence (`theme`, `cta`) à `actions/preferences.php` avec le jeton CSRF de la session, afin que PHP pose le cookie correspondant.

### `js/modules/reveal.js`

Ce module gère les animations d'apparition des éléments au défilement.

Les éléments qui doivent être animés portent l'attribut `data-reveal`.

Ses responsabilités sont :

- rechercher tous les éléments ayant l'attribut `data-reveal` ;
- observer leur visibilité avec `IntersectionObserver` ;
- ajouter la classe `is-visible` lorsqu'ils entrent dans la zone visible ;
- arrêter l'observation après leur première apparition ;
- afficher immédiatement tous les éléments si l'API `IntersectionObserver` n'est pas disponible.

Le choix des formes d'apparition et les classes CSS sont principalement définis dans `style.css`.

### `js/modules/testimonials.js`

Ce module implémente le carrousel de témoignages.

Ses responsabilités sont :

- lire la liste des témoignages fournie par PHP (`data/testimonials.php`) dans `data-testimonials` ;
- afficher le témoignage actif ;
- gérer les boutons précédent et suivant ;
- maintenir un compteur sous la forme `position / nombre total` ;
- reprendre automatiquement au début ou à la fin lors du changement de témoignage ;
- faire défiler les témoignages toutes les sept secondes ;
- interrompre le défilement automatique au survol ou lorsque le composant reçoit le focus ;
- reprendre le défilement automatique lorsque la souris quitte le composant ;
- prendre en charge les touches Flèche gauche et Flèche droite ;
- prendre en charge les gestes tactiles horizontaux ;
- désactiver le défilement automatique lorsque `prefers-reduced-motion` est activé.

### `js/modules/theme.js`

Ce module gère le thème clair et le thème sombre de la page.

Ses responsabilités sont :

- lire le thème fourni par PHP dans `data-theme` (cookie `nexora_theme`) ;
- utiliser le thème sombre du système lorsque aucune préférence n'est mémorisée ;
- appliquer le thème via `data-theme` sur l'élément `<html>` ;
- mettre à jour la couleur du navigateur avec la balise `<meta name="theme-color">` ;
- mettre à jour `aria-pressed` sur le bouton de changement de thème ;
- basculer entre les thèmes clair et sombre ;
- enregistrer le choix dans un cookie via `savePreference()`.

Si le navigateur bloque `localStorage`, la page utilise simplement le thème disponible sans pouvoir mémoriser le choix.

### `js/modules/ui.js`

Ce module regroupe plusieurs améliorations générales de l'interface.

Il exporte aussi `showToast(message)`, une fonction réutilisable par d'autres modules, notamment `contact-form.js`.

Ses responsabilités sont :

- mettre à jour une barre de progression horizontale selon la position du défilement ;
- afficher le bouton de retour en haut après 600 pixels de défilement ;
- effectuer un retour animé vers le haut de la page ;
- déterminer la section visible et activer le lien correspondant dans la navigation ;
- appliquer l'effet « spotlight » aux cartes à partir de la position du pointeur ;
- afficher les notifications temporaires sous forme de toast ;
- fermer automatiquement le toast après environ trois secondes et demi.

## Comportements accessibles

- navigation au clavier ;
- liens et boutons associés à des attributs ARIA ;
- annonce des erreurs et des changements pertinents ;
- piégeage du focus dans la modale ;
- prise en compte de `prefers-reduced-motion` ;
- lien d'évitement pour accéder directement au contenu ;
- mémorisation des préférences de thème et de fermeture de la modale (cookies).

## Dépendances

- aucune bibliothèque JavaScript externe ;
- modules ES natifs ;
- `IntersectionObserver`, `requestAnimationFrame()` et `matchMedia()` selon les fonctionnalités du navigateur ;
- cookies PHP pour mémoriser le thème et la fermeture de la modale.

Aucun envoi d'e-mail n'est configuré : les messages sont conservés en base MySQL et dans `storage/messages.log`.
