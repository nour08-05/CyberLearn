# CyberLearn

Plateforme web **Symfony 6.4 LTS** de formation en cybersécurité : cours avec **réservation de sessions**, **défis CTF** (format Jeopardy) avec flags hachés, indices payants, badges, équipes, classement en direct et **back-office** complet avec statistiques.

Projet du module *Développement des applications sécurisées* (équipe de 3).

> Démarrage rapide sous XAMPP : voir **[docs/GUIDE_XAMPP.md](docs/GUIDE_XAMPP.md)**.

## Fonctionnalités

**Côté apprenant**
- Inscription / connexion (mots de passe hachés, 5 essais max. / 15 min, « se souvenir de moi »)
- Catalogue de cours filtrable instantanément ; réservation d'une session (places limitées, **liste d'attente**, annulation jusqu'à 24 h avant)
- Support PDF téléchargeable **uniquement** avec une réservation confirmée
- 15 défis CTF réellement solvables (Web, Crypto, Forensics, Réseau, Stéganographie) avec fichiers à analyser
- Soumission de flag sans rechargement (résultat instantané, confettis, *first blood* +10 %), 5 essais / minute
- Indices payants, progression automatique des cours, 10 badges attribués automatiquement
- Équipes avec code d'invitation (capitaine, exclusion, régénération du code)
- Classement individuel / équipes mis à jour en direct, tableau de bord personnel (radar de compétences)

**Côté administrateur** (`/admin`)
- CRUD : catégories, cours, sessions, défis (+ indices), badges, équipes
- **Uploads** : supports PDF, fichiers de défis, images de badges (stockés hors du dossier public)
- Gestion des réservations (filtres, changement de statut, export CSV), des soumissions (invalidation), des utilisateurs (blocage, rôle)
- Statistiques (Chart.js) : inscriptions / réservations par semaine, taux de réussite par catégorie, utilisation des indices, défis les plus / moins résolus
- **Journal d'audit** en lecture seule des actions sensibles

## Sécurité

| Menace | Protection | Où dans le code |
|---|---|---|
| XSS | Auto-échappement Twig, Markdown converti puis nettoyé (`html_input: escape` + HtmlSanitizer), **CSP stricte** avec nonce (NelmioSecurityBundle), JS qui n'utilise que `textContent` | `src/Twig/AppExtension.php`, `config/packages/nelmio_security.yaml`, `assets/controllers/flag_controller.js` |
| Injection SQL | Doctrine ORM / QueryBuilder et DBAL avec paramètres liés uniquement | `src/Repository/*`, `src/Service/StatsService.php` |
| CSRF | Jeton sur chaque formulaire, chaque suppression et chaque action POST ; déconnexion protégée | templates, `isCsrfTokenValid()` dans les contrôleurs |
| IDOR / contrôle d'accès | `access_control`, `#[IsGranted]`, Voters `CourseVoter`, `EnrollmentVoter`, `TeamVoter` | `src/Security/Voter/` |
| Brute force | `login_throttling` + RateLimiter (flags, inscriptions) | `config/packages/security.yaml`, `rate_limiter.yaml` |
| Fuite des flags | HMAC-SHA256 avec clé secrète (`FLAG_PEPPER`), comparaison `hash_equals`, tentatives jamais stockées en clair | `src/Service/FlagHasher.php` |
| Upload malveillant | Type MIME réel + extension + taille, nom aléatoire, stockage dans `var/uploads/`, servi avec `nosniff` + `attachment` | `src/Form/Admin/*`, `src/Service/FileUploader.php` |
| Injection CSV | Cellules commençant par `= + - @` neutralisées à l'export | `EnrollmentAdminController::export()` |
| Comptes | Mot de passe ≥ 12 caractères + vérification des fuites connues, comptes bloquables (`UserChecker`) | `RegistrationFormType`, `src/Security/UserChecker.php` |
| Traçabilité | Journal d'audit (connexions admin, échecs de connexion, CRUD, blocages, flags réinitialisés) | `src/Service/AuditLogger.php` |

## Stack

- PHP **8.1+**, Symfony **6.4 LTS**, Doctrine ORM 3, MariaDB / MySQL (XAMPP)
- Twig, Bootstrap 5, Stimulus + Turbo (Symfony UX), Chart.js (UX Chart.js), AssetMapper — **aucun CDN** (fonctionne hors ligne, compatible CSP)

## Modèle de données (13 entités)

`User`, `Category`, `Course`, `CourseSession`, `Enrollment` (la réservation), `Challenge`, `Hint`, `HintUnlock`, `Submission`, `Badge`, `UserBadge`, `Team`, `AuditLog`.

## Commandes utiles

```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate -n
php bin/console doctrine:fixtures:load -n      # données de démo
php bin/phpunit                                 # tests
php bin/console make:migration                  # après modification d'une entité
```

## Branches Git

`main` (stable) ← `develop` (intégration) ← `feature/<sujet>`. Voir [CONTRIBUTING.md](CONTRIBUTING.md).

## Équipe

| Membre | Domaine |
|---|---|
| Membre 1 | Authentification, sécurité, utilisateurs, équipes, classement, audit, déploiement |
| Membre 2 | Catégories, cours, sessions, réservations, progression, upload des supports |
| Membre 3 | Défis, indices, soumissions, badges, statistiques admin |
