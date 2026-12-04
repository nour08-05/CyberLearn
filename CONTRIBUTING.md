# Contribuer à CyberLearn

## Une fois, au début

```bash
git config --global user.name  "Prénom Nom"
git config --global user.email "adresse-liée-à-votre-compte-github@exemple.com"
```

L'adresse doit être celle de votre compte GitHub, sinon vos commits ne vous seront pas attribués.

## Pour chaque fonctionnalité

```bash
git checkout develop
git pull origin develop
git checkout -b feature/nom-court        # ex. feature/auth, feature/courses
# ... coder ...
git add .
git commit -m "feat(course): réservation d'une session"
git push -u origin feature/nom-court
```

Puis sur GitHub : **Compare & pull request**, base = `develop`, demander une relecture à un autre membre.

## Format des messages de commit

`type(portée): description`

| Type | Quand |
| --- | --- |
| `feat` | nouvelle fonctionnalité |
| `fix` | correction de bug |
| `sec` | correctif ou durcissement de sécurité |
| `refactor` | réorganisation sans changement de comportement |
| `test` | ajout ou modification de tests |
| `docs` | documentation |
| `chore` | configuration, dépendances |

## Avant d'ouvrir une pull request

```bash
php bin/console lint:twig templates
php bin/console lint:container
php bin/console doctrine:schema:validate
php bin/phpunit
```

## Mettre sa branche à jour avec develop

```bash
git checkout develop && git pull origin develop
git checkout feature/nom-court
git merge develop          # résoudre les conflits éventuels, puis commit
```

## Règles

- Jamais de push direct sur `main` ou `develop`.
- Une migration Doctrine par changement d'entité (`php bin/console make:migration`), commitée avec le code.
- Jamais de `|raw` sur une donnée saisie par un utilisateur.
- Toujours des paramètres dans les requêtes (`setParameter`), jamais de concaténation.
