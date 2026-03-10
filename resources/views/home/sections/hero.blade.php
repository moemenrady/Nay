@include('home.styles.hero')

<img src="{{ asset('nay_logo.png') }}" alt="Nay Logo" id="scroll-logo">
<section class="hero">
    <div class="polygon-reveal" id="polygon-reveal">
        <img src="{{ asset('home/base_image.png') }}" alt="">
    </div>

    <img src="{{ asset('home/base_image.png') }}" class="hero-image-bg" alt="">

    <div class="hero-overlay">
        <a href="/">
            <div class="brand">Nay</div>
        </a>
        <nav class="hero-nav">

            <a href="/">Home</a>
            <a href="{{ route('home') }}#collections-section">Collections</a>
            <a href="{{ route('home') }}#offers-section">Offers</a>
            <a href="{{ route('home') }}#about-us-section">About Us</a>
        </nav>
        <div class="hero-icons">
            <a href="{{ route('cart.index') }}" class="hero-icon" title="Cart">
                <img src="{{ asset('icons/cart.svg') }}" alt="Cart">
            </a>
            <a href="javascript:void(0)" class="hero-icon" title="Search" onclick="openSearch()">
                <img src="{{ asset('icons/search.svg') }}" alt="Search">
            </a>
            <a href="{{ route('profile') }}" class="hero-icon" title="Profile">
                <img src="{{ asset('icons/profile.svg') }}" alt="Profile">
            </a>
        </div>

        <h1 class="hero-title">
            <span>Having Premium <br> Experience</span>
        </h1>
    </div>
</section>
@include('home.scripts.scroll-logo')
