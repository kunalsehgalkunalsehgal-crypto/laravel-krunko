<footer class="retailer-footer">
    <div class="container footer-upper">
        <div>
            <a class="footer-logo" href="{{ route('retailer') }}"><img src="{{ asset('assets/farm-project/images/white-logo.png') }}" alt="THE FARM PROJECT" width="1254" height="1254" loading="lazy" /></a>
            <p>THREE PRODUCTS. CLEAR BUSINESS ENQUIRIES.<br />A brand by Kaushal Agro Industries.</p>
        </div>
        <div class="footer-right">
            <div><strong>EXPLORE</strong><a href="{{ route('retailer') }}#why-us">Why THE FARM PROJECT</a><a href="{{ route('retailer') }}#plain-makhana">Our Products</a><a href="{{ route('farm.story') }}">Our Story</a><a href="{{ route('farm.about') }}">About Us</a><a href="{{ route('retailer') }}#enquiry">Retailer enquiry</a></div>
            <div><strong>GET IN TOUCH</strong><a href="{{ route('farm.contact') }}">Contact Us</a><a href="mailto:info@thefarmproject.co.in">info@thefarmproject.co.in</a><a href="{{ url('/') }}">Back to Kaushal Agro ↗</a></div>
        </div>
    </div>
    <div class="container footer-lower"><span>© <span id="copyright-year">{{ date('Y') }}</span> The Farm Project · A brand by Kaushal Agro Industries</span><span>THREE PRODUCTS. ONE ENQUIRY. ✳</span></div>
</footer>
