@extends('layouts.app')

@section('meta_description', 'RSUD Eka Candrarini, rumah sakit umum daerah Pemerintah Kota Surabaya: layanan unggulan ibu dan anak, 31 klinik rawat jalan, IGD 24 jam, jadwal dokter, dan informasi pelayanan.')

@php
    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'Hospital',
        'name' => $hospital['legal_name'],
        'alternateName' => $hospital['name'],
        'url' => url('/'),
        'logo' => asset('images/brand/icon-512.png'),
        'telephone' => $hospital['contact']['phone'],
        'email' => $hospital['contact']['email'],
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => $hospital['contact']['address'],
            'addressLocality' => $hospital['contact']['city'],
            'addressRegion' => $hospital['contact']['province'],
            'addressCountry' => 'ID',
        ],
        'isAcceptingNewPatients' => true,
        'parentOrganization' => ['@type' => 'GovernmentOrganization', 'name' => $hospital['owner']],
        'sameAs' => array_column($hospital['social'], 'url'),
    ];
@endphp

@push('head')
    <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush

@section('content')
    <div class="homepage">
        @include('pages.home.sections.hero')
        @include('pages.home.sections.quick-access')
        @include('pages.home.sections.overview')
        @include('pages.home.sections.stats')
        @include('pages.home.sections.services')
        @include('pages.home.sections.doctors')
        @include('pages.home.sections.news')
        @include('pages.home.sections.contact')
    </div>
@endsection
