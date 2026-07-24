# TODO - Permissions Comptable / Citerne / Bénéfices

- [ ] Modifier `routes/web.php` pour retirer le rôle `comptable` de l’accès aux pages `citernes` (CRUD + show).
- [ ] Modifier `routes/web.php` pour retirer le rôle `comptable` de l’action `citernes/{citerne}/approvisionner`.
- [ ] Ajouter un garde-fou dans `app/Http/Controllers/CiterneController.php` (si comptable tente d’accéder malgré tout → 403).
- [ ] Modifier `app/Http/Controllers/ApprovisionnementController.php` pour bloquer le flux “approvisionnement de citerne” pour le rôle `comptable` :
  - [ ] empêche `create()`/formulaire si `citerne_id` est présent
  - [ ] empêche `store()` si `$isApproCiterne`
  - [ ] empêche `valider()` si approvisionnement concerne une citerne
  - [ ] empêche `update()`/`rejeter()` si approvisionnement concerne une citerne (au minimum valider+update)
- [ ] Tester manuellement :
  - [ ] rôle comptable : accès URLs `citernes/*` → refus
  - [ ] rôle comptable : URL `citernes/{id}/approvisionner` → refus
  - [ ] rôle comptable : création + validation approvisionnement avec `citerne_id` → refus
  - [ ] rôle gérant/admin : fonctionne toujours
