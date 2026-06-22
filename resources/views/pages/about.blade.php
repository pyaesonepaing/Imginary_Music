@extends('layouts.store', ['title' => 'About Us'])

@section('content')
<div class="rv-container page-wrap">

    {{-- HERO --}}
    <section class="about-hero">
        <div class="about-hero__content">
            <span class="page-badge">About Imaginary Music</span>
            <h1>Music for everyone, everywhere.</h1>
            <p>
                A modern marketplace for buying and renting instruments — connecting musicians,
                vendors, and creators through one powerful platform.
            </p>
        </div>

        <div class="about-hero__image">
            <img src="{{ asset('assets/img/about-hero.jpg') }}" alt="Music">
        </div>
    </section>


    {{-- MISSION / VISION --}}
    <section class="page-section about-split">
        <div class="about-card">
            <img src="{{ asset('assets/img/mission.jpg') }}" alt="">
            <div class="about-card__body">
                <h2>Our Mission</h2>
                <p>
                    We make quality musical instruments accessible through buying and flexible rental options.
                    Whether you're a beginner or a professional, we help you find the right gear.
                </p>
            </div>
        </div>

        <div class="about-card">
            <img src="{{ asset('assets/img/vision.jpg') }}" alt="">
            <div class="about-card__body">
                <h2>Our Vision</h2>
                <p>
                    To become the most trusted digital home for musicians by combining commerce,
                    rental convenience, and community into one seamless experience.
                </p>
            </div>
        </div>
    </section>


    {{-- WHAT WE OFFER --}}
    <section class="page-section">
        <div class="section-head">
            <h2>What We Offer</h2>
        </div>

        <div class="about-grid">
            <div class="about-feature">
                <img src="{{ asset('assets/img/guitar.jpg') }}" alt="">
                <div class="about-feature__body">
                    <h3>Buy Instruments</h3>
                    <p>Shop guitars, pianos, violins, drums, and more.</p>
                </div>
            </div>

            <div class="about-feature">
                <img src="{{ asset('assets/img/rental.jpg') }}" alt="">
                <div class="about-feature__body">
                    <h3>Rent Instruments</h3>
                    <p>Flexible rentals for events, practice, and performances.</p>
                </div>
            </div>

            <div class="about-feature">
                <img src="{{ asset('assets/img/vendor.jpg') }}" alt="">
                <div class="about-feature__body">
                    <h3>Vendor Marketplace</h3>
                    <p>Vendors can manage products and orders easily.</p>
                </div>
            </div>

            <div class="about-feature">
                <img src="{{ asset('assets/img/loyalty.webp') }}" alt="">
                <div class="about-feature__body">
                    <h3>Loyalty Rewards</h3>
                    <p>Earn points every time you shop or rent.</p>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection