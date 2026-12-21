@extends('layouts.app')

@section('title', 'Kalkulator Kesehatan')
@section('meta_description', 'Hitung indeks massa tubuh (BMI), kebutuhan kalori harian, dan hari perkiraan lahir (HPL) kehamilan.')

@section('content')

    <x-page-hero eyebrow="Alat bantu" title="Kalkulator Kesehatan"
                 lead="Hitung indeks massa tubuh, kebutuhan kalori harian, dan perkiraan tanggal persalinan. Hasilnya perkiraan, bukan pengganti pemeriksaan dokter."
                 :crumbs="['Informasi' => null, 'Kalkulator Kesehatan' => null]"
                 image="images/hero/slide-pelayanan.jpg" icon="calculator">
        <x-slot:panel label="Pilih kalkulator">
            <h2>Pilih kalkulator</h2>
            <ul class="tariff-hero-cats">
                @foreach ($tabs as $key => $tab)
                    <li><a href="#{{ $key }}"><i class="bi bi-{{ $tab['icon'] }}" aria-hidden="true"></i>{{ $tab['label'] }}</a></li>
                @endforeach
            </ul>
        </x-slot:panel>
    </x-page-hero>

    <section class="section section--tight calc" x-data="healthCalculators(@js(array_keys($tabs)))">
        <div class="container">
            <div class="calc-tabs" role="tablist" aria-label="Kalkulator">
                @foreach ($tabs as $key => $tab)
                    <button type="button" role="tab" class="calc-tabs__tab" id="tab-{{ $key }}"
                            aria-controls="panel-{{ $key }}"
                            :aria-selected="tab === '{{ $key }}'" :tabindex="tab === '{{ $key }}' ? 0 : -1"
                            @click="show('{{ $key }}')" @keydown.arrow-right.prevent="step(1)" @keydown.arrow-left.prevent="step(-1)">
                        <i class="bi bi-{{ $tab['icon'] }}" aria-hidden="true"></i>
                        <span class="d-none d-sm-inline">{{ $tab['label'] }}</span>
                        <span class="d-sm-none">{{ $tab['short'] }}</span>
                    </button>
                @endforeach
            </div>

            {{-- ================================================= BMI --}}
            <div class="calc-panel" role="tabpanel" id="panel-bmi" aria-labelledby="tab-bmi" x-show="tab === 'bmi'">
                <form class="calc-form" @submit.prevent>
                    <h2>Indeks Massa Tubuh (BMI)</h2>
                    <p class="calc-form__lead">Untuk dewasa usia 18 tahun ke atas, bukan untuk ibu hamil.</p>
                    <div class="form-grid">
                        <x-field for="bmi-weight" label="Berat badan (kg)" required>
                            <input id="bmi-weight" type="number" class="input-rs" x-model.number="bmi.weight" min="20" max="300" step="0.1" inputmode="decimal" placeholder="60">
                        </x-field>
                        <x-field for="bmi-height" label="Tinggi badan (cm)" required>
                            <input id="bmi-height" type="number" class="input-rs" x-model.number="bmi.height" min="100" max="250" step="0.1" inputmode="decimal" placeholder="160">
                        </x-field>
                    </div>
                </form>

                <div class="calc-result" aria-live="polite">
                    <template x-if="bmiResult()">
                        <div>
                            <p class="calc-result__label">BMI Anda</p>
                            <p class="calc-result__value"><span x-text="bmiResult().value"></span></p>
                            <p class="calc-result__badge" :class="'is-' + bmiResult().tone" x-text="bmiResult().label"></p>

                            <div class="bmi-scale" aria-hidden="true">
                                <span class="bmi-scale__marker" :style="`left: ${bmiResult().position}%`"></span>
                                <span class="is-under"></span><span class="is-normal"></span><span class="is-over"></span><span class="is-obese"></span>
                            </div>
                            <div class="bmi-scale__labels" aria-hidden="true"><span>17</span><span>18,5</span><span>25</span><span>27</span></div>

                            <p class="calc-result__text">
                                Berat badan normal untuk tinggi Anda sekitar
                                <strong x-text="bmiResult().ideal"></strong>.
                            </p>
                        </div>
                    </template>
                    <template x-if="!bmiResult()">
                        <p class="calc-result__empty">Isi berat dan tinggi badan untuk melihat hasil.</p>
                    </template>
                </div>

                <p class="calc-source">Klasifikasi: Kementerian Kesehatan RI (P2PTM) — kurus &lt; 18,5; normal 18,5–25,0; gemuk &gt; 25,0–27,0; obesitas &gt; 27,0.</p>
            </div>

            {{-- ================================================= Kalori --}}
            <div class="calc-panel" role="tabpanel" id="panel-kalori" aria-labelledby="tab-kalori" x-show="tab === 'kalori'" x-cloak>
                <form class="calc-form" @submit.prevent>
                    <h2>Kebutuhan Kalori Harian</h2>
                    <p class="calc-form__lead">Untuk dewasa 18–80 tahun yang tidak sedang hamil atau menyusui.</p>
                    <div class="form-grid">
                        <fieldset class="field form-grid__full">
                            <legend class="field__label">Jenis kelamin</legend>
                            <div class="segmented">
                                <label class="segmented__option"><input type="radio" value="L" x-model="cal.gender"><span>Laki-laki</span></label>
                                <label class="segmented__option"><input type="radio" value="P" x-model="cal.gender"><span>Perempuan</span></label>
                            </div>
                        </fieldset>
                        <x-field for="cal-age" label="Usia (tahun)" required>
                            <input id="cal-age" type="number" class="input-rs" x-model.number="cal.age" min="18" max="80" inputmode="numeric" placeholder="30">
                        </x-field>
                        <x-field for="cal-weight" label="Berat badan (kg)" required>
                            <input id="cal-weight" type="number" class="input-rs" x-model.number="cal.weight" min="30" max="300" step="0.1" inputmode="decimal" placeholder="60">
                        </x-field>
                        <x-field for="cal-height" label="Tinggi badan (cm)" required>
                            <input id="cal-height" type="number" class="input-rs" x-model.number="cal.height" min="120" max="250" step="0.1" inputmode="decimal" placeholder="160">
                        </x-field>
                        <x-field for="cal-activity" label="Aktivitas harian" required>
                            <select id="cal-activity" class="input-rs" x-model.number="cal.activity">
                                <template x-for="a in activities" :key="a.value">
                                    <option :value="a.value" x-text="a.label" :selected="a.value === cal.activity"></option>
                                </template>
                            </select>
                        </x-field>
                    </div>
                </form>

                <div class="calc-result" aria-live="polite">
                    <template x-if="calResult()">
                        <div>
                            <p class="calc-result__label">Untuk mempertahankan berat badan</p>
                            <p class="calc-result__value"><span x-text="calResult().maintain"></span> <small>kkal/hari</small></p>
                            <dl class="calc-result__rows">
                                <div><dt>Menurunkan berat badan (±0,5 kg/minggu)</dt><dd x-text="calResult().lose + ' kkal'"></dd></div>
                                <div><dt>Menaikkan berat badan</dt><dd x-text="calResult().gain + ' kkal'"></dd></div>
                                <div><dt>Metabolisme basal (BMR)</dt><dd x-text="calResult().bmr + ' kkal'"></dd></div>
                            </dl>
                        </div>
                    </template>
                    <template x-if="!calResult()">
                        <p class="calc-result__empty">Lengkapi usia, berat, dan tinggi badan untuk melihat hasil.</p>
                    </template>
                </div>

                <p class="calc-source">Rumus Mifflin–St Jeor dikali faktor aktivitas. Untuk program diet atau penyakit tertentu, konsultasikan ke <a href="{{ route('pendaftaran.janji-temu', ['klinik' => 'gizi']) }}">Klinik Gizi</a>.</p>
            </div>

            {{-- ================================================= HPL --}}
            <div class="calc-panel" role="tabpanel" id="panel-kehamilan" aria-labelledby="tab-kehamilan" x-show="tab === 'kehamilan'" x-cloak>
                <form class="calc-form" @submit.prevent>
                    <h2>Taksiran Persalinan (HPL)</h2>
                    <p class="calc-form__lead">Dihitung dari hari pertama haid terakhir (HPHT).</p>
                    <div class="form-grid">
                        <x-field for="hpl-lmp" label="Hari pertama haid terakhir" required>
                            <input id="hpl-lmp" type="date" class="input-rs" x-model="hpl.lmp" :max="today" :min="minLmp">
                        </x-field>
                        <x-field for="hpl-cycle" label="Panjang siklus haid (hari)" hint="Umumnya 28 hari." required>
                            <input id="hpl-cycle" type="number" class="input-rs" x-model.number="hpl.cycle" min="21" max="45" inputmode="numeric" aria-describedby="hpl-cycle-hint">
                        </x-field>
                    </div>
                </form>

                <div class="calc-result" aria-live="polite">
                    <template x-if="hplResult()">
                        <div>
                            <p class="calc-result__label">Hari perkiraan lahir</p>
                            <p class="calc-result__value calc-result__value--date" x-text="hplResult().due"></p>
                            <p class="calc-result__badge is-normal" x-text="hplResult().age"></p>

                            <div class="preg-bar" aria-hidden="true">
                                <span :style="`width: ${hplResult().progress}%`"></span>
                                <i style="left: 35%"></i><i style="left: 70%"></i>
                            </div>
                            <div class="preg-bar__labels" aria-hidden="true"><span>Trimester 1</span><span>Trimester 2</span><span>Trimester 3</span></div>

                            <dl class="calc-result__rows">
                                <div><dt>Trimester 2 mulai</dt><dd x-text="hplResult().t2"></dd></div>
                                <div><dt>Trimester 3 mulai</dt><dd x-text="hplResult().t3"></dd></div>
                                <div><dt>Cukup bulan (37 minggu)</dt><dd x-text="hplResult().term"></dd></div>
                            </dl>
                        </div>
                    </template>
                    <template x-if="!hplResult()">
                        <p class="calc-result__empty" x-text="hpl.lmp ? 'Tanggal HPHT di luar rentang kehamilan (maksimal 44 minggu yang lalu).' : 'Isi tanggal HPHT untuk melihat hasil.'"></p>
                    </template>
                </div>

                <p class="calc-source">
                    Aturan Naegele (HPHT + 280 hari, disesuaikan panjang siklus). Hanya sekitar 5% bayi lahir tepat pada HPL; USG trimester pertama memberi perkiraan yang lebih akurat.
                    <a href="{{ route('pendaftaran.janji-temu', ['klinik' => 'obgyn']) }}">Buat janji dengan dokter kandungan</a>.
                </p>
            </div>
        </div>
    </section>

@endsection
