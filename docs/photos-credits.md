# Crédits photos

Les photos de formations proviennent de **Pexels** — [licence Pexels](https://www.pexels.com/license/) :
utilisation gratuite, y compris commerciale, sans attribution obligatoire.
Les visuels de bannière et d'atelier ont été fournis par l'équipe. Les fichiers ont été recadrés et convertis en WebP pour le site.

| Emplacement | Fichier | Photo Pexels |
|---|---|---|
| Accueil — bannière | `public/assets/accueil.webp` (+ `.jpg`) | Image fournie par l'équipe — « Du centre d'incubation vers l'entreprise » |
| Accueil — « Dans nos ateliers » | `public/assets/atelier.webp` (+ `.jpg`) | Image fournie par l'équipe — « Atelier d'impression moderne en pleine production » |
| Formation en artisanat | `public/assets/trainings/formation-artisanat.webp` | https://www.pexels.com/photo/33337889/ |
| Techniques agricoles | `public/assets/trainings/techniques-agricoles.webp` | https://www.pexels.com/photo/34411687/ |
| Design graphique | `public/assets/trainings/design-graphique.webp` | https://www.pexels.com/photo/7675023/ |
| LIME — Incubation | `public/assets/trainings/lime-eqd-incubation.webp` | https://www.pexels.com/photo/3894376/ |
| LIME — Employabilité | `public/assets/trainings/lime-eqd-employabilite.webp` | https://www.pexels.com/photo/12179672/ |
| LIME — Renforcement de capacités | `public/assets/trainings/lime-eqd-renforcement-capacites.webp` | https://www.pexels.com/photo/30688593/ |
| LIME — Réinsertion agro-artisanale | `public/assets/trainings/lime-eqd-reinsertion-agro-artisanale.webp` | https://www.pexels.com/photo/32409510/ |

## Remplacer une photo

1. Déposer l'image dans `public/assets/trainings/` en la nommant comme le `slug` du parcours (`.webp`, 1200×750, ratio 16:10).
2. Pour la bande d'accueil : `public/assets/atelier.webp` et `atelier.jpg` (1600×670, panorama affiché en 16:9).
3. Pour la bannière d'accueil : `public/assets/accueil.webp` et `accueil.jpg` (2000×1125, ratio 16:9).

Si un fichier est absent, le site bascule automatiquement sur les couvertures
illustrées de `public/assets/covers/`, puis sur l'image enregistrée en base.
