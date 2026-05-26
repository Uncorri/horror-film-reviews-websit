@php($selectedGenreId = old('genre_id', $film?->genre_id))
@php($selectedSubgenreId = old('subgenre_id', $film?->subgenre_id))

<div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:16px;">
    <div class="field">
        <label for="title">Назва українською</label>
        <input id="title" type="text" name="title" value="{{ old('title', $film?->title) }}" required>
    </div>
    <div class="field">
        <label for="original_title">Оригінальна назва</label>
        <input id="original_title" type="text" name="original_title" value="{{ old('original_title', $film?->original_title) }}">
    </div>
    <div class="field">
        <label for="year">Рік</label>
        <input id="year" type="number" name="year" min="1900" max="2099" value="{{ old('year', $film?->year) }}" required>
    </div>
    <div class="field">
        <label for="release_date">Дата релізу</label>
        <input id="release_date" type="date" name="release_date" value="{{ old('release_date', optional($film?->release_date)->format('Y-m-d')) }}">
    </div>
    <div class="field">
        <label for="director">Режисер</label>
        <input id="director" type="text" name="director" value="{{ old('director', $film?->director) }}" required>
    </div>
    <div class="field">
        <label for="writers">Сценаристи</label>
        <input id="writers" type="text" name="writers" value="{{ old('writers', $film?->writers) }}">
    </div>
    <div class="field">
        <label for="country">Країна</label>
        <input id="country" type="text" name="country" value="{{ old('country', $film?->country) }}">
    </div>
    <div class="field">
        <label for="language">Мова</label>
        <input id="language" type="text" name="language" value="{{ old('language', $film?->language) }}">
    </div>
    <div class="field">
        <label for="duration">Тривалість, хв</label>
        <input id="duration" type="number" name="duration" min="1" max="600" value="{{ old('duration', $film?->duration) }}">
    </div>
    <div class="field">
        <label for="age_rating">Віковий рейтинг</label>
        <input id="age_rating" type="text" name="age_rating" value="{{ old('age_rating', $film?->age_rating) }}">
    </div>
    <div class="field">
        <label for="genre_id">Жанр</label>
        <select id="genre_id" name="genre_id">
            <option value="">Оберіть жанр</option>
            @foreach($genres as $genre)
                <option value="{{ $genre->id }}" @selected((int) $selectedGenreId === $genre->id)>{{ $genre->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="field">
        <label for="subgenre_id">Піджанр</label>
        <select id="subgenre_id" name="subgenre_id">
            <option value="">Оберіть піджанр</option>
            @foreach($subgenres as $subgenre)
                <option value="{{ $subgenre->id }}" @selected((int) $selectedSubgenreId === $subgenre->id)>
                    {{ $subgenre->name }}@if($subgenre->genre) · {{ $subgenre->genre->name }}@endif
                </option>
            @endforeach
        </select>
    </div>
    <div class="field">
        <label for="studio">Студія / дистриб’ютор</label>
        <input id="studio" type="text" name="studio" value="{{ old('studio', $film?->studio) }}">
    </div>
    <div class="field">
        <label for="featured">Показувати на головній</label>
        <select id="featured" name="featured">
            <option value="0" {{ old('featured', $film?->featured ? '1' : '0') === '0' ? 'selected' : '' }}>Ні</option>
            <option value="1" {{ old('featured', $film?->featured ? '1' : '0') === '1' ? 'selected' : '' }}>Так</option>
        </select>
    </div>
</div>

<div class="field">
    <label for="cast_members">Акторський склад</label>
    <textarea id="cast_members" name="cast_members">{{ old('cast_members', $film?->cast_members) }}</textarea>
</div>

<div class="field">
    <label for="tagline">Слоган</label>
    <input id="tagline" type="text" name="tagline" value="{{ old('tagline', $film?->tagline) }}">
</div>

<div class="field">
    <label for="description">Короткий опис</label>
    <textarea id="description" name="description" required>{{ old('description', $film?->description) }}</textarea>
</div>

<div class="field">
    <label for="plot_summary">Розгорнутий опис сюжету</label>
    <textarea id="plot_summary" name="plot_summary">{{ old('plot_summary', $film?->plot_summary) }}</textarea>
</div>

<div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:16px;">
    <div class="field">
        <label for="trailer_url">Посилання на трейлер</label>
        <input id="trailer_url" type="url" name="trailer_url" value="{{ old('trailer_url', $film?->trailer_url) }}" placeholder="https://www.youtube.com/watch?v=...">
    </div>
    <div class="field">
        <label for="backdrop_path">Шлях до фонового зображення</label>
        <input id="backdrop_path" type="text" name="backdrop_path" value="{{ old('backdrop_path', $film?->backdrop_image) }}" placeholder="images/hero/fog-house.jpg">
    </div>
</div>

<div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:16px;">
    <div class="field">
        <label for="poster_image">Завантажити постер</label>
        <input id="poster_image" type="file" name="poster_image" accept="image/*">
        <span class="hint">Якщо постера немає, картка фільму покаже текстовий акцент без зображення.</span>
    </div>
    <div class="field">
        <label for="poster_path">Або шлях до постера</label>
        <input id="poster_path" type="text" name="poster_path" value="{{ old('poster_path', $film?->poster_image) }}" placeholder="images/films/scream/poster.jpg">
    </div>
</div>
