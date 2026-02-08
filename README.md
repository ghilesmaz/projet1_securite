# Formulaire d'identification sécurisé

***Description***

Projet réalisé dans le cadre du cours de **Sécurité des systèmes d'informations** - Session 1 - 2025/2026  
**Université Paris 8** - **Professeur : Christophe Villeneuve**

Application web de connexion sécurisée avec système de gestion des utilisateurs. Ce projet implémente un formulaire d'authentification avec hachage des mots de passe et protection contre les vulnérabilités de sécurité courantes.

---

## Informations techniques

### Technologies utilisées
- **PHP** (langage backend)
- **HTML5** (structure des pages)
- **CSS3** (design et animations)
- **JSON** (stockage des données utilisateurs)

### Framework / CMS
Aucun framework utilisé - Développement en **PHP natif**.

### Base de données
- **Type** : Fichier JSON (`users.json`)
- **Format** : NoSQL (stockage clé-valeur)
- **Aucune base de données SQL** n'est utilisée

---

## Structure du projet

'''
projet1/
│
├── index.php          #page de connexion principale
├── register.php       #page d'inscription (création de compte)
├── style.css          #feuille de styles CSS 
├── logo.png           #logo du projet 
├── users.json         #base de données des utilisateurs (JSON)
└── README.md          #documentation du projet (ce fichier)
'''

---

## Installation

### Prérequis
- **Serveur web** avec PHP 8.0 ou supérieur
  - XAMPP (Windows/Mac/Linux)
  - WAMP (Windows)

- **Navigateur web**  Chrome ou Firefox

### Étapes d'installation

1. **Télécharger ou cloner le projet**
   '''bash
   git clone https://github.com/ghilesmaz/projet1_securite.git
   '''
   Ou télécharger les fichiers manuellement depuis GitHub.

2. **Placer les fichiers dans le répertoire du serveur web**
   - **WAMP** : `C:\wamp64\www\Projet1\`

3. **Vérifier les permissions du fichier JSON**
   Le fichier `users.json` doit avoir les permissions de **lecture et écriture**.
   
   Sur Linux/Mac :
   '''bash
   chmod 666 users.json
   '''

4. **Démarrer le serveur web**
   - Lancer WAMP
   - Démarrer Apache

5. **Accéder à l'application**
   Ouvrir le navigateur et aller sur :
   '''
   http://localhost/projet1_securite/index.php

   '''

---

## Utilisation

### Page de connexion (`index.php`)

La page principale permet aux utilisateurs de se connecter avec leurs identifiants.

#### Éléments du formulaire :
- *** Logo** : Logo de sécurité en haut du formulaire
- *** Champ "Identifiant"** : Saisie du nom d'utilisateur
- *** Champ "Mot de passe"** : Saisie sécurisée du mot de passe (masqué)
- *** Bouton "Reset"** : Remise à zéro de tous les champs du formulaire
- *** Bouton "Valider"** : Soumission du formulaire et vérification des identifiants
- *** Bouton "Ajout compte"** : Redirection vers la page d'inscription

#### Messages retournés :
- **"Vous êtes connecté"** (vert) : Connexion réussie
- **"Erreur. Recommencez"** (rouge) : Identifiant et/ou mdps incorrects

---

### Page d'inscription (`register.php`)

Permet de créer un nouveau compte utilisateur dans le système.

#### Éléments du formulaire :
- *** Logo** : Logo de sécurité en haut du formulaire
- *** Champ "Nouvel identifiant"** : Création d'un nom d'utilisateur unique
- *** Champ "Mot de passe"** : Définition du mot de passe (sera haché automatiquement)
- *** Bouton "Créer"** : Enregistrement du nouveau compte
- *** Bouton "Retour"** : Retour à la page de connexion

#### Messages retournés :
- **"Compte créé avec succès"** (vert) : Inscription réussie
- **"Identifiant déjà existant"** (rouge) : Le nom d'utilisateur est déjà pris

---

## Mesures de sécurité implémentées

### 1. **Hachage des mots de passe**
- Utilisation de la fonction PHP `password_hash()` avec l'algorithme `PASSWORD_DEFAULT`
- Algorithme **bcrypt** avec génération automatique d'un **salt**
- Les mots de passe ne sont **JAMAIS stockés en clair** dans la base de données

'''php
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);
'''

### 2. **Vérification sécurisée des mots de passe**
- Utilisation de `password_verify()` pour comparer les mots de passe
- Protection contre les **attaques par timing** (timing attacks)

'''php
if (password_verify($password, $hashedPassword)) {
    //connexion autorisée
}
'''

### 3. **Validation des données**
- Attribut HTML `required` sur tous les champs obligatoires
- Vérification côté serveur de l'existence des données POST
- Validation de l'unicité des identifiants lors de l'inscription

### 4. **Politique de mot de passe forte**

- Explication des 3 règles (8 caractères, majuscule, caractère spécial)
- Exemples de code PHP avec regex

### 5. **Limitation des tentatives de connexion**

- Explication complète du système (5 tentatives max, blocage 30s)
- Exemple de code PHP avec sessions
- Scénario détaillé d'une attaque bloquée
- Description du comportement pendant le blocage

### 6. **Ajout de l'affichage des tentatives restantes**

- La limitation des tentatives de connexion
- La politique de mots de passe forte 
---

### 7. **Pour se connecter**
- Se rendre directement à la page register.php avec le lien : 
http://localhost/Projet1/index.php ""pour créer un nouveau compte""
- Ou bien se connecter avec un compte déjà existant : 
**Identifiant** : securite
**Mot de passe** : Securite@1



### Les fonctionnalités supplémentaires qu'on peut rajouter :
- **Récupération de mot de passe** par email
- **Gestion des rôles et permissions** (admin, utilisateur, etc.)
- **Expiration des sessions**
- **Déconnexion automatique** après inactivité

---


## Auteur

**Ghiles MAZARI**  
Master 1 Informatique & Big Data - Université Paris 8  
Année - 2025/2026  
Cours : **Théorie de l'information appliquée à la sécurité des systèmes**  
Professeur : **Christophe Villeneuve**

---



## Contact

Pour toute question ou problème concernant ce projet :
- **Email** : ghilesmazari76@gmail.com
- **GitHub** : ghilesmaz

