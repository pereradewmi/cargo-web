@extends('components.layout')
@section('content')
        <!-- Hero Section -->
        <section class="hero-section">
            <div class="hero-slideshow">
                <div class="slide active" style="background-image: url('../images/home/hero-1.webp');"></div>
                <div class="slide" style="background-image: url('../images/home/hero-2.webp');"></div>
                <div class="slide" style="background-image: url('../images/home/hero-4.webp');"></div>
                <div class="slide" style="background-image: url('../images/home/hero-3.webp');"></div>
            </div>
            <div class="hero-overlay"></div>
            <div class="hero-content">
                <h1 class="hero-title">Connecting Continents,<br>Delivering Success!</h1>
                <p class="hero-subtitle">
                    <strong>EightD is a Globally renowned,hybrid cargo carrier based on innovation <br>and brand credibility</strong>
                </p>
                <a href="{{ route('about') }}" class="btn btn-primary-hero">
                    <span class="btn-icon"><i class="fas fa-arrow-right"></i></span>
                    <span>About Us</span>
                </a>
            </div>
            <div class="wave-divider-hero" data-negative="false">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" preserveAspectRatio="none">
                    <path class="shape-fill" d="M421.9,6.5c22.6-2.5,51.5,0.4,75.5,5.3c23.6,4.9,70.9,23.5,100.5,35.7c75.8,32.2,133.7,44.5,192.6,49.7c23.6,2.1,48.7,3.5,103.4-2.5c54.7-6,106.2-25.6,106.2-25.6V0H0v30.3c0,0,72,32.6,158.4,30.5c39.2-0.7,92.8-6.7,134-22.4c21.2-8.1,52.2-18.2,79.7-24.2C399.3,7.9,411.6,7.5,421.9,6.5z"/>
                </svg>
            </div>
        </section>
        
        <!-- Vision & Mission Section -->
        <section class="vision-mission-section">
            <div class="vision-mission-row">
                <div class="vision-card animate-on-scroll animate-slideInLeft">
                    <h2 class="card-title">Our Vision</h2>
                    <p class="card-text">Seamlessly connect capacity Globally ensuring sustainable supply chains.</p>
                </div>
                <div class="mission-card animate-on-scroll animate-slideInRight">
                    <h2 class="card-title">Our Mission</h2>
                    <p class="card-text">To be recognized as the world's most adaptable virtual cargo carrier that dispenses creative solutions bridging the gap between production and end consumers.</p>
                </div>
            </div>
        </section>
        
        <!-- Why Choose Us Section -->
        <section class="why-choose-section">
            <div class="background-overlay"></div>
            <div class="why-choose-content">
                <div class="why-choose-image">
                    <img src="{{ asset('images/home/img-001.webp') }}" alt="Why Choose EightD">
                </div>
                <div class="why-choose-text">
                    <a href="{{ route('products-services') }}" class="section-title animate-on-scroll animate-slideInUp">
                        <h2 class="card-title" style="text-align: start;">Why Choose Us?</h2>
                    </a>
                    <p class="card-text">We offer cost-effective cargo solutions for diverse global destinations, ensuring safe and attentive delivery of your cargo.</p>
                    <p class="card-text">We specialize in time-sensitive freight, unusual-sized shipments, and special cargo needs.</p>
                </div>
            </div>
        </section>
        
        <!-- Stats Counter Section -->
        <section class="stats-section">
            <div class="wave-divider top">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" preserveAspectRatio="none">
                    <path class="shape-fill" d="M421.9,6.5c22.6-2.5,51.5,0.4,75.5,5.3c23.6,4.9,70.9,23.5,100.5,35.7c75.8,32.2,133.7,44.5,192.6,49.7c23.6,2.1,48.7,3.5,103.4-2.5c54.7-6,106.2-25.6,106.2-25.6V0H0v30.3c0,0,72,32.6,158.4,30.5c39.2-0.7,92.8-6.7,134-22.4c21.2-8.1,52.2-18.2,79.7-24.2C399.3,7.9,411.6,7.5,421.9,6.5z"/>
                </svg>
            </div>
            <div class="background-overlay"></div>
            <div class="stats-container">
                <div class="stat-item">
                    <div class="stat-icon"><i class="fas fa-map-marked"></i></div>
                    <div class="stat-number" data-target="3720+">0</div>
                    <div class="stat-label">Destinations</div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon"><i class="fas fa-flag"></i></div>
                    <div class="stat-number" data-target="100+">0</div>
                    <div class="stat-label">Countries</div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon"><i class="fas fa-globe-americas"></i></div>
                    <div class="stat-number" data-target="7">0</div>
                    <div class="stat-label">Continents</div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon"><i class="fas fa-plane"></i></div>
                    <div class="stat-number" data-target="180+">0</div>
                    <div class="stat-label">Interline Partners</div>
                </div>
            </div>
        </section>
        
        <!-- Latest News Section -->
        <section class="news-section">
            <h2 class="section-title">Latest News & Updates</h2>
            <div class="news-grid">
                <a href="https://www.linkedin.com/posts/fitscargo_fitscargo-aircargo-319awb-activity-7178702696986660864-P92K" target="_blank" class="news-card">
                    <div class="news-card-bg" style="background-image: url('{{ asset('images/home/news-1.webp') }}');"></div>
                    <div class="news-card-overlay"></div>
                    <div class="news-card-content">
                        <span class="news-card-btn">Click Here</span>
                    </div>
                </a>
                <a href="https://www.linkedin.com/posts/fitscargo_fitscargo-cargofactsasia-cfasia23-activity-7067808074484379648-wDrT" target="_blank" class="news-card">
                    <div class="news-card-bg" style="background-image: url('{{ asset('images/home/news-2.webp') }}');"></div>
                    <div class="news-card-overlay"></div>
                    <div class="news-card-content">
                        <span class="news-card-btn">Click Here</span>
                    </div>
                </a>
                <a href="https://www.instagram.com/p/C4X31gFSFGE/" target="_blank" class="news-card">
                    <div class="news-card-bg" style="background-image: url('{{ asset('images/home/news-3.webp') }}');"></div>
                    <div class="news-card-overlay"></div>
                    <div class="news-card-content">
                        <span class="news-card-btn">Click Here</span>
                    </div>
                </a>
            </div>
        </section>
        
        <!-- Partners Section -->
        <section class="partners-section">
            <h2 class="section-title">Our Interline Partners</h2>
            <div class="partners-carousel">
                <div class="partners-track">
                    <div class="partners-group">
                        <div class="partner-logo"><img src="{{ asset('images/logo/AK-LOGO.webp') }}" alt="AK Logo"></div>
                        <div class="partner-logo"><img src="{{ asset('images/logo/MH-LOGO.webp') }}" alt="MH Logo"></div>
                        <div class="partner-logo"><img src="{{ asset('images/logo/EY-LOGO.webp') }}" alt="EY Logo"></div>
                        <div class="partner-logo"><img src="{{ asset('images/logo/SQ-LOGO.webp') }}" alt="SQ Logo"></div>
                        <div class="partner-logo"><img src="{{ asset('images/logo/6E-LOGO.webp') }}" alt="6E Logo"></div>
                    </div>
                    <div class="partners-group">
                        <div class="partner-logo"><img src="{{ asset('images/logo/GA-LOGO.webp') }}" alt="GA Logo"></div>
                        <div class="partner-logo"><img src="{{ asset('images/logo/ET-LOGO.webp') }}" alt="ET Logo"></div>
                        <div class="partner-logo"><img src="{{ asset('images/logo/GF-LOGO.webp') }}" alt="GF Logo"></div>
                        <div class="partner-logo"><img src="{{ asset('images/logo/AA-LOGO.webp') }}" alt="AA Logo"></div>
                        <div class="partner-logo"><img src="{{ asset('images/logo/QR-LOGO.webp') }}" alt="QR Logo"></div>
                    </div>
                    <div class="partners-group">
                        <div class="partner-logo"><img src="{{ asset('images/logo/KQ-LOGO.jpg') }}" alt="KQ Logo"></div>
                        <div class="partner-logo"><img src="{{ asset('images/logo/BT-LOGO.webp') }}" alt="BT Logo"></div>
                        <div class="partner-logo"><img src="{{ asset('images/logo/EK-LOGO.webp') }}" alt="EK Logo"></div>
                        <div class="partner-logo"><img src="{{ asset('images/logo/5J-LOGO.webp') }}" alt="5J Logo"></div>
                        <div class="partner-logo"><img src="{{ asset('images/logo/AC-LOGO.webp') }}" alt="AC Logo"></div>
                    </div>
                    <div class="partners-group">
                        <div class="partner-logo"><img src="{{ asset('images/logo/AI-LOGO.png') }}" alt="AI Logo"></div>
                        <div class="partner-logo"><img src="{{ asset('images/logo/AV-LOGO.webp') }}" alt="AV Logo"></div>
                        <div class="partner-logo"><img src="{{ asset('images/logo/DE-LOGO.webp') }}" alt="DE Logo"></div>
                        <div class="partner-logo"><img src="{{ asset('images/logo/FI-LOGO.png') }}" alt="FI Logo"></div>
                        <div class="partner-logo"><img src="{{ asset('images/logo/FZ-LOGO.png') }}" alt="FZ Logo"></div>
                    </div>
                    <div class="partners-group">
                        <div class="partner-logo"><img src="{{ asset('images/logo/JL-LOGO.webp') }}" alt="JL Logo"></div>
                        <div class="partner-logo"><img src="{{ asset('images/logo/RQ-LOGO.png') }}" alt="RQ Logo"></div>
                        <div class="partner-logo"><img src="{{ asset('images/logo/TP-LOGO.webp') }}" alt="TP Logo"></div>
                        <div class="partner-logo"><img src="{{ asset('images/logo/VS-LOGO-1.png') }}" alt="VS Logo"></div>
                        <div class="partner-logo"><img src="{{ asset('images/logo/WS-LOGO.webp') }}" alt="WS Logo"></div>
                    </div>
                    <div class="partners-group" aria-hidden="true">
                        <div class="partner-logo"><img src="{{ asset('images/logo/AK-LOGO.webp') }}" alt=""></div>
                        <div class="partner-logo"><img src="{{ asset('images/logo/MH-LOGO.webp') }}" alt=""></div>
                        <div class="partner-logo"><img src="{{ asset('images/logo/EY-LOGO.webp') }}" alt=""></div>
                        <div class="partner-logo"><img src="{{ asset('images/logo/SQ-LOGO.webp') }}" alt=""></div>
                        <div class="partner-logo"><img src="{{ asset('images/logo/6E-LOGO.webp') }}" alt=""></div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Newsletter Section -->
        <section class="newsletter-section">
            <div class="wave-divider-newsletter top">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" preserveAspectRatio="none">
                    <path class="shape-fill" d="M421.9,6.5c22.6-2.5,51.5,0.4,75.5,5.3c23.6,4.9,70.9,23.5,100.5,35.7c75.8,32.2,133.7,44.5,192.6,49.7c23.6,2.1,48.7,3.5,103.4-2.5c54.7-6,106.2-25.6,106.2-25.6V0H0v30.3c0,0,72,32.6,158.4,30.5c39.2-0.7,92.8-6.7,134-22.4c21.2-8.1,52.2-18.2,79.7-24.2C399.3,7.9,411.6,7.5,421.9,6.5z"/>
                </svg>
            </div>
            <div class="newsletter-container">
                <div class="newsletter-icon">
                    <i class="far fa-envelope"></i>
                </div>
                <h3 class="newsletter-title">Subscribe to our newsletter</h3>
                <p class="newsletter-subtitle">Don't miss new updates on your email</p>
                
                <div id="newsletter-message" style="display: none; margin-bottom: 15px; padding: 12px 15px; border-radius: 8px; text-align: center; font-weight: 500;"></div>
                
                <form class="newsletter-form" id="newsletter-form" data-parsley-validate>
                    <input type="email" name="email" id="newsletter-email" placeholder="" required 
                        data-parsley-trigger="change"
                        data-parsley-type="email"
                        data-parsley-type-message="Please provide a valid email address."
                        data-parsley-required-message="Email is required.">
                    <button type="submit" id="newsletter-submit-btn">Subscribe</button>
                </form>
            </div>
        </section>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{ asset('js/parsley/parsley.js') }}"></script>
<script>
$(document).ready(function() {
    // Initialize Parsley on the newsletter form
    var newsletterForm = $('#newsletter-form').parsley({
        trigger: 'change',
        focus: 'first',
        classHandler: function(field) {
            return field.$element.closest('form');
        },
        errorsContainer: function(field) {
            return field.$element.closest('form');
        },
        errorsWrapper: '<div class="parsley-errors-list" style="margin-bottom: 15px;"></div>',
        errorTemplate: '<div style="color: #dc3545; font-size: 12px; padding: 4px 0;">@{{message}}</div>'
    });

    // Handle form submission
    $('#newsletter-form').on('submit', function(e) {
        e.preventDefault();

        // Validate form with Parsley
        if (!newsletterForm.isValid()) {
            return false;
        }

        var email = $('#newsletter-email').val();
        var $messageDiv = $('#newsletter-message');
        var $submitBtn = $('#newsletter-submit-btn');

        // Disable submit button
        $submitBtn.prop('disabled', true).text('Subscribing...');

        // Send AJAX request
        $.ajax({
            url: '{{ route("newsletter.subscribe") }}',
            type: 'POST',
            data: {
                email: email,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                // Show success message
                $messageDiv.removeClass('alert-danger').addClass('alert-success');
                $messageDiv.html('<strong>Success!</strong> ' + response.message).show();
                
                // Clear form
                $('#newsletter-form')[0].reset();
                
                // Hide message after 5 seconds
                setTimeout(function() {
                    $messageDiv.fadeOut();
                }, 5000);
            },
            error: function(xhr) {
                // Show error message
                $messageDiv.removeClass('alert-success').addClass('alert-danger');
                
                if (xhr.responseJSON && xhr.responseJSON.errors && xhr.responseJSON.errors.email) {
                    $messageDiv.html('<strong>Error!</strong> ' + xhr.responseJSON.errors.email[0]).show();
                } else {
                    $messageDiv.html('<strong>Error!</strong> An error occurred. Please try again later.').show();
                }
                
                // Hide message after 5 seconds
                setTimeout(function() {
                    $messageDiv.fadeOut();
                }, 5000);
            },
            complete: function() {
                // Re-enable submit button
                $submitBtn.prop('disabled', false).text('Subscribe');
            }
        });
    });
});
</script>

    @endsection

