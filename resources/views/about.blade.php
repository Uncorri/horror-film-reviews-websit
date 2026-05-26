@extends('layout')

@section('app-title', 'Про сайт — ReelScreams')

@push('styles')
<style>
    .about-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin-top: 26px;
    }

    @media (max-width: 900px) {
        .about-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('page-content')
<section style="padding:34px 0 0;">
    <div class="container-shell">
        <div class="card" style="padding:34px;">
            <div class="section-label">Про проєкт</div>
            <h1 class="section-title">ReelScreams — місце для тих, хто любить жанрове кіно уважно й без поспіху.</h1>
            <p class="section-copy" style="max-width:760px; margin-top:16px;">
                ReelScreams виріс із простої потреби: мати місце, де про хорор говорять серйозно, із любов’ю до жанру й увагою до деталей, а не лише через випадкову оцінку чи короткий синопсис.
            </p>
            <p class="section-copy" style="max-width:760px; margin-top:14px;">
                Тут поруч співіснують безсмертна класика, сучасні фестивальні відкриття, великі студійні релізи й ті стрічки, які роками передаються з рекомендації в рекомендацію між людьми, що справді дивляться жанр уважно.
            </p>

            <div class="about-grid">
                <div class="glass" style="padding:20px;">
                    <div class="section-label">Каталог</div>
                    <p class="section-copy">Каталог побудовано так, щоб між фільмами було легко переходити за жанрами, піджанрами, країнами, режисерами та типом враження, яке хочеться отримати від перегляду.</p>
                </div>
                <div class="glass" style="padding:20px;">
                    <div class="section-label">Рецензії</div>
                    <p class="section-copy">На сторінці кожного фільму зібрано не лише коротку інформацію, а й повні рецензії з оцінками за атмосферу, візуальний стиль, сюжет, акторську гру, скрімери та оригінальність.</p>
                </div>
                <div class="glass" style="padding:20px;">
                    <div class="section-label">Підхід</div>
                    <p class="section-copy">Ми хочемо допомагати знаходити не просто “хороший хорор”, а саме той фільм, який збігатиметься з настроєм, терпінням до жанру й очікуванням від конкретного вечора.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
