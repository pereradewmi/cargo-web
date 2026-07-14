@extends('components.layout')
@section('content')
<div class="contact-page">
    <!-- Page Hero Section -->
    <section class="page-hero get-in-touch-hero">
        <div class="wave-divider-hero bottom">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" preserveAspectRatio="none">
                <path class="shape-fill"
                    d="M421.9,6.5c22.6-2.5,51.5,0.4,75.5,5.3c23.6,4.9,70.9,23.5,100.5,35.7c75.8,32.2,133.7,44.5,192.6,49.7c23.6,2.1,48.7,3.5,103.4-2.5c54.7-6,106.2-25.6,106.2-25.6V0H0v30.3c0,0,72,32.6,158.4,30.5c39.2-0.7,92.8-6.7,134-22.4c21.2-8.1,52.2-18.2,79.7-24.2C399.3,7.9,411.6,7.5,421.9,6.5z" />
            </svg>
        </div>
        <div class="container">
            <h1 class="page-title">CONTACT US</h1>
        </div>
    </section>

    <!-- Contact Form Section -->
    <section class="contact-section contact-page-section">
        <div class="container">
            <div class="contact-grid">
                <!-- Contact Form -->
                <div class="contact-form-wrapper animate-on-scroll animate-slideInLeft">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert" style="margin-bottom: 20px; padding: 15px; border-radius: 8px; background-color: #d4edda; border: 1px solid #c3e6cb; color: #155724;">
                            <strong>Success!</strong> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert" style="margin-bottom: 20px; padding: 15px; border-radius: 8px; background-color: #f8d7da; border: 1px solid #f5c6cb; color: #721c24;">
                            <strong>Please fix the following errors:</strong>
                            <ul style="margin: 10px 0 0 20px;">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form class="contact-form" id="contact-form" method="POST" action="{{ route('contact.store') }}" data-parsley-validate>
                        @csrf
                        <div class="form-group">
                            <label for="name" class="sr-only">Full Name</label>
                            <input type="text" id="name" name="name" placeholder="Full Name" required 
                                data-parsley-trigger="change"
                                minlength="3"
                                maxlength="20"
                                data-parsley-required-message="Full Name is required."
                                value="{{ old('name') }}">
                            @error('name')<span class="text-danger text-xs">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-group">
                            <label for="company" class="sr-only">Company</label>
                            <input type="text" id="company" name="company" placeholder="Company" 
                                data-parsley-trigger="change"
                                value="{{ old('company') }}">
                            @error('company')<span class="text-danger text-xs">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-group">
                            <label for="phone" class="sr-only">Phone</label>
                            <input type="tel" id="phone" name="phone" placeholder="Phone" required
                                data-parsley-trigger="change"
                                data-parsley-pattern="[0-9]+"
                                data-parsley-minlength="5"
                                data-parsley-maxlength="20"
                                data-parsley-pattern-message="Please enter only numbers."
                                data-parsley-minlength-message="Phone number must be at least 5 digits."
                                data-parsley-maxlength-message="Phone number must not exceed 20 digits."
                                data-parsley-required-message="Phone number is required."
                                value="{{ old('phone') }}">
                            @error('phone')<span class="text-danger text-xs">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-group">
                            <label for="email" class="sr-only">Email</label>
                            <input type="email" id="email" name="email" placeholder="Email" required 
                                data-parsley-trigger="change"
                                data-parsley-type="email"
                                data-parsley-type-message="Please provide a valid email address."
                                data-parsley-required-message="Email is required."
                                value="{{ old('email') }}">
                            @error('email')<span class="text-danger text-xs">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-group">
                            <label for="type" class="sr-only">Type of Inquiry</label>
                            <select id="type" name="type" required
                                data-parsley-trigger="change"
                                data-parsley-required-message="Please select an inquiry type.">
                                {{-- <option value="">Select Inquiry Type</option> --}}
                                <option value="General Inquiry" {{ old('type') === 'General Inquiry' ? 'selected' : '' }}>General Inquiry</option>
                                <option value="Quotation" {{ old('type') === 'Quotation' ? 'selected' : '' }}>Quotation</option>
                                <option value="Other" {{ old('type') === 'Other' ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('type')<span class="text-danger text-xs">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-group">
                            <label for="description" class="sr-only">Message</label>
                            <textarea id="description" name="description" rows="4" placeholder="Write to Us" required
                                data-parsley-trigger="keyup"
                                data-parsley-minlength="10"
                                data-parsley-minlength-message="Message must be at least 10 characters long."
                                data-parsley-required-message="Message is required.">{{ old('description') }}</textarea>
                            @error('description')<span class="text-danger text-xs">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-group">
                            <div class="g-recaptcha"
                                data-sitekey="{{ config('services.recaptcha.site_key') }}"
                                data-callback="clearRecaptchaError">
                            </div>

                            <div id="recaptcha-error"></div>
                        </div>
                        <div class="form-group btn-center">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-arrow-right"></i>
                                <span>Submit</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Office Locations Section -->
    <section class="locations-section contact-locations-section">
        <div class="container">
            <div class="locations-grid contact-locations-grid animate-on-scroll animate-slideInUp">
                <!-- UAE -->
                <div class="location-card contact-location-card">
                    <h2 class="location-title">UAE</h2>
                    <div class="location-info">
                        <i class="fas fa-map-marker-alt"></i>
                        <p>P.O. Box 236897, Dubai Airport Freezone, Freight Gate 5, Block E, Office No.214, Dubai.</p>
                    </div>
                </div>

                <!-- India -->
                <div class="location-card contact-location-card">
                    <h2 class="location-title">India</h2>
                    <div class="location-info">
                        <i class="fas fa-map-marker-alt"></i>
                        <p>XVII/652C ,652D, 652E, 652F, K G Tower, Vengoor, Kalady, Ernakulam District, Kerala, India.
                        </p>
                    </div>
                </div>

                <!-- Maldives -->
                <div class="location-card contact-location-card">
                    <h2 class="location-title">Maldives</h2>
                    <div class="location-info">
                        <i class="fas fa-map-marker-alt"></i>
                        <p>4th Floor, H. Magma, Sikka Goalhi, Male 20083, Maldives.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Sri Lanka HQ Section -->
    <section class="hq-section contact-hq-section">
        <div class="container">
            <h2 class="section-title text-center contact-hq-title">Sri Lanka - EightD HQ</h2>
            <div class="map-container">
                <iframe src="https://maps.google.com/maps?q=fits%20cargo&t=m&z=10&output=embed&iwloc=near"
                    title="fits cargo" aria-label="fits cargo" loading="lazy"
                    style="border:none; width:100%; height:300px;"></iframe>
            </div>
        </div>
    </section>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{ asset('js/parsley/parsley.js') }}"></script>
<script>
$(document).ready(function() {

    Parsley.options = {
        trigger: 'change',
        focus: 'first',
        errorClass: 'parsley-error',
        successClass: 'parsley-success'
    };

    $('#contact-form').parsley({
        classHandler: function(field) {
            return field.$element.closest('.form-group');
        },
        errorsContainer: function(field) {
            return field.$element.closest('.form-group');
        },
        errorsWrapper: '<div class="parsley-errors-list" style="margin-top: 8px;"></div>',
        errorTemplate: '<div style="color: #dc3545; font-size: 12px; padding: 4px 0;">@{{message}}</div>'
    });

    $('#contact-form').on('submit', function(e) {

        // Validate form
        if (!$(this).parsley().validate()) {
            e.preventDefault();
            return false;
        }

        // Validate captcha
        if (typeof grecaptcha === 'undefined' || grecaptcha.getResponse() === '') {

            e.preventDefault();

            $('#recaptcha-error').html(
                '<span style="color:red;">Please complete the reCAPTCHA.</span>'
            );

            return false;
        }

        $('#recaptcha-error').html('');
        return true;
    });

});
    
// Must be outside document.ready
function clearRecaptchaError() {
    $('#recaptcha-error').html('');
}
</script>

<script src="https://www.google.com/recaptcha/api.js" async defer></script>
@endsection