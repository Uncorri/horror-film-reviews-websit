@extends('layout')

@section('app-title', 'Профіль — ReelScreams')

@push('styles')
<style>
    .profile-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.2fr) 340px;
        gap: 22px;
    }

    .profile-card,
    .profile-side {
        padding: 26px;
    }

    .profile-head {
        display: grid;
        grid-template-columns: 124px minmax(0, 1fr);
        gap: 20px;
        align-items: center;
    }

    .profile-avatar {
        width: 124px;
        height: 124px;
        border-radius: 28px;
        overflow: hidden;
        background: linear-gradient(180deg, #164956, #07161d 72%);
        border: 1px solid rgba(173, 217, 228, 0.16);
        display: grid;
        place-items: center;
        font-size: 2.4rem;
        font-weight: 800;
    }

    .profile-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .profile-meta {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 14px;
    }

    .profile-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
        margin-top: 24px;
    }

    .profile-stat {
        padding: 16px;
    }

    .review-list {
        display: grid;
        gap: 14px;
        margin-top: 24px;
    }

    .review-item {
        padding: 16px;
    }

    .profile-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    @media (max-width: 980px) {
        .profile-layout,
        .profile-head,
        .profile-stats,
        .profile-form-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('page-content')
<section style="padding:28px 0 0;">
    <div class="container-shell profile-layout">
        <div>
            @if(session('success'))
                <div class="alert alert--success">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert--danger">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <div class="card profile-card">
                <div class="section-label">Профіль</div>
                <div class="profile-head" style="margin-top:18px;">
                    <div class="profile-avatar">
                        @if($user->avatar_url)
                            <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}">
                        @else
                            {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($user->name, 0, 1)) }}
                        @endif
                    </div>
                    <div>
                        <h1 class="section-title" style="margin-top:0;">{{ $user->name }}</h1>
                        <div class="profile-meta">
                            <span class="status-badge {{ $user->criticStatusClass() }}">{{ $user->criticStatusLabel() }}</span>
                            <span class="status-badge status-badge--new">{{ $user->roleLabel() }}</span>
                            @if($user->birth_year)
                                <span class="status-badge status-badge--active">Народження: {{ $user->birth_year }}</span>
                            @endif
                        </div>
                        <p class="section-copy" style="margin-top:16px;">
                            Тут зібрано твій профіль у ReelScreams: особисті дані, роль у спільноті, активність і рецензії, які вже стали частиною каталогу.
                        </p>
                    </div>
                </div>

                <div class="profile-stats">
                    <div class="glass profile-stat">
                        <div class="section-label">Опубліковано</div>
                        <strong style="display:block; margin-top:8px; font-size:2rem;">{{ $publishedReviewsCount }}</strong>
                        <span class="muted">опублікованих рецензій</span>
                    </div>
                    <div class="glass profile-stat">
                        <div class="section-label">Статус</div>
                        <strong style="display:block; margin-top:8px; font-size:1.3rem;">{{ $user->criticStatusLabel() }}</strong>
                        <span class="muted">змінюється разом із твоєю активністю на сайті</span>
                    </div>
                    <div class="glass profile-stat">
                        <div class="section-label">Роль</div>
                        <strong style="display:block; margin-top:8px; font-size:1.3rem;">{{ $user->roleLabel() }}</strong>
                        <span class="muted">{{ $user->isAdmin() ? 'Має доступ до керування фільмами та модерації рецензій' : 'Публікує рецензії, оцінює фільми й веде власну сторінку' }}</span>
                    </div>
                </div>

                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" style="margin-top:28px; display:grid; gap:16px;">
                    @csrf
                    @method('PATCH')
                    <div class="profile-form-grid">
                        <div class="field">
                            <label for="name">Ім'я</label>
                            <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required>
                        </div>
                        <div class="field">
                            <label for="birth_year">Рік народження</label>
                            <input id="birth_year" type="number" name="birth_year" min="1900" max="{{ now()->year }}" value="{{ old('birth_year', $user->birth_year) }}">
                        </div>
                    </div>
                    <div class="field">
                        <label for="avatar">Фото профілю</label>
                        <input id="avatar" type="file" name="avatar" accept="image/*">
                        <span class="hint">PNG, JPG або WEBP до 4 МБ.</span>
                    </div>
                    <div>
                        <button type="submit" class="button button--primary">Зберегти зміни</button>
                    </div>
                </form>

                <div class="review-list">
                    <div class="section-label">Останні рецензії</div>
                    @forelse($user->reviews->take(5) as $review)
                        <div class="glass review-item">
                            <strong>{{ $review->film?->title ?? 'Фільм видалено' }}</strong>
                            <div class="muted" style="margin-top:6px;">Оцінка: {{ number_format($review->rating, 1) }}/10 · {{ $review->created_at?->format('d.m.Y') }}</div>
                            <p class="section-copy" style="margin-top:10px;">{{ \Illuminate\Support\Str::limit($review->content, 170) }}</p>
                        </div>
                    @empty
                        <div class="glass review-item">
                            <p class="section-copy">Тут поки порожньо. Щойно з’явиться перша рецензія, вона стане частиною твого профілю й залишиться на сторінці відповідного фільму.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <aside style="display:grid; gap:18px;">
            <div class="card profile-side">
                <div class="section-label">Керування акаунтом</div>
                <div style="display:grid; gap:12px; margin-top:18px;">
                    <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                        @csrf
                        <button type="submit" class="button button--ghost" style="width:100%;">Вийти з акаунта</button>
                    </form>
                </div>
            </div>

            <div class="card profile-side">
                <div class="section-label">Видалення акаунта</div>
                <p class="section-copy" style="margin-top:12px;">
                    Якщо захочеш закрити профіль, підтвердь пароль. Акаунт буде видалено, а вже опубліковані рецензії залишаться в каталозі як частина історії обговорення фільмів.
                </p>
                <form method="POST" action="{{ route('profile.destroy') }}" style="margin-top:18px; display:grid; gap:12px;">
                    @csrf
                    @method('DELETE')
                    <div class="field">
                        <label for="delete_password">Пароль</label>
                        <input id="delete_password" type="password" name="password" required>
                    </div>
                    <button type="submit" class="button button--danger" onclick="return confirm('Точно видалити акаунт?')">Видалити акаунт</button>
                </form>
            </div>
        </aside>
    </div>
</section>
@endsection
