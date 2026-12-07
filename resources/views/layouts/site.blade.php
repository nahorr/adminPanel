<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', ($company->name ?? 'VicTopMan') . ' — Contracts, Procurement & Events in Calgary')</title>
    <meta name="description" content="@yield('meta_description', 'Vic Topman Services Ltd. is a Calgary-based firm specializing in contracts, procurement and professional event management.')">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/site.css') }}?v={{ filemtime(public_path('frontend/assets/css/site.css')) }}">
    @stack('styles')
</head>
<body>
    <a class="skip-link" href="#main">Skip to content</a>

    <header class="site-header" data-header>
        <div class="wrap site-header__inner">
            <a href="{{ route('frontend.index') }}" class="brand" aria-label="{{ $company->name ?? 'VicTopMan' }} home">
                <span class="brand__mark" aria-hidden="true">V</span>
                <span class="brand__text"><span class="brand__name">Vic<span>Topman</span></span><span class="brand__tag">Contracts · Procurement · Events</span></span>
            </a>

            <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav" data-nav-toggle>
                <span class="sr-only">Menu</span>
                <span class="nav-toggle__bar"></span>
                <span class="nav-toggle__bar"></span>
            </button>

            <nav id="site-nav" class="site-nav" data-nav>
                @php
                    $navItems = [
                        ['route' => 'frontend.index', 'label' => 'Home'],
                        ['route' => 'frontend.about.us', 'label' => 'About'],
                        ['route' => 'frontend.events', 'label' => 'Events'],
                        ['route' => 'frontend.gallery', 'label' => 'Gallery'],
                    ];
                @endphp
                <ul>
                    @foreach ($navItems as $item)
                        <li>
                            <a href="{{ route($item['route']) }}" @class(['is-active' => Route::is($item['route'])])
                               @if (Route::is($item['route'])) aria-current="page" @endif>{{ $item['label'] }}</a>
                        </li>
                    @endforeach
                    <li><a href="https://marakalliance.com" target="_blank" rel="noopener">Marakalliance</a></li>
                </ul>
                <a href="{{ route('frontend.contact') }}" class="btn btn--small btn--primary"><x-icon name="message" size="18" /> Get in touch</a>
            </nav>
        </div>
    </header>

    <main id="main">
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="wrap">
            <div class="site-footer__grid">
                <div class="site-footer__about">
                    <a href="{{ route('frontend.index') }}" class="brand brand--light">
                        <span class="brand__mark" aria-hidden="true">V</span>
                        <span class="brand__name">Vic<span>Topman</span></span>
                    </a>
                    <p>Contracts, procurement and professional events, delivered with integrity from Calgary since 2016.</p>
                    @if ($socialLinks->isNotEmpty())
                        <ul class="socials">
                            @foreach ($socialLinks as $socialLink)
                                <li><a href="{{ $socialLink->url }}" target="_blank" rel="noopener">{{ ucfirst($socialLink->platform) }}</a></li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                <div>
                    <h2 class="site-footer__heading">Explore</h2>
                    <ul class="site-footer__links">
                        <li><a href="{{ route('frontend.about.us') }}">About us</a></li>
                        <li><a href="{{ route('frontend.events') }}">Events</a></li>
                        <li><a href="{{ route('frontend.gallery') }}">Gallery</a></li>
                        <li><a href="{{ route('frontend.contact') }}">Contact</a></li>
                    </ul>
                </div>

                <div>
                    <h2 class="site-footer__heading">Contact</h2>
                    <ul class="site-footer__links">
                        @if ($company?->phone)
                            <li><a href="tel:{{ preg_replace('/[^0-9+]/', '', $company->phone) }}">{{ $company->phone }}</a></li>
                        @endif
                        @if ($company?->email)
                            <li><a href="mailto:{{ $company->email }}">{{ $company->email }}</a></li>
                        @endif
                        @if ($company?->address)
                            <li>{{ $company->address }}<br>{{ $company->city }}, {{ $company->state }} {{ $company->postal_code }}</li>
                        @endif
                    </ul>
                </div>

                <div>
                    <h2 class="site-footer__heading">Event updates</h2>
                    <p class="site-footer__small">Hear about upcoming luncheons and networking sessions first.</p>
                    @if (session('success'))
                        <p class="notice notice--success" role="status">{{ session('success') }}</p>
                    @endif
                    <form id="footer-subscribe" class="subscribe" method="POST" action="{{ route('frontend.subscribe.store') }}">
                        @csrf
                        <label for="subscribe-email" class="sr-only">Email address</label>
                        <input id="subscribe-email" type="email" name="email" placeholder="you@company.com" required value="{{ old('email') }}">
                        <button type="submit" class="btn btn--primary">Subscribe</button>
                    </form>
                    @error('email')
                        <p class="notice notice--error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="site-footer__bottom">
                <p>&copy; {{ date('Y') }} Vic Topman Services Ltd. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        (function () {
            var header = document.querySelector('[data-header]');
            var toggle = document.querySelector('[data-nav-toggle]');
            var onScroll = function () { header.classList.toggle('is-scrolled', window.scrollY > 8); };
            window.addEventListener('scroll', onScroll, { passive: true });
            onScroll();
            toggle.addEventListener('click', function () {
                var open = toggle.getAttribute('aria-expanded') === 'true';
                toggle.setAttribute('aria-expanded', String(!open));
                header.classList.toggle('nav-open', !open);
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
