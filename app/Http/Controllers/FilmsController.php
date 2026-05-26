<?php

namespace App\Http\Controllers;

use App\Models\Film;
use App\Models\Genre;
use App\Models\Review;
use App\Models\Subgenre;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class FilmsController extends Controller
{
    public function getList(Request $request): View
    {
        $section = $request->string('section')->toString();
        $genreId = $request->integer('genre_id');
        $subgenreId = $request->integer('subgenre_id');
        $country = $request->string('country')->toString();
        $director = $request->string('director')->toString();
        $scoreFocus = $request->string('score_focus', 'rating')->toString();
        $search = trim($request->string('search')->toString());

        $filmsQuery = Film::query()
            ->with([
                'genre',
                'subgenre',
                'reviews' => fn ($query) => $query->where('status', 'published')->with('user.role'),
            ])
            ->where('status', 'published');

        if ($genreId > 0) {
            $filmsQuery->where('genre_id', $genreId);
        }

        if ($subgenreId > 0) {
            $filmsQuery->where('subgenre_id', $subgenreId);
        }

        if ($country !== '') {
            $filmsQuery->where('country', $country);
        }

        if ($director !== '') {
            $filmsQuery->where('director', $director);
        }

        if ($search !== '') {
            $filmsQuery->where(function ($query) use ($search) {
                $query->where('title', 'like', '%' . $search . '%')
                    ->orWhere('original_title', 'like', '%' . $search . '%')
                    ->orWhere('director', 'like', '%' . $search . '%')
                    ->orWhere('country', 'like', '%' . $search . '%')
                    ->orWhere('cast_members', 'like', '%' . $search . '%')
                    ->orWhereHas('genre', fn ($genreQuery) => $genreQuery->where('name', 'like', '%' . $search . '%'))
                    ->orWhereHas('subgenre', fn ($subgenreQuery) => $subgenreQuery->where('name', 'like', '%' . $search . '%'));
            });
        }

        $films = $filmsQuery->get()->map(function (Film $film) {
            $film->setAttribute('average_rating', $film->averageRating());
            $film->setAttribute('reviews_count', $film->reviews->count());
            $film->setAttribute('average_atmosphere', $film->averageFor('rating_atmosphere'));
            $film->setAttribute('average_visuals', $film->averageFor('rating_visuals'));
            $film->setAttribute('average_acting', $film->averageFor('rating_acting'));
            $film->setAttribute('average_scares', $film->averageFor('rating_scares'));
            $film->setAttribute('average_story', $film->averageFor('rating_story'));
            $film->setAttribute('average_originality', $film->averageFor('rating_originality'));

            return $film;
        });

        $activeSection = in_array($section, ['top', 'popular', 'new'], true) ? $section : 'top';
        $activeScoreFocus = array_key_exists($scoreFocus, $this->scoreFocusMap()) ? $scoreFocus : 'rating';

        $sortedFilms = $this->sortFilms($films, $activeSection, $activeScoreFocus);
        $topFilms = $films->sortByDesc(fn (Film $film) => $film->average_rating ?? 0)->take(5)->values();
        $randomRecommendation = $films->shuffle()->first() ?? $sortedFilms->first();

        $showHero = ! $request->has('section')
            && $genreId < 1
            && $subgenreId < 1
            && $country === ''
            && $director === ''
            && $search === ''
            && $activeScoreFocus === 'rating';

        return view('home', [
            'films' => $sortedFilms,
            'featuredFilm' => $randomRecommendation,
            'topFilms' => $topFilms,
            'genres' => $this->availableGenres(),
            'subgenres' => $this->availableSubgenres(),
            'countries' => $this->distinctFilmValues('country'),
            'directors' => $this->distinctFilmValues('director'),
            'scoreFocuses' => $this->scoreFocusMap(),
            'activeSection' => $activeSection,
            'activeGenreId' => $genreId > 0 ? $genreId : null,
            'activeSubgenreId' => $subgenreId > 0 ? $subgenreId : null,
            'activeCountry' => $country,
            'activeDirector' => $director,
            'activeScoreFocus' => $activeScoreFocus,
            'search' => $search,
            'totalReviews' => Review::where('status', 'published')->count(),
            'totalFilms' => Film::where('status', 'published')->count(),
            'showHero' => $showHero,
            'heroHeadline' => collect($this->heroHeadlines())->random(),
            'heroText' => collect($this->heroDescriptions())->random(),
            'sidebarQuote' => collect($this->sidebarQuotes())->random(),
        ]);
    }

    public function show(int $id): View
    {
        $film = Film::with([
            'genre',
            'subgenre',
            'reviews' => fn ($query) => $query->where('status', 'published')->with('user.role')->latest(),
        ])->findOrFail($id);

        $avgRating = $film->averageRating();
        $criteriaAverages = $film->criteriaAverages();
        $relatedFilms = Film::query()
            ->with([
                'genre',
                'subgenre',
                'reviews' => fn ($query) => $query->where('status', 'published'),
            ])
            ->where('status', 'published')
            ->where('id', '!=', $film->id)
            ->orderByRaw('genre_id = ? desc', [$film->genre_id])
            ->orderByRaw('subgenre_id = ? desc', [$film->subgenre_id])
            ->orderByDesc('featured')
            ->orderByDesc('year')
            ->take(6)
            ->get();

        return view('film', compact('film', 'avgRating', 'criteriaAverages', 'relatedFilms'));
    }

    public function create(): View
    {
        $this->ensureAdmin();

        return view('create', [
            'genres' => $this->availableGenres(),
            'subgenres' => $this->availableSubgenres(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensureAdmin();

        $validator = Validator::make($request->all(), $this->filmRules(), $this->filmMessages());

        if ($validator->fails()) {
            return redirect()->route('film.create')
                ->withErrors($validator)
                ->withInput();
        }

        Film::create($this->buildFilmPayload($request));

        return redirect()->route('home')->with('success', 'Фільм успішно додано до каталогу.');
    }

    public function edit(int $id): View
    {
        $this->ensureAdmin();

        $film = Film::findOrFail($id);

        return view('edit', [
            'film' => $film,
            'genres' => $this->availableGenres(),
            'subgenres' => $this->availableSubgenres(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $this->ensureAdmin();

        $validator = Validator::make($request->all(), $this->filmRules(), $this->filmMessages());

        if ($validator->fails()) {
            return redirect()->route('film.edit', $id)
                ->withErrors($validator)
                ->withInput();
        }

        $film = Film::findOrFail($id);
        $film->update($this->buildFilmPayload($request, $film));

        return redirect()->route('film.show', $id)->with('success', 'Зміни до фільму збережено.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->ensureAdmin();

        Film::findOrFail($id)->delete();

        return redirect()->route('home')->with('success', 'Фільм видалено.');
    }

    public function storeReview(Request $request, int $id): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'rating' => ['required', 'numeric', 'min:1', 'max:10'],
            'content' => ['required', 'string', 'min:80'],
            'verdict' => ['nullable', 'string', 'max:255'],
            'rating_atmosphere' => ['nullable', 'numeric', 'min:1', 'max:10'],
            'rating_visuals' => ['nullable', 'numeric', 'min:1', 'max:10'],
            'rating_acting' => ['nullable', 'numeric', 'min:1', 'max:10'],
            'rating_scares' => ['nullable', 'numeric', 'min:1', 'max:10'],
            'rating_story' => ['nullable', 'numeric', 'min:1', 'max:10'],
            'rating_originality' => ['nullable', 'numeric', 'min:1', 'max:10'],
        ], [
            'rating.required' => 'Оцініть фільм за шкалою від 1 до 10.',
            'rating.min' => 'Оцінка не може бути меншою за 1.',
            'rating.max' => 'Оцінка не може бути більшою за 10.',
            'content.required' => 'Напишіть текст рецензії.',
            'content.min' => 'Рецензія має містити щонайменше 80 символів.',
            'verdict.max' => 'Короткий вердикт не повинен бути надто довгим.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('film.show', $id)
                ->withErrors($validator)
                ->withInput()
                ->with('review_error', true);
        }

        $user = $request->user();

        $criteriaScores = [
            'rating_atmosphere' => $request->filled('rating_atmosphere') ? (float) $request->input('rating_atmosphere') : null,
            'rating_visuals' => $request->filled('rating_visuals') ? (float) $request->input('rating_visuals') : null,
            'rating_acting' => $request->filled('rating_acting') ? (float) $request->input('rating_acting') : null,
            'rating_scares' => $request->filled('rating_scares') ? (float) $request->input('rating_scares') : null,
            'rating_story' => $request->filled('rating_story') ? (float) $request->input('rating_story') : null,
            'rating_originality' => $request->filled('rating_originality') ? (float) $request->input('rating_originality') : null,
        ];

        Review::create([
            'film_id' => $id,
            'user_id' => $user->id,
            'author_name' => $user->name,
            'rating' => $this->calculateReviewRating((float) $request->input('rating'), $criteriaScores),
            ...$criteriaScores,
            'content' => $request->string('content')->toString(),
            'verdict' => $request->string('verdict')->toString() ?: null,
            'contains_spoilers' => $request->boolean('contains_spoilers'),
            'status' => 'published',
        ]);

        return redirect()->route('film.show', $id)->with('success', 'Рецензію успішно додано.');
    }

    public function destroyReview(Request $request, int $id): RedirectResponse
    {
        $this->ensureAdmin();

        $review = Review::findOrFail($id);
        $filmId = $review->film_id;
        $review->delete();

        return redirect()->route('film.show', $filmId)->with('success', 'Рецензію видалено.');
    }

    private function ensureAdmin(): void
    {
        abort_unless(auth()->check() && auth()->user()->isAdmin(), 403);
    }

    private function sortFilms(Collection $films, string $section, string $scoreFocus): Collection
    {
        if ($scoreFocus !== 'rating') {
            return $films->sortByDesc(fn (Film $film) => $film->{$scoreFocus} ?? 0)->values();
        }

        return match ($section) {
            'new' => $films->sortByDesc(fn (Film $film) => $film->release_date ?: $film->year)->values(),
            'popular' => $films->sortByDesc('reviews_count')->values(),
            default => $films->sortByDesc(fn (Film $film) => $film->average_rating ?? 0)->values(),
        };
    }

    private function distinctFilmValues(string $field): Collection
    {
        return Film::query()
            ->where('status', 'published')
            ->whereNotNull($field)
            ->where($field, '!=', '')
            ->distinct()
            ->orderBy($field)
            ->pluck($field);
    }

    private function availableGenres(): Collection
    {
        return Genre::query()
            ->whereHas('films', fn ($query) => $query->where('status', 'published'))
            ->orderBy('name')
            ->get();
    }

    private function availableSubgenres(): Collection
    {
        return Subgenre::query()
            ->with('genre')
            ->whereHas('films', fn ($query) => $query->where('status', 'published'))
            ->orderBy('name')
            ->get();
    }

    private function scoreFocusMap(): array
    {
        return [
            'rating' => 'За загальною оцінкою',
            'average_atmosphere' => 'Найкращі за атмосферою',
            'average_acting' => 'Найкращі за грою акторів',
            'average_scares' => 'Найкращі за скрімерами',
            'average_story' => 'Найкращі за сюжетом',
            'average_visuals' => 'Найкращі за візуалом',
            'average_originality' => 'Найкращі за оригінальністю',
        ];
    }

    private function heroHeadlines(): array
    {
        return [
            'Фільми жахів,<br>про які ще хочеться говорити.',
            'Хорор для вечорів,<br>коли важлива не випадковість, а настрій.',
            'Каталог темного кіно,<br>де жанр читається уважно.',
            'Стрічки, що лишаються<br>в голові довше за фінальні титри.',
        ];
    }

    private function heroDescriptions(): array
    {
        return [
            'Тут поруч живуть класика, великі жанрові хіти й тихі знахідки, про які зазвичай дізнаються вже після десятків рекомендацій.',
            'ReelScreams допомагає обирати хорор не навмання, а за тим, що справді важливо: атмосферою, ритмом, режисурою й настроєм вечора.',
            'Ми збираємо стрічки, до яких хочеться повертатися в розмові: через образи, напругу, підтекст і те особливе відчуття після фіналу.',
        ];
    }

    private function sidebarQuotes(): array
    {
        return [
            '«Хорор запам’ятовується не моментом переляку, а тим, як довго він не відпускає після нього».',
            '«Найсильніше страшне кіно народжується там, де тривога встигає оселитися в кадрі».',
            '«Хороший фільм жахів працює не лише на нерв, а й на уяву, пам’ять і післясмак».',
            '«У хорорі важить не тільки те, що показали, а й те, що лишили за межею видимого».',
            '«Іноді одна тиша, пауза чи погляд створюють більше напруги, ніж будь-який скрімер».',
        ];
    }

    private function filmRules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'original_title' => ['nullable', 'string', 'max:255'],
            'year' => ['required', 'numeric', 'min:1900', 'max:2099'],
            'release_date' => ['nullable', 'date'],
            'director' => ['required', 'string', 'max:255'],
            'writers' => ['nullable', 'string'],
            'cast_members' => ['nullable', 'string'],
            'country' => ['nullable', 'string', 'max:255'],
            'duration' => ['nullable', 'numeric', 'min:1', 'max:600'],
            'language' => ['nullable', 'string', 'max:255'],
            'studio' => ['nullable', 'string', 'max:255'],
            'genre_id' => ['nullable', 'integer', 'exists:genres,id'],
            'subgenre_id' => ['nullable', 'integer', 'exists:subgenres,id'],
            'age_rating' => ['nullable', 'string', 'max:50'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'plot_summary' => ['nullable', 'string'],
            'poster_image' => ['nullable', 'image'],
            'poster_path' => ['nullable', 'string', 'max:255'],
            'backdrop_path' => ['nullable', 'string', 'max:255'],
            'trailer_url' => ['nullable', 'url', 'max:500'],
            'featured' => ['nullable', 'boolean'],
        ];
    }

    private function filmMessages(): array
    {
        return [
            'title.required' => 'Назва фільму є обов’язковою.',
            'year.required' => 'Рік виходу є обов’язковим.',
            'year.numeric' => 'Рік має бути числом.',
            'director.required' => 'Ім’я режисера є обов’язковим.',
            'description.required' => 'Опис фільму є обов’язковим.',
            'genre_id.exists' => 'Оберіть жанр зі списку.',
            'subgenre_id.exists' => 'Оберіть піджанр зі списку.',
            'poster_image.image' => 'Файл постера має бути зображенням.',
            'trailer_url.url' => 'Посилання на трейлер має бути коректним URL.',
        ];
    }

    private function buildFilmPayload(Request $request, ?Film $film = null): array
    {
        $posterPath = $film?->poster_image;
        $backdropPath = $film?->backdrop_image;
        $genreId = $request->filled('genre_id') ? $request->integer('genre_id') : null;
        $subgenreId = $request->filled('subgenre_id') ? $request->integer('subgenre_id') : null;

        if ($request->hasFile('poster_image')) {
            $directory = public_path('images/films');
            if (! is_dir($directory)) {
                mkdir($directory, 0755, true);
            }

            $file = $request->file('poster_image');
            $filename = $this->buildPosterFilename(
                $request->string('title')->toString(),
                $file->getClientOriginalExtension(),
                $directory,
                $film?->id
            );
            $file->move($directory, $filename);
            $posterPath = 'images/films/' . $filename;
        } elseif ($request->filled('poster_path')) {
            $posterPath = $this->normalizeAssetPath($request->string('poster_path')->trim()->toString());
        }

        if ($request->filled('backdrop_path')) {
            $backdropPath = $this->normalizeAssetPath($request->string('backdrop_path')->trim()->toString());
        }

        if ($subgenreId) {
            $subgenre = Subgenre::query()->find($subgenreId);
            if ($subgenre?->genre_id) {
                $genreId = $subgenre->genre_id;
            }
        }

        return [
            'title' => $request->string('title')->toString(),
            'original_title' => $request->string('original_title')->toString() ?: null,
            'year' => $request->integer('year'),
            'release_date' => $request->input('release_date') ?: null,
            'director' => $request->string('director')->toString(),
            'writers' => $request->string('writers')->toString() ?: null,
            'cast_members' => $request->string('cast_members')->toString() ?: null,
            'country' => $request->string('country')->toString() ?: null,
            'duration' => $request->input('duration') ?: null,
            'language' => $request->string('language')->toString() ?: null,
            'studio' => $request->string('studio')->toString() ?: null,
            'genre_id' => $genreId,
            'subgenre_id' => $subgenreId,
            'age_rating' => $request->string('age_rating')->toString() ?: null,
            'description' => $request->string('description')->toString(),
            'plot_summary' => $request->string('plot_summary')->toString() ?: null,
            'tagline' => $request->string('tagline')->toString() ?: null,
            'poster_image' => $posterPath,
            'backdrop_image' => $backdropPath,
            'trailer_url' => $request->string('trailer_url')->toString() ?: null,
            'status' => 'published',
            'featured' => $request->boolean('featured', false),
        ];
    }

    private function buildPosterFilename(string $title, string $extension, string $directory, ?int $filmId = null): string
    {
        $base = Str::slug($title);
        $base = $base !== '' ? $base : 'film-poster';

        if ($filmId) {
            $base .= '-' . $filmId;
        }

        $extension = strtolower($extension);
        $filename = $base . '.' . $extension;
        $counter = 2;

        while (file_exists($directory . DIRECTORY_SEPARATOR . $filename)) {
            $filename = $base . '-' . $counter . '.' . $extension;
            $counter++;
        }

        return $filename;
    }

    private function normalizeAssetPath(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        return ltrim(str_replace('\\', '/', $path), '/');
    }

    private function calculateReviewRating(float $manualRating, array $criteriaScores): float
    {
        $criteriaValues = collect($criteriaScores)
            ->filter(fn ($value) => $value !== null)
            ->map(fn ($value) => (float) $value)
            ->values();

        $value = $criteriaValues->isNotEmpty()
            ? $criteriaValues->avg()
            : $manualRating;

        return round(max(1, min(9.9, $value)), 1);
    }
}
