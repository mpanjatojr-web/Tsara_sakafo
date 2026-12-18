# Journal IA : ETU4692

> Copiez ce fichier dans `journal/` sous le nom `journal-ia-ETU4692.md`.
> L'IA est autorisée **à condition d'être déclarée ici**. Un usage non déclaré est sanctionné par une note négative.
> Aucun usage d'IA ? Écrivez « Aucun usage d'IA » dans la section ci-dessous et gardez le fichier.

- **Nom et prénom** : *(à compléter — ex. : Andrianarimbola Mitaritsoa Mpanjato)*
- **Numéro d'étudiant** : ETU4692

## Usages de l'IA

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 | Gemini | Suivi du TP Tsara Sakafo et lecture des champs POST avec Flight | **Gardée.** Utilisation de `Flight::request()->data->getData()` et repli sur `date_jour` (`2026-03-02`), conforme à l'énoncé. | Vérification de la lecture des champs dans `POST /reserver` (attention à la coquille `data_jour` repérée ensuite). | *(à compléter)* |
| 2 | 2026-12-18 | Gemini | Implémentation de la règle R1 (nom, couverts, menu) | **Gardée avec adaptation.** `mb_strlen` + `preg_match('/^\d+$/')` + vérification SQL préparée sur `menus`. | Test des cas limites sur le nom vide/espaces/41 caractères, couverts invalides et menu inconnu. | *(à compléter)* |
| 3 | 2026-12-18 | Gemini | Règles R2, R3, R4 et réordonnancement de `public/index.php` | **Modifiée / corrigée.** La première version testée n'arrêtait pas assez tôt sur R2/R3/R4 et exécutait l'insertion malgré une erreur ; ajout des `return;` et du message de succès. | `php -l public/index.php` et contrôle de l'ordre R1 → R2 → R3 → R4 avant `INSERT`. | *(à compléter)* |
| 4 | 2026-12-18 | Gemini | Rôle A au niveau 2 et squelette de `POST /annuler/@id` (R8) | **Gardée après relecture.** Respect des paliers (100 %, 50 %, 0 %), refus si déjà annulée/commencée/inconnue, `intdiv` et conservation de la ligne. | Revue de la requête `UPDATE` (pas de `DELETE`) et vérification de l'intégration du montant R5–R7 avec B. | *(à compléter)* |
| 5 | 2026-12-18 | Gemini | Création, utilisation et push d'une branche Git depuis `main` | **Gardée.** Workflow `git switch -c`, `git push -u origin <branche>`, relecture croisée puis fusion sur `main`. | Vérification de la branche active (`git branch --show-current`) et du dépôt distant (`git remote -v`). | *(à compléter)* |

## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu : dans l'enchaînement initial de `POST /reserver`, les erreurs R2/R3/R4 ne coupaient pas l'exécution avant l'`INSERT` et la clé `data_jour` ne correspondait pas à `date_jour`. Je l'ai vu en relisant le fichier `index_2.php` et en suivant l'ordre strict des contrôles demandé par l'énoncé.
- Une partie de mon code que je sais expliquer sans l'aide de l'IA : la validation R1/R2 (nettoyage avec `trim`, contrôle `mb_strlen`, vérification des dates avec `checkdate` et `DateTimeImmutable`) ainsi que l'ordre des refus et la logique de `POST /annuler/@id` (paliers de remboursement en `intdiv` sans supprimer la ligne).