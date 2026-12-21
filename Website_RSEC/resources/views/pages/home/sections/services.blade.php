@php($featured = $hospital['featured_services'])

<section class="section services" id="layanan" aria-labelledby="services-title">
    <div class="container">
        <x-section-heading eyebrow="Layanan Unggulan" title="Pendampingan kesehatan ibu dan anak" id="services-title">
            Dua layanan unggulan kami dirancang untuk mendampingi keluarga, sejak
            persiapan kehamilan hingga tumbuh kembang anak.
        </x-section-heading>

        <div class="row g-4 g-lg-5">
            <div class="col-lg-6">
                <article class="services__feature services__feature--ibu">
                    <span class="icon-tile icon-tile--lg icon-tile--rose" aria-hidden="true">
                        <i class="bi bi-person-hearts"></i>
                    </span>
                    <h3>{{ $featured['ibu']['title'] }}</h3>
                    <p>{{ $featured['ibu']['lead'] }}</p>
                    <ul class="services__list">
                        @foreach ($featured['ibu']['items'] as $item)
                            <li><i class="bi bi-check2" aria-hidden="true"></i>{{ $item }}</li>
                        @endforeach
                    </ul>
                    <a href="{{ route('pelayanan.show', 'spesialis') }}" class="link-arrow">
                        Layanan kesehatan ibu
                        <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                </article>
            </div>

            <div class="col-lg-6">
                <article class="services__feature services__feature--anak">
                    <span class="icon-tile icon-tile--lg icon-tile--yellow" aria-hidden="true">
                        <i class="bi bi-balloon-heart"></i>
                    </span>
                    <h3>{{ $featured['anak']['title'] }}</h3>
                    <p>{{ $featured['anak']['lead'] }}</p>
                    <ul class="services__list">
                        @foreach ($featured['anak']['items'] as $item)
                            <li><i class="bi bi-check2" aria-hidden="true"></i>{{ $item }}</li>
                        @endforeach
                    </ul>
                    <a href="{{ route('pelayanan.show', 'spesialis') }}" class="link-arrow">
                        Layanan kesehatan anak
                        <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                </article>
            </div>
        </div>

        <div class="services__others">
            <h3>Pelayanan &amp; penunjang medik</h3>
            <div class="row g-3 g-lg-4">
                @foreach ($hospital['support_services'] as $service)
                    <div class="col-sm-6 col-lg-4">
                        <div class="card-rs card-rs--interactive services__compact">
                            <span class="icon-tile icon-tile--sm" aria-hidden="true">
                                <i class="bi bi-{{ $service['icon'] }}"></i>
                            </span>
                            <div>
                                <h4>
                                    <a href="{{ route('pelayanan.show', $service['slug']) }}" class="stretched-link link-plain">
                                        {{ $service['name'] }}
                                    </a>
                                </h4>
                                @isset($service['note'])
                                    <p>{{ $service['note'] }}</p>
                                @endisset
                            </div>
                            <i class="bi bi-chevron-right" aria-hidden="true"></i>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
