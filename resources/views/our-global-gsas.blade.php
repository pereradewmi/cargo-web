@extends('components.layout')

@section('content')
    @php
        $globalGsas = [
            [
                'country' => 'Argentina',
                'company' => 'CMS AIRLINE REPRESENTATIVE',
                'email' => 'arturohorton@cmsgsa.com',
                'image' => 'https://eightd.net/wp-content/uploads/2024/04/Argentine-150x150.png.webp',
            ],
            [
                'country' => 'Australia',
                'company' => 'CENTRAIR',
                'email' => 'nalin@centrair.com.au',
                'image' => 'https://eightd.net/wp-content/uploads/2023/08/au-150x150.png',
            ],
            [
                'country' => 'Bulgaria',
                'company' => '4R CARGO',
                'email' => 'pawel.kazmierczak@4rcargo.eu',
                'image' => 'https://eightd.net/wp-content/uploads/2024/04/Bulgaria-150x150.png.webp',
            ],
            [
                'country' => 'Cambodia',
                'company' => 'ECS Group',
                'email' => 's.sin@ecsgroup.aero',
                'image' => 'https://eightd.net/wp-content/uploads/2023/08/Cambodia-150x150.png.webp',
            ],
            [
                'country' => 'Canada',
                'company' => 'TAM GROUP LIMITED',
                'email' => 'rogerzhang@tam.group',
                'image' => 'https://eightd.net/wp-content/uploads/2023/08/Canada-150x150.png.webp',
            ],
[
                'country' => 'Chile',
                'company' => 'CMS AIRLINE REPRESENTATIVE',
                'email' => 'arturohorton@cmsgsa.com',
                'image' => 'https://eightd.net/wp-content/uploads/2024/04/Chile-150x150.png.webp',
            ],
            [
                'country' => 'France',
                'company' => 'CARGO AIRLINES SERVICES',
                'email' => 'paris@cargoairlines.aero',
                'image' => 'https://eightd.net/wp-content/uploads/2023/08/France-150x150.png.webp',
            ],
            [
                'country' => 'Georgia',
                'company' => 'AIR LOGISTICS GROUP',
                'email' => 'tbs@airlogisticsgroup.com',
                'image' => 'https://eightd.net/wp-content/uploads/2024/04/Georgia-150x150.png.webp',
            ],
            [
                'country' => 'Hungary',
                'company' => 'SIMPLY CARGO',
                'email' => 'gergely.honti@r-bag.hu',
                'image' => 'https://eightd.net/wp-content/uploads/2023/08/hungary-150x150.png.webp',
            ],
            [
                'country' => 'Japan',
                'company' => 'U TRANSPORT GLOBAL - JP',
                'email' => 'operation@utijapan.co.jp',
                'image' => 'https://eightd.net/wp-content/uploads/2023/08/Japan-150x150.png.webp',
            ],
            [
                'country' => 'Philippines',
                'company' => 'CARGO AIR RESOURCES',
                'email' => 'rcsantos@tam.com.ph',
                'image' => 'https://eightd.net/wp-content/uploads/2023/08/philippines-150x150.png.webp',
            ],
            [
                'country' => 'Romania',
                'company' => '4R CARGO',
                'email' => 'pawel.kazmierczak@4rcargo.eu',
                'image' => 'https://eightd.net/wp-content/uploads/2024/04/Romania-150x150.png.webp',
            ],
            [
                'country' => 'Rwanda',
                'company' => 'AFRICA DIRECT LIMITED',
                'email' => 'sebastian@africa-direct.net',
                'image' => 'https://eightd.net/wp-content/uploads/2024/04/Rwanda-e1713429277960.png.webp',
            ],
            [
                'country' => 'Slovakia',
                'company' => '4R CARGO',
                'email' => 'pawel.kazmierczak@4rcargo.eu',
                'image' => 'https://eightd.net/wp-content/uploads/2024/04/SLovakia-150x150.webp',
            ],
            [
                'country' => 'South Africa',
                'company' => 'AERO AFRICA - SA',
                'email' => 'jade@aero-africa.com',
                'image' => 'https://eightd.net/wp-content/uploads/2023/08/south-africa-150x150.png.webp',
            ],
            [
                'country' => 'South Korea',
                'company' => 'J BRIDGE WORLD WIDE',
                'email' => 'ariel@jbridgeworldwide.com',
                'image' => 'https://eightd.net/wp-content/uploads/2023/08/south-korea-150x150.png.webp',
            ],
            [
                'country' => 'Spain',
                'company' => 'CRS',
                'email' => 'sergi.suarez@crsarilines.com',
                'image' => 'https://eightd.net/wp-content/uploads/2023/08/spain-150x150.png.webp',
            ],
            [
                'country' => 'Switzerland',
                'company' => 'ECS GROUP - ZRH',
                'email' => 'r.schuepbach@ecsgroup.aero',
                'image' => 'https://eightd.net/wp-content/uploads/2023/08/switzerland-150x150.png.webp',
            ],
            [
                'country' => 'Turkey',
                'company' => 'MES CARGO',
                'email' => 'info@mescargo.com',
                'image' => 'https://eightd.net/wp-content/uploads/2023/08/Turkey-150x150.png.webp',
            ],
        ];
    @endphp

    <section class="page-hero global-gsas-hero">
        <div class="wave-divider-hero" data-negative="false">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" preserveAspectRatio="none">
                <path class="shape-fill" d="M421.9,6.5c22.6-2.5,51.5,0.4,75.5,5.3c23.6,4.9,70.9,23.5,100.5,35.7c75.8,32.2,133.7,44.5,192.6,49.7c23.6,2.1,48.7,3.5,103.4-2.5c54.7-6,106.2-25.6,106.2-25.6V0H0v30.3c0,0,72,32.6,158.4,30.5c39.2-0.7,92.8-6.7,134-22.4c21.2-8.1,52.2-18.2,79.7-24.2C399.3,7.9,411.6,7.5,421.9,6.5z"/>
            </svg>
        </div>
        <div class="container">
            <h1 class="page-title">Our Global GSA's</h1>
        </div>
    </section>

<div class = "container global-gsas-container">
        <section class="global-gsas-section">
        <div class="container">
            <div class="gsa-grid">
                @foreach($globalGsas as $gsa)
                    <article class="gsa-card" tabindex="0">
                        
                        <div class="gsa-card-inner">
                            <div class="gsa-card-face gsa-card-front">
                                <img src="{{ $gsa['image'] }}" alt="{{ $gsa['country'] }} flag" loading="lazy">
                                <h3>{{ $gsa['country'] }}</h3>
                            </div>
                            <div class="gsa-card-face gsa-card-back">
                                <h4>{{ $gsa['company'] }}</h4>
                                <p class="gsa-email">{{ $gsa['email'] }}</p>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
</div>
@endsection
