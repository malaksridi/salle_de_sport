# Projet Symfony 7 — Gestion d'une salle de sport (Malak Sridi)

À déposer **par-dessus** le squelette du prof `sf7_projet_etudiant` (mêmes chemins : `src/`, `templates/`, `config/`).

## Contenu
| Module | Table | Fonctions |
|---|---|---|
| Authentification (bonus) | `user` | inscription (mot de passe haché), login, logout, rôles `ROLE_ADMIN` / `ROLE_USER` |
| Abonnements | `abonnement` | CRUD, types mensuel / trimestriel / annuel, prix, durée |
| Adhérents | `adherent` | CRUD, photo (champ image `string`), recherche par nom + filtre par type d'abonnement, fiche détaillée |
| Coachs | `coach` | CRUD, spécialité, photo, recherche |
| Séances | `seance` | CRUD, coach, salle, date, nombre de places, recherche par texte / jour |
| Inscriptions | `reservation` | CRUD, adhérent ↔ séance |

**Ajout personnel (« haja zeyda »)** : tableau de bord (statistiques, remplissage des prochaines séances, abonnements qui expirent sous 7 jours) et règles métier : inscription refusée si la séance est complète, si l'abonnement est expiré, ou si l'adhérent est déjà inscrit.

Le CRUD est écrit à la main : **`make:crud` n'a pas été utilisé** (consigne du prof).

## Installation (Laragon)
1. Extraire `sf7_projet_etudiant`, copier le contenu de ce zip dessus (accepter le remplacement de `base.html.twig`, `HomeController.php`, `security.yaml`, `csrf.yaml`, `twig.yaml`, `services.yaml`).
2. Copier `.env.local.example` en `.env.local`, vérifier `serverVersion` (`SELECT VERSION();` dans phpMyAdmin).
3. `php composer.phar install` (le dossier `vendor/` n'est pas dans l'archive du prof).
4. `php bin/console doctrine:database:create`
5. `php bin/console doctrine:schema:update --force`
6. `php -S localhost:8000 -t public`
7. Ouvrir `http://localhost:8000/registration` : **le premier compte créé est administrateur** (CRUD complet), les suivants sont en lecture seule.

Promouvoir un compte : `UPDATE user SET roles = '["ROLE_ADMIN"]' WHERE email = '...';`

## Remarques
- Les routes du squelette (`/inscription`, `/voir/{code}`, …) restent présentes mais sont maintenant derrière la connexion.
- `csrf.yaml` repasse aux jetons CSRF classiques (session) pour que login et formulaires marchent sans JavaScript.
