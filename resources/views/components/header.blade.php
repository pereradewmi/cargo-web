<!-- Site Header -->
<header class="site-header">
    <div class="header-container">
        <!-- Logo -->
        <div class="site-logo">
            <a href="{{ route('home') }}">
                <img src="{{ asset('images/home/EightD-Logo-white-red-Colour-1.png') }}" alt="EightD Logo" />
            </a>
        </div>
        
        <!-- Desktop Navigation -->
        <nav class="nav-menu" aria-label="Main Navigation">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}" aria-current="{{ request()->routeIs('home') ? 'page' : 'false' }}">Home</a>
            <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}" aria-current="{{ request()->routeIs('about') ? 'page' : 'false' }}">About Us</a>
            <a href="{{ route('products-services') }}" class="{{ request()->routeIs('products-services') ? 'active' : '' }}" aria-current="{{ request()->routeIs('products-services') ? 'page' : 'false' }}">Products &amp; Services</a>
            <a href="{{ route('track-shipments') }}" class="{{ request()->routeIs('track-shipments') ? 'active' : '' }}" aria-current="{{ request()->routeIs('track-shipments') ? 'page' : 'false' }}">Track Shipments</a>
			<a href="{{ route('careers') }}" class="{{ request()->routeIs('careers') ? 'active' : '' }}" aria-current="{{ request()->routeIs('careers') ? 'page' : 'false' }}">Careers</a>
            <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}" aria-current="{{ request()->routeIs('contact') ? 'page' : 'false' }}">Get In Touch</a>
        </nav>
        
        <!-- Mobile Menu Toggle -->
        <button class="menu-toggle" aria-label="Toggle Menu" aria-expanded="false">
            <i class="icon-open fas fa-bars"></i>
            <i class="icon-close fas fa-times"></i>
        </button>
    </div>
    
    <!-- Mobile Navigation -->
    <nav class="mobile-nav" aria-label="Mobile Navigation">
        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}" aria-current="{{ request()->routeIs('home') ? 'page' : 'false' }}">Home</a>
        <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}" aria-current="{{ request()->routeIs('about') ? 'page' : 'false' }}">About Us</a>
        <a href="{{ route('products-services') }}" class="{{ request()->routeIs('products-services') ? 'active' : '' }}" aria-current="{{ request()->routeIs('products-services') ? 'page' : 'false' }}">Products &amp; Services</a>
        <a href="{{ route('track-shipments') }}" class="{{ request()->routeIs('track-shipments') ? 'active' : '' }}" aria-current="{{ request()->routeIs('track-shipments') ? 'page' : 'false' }}">Track Shipments</a>
		<a href="{{ route('careers') }}" class="{{ request()->routeIs('careers') ? 'active' : '' }}" aria-current="{{ request()->routeIs('careers') ? 'page' : 'false' }}">Careers</a>
        <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}" aria-current="{{ request()->routeIs('contact') ? 'page' : 'false' }}">Get In Touch</a>
    </nav>
</header>
