@extends('layout')

@section('app-title', 'ReelScreams — рецензії на фільми жахів')

@push('styles')
<style>
    .hero {
        padding: 26px 0 38px;
    }

    .hero__panel {
        position: relative;
        overflow: hidden;
        min-height: 700px;
        padding: 58px;
        display: grid;
        align-items: end;
    }

    .hero__visual {
        position: absolute;
        inset: 0;
        background:
            linear-gradient(180deg, rgba(2, 8, 12, 0.24) 0%, rgba(3, 10, 14, 0.62) 50%, rgba(2, 6, 10, 0.96) 100%),
            radial-gradient(circle at 50% 10%, rgba(86, 177, 198, 0.16), transparent 36%),
            url('{{ asset('images/hero/fog-house.jpg') }}') center center / cover no-repeat;
    }

    .hero__mist {
        position: absolute;
        inset: auto 0 0;
        height: 50%;
        background:
            radial-gradient(circle at 30% 22%, rgba(214, 245, 248, 0.14), transparent 22%),
            radial-gradient(circle at 52% 28%, rgba(224, 245, 250, 0.15), transparent 24%),
            radial-gradient(circle at 70% 16%, rgba(211, 238, 244, 0.1), transparent 18%);
        filter: blur(18px);
    }

    .hero__content {
        position: relative;
        z-index: 1;
        display: grid;
        grid-template-columns: minmax(0, 1.2fr) minmax(320px, 400px);
        gap: 32px;
        align-items: end;
    }

    .hero__lead h1 {
        margin: 14px 0;
        max-width: 620px;
        font-family: "Cormorant Garamond", serif;
        font-size: clamp(2.5rem, 6vw, 4.6rem);
        line-height: 0.95;
    }

    .hero__lead p {
        max-width: 620px;
        font-size: 1rem;
        line-height: 1.85;
        color: #deedf0;
    }

    .hero__meta {
        display: flex;
        flex-wrap: wrap;
        gap: 14px;
        margin-top: 24px;
    }

    .stat-pill {
        min-width: 170px;
        padding: 14px 18px;
        border-radius: 18px;
        border: 1px solid rgba(173, 217, 228, 0.16);
        background: rgba(5, 15, 19, 0.76);
        flex: 1 1 170px;
    }

    .stat-pill strong {
        display: block;
        font-size: 1.7rem;
    }

    .hero__feature {
        padding: 24px;
    }

    .hero__feature h2 {
        margin: 12px 0;
        font-size: 2rem;
        font-family: "Cormorant Garamond", serif;
    }

    .hero__search {
        margin-top: 18px;
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto;
        gap: 10px;
    }

    .hero__search input {
        width: 100%;
        border: 1px solid rgba(173, 217, 228, 0.16);
        border-radius: 999px;
        background: rgba(4, 12, 16, 0.84);
        color: var(--text);
        padding: 14px 18px;
        font: inherit;
    }

    .home-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 320px;
        gap: 24px;
        align-items: start;
    }

    .home-layout__main {
        min-width: 0;
        display: grid;
        gap: 18px;
        align-content: start;
    }

    .filter-grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 14px;
    }

    .filter-actions {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto auto;
        gap: 12px;
    }

    .sidebar-stack {
        display: grid;
        gap: 18px;
        align-content: start;
    }

    .sidebar-box {
        padding: 22px;
    }

    .cards-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
    }

    .film-card {
        overflow: hidden;
        text-decoration: none;
        transition: transform 0.2s ease, border-color 0.2s ease;
    }

    .film-card:hover {
        transform: translateY(-4px);
        border-color: var(--line-strong);
    }

    .film-card__cover {
        position: relative;
        min-height: 300px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 22px;
        background:
            linear-gradient(180deg, rgba(3, 9, 12, 0.16), rgba(3, 9, 12, 0.86)),
            radial-gradient(circle at 20% 15%, rgba(79, 171, 192, 0.26), transparent 36%),
            linear-gradient(160deg, #143c47 0%, #0b1f27 58%, #061117 100%);
    }

    .film-card__cover img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        opacity: 0.58;
    }

    .film-card__overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(3, 9, 12, 0.08), rgba(3, 9, 12, 0.92));
    }

    .film-card__score {
        position: relative;
        z-index: 1;
        align-self: flex-end;
        background: rgba(2, 8, 11, 0.76);
        border: 1px solid rgba(173, 217, 228, 0.14);
        border-radius: 999px;
        padding: 8px 12px;
        font-size: 0.82rem;
        font-weight: 800;
    }

    .film-card__cover-meta {
        position: relative;
        z-index: 1;
        display: grid;
        gap: 10px;
    }

    .film-card__cover-meta strong {
        font-family: "Cormorant Garamond", serif;
        font-size: 2rem;
        line-height: 0.95;
    }

    .film-card__body {
        padding: 20px;
    }

    .film-card__body p {
        min-height: 95px;
    }

    .top-link {
        display: grid;
        grid-template-columns: 28px minmax(0, 1fr) auto;
        gap: 12px;
        align-items: start;
        padding: 12px 0;
        text-decoration: none;
        border-bottom: 1px solid rgba(173, 217, 228, 0.08);
    }

    .top-link:last-child {
        border-bottom: 0;
        padding-bottom: 0;
    }

    .empty-state {
        padding: 42px 24px;
        text-align: center;
    }

    @media (max-width: 1200px) {
        .hero__content,
        .home-layout {
            grid-template-columns: 1fr;
        }

        .filter-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 980px) {
        .cards-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 780px) {
        .hero__panel {
            padding: 28px 22px;
            min-height: 560px;
        }

        .hero__content,
        .hero__search,
        .filter-actions {
            grid-template-columns: 1fr;
        }

        .hero__lead h1 {
            font-size: clamp(2rem, 10vw, 3.4rem);
        }
    }

    @media (max-width: 640px) {
        .filter-grid,
        .cards-grid {
            grid-template-columns: 1fr;
        }

        .hero__meta {
            gap: 10px;
        }

        .stat-pill {
            min-width: 0;
            width: 100%;
        }
    }
</style>
@endpush

@section('page-content')
@if($showHero)
<section class="hero">
    <div class="container-shell">
        <div class="hero__panel card">
            <div class="hero__visual"></div>
            <div class="hero__mist"></div>

            <div class="hero__content">
                <div class="hero__lead">
                    <div class="section-label">ReelScreams</div>
                    <h1>{!! $heroHeadline !!}</h1>
                    <p>{{ $heroText }}</p>

                    <form action="{{ route('home') }}" method="GET" class="hero__search">
                        <input type="search" name="search" value="{{ $search }}" placeholder="Пошук за назвою, режисером, акторами або піджанром">
                        <button type="submit" class="button button--primary">Знайти фільм</button>
                    </form>

                    <div class="hero__meta">
                        <div class="stat-pill glass">
                            <strong>{{ $totalFilms }}</strong>
                            <span class="muted">фільмів у каталозі</span>
                        </div>
                        <div class="stat-pill glass">
                            <strong>{{ $totalReviews }}</strong>
                            <span class="muted">рецензій від спільноти</span>
                        </div>
                        <div class="stat-pill glass">
                            <strong>{{ $subgenres->count() }}</strong>
                            <span class="muted">піджанрів для пошуку</span>
                        </div>
                    </div>
                </div>

                <aside class="hero__feature glass">
                    <div class="section-label">Вибір редакції</div>
                    @if($featuredFilm)
                        <h2>{{ $featuredFilm->title }}</h2>
                        <div class="muted">
                            {{ $featuredFilm->year }} · {{ $featuredFilm->genre_label }}
                            @if($featuredFilm->subgenre_label)
                                · {{ $featuredFilm->subgenre_label }}
                            @endif
                        </div>
                        <p class="section-copy" style="margin:14px 0 18px;">
                            {{ $featuredFilm->description }}
                        </p>
                        <div style="display:flex; gap:10px; flex-wrap:wrap;">
                            <a href="{{ route('film.show', $featuredFilm->id) }}" class="button button--primary">Перейти до фільму</a>
                            <a href="#catalog" class="button button--ghost">Дивитися добірку</a>
                        </div>
                    @endif
                </aside>
            </div>
        </div>
    </div>
</section>
@endif

<section id="catalog" style="{{ $showHero ? '' : 'padding-top: 28px;' }}">
    <div class="container-shell">
        @if(session('success'))
            <div class="alert alert--success">{{ session('success') }}</div>
        @endif

        <div class="home-layout">
            <div class="home-layout__main">
                <div class="card" style="padding:18px;">
                    <div style="display:flex; justify-content:space-between; gap:12px; align-items:center; flex-wrap:wrap;">
                        <div class="section-label">Пошук і фільтри</div>
                        @auth
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('film.create') }}" class="button button--primary">Додати фільм</a>
                            @endif
                        @endauth
                    </div>

                    <form method="GET" action="{{ route('home') }}" style="margin-top:16px; display:grid; gap:14px;">
                        @if(request()->has('section'))
                            <input type="hidden" name="section" value="{{ $activeSection }}">
                        @endif

                        <div class="filter-grid">
                            <div class="field">
                                <label for="genre_id">Жанр</label>
                                <select id="genre_id" name="genre_id">
                                    <option value="">Усі жанри</option>
                                    @foreach($genres as $genre)
                                        <option value="{{ $genre->id }}" @selected($activeGenreId === $genre->id)>{{ $genre->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="field">
                                <label for="subgenre_id">Піджанр</label>
                                <select id="subgenre_id" name="subgenre_id">
                                    <option value="">Усі піджанри</option>
                                    @foreach($subgenres as $subgenre)
                                        <option value="{{ $subgenre->id }}" @selected($activeSubgenreId === $subgenre->id)>{{ $subgenre->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="field">
                                <label for="country">Країна</label>
                                <select id="country" name="country">
                                    <option value="">Усі країни</option>
                                    @foreach($countries as $country)
                                        <option value="{{ $country }}" @selected($activeCountry === $country)>{{ $country }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="field">
                                <label for="director">Режисер</label>
                                <select id="director" name="director">
                                    <option value="">Усі режисери</option>
                                    @foreach($directors as $director)
                                        <option value="{{ $director }}" @selected($activeDirector === $director)>{{ $director }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="field">
                                <label for="score_focus">Категорія оцінок</label>
                                <select id="score_focus" name="score_focus">
                                    @foreach($scoreFocuses as $focusKey => $focusLabel)
                                        <option value="{{ $focusKey }}" @selected($activeScoreFocus === $focusKey)>{{ $focusLabel }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="filter-actions">
                            <div class="field">
                                <label for="search">Пошук</label>
                                <input id="search" type="search" name="search" value="{{ $search }}" placeholder="Назва, режисер, актори, країна">
                            </div>
                            <button type="submit" class="button button--primary" style="margin-top:31px;">Застосувати</button>
                            <a href="{{ request()->has('section') ? route('home', ['section' => $activeSection]) : route('home') }}#catalog" class="button button--ghost" style="margin-top:31px;">Скинути</a>
                        </div>
                    </form>
                </div>

                @if($films->isEmpty())
                    <div class="empty-state card">
                        <div class="section-label">Порожньо</div>
                        <h2 class="section-title">За цими параметрами нічого не знайдено</h2>
                        <p class="section-copy" style="max-width:520px; margin:12px auto 0;">
                            Спробуй змінити жанр, піджанр, країну, режисера або спосіб сортування. Іноді потрібний фільм знаходиться трохи збоку від очевидних запитів.
                        </p>
                    </div>
                @else
                    <div class="cards-grid">
                        @foreach($films as $film)
                            <a href="{{ route('film.show', $film->id) }}" class="film-card card">
                                <div class="film-card__cover">
                                    @if($film->poster_url)
                                        <img src="{{ $film->poster_url }}" alt="{{ $film->title }}">
                                        <div class="film-card__overlay"></div>
                                    @endif
                                    @php
                                        $scoreValue = $activeScoreFocus === 'rating'
                                            ? $film->average_rating
                                            : $film->{$activeScoreFocus};
                                    @endphp
                                    @if($scoreValue)
                                        <div class="film-card__score">★ {{ number_format($scoreValue, 1) }}</div>
                                    @endif
                                    <div class="film-card__cover-meta">
                                        <div class="section-label">{{ $film->genre_label }}</div>
                                        <strong>{{ $film->title }}</strong>
                                        @if($film->subgenre_label)
                                            <span class="muted">{{ $film->subgenre_label }}</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="film-card__body">
                                    <div class="muted">
                                        {{ $film->year }} · {{ $film->director }}
                                        @if($film->country)
                                            · {{ $film->country }}
                                        @endif
                                    </div>
                                    <p class="section-copy">{{ $film->description }}</p>
                                    <div class="muted">
                                        Рецензій: {{ $film->reviews_count }} · Актори: {{ \Illuminate\Support\Str::limit($film->cast_members ?: 'дані про акторський склад додаються', 46) }}
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <aside class="sidebar-stack">
                <div class="sidebar-box card">
                    <div class="section-label">Топ 5</div>
                    <h2 style="margin:10px 0 18px; font-family:'Cormorant Garamond', serif; font-size:2rem;">Найвищі оцінки</h2>
                    @foreach($topFilms as $index => $film)
                        <a href="{{ route('film.show', $film->id) }}" class="top-link">
                            <strong>{{ $index + 1 }}</strong>
                            <div>
                                <div>{{ $film->title }}</div>
                                <div class="muted">
                                    {{ $film->year }} · {{ $film->genre_label }}
                                    @if($film->subgenre_label)
                                        · {{ $film->subgenre_label }}
                                    @endif
                                </div>
                            </div>
                            <strong>{{ $film->average_rating ? number_format($film->average_rating, 1) : '—' }}</strong>
                        </a>
                    @endforeach
                </div>

                <div class="sidebar-box card">
                    <div class="section-label">Цитата про жанр</div>
                    <h2 style="margin:10px 0 14px; font-family:'Cormorant Garamond', serif; font-size:2rem;">Кілька слів про жанр</h2>
                    <p class="section-copy" style="font-size:1rem; color:#d8ebef;">{{ $sidebarQuote }}</p>
                </div>

                <div class="sidebar-box card">
                    <div class="section-label">Для чого ReelScreams</div>
                    <h2 style="margin:10px 0 14px; font-family:'Cormorant Garamond', serif; font-size:2rem;">Хорор, який простіше знайти</h2>
                    <p class="section-copy">
                        ReelScreams створено для тих, хто шукає не випадкову назву на вечір, а фільм із конкретним тоном: похмурий, нервовий, повільний, жорсткий або справді атмосферний.
                    </p>
                </div>
            </aside>
        </div>
    </div>
</section>
@endsection
