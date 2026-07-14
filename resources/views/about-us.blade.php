@extends('components.layout')
@section('content')

        <!-- Page Hero Section -->
        <section class="page-hero about-hero">
            <div class="wave-divider-hero" data-negative="false">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" preserveAspectRatio="none">
                    <path class="shape-fill" d="M421.9,6.5c22.6-2.5,51.5,0.4,75.5,5.3c23.6,4.9,70.9,23.5,100.5,35.7c75.8,32.2,133.7,44.5,192.6,49.7c23.6,2.1,48.7,3.5,103.4-2.5c54.7-6,106.2-25.6,106.2-25.6V0H0v30.3c0,0,72,32.6,158.4,30.5c39.2-0.7,92.8-6.7,134-22.4c21.2-8.1,52.2-18.2,79.7-24.2C399.3,7.9,411.6,7.5,421.9,6.5z"/>
                </svg>
            </div>
            <div class="container">
                <h1 class="page-title">ABOUT US</h1>
            </div>
        </section>
        
        <!-- About Content Section -->
        <section class="about-content-section">
            <div class="about-bg-overlay"></div>
            <div class="container">
                <div class="about-grid">
                    <div class="about-text animate-on-scroll animate-slideInLeft">
                        <p>EightD operates as a hybrid physical and virtual cargo carrier, offering efficient and seamless cargo transportation solutions globally.</p>
                        <p>A premier IATA-designated airline identified by the two-letter code 8D and the prefix 319.</p>
                        <p>An active member of the IATA Clearing House (ICH) & the Multilateral Interline Traffic Agreement (MITA) we ensure seamless connectivity between destinations.</p>
                        <p>We specialize in global transshipment cargo services.</p>
                        <p>Through strategic interline agreements with over 160 airlines and trucking companies, we consolidate cargo transportation from various origins providing seamless connectivity to any destination worldwide.</p>
                        <p>With our MAWB (prefix 319) and extensive partnerships, we offer reliable and efficient cargo transportation services globally, ensuring smooth operations and optimal delivery solutions.</p>
                        <p>We are a proud member of FITS Aviation, a regional airline that goes beyond conventional aviation services. FITS Aviation’s interests span across supplementary services, including Training, Engineering, Airside Warehousing, and Passenger GSA’s.</p>
                        <p>EightD is a valued part of Aberdeen Holdings Pvt Ltd, a privately held investment vehicle specializing in portfolio management. This association underscores our commitment to stability, growth, and innovation. With the backing of Aberdeen Holdings, we are positioned to continuously evolve and adapt to the ever-changing dynamics of the aviation industry.</p>
                    </div>
                    <div class="about-image animate-on-scroll animate-slideInRight">
                        <img src="{{ asset('images/home/about.webp') }}" alt="EightD Cargo Operations">
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Quick Links Section -->
        <section class="quick-links-section">
            <div class="container">
                <div class="quick-links-grid">
                    <a href="#our-solutions" class="quick-link-card animate-on-scroll animate-slideInLeft">
                        <img src="{{ asset('images/home/our-strength-1.webp') }}" alt="Our Solutions">
                        <h3>Our Solutions</h3>
                    </a>
                    <a href="#our-strength" class="quick-link-card animate-on-scroll animate-slideInUp">
                        <img src="{{ asset('images/home/our-strength-5.webp') }}" alt="Our Strength">
                        <h3>Our Strength</h3>
                    </a>
                    <a href="#our-presence" class="quick-link-card animate-on-scroll animate-slideInRight">
                        <img src="{{ asset('images/home/our-strength-3.webp') }}" alt="Our Presence">
                        <h3>Our Presence</h3>
                    </a>
                </div>
            </div>
        </section>
        
        <!-- Our Solutions Section -->
        <section class="split-section" id="our-solutions">
            <div class="split-image" style="background-image: url('{{ asset('images/home/our-solutions-1.webp') }}');"></div>
            <div class="split-content animate-on-scroll animate-slideInRight">
                <h2 class="section-title">Our Solutions</h2>
                <p>At EightD, we pride ourselves on offering tailored air cargo solutions across three essential verticals:</p>
                <ul class="feature-list">
                    <li>
                        <h4><span aria-hidden="true">&#8226;</span> Capacity Network Management through a Single Airway Bill Product</h4>
                        <p>We understand that efficient cargo management is vital for your business. With our innovative approach, we offer a single Airway Bill product that seamlessly integrates capacity network management. This means your cargo operations benefit from streamlined processes, resulting in reduced complexities and optimized utilization of cargo space.</p>
                    </li>
                    <li>
                        <h4><span aria-hidden="true">&#8226;</span> Cargo GSA’s</h4>
                        <p>Our dedication to excellence extends to our Cargo General Sales Agents (GSAs) division. We possess a distinct capability that sets us apart – the ability to represent airlines as their Cargo GSA in the region. This unique division specializes in providing comprehensive airline representation services, enabling carriers to expand their reach and optimize cargo operations. Leveraging our expertise in cargo movement and our proficiency in airline representation, we ensure efficient cargo transportation and effective market penetration for our partner airlines.</p>
                    </li>
                    <li>
                        <h4><span aria-hidden="true">&#8226;</span> Air Cargo Charters</h4>
                        <p>Sometimes, standard solutions don’t suffice for extraordinary cargo needs. That’s where our Air Cargo Charters step in. Offering bespoke charter services, we cater to specialized cargo requirements that demand personalized attention. Whether it’s oversized shipments, time-sensitive deliveries, or unique cargo, our charter services provide the flexibility and efficiency your cargo deserves.</p>
                    </li>
                </ul>
            </div>
        </section>
        
        <!-- Our Strength Section -->
        <section class="split-section" id="our-strength">
            <div class="split-content animate-on-scroll animate-slideInLeft">
                <h2 class="section-title">Our Strength</h2>
                <ul class="feature-list">
                    <li>
                        <p><span aria-hidden="true">&#8226;</span> Ability to Secure Block Space Agreements with Partner Airlines:</p>
                        <p>Our commitment to providing exceptional services extends to our ability to secure Block Space Agreements (BSAs) with partner airlines. These agreements allow us to guarantee a certain amount of cargo space on specific flights, ensuring timely and reliable transportation for your goods. By collaborating closely with our partner airlines, we can optimize capacity utilization and offer you the peace of mind that your cargo will be accommodated even during peak seasons.</p>
                    </li>
                    <li>
                        <p><span aria-hidden="true">&#8226;</span> Access to Multiple Airline Options on a Single Fits Air 319 Prefix:</p>
                        <p>When you choose Fits Cargo, you’re not limited to a single airline option. We have established connections with a network of reputable partner airlines, ensuring the entire journey is under our EightD 319 Airwaybill. This means you gain access to a variety of carrier options, allowing you to select the one that best aligns with your cargo’s specific requirements. This flexibility ensures that your shipments are transported efficiently while catering to your preferences.</p>
                    </li>
                    <li>
                        <p><span aria-hidden="true">&#8226;</span> Extensive Coverage of Origins and Destinations:</p>
                        <p>Our extensive coverage spans a wide range of origins and destinations, making it possible to connect your cargo globally. From bustling urban hubs to remote locations, we’ve meticulously crafted our network to encompass a diverse array of locations. No matter where your cargo originates from or final destination is, our extensive reach ensures that your shipments can easily reach even the most challenging destinations.</p>
                    </li>
                    <li>
                        <p><span aria-hidden="true">&#8226;</span> Master AWB Registered in India, USA, and Multiple Chinese Airports:</p>
                        <p>We take pride in our comprehensive coverage, with our 319 Master Air Waybill (MAWB) registered across prominent locations. Whether it’s the Tier 1 cities of India, major airports in the USA, or numerous strategic points in China, our registered MAWB ensures seamless handling and efficient movement of your cargo. This widespread registration underscores our dedication to facilitating international trade by meeting regulatory standards across key global regions.</p>
                    </li>
                    <li>
                        <p><span aria-hidden="true">&#8226;</span> Compliant with Canada Border Services Agency’s Advanced Commercial Info Requirements:</p>
                        <p>Navigating international borders can be complex, but with EightD, you can rest assured that we’re in sync with the latest regulatory requirements. Our operations are fully compliant with the Canada Border Services Agency’s advanced commercial information requirements. This means your shipments destined for Canada can smoothly navigate customs procedures, ensuring swift clearance and minimized delays. Our commitment to compliance guarantees that your cargo will meet all necessary criteria, allowing you to confidently expand your market reach to Canada.</p>
                    </li>
                </ul>
            </div>
            <div class="split-image" style="background-image: url('{{ asset('images/home/our-strength-2.webp') }}');"></div>
        </section>
        
        <!-- Our Presence Section -->
        <section class="split-section" id="our-presence">
            <div class="split-image" style="background-image: url('{{ asset('images/home/our-presence-2.webp') }}');"></div>
            <div class="split-content animate-on-scroll animate-slideInRight">
                <h2 class="section-title">Our Presence</h2>
                <p>With a truly global presence, we extend our reach across key strategic locations. Our direct office staff is stationed in prominent countries such as Sri Lanka, India, UAE, Bangladesh, Hong Kong, Maldives, and Singapore. This extensive footprint allows us to cater to your cargo needs with localized expertise.</p>
                
                <h4>Strategic Offices</h4>
                <ul class="office-list">
                    <li><span aria-hidden="true">&#8226;</span> Sri Lanka</li>
                    <li><span aria-hidden="true">&#8226;</span> India</li>
                    <li><span aria-hidden="true">&#8226;</span> UAE</li>
                    <li><span aria-hidden="true">&#8226;</span> Bangladesh</li>
                    <li><span aria-hidden="true">&#8226;</span> Maldives</li>
                    <li><span aria-hidden="true">&#8226;</span> Singapore</li>
                </ul>
                
                <p>Exclusive GSA Partnerships</p>
                <p>In addition to our direct offices, we’ve strategically established General Sales Agents (GSAs) on every continent. These partnerships amplify our accessibility and responsiveness, ensuring that your cargo benefits from the expertise of experienced professionals across the globe. From the Indian subcontinent to the heart of the Middle East, from the vibrant landscapes of Southeast Asia to the island paradises of the Maldives, we are your trusted partner in global cargo solutions.</p>
                <p>Our partnerships across Europe, Africa, North and South America, our network ensures that your cargo benefits from the expertise of experienced professionals worldwide. We are your trusted partner in global cargo solutions, dedicated to making your cargo journey seamless, efficient, and successful, regardless of where your business operates.Our widespread presence and unwavering commitment ensure that your cargo journey is seamless, efficient, and successful, no matter where in the world your business operates.</p>
            </div>
        </section>

@endsection