<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#ffdf00">
    <meta name="description" content="Meet The Farm Project, a brand by Kaushal Agro Industries in Purnia, Bihar. Learn about our makhana products, processing approach and business focus.">
    <title>About Us | The Farm Project — A Kaushal Agro Brand</title>
    <link rel="canonical" href="{{ route('farm.about') }}">

    {{-- Reuse the REAL Farm Project styling and responsive navigation. --}}
    <link rel="stylesheet" href="{{ asset('assets/farm-project/css/retailer.css') }}?v=20261202">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <script defer src="{{ asset('assets/farm-project/js/retailer.js') }}"></script>

    <style>
        /* THE FARM PROJECT ABOUT — page-scoped additions. Do not edit retailer.css. */
        .fp-about { --fpa-border: #d9ded3; --fpa-muted: #586151; }
        .fp-about main { overflow: clip; }
        .fp-about .fpa-eyebrow { color: var(--green); font: 900 11px/1.5 var(--body); letter-spacing: .145em; text-transform: uppercase; margin: 0 0 16px; }
        .fp-about .fpa-eyebrow::before { content: '✳'; color: #a3b758; margin-right: 10px; font-size: 16px; }
        .fp-about .fpa-h2 { font-family: var(--heading); font-size: clamp(36px, 4.5vw, 60px); line-height: 1.06; font-weight: 900; letter-spacing: -.055em; margin: 0 0 22px; color: var(--black); }
        .fp-about .fpa-h2 em { color: var(--green); font-style: normal; }
        .fp-about .fpa-lead { color: var(--fpa-muted); font-size: 16px; line-height: 1.75; max-width: 660px; margin: 0; }
        .fp-about .fpa-section { padding: 82px 0; }
        .fp-about .fpa-inline-link { display: inline-flex; align-items: center; gap: 9px; font-size: 14px; font-weight: 900; color: var(--green); text-decoration: underline; text-underline-offset: 5px; }
        .fp-about .fpa-inline-link:hover { color: var(--black); }
        .fp-about .fpa-actions { display: flex; gap: 13px; flex-wrap: wrap; align-items: center; }
        .fp-about .fpa-outline-btn { display: inline-flex; align-items: center; gap: 16px; border: 2px solid var(--black); border-radius: 100px; padding: 17px 23px; font-weight: 800; font-size: 14px; background: #fffef9; }
        .fp-about .fpa-outline-btn:hover { background: #e9f0dc; }
        .fp-about a:focus-visible { outline: 3px solid var(--green); outline-offset: 3px; }

        /* 01 / HERO — same geometry as the Farm Project Contact hero */
        .fp-about .fpa-hero { background: #fcfaec; padding: 55px 0 82px; position: relative; overflow: hidden; }
        .fp-about .fpa-hero::after { content: ''; position: absolute; right: -200px; top: -190px; width: 460px; height: 460px; border-radius: 50%; background: #edf1d9; pointer-events: none; }
        .fp-about .fpa-hero-grid { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, .93fr); gap: clamp(30px, 5vw, 76px); align-items: center; position: relative; z-index: 1; }
        .fp-about .fpa-crumb { display: flex; align-items: center; gap: 10px; margin: 0 0 50px; font-weight: 900; font-size: 12px; color: #576e4c; }
        .fp-about .fpa-crumb a { text-decoration: underline; text-underline-offset: 4px; }
        .fp-about .fpa-crumb span { color: #a1a99a; }
        .fp-about .fpa-hero h1 { font-family: var(--heading); font-size: clamp(49px, 5.6vw, 82px); line-height: 1.0; letter-spacing: -.065em; font-weight: 900; margin: 0 0 25px; }
        .fp-about .fpa-hero h1 em { font-style: normal; color: var(--green); }
        .fp-about .fpa-hero-copy { color: #505b4d; font-size: clamp(15px, 1.4vw, 17px); line-height: 1.72; max-width: 515px; margin: 0 0 29px; }
        .fp-about .fpa-hero-under { font-size: 11px; font-weight: 900; letter-spacing: .12em; margin-top: 25px; color: #66804d; }
        .fp-about .fpa-hero-visual { position: relative; height: 505px; min-width: 0; border: 2px solid var(--black); border-radius: 29px; overflow: hidden; background: radial-gradient(ellipse at center 43%, #fffef2, #f5eec2 63%, #e5edd6 100%); box-shadow: 8px 9px 0 rgba(24,26,20,.13); }
        .fp-about .fpa-hero-visual::before { content:''; position:absolute; width:365px; height:365px; border:1px solid rgba(47,89,39,.15); border-radius:50%; left:50%; top:43px; transform:translateX(-50%); box-shadow:0 0 0 35px rgba(40,87,40,.035), 0 0 0 70px rgba(40,87,40,.02); }
        .fp-about .fpa-pack { position:absolute; display:block; object-fit:contain; height:auto; filter:drop-shadow(0 15px 10px rgba(22,40,16,.13)); }
        .fp-about .fpa-pack--red { width:52%; left:-2%; bottom:48px; transform:rotate(-8deg); z-index:1; }
        .fp-about .fpa-pack--green { width:76%; left:12%; bottom:25px; z-index:3; }
        .fp-about .fpa-pack--pink { width:52%; right:-2%; bottom:48px; transform:rotate(8deg); z-index:2; }
        .fp-about .fpa-pack-label { position:absolute; z-index:4; bottom:15px; left:50%; transform:translateX(-50%); white-space:nowrap; font-size:10px; letter-spacing:.12em; font-weight:900; padding:8px 13px; border:1px solid #c9d5b4; border-radius:100px; background:#fffef4; color:var(--green-dark); }
        .fp-about .fpa-hero-sticker { position:absolute; top:19px; left:17px; background:var(--yellow); border:2px solid var(--black); padding:9px 14px; border-radius:30px; font:900 11px/1.2 var(--heading); transform:rotate(-5deg); z-index:5; }

        /* 02 / ROOTS */
        .fp-about .fpa-roots { background: #fff; }
        .fp-about .fpa-roots-grid { display: grid; grid-template-columns: minmax(0,.95fr) minmax(0,1.05fr); gap: clamp(35px, 6vw, 85px); align-items: center; }
        .fp-about .fpa-roots-image { border-radius: 26px; overflow: hidden; height: 440px; position: relative; background: #e5eedb; }
        .fp-about .fpa-roots-image img { width: 100%; height: 100%; object-fit: cover; object-position: center 48%; }
        .fp-about .fpa-roots-stamp { position:absolute; bottom:20px; left:20px; padding:10px 15px; border:1.5px solid var(--black); border-radius:50px; background:var(--yellow); font-size:11px; font-weight:900; letter-spacing:.065em; }
        .fp-about .fpa-roots-copy p:not(.fpa-eyebrow) { font-size:16px; line-height:1.75; color:var(--fpa-muted); margin:0 0 18px; }
        .fp-about .fpa-roots-divider { border-top:1px solid var(--fpa-border); padding-top:19px; margin-top:26px; display:flex; align-items:center; gap:12px; font-size:12px; font-weight:900; letter-spacing:.05em; color:var(--green-dark); }
        .fp-about .fpa-roots-divider i { font-size:21px; color:var(--green); }

        /* 03 / RANGES */
        .fp-about .fpa-products { background: #fcfaec; }
        .fp-about .fpa-section-head { display:flex; align-items:end; justify-content:space-between; gap:25px; margin-bottom:38px; }
        .fp-about .fpa-section-head .fpa-h2 { margin-bottom:0; }
        .fp-about .fpa-product-grid { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:18px; }
        .fp-about .fpa-product { border:1.5px solid var(--black); background:#fffefa; border-radius:24px; overflow:hidden; min-width:0; }
        .fp-about .fpa-product-visual { height:285px; display:grid; place-items:center; background:#eff2e6; position:relative; padding:15px; }
        .fp-about .fpa-product:nth-child(2) .fpa-product-visual { background:#f6e8f0; }
        .fp-about .fpa-product:nth-child(3) .fpa-product-visual { background:#f8e5e1; }
        .fp-about .fpa-product-visual img { width:100%; height:100%; max-width:295px; object-fit:contain; filter:drop-shadow(0 6px 6px rgba(20,30,15,.06)); }
        .fp-about .fpa-product-info { padding:22px 24px 24px; border-top:1.5px solid var(--black); }
        .fp-about .fpa-product-tag { margin:0 0 8px; font-size:10px; font-weight:900; color:var(--green); letter-spacing:.125em; }
        .fp-about .fpa-product h3 { margin:0 0 9px; font-size:29px; line-height:1.13; letter-spacing:-.045em; }
        .fp-about .fpa-product-info p:not(.fpa-product-tag) { margin:0; color:#5b6257; font-size:14px; line-height:1.63; }
        .fp-about .fpa-product-note { margin:18px 0 0; color:#697161; font-size:12px; line-height:1.6; }

        /* 04 / PROCESS */
        .fp-about .fpa-process { background:#fff; }
        .fp-about .fpa-process-grid { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:23px; margin-top:42px; }
        .fp-about .fpa-process-item { border-top:2px solid var(--black); padding-top:16px; }
        .fp-about .fpa-process-num { font-size:12px; font-weight:900; letter-spacing:.08em; color:var(--green); }
        .fp-about .fpa-process-icon { display:grid; place-items:center; margin:19px 0 17px; width:60px; height:60px; background:#e9f0dc; color:var(--green-dark); border-radius:50%; font-size:23px; }
        .fp-about .fpa-process-item:nth-child(2) .fpa-process-icon { background:#fff0b1; }
        .fp-about .fpa-process-item:nth-child(3) .fpa-process-icon { background:#f7e1dd; }
        .fp-about .fpa-process-item:nth-child(4) .fpa-process-icon { background:#e2e9d9; }
        .fp-about .fpa-process-item h3 { font-size:22px; margin:0 0 9px; }
        .fp-about .fpa-process-item p { color:#5f6759; font-size:14px; line-height:1.65; margin:0; }
        .fp-about .fpa-process-link { margin-top:34px; }

        /* 05 / WHY */
        .fp-about .fpa-why { background:#e9efdd; }
        .fp-about .fpa-why-grid { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:25px; margin-top:36px; }
        .fp-about .fpa-why-item { background:#fffdf7; border:1px solid #cbd7be; border-radius:22px; padding:25px; }
        .fp-about .fpa-why-top { display:flex; justify-content:space-between; align-items:center; margin-bottom:37px; }
        .fp-about .fpa-why-top span { font:900 12px/1.4 var(--body); color:var(--green); letter-spacing:.09em; }
        .fp-about .fpa-why-top i { display:grid; place-items:center; width:42px; height:42px; border-radius:50%; background:#e6edd6; color:var(--green); font-size:17px; }
        .fp-about .fpa-why-item h3 { font-size:25px; margin:0 0 10px; }
        .fp-about .fpa-why-item p { color:#586352; font-size:14px; line-height:1.65; margin:0; }

        /* 06 / PEOPLE AND PROMISE — editorial two-column like the Contact panel */
        .fp-about .fpa-people { background:#fff; }
        .fp-about .fpa-people-grid { display:grid; grid-template-columns:minmax(0,.92fr) minmax(0,1.08fr); gap:24px; align-items:stretch; }
        .fp-about .fpa-people-statement { min-height:425px; display:flex; flex-direction:column; justify-content:space-between; position:relative; isolation:isolate; overflow:hidden; padding:40px; border-radius:27px; background:var(--green-dark); color:white; }
        .fp-about .fpa-people-statement::after { content:''; position:absolute; right:-80px; bottom:-130px; width:320px; height:320px; border:1px solid rgba(255,255,255,.18); box-shadow:0 0 0 38px rgba(255,255,255,.03),0 0 0 85px rgba(255,255,255,.015); border-radius:50%; z-index:-1; }
        .fp-about .fpa-people-statement .fpa-eyebrow { color:#d5e7bb; }
        .fp-about .fpa-people-statement h2 { color:white; font-size:clamp(39px,4.4vw,61px); font-weight:900; letter-spacing:-.055em; line-height:1.08; margin:20px 0 22px; }
        .fp-about .fpa-people-statement h2 em { color:var(--yellow); font:italic 500 1em/1 Georgia,serif; }
        .fp-about .fpa-people-statement p:last-child { margin:0; color:#dce5d2; line-height:1.7; font-size:15px; max-width:420px; }
        .fp-about .fpa-people-list { display:flex; flex-direction:column; gap:0; padding:10px 20px; }
        .fp-about .fpa-people-list-item { display:grid; grid-template-columns:54px 1fr; gap:18px; padding:23px 0; border-bottom:1px solid var(--fpa-border); align-items:start; }
        .fp-about .fpa-people-list-item:last-child { border-bottom:0; }
        .fp-about .fpa-people-list-item i { display:grid; place-items:center; font-size:21px; width:53px; height:53px; color:var(--green-dark); background:#e9efdd; border-radius:50%; }
        .fp-about .fpa-people-list-item h3 { margin:0 0 7px; font-size:22px; }
        .fp-about .fpa-people-list-item p { margin:0; color:#5c6558; font-size:14px; line-height:1.7; }

        /* 07 / COMPANY & BRANDS */
        .fp-about .fpa-brands { background:#fcfaec; }
        .fp-about .fpa-brands-heading { text-align:center; margin-bottom:34px; }
        .fp-about .fpa-brands-heading .fpa-lead { margin-inline:auto; }
        .fp-about .fpa-parent { margin:0 auto; max-width:560px; padding:23px 25px; border-radius:20px; border:1.5px solid var(--black); background:var(--green-dark); color:#fff; text-align:center; }
        .fp-about .fpa-parent small { display:block; font-size:10px; letter-spacing:.16em; color:#d2e7be; font-weight:900; }
        .fp-about .fpa-parent strong { display:block; margin:6px 0 4px; font-size:clamp(20px,2.4vw,29px); font-family:var(--heading); letter-spacing:-.035em; }
        .fp-about .fpa-parent p { font-size:12px; color:#dce5d5; margin:0; }
        .fp-about .fpa-brand-connector { width:2px; height:30px; background:#9cb88a; margin:0 auto; }
        .fp-about .fpa-brand-grid { max-width:790px; margin:0 auto; display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:18px; }
        .fp-about .fpa-brand { background:#fff; border:1px solid #d5dfc8; border-radius:21px; padding:30px; min-width:0; }
        .fp-about .fpa-brand img { width:150px; height:66px; object-fit:contain; object-position:left center; margin:0 0 18px; }
        .fp-about .fpa-brand-name { font:900 24px/1.2 var(--heading); letter-spacing:-.035em; margin:0 0 7px; }
        .fp-about .fpa-brand-label { display:inline-block; background:#e7edda; padding:5px 9px; border-radius:20px; color:var(--green-dark); font-weight:900; font-size:10px; letter-spacing:.07em; margin-bottom:10px; }
        .fp-about .fpa-brand:nth-child(2) .fpa-brand-label { background:#fff0b0; }
        .fp-about .fpa-brand p { margin:0 0 17px; color:#586354; font-size:14px; line-height:1.65; }
        .fp-about .fpa-brand a { font-size:13px; font-weight:900; color:var(--green); text-decoration:underline; text-underline-offset:5px; }

        /* 08 / LOCATION AND CTA */
        .fp-about .fpa-location { background:#fff; }
        .fp-about .fpa-location-grid { display:grid; grid-template-columns:minmax(0,1fr) minmax(0,1fr); gap:22px; }
        .fp-about .fpa-location-info { background:#f5f7ee; border:1px solid #d8e0d0; border-radius:25px; padding:clamp(25px,4vw,46px); }
        .fp-about .fpa-location-info address { font-style:normal; font-size:15px; line-height:1.85; color:#4a5649; margin:22px 0 22px; }
        .fp-about .fpa-location-info address strong { color:var(--green-dark); }
        .fp-about .fpa-location-cta { padding:clamp(27px,4vw,46px); background:#203820; border-radius:25px; display:flex; flex-direction:column; align-items:start; justify-content:space-between; min-height:350px; color:#fff; }
        .fp-about .fpa-location-cta .fpa-eyebrow { color:#dce9c5; }
        .fp-about .fpa-location-cta h2 { font-size:clamp(38px,4.3vw,57px); line-height:1.07; letter-spacing:-.055em; font-weight:900; color:#fff; margin:0 0 16px; }
        .fp-about .fpa-location-cta h2 em { color:var(--yellow); font-style:normal; }
        .fp-about .fpa-location-cta p { font-size:15px; color:#d8e3d4; line-height:1.7; max-width:420px; margin:0 0 22px; }

        @media (max-width: 1100px) {
            .fp-about .fpa-hero-grid { gap:35px; }
            .fp-about .fpa-hero-visual { height:455px; }
            .fp-about .fpa-section { padding:70px 0; }
            .fp-about .fpa-product-visual { height:250px; }
            .fp-about .fpa-product-info { padding:20px; }
        }
        @media (max-width: 900px) {
            .fp-about .fpa-hero-grid { grid-template-columns:1fr; }
            .fp-about .fpa-hero { padding:35px 0 60px; }
            .fp-about .fpa-crumb { margin-bottom:30px; }
            .fp-about .fpa-hero-visual { max-width:630px; width:100%; height:460px; justify-self:center; }
            .fp-about .fpa-roots-grid { grid-template-columns:1fr; }
            .fp-about .fpa-roots-image { height:390px; }
            .fp-about .fpa-people-grid { grid-template-columns:1fr; }
            .fp-about .fpa-people-statement { min-height:340px; }
            .fp-about .fpa-location-grid { grid-template-columns:1fr; }
            .fp-about .fpa-process-grid { grid-template-columns:repeat(2,minmax(0,1fr)); row-gap:34px; }
        }
        @media (max-width: 680px) {
            .fp-about .container { width:min(1200px,calc(100% - 36px)); }
            .fp-about .fpa-section { padding:54px 0; }
            .fp-about .fpa-h2 { font-size:clamp(33px,8.2vw,44px); }
            .fp-about .fpa-hero { padding:28px 0 54px; }
            .fp-about .fpa-hero h1 { font-size:clamp(43px,10.6vw,61px); }
            .fp-about .fpa-hero-visual { height:350px; border-radius:23px; }
            .fp-about .fpa-pack-label { font-size:9px; }
            .fp-about .fpa-product-grid { grid-template-columns:1fr; }
            .fp-about .fpa-product { display:grid; grid-template-columns:minmax(0,42%) minmax(0,58%); align-items:stretch; }
            .fp-about .fpa-product-visual { height:100%; min-height:210px; }
            .fp-about .fpa-product-info { border-top:0; border-left:1.5px solid var(--black); padding:19px 18px; }
            .fp-about .fpa-product h3 { font-size:25px; }
            .fp-about .fpa-section-head { flex-direction:column; align-items:start; gap:18px; }
            .fp-about .fpa-process-grid { grid-template-columns:1fr; gap:25px; }
            .fp-about .fpa-process-item { display:grid; grid-template-columns:58px minmax(0,1fr); gap:3px 15px; grid-template-areas:'num num' 'icon title' 'icon content'; }
            .fp-about .fpa-process-num { grid-area:num; }
            .fp-about .fpa-process-icon { grid-area:icon; margin:10px 0 0; width:54px; height:54px; }
            .fp-about .fpa-process-item h3 { grid-area:title; margin:9px 0 3px; }
            .fp-about .fpa-process-item p { grid-area:content; }
            .fp-about .fpa-why-grid { grid-template-columns:1fr; gap:12px; }
            .fp-about .fpa-why-item { padding:22px; }
            .fp-about .fpa-why-top { margin-bottom:16px; }
            .fp-about .fpa-brand-grid { grid-template-columns:1fr; }
            .fp-about .fpa-people-statement, .fp-about .fpa-people-list, .fp-about .fpa-location-cta { padding:26px; }
            .fp-about .fpa-people-list-item { grid-template-columns:45px minmax(0,1fr); gap:12px; }
            .fp-about .fpa-people-list-item i { width:44px; height:44px; font-size:19px; }
            .fp-about .fpa-people-list-item h3 { font-size:20px; }
            .fp-about .fpa-location-cta { min-height:310px; }
            .fp-about .fpa-roots-image { height:320px; }
            .fp-about .fpa-roots-stamp { font-size:10px; }
        }
        @media (max-width: 380px) {
            .fp-about .fpa-hero-visual { height:315px; }
            .fp-about .fpa-product { grid-template-columns:minmax(0,40%) minmax(0,60%); }
            .fp-about .fpa-product-info { padding:16px 13px; }
            .fp-about .fpa-product-info p:not(.fpa-product-tag) { font-size:12px; }
            .fp-about .pill-button, .fp-about .fpa-outline-btn { padding:14px 17px; font-size:12px; }
        }
        @media (prefers-reduced-motion: reduce) {
            .fp-about *, .fp-about *::before, .fp-about *::after { scroll-behavior:auto !important; transition-duration:.01ms !important; animation-duration:.01ms !important; }
        }
    </style>
</head>
<body class="retailer-page fp-about">
@include('farm-project.partials.header')

<main id="main-content">
    <!-- 01 / HERO -->
    <section class="fpa-hero" aria-labelledby="fpa-page-title">
        <div class="container fpa-hero-grid">
            <div>
                <div class="fpa-crumb"><a href="{{ route('retailer') }}">THE FARM PROJECT</a><span>/</span><strong>ABOUT US</strong></div>
                <p class="fpa-eyebrow">A BRAND BY KAUSHAL AGRO INDUSTRIES</p>
                <h1 id="fpa-page-title">Rooted in Bihar.<br><em>Built on Quality.</em></h1>
                <p class="fpa-hero-copy">The Farm Project brings Kaushal Agro Industries' makhana processing and grading focus to businesses exploring plain makhana products, quality options and supply enquiries.</p>
                <div class="fpa-actions">
                    <a class="pill-button pill-black" href="{{ route('retailer') }}#plain-makhana">Explore our products <span aria-hidden="true">↗</span></a>
                    <a class="fpa-outline-btn" href="#our-roots">Our roots <span aria-hidden="true">↓</span></a>
                </div>
                <p class="fpa-hero-under">✳ PREMIUM &nbsp; ✳ SUPREME &nbsp; ✳ STANDARD</p>
            </div>
            <div class="fpa-hero-visual" role="img" aria-label="The Farm Project Premium, Supreme and Standard makhana reference packs">
                <span class="fpa-hero-sticker">THREE<br>RANGES ✳</span>
                <img class="fpa-pack fpa-pack--red" src="{{ asset('assets/farm-project/images/red-bg-removed.png') }}" alt="" width="1354" height="1161" fetchpriority="high" decoding="async">
                <img class="fpa-pack fpa-pack--pink" src="{{ asset('assets/farm-project/images/pink-bg-removed.png') }}" alt="" width="1354" height="1161" fetchpriority="high" decoding="async">
                <img class="fpa-pack fpa-pack--green" src="{{ asset('assets/farm-project/images/green-bg-removed.png') }}" alt="" width="1354" height="1161" fetchpriority="high" decoding="async">
                <span class="fpa-pack-label">THE FARM PROJECT · MAKHANA</span>
            </div>
        </div>
    </section>

    <!-- 02 / OUR ROOTS -->
    <section class="fpa-section fpa-roots" id="our-roots" aria-labelledby="fpa-roots-title">
        <div class="container fpa-roots-grid">
            <div class="fpa-roots-image">
                <img src="{{ asset('assets/kaushal/images/about-makhana.webp') }}" alt="Plain makhana in a wooden bowl" width="614" height="776" loading="lazy" decoding="async">
                <span class="fpa-roots-stamp">PURNIA · BIHAR ✳</span>
            </div>
            <div class="fpa-roots-copy">
                <p class="fpa-eyebrow">02 / OUR ROOTS</p>
                <h2 class="fpa-h2" id="fpa-roots-title">From Bihar's roots.<br><em>To your business.</em></h2>
                <p>Kaushal Agro Industries Private Limited is based in Purnia, Bihar. The company focuses on makhana processing, careful grading and quality-led handling, building on the region's makhana heritage.</p>
                <p><strong>The Farm Project</strong> is a brand by Kaushal Agro Industries. Our purpose is straightforward: help retailers, traders and bulk buyers explore the makhana ranges and details relevant to their needs.</p>
                <div class="fpa-roots-divider"><i class="fa-solid fa-seedling" aria-hidden="true"></i> A BRAND BY KAUSHAL AGRO INDUSTRIES</div>
            </div>
        </div>
    </section>

    <!-- 03 / WHAT WE DO -->
    <section class="fpa-section fpa-products" id="our-products" aria-labelledby="fpa-products-title">
        <div class="container">
            <div class="fpa-section-head">
                <div>
                    <p class="fpa-eyebrow">03 / WHAT WE DO</p>
                    <h2 class="fpa-h2" id="fpa-products-title">Products for<br><em>different business needs.</em></h2>
                </div>
                <a class="fpa-inline-link" href="{{ route('retailer') }}#plain-makhana">View all products <span aria-hidden="true">↗</span></a>
            </div>
            <div class="fpa-product-grid">
                <article class="fpa-product">
                    <div class="fpa-product-visual"><img src="{{ asset('assets/farm-project/images/green-bg-removed.png') }}" alt="Green packaging reference for Premium makhana" width="1354" height="1161" loading="lazy" decoding="async"></div>
                    <div class="fpa-product-info"><p class="fpa-product-tag">01 / PURE GRADES</p><h3>Premium</h3><p>Pure-grade makhana options grouped by size, with grade details available through an enquiry.</p></div>
                </article>
                <article class="fpa-product">
                    <div class="fpa-product-visual"><img src="{{ asset('assets/farm-project/images/pink-bg-removed.png') }}" alt="Pink packaging reference for Supreme makhana" width="1354" height="1161" loading="lazy" decoding="async"></div>
                    <div class="fpa-product-info"><p class="fpa-product-tag">02 / HANDPICKED QUALITY</p><h3>Supreme</h3><p>Handpicked-quality range with a focus on additional grading and colour sorting.</p></div>
                </article>
                <article class="fpa-product">
                    <div class="fpa-product-visual"><img src="{{ asset('assets/farm-project/images/red-bg-removed.png') }}" alt="Red packaging reference for Standard makhana" width="1354" height="1161" loading="lazy" decoding="async"></div>
                    <div class="fpa-product-info"><p class="fpa-product-tag">03 / MIXED SIZE</p><h3>Standard</h3><p>Mixed-size makhana range with selected Plus-grade options for different requirements.</p></div>
                </article>
            </div>
            <p class="fpa-product-note">Packaging photos are reference visuals. Confirm exact pack details, grades and supply information with the team before ordering.</p>
        </div>
    </section>

    <!-- 04 / PROCESS -->
    <section class="fpa-section fpa-process" id="our-approach" aria-labelledby="fpa-process-title">
        <div class="container">
            <p class="fpa-eyebrow">04 / OUR APPROACH</p>
            <h2 class="fpa-h2" id="fpa-process-title">Care at every step.<br><em>From processing to packing.</em></h2>
            <p class="fpa-lead">Our existing process covers washing, drying, grading, roasting, popping, inspection and packaging. Here's the simple overview.</p>
            <div class="fpa-process-grid">
                <article class="fpa-process-item"><span class="fpa-process-num">01 / PREPARATION</span><span class="fpa-process-icon"><i class="fa-solid fa-droplet" aria-hidden="true"></i></span><h3>Prepare</h3><p>Washing, drying and initial grading ready makhana seeds for the next stages.</p></article>
                <article class="fpa-process-item"><span class="fpa-process-num">02 / PROCESSING</span><span class="fpa-process-icon"><i class="fa-solid fa-gears" aria-hidden="true"></i></span><h3>Process</h3><p>Roasting, popping and cleaning are part of the processing sequence.</p></article>
                <article class="fpa-process-item"><span class="fpa-process-num">03 / GRADING</span><span class="fpa-process-icon"><i class="fa-solid fa-layer-group" aria-hidden="true"></i></span><h3>Grade</h3><p>Popped makhana goes through size grading and colour sorting.</p></article>
                <article class="fpa-process-item"><span class="fpa-process-num">04 / PACKAGING</span><span class="fpa-process-icon"><i class="fa-solid fa-box" aria-hidden="true"></i></span><h3>Pack</h3><p>Finished makhana is checked and prepared for packaging.</p></article>
            </div>
            <div class="fpa-process-link"><a class="fpa-inline-link" href="{{ route('retailer') }}#our-process">Explore the 10-step process <span aria-hidden="true">↗</span></a></div>
        </div>
    </section>

    <!-- 05 / WHY THE FARM PROJECT -->
    <section class="fpa-section fpa-why" id="why-the-farm-project" aria-labelledby="fpa-why-title">
        <div class="container">
            <p class="fpa-eyebrow">05 / WHY THE FARM PROJECT</p>
            <h2 class="fpa-h2" id="fpa-why-title">Simple products.<br><em>Clear conversations.</em></h2>
            <div class="fpa-why-grid">
                <article class="fpa-why-item"><div class="fpa-why-top"><span>01 / PRODUCT FOCUS</span><i class="fa-solid fa-box-open" aria-hidden="true"></i></div><h3>Find your range.</h3><p>Explore Premium, Supreme and Standard makhana ranges before making an enquiry.</p></article>
                <article class="fpa-why-item"><div class="fpa-why-top"><span>02 / QUALITY FOCUS</span><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></div><h3>Know the details.</h3><p>Discuss grades, handling, packaging and the specifications that matter to your business.</p></article>
                <article class="fpa-why-item"><div class="fpa-why-top"><span>03 / BUSINESS FOCUS</span><i class="fa-solid fa-comments" aria-hidden="true"></i></div><h3>Ask with ease.</h3><p>Share your location, business type and quantity requirements to start a conversation.</p></article>
            </div>
        </div>
    </section>

    <!-- 06 / PEOPLE & PROMISE -->
    <section class="fpa-section fpa-people" id="our-people" aria-labelledby="fpa-people-title">
        <div class="container fpa-people-grid">
            <div class="fpa-people-statement">
                <div><p class="fpa-eyebrow">06 / OUR PEOPLE & OUR PROMISE</p><h2 id="fpa-people-title">Good products<br>begin with<br><em>care and people.</em></h2></div>
                <p>From the region where makhana is grown to the teams who handle and prepare it, we value care, consistency and clear communication.</p>
            </div>
            <div class="fpa-people-list">
                <article class="fpa-people-list-item"><i class="fa-solid fa-seedling" aria-hidden="true"></i><div><h3>Our sourcing roots</h3><p>Our work is connected to Bihar's makhana heritage and the people involved in the supply journey.</p></div></article>
                <article class="fpa-people-list-item"><i class="fa-solid fa-industry" aria-hidden="true"></i><div><h3>Processing and grading</h3><p>Preparation, grading and packaging bring structure to the product range we discuss with buyers.</p></div></article>
                <article class="fpa-people-list-item"><i class="fa-solid fa-handshake" aria-hidden="true"></i><div><h3>Business relationships</h3><p>We believe in product-specific questions and clear information when planning a potential supply relationship.</p></div></article>
            </div>
        </div>
    </section>

    <!-- 07 / BRAND RELATIONSHIP -->
    <section class="fpa-section fpa-brands" id="our-brands" aria-labelledby="fpa-brands-title">
        <div class="container">
            <div class="fpa-brands-heading"><p class="fpa-eyebrow">07 / OUR FAMILY</p><h2 class="fpa-h2" id="fpa-brands-title">One company.<br><em>Two distinct brands.</em></h2><p class="fpa-lead">Kaushal Agro Industries brings together a business-focused makhana brand and a consumer snack brand, each with its own purpose.</p></div>
            <div class="fpa-parent"><small>PARENT COMPANY</small><strong>Kaushal Agro Industries</strong><p>Purnia, Bihar · Makhana processing and grading</p></div>
            <div class="fpa-brand-connector" aria-hidden="true"></div>
            <div class="fpa-brand-grid">
                <article class="fpa-brand">
                    <span class="fpa-brand-label">BUSINESS / BULK MAKHANA</span>
                    <img src="{{ asset('assets/farm-project/images/black-logo.png') }}" alt="The Farm Project logo" width="1254" height="1254" loading="lazy">
                    <p>Plain makhana ranges and grade enquiries for retailers, traders and bulk buyers.</p>
                    <a href="{{ route('retailer') }}">Explore The Farm Project ↗</a>
                </article>
                <article class="fpa-brand">
                    <span class="fpa-brand-label">CONSUMER SNACKS</span>
                    <h3 class="fpa-brand-name">KRUNKO</h3>
                    <p>Flavoured makhana snacks created for everyday snacking and consumer enquiries.</p>
                    <a href="{{ url('/krunkoo') }}">Explore KRUNKO ↗</a>
                </article>
            </div>
        </div>
    </section>

    <!-- 08 / LOCATION & CTA -->
    <section class="fpa-section fpa-location" id="our-location" aria-labelledby="fpa-location-title">
        <div class="container fpa-location-grid">
            <div class="fpa-location-info">
                <p class="fpa-eyebrow">08 / OUR LOCATION</p>
                <h2 class="fpa-h2" id="fpa-location-title">Proudly based in<br><em>Purnia, Bihar.</em></h2>
                <p class="fpa-lead">The manufacturing unit of Kaushal Agro Industries is located in Purnia, Bihar.</p>
                <address><strong>Kaushal Agro Industries Pvt. Ltd.</strong><br>Plug n Play Shed B1, Gate No. 3,<br>Industrial Growth Centre Maranga,<br>Purnia, Bihar – 854303, India.</address>
                <a class="fpa-inline-link" href="https://www.google.com/maps/search/?api=1&amp;query=Kaushal%20Agro%20Industries%20Pvt%20Ltd%20Maranga%20Purnia%20Bihar&amp;query_place_id=ChIJyTYkVgD97zkRRxH6mAZXn9U" target="_blank" rel="noopener noreferrer">View on Google Maps <span aria-hidden="true">↗</span></a>
            </div>
            <div class="fpa-location-cta">
                <div><p class="fpa-eyebrow">LET'S TALK BUSINESS</p><h2>Interested in<br><em>our makhana?</em></h2><p>Explore our product ranges or send your requirements to The Farm Project team.</p></div>
                <div class="fpa-actions"><a class="pill-button pill-yellow" href="{{ url('/the-farm-project/contact') }}">Contact our team <span aria-hidden="true">↗</span></a></div>
            </div>
        </div>
    </section>
</main>

@include('farm-project.partials.footer')
</body>
</html>
