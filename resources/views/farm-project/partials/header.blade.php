<a class="skip-link" href="#main-content">Skip to content</a>
<div class="announce-bar">✳ THREE PRODUCTS. PLENTY OF POSSIBILITIES. ✳ LET’S TALK BUSINESS ENQUIRIES.</div>
<header class="site-header">
    <div class="container header-row">
        <a class="brand-logo" href="{{ route('retailer') }}" aria-label="The Farm Project homepage">
            <img src="{{ asset('assets/farm-project/images/black-logo.png') }}" alt="The Farm Project" width="1254" height="1254" />
        </a>
        <nav class="retail-nav" id="retail-nav" aria-label="The Farm Project navigation">
            <a href="{{ route('retailer') }}#why-us">Why Us</a>
            {{-- <a href="{{ route('retailer') }}#our-process">Our Process</a> --}}
            <a href="{{ route('retailer') }}#plain-makhana">Our Products</a>
            {{-- <a href="{{ route('retailer') }}#how-it-works">How it works</a> --}}
            <a href="{{ route('farm.story') }}" @if(request()->routeIs('farm.story')) aria-current="page" @endif>Our Story</a>
            <a href="{{ route('farm.about') }}" @if(request()->routeIs('farm.about')) aria-current="page" @endif>About Us</a>
            <a href="{{ route('farm.contact') }}" @if(request()->routeIs('farm.contact')) aria-current="page" @endif>Contact</a>
        </nav>
        <div class="header-controls">
            <a class="nav-cta" href="{{ route('retailer') }}#enquiry">Send an enquiry ↗</a>
            <button class="mobile-nav-toggle" type="button" aria-controls="retail-nav" aria-expanded="false" aria-label="Open menu"><span></span><span></span><span></span></button>
        </div>
    </div>
</header>
