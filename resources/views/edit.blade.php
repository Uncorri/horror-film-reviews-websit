@extends('layout')

@section('app-title', 'Редагувати — ' . $film->title)

@section('page-content')
<section style="padding:28px 0 0;">
    <div class="container-shell">
        <div class="card" style="padding:30px;">
            <div class="section-label">Адміністрування</div>
            <h1 class="section-title">Редагувати {{ $film->title }}</h1>

            @if($errors->any())
                <div class="alert alert--danger" style="margin-top:18px;">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('film.update', $film->id) }}" enctype="multipart/form-data" style="margin-top:24px; display:grid; gap:16px;">
                @csrf
                @method('PATCH')
                @include('partials.film-form', ['film' => $film, 'genres' => $genres, 'subgenres' => $subgenres])
                <div style="display:flex; gap:10px; flex-wrap:wrap;">
                    <a href="{{ route('film.show', $film->id) }}" class="button button--ghost">Назад</a>
                    <button type="submit" class="button button--primary">Зберегти зміни</button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
