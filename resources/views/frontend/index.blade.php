@extends('layouts.site')

@php
    use Carbon\Carbon;
    use Illuminate\Support\Str;

    $isUpcoming = $nextEvent && Carbon::parse($nextEvent->start_time)->isFuture();

    $events = $upcomingEvents->isNotEmpty() ? $upcomingEvents : $pastEvents;
    $eventsHeading = $upcomingEvents->isNotEmpty() ? 'Upcoming' : 'Recent';

    $founderImage = !empty($about_us?->about_image)
        ? asset('storage/' . $about_us->about_image)
        : null;

    // Services come from the admin panel; fall back to the two core offerings.
    $serviceIcons = ['file-text', 'calendar', 'briefcase', 'users'];
    $serviceCards = $services->isNotEmpty()
        ? $services->map(fn ($s) => ['title' => $s->title, 'text' => $s->short_description])->all()
        : [
            [
                'title' => 'Contracts & Procurement',
                'text'  => 'Vendor negotiations, procurement frameworks and risk management strategies that protect your organization and its budget.',
            ],
            [
                'title' => 'Event Management',
                'text'  => 'Exclusive professional events, from leadership luncheons to corporate networking sessions, planned and run end to end.',
            ],
        ];
@endphp

@section('content')

{{-- ================= Hero ================= --}}
<section class="hero">
    <div class="wrap hero__grid">
        <div class="hero__copy">
            <p class="kicker"><span class="kicker__line"></span><span>Contracts · Procurement · <span class="text-brand">Events</span></span></p>

            <h1 class="hero__title">
                Contracts &amp; events,
                <span class="hero__highlight">
                    <span class="text-gradient">done right.</span>
                    <svg class="hero__squiggle" viewBox="0 0 300 20" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M4 14 C 60 4, 120 4, 170 10 S 260 16, 296 6" fill="none" stroke="currentColor" stroke-width="5" stroke-linecap="round"/>
                    </svg>
                </span>
            </h1>

            <p class="hero__lead">
                Vic Topman Services brings legal insight and operational discipline to every
                negotiation, procurement plan and professional event, right here in Calgary.
            </p>

            <div class="hero__actions">
                <a href="{{ route('frontend.contact') }}" class="btn btn--primary btn--lg">
                    Start a conversation <x-icon name="arrow-right" size="20" />
                </a>
                <a href="{{ route('frontend.events') }}" class="btn btn--white btn--lg">
                    <span class="btn__icon-circle"><x-icon name="calendar" size="16" /></span> Explore our events
                </a>
            </div>

            <ul class="hero__checks">
                <li><x-icon name="check-circle" size="20" /> Legal expertise</li>
                <li><x-icon name="check-circle" size="20" /> Founder-led service</li>
                <li><x-icon name="check-circle" size="20" /> Since 2016</li>
            </ul>
        </div>

        <div class="hero__visual">
            <div class="hero__blob" aria-hidden="true"></div>
            <figure class="hero__photo">
                <img src="{{ asset('frontend/assets/img/hero-luncheon.jpg') }}" alt="Professionals gathered at a leadership networking event">
            </figure>

            {{-- Floating: next event --}}
            <div class="float-card float-card--event">
                @if ($nextEvent)
                    <span class="date-chip">
                        <span class="date-chip__month">{{ Carbon::parse($nextEvent->start_time)->format('M') }}</span>
                        <span class="date-chip__day">{{ Carbon::parse($nextEvent->start_time)->format('d') }}</span>
                    </span>
                    <div>
                        <p class="float-card__label">{{ $isUpcoming ? 'Next event' : 'Latest event' }}</p>
                        <a href="{{ route('frontend.events.show', $nextEvent->id) }}" class="float-card__title">{{ Str::limit($nextEvent->title, 40) }}</a>
                    </div>
                @else
                    <span class="icon-tile icon-tile--amber"><x-icon name="sparkles" size="20" /></span>
                    <div>
                        <p class="float-card__label">Coming soon</p>
                        <p class="float-card__title">Leadership luncheon series</p>
                    </div>
                @endif
            </div>

            {{-- Floating: checklist --}}
            <div class="float-card float-card--list" aria-hidden="true">
                <p class="float-card__label">Procurement plan</p>
                <ul>
                    <li><span class="tick"><x-icon name="check" size="12" /></span> Vendor shortlist</li>
                    <li><span class="tick"><x-icon name="check" size="12" /></span> Risk review</li>
                    <li><span class="tick"><x-icon name="check" size="12" /></span> Contract signed</li>
                </ul>
            </div>

            {{-- Floating: badge --}}
            <div class="float-badge">
                <span class="icon-tile icon-tile--gradient"><x-icon name="star" size="18" /></span>
                <span><small>Founded in</small><strong>2016 · Calgary</strong></span>
            </div>
        </div>
    </div>
</section>

{{-- ================= Pillars ================= --}}
<section class="pillars-wrap">
    <div class="wrap">
        <div class="pillars">
            <div class="pillar">
                <span class="pillar__icon pillar__icon--indigo"><x-icon name="file-text" /></span>
                <h2>Contracts</h2>
                <p>Clear, fair agreements that protect your interests.</p>
            </div>
            <div class="pillar">
                <span class="pillar__icon pillar__icon--violet"><x-icon name="clipboard" /></span>
                <h2>Procurement</h2>
                <p>Frameworks that get the right vendor at the right price.</p>
            </div>
            <div class="pillar">
                <span class="pillar__icon pillar__icon--amber"><x-icon name="calendar" /></span>
                <h2>Events</h2>
                <p>Luncheons and sessions planned down to the last detail.</p>
            </div>
            <div class="pillar">
                <span class="pillar__icon pillar__icon--rose"><x-icon name="users" /></span>
                <h2>Connections</h2>
                <p>Rooms where leaders meet, share and grow together.</p>
            </div>
        </div>
    </div>
</section>

{{-- ================= How we work ================= --}}
<section class="section">
    <div class="wrap">
        <div class="section__head section__head--center">
            <p class="kicker kicker--center"><x-icon name="sparkles" size="16" /> How we work</p>
            <h2 class="section__title">Listen. Plan. <span class="text-gradient">Deliver.</span></h2>
        </div>

        <ol class="steps">
            <li class="step">
                <span class="step__icon"><x-icon name="message" size="26" /><span class="step__num">1</span></span>
                <h3>Listen</h3>
                <p>We start with your goals, constraints and the outcome you need.</p>
            </li>
            <li class="step">
                <span class="step__icon"><x-icon name="clipboard" size="26" /><span class="step__num">2</span></span>
                <h3>Plan</h3>
                <p>A clear plan, from negotiation strategy to event run-of-show.</p>
            </li>
            <li class="step">
                <span class="step__icon"><x-icon name="shield" size="26" /><span class="step__num">3</span></span>
                <h3>Deliver</h3>
                <p>We execute with precision and keep you informed at every step.</p>
            </li>
        </ol>

        <p class="pill-banner">
            <span>Founder-led</span><span class="pill-banner__dot">·</span>
            <span>Legal expertise</span><span class="pill-banner__dot">·</span>
            <span>Serving Calgary since 2016</span>
        </p>
    </div>
</section>

{{-- ================= Services ================= --}}
<section id="services" class="section section--soft">
    <div class="wrap">
        <div class="section__head section__head--center">
            <h2 class="section__title">What we do <span class="text-gradient">best</span></h2>
            <p class="section__lead">Two disciplines, one standard of care: integrity, precision and excellence.</p>
        </div>

        <div class="cards">
            @foreach ($serviceCards as $i => $card)
                <article class="card">
                    <span class="icon-tile icon-tile--indigo icon-tile--lg"><x-icon :name="$serviceIcons[$i % count($serviceIcons)]" /></span>
                    <h3 class="card__title">{{ $card['title'] }}</h3>
                    <p class="card__text">{{ $card['text'] }}</p>
                    <a href="{{ route('frontend.contact') }}" class="card__link">Talk to us <x-icon name="arrow-right" size="16" /></a>
                </article>
            @endforeach

            <article class="card card--gradient">
                <span class="icon-tile icon-tile--glass icon-tile--lg"><x-icon name="sparkles" /></span>
                <h3 class="card__title">Join our next event</h3>
                <p class="card__text">Leadership luncheons and networking sessions for Calgary's professionals. Be first to hear when seats open.</p>
                <a href="#footer-subscribe" class="card__link">Get event updates <x-icon name="arrow-right" size="16" /></a>
            </article>
        </div>
    </div>
</section>

{{-- ================= Founder ================= --}}
<section class="section">
    <div class="wrap founder">
        <div class="founder__visual">
            <div class="founder__photo">
                @if ($founderImage)
                    <img src="{{ $founderImage }}" alt="Joy Akaa, Founder and Principal of Vic Topman Services" loading="lazy">
                @else
                    <div class="founder__placeholder" aria-hidden="true">JA</div>
                @endif
            </div>
            <div class="float-badge float-badge--founder">
                <span class="icon-tile icon-tile--rose"><x-icon name="scale" size="18" /></span>
                <span><small>Joy Akaa</small><strong>Founder &amp; Principal</strong></span>
            </div>
        </div>

        <div class="founder__copy">
            <p class="kicker"><span class="kicker__line"></span><span>About <span class="text-brand">VicTopMan</span></span></p>
            <h2 class="section__title">Expertise you can <span class="text-gradient">trust</span></h2>
            <p>
                Founded in 2016, Vic Topman Services Ltd. combines legal insight, business expertise and
                operational excellence to deliver results that create lasting value for our clients.
            </p>
            <p>
                Our founder, Joy Akaa, is a legal professional and business strategist with extensive
                experience in contract negotiation, procurement planning and project execution. She leads
                every engagement personally.
            </p>

            <blockquote class="quote-box">
                <p class="quote-box__label">Our promise</p>
                <p class="quote-box__text">Every engagement reflects integrity, precision and excellence.</p>
            </blockquote>

            <a href="{{ route('frontend.about.us') }}" class="card__link">Read our story <x-icon name="arrow-right" size="16" /></a>
        </div>
    </div>
</section>

{{-- ================= Values ================= --}}
<section class="section section--soft">
    <div class="wrap">
        <div class="values">
            <article class="value value--indigo">
                <span class="icon-tile icon-tile--indigo icon-tile--lg"><x-icon name="star" /></span>
                <h3>Excellence in delivery</h3>
                <p>We meet deadlines and work to exceed the brief, not just satisfy it.</p>
            </article>
            <article class="value value--amber">
                <span class="icon-tile icon-tile--amber icon-tile--lg"><x-icon name="scale" /></span>
                <h3>Integrity in practice</h3>
                <p>Transparency and fairness in every negotiation and every transaction.</p>
            </article>
            <article class="value value--rose">
                <span class="icon-tile icon-tile--rose icon-tile--lg"><x-icon name="users" /></span>
                <h3>Impactful connections</h3>
                <p>Spaces where businesses, leaders and communities meet and thrive.</p>
            </article>
        </div>
    </div>
</section>

{{-- ================= Events ================= --}}
@if ($events->isNotEmpty())
<section class="section">
    <div class="wrap">
        <div class="section__head section__head--row">
            <h2 class="section__title">{{ $eventsHeading }} <span class="text-gradient">events</span></h2>
            <a href="{{ route('frontend.events') }}" class="card__link">All events <x-icon name="arrow-right" size="16" /></a>
        </div>

        <div class="events">
            @foreach ($events as $event)
                <article class="event">
                    <a href="{{ route('frontend.events.show', $event->id) }}" class="event__media">
                        @if ($event->banner_image)
                            <img src="{{ asset('storage/' . $event->banner_image) }}" alt="" loading="lazy">
                        @endif
                        <span class="date-chip date-chip--overlay">
                            <span class="date-chip__month">{{ Carbon::parse($event->start_time)->format('M') }}</span>
                            <span class="date-chip__day">{{ Carbon::parse($event->start_time)->format('d') }}</span>
                        </span>
                    </a>
                    <div class="event__body">
                        <h3 class="event__title">
                            <a href="{{ route('frontend.events.show', $event->id) }}">{{ $event->title }}</a>
                        </h3>
                        <p class="event__text">{{ Str::limit(strip_tags($event->description), 110) }}</p>
                        @if ($event->location)
                            <p class="event__meta"><x-icon name="map-pin" size="16" /> {{ $event->location }}</p>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ================= Gallery ================= --}}
@if ($eventImages->isNotEmpty())
<section class="section {{ $events->isNotEmpty() ? 'section--soft' : '' }}">
    <div class="wrap">
        <div class="section__head section__head--row">
            <h2 class="section__title">Moments from our <span class="text-gradient">events</span></h2>
            <a href="{{ route('frontend.gallery') }}" class="card__link">View gallery <x-icon name="arrow-right" size="16" /></a>
        </div>
        <div class="mosaic">
            @foreach ($eventImages->take(6) as $image)
                <a href="{{ route('frontend.gallery') }}" class="mosaic__item">
                    <img src="{{ asset('storage/' . $image->image_path) }}" alt="Photo from a VicTopMan event" loading="lazy">
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ================= CTA ================= --}}
<section class="section section--cta">
    <div class="wrap">
        <div class="cta-box">
            <h2 class="cta-box__title">Have a contract to review or an event to plan?</h2>
            <p class="cta-box__text">Tell us what you're working on and we'll get back to you.</p>
            <div class="cta-box__actions">
                <a href="{{ route('frontend.contact') }}" class="btn btn--accent btn--lg"><x-icon name="mail" size="20" /> Contact us</a>
                @if ($company?->phone)
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $company->phone) }}" class="btn btn--glass btn--lg"><x-icon name="phone" size="20" /> {{ $company->phone }}</a>
                @endif
            </div>
        </div>
    </div>
</section>

@endsection
