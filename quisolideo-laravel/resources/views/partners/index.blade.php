@extends('layouts.app')

@section('title', 'Partenaires — Éditions Qui Soli Deo')
@section('meta_description', "Institutions, entreprises et acteurs de terrain : découvrez les partenaires des Éditions Qui Soli Deo et construisez avec nous des programmes utiles pour la jeunesse.")

@section('content')
@php
  $total = $partners->count();
@endphp

<div class="partners-page">

  <header class="about-hero">
    <div class="container px-3 px-md-4">
      <div class="about-hero-grid">
        <div>
          <span class="about-hero-eyebrow">Partenaires</span>
          <h1>Un réseau d'acteurs <em>engagés</em>.</h1>
          <p class="about-hero-lead">
            Institutions, entreprises et acteurs de terrain&nbsp;: nous unissons nos forces pour
            ouvrir des opportunités aux jeunes et faire grandir des projets utiles.
          </p>
          <div class="about-hero-actions">
            <a href="#devenir-partenaire" class="btn btn-light">Devenir partenaire</a>
            <a href="{{ route('trainings.index') }}" class="btn btn-outline-light">Voir les formations</a>
          </div>
        </div>

        <aside class="about-hero-panel partners-hero-panel">
          <p class="about-hero-panel-title">Le réseau en bref</p>
          <div class="partners-hero-panel-stat">
            <strong>{{ str_pad((string) $total, 2, '0', STR_PAD_LEFT) }}</strong>
            <span>{{ $total === 1 ? 'partenaire' : 'partenaires' }}<br> à nos côtés</span>
          </div>
          <ul class="about-hero-facts">
            <li class="about-hero-fact">
              <span class="about-hero-fact-num">01</span>
              <span>
                <strong>Institutions &amp; entreprises</strong>
                <span>Des alliances publiques et privées.</span>
              </span>
            </li>
            <li class="about-hero-fact">
              <span class="about-hero-fact-num">02</span>
              <span>
                <strong>Acteurs de terrain</strong>
                <span>Écoles, associations et structures locales.</span>
              </span>
            </li>
            <li class="about-hero-fact">
              <span class="about-hero-fact-num">03</span>
              <span>
                <strong>Bénin · Afrique de l'Ouest</strong>
                <span>Une collaboration ancrée dans le territoire.</span>
              </span>
            </li>
          </ul>
        </aside>
      </div>
    </div>
  </header>

  <section class="partners-section" id="reseau">
    <div class="container px-3 px-md-4">
      @if($total === 0)
        <div class="partners-empty">
          <h2>Le réseau se construit</h2>
          <p>
            Les partenaires seront présentés ici très prochainement. Vous souhaitez rejoindre
            l'aventure&nbsp;? Écrivez-nous, nous serons ravis d'en discuter.
          </p>
        </div>
      @else
        <div class="partners-section-head">
          <span class="partners-kicker">Ils nous font confiance</span>
          <h2 class="partners-h2">Des alliances au service de l'impact</h2>
          <p class="partners-lead">
            Chaque partenariat renforce l'accompagnement des jeunes, la qualité de nos programmes
            et l'accès aux opportunités pour notre communauté.
          </p>
        </div>

        <div class="partners-grid">
          @foreach($partners as $p)
            @php
              $name = trim((string) ($p->name ?? '')) ?: 'Partenaire';
              $words = preg_split('/\s+/u', $name, -1, PREG_SPLIT_NO_EMPTY) ?: [];
              $initial = '';
              foreach (array_slice($words, 0, 2) as $word) {
                  $initial .= mb_strtoupper(mb_substr($word, 0, 1));
              }
              $initial = $initial !== '' ? $initial : 'P';
              $website = trim((string) ($p->website ?? ''));
              $siteHost = '';
              if ($website !== '') {
                if (!preg_match('~^https?://~i', $website)) {
                  $website = 'https://' . $website;
                }
                $siteHost = parse_url($website, PHP_URL_HOST) ?: '';
              }
              $description = trim(strip_tags((string) ($p->description ?? '')));
              $logo = trim((string) ($p->logo ?? ''));
            @endphp

            <article class="partner-card reveal" data-reveal-delay="{{ 60 + ($loop->index * 60) }}">
              <div class="partner-card-media">
                <span class="partner-card-tag">Partenaire</span>
                @if($logo !== '')
                  <img src="{{ $logo }}" alt="{{ $name }}" loading="lazy" decoding="async">
                @else
                  <span class="partner-monogram" aria-hidden="true">{{ $initial }}</span>
                @endif
              </div>

              <div class="partner-card-body">
                <h3>{{ $name }}</h3>
                <p>{{ $description !== '' ? $description : 'Acteur engagé à nos côtés pour la formation et l\'insertion des jeunes.' }}</p>
              </div>

              <div class="partner-card-foot">
                @if($website !== '')
                  <a href="{{ $website }}" target="_blank" rel="noopener noreferrer" class="partner-card-link">
                    {{ $siteHost !== '' ? $siteHost : 'Visiter le site' }}
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                      <path d="M7 17 17 7"></path>
                      <path d="M8 7h9v9"></path>
                    </svg>
                    <span class="visually-hidden">(nouvel onglet)</span>
                  </a>
                @else
                  <span class="partner-card-note">Collaboration active</span>
                @endif
                <span class="partner-card-index" aria-hidden="true">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
              </div>
            </article>
          @endforeach
        </div>
      @endif
    </div>
  </section>

  <section class="partners-section partners-section--white" id="pourquoi">
    <div class="container px-3 px-md-4">
      <div class="partners-section-head">
        <span class="partners-kicker">Pourquoi s'associer</span>
        <h2 class="partners-h2">Un partenariat qui produit des résultats</h2>
        <p class="partners-lead">
          Nous construisons des collaborations concrètes, adaptées à vos priorités et aux besoins
          réels du terrain.
        </p>
      </div>

      <div class="partners-benefits">
        <article class="partners-benefit reveal">
          <span class="partners-benefit-mark" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M12 3v18"></path>
              <path d="M5 8h14"></path>
              <path d="M7 13h10"></path>
            </svg>
          </span>
          <h3>Un impact concret</h3>
          <p>Vos contributions soutiennent des parcours de formation, des équipements et des actions directement utiles aux jeunes.</p>
        </article>

        <article class="partners-benefit reveal" data-reveal-delay="80">
          <span class="partners-benefit-mark" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M4 7h16"></path>
              <path d="M4 12h16"></path>
              <path d="M4 17h10"></path>
            </svg>
          </span>
          <h3>Une collaboration sur mesure</h3>
          <p>Mécénat, stages, intervention ou co-construction de programme&nbsp;: nous définissons ensemble le format le plus pertinent.</p>
        </article>

        <article class="partners-benefit reveal" data-reveal-delay="160">
          <span class="partners-benefit-mark" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M12 3 4 7v5c0 4 3.4 7.4 8 9 4.6-1.6 8-5 8-9V7l-8-4Z"></path>
              <path d="m9 12 2 2 4-4"></path>
            </svg>
          </span>
          <h3>Une visibilité utile</h3>
          <p>Votre engagement est présenté sur nos supports et lors de nos temps forts, auprès d'une communauté qualifiée.</p>
        </article>
      </div>
    </div>
  </section>

  <section class="partners-section" id="devenir-partenaire">
    <div class="container px-3 px-md-4">
      <div class="partners-section-head">
        <span class="partners-kicker">Comment démarrer</span>
        <h2 class="partners-h2">Devenir partenaire en trois étapes</h2>
      </div>

      <div class="partners-steps">
        <article class="partners-step reveal">
          <span class="partners-step-num" aria-hidden="true">1</span>
          <h3>Prise de contact</h3>
          <p>Écrivez-nous en précisant votre structure et ce que vous souhaitez soutenir ou construire avec nous.</p>
        </article>

        <article class="partners-step reveal" data-reveal-delay="80">
          <span class="partners-step-num" aria-hidden="true">2</span>
          <h3>Cadrage du projet</h3>
          <p>Nous échangeons sur les objectifs, le format, le calendrier et les moyens mobilisés de part et d'autre.</p>
        </article>

        <article class="partners-step reveal" data-reveal-delay="160">
          <span class="partners-step-num" aria-hidden="true">3</span>
          <h3>Collaboration suivie</h3>
          <p>Le partenariat démarre avec un suivi régulier et un point d'étape sur les résultats obtenus.</p>
        </article>
      </div>

      <div class="partners-cta mt-4 mt-lg-5 reveal">
        <div class="partners-cta-copy">
          <span class="partners-kicker">Travaillons ensemble</span>
          <h2>Construisons un partenariat utile</h2>
          <p>Parlez-nous de votre organisation et de vos priorités. Nous revenons vers vous sous 24 à 48 heures ouvrées.</p>
        </div>
        <div class="partners-cta-actions">
          <a href="{{ route('contact') }}#formulaire" class="btn btn-light">Écrire à l'équipe</a>
          <a href="{{ route('about') }}" class="btn btn-outline-light">Découvrir nos missions</a>
        </div>
      </div>
    </div>
  </section>
</div>
@endsection
