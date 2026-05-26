@extends('layout')

@section('app-title', 'Вхід — ReelScreams')

@section('page-content')
<section style="padding:32px 0 0;">
    <div class="container-shell" style="max-width:560px;">
        <div class="card" style="padding:30px;">
            <div class="section-label">Вхід</div>
            <h1 class="section-title">Ласкаво просимо назад</h1>
            <p class="section-copy" style="margin-top:12px;">
                Увійди, щоб повертатися до власних рецензій, зберігати свою присутність у спільноті та писати про фільми, які справді зачепили.
            </p>

            @if($errors->any())
                <div class="alert alert--danger" style="margin-top:18px;">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" style="margin-top:22px; display:grid; gap:16px;">
                @csrf
                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required>
                </div>
                <div class="field">
                    <label for="password">Пароль</label>
                    <input id="password" type="password" name="password" required>
                </div>
                <label class="muted" style="display:flex; gap:10px; align-items:center;">
                    <input type="checkbox" name="remember">
                    Запам’ятати мене
                </label>
                <button type="submit" class="button button--primary">Вхід</button>
            </form>

            <p class="section-copy" style="margin-top:18px;">
                Ще не маєш профілю? <a href="{{ route('register') }}" style="color:var(--accent-strong);">Приєднуйся до ReelScreams</a>.
            </p>
        </div>
    </div>
</section>
@endsection
