# GDP-15 — Détail d’un événement et places disponibles

Story Jira : https://ziediabir443.atlassian.net/browse/GDP-15

Cette note relie la Story à son comportement déjà présent dans l’application.

## Comportement existant

- `app/Models/Event.php` calcule les places disponibles en soustrayant les inscriptions de la capacité et limite le résultat minimum à zéro.
- `resources/views/events/show.blade.php` affiche ce nombre dans « Places restantes » pour les événements avec une capacité définie. Les événements sans capacité positive affichent « Illimité ».

## Vérification manuelle

Ouvrir la page de détail d’un événement avec une capacité connue et comparer « Places restantes » à la capacité moins le nombre d’inscriptions. Pour un événement complet, la valeur affichée doit être zéro. Cette note décrit un scénario de vérification; elle ne prétend pas qu’un résultat Xray PASS/FAIL a été enregistré.
