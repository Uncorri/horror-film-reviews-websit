@extends('layout')

@section('app-title', $film->title . ' — ReelScreams')

@push('styles')
<style>
    .film-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 340px;
        gap: 22px;
    }

    .film-hero {
        position: relative;
        overflow: hidden;
    }

    .film-hero__backdrop {
        position: absolute;
        inset: 0;
        background:
            linear-gradient(180deg, rgba(3, 9, 12, 0.26), rgba(3, 9, 12, 0.92)),
            url('{{ $film->backdrop_url ?: asset('images/hero/fog-house.jpg') }}') center center / cover no-repeat;
        opacity: 0.55;
    }

    .film-hero__content {
        position: relative;
        z-index: 1;
        display: grid;
        grid-template-columns: 280px minmax(0, 1fr);
        gap: 24px;
        align-items: start;
        padding: 26px;
    }

    .poster-frame {
        overflow: hidden;
        border-radius: 22px;
        border: 1px solid rgba(173, 217, 228, 0.14);
        min-height: 420px;
        background:
            linear-gradient(180deg, rgba(3, 9, 12, 0.18), rgba(3, 9, 12, 0.88)),
            radial-gradient(circle at 24% 12%, rgba(79, 171, 192, 0.24), transparent 34%),
            linear-gradient(150deg, #143c47 0%, #0b1f27 58%, #061117 100%);
        display: grid;
        align-content: space-between;
        padding: 22px;
    }

    .poster-frame img {
        width: 100%;
        height: 100%;
        min-height: 420px;
        object-fit: cover;
        border-radius: 18px;
    }

    .poster-frame__title {
        font-family: "Cormorant Garamond", serif;
        font-size: 2.2rem;
        line-height: 0.95;
    }

    .meta-grid,
    .criteria-grid {
        display: grid;
        gap: 14px;
    }

    .meta-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        margin-top: 22px;
    }

    .meta-card,
    .criterion-chip,
    .review-card {
        padding: 18px;
    }

    .criteria-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .review-criteria {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px;
        margin-top: 14px;
    }

    .review-mini {
        padding: 12px;
        border-radius: 14px;
        border: 1px solid rgba(173, 217, 228, 0.1);
        background: rgba(6, 15, 19, 0.65);
    }

    .trailer-frame {
        overflow: hidden;
        border-radius: 18px;
        border: 1px solid rgba(173, 217, 228, 0.12);
    }

    .trailer-frame iframe {
        aspect-ratio: 16 / 9;
    }

    .review-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    @media (max-width: 1100px) {
        .film-layout,
        .film-hero__content {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 720px) {
        .meta-grid,
        .criteria-grid,
        .review-criteria,
        .review-form-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('page-content')
<section style="padding:28px 0 0;">
    <div class="container-shell film-layout">
        <div>
            @if(session('success'))
                <div class="alert alert--success">{{ session('success') }}</div>
            @endif

            <div class="card film-hero">
                <div class="film-hero__backdrop"></div>
                <div class="film-hero__content">
                    @if($film->poster_url)
                        <div class="poster-frame" style="padding:0;">
                            <img src="{{ $film->poster_url }}" alt="{{ $film->title }}">
                        </div>
                    @else
                        <div class="poster-frame">
                            <div class="section-label">{{ $film->genre_label }}</div>
                            <div class="poster-frame__title">{{ $film->title }}</div>
                            <div class="muted">
                                @if($film->subgenre_label)
                                    {{ $film->subgenre_label }}<br>
                                @endif
                                {{ $film->year }} · {{ $film->director }}
                            </div>
                        </div>
                    @endif

                    <div>
                        <div class="section-label">
                            {{ $film->genre_label }}
                            @if($film->subgenre_label)
                                · {{ $film->subgenre_label }}
                            @endif
                        </div>
                        <h1 class="section-title" style="margin-top:14px;">{{ $film->title }}</h1>
                        @if($film->original_title && $film->original_title !== $film->title)
                            <div class="muted" style="margin-top:8px;">{{ $film->original_title }}</div>
                        @endif
                        @if($film->tagline)
                            <p style="margin:16px 0 0; color:var(--accent-strong); font-style:italic;">"{{ $film->tagline }}"</p>
                        @endif

                        <p class="section-copy" style="margin-top:22px;">{{ $film->description }}</p>

                        <div class="meta-grid">
                            <div class="glass meta-card">
                                <div class="section-label">Ключова інформація</div>
                                <p class="muted">
                                    Рік: {{ $film->year }}<br>
                                    @if($film->release_date)Дата релізу: {{ $film->release_date->format('d.m.Y') }}<br>@endif
                                    Режисер: {{ $film->director }}<br>
                                    @if($film->writers)Сценаристи: {{ $film->writers }}<br>@endif
                                    @if($film->country)Країна: {{ $film->country }}<br>@endif
                                    @if($film->language)Мова: {{ $film->language }}<br>@endif
                                    @if($film->duration)Тривалість: {{ $film->duration }} хв<br>@endif
                                    @if($film->age_rating)Віковий рейтинг: {{ $film->age_rating }}@endif
                                </p>
                            </div>
                            <div class="glass meta-card">
                                <div class="section-label">Виробництво</div>
                                <p class="muted">
                                    Жанр: {{ $film->genre_label }}<br>
                                    @if($film->subgenre_label)Піджанр: {{ $film->subgenre_label }}<br>@endif
                                    @if($film->studio)Студія / дистриб’ютор: {{ $film->studio }}<br>@endif
                                    @if($film->cast_members)Акторський склад: {{ $film->cast_members }}@endif
                                </p>
                            </div>
                        </div>

                        <div class="glass" style="padding:18px; margin-top:22px;">
                            <div class="section-label">Середня оцінка</div>
                            <div style="display:flex; align-items:end; gap:14px; margin-top:10px; flex-wrap:wrap;">
                                <strong style="font-size:3rem; line-height:0.9;">{{ $avgRating ? number_format($avgRating, 1) : '—' }}</strong>
                                <span class="muted">{{ $film->reviews->count() }} рецензій на сторінці фільму</span>
                            </div>
                        </div>

                        @auth
                            @if(auth()->user()->isAdmin())
                                <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:22px;">
                                    <a href="{{ route('film.edit', $film->id) }}" class="button button--ghost">Редагувати</a>
                                    <form action="{{ route('film.destroy', $film->id) }}" method="POST" style="margin:0;" onsubmit="return confirm('Видалити фільм {{ $film->title }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="button button--danger">Видалити</button>
                                    </form>
                                </div>
                            @endif
                        @endauth
                    </div>
                </div>
            </div>

            @if($film->trailer_embed_url)
                <div class="card" style="padding:26px; margin-top:22px;">
                    <div class="section-label">Трейлер</div>
                    <h2 style="margin:10px 0 14px; font-family:'Cormorant Garamond', serif; font-size:2.2rem;">Офіційний погляд у темряву</h2>
                    <div class="trailer-frame">
                        <iframe
                            src="{{ $film->trailer_embed_url }}"
                            title="Трейлер {{ $film->title }}"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            referrerpolicy="strict-origin-when-cross-origin"
                            allowfullscreen>
                        </iframe>
                    </div>
                </div>
            @endif

            <div class="card" style="padding:26px; margin-top:22px;">
                <div class="section-label">Сюжет</div>
                <h2 style="margin:10px 0 14px; font-family:'Cormorant Garamond', serif; font-size:2.2rem;">Що чекає в темряві</h2>
                <p class="section-copy">{{ $film->plot_summary ?: 'Розгорнутий опис сюжету поки не додано.' }}</p>
            </div>

            <div class="card" style="padding:26px; margin-top:22px;">
                <div class="section-label">Середні оцінки</div>
                <h2 style="margin:10px 0 18px; font-family:'Cormorant Garamond', serif; font-size:2.2rem;">За що цей фільм цінують найбільше</h2>
                <div class="criteria-grid">
                    @foreach($criteriaAverages as $criterion)
                        <div class="glass criterion-chip">
                            <div class="section-label">{{ $criterion['label'] }}</div>
                            <div style="margin-top:8px; font-size:1.8rem; font-weight:800;">
                                {{ $criterion['value'] !== null ? number_format($criterion['value'], 1) . '/10' : '—' }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="card" style="padding:26px; margin-top:22px;">
                <div class="section-label">Додати рецензію</div>
                @auth
                    @if($errors->any() && session('review_error'))
                        <div class="alert alert--danger" style="margin-top:14px;">
                            @foreach($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    <form method="POST" action="{{ route('film.review.store', $film->id) }}" style="margin-top:18px; display:grid; gap:16px;">
                        @csrf
                        <div class="review-form-grid">
                            <div class="field">
                                <label>Автор</label>
                                <input type="text" value="{{ auth()->user()->name }}" disabled>
                            </div>
                            <div class="field">
                                <label for="verdict">Короткий вердикт</label>
                                <input id="verdict" type="text" name="verdict" value="{{ old('verdict') }}" placeholder="Стриманий, точний і атмосферний хорор">
                            </div>
                        </div>

                        <div class="review-form-grid">
                            <div class="field">
                                <label for="rating">Загальна оцінка</label>
                                <input id="rating" type="number" name="rating" min="1" max="10" value="{{ old('rating') }}" placeholder="1-10">
                            </div>
                            <label class="muted" style="display:flex; align-items:center; gap:10px; margin-top:28px;">
                                <input type="checkbox" name="contains_spoilers" {{ old('contains_spoilers') ? 'checked' : '' }}>
                                Містить спойлери
                            </label>
                        </div>

                        <div class="review-criteria">
                            @foreach([
                                'rating_atmosphere' => 'Атмосфера',
                                'rating_visuals' => 'Візуал',
                                'rating_acting' => 'Гра акторів',
                                'rating_scares' => 'Скрімери',
                                'rating_story' => 'Сюжет',
                                'rating_originality' => 'Оригінальність',
                            ] as $field => $label)
                                <div class="field">
                                    <label for="{{ $field }}">{{ $label }}</label>
                                    <input id="{{ $field }}" type="number" name="{{ $field }}" min="1" max="10" value="{{ old($field) }}" placeholder="1-10">
                                </div>
                            @endforeach
                        </div>

                        <div class="field">
                            <label for="content">Текст рецензії</label>
                            <textarea id="content" name="content" placeholder="Поділися враженням: що запам’яталося, як спрацювала атмосфера, чи тримала напруга і чи хочеться радити цей фільм далі.">{{ old('content') }}</textarea>
                        </div>

                        <div>
                            <button type="submit" class="button button--primary">Опублікувати рецензію</button>
                        </div>
                    </form>
                @else
                    <p class="section-copy" style="margin-top:14px;">
                        Щоб залишити рецензію, увійди в акаунт або створи новий профіль.
                    </p>
                    <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:18px;">
                        <a href="{{ route('login') }}" class="button button--primary">Вхід</a>
                        <a href="{{ route('register') }}" class="button button--ghost">Реєстрація</a>
                    </div>
                @endauth
            </div>

            <div class="card" style="padding:26px; margin-top:22px;">
                <div class="section-label">Рецензії</div>
                <h2 style="margin:10px 0 18px; font-family:'Cormorant Garamond', serif; font-size:2.2rem;">Що кажуть глядачі</h2>

                @forelse($film->reviews as $review)
                    <article class="glass review-card">
                        <div style="display:flex; justify-content:space-between; gap:12px; align-items:flex-start; flex-wrap:wrap;">
                            <div>
                                <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                                    <strong>{{ $review->author_name }}</strong>
                                    @if($review->user)
                                        <span class="status-badge {{ $review->user->criticStatusClass() }}">{{ $review->user->criticStatusLabel() }}</span>
                                    @endif
                                </div>
                                <div class="muted" style="margin-top:4px;">{{ $review->created_at?->format('d.m.Y') }}</div>
                                @if($review->contains_spoilers)
                                    <div class="muted" style="margin-top:4px; color:#ffd89e;">Містить спойлери</div>
                                @endif
                            </div>
                            <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
                                <span class="pill-link is-active">★ {{ number_format($review->rating, 1) }}/10</span>
                                @auth
                                    @if(auth()->user()->isAdmin())
                                        <form action="{{ route('review.destroy', $review->id) }}" method="POST" style="margin:0;" onsubmit="return confirm('Видалити рецензію?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="button button--danger" style="padding:10px 14px;">Видалити</button>
                                        </form>
                                    @endif
                                @endauth
                            </div>
                        </div>

                        <div class="review-criteria">
                            @foreach([
                                'rating_atmosphere' => 'Атмосфера',
                                'rating_visuals' => 'Візуал',
                                'rating_acting' => 'Гра акторів',
                                'rating_scares' => 'Скрімери',
                                'rating_story' => 'Сюжет',
                                'rating_originality' => 'Оригінальність',
                            ] as $field => $label)
                                <div class="review-mini">
                                    <div class="section-label">{{ $label }}</div>
                                    <div style="margin-top:8px; font-size:1.2rem; font-weight:800;">{{ $review->{$field} !== null ? number_format($review->{$field}, 1) : '—' }}</div>
                                </div>
                            @endforeach
                        </div>

                        <p class="section-copy" style="margin:16px 0 0;">{{ $review->content }}</p>
                        @if($review->verdict)
                            <p style="margin:12px 0 0; color:var(--accent-strong);">"{{ $review->verdict }}"</p>
                        @endif
                    </article>
                @empty
                    <div class="glass" style="padding:20px;">
                        <p class="section-copy">Поки що рецензій немає. Можна стати першим автором.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <aside style="display:grid; gap:18px;">
            <div class="card" style="padding:22px;">
                <div class="section-label">Схожі фільми</div>
                <div class="footer-links" style="margin-top:16px;">
                    @foreach($relatedFilms as $other)
                        <a href="{{ route('film.show', $other->id) }}">{{ $other->title }} ({{ $other->year }})</a>
                    @endforeach
                </div>
            </div>

            <div class="card" style="padding:22px;">
                <div class="section-label">Назад до каталогу</div>
                <div style="display:grid; gap:10px; margin-top:16px;">
                    <a href="{{ route('home') }}#catalog" class="button button--ghost">До списку фільмів</a>
                </div>
            </div>
        </aside>
    </div>
</section>
@endsection
