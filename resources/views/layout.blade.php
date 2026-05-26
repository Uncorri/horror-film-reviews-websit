<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('app-title', 'ReelScreams')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #061015;
            --bg-soft: #0a171d;
            --panel: rgba(8, 18, 24, 0.85);
            --panel-solid: #0c1a21;
            --line: rgba(173, 217, 228, 0.14);
            --line-strong: rgba(173, 217, 228, 0.24);
            --text: #e9f3f6;
            --muted: #a2bac0;
            --accent: #7bb0bb;
            --accent-strong: #9bd4dd;
            --danger: #f27b7b;
            --success: #8fd3ab;
            --shadow: 0 18px 48px rgba(0, 0, 0, 0.28);
            --radius-lg: 28px;
            --radius-md: 18px;
            --radius-sm: 12px;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            min-height: 100vh;
            color: var(--text);
            background:
                radial-gradient(circle at 18% 18%, rgba(77, 166, 186, 0.22), transparent 34%),
                radial-gradient(circle at 82% 20%, rgba(93, 129, 139, 0.12), transparent 28%),
                linear-gradient(180deg, rgba(3, 12, 16, 0.94) 0%, rgba(4, 10, 14, 1) 100%);
            font-family: "Manrope", sans-serif;
        }

        body::before {
            content: "";
            position: fixed;
            inset: 0;
            pointer-events: none;
            background:
                linear-gradient(180deg, rgba(2, 6, 10, 0.12), rgba(2, 6, 10, 0.66)),
                radial-gradient(circle at center, rgba(255, 255, 255, 0.04), transparent 58%);
            opacity: 0.95;
            z-index: -2;
        }

        a {
            color: inherit;
        }

        img {
            max-width: 100%;
            display: block;
        }

        iframe {
            width: 100%;
            border: 0;
        }

        .container-shell {
            width: min(1240px, calc(100% - 24px));
            margin: 0 auto;
        }

        .site-header {
            position: sticky;
            top: 0;
            z-index: 30;
            padding: 16px 0;
            backdrop-filter: blur(12px);
            background: linear-gradient(180deg, rgba(4, 11, 16, 0.84), rgba(4, 11, 16, 0.42));
            border-bottom: 1px solid rgba(173, 217, 228, 0.08);
        }

        .site-header__inner,
        .site-header__nav,
        .site-header__actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .site-header__inner {
            justify-content: space-between;
        }

        .site-header__nav {
            flex: 1 1 420px;
            justify-content: center;
            flex-wrap: wrap;
            min-width: 0;
        }

        .site-header__actions {
            flex: 0 1 auto;
            justify-content: flex-end;
            flex-wrap: wrap;
        }

        .site-header__actions > * {
            flex: 0 0 auto;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 14px;
            text-decoration: none;
            min-width: 0;
        }

        .brand__mark {
            width: 74px;
            height: 74px;
            border-radius: 22px;
            overflow: hidden;
            border: 1px solid rgba(162, 211, 221, 0.22);
            box-shadow: 0 14px 28px rgba(0, 0, 0, 0.22);
            background: rgba(5, 14, 18, 0.8);
            flex: 0 0 auto;
        }

        .brand__mark img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .brand__name {
            display: flex;
            flex-direction: column;
            line-height: 1;
            min-width: 0;
        }

        .brand__title {
            font-family: "Cormorant Garamond", serif;
            font-size: 2rem;
            letter-spacing: 0.03em;
        }

        .brand__subtitle {
            margin-top: 4px;
            color: var(--muted);
            font-size: 0.72rem;
            letter-spacing: 0.18em;
            text-transform: uppercase;
        }

        .nav-link,
        .header-link,
        .pill-link {
            border: 1px solid transparent;
            border-radius: 999px;
            padding: 10px 16px;
            font-size: 0.92rem;
            color: var(--muted);
            text-decoration: none;
            transition: 0.2s ease;
        }

        .nav-link:hover,
        .header-link:hover,
        .pill-link:hover,
        .nav-link.is-active,
        .pill-link.is-active {
            color: var(--text);
            border-color: rgba(173, 217, 228, 0.14);
            background: rgba(125, 171, 181, 0.08);
        }

        .button,
        button.button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            border: 1px solid transparent;
            border-radius: 999px;
            padding: 12px 20px;
            font-family: inherit;
            font-size: 0.92rem;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: 0.2s ease;
        }

        .button--primary {
            color: #041015;
            background: linear-gradient(135deg, var(--accent-strong), var(--accent));
            box-shadow: 0 14px 28px rgba(104, 171, 186, 0.18);
        }

        .button--ghost {
            color: var(--text);
            background: rgba(130, 177, 188, 0.08);
            border-color: rgba(173, 217, 228, 0.16);
        }

        .button--danger {
            color: #ffd3d3;
            background: rgba(188, 72, 72, 0.14);
            border-color: rgba(242, 123, 123, 0.22);
        }

        .card {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow);
            backdrop-filter: blur(16px);
        }

        .glass {
            background: rgba(10, 22, 28, 0.72);
            border: 1px solid rgba(173, 217, 228, 0.12);
            border-radius: var(--radius-md);
            backdrop-filter: blur(16px);
        }

        .section-label {
            color: var(--accent-strong);
            font-size: 0.76rem;
            font-weight: 800;
            letter-spacing: 0.18em;
            text-transform: uppercase;
        }

        .section-title {
            margin: 12px 0 0;
            font-family: "Cormorant Garamond", serif;
            font-size: clamp(2rem, 4vw, 3rem);
            line-height: 0.96;
        }

        .section-copy,
        .muted {
            color: var(--muted);
            line-height: 1.8;
        }

        .muted {
            font-size: 0.85rem;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 10px;
            border-radius: 999px;
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.04em;
        }

        .status-badge--new {
            background: rgba(122, 167, 178, 0.12);
            color: #cfeaf0;
        }

        .status-badge--active {
            background: rgba(106, 181, 155, 0.14);
            color: #cbf1df;
        }

        .status-badge--pro {
            background: rgba(137, 118, 205, 0.16);
            color: #e0d8ff;
        }

        .status-badge--legend {
            background: rgba(207, 167, 89, 0.18);
            color: #ffe7a8;
        }

        .alert {
            margin-bottom: 20px;
            padding: 14px 18px;
            border-radius: var(--radius-sm);
            border: 1px solid rgba(173, 217, 228, 0.16);
            font-size: 0.92rem;
        }

        .alert--success {
            background: rgba(78, 125, 96, 0.2);
            color: #c2ead3;
            border-color: rgba(143, 211, 171, 0.22);
        }

        .alert--danger {
            background: rgba(131, 43, 43, 0.2);
            color: #f9cbcb;
            border-color: rgba(242, 123, 123, 0.22);
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .field label {
            color: #d4e4e9;
            font-size: 0.85rem;
            font-weight: 700;
        }

        .field input,
        .field textarea,
        .field select {
            width: 100%;
            border: 1px solid rgba(173, 217, 228, 0.16);
            border-radius: 16px;
            background: rgba(7, 16, 20, 0.92);
            color: var(--text);
            padding: 14px 16px;
            font: inherit;
            outline: none;
            transition: 0.2s ease;
        }

        .field textarea {
            min-height: 140px;
            resize: vertical;
        }

        .field input:focus,
        .field textarea:focus,
        .field select:focus {
            border-color: rgba(155, 212, 221, 0.5);
            box-shadow: 0 0 0 3px rgba(155, 212, 221, 0.12);
        }

        .hint {
            color: var(--muted);
            font-size: 0.78rem;
        }

        .site-footer {
            margin-top: 88px;
            padding: 30px 0 36px;
        }

        .site-footer__panel {
            padding: 34px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 1.4fr 1fr 1fr;
            gap: 28px;
        }

        .footer-links {
            display: grid;
            gap: 10px;
            margin-top: 18px;
        }

        .footer-links a {
            color: var(--muted);
            text-decoration: none;
        }

        .footer-links a:hover {
            color: var(--text);
        }

        .footer-meta {
            margin-top: 24px;
            padding-top: 22px;
            border-top: 1px solid rgba(173, 217, 228, 0.1);
            display: flex;
            justify-content: space-between;
            gap: 12px;
            color: var(--muted);
            font-size: 0.82rem;
        }

        @media (max-width: 980px) {
            .site-header__inner,
            .site-header__nav,
            .site-header__actions,
            .footer-meta {
                flex-wrap: wrap;
            }

            .footer-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 820px) {
            .site-header {
                padding: 12px 0;
            }

            .site-header__inner {
                align-items: flex-start;
                gap: 10px;
            }

            .brand {
                width: 100%;
            }

            .site-header__nav,
            .site-header__actions {
                width: 100%;
            }

            .site-header__nav {
                order: 2;
                justify-content: flex-start;
            }

            .site-header__actions {
                order: 3;
                justify-content: flex-start;
            }

            .brand__mark {
                width: 62px;
                height: 62px;
                border-radius: 18px;
            }

            .brand__title {
                font-size: 1.7rem;
            }

            .brand__subtitle {
                font-size: 0.66rem;
            }
        }

        @media (max-width: 640px) {

    .site-header__inner{
        display:flex;
        flex-wrap:wrap;
        align-items:center;
    }

    /* логотип займає місце зліва */
    .brand{
        width:auto;
        flex:1;
    }

    /* бургер справа */
    .burger-menu{
        display:flex;
        align-items:center;
        justify-content:center;
        margin-left:auto;
        flex:0;
    }

    /* сховати навігацію */
    .site-header__nav{
        display:none;
        width:100%;
        flex-direction:column;
        margin-top:10px;
        order:3;
    }

    /* показати після кліку */
    .site-header__nav.active{
        display:flex;
    }

    .site-header__nav .nav-link{
        width:100%;
        text-align:center;
    }

    /* кнопки входу нижче */
    .site-header__actions{
        width:100%;
        order:2;
        justify-content:center;
        margin-top:10px;
    }
}
            /* Бургер прихований на ПК */
.burger-menu {
    display: none;
    background: rgba(130, 177, 188, 0.08);
    border: 1px solid rgba(173, 217, 228, 0.16);
    color: var(--text);
    width: 50px;
    height: 50px;
    border-radius: 12px;
    font-size: 1.5rem;
    cursor: pointer;
}

/* Тільки телефон */
@media (max-width: 640px) {

    .burger-menu {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .site-header__inner {
        align-items: center;
    }

    /* Ховаємо меню */
    .site-header__nav {
        display: none;
        width: 100%;
        flex-direction: column;
        margin-top: 10px;
    }

    /* Показуємо після кліку */
    .site-header__nav.active {
        display: flex;
    }

    .site-header__nav .nav-link {
        width: 100%;
        text-align: center;
    }
}
    </style>

    @stack('styles')
</head>
<body>
    <header class="site-header">
        <div class="container-shell site-header__inner">
            <a href="{{ route('home') }}" class="brand">
                <span class="brand__mark">
                    <img src="{{ asset('images/branding/logo-rs.png') }}" alt="ReelScreams logo">
                </span>
                <span class="brand__name">
                    <span class="brand__title">ReelScreams</span>
                    <span class="brand__subtitle">Архів рецензій на хорор</span>
                </span>
            </a>

            <button class="burger-menu" id="burgerBtn">
                ☰
            </button>
            <nav class="site-header__nav">
                <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') && ! request()->has('section') ? 'is-active' : '' }}">Головна</a>
                <a href="{{ route('home', ['section' => 'top']) }}#catalog" class="nav-link {{ request('section') === 'top' ? 'is-active' : '' }}">Топи</a>
                <a href="{{ route('home', ['section' => 'popular']) }}#catalog" class="nav-link {{ request('section') === 'popular' ? 'is-active' : '' }}">Популярне</a>
                <a href="{{ route('home', ['section' => 'new']) }}#catalog" class="nav-link {{ request('section') === 'new' ? 'is-active' : '' }}">Новинки</a>
                <a href="{{ route('about') }}" class="nav-link {{ request()->routeIs('about') ? 'is-active' : '' }}">Про сайт</a>
            </nav>

            <div class="site-header__actions">
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('film.create') }}" class="header-link">Додати фільм</a>
                    @endif
                    <a href="{{ route('profile.show') }}" class="button button--ghost">
                        Профіль
                        <span class="status-badge {{ auth()->user()->criticStatusClass() }}">{{ auth()->user()->criticStatusLabel() }}</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="header-link">Вхід</a>
                    <a href="{{ route('register') }}" class="button button--primary">Реєстрація</a>
                @endauth
            </div>
        </div>
    </header>

    @yield('page-content')

    <footer class="site-footer">
        <div class="container-shell">
            <div class="site-footer__panel card">
                <div class="footer-grid">
                    <div>
                        <div class="section-label">ReelScreams</div>
                        <h2 style="margin:10px 0 14px; font-family:'Cormorant Garamond', serif; font-size:2.2rem;">Каталог темного кіно</h2>
                        <p class="section-copy" style="max-width:520px;">
                            Платформа для рецензій на фільми жахів, де важать атмосфера, ритм страху, візуальна мова і той самий післясмак, через який до стрічки хочеться повернутися в розмові.
                        </p>
                    </div>
                    <div>
                        <div class="section-label">Навігація</div>
                        <div class="footer-links">
                            <a href="{{ route('home') }}">Головна</a>
                            <a href="{{ route('home', ['section' => 'top']) }}#catalog">Топ рейтингу</a>
                            <a href="{{ route('home', ['section' => 'popular']) }}#catalog">Популярні</a>
                            <a href="{{ route('home', ['section' => 'new']) }}#catalog">Нові релізи</a>
                            <a href="{{ route('about') }}">Про сайт</a>
                        </div>
                    </div>
                    <div>
                        <div class="section-label">Контакти</div>
                        <div class="footer-links">
                            <a href="mailto:contact@reelscreams.local">contact@reelscreams.local</a>
                            <a href="{{ route('home') }}#catalog">Перейти до каталогу</a>
                            @auth
                                <a href="{{ route('profile.show') }}">Мій профіль</a>
                            @else
                                <a href="{{ route('register') }}">Створити акаунт</a>
                            @endauth
                        </div>
                    </div>
                </div>
                <div class="footer-meta">
                    <span>© {{ date('Y') }} ReelScreams. Простір для тих, хто любить хорор уважно й без поспіху.</span>
                    <span>Тут зібрані фільми, рецензії та оцінки, до яких хочеться повертатися не лише заради сюжету, а й заради відчуття після перегляду.</span>
                </div>
            </div>
        </div>
    </footer>
    @stack('scripts')
    <script>
document.addEventListener("DOMContentLoaded", function() {

    const burgerBtn = document.getElementById("burgerBtn");
    const nav = document.querySelector(".site-header__nav");

    burgerBtn.addEventListener("click", function() {
        nav.classList.toggle("active");
    });

});
</script>
</body>
</html>
