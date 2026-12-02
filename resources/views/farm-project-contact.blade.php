<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#ffdf00">
    <meta name="description" content="Contact The Farm Project about makhana products, grades, business supply, bulk enquiries and partnership questions.">
    <title>Contact Us | The Farm Project — Makhana for Business</title>
    <link rel="canonical" href="{{ route('farm.contact') }}">
    {{-- Shared Farm Project stylesheet and navigation behavior. --}}
    <link rel="stylesheet" href="{{ asset('assets/farm-project/css/retailer.css') }}?v=20261202">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    {{-- Existing script handles the exact same mobile navigation and footer year. --}}
    <script defer src="{{ asset('assets/farm-project/js/retailer.js') }}"></script>

    <style>
        /* THE FARM PROJECT CONTACT — page-specific styles. */
        .fp-contact .fp-contact-hero { position: relative; padding: 72px 0 78px; background: #fcfaec; overflow: hidden; }
        .fp-contact .fp-contact-hero::before { content: ""; position: absolute; width: 480px; height: 480px; border-radius: 50%; right: -220px; top: -220px; background: #e6edcd; opacity: .62; pointer-events: none; }
        .fp-contact .fp-contact-hero-grid { position: relative; display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, .86fr); gap: clamp(30px, 5vw, 70px); align-items: center; }
        .fp-contact .fp-contact-crumb { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; font-size: 12px; font-weight: 800; color: #566a45; margin-bottom: 40px; }
        .fp-contact .fp-contact-crumb a { text-decoration: underline; text-underline-offset: 3px; }
        .fp-contact .fp-contact-crumb span { color: #9ba890; }
        .fp-contact .fp-contact-eyebrow { display: flex; gap: 12px; align-items: center; font-size: 12px; letter-spacing: .12em; font-weight: 900; color: var(--green); margin: 0 0 18px; }
        .fp-contact .fp-contact-eyebrow::before { content: "✳"; color: #9aab3b; font-size: 21px; line-height: 1; }
        .fp-contact .fp-contact-hero h1 { font-family: var(--heading); font-size: clamp(51px, 5.9vw, 88px); font-weight: 900; letter-spacing: -.062em; line-height: .99; max-width: 700px; margin: 0 0 25px; }
        .fp-contact .fp-contact-hero h1 em { color: var(--green); font-style: normal; }
        .fp-contact .fp-contact-hero-desc { font-size: clamp(15px, 1.35vw, 17px); line-height: 1.7; max-width: 510px; color: #505749; margin: 0 0 27px; }
        .fp-contact .fp-contact-actions { display: flex; align-items: center; gap: 14px; flex-wrap: wrap; }
        .fp-contact .fp-contact-textlink { display: inline-flex; align-items: center; gap: 8px; text-decoration: underline; text-underline-offset: 5px; font-size: 13px; font-weight: 900; padding: 12px 6px; }
        .fp-contact .fp-contact-intro-note { margin: 24px 0 0; font-size: 11px; letter-spacing: .11em; font-weight: 900; color: #647345; }
        .fp-contact .fp-contact-art { position: relative; min-height: 480px; display: flex; align-items: flex-end; justify-content: center; background: radial-gradient(circle at 48% 38%, #fcf5c2 0%, #f4f0c8 43%, #e1ebd1 100%); border: 2px solid var(--black); border-radius: 30px; box-shadow: 9px 10px 0 rgba(24,26,20,.13); isolation: isolate; }
        .fp-contact .fp-contact-art::before { content: ""; position: absolute; border: 1px solid rgba(40,83,37,.16); border-radius: 50%; width: 340px; height: 340px; top: 60px; left: 50%; transform: translateX(-50%); box-shadow: 0 0 0 28px rgba(40,83,37,.035), 0 0 0 65px rgba(40,83,37,.025); z-index: -1; }
        .fp-contact .fp-contact-art img { width: min(78%, 355px); height: 458px; object-fit: contain; object-position: center bottom; filter: drop-shadow(0 12px 12px rgba(25,55,25,.08)); }
        .fp-contact .fp-contact-art-sticker { position: absolute; top: 25px; left: -22px; width: 112px; height: 112px; display: grid; place-items: center; text-align: center; font-family: var(--heading); font-size: 17px; font-weight: 900; line-height: 1.1; transform: rotate(-12deg); color: var(--black); border: 2px solid var(--black); border-radius: 50%; background: var(--yellow); box-shadow: 3px 4px 0 rgba(24,26,20,.13); }
        .fp-contact .fp-contact-art-tag { position: absolute; right: 20px; bottom: 20px; background: #fffef2; border: 1px solid rgba(24,26,20,.22); border-radius: 999px; padding: 10px 15px; color: var(--green-dark); font-size: 11px; font-weight: 900; letter-spacing: .035em; }

        .fp-contact .fp-contact-topics { background: #fff; padding: 50px 0 47px; }
        .fp-contact .fp-contact-topic-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 30px; }
        .fp-contact .fp-contact-topic { border-top: 2px solid var(--black); padding-top: 20px; min-width: 0; }
        .fp-contact .fp-contact-topic-index { color: var(--green); font-family: var(--heading); font-size: 14px; font-weight: 900; }
        .fp-contact .fp-contact-topic-icon { display: flex; justify-content: center; align-items: center; width: 64px; height: 64px; border-radius: 50%; margin: 20px 0 15px; color: var(--green-dark); font-size: 26px; background: #e4edd4; }
        .fp-contact .fp-contact-topic:nth-child(2) .fp-contact-topic-icon { background: #fff0a5; }
        .fp-contact .fp-contact-topic:nth-child(3) .fp-contact-topic-icon { background: #ffded5; }
        .fp-contact .fp-contact-topic-icon svg { width: 27px; height: 27px; fill: none; stroke: currentColor; stroke-width: 1.9; stroke-linecap: round; stroke-linejoin: round; }
        .fp-contact .fp-contact-topic h2 { font-size: 24px; font-weight: 850; letter-spacing: -.045em; margin: 0 0 8px; }
        .fp-contact .fp-contact-topic p { font-size: 14px; line-height: 1.6; color: #60695a; max-width: 310px; margin: 0; }

        .fp-contact .fp-contact-main { padding: 76px 0 90px; background: var(--cream); scroll-margin-top: 110px; }
        .fp-contact .fp-contact-main-head { margin-bottom: 34px; }
        .fp-contact .fp-contact-main-head .section-kicker { margin-bottom: 12px; }
        .fp-contact .fp-contact-main-head h2 { max-width: 810px; margin: 0; font-size: clamp(37px, 4.5vw, 61px); }
        .fp-contact .fp-contact-main-head h2 em { color: var(--green); font-style: normal; }
        .fp-contact .fp-contact-main-grid { display: grid; grid-template-columns: minmax(0, .75fr) minmax(0, 1.25fr); align-items: start; gap: 24px; }
        .fp-contact .fp-contact-info { min-height: 600px; position: relative; isolation: isolate; overflow: hidden; background: #203820; color: #fff; border-radius: 27px; padding: clamp(26px, 3vw, 43px); display: flex; flex-direction: column; justify-content: space-between; }
        .fp-contact .fp-contact-info::after { content: ""; position: absolute; right: -92px; bottom: -100px; width: 300px; height: 300px; border: 1px solid rgba(255,255,255,.15); border-radius: 50%; box-shadow: 0 0 0 35px rgba(255,255,255,.025),0 0 0 80px rgba(255,255,255,.02); z-index: -1; }
        .fp-contact .fp-contact-info-label { color: #d8e7b1; font-size: 11px; letter-spacing: .14em; font-weight: 900; margin: 0 0 28px; }
        .fp-contact .fp-contact-info h3 { color: #fff; font-size: clamp(39px, 4vw, 57px); line-height: 1.04; margin: 0 0 20px; }
        .fp-contact .fp-contact-info h3 em { color: #ffdf00; font: italic 500 1em/1.04 Georgia, serif; }
        .fp-contact .fp-contact-info-text { color: #d4e0d1; font-size: 15px; line-height: 1.72; max-width: 320px; }
        .fp-contact .fp-contact-info-lines { border-top: 1px solid rgba(255,255,255,.25); padding-top: 24px; margin-top: 30px; }
        .fp-contact .fp-contact-info-lines strong { display: block; font-size: 10px; letter-spacing: .15em; color: #c7ddae; margin: 0 0 9px; }
        .fp-contact .fp-contact-info-lines a { display: inline-block; max-width: 100%; color: #fff; font-size: clamp(14px, 1.8vw, 20px); font-weight: 800; overflow-wrap: anywhere; text-decoration: underline; text-decoration-color: #8daa6d; text-underline-offset: 5px; }
        .fp-contact .fp-contact-info-tail { color: #d9e6d3; font-size: 12px; font-weight: 700; letter-spacing: .025em; margin: 24px 0 0; }
        .fp-contact .fp-contact-form-card { background: #fff; border: 1.5px solid var(--black); box-shadow: 7px 8px 0 rgba(24,26,20,.11); border-radius: 27px; padding: clamp(24px, 4vw, 46px); min-width: 0; }
        .fp-contact .fp-contact-form-heading { border-bottom: 1px solid var(--line); padding-bottom: 24px; margin-bottom: 25px; display: flex; justify-content: space-between; gap: 20px; align-items: flex-start; }
        .fp-contact .fp-contact-form-heading h3 { margin: 0 0 6px; font-size: clamp(26px, 2.8vw, 38px); }
        .fp-contact .fp-contact-form-heading p { margin: 0; color: #656a5e; font-size: 13px; }
        .fp-contact .fp-contact-form-stamp { white-space: nowrap; background: var(--yellow); font: 900 12px/1 var(--heading); border: 1.5px solid var(--black); padding: 12px; border-radius: 50px; transform: rotate(-7deg); }
        .fp-contact .fp-contact-form-fields { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; }
        .fp-contact .fp-contact-field { display: flex; flex-direction: column; gap: 7px; min-width: 0; }
        .fp-contact .fp-contact-field--full { grid-column: 1 / -1; }
        .fp-contact .fp-contact-field label { font-weight: 800; font-size: 13px; color: #303c2e; }
        .fp-contact .fp-contact-field label span { color: #7a8072; font-size: 11px; font-weight: 600; }
        .fp-contact .fp-contact-field input, .fp-contact .fp-contact-field select, .fp-contact .fp-contact-field textarea { display: block; width: 100%; background: #fdfdf9; border: 1.5px solid #d9dfd4; border-radius: 12px; padding: 13px 14px; min-height: 52px; color: var(--black); font-size: 14px; transition: border-color .2s, box-shadow .2s; }
        .fp-contact .fp-contact-field textarea { min-height: 140px; resize: vertical; }
        .fp-contact .fp-contact-field :is(input,select,textarea):focus { border-color: var(--green); outline: 2px solid rgba(54,91,40,.18); outline-offset: 2px; }
        .fp-contact .fp-contact-field .is-invalid { border-color: #a92f31 !important; background: #fffafa; }
        .fp-contact .fp-contact-field .fp-contact-error { font-size: 12px; color: #9f2734; font-weight: 700; }
        .fp-contact .fp-contact-consent { display: flex; align-items: flex-start; gap: 11px; padding: 17px 0 13px; font-size: 13px; line-height: 1.6; font-weight: 600; color: #414840; }
        .fp-contact .fp-contact-consent input { width: 19px; height: 19px; margin: 2px 0 0; accent-color: var(--green); flex: none; }
        .fp-contact .fp-contact-consent span { flex: 1; }
        .fp-contact .fp-contact-form-bottom { border-top: 1px solid var(--line); padding-top: 22px; display: flex; align-items: center; gap: 20px; flex-wrap: wrap; }
        .fp-contact .fp-contact-form-bottom small { color: #72786c; max-width: 200px; line-height: 1.55; }
        .fp-contact .fp-contact-alert { border-radius: 12px; padding: 15px 17px; margin-bottom: 20px; font-size: 14px; line-height: 1.5; font-weight: 700; }
        .fp-contact .fp-contact-alert--success { background: #e1efda; border: 1px solid #8eb581; color: #1b4a26; }
        .fp-contact .fp-contact-alert--error { background: #fff1ee; border: 1px solid #e5a3a3; color: #8a2830; }
        .fp-contact .fp-contact-hp { position: absolute; left: -10000px; width: 1px; height: 1px; overflow: hidden; }
        .fp-contact .fp-contact-bottom-strip { background: #f1efdc; padding: 25px 0; border-top: 1px solid #e5e7d5; }
        .fp-contact .fp-contact-bottom-strip .container { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 20px; }
        .fp-contact .fp-contact-bottom-strip p { margin: 0; font: 800 17px/1.35 var(--heading); }
        .fp-contact .fp-contact-bottom-strip a { font-weight: 900; font-size: 13px; color: var(--green); text-decoration: underline; text-underline-offset: 5px; }
        @media(max-width: 1000px) { .fp-contact .fp-contact-hero-grid { gap: 28px; } .fp-contact .fp-contact-hero h1 { font-size: clamp(48px, 6.4vw, 66px); } .fp-contact .fp-contact-art { min-height: 400px; } .fp-contact .fp-contact-art img { height: 380px; } .fp-contact .fp-contact-main-grid { grid-template-columns: minmax(0,.83fr) minmax(0,1.17fr); } .fp-contact .fp-contact-info { padding: 27px; } }
        @media(max-width: 800px) { .fp-contact .fp-contact-hero { padding: 42px 0 55px; } .fp-contact .fp-contact-hero-grid { grid-template-columns: minmax(0,1fr); gap: 40px; } .fp-contact .fp-contact-crumb { margin-bottom: 25px; } .fp-contact .fp-contact-hero h1 { max-width: 680px; } .fp-contact .fp-contact-art { min-height: 360px; max-width: 580px; margin: auto; width: 100%; } .fp-contact .fp-contact-art img { height: 365px; } .fp-contact .fp-contact-main { padding: 54px 0 60px; } .fp-contact .fp-contact-main-grid { grid-template-columns: 1fr; } .fp-contact .fp-contact-info { min-height: 310px; } .fp-contact .fp-contact-topic-grid { gap: 20px; } }
        @media(max-width: 600px) { .fp-contact .fp-contact-hero { padding: 29px 0 43px; } .fp-contact .fp-contact-hero h1 { font-size: clamp(45px, 10.4vw, 59px); } .fp-contact .fp-contact-hero-desc { font-size: 14px; } .fp-contact .fp-contact-actions .pill-button { width: 100%; } .fp-contact .fp-contact-art { min-height: 315px; border-radius: 22px; } .fp-contact .fp-contact-art img { height: 322px; } .fp-contact .fp-contact-art-sticker { width: 82px; height: 82px; font-size: 12px; left: -6px; top: 13px; } .fp-contact .fp-contact-art-tag { font-size: 10px; padding: 8px; right: 10px; bottom: 10px; } .fp-contact .fp-contact-topics { padding: 36px 0; } .fp-contact .fp-contact-topic-grid { grid-template-columns: 1fr; gap: 22px; } .fp-contact .fp-contact-topic { display: grid; grid-template-columns: 50px 1fr; grid-template-areas: "n n" "i t" "i p"; gap: 4px 15px; padding-top: 15px; } .fp-contact .fp-contact-topic-index { grid-area: n; } .fp-contact .fp-contact-topic-icon { grid-area: i; width: 48px; height: 48px; font-size: 20px; margin: 10px 0 0; } .fp-contact .fp-contact-topic-icon svg { width: 27px; height: 27px; fill: none; stroke: currentColor; stroke-width: 1.9; stroke-linecap: round; stroke-linejoin: round; }
        .fp-contact .fp-contact-topic h2 { grid-area: t; font-size: 21px; margin: 8px 0 0; } .fp-contact .fp-contact-topic p { grid-area: p; font-size: 13px; } .fp-contact .fp-contact-main { padding: 44px 0 52px; } .fp-contact .fp-contact-main-head { margin-bottom: 22px; } .fp-contact .fp-contact-info { min-height: 370px; } .fp-contact .fp-contact-form-card { padding: 24px 20px; border-radius: 21px; box-shadow: 5px 6px 0 rgba(24,26,20,.09); } .fp-contact .fp-contact-form-heading { gap: 12px; } .fp-contact .fp-contact-form-stamp { display: none; } .fp-contact .fp-contact-form-fields { grid-template-columns: 1fr; gap: 16px; } .fp-contact .fp-contact-form-bottom .pill-button { width: 100%; } }
        @media(prefers-reduced-motion:reduce) { .fp-contact .pill-button { transition: none; } }
    </style>
</head>
<body class="retailer-page fp-contact">
@include('farm-project.partials.header')
<main id="main-content">
    <section class="fp-contact-hero" aria-labelledby="fp-contact-title">
        <div class="container fp-contact-hero-grid">
            <div>
                <div class="fp-contact-crumb"><a href="{{ route('retailer') }}">THE FARM PROJECT</a><span>/</span><strong>CONTACT US</strong></div>
                <p class="fp-contact-eyebrow">FOR RETAILERS, TRADERS &amp; BUSINESS ENQUIRIES</p>
                <h1 id="fp-contact-title">Let's talk<br><em>makhana.</em></h1>
                <p class="fp-contact-hero-desc">Questions about our products, grades, quantities or supply? Tell us what your business needs and let's start a conversation.</p>
                <div class="fp-contact-actions">
                    <a class="pill-button pill-black" href="#contact-form">Send a message <span aria-hidden="true">↗</span></a>
                    <a class="fp-contact-textlink" href="{{ route('retailer') }}#plain-makhana">Explore our products ↗</a>
                </div>
                <p class="fp-contact-intro-note">✳ PRODUCT QUESTIONS &nbsp; ✳ BULK ENQUIRIES &nbsp; ✳ LET'S CONNECT</p>
            </div>
            <div class="fp-contact-art">
                <span class="fp-contact-art-sticker" aria-hidden="true">LET'S<br>TALK<br>✳</span>
                <img src="{{ asset('assets/farm-project/images/how-to-enquire-mascot (2).png') }}" alt="The Farm Project makhana mascot showing a product pouch and enquiry checklist" width="1086" height="1448" fetchpriority="high" decoding="async">
                <span class="fp-contact-art-tag">THE FARM PROJECT ✳ ENQUIRIES</span>
            </div>
        </div>
    </section>

    <section class="fp-contact-topics" aria-label="What you can contact us about">
        <div class="container fp-contact-topic-grid">
            <article class="fp-contact-topic">
                <span class="fp-contact-topic-index">01 / PRODUCT QUESTIONS</span>
                <span class="fp-contact-topic-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3 9l9 4 9-4M12 13v9M3 9l4-5 5 3 5-3 4 5v9l-9 4-9-4V9Z"/></svg></span>
                <h2>Explore our ranges.</h2>
                <p>Ask about Premium, Supreme, Standard and the grade options relevant to your business.</p>
            </article>
            <article class="fp-contact-topic">
                <span class="fp-contact-topic-index">02 / BULK REQUIREMENTS</span>
                <span class="fp-contact-topic-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3 10l5-3 5 3v7l-5 3-5-3v-7ZM8 13v7M3 10l5 3 5-3M13 4l4-2 4 2v7l-4 2-4-2V4ZM17 7v6M13 4l4 3 4-3"/></svg></span>
                <h2>Discuss quantities.</h2>
                <p>Share your estimated needs and questions about packaging, availability or supply.</p>
            </article>
            <article class="fp-contact-topic">
                <span class="fp-contact-topic-index">03 / GENERAL QUESTIONS</span>
                <span class="fp-contact-topic-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M20 11a8 8 0 0 1-8 8 9 9 0 0 1-4-.9L3 20l1.9-5A8 8 0 1 1 20 11Z"/><path d="M8 11h.01M12 11h.01M16 11h.01" stroke-width="3"/></svg></span>
                <h2>Start a conversation.</h2>
                <p>Have another business question or collaboration idea? Send our team a message.</p>
            </article>
        </div>
    </section>

    <section class="fp-contact-main" id="contact-form" aria-labelledby="fp-contact-form-title">
        <div class="container">
            <header class="fp-contact-main-head">
                <p class="section-kicker">SEND YOUR MESSAGE</p>
                <h2 id="fp-contact-form-title">Tell us what<br><em>your business needs.</em></h2>
            </header>
            <div class="fp-contact-main-grid">
                <aside class="fp-contact-info" aria-label="Direct contact information">
                    <div>
                        <p class="fp-contact-info-label">✳ THE FARM PROJECT</p>
                        <h3>Better questions.<br><em>Better conversations.</em></h3>
                        <p class="fp-contact-info-text">Whether you're ready with a quantity or still exploring options, share your question with us. We'll use the details you provide to follow up about your enquiry.</p>
                    </div>
                    <div>
                        <div class="fp-contact-info-lines">
                            <strong>EMAIL OUR TEAM DIRECTLY</strong>
                            <a href="mailto:info@thefarmproject.co.in">info@thefarmproject.co.in ↗</a>
                        </div>
                        <p class="fp-contact-info-tail">A brand by Kaushal Agro Industries ✳</p>
                    </div>
                </aside>

                <div class="fp-contact-form-card">
                    <div class="fp-contact-form-heading">
                        <div>
                            <p class="section-kicker" style="margin:0 0 8px">CONTACT FORM</p>
                            <h3>How can we help?</h3>
                            <p>Fields marked * are required.</p>
                        </div>
                        <span class="fp-contact-form-stamp" aria-hidden="true">HELLO! ✳</span>
                    </div>
                    @if (session('contact_success'))
                        <div class="fp-contact-alert fp-contact-alert--success" role="status">{{ session('contact_success') }}</div>
                    @endif
                    @if (session('contact_error'))
                        <div class="fp-contact-alert fp-contact-alert--error" role="alert">{{ session('contact_error') }}</div>
                    @endif
                    @if ($errors->any())
                        <div class="fp-contact-alert fp-contact-alert--error" role="alert">Please check the highlighted fields and try again.</div>
                    @endif
                    <form action="{{ route('farm.contact.send') }}" method="POST">
                        @csrf
                        <div class="fp-contact-hp" aria-hidden="true">
                            <label for="fp-contact-website">Leave this field empty</label>
                            <input id="fp-contact-website" type="text" name="website" autocomplete="off" tabindex="-1" value="">
                        </div>
                        <div class="fp-contact-form-fields">
                            <div class="fp-contact-field">
                                <label for="fp-contact-name">Full name *</label>
                                <input id="fp-contact-name" name="name" type="text" maxlength="100" autocomplete="name" placeholder="Your full name" value="{{ old('name') }}" class="@error('name') is-invalid @enderror" required @error('name') aria-invalid="true" aria-describedby="fp-name-error" @enderror>
                                @error('name') <span class="fp-contact-error" id="fp-name-error">{{ $message }}</span> @enderror
                            </div>
                            <div class="fp-contact-field">
                                <label for="fp-contact-email">Email address *</label>
                                <input id="fp-contact-email" name="email" type="email" maxlength="150" autocomplete="email" placeholder="you@business.com" value="{{ old('email') }}" class="@error('email') is-invalid @enderror" required @error('email') aria-invalid="true" aria-describedby="fp-email-error" @enderror>
                                @error('email') <span class="fp-contact-error" id="fp-email-error">{{ $message }}</span> @enderror
                            </div>
                            <div class="fp-contact-field">
                                <label for="fp-contact-phone">Mobile / WhatsApp <span>(optional)</span></label>
                                <input id="fp-contact-phone" name="phone" type="tel" maxlength="20" autocomplete="tel" placeholder="Your contact number" value="{{ old('phone') }}" class="@error('phone') is-invalid @enderror" @error('phone') aria-invalid="true" aria-describedby="fp-phone-error" @enderror>
                                @error('phone') <span class="fp-contact-error" id="fp-phone-error">{{ $message }}</span> @enderror
                            </div>
                            <div class="fp-contact-field">
                                <label for="fp-contact-business">Shop / business name <span>(optional)</span></label>
                                <input id="fp-contact-business" name="business" type="text" maxlength="120" autocomplete="organization" placeholder="E.g. Sharma Grocery Store" value="{{ old('business') }}" class="@error('business') is-invalid @enderror" @error('business') aria-invalid="true" aria-describedby="fp-business-error" @enderror>
                                @error('business') <span class="fp-contact-error" id="fp-business-error">{{ $message }}</span> @enderror
                            </div>
                            <div class="fp-contact-field fp-contact-field--full">
                                <label for="fp-contact-topic">What is this about? *</label>
                                <select id="fp-contact-topic" name="topic" class="@error('topic') is-invalid @enderror" required @error('topic') aria-invalid="true" aria-describedby="fp-topic-error" @enderror>
                                    <option value="">Select a topic</option>
                                    @foreach (['Product Enquiry', 'Bulk / Wholesale', 'Packaging / Supply', 'Business Partnership', 'General Question'] as $topic)
                                        <option value="{{ $topic }}" @selected(old('topic') === $topic)>{{ $topic }}</option>
                                    @endforeach
                                </select>
                                @error('topic') <span class="fp-contact-error" id="fp-topic-error">{{ $message }}</span> @enderror
                            </div>
                            <div class="fp-contact-field fp-contact-field--full">
                                <label for="fp-contact-message">Your message *</label>
                                <textarea id="fp-contact-message" name="message" rows="5" maxlength="2000" placeholder="Tell us about your products, quantity, city or questions..." class="@error('message') is-invalid @enderror" required @error('message') aria-invalid="true" aria-describedby="fp-message-error" @enderror>{{ old('message') }}</textarea>
                                @error('message') <span class="fp-contact-error" id="fp-message-error">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <label class="fp-contact-consent" for="fp-contact-consent">
                            <input id="fp-contact-consent" name="consent" type="checkbox" value="1" required @checked(old('consent'))>
                            <span>I agree that The Farm Project team may contact me about this enquiry. *</span>
                        </label>
                        @error('consent') <span class="fp-contact-error" role="alert">{{ $message }}</span> @enderror
                        <div class="fp-contact-form-bottom">
                            <button class="pill-button pill-black" type="submit">Send my message <span aria-hidden="true">↗</span></button>
                            <small>Business enquiry only. No payment is processed here.</small>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
    <div class="fp-contact-bottom-strip">
        <div class="container">
            <p>Want to choose a product and grade first?</p>
            <a href="{{ route('retailer') }}#plain-makhana">Explore The Farm Project products ↗</a>
        </div>
    </div>
</main>
@include('farm-project.partials.footer')
</body>
</html>
