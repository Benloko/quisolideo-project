{{-- Contenu de la plaquette « Executive Doctorate in Business Administration » (ASMP) --}}
@php
  // Intervenants : portraits officiels extraits de la plaquette (pages 3 et 4).
  $edbaFaculty = [
    ['jacques-igalens', 'Jacques IGALENS', "Professeur à l'Université de Toulouse 1 Capitole"],
    ['jean-michel-plane', 'Jean-Michel PLANE', 'Professeur à l’Université Paul-Valéry Montpellier'],
    ['yvon-pesqueux', 'Yvon PESQUEUX', 'Professeur au CNAM Paris'],
    ['faouzi-bensebaa', 'Faouzi BENSEBAA', "Professeur à l'Université Paris 8"],
    ['marc-bidan', 'Marc BIDAN', "Professeur à l'Université de Nantes"],
    ['gwenoelle-oruezabala', 'Gwenoëlle ORUEZABALA', 'Maître de conférence à l’Université de Grenoble'],
    ['jean-paul-tchankam', 'Jean-Paul TCHANKAM', 'Professeur senior à KEDGE Bordeaux'],
    ['aline-scouarnec', 'Aline SCOUARNEC', "Professeure à l'Université de Caen"],
    ['chafik-bentaleb', 'Chafik BENTALEB', "Professeur à l'Université de Marrakech"],
  ];

  // Les intervenants ci-dessus sont aussi membres du conseil : on ne les répète
  // pas dans la liste du conseil scientifique.
  $facultyNames = collect($edbaFaculty)->pluck(1)->all();
  $edbaCouncil = [
    ['Faouzi BENSEBAA', 'Université Paris-Est', 'France'],
    ['Chafik BENTALEB', 'Université de Marrakech', 'Maroc'],
    ['Houcine BERBOU', 'ENCG Settat', 'Maroc'],
    ['Charles Henri BESSEYRE HORTS', 'HEC Paris (professeur émérite)', 'France'],
    ['Marc BONNET', 'Université de Lyon III', 'France'],
    ['Aliouat BOUALEM', 'Université de Nice-Sophia', 'France'],
    ['André BOYET', 'Université de Nice-Sophia (professeur émérite)', 'France'],
    ['Jian CHEN', 'Université Renmin de Pékin', 'Chine'],
    ['Jean-Yves DUYCK', 'Université de La Rochelle (professeur émérite)', 'France'],
    ['Mohamed GOAIED', 'Université de Tunis', 'Tunisie'],
    ['Jacques IGALENS', 'Université de Toulouse Capitole', 'France'],
    ['Emmanuel KAMDEM', 'Université de Douala', 'Cameroun'],
    ['Assya KHIAT', "Université d'Oran", 'Algérie'],
    ['Alain LEMPEREUR', 'Université Brandeis de Boston', 'États-Unis'],
    ['Samuel MERCIER', 'Université de Bourgogne', 'France'],
    ['Maria NICULESCU', 'ESFAM, Sofia', 'Bulgarie'],
    ['Jacques ORSONI', 'Université de Corse (professeur émérite)', 'France'],
    ['Jean-Marie MORETTI', 'ESSEC Paris', 'France'],
    ['Yvon PESQUEUX', 'CNAM Paris', 'France'],
    ['Jean-Michel PLANE', 'Université de Montpellier III', 'France'],
    ['Henri SAVAL', 'Université de Lyon III (professeur émérite)', 'France'],
    ['Aline SCOUARNEC', 'Université de Caen', 'France'],
    ['François SILVA', 'Kedge BS', 'France'],
    ['Jean-Paul TCHANKAM', 'Kedge BS', 'France'],
    ['Michel TREMBLAY', 'HEC Montréal', 'Canada'],
    ['Véronique ZARDET', 'Université de Lyon III', 'France'],
    ['Riadh ZGHAL', 'Université de Sfax (professeur émérite)', 'Tunisie'],
  ];
  $edbaCouncilOthers = array_values(array_filter(
    $edbaCouncil,
    fn ($member) => ! in_array($member[0], $facultyNames, true)
  ));
@endphp

<div class="edba">

  {{-- Présentation --}}
  <section class="edba-hero reveal">
    <div class="edba-hero-copy">
      <span class="edba-kicker">Executive DBA — ASMP-France</span>
      <h2 class="edba-hero-title">Le Doctorat des Dirigeants et Experts de haut niveau</h2>
      <p class="edba-hero-lead">
        Un cursus international de niveau BAC+8, conçu et validé par un conseil scientifique
        composé de professeurs d'universités reconnues au plan international.
      </p>
      <div class="edba-hero-meta" aria-label="Informations clés du programme">
        <span><strong>BAC+8</strong><small>Niveau du diplôme</small></span>
        <span><strong>2 ans</strong><small>Durée du cursus</small></span>
        <span><strong>ASMP</strong><small>Partenaire académique</small></span>
      </div>
      <p class="edba-partners">
        Académie des Sciences du Management de Paris (ASMP) — Institut des Études d'Administration
        et de Management de Paris
      </p>
    </div>
  </section>

  {{-- Atouts du programme --}}
  <section class="edba-section reveal" data-reveal-delay="80">
    <h3 class="edba-h3">Les atouts du programme</h3>
    <div class="edba-card-grid">
      <article class="edba-card">
        <span class="edba-card-num">01</span>
        <h4>Un pont entre l'entreprise et la recherche</h4>
        <p>
          L'expérience des managers et la maîtrise méthodologique des enseignants-chercheurs se
          combinent pour éclairer la décision organisationnelle.
        </p>
      </article>
      <article class="edba-card">
        <span class="edba-card-num">02</span>
        <h4>Un parcours vers le doctorat d'État</h4>
        <p>
          Executive DBA, Ph.D et doctorat de recherche théorique sont des diplômes de niveau BAC+8.
          Les docteurs EDBA peuvent poursuivre une carrière de chercheur universitaire.
        </p>
      </article>
      <article class="edba-card">
        <span class="edba-card-num">03</span>
        <h4>Une évolution vers l'agrégation</h4>
        <p>
          Après l'EDBA, un doctorat en Sciences de Gestion peut ouvrir la voie à l'agrégation,
          selon les procédures en vigueur du CAMES.
        </p>
      </article>
    </div>
  </section>

  {{-- Programme --}}
  <section class="edba-section reveal" data-reveal-delay="100">
    <h3 class="edba-h3">Programme de l'EDBA</h3>
    <p class="edba-intro">
      Le programme alterne séminaires animés par des professeurs de haute qualité et suivi
      personnalisé par un directeur de thèse. Il conduit le participant d'une problématique
      d'entreprise à des recommandations opérationnelles, puis à une soutenance publique en fin
      de deuxième année.
    </p>

    <div class="edba-timeline">
      <article class="edba-phase">
        <span class="edba-phase-tag">Année 1 · Semestre 1</span>
        <h4>Les fondamentaux de la recherche en Sciences de Gestion</h4>
        <p>
          Formuler et conduire une recherche doctorale professionnelle : choisir un sujet,
          construire la problématique et les hypothèses, conduire la revue de littérature et
          maîtriser les méthodes de collecte et de traitement des données.
        </p>
        <ul class="edba-seminars">
          <li><strong>S1</strong> Introduction à la recherche en Sciences de Gestion</li>
          <li><strong>S2</strong> Conceptualisation et épistémologie</li>
          <li><strong>S3</strong> Approche méthodologique et design de la recherche</li>
          <li><strong>S4</strong> Communication de la recherche et tutorat</li>
        </ul>
        <p class="edba-phase-note">
          Le séminaire S4 conclut la phase méthodologique : présentation des travaux, définition
          des problématiques et affectation du directeur de thèse.
        </p>
      </article>

      <article class="edba-phase">
        <span class="edba-phase-tag">Année 1 · Semestre 2</span>
        <h4>Lancement de la phase empirique de la thèse</h4>
        <p>
          Mise en œuvre des méthodologies retenues : entretiens en entreprise, analyse de contenu,
          études de cas, recherche-action, démarche socio-économique ISEOR, analyse des discours,
          régressions, corrélations et équations structurelles. Un suivi mensuel est assuré par
          le directeur de thèse.
        </p>
        <ul class="edba-seminars">
          <li><strong>S5</strong> Approfondissement méthodologique — approches qualitatives</li>
          <li><strong>S6</strong> Approfondissement méthodologique — approches quantitatives</li>
          <li><strong>S7</strong> Diffusion et publications académiques</li>
        </ul>
      </article>

      <article class="edba-phase">
        <span class="edba-phase-tag">Deuxième année</span>
        <h4>Recherches, rédaction et soutenance</h4>
        <p>
          La deuxième année est consacrée aux recherches, à l'encadrement, à la rédaction puis à
          la soutenance des thèses EDBA dans les locaux de l'Académie des Sciences du Management
          de Paris, en France.
        </p>
      </article>
    </div>
  </section>

  {{-- Équipe académique : une seule section, sans doublon de noms --}}
  <section class="edba-section reveal" data-reveal-delay="120">
    <h3 class="edba-h3">L'équipe académique</h3>
    <p class="edba-intro">
      Des professeurs titulaires d'universités reconnues internationalement accompagnent les
      participants dans une démarche de recherche scientifique appliquée à leur organisation.
    </p>

    <h4 class="edba-subtitle">Direction du conseil scientifique</h4>
    <div class="edba-leads edba-leads--feature">
      <article class="edba-lead edba-lead--feature">
        <div class="edba-lead-media">
          <img src="{{ asset('assets/edba/people/jean-marie-peretti.webp') }}" width="270" height="263" alt="Portrait du professeur Jean-Marie Peretti" decoding="async">
        </div>
        <div class="edba-lead-copy">
          <span class="edba-lead-index" aria-hidden="true">01</span>
          <strong>Jean-Marie PERETTI</strong>
          <span>Président du Conseil scientifique de l'ASMP-France</span>
        </div>
      </article>
      <article class="edba-lead edba-lead--feature">
        <div class="edba-lead-media">
          <img src="{{ asset('assets/edba/people/soufyane-frimousse.webp') }}" width="394" height="382" alt="Portrait du professeur Soufyane Frimousse" decoding="async">
        </div>
        <div class="edba-lead-copy">
          <span class="edba-lead-index" aria-hidden="true">02</span>
          <strong>Soufyane FRIMOUSSE</strong>
          <span>Secrétaire général de l'ASMP-France</span>
        </div>
      </article>
    </div>

    <h4 class="edba-subtitle">Intervenants du programme</h4>
    <div class="edba-people">
      @foreach($edbaFaculty as [$photo, $person, $role])
        <article class="edba-person">
          <div class="edba-lead-media">
            <img src="{{ asset('assets/edba/people/'.$photo.'.webp') }}" width="320" height="360" alt="Portrait de {{ $person }}" decoding="async">
          </div>
          <div class="edba-lead-copy">
            <strong>{{ $person }}</strong>
            <span>{{ $role }}</span>
          </div>
        </article>
      @endforeach
    </div>

    <h4 class="edba-subtitle">Autres membres du conseil scientifique</h4>
    <p class="edba-note">
      Ces professeurs complètent l'équipe académique du programme.
    </p>
    <div class="edba-council">
      @foreach($edbaCouncilOthers as [$person, $institution, $country])
        <article class="edba-council-card">
          <strong>{{ $person }}</strong>
          <span>{{ $institution }}</span>
          <small>{{ $country }}</small>
        </article>
      @endforeach
    </div>
  </section>

  {{-- Coordination académique --}}
  <section class="edba-section reveal" data-reveal-delay="140">
    <h3 class="edba-h3">Coordination académique des sites</h3>
    <div class="edba-leads">
      <div class="edba-lead edba-lead--photo">
        <img src="{{ asset('assets/edba/people/adja-anasse.webp') }}" width="137" height="144" alt="Portrait du professeur Adja Anassé Augustin Anasse" decoding="async">
        <div>
          <strong>Professeur Adja Anassé Augustin ANASSE</strong>
          <span>Directeur scientifique — zone UEMOA · Université de Bouaké, Côte d'Ivoire</span>
        </div>
      </div>
      <div class="edba-lead edba-lead--photo">
        <img src="{{ asset('assets/edba/people/nadedjo-bigou-lare.webp') }}" width="181" height="193" alt="Portrait du professeur Nadédjo Bigou-Laré" decoding="async">
        <div>
          <strong>Professeur Nadédjo BIGOU-LARÉ</strong>
          <span>Coordonnateur académique · Université de Lomé, Togo</span>
        </div>
      </div>
      <div class="edba-lead">
        <strong>Lassana TIOTÉ</strong>
        <span>Enseignant-chercheur, CESAG Dakar, Sénégal</span>
      </div>
    </div>
  </section>

  {{-- Admission et inscription --}}
  <section class="edba-section edba-split reveal" data-reveal-delay="160">
    <div>
      <h3 class="edba-h3">Conditions d'admission</h3>
      <ul class="edba-list">
        <li>Être titulaire d'un MBA ou d'un diplôme équivalent : Master 2 en sciences de gestion, école de commerce, école d'ingénieur, etc.</li>
        <li>Justifier d'une expérience significative en entreprise ou en organisation, au moins à un poste de management.</li>
        <li>Remplir le dossier d'inscription en précisant, le cas échéant, son projet de recherche.</li>
        <li>L'admission est prononcée par le jury après examen du dossier.</li>
      </ul>
    </div>
    <div>
      <h3 class="edba-h3">Frais de scolarité</h3>
      <p class="edba-intro">
        L'inscription comprend les séminaires de regroupement en présentiel, le suivi
        individualisé par un directeur de thèse, l'accompagnement par un professeur visitant
        lors des séminaires et la valise pédagogique de chaque doctorant.
      </p>
      <h4 class="edba-subtitle">Couverture géographique</h4>
      <p class="edba-intro mb-0">
        Les candidats peuvent s'inscrire directement à l'ASMP depuis leur pays de résidence.
      </p>
    </div>
  </section>

  {{-- Contacts --}}
  <section class="edba-section reveal" data-reveal-delay="180">
    <h3 class="edba-h3">Contacts</h3>
    <div class="edba-contacts">
      <div class="edba-contact">
        <span class="edba-contact-label">Références au Bénin</span>
        <strong>Docteur HOUNKPONOU Jésutin Herman</strong>
        <span>Tél et WhatsApp :
          <a href="tel:+2290197340020">+229 01 97 34 00 20</a> /
          <a href="tel:+2290144255472">+229 01 44 25 54 72</a>
        </span>
        <span>Site web : <a href="https://www.quisolideo.com" target="_blank" rel="noopener">www.quisolideo.com</a></span>
      </div>
      <div class="edba-contact">
        <span class="edba-contact-label">Références en France</span>
        <strong>Professeur Soufyane FRIMOUSSE</strong>
        <span>Secrétaire général de l'ASMP</span>
        <span>WhatsApp : +33 62 94 41 27 5</span>
        <span>Site web : <a href="https://www.asm-paris.org" target="_blank" rel="noopener">www.asm-paris.org</a></span>
      </div>
    </div>
  </section>

  <div class="edba-cta">
    <p>Un projet de thèse ou une question sur l'admission ?</p>
    <a class="btn btn-light" href="{{ route('contact') }}">Nous écrire</a>
  </div>
</div>
