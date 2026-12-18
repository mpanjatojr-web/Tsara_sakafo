# Journal de travail : ETU1042

> **Exemple fictif**, rempli pour montrer le niveau attendu. Les noms, les numéros et les hash sont inventés.

- **Nom et prénom** : Andrianarimblola Mitaritsoa Mpanjato
- **Numéro d'étudiant** : ETU004692
- **Rôle dans le binôme** : A
- **Dépôt** : https://github.com/mpanjatojr-web/cantine-s3-Andrianarimbola-Rakotoarison.git
- **Binôme** : Rakotoarison Miarizo Celario (4726)

## Journal des tâches

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-21 13:35 | Dépôt public créé, premier commit « Projet de départ » | 3e7a1b0 | Page d'accueil affichée | Miora a cloné le dépôt et lancé la page : elle voit la même liste de 10 réservations |
| 2026-12-21 14:05 | T1 : route `POST /reserver`, enregistrement avec montant 0, message de succès ou d'erreur | 9c41f2d | N1-09, N1-17 (la réservation acceptée apparaît dans la liste) | Relu par Miora : elle a vu que j'avais mis `date('Y-m-d')` pour la date du jour. Remplacé par le champ `date_jour` du formulaire. |
| 2026-12-21 14:20 | T2 : R1 (nom, couverts, menu) et R2 (dates, durée) | b82d7e5 | N1-01 à N1-08, N1-10, N1-12, N1-13, N1-14 | Relu par Miora, qui a testé N1-11 : `2026-02-30` était accepté. À corriger. |
| 2026-12-21 14:38 | T2 (correction) : date inexistante refusée | d1e84c6 | N1-11 | Miora a refait N1-11 et N1-10 : refusés avec R2 |
| 2026-12-21 14:42 | T4 : jeux d'essai du niveau 1 sur le code de Miora (R3 et R4) | 5a0c9e7 | N1-15 à N1-24 : tout réussi sauf N1-22 (refusé à tort) | J'ai expliqué le problème à Miora : les réservations annulées étaient comptées. Elle a corrigé en 71d3e8a (voir son journal). |
| 2026-12-21 14:50 | Journal du niveau 1 et étiquette `niveau-1` | e2c58a4 | N1-01 à N1-24 : les 24 cas réussis après correction | Étiquette posée sur ce commit et poussée |
| 2026-12-21 15:10 | T6 : route `POST /annuler/@id` et R8 (trois paliers, statut, refus) | 6d9e0b2 | N2-10 à N2-16, N2-18, N2-19 | Relu par Miora : elle a testé N2-17 (réservation déjà commencée) : l'annulation était acceptée. |
| 2026-12-21 15:45 | T6 (correction) : écart négatif refusé avec R8 | 0f2b6c8 | N2-17 | Miora a relancé les 10 cas d'annulation : tous OK |
| 2026-12-21 15:50 | T7 : jeux d'essai du niveau 2 sur le code de Miora (R5 à R7) | 4b7e913 | N2-01 à N2-09 : tout réussi après sa correction de l'arrondi | Voir le journal de Miora pour la correction a47c3e9 |
| 2026-12-21 16:05 | T8 : journaux, réponses dans `NOTES.md`, étiquette `niveau-2` | f09a7d6 | Les 43 cas relus une dernière fois | Dépôt vérifié en navigation privée avec Miora : étiquettes et dossier `journal/` visibles |

## Difficultés rencontrées

- **Date du jour.** J'avais écrit `date('Y-m-d')` et mes cas du 2 mars donnaient des résultats faux le jour de la séance. Cause : l'horloge du serveur n'est pas la date des jeux d'essai. Solution : lire `date_jour` dans le formulaire.
- **Date inexistante.** `DateTime::createFromFormat` accepte `2026-02-30` et la transforme en 2 mars. Solution : reformater la date obtenue et la comparer au texte saisi.
- **Annulation d'une réservation commencée.** J'avais oublié le cas d'un écart négatif. Le cas N2-17 de Miora l'a révélé.

## Apprentissages

Un jeu d'essai de limite (le 30 février, l'écart négatif) trouve des erreurs qu'un cas « normal » ne montre jamais. J'ai aussi compris pourquoi on garde la ligne annulée : le montant d'origine et la date d'annulation restent disponibles.
