@extends('layouts.app')

@section('title', "Éditions Qui Soli Deo — Former les jeunes et les mener vers l'entreprise")
@section('meta_description', "Éditions Qui Soli Deo : formation professionnelle, insertion des jeunes en entreprise et programmes LIME / EQD au Bénin. L'édition et l'imprimerie comme terrains d'apprentissage.")

@section('content')
@php
  $domains = [
    [
      'num' => '01',
      'title' => 'Formation & insertion des jeunes',
      'text' => "Des parcours qualifiants, des stages et un accompagnement personnalisé jusqu'à l'emploi.",
      'url' => route('trainings.index'),
      'cta' => 'Voir les formations',
    ],
    [
      'num' => '02',
      'title' => 'Programmes LIME / EQD',
      'text' => "Employabilité, incubation de projets et renforcement des capacités, avec un suivi concret.",
      'url' => route('trainings.index').'#lime-programme',
      'cta' => 'Voir les programmes',
    ],
    [
      'num' => '03',
      'title' => 'Conception graphique & PAO',
      'text' => 'Création et mise en page de supports visuels qui valorisent vos idées, votre marque et vos produits.',
      'url' => route('contact'),
      'cta' => 'Parler de votre projet',
    ],
    [
      'num' => '04',
      'title' => 'Imprimerie offset',
      'text' => "Des travaux d'impression fiables pour les volumes importants : entreprises, institutions et organisations.",
      'url' => route('contact'),
      'cta' => 'Demander un devis',
    ],
    [
      'num' => '05',
      'title' => 'Imprimerie numérique',
      'text' => 'Des supports imprimés de qualité pour les petites et moyennes séries, avec des délais maîtrisés.',
      'url' => route('contact'),
      'cta' => 'Demander un devis',
    ],
    [
      'num' => '06',
      'title' => 'Reprographie & reliure',
      'text' => 'Reproduction, assemblage et finition de documents pour les besoins administratifs et pédagogiques.',
      'url' => route('contact'),
      'cta' => 'Demander un devis',
    ],
  ];

  $links = [
    ['title' => 'À propos', 'text' => 'Notre histoire, notre mission et notre direction.', 'url' => route('about')],
    ['title' => 'Formations', 'text' => 'Catalogue des formations et des parcours qualifiants.', 'url' => route('trainings.index')],
    ['title' => 'Le parcours LIME / EQD', 'text' => "Employabilité, incubation et renforcement de capacités.", 'url' => route('trainings.index').'#lime-programme'],
    ['title' => 'Partenaires', 'text' => 'Les organisations qui nous accompagnent.', 'url' => route('partners.index')],
    ['title' => 'Contact', 'text' => 'Un projet, une question ? Écrivez-nous.', 'url' => route('contact')],
  ];

  // Bande « Dans nos ateliers » : s'affiche automatiquement dès qu'une photo est déposée
  // dans public/assets/ (atelier.webp, atelier.jpg, atelier.jpeg ou atelier.png).
  $atelierPhoto = null;
  foreach (['assets/atelier.webp', 'assets/atelier.jpg', 'assets/atelier.jpeg', 'assets/atelier.png'] as $candidate) {
      if (is_file(public_path($candidate))) {
          $atelierPhoto = asset($candidate) . '?v=' . filemtime(public_path($candidate));
          break;
      }
  }
@endphp

<div class="hp-page">

  {{-- 1. Bannière --}}
  <section class="hero">
    <div class="container px-3 px-md-4">
      <div class="hero-content">
        <div class="hero-statements mt-3">
          <div class="hero-statement">
            <h1 class="hero-title">Former les jeunes, les mener jusqu'à <em>l'entreprise</em>.</h1>
            <p class="hero-lead">Des parcours concrets, des stages en entreprise et un accompagnement jusqu'à l'emploi.</p>
          </div>
          <div class="hero-statement hero-statement--edba">
            <h2 class="hero-title"><a href="#edba">Nous sommes <em>la référence</em> pour le programme EDBA</a></h2>
            <p class="hero-lead">Un programme exigeant, des cadres accompagnés et une expertise en management à dimension internationale.</p>
          </div>
        </div>
        <div class="hero-actions mt-4 d-flex flex-wrap gap-2 gap-sm-3">
          <a href="{{ route('trainings.index') }}" class="btn hero-btn hero-btn-primary">Découvrir nos formations</a>
          <a href="{{ route('contact') }}" class="btn hero-btn hero-btn-secondary">Devenir partenaire</a>
        </div>
      </div>
    </div>
  </section>

  {{-- 2. Présentation courte --}}
  <section class="hp-section" id="maison">
    <div class="container px-3 px-md-4">
      <div class="hp-intro-grid">
        <div class="hp-intro-copy reveal">
          <span class="hp-kicker">Notre priorité</span>
          <h2 class="hp-h2 mb-3">Former, insérer, accompagner les jeunes</h2>
          <p>
            Les <strong>Éditions Qui Soli Deo</strong> sont une maison béninoise d'édition, d'impression
            et de formation. Notre engagement premier&nbsp;: préparer les jeunes aux métiers et les mener
            vers l'entreprise, avec des compétences solides et une vraie connaissance du terrain.
          </p>
          <p>
            Nous formons dans nos ateliers et sur le terrain, puis nous accompagnons chaque parcours vers
            l'emploi, le stage ou l'entrepreneuriat. L'édition et l'imprimerie restent nos métiers&nbsp;:
            elles servent de cadre d'apprentissage concret, sans occuper toute la place.
          </p>
          <a class="hp-link" href="{{ route('about') }}">Découvrir notre mission <span aria-hidden="true">→</span></a>
        </div>

        <div class="hp-pillars">
          <article class="hp-pillar reveal" data-reveal-delay="60">
            <span class="hp-pillar-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10L12 5 2 10l10 5 10-5z"/><path d="M6 12v5c0 1 3 3 6 3s6-2 6-3v-5"/></svg>
            </span>
            <div>
              <h3>Former</h3>
              <p>Des parcours pratiques en arts graphiques, agriculture, artisanat et gestion.</p>
            </div>
          </article>

          <article class="hp-pillar reveal" data-reveal-delay="120">
            <span class="hp-pillar-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><path d="M3 12h18"/></svg>
            </span>
            <div>
              <h3>Insérer</h3>
              <p>Stages, immersion en entreprise et accompagnement à l'emploi.</p>
            </div>
          </article>

          <article class="hp-pillar reveal" data-reveal-delay="180">
            <span class="hp-pillar-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18h6"/><path d="M10 22h4"/><path d="M12 2a7 7 0 0 0-4 12.7V18h8v-3.3A7 7 0 0 0 12 2z"/></svg>
            </span>
            <div>
              <h3>Entreprendre</h3>
              <p>De l'idée au projet&nbsp;: incubation et accompagnement des jeunes porteurs.</p>
            </div>
          </article>
        </div>
      </div>
    </div>
  </section>

  {{-- 2bis. Dans nos ateliers (photo optionnelle) --}}
  @if($atelierPhoto)
  <section class="hp-atelier hp-section" id="atelier">
    <div class="container px-3 px-md-4">
      <div class="hp-atelier-grid">
        <figure class="hp-atelier-fig reveal">
          <img src="{{ $atelierPhoto }}" alt="Atelier d'impression des Éditions Qui Soli Deo en pleine production" width="1600" height="670" loading="lazy" decoding="async">
          <figcaption>Éditions Qui Soli Deo — dans nos ateliers</figcaption>
        </figure>

        <div class="hp-atelier-copy reveal" data-reveal-delay="80">
          <span class="hp-kicker">Dans nos ateliers</span>
          <h2 class="hp-h2 mb-3">C'est ici que le métier s'apprend</h2>
          <p class="hp-lead mb-0">
            Nos ateliers sont d'abord des lieux de transmission. Les jeunes y apprennent sur de vrais
            projets, aux côtés de professionnels&nbsp;: préparation, production, contrôle qualité, relation
            client. Une expérience concrète qu'ils emportent ensuite en entreprise.
          </p>
          <a class="hp-link mt-3" href="{{ route('trainings.index') }}">Voir les parcours <span aria-hidden="true">→</span></a>
        </div>
      </div>
    </div>
  </section>
  @endif

  {{-- 3. Aperçu des domaines --}}
  <section class="hp-domains hp-section" id="domaines">
    <div class="container px-3 px-md-4">
      <div class="hp-head reveal">
        <div>
          <span class="hp-kicker">Nos parcours et nos métiers</span>
          <h2 class="hp-h2">Ce que nous faisons, concrètement</h2>
        </div>
        <a class="hp-link" href="{{ route('about') }}#domaines">Voir tous les domaines <span aria-hidden="true">→</span></a>
      </div>

      <div class="hp-domain-grid">
        @foreach($domains as $domain)
          <a href="{{ $domain['url'] }}" class="hp-domain reveal" data-reveal-delay="{{ $loop->index * 60 }}">
            <span class="hp-domain-num">{{ $domain['num'] }}</span>
            <h3>{{ $domain['title'] }}</h3>
            <p>{{ $domain['text'] }}</p>
            <span class="hp-domain-arrow">{{ $domain['cta'] }} <span aria-hidden="true">→</span></span>
          </a>
        @endforeach
      </div>
    </div>
  </section>

  {{-- 4. LIME --}}
  <section class="hp-lime hp-section" id="lime">
    <div class="container px-3 px-md-4">
      <div class="hp-lime-grid">
        <div class="reveal">
          <span class="hp-kicker">Programme LIME / EQD</span>
          <h2 class="hp-h2 mb-3">Un parcours vers l'emploi, pas seulement une formation</h2>
          <p class="hp-lead mb-0">
            Le programme LIME / EQD prépare les jeunes et les professionnels à leur insertion&nbsp;:
            compétences, posture, réseau et suivi jusqu'au poste ou à la création d'activité.
          </p>
          <div class="hp-lime-actions">
            <a href="{{ route('trainings.index').'#lime-programme' }}" class="btn btn-light">Voir le programme</a>
            <a href="{{ route('contact') }}" class="btn btn-outline-light">Nous écrire</a>
          </div>
        </div>

        <div class="hp-lime-panel reveal" data-reveal-delay="120">
          <div class="hp-lime-public">
            <span class="hp-lime-public-num">01</span>
            <div>
              <strong>Jeunes en insertion</strong>
              <span>Compétences, posture professionnelle et accès à un premier emploi.</span>
            </div>
          </div>
          <div class="hp-lime-public">
            <span class="hp-lime-public-num">02</span>
            <div>
              <strong>Entrepreneurs</strong>
              <span>De l'idée à la création d'entreprise (TRIE → CREE, méthode GERME).</span>
            </div>
          </div>
          <div class="hp-lime-public">
            <span class="hp-lime-public-num">03</span>
            <div>
              <strong>Managers &amp; équipes</strong>
              <span>Organisation, gestion axée résultats et performance au poste.</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- 4bis. Executive DBA --}}
  <section class="hp-edba hp-section" id="edba">
    <div class="container px-3 px-md-4">
      <div class="hp-edba-grid">
        <div class="reveal">
          <span class="hp-kicker">Executive DBA — ASMP-France</span>
          <h2 class="hp-edba-title mt-2 mb-3">Faire des Cadres des Organisations des Experts Internationaux en Management avec le programme EDBA.</h2>
          <p class="hp-edba-lead">
            Le Doctorat des Dirigeants et Experts de haut niveau&nbsp;: un cursus international de niveau
            BAC+8, en partenariat avec l'Académie des Sciences du Management de Paris (ASMP).
          </p>
          <div class="hp-edba-actions">
            <a href="{{ route('trainings.index', ['tab' => 'edba']) }}" class="btn btn-edba">Découvrir le programme EDBA</a>
            <a href="{{ route('contact') }}" class="btn btn-outline-edba">Nous écrire</a>
          </div>
        </div>

        <div class="hp-edba-panel reveal" data-reveal-delay="100">
          <div class="hp-edba-item">
            <span class="hp-edba-item-num">01</span>
            <div>
              <strong>Le doctorat des dirigeants</strong>
              <span>Un diplôme de niveau BAC+8 préparé en deux années, avec soutenance publique.</span>
            </div>
          </div>
          <div class="hp-edba-item">
            <span class="hp-edba-item-num">02</span>
            <div>
              <strong>Une recherche appliquée</strong>
              <span>Une thèse ancrée dans une problématique d'entreprise, traduite en recommandations opérationnelles.</span>
            </div>
          </div>
          <div class="hp-edba-item">
            <span class="hp-edba-item-num">03</span>
            <div>
              <strong>Un conseil scientifique international</strong>
              <span>Une quarantaine de professeurs d'universités reconnues, réunis autour de l'ASMP-France.</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- 5. Actualités — affichées uniquement quand des entrées existent --}}
  @if(count($news))
  <section class="hp-section" id="actualites">
    <div class="container px-3 px-md-4">
      <div class="hp-head reveal">
        <div>
          <span class="hp-kicker">Actualités</span>
          <h2 class="hp-h2">Ce qui se passe chez Qui Soli Deo</h2>
        </div>
      </div>

      <div class="hp-news-grid">
        @foreach($news as $item)
          <a href="{{ $item['url'] }}" class="hp-news reveal" data-reveal-delay="{{ $loop->index * 80 }}">
            <div class="hp-news-top">
              <span class="hp-news-date" aria-hidden="true">
                <span class="hp-news-day">{{ $item['day'] }}</span>
                <span class="hp-news-month">{{ $item['month'] }}</span>
              </span>
              <span class="hp-news-cat">{{ $item['category'] }}</span>
            </div>
            <h3>{{ $item['title'] }}</h3>
            <p>{{ $item['excerpt'] }}</p>
            <span class="hp-news-link">Lire la suite <span aria-hidden="true">→</span></span>
          </a>
        @endforeach
      </div>
    </div>
  </section>
  @endif

  {{-- 6. Liens vers les pages détaillées --}}
  <section class="hp-links hp-section" id="explorer">
    <div class="container px-3 px-md-4">
      <div class="hp-head reveal">
        <div>
          <span class="hp-kicker">Explorer</span>
          <h2 class="hp-h2">Aller plus loin</h2>
        </div>
      </div>

      <div class="hp-links-grid">
        @foreach($links as $link)
          <a href="{{ $link['url'] }}" class="hp-link-card reveal" data-reveal-delay="{{ $loop->index * 60 }}">
            <h3>{{ $link['title'] }}</h3>
            <p>{{ $link['text'] }}</p>
            <span>Ouvrir <span aria-hidden="true">→</span></span>
          </a>
        @endforeach
      </div>
    </div>
  </section>

</div>
@endsection
