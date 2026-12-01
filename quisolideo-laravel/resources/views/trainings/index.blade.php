@extends('layouts.app')

@section('content')
@php
  $tab = ($tab ?? request()->query('tab')) === 'edba' ? 'edba' : 'entrepreneuriat';

  // Textes des deux onglets : rendus côté serveur, échangés sans rechargement ensuite.
  $copy = [
      'entrepreneuriat' => [
          'badge'       => 'Entrepreneuriat',
          'title'       => 'Entrepreneuriat et formations professionnelles',
          'sub'         => "Des parcours concrets, pratiques et orientés résultats : formations, insertion et programmes LIME / EQD, de l'idée à l'exécution.",
          'placeholder' => 'Rechercher une formation…',
      ],
      'edba' => [
          'badge'       => 'Executive DBA — ASMP-France',
          'title'       => 'Executive Doctorate in Business Administration (EDBA)',
          'sub'         => "Le doctorat des dirigeants et experts de haut niveau : un cursus international de niveau BAC+8, ancré dans la recherche appliquée en entreprise.",
          'placeholder' => 'Rechercher une formation…',
      ],
  ];
@endphp

@section('title', $tab === 'edba'
    ? 'Executive Doctorate in Business Administration (EDBA) — Éditions Qui Soli Deo'
    : 'Entrepreneuriat — Éditions Qui Soli Deo')
@section('meta_description', $tab === 'edba'
    ? "EDBA (Executive Doctorate in Business Administration) avec l'ASMP-France : le doctorat des dirigeants et experts de haut niveau, niveau BAC+8, recherche appliquée et soutenance publique."
    : "Formations en entrepreneuriat des Éditions Qui Soli Deo : parcours professionnels, insertion et programmes LIME / EQD au Bénin.")

<section class="page-hero page-hero--trainings trainings-catalog-hero pt-4 pb-3">
  <div class="container px-3 px-md-4">
    <div class="trainings-catalog-head">
      <div data-tab-copy>
        <span class="section-badge mb-2" data-tab-badge>{{ $copy[$tab]['badge'] }}</span>
        <h1 class="mb-2 trainings-catalog-title" data-tab-title>{{ $copy[$tab]['title'] }}</h1>
        <p class="text-muted mb-0 trainings-catalog-sub" data-tab-sub>{{ $copy[$tab]['sub'] }}</p>
      </div>

      <div class="catalog-search" id="trainingsSearchWrap" role="search" aria-label="Rechercher dans les formations" @if($tab === 'edba') hidden @endif>
        <label class="visually-hidden" for="trainingsSearch">Rechercher</label>
        <div class="catalog-search-field">
          <span class="catalog-search-icon" aria-hidden="true">⌕</span>
          <input id="trainingsSearch" type="search" class="catalog-search-input" placeholder="{{ $copy[$tab]['placeholder'] }}" autocomplete="off">
        </div>
      </div>
    </div>

    <div class="mt-2 trainings-tabs" role="tablist" aria-label="Navigation entre Entrepreneuriat et EDBA" data-trainings-tabs>
      <span class="trainings-tabs-glider" aria-hidden="true"></span>
      <a
        href="{{ route('trainings.index') }}"
        id="tab-entrepreneuriat"
        class="trainings-tab {{ $tab === 'entrepreneuriat' ? 'is-active' : '' }}"
        role="tab"
        aria-controls="panel-entrepreneuriat"
        aria-selected="{{ $tab === 'entrepreneuriat' ? 'true' : 'false' }}"
        data-tab-target="entrepreneuriat"
      >Entrepreneuriat</a>
      <a
        href="{{ route('trainings.index', ['tab' => 'edba']) }}"
        id="tab-edba"
        class="trainings-tab {{ $tab === 'edba' ? 'is-active' : '' }}"
        role="tab"
        aria-controls="panel-edba"
        aria-selected="{{ $tab === 'edba' ? 'true' : 'false' }}"
        aria-label="Executive Doctorate in Business Administration (EDBA)"
        data-tab-target="edba"
      ><span class="trainings-tab-long">Executive Doctorate in Business Administration (EDBA)</span><span class="trainings-tab-short">EDBA</span></a>
    </div>
  </div>
</section>

<div class="trainings-panels" data-trainings-panels>
  <section
    id="panel-entrepreneuriat"
    class="trainings-panel {{ $tab === 'entrepreneuriat' ? 'is-active' : '' }}"
    role="tabpanel"
    aria-labelledby="tab-entrepreneuriat"
    data-tab-panel="entrepreneuriat"
    @if($tab !== 'entrepreneuriat') hidden @endif
  >
    <div class="pt-2 pb-5 trainings-page trainings-catalog-section">
      <div class="container px-3 px-md-4">
        @include('trainings.partials.catalog-grid', ['items' => $formations, 'noun' => 'formation'])
      </div>
    </div>

    {{-- Ancien onglet « Programmes » fusionné ici --}}
    <div class="pt-3 pb-2">
      <div class="container px-3 px-md-4">
        <div class="lime-ov" id="lime-programme">
          <span class="lime-ov-kicker">Programme LIME / EQD</span>
          <h2 class="lime-ov-title">Deux axes pour développer les compétences et l'employabilité</h2>
          <p class="lime-ov-lead">
            Le programme LIME / EQD combine réinsertion professionnelle, renforcement des capacités
            managériales et accompagnement à l'entrepreneuriat. Chaque parcours part des besoins réels
            du terrain et se termine par des outils directement applicables.
          </p>

          <div class="lime-ov-axes">
            <article class="lime-ov-axis lime-ov-axis--dark">
              <span class="lime-ov-axis-num">Axe I</span>
              <h3>Réinsertion professionnelle et monde agricole &amp; artisanal</h3>
              <ul class="lime-ov-list">
                <li>Agriculture, élevage et pêche</li>
                <li>Arts culinaires, artisanat et numérique</li>
                <li>Arts graphiques : imprimerie et édition</li>
                <li>Accompagnement des travailleurs du secteur informel vers des activités durables</li>
              </ul>
            </article>

            <article class="lime-ov-axis">
              <span class="lime-ov-axis-num">Axe II</span>
              <h3>Renforcement des capacités managériales et de l'employabilité</h3>
              <ul class="lime-ov-list">
                <li>Organisation et gestion de l'entreprise selon la méthode GERME du BIT</li>
                <li>Gestion axée sur les résultats (GAR) et performance au poste</li>
                <li>Posture professionnelle, immersion et insertion en entreprise</li>
                <li>Partage d'expériences avec des opérateurs économiques confirmés</li>
              </ul>
            </article>
          </div>

          <p class="lime-ov-sub mb-0">À qui s'adressent les parcours</p>
          <div class="lime-ov-publics">
            <div class="lime-ov-public">
              <strong>Entrepreneurs potentiels</strong>
              <span>Porteurs de projets visant un emploi indépendant.</span>
            </div>
            <div class="lime-ov-public">
              <strong>Diplômés &amp; demandeurs d'emploi</strong>
              <span>Préparation à un emploi salarié durable.</span>
            </div>
            <div class="lime-ov-public">
              <strong>Chefs, gestionnaires &amp; cadres</strong>
              <span>Dirigeants, cadres et agents de maîtrise d'entreprise.</span>
            </div>
            <div class="lime-ov-public">
              <strong>Travailleurs agricoles &amp; artisanaux</strong>
              <span>Actifs du secteur privé moderne et du monde artisanal.</span>
            </div>
          </div>

          <div class="lime-ov-methods">
            <span class="lime-ov-chip">Méthode GERME du BIT</span>
            <span class="lime-ov-chip">TRIE → CREE</span>
            <span class="lime-ov-chip">Gestion axée sur les résultats</span>
            <span class="lime-ov-chip">Immersion en entreprise</span>
            <span class="lime-ov-chip">Partage d'expériences</span>
          </div>
        </div>
      </div>
    </div>

    <div class="pt-2 pb-5 trainings-page trainings-catalog-section">
      <div class="container px-3 px-md-4">
        @include('trainings.partials.catalog-grid', ['items' => $programmes, 'noun' => 'programme'])
      </div>
    </div>
  </section>

  <section
    id="panel-edba"
    class="trainings-panel {{ $tab === 'edba' ? 'is-active' : '' }}"
    role="tabpanel"
    aria-labelledby="tab-edba"
    data-tab-panel="edba"
    @if($tab !== 'edba') hidden @endif
  >
    <div class="pt-3 pb-5">
      <div class="container px-3 px-md-4">
        @include('trainings.partials.edba')
      </div>
    </div>
  </section>
</div>

<script type="application/json" id="trainingsTabCopy">{!! json_encode($copy, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    /* ---------- Recherche dans l'onglet affiché ---------- */
    const input = document.getElementById('trainingsSearch');
    const searchWrap = document.getElementById('trainingsSearchWrap');

    const activePanel = () => document.querySelector('.trainings-panel.is-active');

    const filterItems = () => {
      const panel = activePanel();
      if (!panel) return;

      const items = Array.from(panel.querySelectorAll('[data-training-item]'));
      if (!items.length) return;

      const query = (input ? input.value : '').toString().toLowerCase().trim();
      let visibleCount = 0;

      items.forEach((item) => {
        const haystack = (item.getAttribute('data-search-text') || '').toLowerCase();
        const visible = haystack.includes(query);
        item.classList.toggle('d-none', !visible);
        if (visible) visibleCount += 1;
      });

      const empty = panel.querySelector('[data-search-empty]');
      if (empty) empty.classList.toggle('d-none', visibleCount !== 0 || query === '');
    };

    const resetItems = () => {
      document.querySelectorAll('[data-training-item]').forEach((item) => item.classList.remove('d-none'));
      document.querySelectorAll('[data-search-empty]').forEach((empty) => empty.classList.add('d-none'));
    };

    if (input) {
      input.addEventListener('input', filterItems);
      input.addEventListener('search', filterItems);
    }

    /* ---------- Onglets Entrepreneuriat / EDBA ---------- */
    const tabsWrap = document.querySelector('[data-trainings-tabs]');
    const copyData = document.getElementById('trainingsTabCopy');
    if (!tabsWrap || !copyData) return;

    const tabs = Array.from(tabsWrap.querySelectorAll('[data-tab-target]'));
    const panels = Array.from(document.querySelectorAll('[data-tab-panel]'));
    const glider = tabsWrap.querySelector('.trainings-tabs-glider');
    const copyWrap = document.querySelector('[data-tab-copy]');
    const badge = document.querySelector('[data-tab-badge]');
    const title = document.querySelector('[data-tab-title]');
    const sub = document.querySelector('[data-tab-sub]');
    const copy = JSON.parse(copyData.textContent);
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const tabByName = (name) => tabs.find((tab) => tab.dataset.tabTarget === name) || null;
    const currentTab = () => {
      const active = tabs.find((tab) => tab.classList.contains('is-active'));
      return active ? active.dataset.tabTarget : 'entrepreneuriat';
    };

    // Pastille glissante : évite le "saut" du fond dégradé, impossible à animer en CSS.
    let gliderReady = false;
    const moveGlider = () => {
      const active = tabByName(currentTab());
      if (!glider || !active) return;

      const place = () => {
        glider.style.width = active.offsetWidth + 'px';
        glider.style.height = active.offsetHeight + 'px';
        glider.style.top = active.offsetTop + 'px';
        glider.style.transform = 'translateX(' + active.offsetLeft + 'px)';
      };

      if (!gliderReady) {
        // Premier placement : pas de transition depuis une taille nulle.
        const previous = glider.style.transition;
        glider.style.transition = 'none';
        place();
        tabsWrap.classList.add('has-glider');
        void glider.offsetWidth;
        glider.style.transition = previous;
        gliderReady = true;
        return;
      }

      place();
      tabsWrap.classList.add('has-glider');
    };

    const applyCopy = (name) => {
      const content = copy[name];
      if (!content) return;
      if (badge) badge.textContent = content.badge;
      if (title) title.textContent = content.title;
      if (sub) sub.textContent = content.sub;
      if (input) input.placeholder = content.placeholder;
      // La recherche ne concerne que le catalogue Entrepreneuriat.
      if (searchWrap) searchWrap.hidden = name === 'edba';
    };

    const showPanel = (name) => {
      panels.forEach((panel) => {
        const on = panel.dataset.tabPanel === name;
        panel.hidden = !on;
        panel.classList.toggle('is-active', on);
      });
    };

    const swapCopy = (name) => {
      applyCopy(name);

      if (!copyWrap || reducedMotion) return;
      // Redémarre l'animation d'entrée du bloc texte (titre, sous-titre, badge).
      copyWrap.classList.remove('is-refreshing');
      void copyWrap.offsetWidth;
      copyWrap.classList.add('is-refreshing');
    };

    const activate = (name, mode) => {
      if (!copy[name] || name === currentTab()) return;

      // Mémorisé avant la bascule : la hauteur de page peut changer et faire glisser le scroll.
      const tabsWereAbove = tabsWrap.getBoundingClientRect().bottom < 80;

      tabs.forEach((tab) => {
        const on = tab.dataset.tabTarget === name;
        tab.classList.toggle('is-active', on);
        tab.setAttribute('aria-selected', on ? 'true' : 'false');
        tab.tabIndex = on ? 0 : -1;
      });

      showPanel(name);
      swapCopy(name);
      resetItems();
      if (input) input.value = '';

      window.requestAnimationFrame(moveGlider);

      // Si l'utilisateur avait défilé sous les onglets, on le ramène doucement dessus.
      if (tabsWereAbove) {
        const maxScroll = Math.max(0, document.documentElement.scrollHeight - window.innerHeight);
        const desired = tabsWrap.offsetTop - 96;
        // Page devenue plus courte : on revient en haut plutôt que coller l'onglet sous l'en-tête.
        window.scrollTo({
          top: desired > maxScroll ? 0 : Math.max(0, desired),
          behavior: reducedMotion ? 'auto' : 'smooth'
        });
      }

      if (mode) {
        const link = tabByName(name);
        if (link) window.history[mode + 'State']({ tab: name }, '', link.href);
      }
    };

    tabs.forEach((tab) => {
      tab.tabIndex = tab.classList.contains('is-active') ? 0 : -1;

      tab.addEventListener('click', (event) => {
        // Le lien reste valide sans JS ; avec JS on anime sans recharger la page.
        if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.button !== 0) return;
        event.preventDefault();
        activate(tab.dataset.tabTarget, 'push');
      });

      tab.addEventListener('keydown', (event) => {
        if (event.key !== 'ArrowRight' && event.key !== 'ArrowLeft') return;
        event.preventDefault();
        const index = tabs.indexOf(tab);
        const next = tabs[(index + (event.key === 'ArrowRight' ? 1 : tabs.length - 1)) % tabs.length];
        next.focus();
        activate(next.dataset.tabTarget, 'replace');
      });
    });

    window.addEventListener('popstate', () => {
      const fromUrl = new URLSearchParams(window.location.search).get('tab') === 'edba' ? 'edba' : 'entrepreneuriat';
      const target = window.history.state && window.history.state.tab ? window.history.state.tab : fromUrl;
      if (target === currentTab()) return;

      tabs.forEach((tab) => {
        const on = tab.dataset.tabTarget === target;
        tab.classList.toggle('is-active', on);
        tab.setAttribute('aria-selected', on ? 'true' : 'false');
        tab.tabIndex = on ? 0 : -1;
      });
      showPanel(target);
      swapCopy(target);
      resetItems();
      if (input) input.value = '';
      window.requestAnimationFrame(moveGlider);
    });

    // Position initiale de la pastille (après chargement de la police incluse).
    window.requestAnimationFrame(moveGlider);
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(moveGlider);
    window.addEventListener('resize', moveGlider);
    window.addEventListener('load', moveGlider);
  });
</script>
@endsection
