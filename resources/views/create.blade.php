@extends('layout')

@section('app-title', 'Додати фільм — ReelScreams')

@section('page-content')
<section style="padding:28px 0 0;">
    <div class="container-shell">
        <div class="card" style="padding:30px;">
            <div class="section-label">Адміністрування</div>
            <h1 class="section-title">Додати новий фільм до каталогу</h1>

            @if($errors->any())
                <div class="alert alert--danger" style="margin-top:18px;">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('film.store') }}" enctype="multipart/form-data" style="margin-top:24px; display:grid; gap:16px;">
                @csrf
                @include('partials.film-form', ['film' => null, 'genres' => $genres, 'subgenres' => $subgenres])
                <div style="display:flex; gap:10px; flex-wrap:wrap;">
                    <a href="{{ route('home') }}" class="button button--ghost">Скасувати</a>
                    <button type="submit" class="button button--primary">Зберегти фільм</button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
