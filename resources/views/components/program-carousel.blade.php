@props(['programItems', 'autoplay' => true, 'autoplayInterval' => 3500])

@php
    $carouselCount = $programItems->count();
    $initialCarouselIndex = min(2, max(0, $carouselCount - 1));
    $canAutoplay = $autoplay && $carouselCount >= 2;
@endphp

<div class="program-carousel"
    data-program-carousel
    data-program-autoplay="{{ $canAutoplay ? 'true' : 'false' }}"
    data-program-autoplay-interval="{{ (int) $autoplayInterval }}"
    tabindex="0"
    aria-label="Navigasi katalog program">
    <div class="program-stage" data-program-stage role="region" aria-roledescription="carousel" aria-label="Program pelatihan">
        @foreach($programItems as $index => $program)
            @php
                $slideDistance = abs($index - $initialCarouselIndex);
                $stateClass = $slideDistance === 0 ? ' is-active' : ($slideDistance === 1 ? ' is-near' : ' is-far');
                $numLabel = str_pad((string) $program->number, 2, '0', STR_PAD_LEFT);
            @endphp
            <article class="program-slide{{ $stateClass }}" data-program-slide data-title="{{ $program->title }}">
                <a class="program-slide-link" href="{{ route('programs.show', $program->slug) }}">
                    <img class="program-slide-image" src="{{ \App\Support\Formatters::safeAssetOrUrl($program->image) }}" alt="{{ $program->title }}" loading="lazy" decoding="async">
                    <span class="program-slide-shade" aria-hidden="true"></span>
                    <span class="program-slide-number">{{ $numLabel }}</span>
                    <span class="program-slide-copy">
                        <span class="program-slide-category">{{ $program->category }}</span>
                        <span class="program-slide-title">{{ $program->title }}</span>
                        <span class="program-slide-subtitle">{{ $program->subtitle }}</span>
                        <span class="program-slide-cta">
                            <span>Lihat detail</span>
                            <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                        </span>
                    </span>
                </a>
            </article>
        @endforeach
    </div>

    <div class="program-carousel-footer">
        <p class="program-carousel-status" data-program-status aria-live="{{ $canAutoplay ? 'off' : 'polite' }}">Program {{ $initialCarouselIndex + 1 }} dari {{ $carouselCount }}</p>

        <div class="program-carousel-controls">
            <div class="program-carousel-dots" role="group" aria-label="Pilih program">
                @foreach($programItems as $index => $program)
                    <button class="program-carousel-dot{{ $index === $initialCarouselIndex ? ' is-active' : '' }}"
                        type="button"
                        data-program-dot="{{ $index }}"
                        aria-label="Tampilkan {{ $program->title }}"
                        aria-pressed="{{ $index === $initialCarouselIndex ? 'true' : 'false' }}"></button>
                @endforeach
            </div>

            <div class="program-carousel-arrows">
                <button type="button"
                    class="program-carousel-nav"
                    data-program-prev
                    aria-label="Geser ke program sebelumnya">
                    <i data-lucide="chevron-left" class="h-4 w-4"></i>
                </button>
                <button type="button"
                    class="program-carousel-nav"
                    data-program-next
                    aria-label="Geser ke program berikutnya">
                    <i data-lucide="chevron-right" class="h-4 w-4"></i>
                </button>
            </div>
        </div>
    </div>
</div>
