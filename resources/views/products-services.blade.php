@extends('components.layout')
@section('content')
    <div class="products-page">
        <!-- Page Hero Section -->
        <section class="page-hero products-hero">
            <div class="wave-divider-hero bottom">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" preserveAspectRatio="none">
                    <path class="shape-fill" d="M421.9,6.5c22.6-2.5,51.5,0.4,75.5,5.3c23.6,4.9,70.9,23.5,100.5,35.7c75.8,32.2,133.7,44.5,192.6,49.7c23.6,2.1,48.7,3.5,103.4-2.5c54.7-6,106.2-25.6,106.2-25.6V0H0v30.3c0,0,72,32.6,158.4,30.5c39.2-0.7,92.8-6.7,134-22.4c21.2-8.1,52.2-18.2,79.7-24.2C399.3,7.9,411.6,7.5,421.9,6.5z"/>
                </svg>
            </div>
            <div class="container">
                <h1 class="page-title">PRODUCTS & SERVICES</h1>
            </div>
        </section>
        
        <!-- EightD Airfreight Section -->
        <section class="service-section products-service-section svc-right-image">
            <div class="container">
                <div class="service-grid">
                    <div class="service-content animate-on-scroll animate-slideInLeft">
                        <h2 class="section-title"><a href="{{ route('air-freight') }}">EightD AIRFREIGHT</a></h2>
                        <p>EightD Air Freight is a reliable and efficient service for the transportation of non-hazardous general freight (GCR). Our service offers a balanced combination of affordability, fast delivery, and global coverage to ensure prompt and dependable delivery of your goods. With our worldwide network, we provide expert handling and support throughout the transportation process.</p>
                        <a href="{{ route('air-freight') }}" class="btn btn-primary btn-square products-view-more">View more</a>
                    </div>
                    <div class="service-image">
                        <div class="airfreight-showcase" aria-label="EightD Airfreight">
                            <img class="airfreight-slide active" src="{{ asset('images/home/pharma.webp') }}" alt="Airfreight Pharma Cargo">
                            <img class="airfreight-slide" src="{{ asset('images/home/courier.webp') }}" alt="Airfreight Courier Cargo">
                            <img class="airfreight-slide" src="{{ asset('images/home/fresh.webp') }}" alt="Airfreight Fresh Cargo">
                            <img class="airfreight-slide" src="{{ asset('images/home/dg.webp') }}" alt="Airfreight Dangerous Goods Cargo">
                            <img class="airfreight-slide" src="{{ asset('images/home/valuable.webp') }}" alt="Airfreight Valuable Cargo">
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- TCM Services Section -->
        <section class="service-section products-service-section svc-left-image">
            <div class="container">
                <div class="service-grid">
                    <div class="service-image animate-on-scroll animate-fadeIn">
                        <img src="{{ asset('images/home/tcm.webp') }}" alt="TCM Services">
                    </div>
                    <div class="service-content animate-on-scroll animate-slideInRight">
                        <h2 class="section-title">TCM - TOTAL CARGO MANAGEMENT SERVICES</h2>
                        <p>As a TCM Service Provider for FitsAir, we offer comprehensive cargo solutions. With our extensive expertise and industry knowledge, we have consistently delivered exceptional cargo management solutions to meet diverse customer needs.</p>
                        <p>Our TCM services encompass seamless logistics, efficient handling, and reliable transportation, ensuring the smooth flow of goods and maximizing supply chain efficiency.</p>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- GSA Services Section -->
        <section class="service-section products-service-section svc-right-image">
            <div class="container">
                <div class="service-grid">
                    <div class="service-content animate-on-scroll animate-slideInLeft">
                        <h2 class="section-title">GSA SERVICES</h2>
                        <p>As a special branch, EightD serves as a General Sales Agent for Cargo (GSA) and represents multiple prime carriers, leveraging strong relationships built with local carriers and freight forwarders through offices in each station.</p>
                        <p>We manage over 3 million kilos per year and represent several leading airline principals in Sri Lanka, Bangladesh, the United Arab Emirates and Hong Kong.</p>
                        <p>We hold the exclusive Cargo GSA role for Air Seychelles and Astral Aviation in Sri Lanka and act as a Sub GSA Cargo for Condor Airlines in the Maldives and Seychelles.</p>
                    </div>
                    <div class="service-image animate-on-scroll animate-fadeIn">
                        <img src="{{ asset('images/home/gsa.webp') }}" alt="GSA Services">
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Onboard Courier Services Section -->
        <section class="service-section products-service-section svc-left-image">
            <div class="container">
                <div class="service-grid">
                    <div class="service-image animate-on-scroll animate-fadeIn">
                        <img src="{{ asset('images/home/onboard.webp') }}" alt="Onboard Courier Services">
                    </div>
                    <div class="service-content animate-on-scroll animate-slideInRight">
                        <h2 class="section-title">ONBOARD COURIER SERVICES</h2>
                        <p>Our Wings On Board Courier is a trusted and authorized GSA for Wings OBC in Sri Lanka, Maldives and Bangladesh. With a strong global network of onboard carriers, we specialize in delivering time-critical items swiftly and efficiently.</p>
                        <p>Our services cater to various industries, including Emergency Solutions, Healthcare, Marine, Tech, Fashion, AOG (Aircraft on Ground), Diplomatic, and VUN (Very Urgent and Necessary).</p>
                        <p>With our extensive network, we offer immediate or First Available Flight (FAF) options, ensuring that your urgent items are transported without delay.</p>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Line Haul Charter Solutions Section -->
        <section class="service-section products-service-section svc-right-image">
            <div class="container">
                <div class="service-grid">
                    <div class="service-content animate-on-scroll animate-slideInLeft">
                        <h2 class="section-title">LINE HAUL CHARTER SOLUTIONS</h2>
                        <p>We leverage our extensive interline network and collaborate with trusted partners to efficiently transport oversized cargo through our linehaul solutions. By connecting two freighters through a normal linehaul service, we ensure the smooth transportation of the cargo across our network.</p>
                        <p>Our comprehensive air cargo system optimizes global logistics operations, offering speed, reliability and real-time tracking.</p>
                        <p>With global coverage, we connect major cities and trade hubs across continents, providing flexibility and customization to meet unique customer requirements. Partnering with us unlocks opportunities to streamline supply chains, expand reach, and enhance competitiveness.</p>
                    </div>
                    <div class="service-image animate-on-scroll animate-fadeIn">
                        <img src="{{ asset('images/home/linehaul.webp') }}" alt="Line Haul Charter Solutions">
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
