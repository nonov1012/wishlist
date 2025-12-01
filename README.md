# 🎁 Ma Wishlist - Site de Listes de Souhaits

Un site web moderne et élégant pour créer et partager vos listes de souhaits (comme une liste de Noël).

## ✨ Fonctionnalités

- 🔐 Système d'authentification sécurisé (inscription/connexion)
- ➕ Ajout d'éléments à votre liste avec :
  - Nom
  - Description
  - Photo (URL)
  - Prix
  - Lien vers le produit
- ✏️ Modification et suppression d'éléments
- 🔗 Partage de votre liste via un lien unique
- 👀 Visualisation publique des listes sans connexion
- 🎨 Design moderne avec animations fluides
- 📱 Interface responsive (mobile/tablette/desktop)

## 🚀 Installation

### Prérequis

- Serveur web (Apache/Nginx)
- PHP 7.4 ou supérieur
- MySQL 5.7 ou supérieur
- phpMyAdmin (optionnel mais recommandé)

### Étapes d'installation

1. **Cloner ou télécharger le projet** dans votre répertoire web
   ```
   /var/www/html/wishlist/
   ```

2. **Créer la base de données**
   - Ouvrez phpMyAdmin
   - Créez une nouvelle base de données nommée `wishlist_db`
   - Importez le fichier `database.sql` ou exécutez le script SQL qu'il contient

3. **Configurer la connexion à la base de données**
   - Ouvrez le fichier `config.php`
   - Modifiez les paramètres de connexion si nécessaire :
     ```php
     define('DB_HOST', 'localhost');
     define('DB_NAME', 'wishlist_db');
     define('DB_USER', 'votre_utilisateur');
     define('DB_PASS', 'votre_mot_de_passe');
     ```

4. **Accéder au site**
   - Ouvrez votre navigateur
   - Accédez à : `http://localhost/wishlist/` ou votre URL configurée

## 📁 Structure du projet

```
wishlist/
├── index.php           # Page d'accueil (redirection vers auth.php)
├── auth.php            # Page de connexion/inscription
├── dashboard.php       # Tableau de bord personnel
├── view.php            # Visualisation publique d'une liste
├── api.php             # API pour les opérations CRUD
├── logout.php          # Déconnexion
├── config.php          # Configuration et connexion BDD
├── database.sql        # Structure de la base de données
├── style.css           # Styles CSS modernes
├── script.js           # Interactions JavaScript
└── README.md           # Ce fichier
```

## 🎨 Caractéristiques techniques

- **Backend** : PHP avec PDO (requêtes préparées pour la sécurité)
- **Base de données** : MySQL avec charset UTF-8
- **Frontend** : HTML5, CSS3 avec variables CSS, JavaScript ES6+
- **Design** :
  - Thème sombre moderne
  - Dégradés de couleurs
  - Animations fluides
  - Cards avec effets hover
  - Modal responsive
- **Sécurité** :
  - Mots de passe hashés avec `password_hash()`
  - Requêtes préparées contre les injections SQL
  - Protection XSS avec `htmlspecialchars()`
  - Tokens uniques pour le partage de listes

## 🔒 Sécurité

Le site implémente plusieurs mesures de sécurité :
- Hashage des mots de passe avec bcrypt
- Protection contre les injections SQL
- Protection XSS
- Sessions sécurisées
- Tokens de partage uniques et non devinables

## 📱 Utilisation

### Pour créer votre liste :
1. Inscrivez-vous avec un nom d'utilisateur, email et mot de passe
2. Connectez-vous
3. Cliquez sur "+ Ajouter un souhait"
4. Remplissez les champs (tous sont optionnels)
5. Enregistrez

### Pour partager votre liste :
1. Copiez le lien de partage depuis votre dashboard
2. Envoyez-le à vos amis/famille
3. Ils pourront voir votre liste sans se connecter

### Pour modifier un élément :
1. Cliquez sur l'icône ✏️ sur la carte de l'élément
2. Modifiez les informations
3. Enregistrez

### Pour supprimer un élément :
1. Cliquez sur l'icône 🗑️ sur la carte de l'élément
2. Confirmez la suppression

## 🎯 Navigation

- `/` ou `/index.php` → Redirection vers la page d'authentification
- `/auth.php` → Page de connexion/inscription
- `/dashboard.php` → Votre tableau de bord personnel (nécessite connexion)
- `/view.php?token=XXX` → Visualisation publique d'une liste
- `/logout.php` → Déconnexion

## 🌐 Navigateurs supportés

- Chrome/Edge (recommandé)
- Firefox
- Safari
- Opera

## 💡 Conseils

- Les champs sont tous optionnels : vous pouvez ajouter un élément avec juste un nom, juste une photo, ou toute combinaison
- Utilisez des URLs d'images directes pour les photos (finissant par .jpg, .png, etc.)
- Le prix est affiché avec 2 décimales et le symbole €
- Votre lien de partage ne change jamais, vous pouvez le partager une seule fois

## 🐛 Dépannage

**Erreur de connexion à la base de données** :
- Vérifiez que MySQL est démarré
- Vérifiez les identifiants dans `config.php`
- Vérifiez que la base de données `wishlist_db` existe

**Les styles ne s'affichent pas** :
- Vérifiez que `style.css` est dans le même dossier
- Videz le cache de votre navigateur

**Les fonctionnalités JavaScript ne marchent pas** :
- Vérifiez que `script.js` est dans le même dossier
- Ouvrez la console du navigateur pour voir les erreurs

## 📝 Licence

Projet libre d'utilisation et de modification.

## 👨‍💻 Développement

Développé par nonov1012
