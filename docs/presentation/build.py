#!/usr/bin/env python3
"""Génère presentation.html : présentation professionnelle du site Qui Soli Deo."""

import base64
from pathlib import Path

ROOT = Path(__file__).resolve().parent
CAP = ROOT / "captures"
FONTS = ROOT.parent.parent / "quisolideo-laravel" / "public" / "assets" / "fonts"


def b64(path: Path) -> str:
    return base64.b64encode(path.read_bytes()).decode("ascii")


def img(name: str) -> str:
    return f"data:image/jpeg;base64,{b64(CAP / (name + '.jpg'))}"


INTER = b64(FONTS / "inter-latin-var.woff2")
SERIF = b64(FONTS / "source-serif-4-latin-var.woff2")
TOTAL = 12

CSS = """
@font-face{font-family:'Inter';src:url(data:font/woff2;base64,__INTER__) format('woff2');font-weight:100 900;font-display:block}
@font-face{font-family:'Source Serif 4';src:url(data:font/woff2;base64,__SERIF__) format('woff2');font-weight:200 900;font-display:block}
@page{size:A4 landscape;margin:0}
*,*::before,*::after{box-sizing:border-box}
html,body{margin:0;padding:0}
body{font-family:'Inter',sans-serif;color:#123c24;background:#fff;-webkit-print-color-adjust:exact;print-color-adjust:exact}
.page{position:relative;width:297mm;height:210mm;overflow:hidden;page-break-after:always;break-after:page}
.page:last-child{page-break-after:auto;break-after:auto}
.sheet{background:#f7f2e6;padding:12mm 16mm 9mm;display:flex;flex-direction:column}
.sheet-head{display:flex;align-items:flex-end;gap:6mm;min-height:22mm}
.num{font-family:'Source Serif 4',serif;font-size:19mm;line-height:.78;font-weight:600;color:#c9a227}
.kicker{font-size:2.35mm;letter-spacing:.32em;text-transform:uppercase;color:#1f8f4a;font-weight:800}
.sheet h2{font-family:'Source Serif 4',serif;font-size:8.4mm;line-height:1.08;margin:1.4mm 0 0;font-weight:600;color:#0b3f1f;letter-spacing:-.01em}
.brandmark{margin-left:auto;padding-bottom:1.6mm;font-size:2.1mm;letter-spacing:.24em;color:#819187;font-weight:700}
.sheet-rule{height:.55mm;background:linear-gradient(90deg,#1f8f4a,#c9a227 62%,transparent);margin:5mm 0 5mm}
.body{flex:1;min-height:0;display:flex;flex-direction:column}
.sheet-foot{display:flex;justify-content:space-between;align-items:center;gap:14mm;margin-top:4mm;padding-top:3mm;border-top:.3mm solid rgba(11,63,31,.12)}
.sheet-foot p{margin:0;font-size:2.8mm;line-height:1.5;color:#5f7165;max-width:215mm}
.page-num{white-space:nowrap;font-size:2.3mm;letter-spacing:.14em;color:#8a9a8f;font-weight:700}
.cover{background:linear-gradient(135deg,#052816 0%,#0b3f1f 55%,#12572c 100%);color:#f7f2e6}
.cover-text{position:absolute;left:20mm;top:50%;transform:translateY(-50%);width:122mm;z-index:2}
.brand{font-size:3mm;letter-spacing:.36em;font-weight:800;color:#f2d79a}
.rule{width:24mm;height:.7mm;background:#c9a227;margin:7mm 0 6mm}
.cover h1{font-family:'Source Serif 4',serif;font-size:22mm;line-height:1.02;font-weight:600;margin:0;letter-spacing:-.015em}
.cover .tagline{margin:7mm 0 0;font-size:3.5mm;line-height:1.65;color:rgba(247,242,230,.82)}
.cover-meta{position:absolute;left:20mm;bottom:14mm;font-size:2.5mm;letter-spacing:.08em;color:rgba(247,242,230,.62);z-index:2}
.cover-shot{position:absolute;right:-30mm;top:50%;transform:translateY(-50%);width:172mm;z-index:1}
.cover-shot .browser{box-shadow:0 10mm 30mm rgba(0,0,0,.4)}
.browser{background:#fff;border:.35mm solid rgba(11,63,31,.16);border-radius:2.6mm;overflow:hidden;box-shadow:0 5mm 16mm rgba(11,63,31,.16)}
.browser-bar{display:flex;align-items:center;gap:1.7mm;padding:2mm 3mm;background:#edf2ed;border-bottom:.3mm solid rgba(11,63,31,.1)}
.dot{width:2mm;height:2mm;border-radius:50%}
.dot.r{background:#e8a09a}.dot.y{background:#e8cc8f}.dot.g{background:#9fc9a8}
.url{flex:1;margin-left:2mm;padding:.8mm 3mm;background:#fff;border-radius:2mm;font-size:2mm;color:#839288;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.browser img{display:block;width:100%;height:auto}
.two{flex:1;min-height:0;display:grid;grid-template-columns:175mm 1fr;gap:12mm;align-items:center}
.two.rev{grid-template-columns:1fr 175mm}
.two .browser img{width:100%}
.copy h3{font-family:'Source Serif 4',serif;font-size:5.6mm;line-height:1.15;margin:0 0 3mm;font-weight:600;color:#0b3f1f}
.copy>p{margin:0 0 5mm;font-size:2.95mm;line-height:1.65;color:#55675b}
.feature{display:grid;grid-template-columns:8mm 1fr;gap:3mm;padding:2.6mm 0;border-top:.3mm solid rgba(11,63,31,.12)}
.feature:first-of-type{border-top:0;padding-top:0}
.feature>b{font-family:'Source Serif 4',serif;font-size:4.6mm;color:#c9a227;line-height:1}
.feature strong{display:block;font-size:3mm;color:#0b3f1f;margin-bottom:.7mm}
.feature span{display:block;font-size:2.65mm;line-height:1.5;color:#66786c}
.pull{margin:0;padding:5mm 6mm;border-left:1.2mm solid #c9a227;background:rgba(11,63,31,.05);border-radius:0 2mm 2mm 0;font-family:'Source Serif 4',serif;font-size:4.2mm;line-height:1.4;font-style:italic;color:#0b3f1f}
.summary-list{flex:1;display:grid;grid-template-columns:1fr 1fr;grid-template-rows:repeat(3,auto);grid-auto-flow:column;gap:0 10mm;align-content:start;margin-top:2mm}
.summary-row{display:grid;grid-template-columns:12mm 1fr auto;align-items:baseline;gap:4mm;padding:4.2mm 0;border-bottom:.3mm solid rgba(11,63,31,.13)}
.summary-row b{font-family:'Source Serif 4',serif;font-size:5.6mm;color:#c9a227;line-height:1}
.summary-row strong{display:block;font-size:3.5mm;color:#0b3f1f}
.summary-row span{display:block;margin-top:.6mm;font-size:2.55mm;color:#718176}
.summary-row i{font-style:normal;font-size:2.6mm;color:#8a9a8f;font-weight:700;letter-spacing:.08em}
.intro-grid{flex:1;display:grid;grid-template-columns:1fr 92mm;gap:14mm;align-items:center}
.intro-copy h3{font-family:'Source Serif 4',serif;font-size:6.2mm;line-height:1.2;margin:0 0 4mm;font-weight:600;color:#0b3f1f}
.intro-copy p{margin:0 0 4mm;font-size:3.05mm;line-height:1.75;color:#4c5f52}
.stats{display:grid;grid-template-columns:repeat(4,1fr);gap:4mm;margin-top:4mm}
.stat{padding:4mm 4.5mm;background:#fff;border:.3mm solid rgba(11,63,31,.13);border-top:1mm solid #1f8f4a;border-radius:2mm}
.stat b{display:block;font-family:'Source Serif 4',serif;font-size:8mm;line-height:1;color:#0b3f1f}
.stat span{display:block;margin-top:1.4mm;font-size:2.5mm;line-height:1.35;color:#66786c;text-transform:uppercase;letter-spacing:.1em}
.grid4{flex:1;display:grid;grid-template-columns:1fr 1fr;grid-template-rows:1fr 1fr;gap:6mm 8mm;min-height:0}
.grid4 figure{margin:0;display:flex;flex-direction:column;min-height:0}
.grid4 .browser{flex:1;display:flex;flex-direction:column;min-height:0}
.grid4 .browser img{flex:1;min-height:0;object-fit:cover;object-position:top center}
.grid4 figcaption{display:flex;justify-content:space-between;align-items:baseline;gap:4mm;margin-top:2.2mm}
.grid4 figcaption strong{font-size:2.9mm;color:#0b3f1f}
.grid4 figcaption span{font-size:2.35mm;color:#718176}
.phone-row{flex:1;display:flex;justify-content:center;align-items:center;gap:12mm;min-height:0}
.phone-row figure{margin:0;text-align:center}
.phone{position:relative;width:56mm;background:#0b3f1f;border-radius:6mm;padding:2.2mm 1.8mm;box-shadow:0 6mm 18mm rgba(11,63,31,.2)}
.phone::before{content:'';position:absolute;top:1.3mm;left:50%;transform:translateX(-50%);width:13mm;height:1.3mm;border-radius:99px;background:rgba(255,255,255,.28);z-index:1}
.phone img{display:block;width:100%;height:auto;border-radius:4.1mm}
.phone-row figcaption{margin-top:3mm;font-size:2.6mm;font-weight:800;letter-spacing:.12em;text-transform:uppercase;color:#1f8f4a}
.finish{flex:1;display:grid;grid-template-columns:1fr 1fr;gap:12mm;min-height:0}
.finish h3{font-family:'Source Serif 4',serif;font-size:4.6mm;margin:0 0 4mm;font-weight:600;color:#0b3f1f}
.swatches{display:grid;grid-template-columns:1fr 1fr;gap:4mm}
.swatch{border-radius:2mm;overflow:hidden;border:.3mm solid rgba(11,63,31,.12);background:#fff}
.swatch i{display:block;height:15mm}
.swatch div{padding:2.6mm 3mm}
.swatch strong{display:block;font-size:2.8mm;color:#0b3f1f}
.swatch span{display:block;margin-top:.5mm;font-size:2.3mm;color:#718176;font-family:ui-monospace,monospace}
.type-card{padding:4mm 5mm;background:#fff;border:.3mm solid rgba(11,63,31,.13);border-radius:2mm;margin-bottom:4mm}
.type-card .aa{font-size:13mm;line-height:1;color:#0b3f1f}
.type-card .aa.serif{font-family:'Source Serif 4',serif;font-weight:600}
.type-card strong{display:block;margin-top:2mm;font-size:2.9mm;color:#0b3f1f}
.type-card span{display:block;margin-top:.6mm;font-size:2.4mm;color:#66786c}
.finish-facts{display:grid;grid-template-columns:repeat(3,1fr);gap:4mm}
.finish-facts div{padding:3.2mm 4mm;background:#0b3f1f;border-radius:2mm;color:#f7f2e6}
.finish-facts strong{display:block;font-family:'Source Serif 4',serif;font-size:3.5mm;font-weight:600}
.finish-facts span{display:block;margin-top:.8mm;font-size:2.2mm;color:rgba(247,242,230,.66)}
.closing{background:linear-gradient(140deg,#052816,#0b3f1f 58%,#12572c);color:#f7f2e6;padding:18mm 22mm 14mm;display:flex;flex-direction:column}
.closing .rule{margin:0 0 8mm}
.closing h2{font-family:'Source Serif 4',serif;font-size:15mm;line-height:1.02;font-weight:600;margin:0}
.closing .quote{margin:6mm 0 0;font-family:'Source Serif 4',serif;font-size:5.6mm;font-style:italic;color:#f2d79a}
.contacts{display:grid;grid-template-columns:repeat(3,1fr);gap:8mm;margin-top:auto}
.contacts div{border-top:.5mm solid rgba(242,215,154,.45);padding-top:4mm}
.contacts span{display:block;font-size:2.2mm;letter-spacing:.24em;text-transform:uppercase;color:#f2d79a}
.contacts strong{display:block;margin-top:2mm;font-size:3.4mm;font-weight:500;line-height:1.5}
.closing .foot{display:flex;justify-content:space-between;margin-top:8mm;font-size:2.3mm;color:rgba(247,242,230,.55);letter-spacing:.06em}
"""

CSS = (CSS.replace("__INTER__", INTER)
          .replace("__SERIF__", SERIF))


def browser(name: str, url: str, cls: str = "") -> str:
    return f"""
<div class="browser {cls}">
  <div class="browser-bar"><span class="dot r"></span><span class="dot y"></span><span class="dot g"></span><span class="url">{url}</span></div>
  <img src="{img(name)}" alt="">
</div>"""


def header(num: int, kicker: str, title: str) -> str:
    return f"""
  <header class="sheet-head"><div class="num">{num:02d}</div><div><div class="kicker">{kicker}</div><h2>{title}</h2></div><div class="brandmark">QUI SOLI DEO</div></header>
  <div class="sheet-rule"></div>"""


def footer(page: int, caption: str) -> str:
    return f"""
  <footer class="sheet-foot"><p>{caption}</p><span class="page-num">{page:02d} / {TOTAL:02d}</span></footer>"""


def feature(num: int, title: str, text: str) -> str:
    return f'<div class="feature"><b>{num:02d}</b><div><strong>{title}</strong><span>{text}</span></div></div>'


def shot_page(num: int, page: int, kicker: str, title: str, image: str, url: str,
              lead: str, features: list[tuple[str, str]], caption: str, reverse: bool = False) -> str:
    copy = "".join(feature(i, t, d) for i, (t, d) in enumerate(features, 1))
    order = f"{browser(image, url)}<div class='copy'><h3>{title}</h3><p>{lead}</p>{copy}</div>" if not reverse else f"<div class='copy'><h3>{title}</h3><p>{lead}</p>{copy}</div>{browser(image, url)}"
    return f"""
<section class="page sheet">{header(num, kicker, title)}
  <div class="body"><div class="two{' rev' if reverse else ''}">{order}</div></div>{footer(page, caption)}
</section>"""


PAGES = []

# 1 — Couverture
PAGES.append(f"""
<section class="page cover">
  <div class="cover-text">
    <div class="brand">ÉDITIONS QUI SOLI DEO</div>
    <div class="rule"></div>
    <h1>Présentation<br>du site</h1>
    <p class="tagline">Former, insérer, accompagner les jeunes et faire des cadres des organisations des experts internationaux en management.</p>
  </div>
  <div class="cover-shot">{browser("01-accueil-hero", "quisolideo.vercel.app")}</div>
  <div class="cover-meta">Novembre 2026 &nbsp;·&nbsp; quisolideo.vercel.app</div>
</section>""")

# 2 — Introduction
PAGES.append(f"""
<section class="page sheet">{header(0, "Introduction", "Le site en un regard")}
  <div class="body">
    <div class="intro-grid">
      <div class="intro-copy">
        <h3>Une présence claire, fidèle à la maison.</h3>
        <p>Le site des Éditions Qui Soli Deo présente la maison, ses parcours et le programme EDBA avec une direction visuelle assumée : vert, crème et or, des titres Source Serif 4 et un texte Inter, sans boutique ni distraction.</p>
        <p>Chaque page va à l'essentiel : comprendre l'offre, rencontrer l'équipe académique, puis prendre contact. La lecture reste confortable du téléphone au grand écran.</p>
        <div class="stats">
          <div class="stat"><b>02</b><span>Formations</span></div>
          <div class="stat"><b>09</b><span>Intervenants EDBA</span></div>
          <div class="stat"><b>13</b><span>Portraits optimisés</span></div>
          <div class="stat"><b>00</b><span>Boutique</span></div>
        </div>
      </div>
      <div>
        <p class="pull">« Nous sommes la référence pour le programme EDBA »</p>
        <div style="margin-top:8mm;padding:5mm 6mm;background:#fff;border:.3mm solid rgba(11,63,31,.13);border-radius:2mm">
          <div class="kicker" style="margin-bottom:2mm">Direction artistique</div>
          <p style="margin:0;font-size:2.8mm;line-height:1.65;color:#55675b">Une charte unique pour l'accueil, les formations et l'EDBA : photographies nettes, accents dorés mesurés, animations sobres et une hiérarchie typographique constante.</p>
        </div>
      </div>
    </div>
  </div>{footer(2, "Une présentation pensée comme une visite guidée : chaque double page montre une vue réelle du site et ce qu'elle raconte.")}
</section>""")

# 3 — Sommaire
rows = [
    ("01", "Accueil", "Deux idées à égalité, un hero affirmé", "04–05"),
    ("02", "Formations", "Entrepreneuriat et EDBA dans des onglets clairs", "06"),
    ("03", "EDBA", "Programme, équipe académique et intervenants", "07–08"),
    ("04", "Pages institutionnelles", "À propos, contact, partenaires, galerie", "09"),
    ("05", "Mobile", "Trois vues téléphone, sans débordement", "10"),
    ("06", "Finitions", "Couleurs, typographies et choix techniques", "11"),
]
rows_html = "".join(
    f'<div class="summary-row"><b>{n}</b><div><strong>{t}</strong><span>{d}</span></div><i>{p}</i></div>'
    for n, t, d, p in rows
)
PAGES.append(f"""
<section class="page sheet">{header(0, "Sommaire", "Ce que montre cette présentation")}
  <div class="body"><div class="summary-list">{rows_html}</div></div>
  {footer(3, "Douze pages, six sections : une lecture rapide pour découvrir le site, le comprendre et le présenter à un partenaire.")}
</section>""")

# 4 — Accueil hero
PAGES.append(shot_page(
    1, 4, "Accueil", "Une entrée claire et affirmée", "01-accueil-hero",
    "quisolideo.vercel.app",
    "Le hero installe immédiatement la maison : deux grands énoncés présentés à égalité, une photographie d'accueil et un accent doré qui guide le regard.",
    [("Deux idées à égalité", "Les deux promesses de la maison occupent le même poids visuel."),
     ("Un accent mesuré", "Un court trait doré remplace l'ancien séparateur, sans surcharger l'image."),
     ("Une navigation simple", "La barre reste un lien ordinaire vers les formations, sans sous-menu.")],
    "Le premier écran résume la maison sans multiplier les messages : une image, deux idées, un appel à l'action discret."))

# 5 — Accueil parcours
PAGES.append(shot_page(
    1, 5, "Accueil", "Les parcours et les métiers", "02-accueil-parcours",
    "quisolideo.vercel.app · parcours",
    "Plus bas, la page déroule ce que la maison fait concrètement : l'atelier, les domaines d'intervention et le programme LIME / EQD.",
    [("LIME / EQD", "Un parcours vers l'emploi, présenté comme un engagement, pas seulement une formation."),
     ("L'atelier", "Une photographie et un texte court qui montrent le métier en train de s'apprendre."),
     ("Des cartes lisibles", "Chaque domaine devient une carte autonome, facile à parcourir sur mobile.")],
    "La page d'accueil alterne les rythmes : pleine largeur, cartes, photographies, sans jamais perdre le fil.",
    reverse=True))

# 6 — Formations
PAGES.append(shot_page(
    2, 6, "Formations", "Un catalogue lisible", "03-entrepreneuriat",
    "quisolideo.vercel.app/formations",
    "La page Formations réunit deux univers distincts dans une même mécanique d'onglets : Entrepreneuriat d'un côté, Executive Doctorate in Business Administration de l'autre.",
    [("Un titre fédérateur", "« Entrepreneuriat et formations professionnelles » annonce clairement la rubrique."),
     ("Des onglets sans sous-menu", "La navbar reste simple ; les deux formations se choisissent dans la page."),
     ("Inscription en ligne", "Chaque formation mène à un formulaire dédié, sans passer par une boutique.")],
    "Le catalogue garde une seule logique de navigation pour deux offres très différentes."))

# 7 — EDBA programme
PAGES.append(shot_page(
    3, 7, "EDBA", "Le doctorat des dirigeants", "04-edba-presentation",
    "quisolideo.vercel.app/formations?tab=edba",
    "Le programme EDBA est présenté comme un parcours exigeant : atouts, phases, séminaires et partenariat avec l'ASMP-France, sans plaquette à télécharger.",
    [("Un contenu dédupliqué", "Chaque information n'apparaît qu'une fois, pour une lecture fluide."),
     ("ASMP-France", "Le partenariat institutionnel est affiché clairement, sans multiplier les logos."),
     ("Aucun téléchargement", "Le PDF et les captures de plaquette ont été retirés : tout se lit sur la page.")],
    "L'EDBA bénéficie d'un traitement éditorial complet, à la hauteur du positionnement de la maison.",
    reverse=True))

# 8 — EDBA équipe
PAGES.append(shot_page(
    4, 8, "EDBA", "Une équipe académique lisible", "05-edba-intervenants",
    "quisolideo.vercel.app/formations?tab=edba · équipe",
    "Direction du conseil, neuf intervenants et autres membres : l'équipe est présentée dans un système de cartes homogène.",
    [("Portraits 160 / 150 px", "Le même cadre pour la direction et les intervenants, du desktop au mobile."),
     ("Un losange neutre", "Pas de numérotation : les intervenants n'ont pas d'ordre, le repère reste décoratif."),
     ("Des cartes compactes", "Deux colonnes sur desktop, une seule sur téléphone, avec un zoom sobre au survol.")],
    "L'équipe académique est traitée comme un contenu de confiance : noms, fonctions et portraits au même niveau."))

# 9 — Pages institutionnelles
PAGES.append(f"""
<section class="page sheet">{header(5, "Pages institutionnelles", "Les pages de confiance")}
  <div class="body"><div class="grid4">
    <figure>{browser("06-a-propos", "quisolideo.vercel.app/a-propos")}<figcaption><strong>À propos</strong><span>La maison et sa mission</span></figcaption></figure>
    <figure>{browser("07-contact", "quisolideo.vercel.app/contact")}<figcaption><strong>Contact</strong><span>Formulaire et coordonnées du Bénin</span></figcaption></figure>
    <figure>{browser("08-partenaires", "quisolideo.vercel.app/partners")}<figcaption><strong>Partenaires</strong><span>Un partenaire unique : ASMP</span></figcaption></figure>
    <figure>{browser("09-galerie", "quisolideo.vercel.app/galerie")}<figcaption><strong>Galerie</strong><span>Des visuels au service du propos</span></figcaption></figure>
  </div></div>
  {footer(9, "Quatre pages courtes qui complètent la visite : se présenter, rassurer, montrer et permettre de prendre contact.")}
</section>""")

# 10 — Mobile
PAGES.append(f"""
<section class="page sheet">{header(6, "Responsive", "Pensé pour le téléphone")}
  <div class="body"><div class="phone-row">
    <figure><div class="phone"><img src="{img('10-accueil-mobile')}" alt="Accueil mobile"></div><figcaption>Accueil</figcaption></figure>
    <figure><div class="phone"><img src="{img('11-formations-mobile')}" alt="Formations mobile"></div><figcaption>Formations</figcaption></figure>
    <figure><div class="phone"><img src="{img('12-edba-mobile')}" alt="EDBA mobile"></div><figcaption>EDBA</figcaption></figure>
  </div></div>
  {footer(10, "Mise en page vérifiée de 320 à 1440 px : onglets ajustés, portraits nets, aucun débordement ni section blanche au scroll.")}
</section>""")

# 11 — Finitions
PAGES.append(f"""
<section class="page sheet">{header(7, "Finitions", "Une direction cohérente")}
  <div class="body"><div class="finish">
    <div>
      <h3>Palette</h3>
      <div class="swatches">
        <div class="swatch"><i style="background:#0b3f1f"></i><div><strong>Vert profond</strong><span>#0B3F1F</span></div></div>
        <div class="swatch"><i style="background:#1f8f4a"></i><div><strong>Vert signature</strong><span>#1F8F4A</span></div></div>
        <div class="swatch"><i style="background:#f7f2e6"></i><div><strong>Crème</strong><span>#F7F2E6</span></div></div>
        <div class="swatch"><i style="background:#c9a227"></i><div><strong>Or</strong><span>#C9A227</span></div></div>
      </div>
      <div style="margin-top:6mm" class="finish-facts">
        <div><strong>Sans boutique</strong><span>Panier et paiement retirés</span></div>
        <div><strong>320–1440 px</strong><span>Lecture vérifiée</span></div>
        <div><strong>Actualités</strong><span>Masquées tant qu'elles sont vides</span></div>
      </div>
    </div>
    <div>
      <h3>Typographies</h3>
      <div class="type-card"><div class="aa serif">Aa</div><strong>Source Serif 4</strong><span>Titres et grands énoncés · empattements classiques</span></div>
      <div class="type-card"><div class="aa">Aa</div><strong>Inter</strong><span>Texte courant et interface · lecture nette sur écran</span></div>
      <p style="margin:0;font-size:2.6mm;line-height:1.6;color:#66786c">Les deux familles sont auto-hébergées avec leurs licences OFL. Aucun appel à Google Fonts : le rendu reste stable et respectueux des données des visiteurs.</p>
    </div>
  </div></div>
  {footer(11, "Couleurs, typographies et choix techniques : une cohérence qui se voit autant qu'elle se ressent.")}
</section>""")

# 12 — Clôture
PAGES.append(f"""
<section class="page closing">
  <div class="rule"></div>
  <h2>Éditions<br>Qui Soli Deo</h2>
  <p class="quote">« Nous sommes la référence pour le programme EDBA »</p>
  <div class="contacts">
    <div><span>Email</span><strong>contact@quisolideo.com</strong></div>
    <div><span>Téléphone — Bénin</span><strong>+229 01 97 34 00 20<br>+229 01 44 25 54 72</strong></div>
    <div><span>Site</span><strong>quisolideo.vercel.app</strong></div>
  </div>
  <div class="foot"><span>Présentation du site · Novembre 2026</span><span>QUI SOLI DEO</span></div>
</section>""")

html = ("<!doctype html><html lang=\"fr\"><head><meta charset=\"utf-8\">"
        "<title>Présentation du site — Éditions Qui Soli Deo</title>"
        "<meta name=\"author\" content=\"Éditions Qui Soli Deo\">"
        "<meta name=\"description\" content=\"Présentation du site : accueil, formations, EDBA, pages institutionnelles, mobile et finitions.\">"
        "<style>" + CSS + "</style></head><body>" + "".join(PAGES) + "</body></html>")
(ROOT / "presentation.html").write_text(html, encoding="utf-8")
print("presentation.html", len(html.encode("utf-8")) // 1024, "Ko")
