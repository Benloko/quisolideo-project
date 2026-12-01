@extends('layouts.app')

@section('title', 'Mentions légales — Éditions Qui Soli Deo')
@section('meta_description', "Mentions légales des Éditions Qui Soli Deo : éditeur du site, hébergement, propriété intellectuelle et conditions d'utilisation.")

@section('content')
<section class="page-hero py-4">
  <div class="container-fluid px-3 px-md-4">
    <h1 class="mb-1">Mentions légales</h1>
    <p class="text-muted small mb-0">Informations légales relatives au site des Éditions Qui Soli Deo.</p>
  </div>
</section>

<section class="py-5">
  <div class="container-fluid px-3 px-md-4">
    <div class="row justify-content-center">
      <div class="col-12 col-lg-9">
        <div class="card border-0 shadow-sm" style="border-radius:16px">
          <div class="card-body p-4 p-md-5">
            <p class="text-muted" style="line-height:1.7">
              Les informations ci-dessous seront complétées avec les données officielles de la société et de son hébergeur.
            </p>

            <h2 class="h5 mt-4" style="color:var(--brand-dark);font-weight:800">Éditeur du site</h2>
            <ul class="text-muted">
              <li>Nom / Raison sociale : Éditions Qui Soli Deo</li>
              <li>Adresse : à compléter</li>
              <li>Immatriculation : à compléter</li>
              <li>Email : <a href="mailto:contact@quisolideo.com" style="color:var(--brand-dark);font-weight:700">contact@quisolideo.com</a></li>
            </ul>

            <h2 class="h5 mt-4" style="color:var(--brand-dark);font-weight:800">Hébergement</h2>
            <ul class="text-muted">
              <li>Hébergeur : à compléter</li>
              <li>Adresse de l'hébergeur : à compléter</li>
              <li>Téléphone : à compléter</li>
            </ul>

            <h2 class="h5 mt-4" style="color:var(--brand-dark);font-weight:800">Propriété intellectuelle</h2>
            <p class="text-muted mb-0" style="line-height:1.7">
              L'ensemble des contenus présents sur ce site (textes, visuels, logos et éléments graphiques)
              est protégé par le droit de la propriété intellectuelle. Toute reproduction, représentation,
              modification ou diffusion, totale ou partielle, sans autorisation écrite préalable des
              Éditions Qui Soli Deo est interdite.
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
