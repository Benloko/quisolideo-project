@extends('layouts.app')

@section('title', 'À propos — Éditions Qui Soli Deo')
@section('meta_description', "Découvrez l'histoire, la direction et les domaines d'intervention des Éditions Qui Soli Deo, maison béninoise d'édition, d'impression et de formation.")

@section('content')
<div class="about-page">

  <header class="about-hero">
    <div class="container px-3 px-md-4">
      <div class="about-hero-grid">
        <div>
          <span class="about-hero-eyebrow">Éditions Qui Soli Deo</span>
          <h1>Une maison engagée pour la <em>jeunesse</em>.</h1>
          <p class="about-hero-lead">
            Depuis nos ateliers, nous transmettons des métiers et accompagnons les jeunes vers
            l'entreprise. Découvrez notre histoire, notre direction et nos domaines d'intervention.
          </p>
          <div class="about-hero-actions">
            <a href="#domaines" class="btn btn-light">Nos domaines d'intervention</a>
            <a href="{{ route('trainings.index') }}" class="btn btn-outline-light">Voir les formations</a>
          </div>
        </div>

        <aside class="about-hero-panel">
          <p class="about-hero-panel-title">En bref</p>
          <ul class="about-hero-facts">
            <li class="about-hero-fact">
              <span class="about-hero-fact-num">01</span>
              <span>
                <strong>Entreprise béninoise</strong>
                <span>Ancrée au Bénin, ouverte aux projets d'ici et d'ailleurs.</span>
              </span>
            </li>
            <li class="about-hero-fact">
              <span class="about-hero-fact-num">02</span>
              <span>
                <strong>Formation &amp; insertion au cœur</strong>
                <span>Parcours qualifiants, stages et accompagnement vers l'emploi.</span>
              </span>
            </li>
            <li class="about-hero-fact">
              <span class="about-hero-fact-num">03</span>
              <span>
                <strong>Édition &amp; imprimerie</strong>
                <span>Nos métiers, comme terrains d'apprentissage concrets.</span>
              </span>
            </li>
          </ul>
        </aside>
      </div>
    </div>
  </header>

  <nav class="about-anchors" aria-label="Sommaire de la page À propos">
    <div class="container px-3 px-md-4">
      <div class="about-anchors-inner">
        <a class="about-anchor" href="#direction">Direction</a>
        <a class="about-anchor" href="#la-maison">La maison</a>
        <a class="about-anchor" href="#domaines">Domaines</a>
        <a class="about-anchor" href="#mission">Mission &amp; vision</a>
        <a class="about-anchor" href="#valeurs">Valeurs</a>
      </div>
    </div>
  </nav>

  {{-- Mot du PDG --}}
  <section class="about-section" id="direction">
    <div class="container px-3 px-md-4">
      <div class="about-leader">
        <div class="about-leader-card">
          <figure class="about-leader-photo">
            <picture>
              <source srcset="{{ asset('assets/pdg.webp') }}" type="image/webp">
              <img
                src="{{ asset('assets/pdg.jpg') }}"
                alt="Portrait de Dr Jesutin Herman HOUNKPONOU, Président-Directeur Général des Éditions Qui Soli Deo"
                width="1000" height="750" loading="lazy" decoding="async">
            </picture>
            <span class="about-leader-badge" aria-hidden="true">JH</span>
          </figure>
          <div class="about-leader-caption">
            <p class="about-leader-role">Président-Directeur Général</p>
            <p class="about-leader-name">Dr Jesutin Herman HOUNKPONOU</p>
          </div>
        </div>

        <div class="about-leader-bio">
          <span class="about-kicker">Direction</span>
          <h2 class="about-h2">Le mot du Président-Directeur Général</h2>
          <p>
            À la tête des Éditions Qui Soli Deo, <strong>Dr Jesutin Herman HOUNKPONOU</strong> porte une
            vision orientée vers le développement des compétences, la valorisation des arts graphiques et
            la promotion du professionnalisme.
          </p>
          <p>
            Titulaire d'un doctorat en sciences de gestion, il possède un parcours académique et professionnel
            dans les domaines du management des organisations, de la gestion financière et de l'entrepreneuriat.
          </p>
          <p>
            Sa vision repose sur la conviction que la formation, la maîtrise des compétences techniques et
            l'innovation constituent des facteurs essentiels de développement.
          </p>
          <p>
            À travers les Éditions Qui Soli Deo, cette ambition se traduit par la volonté de contribuer à la
            professionnalisation des métiers graphiques et d'offrir des prestations répondant aux besoins des
            particuliers, des entreprises et des institutions.
          </p>
          <p class="about-pullquote">
            Notre ambition&nbsp;: faire de la compétence, de la créativité et de la qualité les fondements
            de chacune de nos réalisations.
          </p>
        </div>
      </div>
    </div>
  </section>

  {{-- À propos de nous --}}
  <section class="about-section" id="la-maison">
    <div class="container px-3 px-md-4">
      <div class="about-intro-grid">
        <div class="about-intro-aside">
          <span class="about-kicker">À propos de nous</span>
          <p class="about-quote">
            La qualité de la communication, la maîtrise des outils graphiques et le développement
            des compétences sont des <em>leviers essentiels</em> de réussite et de progrès.
          </p>
        </div>

        <div class="about-prose">
          <p>
            Les <strong>Éditions Qui Soli Deo</strong> sont une maison béninoise d'édition, d'impression
            et de formation. Leur priorité&nbsp;: préparer les jeunes aux métiers, les accompagner vers
            l'entreprise et soutenir ceux qui choisissent d'entreprendre.
          </p>
          <p>
            À travers une offre de services diversifiée, nous accompagnons les entreprises, les institutions,
            les particuliers, les établissements scolaires et universitaires, ainsi que les associations et
            les organisations non gouvernementales dans la réalisation de leurs projets.
          </p>
          <p>
            Grâce à notre savoir-faire et à notre volonté constante d'évolution, nous proposons des solutions
            adaptées aux besoins de nos clients, en accordant une attention particulière à la qualité des
            réalisations, à la créativité et au professionnalisme.
          </p>
        </div>
      </div>
    </div>
  </section>

  {{-- Domaines d'intervention --}}
  <section class="about-domains about-section" id="domaines">
    <div class="container px-3 px-md-4">
      <div class="about-section-head">
        <span class="about-kicker">Savoir-faire</span>
        <h2 class="about-h2">Nos domaines d'intervention</h2>
        <p class="about-lead mb-0">
          Les Éditions Qui Soli Deo développent leurs activités autour de plusieurs domaines complémentaires&nbsp;:
          la formation et l'insertion des jeunes d'abord, puis les métiers de la conception, de l'édition
          et de l'impression.
        </p>
      </div>

      <div class="about-domain-grid">
        <article class="about-domain">
          <span class="about-domain-num">01</span>
          <h3>Formation &amp; insertion des jeunes</h3>
          <p>
            Parcours qualifiants, immersion en entreprise et accompagnement personnalisé pour préparer
            les jeunes à un métier et les mener vers l'emploi, le stage ou l'entrepreneuriat.
          </p>
        </article>

        <article class="about-domain">
          <span class="about-domain-num">02</span>
          <h3>Programmes LIME / EQD</h3>
          <p>
            Employabilité, incubation de projets et renforcement des capacités, avec un suivi concret
            des participants jusqu'à leur insertion professionnelle.
          </p>
        </article>

        <article class="about-domain">
          <span class="about-domain-num">03</span>
          <h3>Conception graphique et PAO</h3>
          <p>
            Création et mise en page de supports visuels destinés à valoriser les idées, les marques,
            les produits et les activités de nos clients.
          </p>
        </article>

        <article class="about-domain">
          <span class="about-domain-num">04</span>
          <h3>Imprimerie offset</h3>
          <p>
            Réalisation de travaux d'impression destinés aux besoins des entreprises, institutions et
            organisations, notamment pour les productions nécessitant des volumes importants.
          </p>
        </article>

        <article class="about-domain">
          <span class="about-domain-num">05</span>
          <h3>Imprimerie numérique</h3>
          <p>
            Production de supports imprimés répondant à différents besoins de communication, avec des
            solutions adaptées aux petites et moyennes séries.
          </p>
        </article>

        <article class="about-domain">
          <span class="about-domain-num">06</span>
          <h3>Reprographie et reliure</h3>
          <p>
            Reproduction, assemblage et finition de documents pour répondre aux besoins administratifs,
            pédagogiques et professionnels.
          </p>
        </article>
      </div>
    </div>
  </section>

  {{-- Mission & vision --}}
  <section class="about-section" id="mission">
    <div class="container px-3 px-md-4">
      <div class="about-mv-grid">
        <article class="about-mv">
          <span class="about-kicker">Notre mission</span>
          <h3>Former les jeunes et les mener vers l'entreprise</h3>
          <p>
            Transmettre des compétences utiles, accompagner chaque jeune vers un emploi, un stage ou son
            propre projet, et mettre notre savoir-faire graphique et éditorial au service de ceux qui nous
            font confiance.
          </p>
        </article>

        <article class="about-mv about-mv--dark">
          <span class="about-kicker">Notre vision</span>
          <h3>Une génération de professionnels compétents</h3>
          <p>
            Contribuer activement au développement des compétences professionnelles et à la promotion
            des métiers au Bénin et au-delà.
          </p>
          <p>
            Nous ambitionnons de participer à la formation d'une nouvelle génération de professionnels
            compétents, créatifs et capables de répondre aux exigences du monde du travail.
          </p>
        </article>
      </div>
    </div>
  </section>

  {{-- Valeurs --}}
  <section class="about-section pt-0" id="valeurs">
    <div class="container px-3 px-md-4">
      <div class="about-section-head">
        <span class="about-kicker">Nos valeurs</span>
        <h2 class="about-h2">Ce qui guide nos réalisations</h2>
      </div>

      <div class="about-values">
        <article class="about-value">
          <span class="about-value-mark" aria-hidden="true">Q</span>
          <div>
            <h3>Qualité</h3>
            <p>Nous accordons une importance particulière à la qualité de nos prestations et de nos réalisations.</p>
          </div>
        </article>

        <article class="about-value">
          <span class="about-value-mark" aria-hidden="true">P</span>
          <div>
            <h3>Professionnalisme</h3>
            <p>Nous privilégions le sérieux, la compétence et le respect de nos engagements.</p>
          </div>
        </article>

        <article class="about-value">
          <span class="about-value-mark" aria-hidden="true">C</span>
          <div>
            <h3>Créativité</h3>
            <p>Nous valorisons les idées nouvelles et les solutions graphiques originales.</p>
          </div>
        </article>

        <article class="about-value">
          <span class="about-value-mark" aria-hidden="true">I</span>
          <div>
            <h3>Innovation</h3>
            <p>Nous encourageons l'adoption de nouvelles méthodes et technologies pour améliorer nos prestations.</p>
          </div>
        </article>

        <article class="about-value">
          <span class="about-value-mark" aria-hidden="true">T</span>
          <div>
            <h3>Transmission du savoir</h3>
            <p>Nous considérons la formation comme un moyen essentiel de développement personnel et professionnel.</p>
          </div>
        </article>

        <article class="about-value">
          <span class="about-value-mark" aria-hidden="true">S</span>
          <div>
            <h3>Satisfaction client</h3>
            <p>Nous plaçons les besoins et les attentes de nos clients au centre de nos préoccupations.</p>
          </div>
        </article>
      </div>
    </div>
  </section>

  {{-- Engagement / CTA --}}
  <section class="about-section pt-0">
    <div class="container px-3 px-md-4">
      <div class="about-cta">
        <span class="about-kicker" style="color:#f2d79a">Notre engagement</span>
        <h2>Former, insérer, accompagner</h2>
        <p>
          Aux Éditions Qui Soli Deo, chaque parcours compte. Nous formons les jeunes dans nos ateliers,
          les accompagnons vers l'entreprise et soutenons leurs projets. L'impression et la création
          graphique restent nos métiers&nbsp;: elles donnent à chacun un terrain d'apprentissage concret.
        </p>
        <div class="about-cta-actions">
          <a href="{{ route('trainings.index') }}" class="btn btn-light">Voir les formations</a>
          <a href="{{ route('contact') }}" class="btn btn-outline-light">Nous contacter</a>
        </div>
        <p class="about-cta-signature">
          Éditions Qui Soli Deo&nbsp;: former, insérer et accompagner pour bâtir des compétences
          et ouvrir la voie de l'entreprise.
        </p>
      </div>
    </div>
  </section>

</div>
@endsection
