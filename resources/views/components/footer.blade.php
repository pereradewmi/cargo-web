<!-- Site Footer -->
<footer class="site-footer">
    <div class="footer-container">
        <!-- Footer Main Content -->
        <div class="footer-row">
            <!-- Logo Column -->
            <div class="footer-col footer-logo">
                <a href="{{ route('home') }}">
                    <img src="{{ asset('images/unnamed-ezgif.com-gif-maker.gif') }}" alt="EightD Logo" />
                </a>
            </div>
            
            <!-- Head Office Column -->
            <div class="footer-col">
                <h3 class="footer-title">Head Office</h3>
                <ul class="footer-contact">
                    <li>
                        <i class="fas fa-map-marker-alt"></i>
                        <span>No:321 5/1 (5th Floor), Galle Road, Colombo 3, Sri Lanka.</span>
                    </li>
                    <li>
                        <i class="fas fa-envelope"></i>
                        <span>8dsales@eightd.net</span>
                    </li>
                </ul>
            </div>
            
            <!-- Global GSAs Column -->
            <div class="footer-col">
                <h3 class="footer-title">
                    <a href="{{ route('global-gsas') }}">Our Global GSA's</a>
                </h3>
                <div class="footer-map">
                    <a href="{{ route('global-gsas') }}">
                        <img src="{{ asset('images/footermap2.webp') }}" alt="Global Map" />
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Footer Divider -->
        <hr class="footer-divider" />
        
        <!-- Footer Bottom -->
        <div class="footer-bottom">
            {{-- <div class="footer-copyright">
                Follow Us:
            </div> --}}
            
            <div class="footer-social">
                <div class="footer-copyright">
                Follow Us:
            </div> 
                <a href="https://www.linkedin.com/company/eightd" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">
                    <i class="fab fa-linkedin-in"></i>
                </a>
                <a href="https://www.facebook.com/eightdglobal" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                    <i class="fab fa-facebook-f"></i>
                </a>
                <a href="https://www.instagram.com/eightd_global" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                    <i class="fab fa-instagram"></i>
                </a>
                <a href="https://twitter.com/eightd_global" target="_blank" rel="noopener noreferrer" aria-label="Twitter">
                    <i class="fab fa-twitter"></i>
                </a>
            </div>
            
            <div class="footer-credits">
                © 2026 All Rights Reserved
            </div>
        </div>
    </div>
</footer>

<!-- Track Shipment Fixed Button -->
<div class="track-btn-fixed">
    <a href="{{ route('track-shipments') }}" title="Track Shipment" data-modal="track" aria-haspopup="dialog" aria-controls="track-modal">
        <i class="fas fa-shipping-fast"></i>
    </a>
</div>
