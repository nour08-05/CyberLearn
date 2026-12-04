## Ce que fait cette PR

## Comment tester

1.

## Checklist sécurité

- [ ] Formulaires et suppressions protégés par un jeton CSRF
- [ ] Aucune donnée utilisateur affichée avec `|raw`
- [ ] Requêtes Doctrine paramétrées
- [ ] Accès contrôlé (rôle ou Voter) sur les nouvelles routes
- [ ] Uploads validés (type, taille) et stockés hors de `public/`
- [ ] Migration incluse si une entité change
