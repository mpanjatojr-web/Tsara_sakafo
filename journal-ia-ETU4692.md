# Journal IA : ETU1042

> **Exemple fictif.** Chaque usage est déclaré, vérifié, et la décision est justifiée.

- **Nom et prénom** : Rakotoarisoa Tahina
- **Numéro d'étudiant** : ETU1042

## Usages de l'IA

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-21 14:10 | Claude | Comment lire les champs d'un formulaire POST avec Flight 3 ? | **Gardée.** Même méthode que l'aide-mémoire de `NOTES.md` (`Flight::request()->data->getData()`). | Essai dans le navigateur avec N1-09 : la réservation apparaît dans la liste | 9c41f2d |
| 2 | 2026-12-21 14:28 | ChatGPT | Écris une fonction PHP qui vérifie qu'une date AAAA-MM-JJ est valide | **Modifiée.** La fonction proposée utilisait seulement `createFromFormat` et acceptait `2026-02-30` (devenu le 2 mars). J'ai ajouté la comparaison entre la date reformatée et le texte saisi. | N1-11 : refusé avec R2 après modification. Les cas N1-10, N1-12, N1-14 restent corrects. | d1e84c6 |
| 3 | 2026-12-21 15:12 | Claude | Comment écrire un remboursement par paliers en PHP ? | **Rejetée en partie.** La réponse proposait `DELETE FROM reservations`. L'énoncé demande de changer le statut et de garder la ligne. J'ai gardé seulement la structure `if / elseif` avec les bornes 7 et 3. | N2-10 à N2-16 : les paliers 100 %, 50 % et 0 % sont corrects ; la ligne reste dans la table (vérifié dans la liste de la page) | 6d9e0b2 |
| 4 | 2026-12-21 15:40 | Claude | Comment obtenir l'écart en jours entre deux dates, avec un signe ? | **Gardée après un test.** `diff()->format('%r%a')` donne un nombre négatif quand la seconde date est avant la première. Je l'ai vérifié avant de l'utiliser pour le refus. | N2-17 : refusé avec R8 (écart négatif) | 0f2b6c8 |

## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu : la validation de date (n° 2). Le cas limite N1-11 a montré qu'elle acceptait une date inexistante. Sans ce jeu d'essai, je ne l'aurais pas vu.
- Une partie de mon code que je sais expliquer sans l'aide de l'IA : les paliers de R8. Pour 3 jours, le remboursement est de 50 % ; pour 2 jours, de 0 %. La borne est `>= 3`.
