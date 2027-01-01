@include('home.styles.hero')

@push('styles')
    <style>
        /* ========================= */
        /* المتغيرات اللونية المطلوبة */
        /* ========================= */
        :root {
            --olive-dark: #4E5146;
            --sage: #8F957D;
            --bg-soft: #F3F4EF;
            --text-main: #2B2E26;
            --cream: #E6E1D5;
            --gold-soft: #CBBF9A;
            --error-muted: #A55C5C;
        }

        html {
            scroll-behavior: smooth;
        }

        /* ========================= */
        /* شاشة التحميل (Preloader) الفخمة */
        /* ========================= */
        .loader-overlay {
            position: fixed;
            inset: 0;
            background-color: var(--olive-dark);
            z-index: 999999;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: opacity 1s ease-in-out, visibility 1s;
        }

        .brand-logo-box {
            width: 80px;
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
            transform: rotate(0deg);
        }

        .brand-logo-box img {
            width: 100%;
            height: auto;
            filter: drop-shadow(0 0 10px rgba(203, 191, 154, 0.3));
        }

        /* حركات اللوجو */
        .spin-90 {
            transform: rotate(90deg);
            transition: transform 1s linear;
        }

        .spin-360 {
            transform: rotate(360deg);
            transition: transform 1s cubic-bezier(0.65, 0, 0.15, 1);
        }

        /* ========================= */
        /* قسم الـ Hero */
        /* ========================= */
        .hero-section {
            position: relative;
            width: 100%;
            height: 100vh;
            background-color: var(--olive-dark);
            overflow: hidden;
        }

        /* الصورة الأساسية بدلاً من الفيديو وتظهر تدريجياً */
        .hero-image-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0;
            transition: opacity 1.5s ease;
        }

        .hero-image-bg.image-ready {
            opacity: 0.8;
            /* لضبط الوضوح مع الخلفية */
        }

        /* التعتيم لإعطاء مظهر سينمائي وتركيز على النصوص */
        .hero-dark-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom,
                    rgba(43, 46, 38, 0.8) 0%,
                    rgba(43, 46, 38, 0.2) 50%,
                    rgba(43, 46, 38, 0.8) 100%);
            z-index: 10;
        }

        /* محتوى الـ Hero والظهور التدريجي (Fade-up) */
        .hero-content-wrapper {
            position: relative;
            z-index: 20;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            opacity: 0;
            transform: translateY(30px);
            transition: all 1.2s cubic-bezier(0.25, 1, 0.5, 1);
            padding: 20px 30px;
        }

        .hero-content-wrapper.content-visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* ========================= */
        /* الهيدر والناف بار */
        /* ========================= */
        .hero-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 10px;
        }

        .brand {
            font-size: 28px;
            font-family: 'Playfair Display', serif;
            color: var(--gold-soft);
            text-decoration: none;
            transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .brand:hover {
            transform: scale(1.1);
            text-shadow: 0 0 10px rgba(203, 191, 154, 0.5);
        }

        .hero-nav {
            display: none;
            gap: 25px;
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
        }

        @media (min-width: 768px) {
            .hero-nav {
                display: flex;
            }
        }

        .hero-nav a {
            color: var(--cream);
            text-decoration: none;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            padding: 8px 18px;
            border-radius: 30px;
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            transition: all 0.35s ease;
        }

        .hero-nav a:hover {
            background: rgba(203, 191, 154, 0.15);
            border-color: var(--gold-soft);
            color: var(--gold-soft);
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        /* الأيقونات */
        .hero-icons {
            display: flex;
            gap: 25px;
        }

        .hero-icon img {
            width: 25px;
            height: 25px;
            cursor: pointer;
            transition: transform 0.3s, filter 0.3s;
            filter: brightness(0) invert(1) opacity(0.7);
        }

        .hero-icon:hover img {
            transform: scale(1.2);
            filter: brightness(1) invert(1) opacity(1);
        }

        /* ========================= */
        /* العنوان الرئيسي */
        /* ========================= */
        .hero-title-container {
            padding-bottom: 10%;
        }

        .hero-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(32px, 8vw, 66px);
            line-height: 1.1;
            color: var(--bg-soft);
            text-shadow: 2px 4px 10px rgba(43, 46, 38, 0.5);
            margin: 0;
        }

        @media (max-width: 768px) {
            .hero-content-wrapper {
                padding: 20px;
            }

            .hero-title-container {
                padding-bottom: 15%;
            }
        }

        /* تنسيقات شريط البحث (مأخوذة من الكود القديم الخاص بك لعدم فقدانها) */
        .top-search-bar {
            /* ... (احتفظ بنفس تنسيقاتك الخاصة بالبحث هنا) ... */
        }

        .search-modal {
            /* ... (احتفظ بنفس تنسيقاتك) ... */
        }
    </style>
@endpush

<!-- شاشة التحميل (Preloader) -->
<div id="premium-loader" class="loader-overlay">
    <div class="loader-content">
        <div id="loader-logo" class="brand-logo-box">
            <img src="{{ asset('nay_logo.png') }}" alt="Nay Logo">
        </div>
    </div>
</div>

<!-- لوجو السكرول -->
<img src="{{ asset('nay_logo.png') }}" alt="Nay Logo" id="scroll-logo" class="hide">

<!-- قسم الهيرو -->
@php
    $publicHtmlHome = dirname(base_path()) . '/public_html/home';
    $homeAssetDir = is_dir($publicHtmlHome) ? $publicHtmlHome : public_path('home');

    $desktopFile = $homeAssetDir . '/base_image_desktop.png';
    $mobileFile = $homeAssetDir . '/base_image_mobile.png';

    $desktopVersion = file_exists($desktopFile) ? filemtime($desktopFile) : time();
    $mobileVersion = file_exists($mobileFile) ? filemtime($mobileFile) : $desktopVersion;
    $hasMobileImage = file_exists($mobileFile);
@endphp
<section class="hero-section" id="main">
    <!-- الصورة الخلفية -->
    <picture>
        @if ($hasMobileImage)
            <source media="(max-width: 767px)" srcset="{{ asset('home/base_image_mobile.png') }}?v={{ $mobileVersion }}">
        @endif
        <img src="{{ asset('home/base_image_desktop.png') }}?v={{ $desktopVersion }}" id="hero-image-bg" class="hero-image-bg"
            alt="Hero Background">
    </picture>

    <!-- طبقة التعتيم -->
    <div class="hero-dark-overlay"></div>

    <!-- محتوى الهيرو -->
    <div id="hero-content" class="hero-content-wrapper">
        <header class="hero-header">
            <a href="/" class="brand">Nay</a>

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
        </header>

        <div class="hero-title-container">
            <h1 class="hero-title">
                It’s not about brand <br> it’s about style
            </h1>
        </div>
    </div>
</section>

@push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const loader = document.getElementById("premium-loader");
            const logo = document.getElementById("loader-logo");
            const heroImage = document.getElementById("hero-image-bg");
            const heroContent = document.getElementById("hero-content");

            // في حال كان المستخدم ليس في أعلى الصفحة، نعرض المحتوى فوراً ونتخطى الأنيميشن
            if (window.scrollY > 0) {
                loader.style.display = "none";
                heroImage.classList.add("image-ready");
                heroContent.classList.add("content-visible");
                return;
            }

            // 1. بدء حركة الـ 90 درجة للوجو لمدة ثانية واحدة
            setTimeout(() => {
                logo.classList.add("spin-90");
            }, 50);

            // 2. إكمال الحركة بـ 360 درجة بشكل انسيابي
            setTimeout(() => {
                logo.classList.remove("spin-90");
                logo.classList.add("spin-360");

                // 3. إخفاء اللودر وإظهار المحتوى (الصورة + النصوص)
                setTimeout(() => {
                    loader.style.opacity = "0";

                    setTimeout(() => {
                        loader.style.visibility = "hidden";

                        // إظهار الخلفية والمحتوى بسلاسة (Fade-up & Fade-in)
                        heroImage.classList.add("image-ready");
                        heroContent.classList.add("content-visible");
                    }, 800);

                }, 1000);
            }, 1050);
        });

        // ============================
        // سكريبت اللوجو عند السكرول
        // ============================
        const scrollLogo = document.getElementById('scroll-logo');

        window.addEventListener('scroll', () => {
            if (window.scrollY > 100) {
                scrollLogo.classList.add('show');
                scrollLogo.classList.remove('hide');
            } else {
                scrollLogo.classList.add('hide');
                scrollLogo.classList.remove('show');
            }
        });

        function smoothScrollToTop(duration = 800) {
            const start = window.scrollY;
            const startTime = performance.now();

            function scrollStep(currentTime) {
                const elapsed = currentTime - startTime;
                const progress = Math.min(elapsed / duration, 1);
                const ease = 1 - Math.pow(1 - progress, 3); // easeOutCubic
                window.scrollTo(0, start * (1 - ease));

                if (progress < 1) {
                    requestAnimationFrame(scrollStep);
                }
            }
            requestAnimationFrame(scrollStep);
        }

        scrollLogo.addEventListener('click', () => {
            smoothScrollToTop(900);
        });
    </script>
@endpush
