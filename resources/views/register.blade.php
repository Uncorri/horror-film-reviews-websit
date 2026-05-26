@extends('layout')

@section('app-title', 'Реєстрація — ReelScreams')

@section('page-content')
<section style="padding:32px 0 0;">
    <div class="container-shell" style="max-width:620px;">
        <div class="card" style="padding:30px;">
            <div class="section-label">Реєстрація</div>
            <h1 class="section-title">Приєднуйся до спільноти ReelScreams</h1>
            <p class="section-copy" style="margin-top:12px;">
                Зареєструйся, щоб вести власну сторінку, публікувати рецензії та збирати особисту карту переглядів у світі хорору.
            </p>

            @if($errors->any())
                <div class="alert alert--danger" style="margin-top:18px;">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" style="margin-top:22px; display:grid; gap:16px;">
                @csrf
                <div class="field">
                    <label for="name">Ім’я</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required>
                </div>
                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required>
                </div>
                <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:16px;">
                    <div class="field">
                        <label for="password">Пароль</label>
                        <input id="password" type="password" name="password" required>
                    </div>
                    <div class="field">
                        <label for="password_confirmation">Підтвердження пароля</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required>
                    </div>
                </div>
                <button type="submit" class="button button--primary">Створити акаунт</button>
            </form>

            <p class="section-copy" style="margin-top:18px;">
                Уже маєш акаунт? <a href="{{ route('login') }}" style="color:var(--accent-strong);">Повернися до входу</a>.
            </p>
        </div>
    </div>
</section>
@endsection
