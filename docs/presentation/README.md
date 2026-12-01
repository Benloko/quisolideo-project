# Présentation PDF du site

Fichier livré : `../presentation-quisolideo.pdf` — 12 pages A4 paysage, vert,
crème et or, avec les polices Source Serif 4 et Inter intégrées.

## Structure

1. Couverture
2. Introduction — le site en un regard
3. Sommaire
4. Accueil — hero
5. Accueil — parcours et métiers
6. Formations — Entrepreneuriat
7. EDBA — programme
8. EDBA — équipe académique et intervenants
9. Pages institutionnelles (à propos, contact, partenaires, galerie)
10. Mobile (trois vues)
11. Finitions (palette et typographies)
12. Clôture et contact

## Régénérer

Les captures sont dans `captures/` (JPEG). Les fichiers `presentation.html`
et le PDF sont générés à partir de ces images et des polices du site.

```bash
# 1. mise à jour des captures (Chrome avec CDP sur le port 9226, site local)
NODE_PATH=~/.local/share/quisolideo/vercel-cli/node_modules CDP_PORT=9226 node capture.js

# 2. conversion PNG -> JPEG optimisé
python3 -c "
from PIL import Image
from pathlib import Path
for f in Path('captures').glob('*.png'):
    Image.open(f).convert('RGB').save(f.with_suffix('.jpg'),'JPEG',quality=88,optimize=True,progressive=True)
"

# 3. génération du HTML puis du PDF
python3 build.py
NODE_PATH=~/.local/share/quisolideo/vercel-cli/node_modules CDP_PORT=9226 node print.js
```

Le PDF final est écrit dans `docs/presentation-quisolideo.pdf`.
