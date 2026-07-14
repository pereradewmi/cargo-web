<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="EightD - Connecting Continents, Delivering Success! A globally renowned hybrid cargo carrier based on innovation and brand credibility.">
    <title>EightD – Connecting Continents, Delivering Success!</title>
    
    <!-- Favicon -->
    <link rel="icon" href="{{ asset('images/home/cropped-faviconeightD-32x32.webp') }}" sizes="32x32">
    <link rel="apple-touch-icon" href="{{ asset('images/home/cropped-faviconeightD-180x180.webp') }}">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&family=Roboto+Flex:wght@300;400;500&family=Varela+Round&display=swap" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    
    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>
<body>
    @include('components.header')
    <!-- Skip Link -->
    <a class="sr-only" href="#main-content">Skip to content</a>
    
    <!-- Header Placeholder -->
    <div id="header-placeholder"></div>
     <!-- Main Content -->
    <main id="main-content">
        @yield('content')
    </main>
    
    <!-- Footer Placeholder -->
    <div id="footer-placeholder"></div>
    
    <!-- Track Shipment Modal -->
    <div id="track-modal" class="modal">
        <div class="modal-overlay"></div>
        <div class="modal-content">
            <button class="modal-close">&times;</button>
            <div class="text-center">
                <img src="{{ asset('images/home/fits-cargo-logo-colour.png') }}" alt="Fits Cargo Logo" style="max-width: 200px; margin-bottom: 20px;">
                <h2 class="card-title">Track Your Shipment</h2>
                <iframe src="https://script.google.com/macros/s/AKfycbz44dcgmyFWD5qm3eUJLz4QI4er1n8SgIqi-9a_NmoGrNByPV3SnDDgdOkJ94Sbau16/exec" height="400px" style="border:none; width: 100%;"></iframe>
            </div>
        </div>
    </div>
    
    <!-- Main JavaScript -->
    <script src="{{ asset('js/main.js') }}"></script>
    @include('components.footer')
</body>
</html>