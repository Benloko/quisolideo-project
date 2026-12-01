@php
  $items = $items ?? collect();
  $noun = $noun ?? 'formation';
@endphp

<div class="row g-4">
  @forelse($items as $idx => $t)
    @php
      $summary = $t->short_description ?: strip_tags((string) $t->content);
      $isLimeEqd = \Illuminate\Support\Str::startsWith((string) $t->slug, 'lime-eqd-');
      $hasPrice = !empty($t->price) && (float) $t->price > 0;

      // Visuel : image du parcours si le fichier existe, sinon photo dédiée,
      // sinon couverture de marque illustrée.
      $coverPath = $t->image ? ltrim((string) $t->image, '/') : null;
      $coverUrl = $coverPath && is_file(public_path($coverPath)) ? '/'.$coverPath : null;
      if (! $coverUrl) {
          $photo = 'assets/trainings/'.$t->slug.'.webp';
          $coverUrl = is_file(public_path($photo)) ? asset($photo) : null;
      }
      if (! $coverUrl) {
          $fallback = 'assets/covers/'.$t->slug.'.svg';
          $coverUrl = is_file(public_path($fallback)) ? asset($fallback) : null;
      }
    @endphp

    <div
      class="col-12 col-md-6 col-xl-4"
      data-training-item
      data-search-text="{{ \Illuminate\Support\Str::lower((string) ($t->title.' '.strip_tags($summary))) }}"
    >
      <a href="{{ route('trainings.show', $t->slug) }}" class="training-catalog-card" style="--i:{{ $idx }}">
        <div class="training-catalog-media">
          @if($coverUrl)
            <img src="{{ $coverUrl }}" alt="{{ $t->title }} — visuel du parcours" loading="lazy" decoding="async" />
          @else
            <div class="training-catalog-placeholder" aria-hidden="true"></div>
          @endif
          <span class="training-catalog-kicker">{{ $isLimeEqd ? 'Programme LIME / EQD' : 'Formation' }}</span>
        </div>

        <div class="training-catalog-body">
          <h3 class="training-catalog-title">{{ $t->title }}</h3>
          <p class="training-catalog-desc mb-0">{{ \Illuminate\Support\Str::limit($summary, 140) }}</p>

          <div class="training-catalog-meta">
            <span class="training-catalog-chip">
              @if(!empty($t->seats) && (int) $t->seats > 0)
                {{ (int) $t->seats }} places
              @else
                Places sur demande
              @endif
            </span>
            <span class="training-catalog-chip">Sur inscription</span>
          </div>

          <div class="training-catalog-foot">
            <span class="training-catalog-price">
              @if($hasPrice)
                {{ number_format((float) $t->price, 0, ',', ' ') }} FCFA
              @else
                Tarif sur demande
              @endif
            </span>
            <span class="training-catalog-cta">Voir les détails</span>
          </div>
        </div>
      </a>
    </div>
  @empty
    <div class="col-12">
      <div class="alert alert-secondary mb-0">Aucun{{ $noun === 'formation' ? 'e' : '' }} {{ $noun }} disponible pour le moment.</div>
    </div>
  @endforelse
</div>

<div class="alert alert-light border d-none mt-4 mb-0" data-search-empty>Aucun résultat pour cette recherche.</div>
