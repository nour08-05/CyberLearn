# Lancer CyberLearn avec XAMPP (Windows)

Durée : 10 minutes. Le projet est livré **complet** (dossier `vendor/` inclus) : Composer n'est pas obligatoire pour le lancer.

## 1. Prérequis

- **XAMPP avec PHP 8.1** ou plus. Vérifier dans un terminal (cmd) : `C:\xampp\php\php.exe -v`
- Activer les extensions PHP : ouvrir `C:\xampp\php\php.ini` (bouton *Config* d'Apache > *PHP (php.ini)*) et **retirer le `;`** devant ces lignes si besoin :

```ini
extension=intl
extension=fileinfo
extension=pdo_mysql
extension=mbstring
extension=sodium
extension=zip
extension=gd
```

Puis redémarrer Apache dans le panneau XAMPP.

> Astuce : pour taper `php` au lieu de `C:\xampp\php\php.exe`, ajoutez `C:\xampp\php` à la variable d'environnement **Path** de Windows (puis rouvrez le terminal).

## 2. Copier le projet

Décompresser le zip et placer le dossier `cyberlearn` dans :

```
C:\xampp\htdocs\cyberlearn
```

(le fichier `C:\xampp\htdocs\cyberlearn\public\index.php` doit exister)

## 3. Démarrer XAMPP

Dans le **XAMPP Control Panel** : cliquer **Start** sur **Apache** et sur **MySQL**.

## 4. Créer la base de données

### Méthode A : en ligne de commande (recommandée)

Ouvrir un terminal dans le dossier du projet :

```bat
cd C:\xampp\htdocs\cyberlearn
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate -n
php bin/console doctrine:fixtures:load -n
```

La dernière commande remplit la base avec les données de démo (cours, défis, comptes, équipes) et copie les fichiers des défis dans `var/uploads/`.

### Méthode B : avec phpMyAdmin

1. Ouvrir http://localhost/phpmyadmin
2. **Nouvelle base de données** → nom `cyberlearn`, interclassement `utf8mb4_unicode_ci` → **Créer**
3. Sélectionner la base `cyberlearn` → onglet **Importer** → fichier `database/cyberlearn.sql` → **Exécuter**

Les fichiers des défis sont déjà présents dans `var/uploads/` (livrés dans le zip).

## 5. Ouvrir le site

- Site : **http://localhost/cyberlearn/public/**
- Administration : **http://localhost/cyberlearn/public/admin**

| Compte | E-mail | Mot de passe |
|---|---|---|
| Administrateur | `admin@cyberlearn.local` | `Admin@CyberLearn2026` |
| Apprenante | `alice@cyberlearn.local` | `Alice@CyberLearn2026` |
| Autres apprenants | `n3o@etudiant.example`, `z3r0day@etudiant.example`... | `Demo@CyberLearn2026` |

Les solutions des défis (pour la démo) sont dans [`SOLUTIONS_DEMO.md`](SOLUTIONS_DEMO.md).

## 6. Si MySQL a un mot de passe

Par défaut XAMPP utilise `root` sans mot de passe. Sinon, créer un fichier **`.env.local`** à la racine du projet (il n'est jamais envoyé sur Git) :

```ini
DATABASE_URL="mysql://root:VOTRE_MOT_DE_PASSE@127.0.0.1:3306/cyberlearn?serverVersion=10.4.32-MariaDB&charset=utf8mb4"
```

Si votre XAMPP utilise MySQL 8 au lieu de MariaDB, remplacer `serverVersion=10.4.32-MariaDB` par `serverVersion=8.0.32`.

## 7. Option : une adresse propre (http://cyberlearn.local)

1. Dans `C:\xampp\apache\conf\extra\httpd-vhosts.conf`, ajouter :

```apache
<VirtualHost *:80>
    ServerName cyberlearn.local
    DocumentRoot "C:/xampp/htdocs/cyberlearn/public"
    <Directory "C:/xampp/htdocs/cyberlearn/public">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
<VirtualHost *:80>
    ServerName localhost
    DocumentRoot "C:/xampp/htdocs"
</VirtualHost>
```

2. Ouvrir le Bloc-notes **en administrateur** et ajouter à `C:\Windows\System32\drivers\etc\hosts` : `127.0.0.1 cyberlearn.local`
3. Redémarrer Apache → http://cyberlearn.local

## 8. Mode production (pour la démo)

Ajouter dans `.env.local` :

```ini
APP_ENV=prod
APP_DEBUG=0
```

Puis :

```bat
php bin/console asset-map:compile
php bin/console cache:clear
```

Pour revenir en développement : retirer ces deux lignes, **supprimer le dossier `public/assets`**, puis `php bin/console cache:clear`.

## 9. Dépannage

| Problème | Solution |
|---|---|
| L'accueil marche mais les autres pages font 404 | Vérifier que `mod_rewrite` est actif (`httpd.conf` : ligne `LoadModule rewrite_module` sans `#`) et `AllowOverride All` pour `htdocs` |
| `could not find driver` | Activer `extension=pdo_mysql` dans `php.ini` |
| `Access denied for user 'root'` | Mot de passe MySQL : voir l'étape 6 |
| `Unknown database 'cyberlearn'` | Faire l'étape 4 |
| MySQL ne démarre pas (port 3306 occupé) | Arrêter l'autre MySQL installé, ou changer le port dans XAMPP et dans `DATABASE_URL` |
| Page sans style | Vider le cache : `php bin/console cache:clear` ; en dev, supprimer `public/assets` s'il existe |
| Tous les flags sont refusés | `FLAG_PEPPER` a été modifié : relancer `php bin/console doctrine:fixtures:load -n` |
| « Trop de tentatives » | Limite anti brute force : attendre 1 minute (flags) ou 15 minutes (connexion) |

## 10. Travailler à plusieurs (Git)

Voir [`CONTRIBUTING.md`](../CONTRIBUTING.md). Après un `git pull` qui contient de nouvelles entités :

```bat
composer install
php bin/console doctrine:migrations:migrate -n
```
