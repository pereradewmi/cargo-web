@extends('components.layout')

@section('content')
    <div class="products-page airfreight-page">
        <section class="page-hero products-hero">
            <div class="wave-divider-hero bottom">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" preserveAspectRatio="none">
                    <path class="shape-fill" d="M421.9,6.5c22.6-2.5,51.5,0.4,75.5,5.3c23.6,4.9,70.9,23.5,100.5,35.7c75.8,32.2,133.7,44.5,192.6,49.7c23.6,2.1,48.7,3.5,103.4-2.5c54.7-6,106.2-25.6,106.2-25.6V0H0v30.3c0,0,72,32.6,158.4,30.5c39.2-0.7,92.8-6.7,134-22.4c21.2-8.1,52.2-18.2,79.7-24.2C399.3,7.9,411.6,7.5,421.9,6.5z"/>
                </svg>
            </div>
            <div class="container">
                <h1 class="page-title">FITS CARGO AIRFREIGHT</h1>
            </div>
        </section>

        <section class="service-section products-service-section svc-right-image">
            <div class="container">
                <div class="service-grid">
                    <div class="service-content animate-on-scroll animate-slideInLeft">
                        <h2 class="section-title">FITS PHARMA</h2>
                        <p>Introducing EightD Pharma, our specialized solution for transporting temperature-sensitive cargo. We offer expert handling and storage options throughout the journey, working with trusted airside warehouse partners to arrange cold storage at transit points. Our commitment to quality and reliability ensures that your cargo arrives in pristine condition.</p>
                    </div>
                    <div class="service-image animate-on-scroll animate-fadeIn">
                        <img src="{{ asset('images/home/pharma.webp') }}" alt="Fits Pharma">
                    </div>
                </div>
            </div>
        </section>

        <section class="service-section products-service-section svc-left-image">
            <div class="container">
                <div class="service-grid">
                    <div class="service-image animate-on-scroll animate-fadeIn">
                        <img src="{{ asset('images/home/courier.webp') }}" alt="Fits Courier">
                    </div>
                    <div class="service-content animate-on-scroll animate-slideInRight">
                        <h2 class="section-title">FITS COURIER (COU)</h2>
                        <p>Our service is designed for safe and efficient transportation of documents and packages, utilizing both online and offline segments and adhering to worldwide standards. Trust us to deliver your cargo securely and reliably.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="service-section products-service-section svc-right-image">
            <div class="container">
                <div class="service-grid">
                    <div class="service-content animate-on-scroll animate-slideInLeft">
                        <h2 class="section-title">FITS FRESH (PER)</h2>
                        <p>Introducing EightD Perishables, our specialized solution for transporting temperature-sensitive cargo. We offer expert handling and storage options throughout the journey, working with trusted airside warehouse partners to arrange cold storage at transit points. Our commitment to quality and reliability ensures that your cargo arrives in pristine condition.</p>
                    </div>
                    <div class="service-image animate-on-scroll animate-fadeIn">
                        <img src="{{ asset('images/home/fresh.webp') }}" alt="Fits Fresh">
                    </div>
                </div>
            </div>
        </section>

        <section class="service-section products-service-section svc-left-image">
            <div class="container">
                <div class="service-grid">
                    <div class="service-image animate-on-scroll animate-fadeIn">
                        <img src="{{ asset('images/home/dg.webp') }}" alt="Fits Hazardous Carriage">
                    </div>
                    <div class="service-content animate-on-scroll animate-slideInRight">
                        <h2 class="section-title">FITS HAZARDOUS CARRIAGE (DG)</h2>
                        <p>At EightD, we prioritize safety when handling hazardous goods under IATA Dangerous Goods Regulations. Safety is our utmost priority and will not be compromised under any circumstance.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="service-section products-service-section svc-right-image">
            <div class="container">
                <div class="service-grid">
                    <div class="service-content animate-on-scroll animate-slideInLeft">
                        <h2 class="section-title">FITS VALUABLE CARGO</h2>
                        <p>Rely on us to handle your most valuable cargo where we offer a range of secure services to ensure that your shipment is transported safely and securely.</p>
                    </div>
                    <div class="service-image animate-on-scroll animate-fadeIn">
                        <img src="{{ asset('images/home/valuable.webp') }}" alt="Fits Valuable Cargo">
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
