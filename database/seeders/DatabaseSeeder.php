<?php

namespace Database\Seeders;

use App\Models\Film;
use App\Models\Genre;
use App\Models\Review;
use App\Models\Role;
use App\Models\Subgenre;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Review::query()->delete();
        Film::query()->delete();
        User::query()->delete();
        Subgenre::query()->delete();
        Genre::query()->delete();
        Role::query()->delete();

        $roles = [
            'admin' => Role::query()->create([
                'slug' => 'admin',
                'name' => 'Адміністратор',
                'description' => 'Модерує каталог фільмів і керує відгуками.',
            ]),
            'member' => Role::query()->create([
                'slug' => 'member',
                'name' => 'Користувач',
                'description' => 'Публікує рецензії та веде власний профіль.',
            ]),
        ];

        $users = [
            [
                'name' => 'Редакція ReelScreams',
                'email' => 'admin@reelscreams.local',
                'password' => 'horroradmin',
                'birth_year' => 1988,
                'role_id' => $roles['admin']->id,
            ],
            [
                'name' => 'Марта Ноктюрн',
                'email' => 'critic@reelscreams.local',
                'password' => 'reviewnight',
                'birth_year' => 1994,
                'role_id' => $roles['member']->id,
            ],
            [
                'name' => 'Ольга Ґрейвз',
                'email' => 'olha@reelscreams.local',
                'password' => 'reviewnight',
                'birth_year' => 1992,
                'role_id' => $roles['member']->id,
            ],
            [
                'name' => 'Тарас Голлов',
                'email' => 'taras@reelscreams.local',
                'password' => 'reviewnight',
                'birth_year' => 1991,
                'role_id' => $roles['member']->id,
            ],
        ];

        foreach ($users as $userData) {
            User::query()->create($userData);
        }

        $films = $this->films();

        $genreIds = collect($films)
            ->map(fn (array $film) => $film['genre'])
            ->unique()
            ->mapWithKeys(function (string $genreName) {
                $genre = Genre::query()->create([
                    'name' => $genreName,
                    'slug' => Str::slug($genreName) ?: (string) Str::uuid(),
                    'description' => null,
                ]);

                return [$genreName => $genre->id];
            });

        $subgenreIds = collect($films)
            ->map(fn (array $film) => [
                'genre_id' => $genreIds[$film['genre']],
                'name' => $film['subgenre_name'],
                'slug' => $film['subgenre_slug'],
            ])
            ->unique(fn (array $subgenre) => $subgenre['genre_id'] . '::' . $subgenre['slug'])
            ->mapWithKeys(function (array $subgenre) {
                $model = Subgenre::query()->create($subgenre);

                return [$subgenre['genre_id'] . '::' . $subgenre['slug'] => $model->id];
            });

        $reviewAuthors = User::query()->with('role')->orderBy('id')->get(['id', 'name', 'role_id']);

        foreach ($films as $index => $filmData) {
            $profile = $this->buildScoreProfile($filmData, $index);

            $film = Film::query()->create([
                'title' => $filmData['title'],
                'original_title' => $filmData['original_title'],
                'year' => $filmData['year'],
                'release_date' => $filmData['release_date'],
                'director' => $filmData['director'],
                'writers' => $filmData['writers'],
                'cast_members' => $filmData['cast_members'],
                'country' => $filmData['country'],
                'duration' => $filmData['duration'],
                'language' => $filmData['language'],
                'studio' => $filmData['studio'],
                'poster_image' => null,
                'backdrop_image' => null,
                'trailer_url' => $filmData['trailer_url'],
                'genre_id' => $genreIds[$filmData['genre']],
                'subgenre_id' => $subgenreIds[$genreIds[$filmData['genre']] . '::' . $filmData['subgenre_slug']],
                'age_rating' => $filmData['age_rating'],
                'description' => $filmData['description'],
                'plot_summary' => $filmData['plot_summary'],
                'tagline' => $filmData['tagline'],
                'status' => 'published',
                'featured' => $filmData['featured'],
            ]);

            foreach ($reviewAuthors as $authorIndex => $author) {
                $film->reviews()->create(
                    $this->makeReviewPayload($film, $filmData, $profile, $author->id, $author->name, $index, $authorIndex)
                );
            }
        }
    }

    private function films(): array
    {
        return [
            $this->film('Сяйво', 'The Shining', 1980, '1980-05-23', 'Stanley Kubrick', 'Stanley Kubrick, Diane Johnson', 'Jack Nicholson, Shelley Duvall, Scatman Crothers', 'США / Велика Британія', 146, 'англійська', 'Warner Bros.', 'Психологічний хорор', 'Готичний хорор', 'gotichnyi-khoror', 'R', 'Льодовий лабіринт із божевілля, самотності та спадкової темряви.', 'Письменник Джек Торренс приїздить з родиною до відрізаного від світу готелю Оверлук, де ізоляція поступово руйнує межу між реальністю та нав\'язливими видіннями.', 'У деяких місцях зло ніколи не дрімає.', 'https://www.youtube.com/watch?v=S014oGZiSdI', true),
            $this->film('Крик', 'Scream', 1996, '1996-12-20', 'Wes Craven', 'Kevin Williamson', 'Neve Campbell, Courteney Cox, David Arquette', 'США', 111, 'англійська', 'Dimension Films / Paramount', 'Слешер', 'Метахорор', 'metakhoror', 'R', 'Іронічний і кривавий слешер, який висміює правила жанру й одночасно робить їх знову страшними.', 'Серія дзвінків і нападів у Вудсборо запускає полювання на підлітків, які надто добре знають кліше хорорів і все одно не можуть їх обіграти.', 'Хтось знає правила. І грає за ними.', 'https://www.youtube.com/watch?v=AWm_mkbdpCA', false),
            $this->film('Відьма', 'The Witch', 2015, '2016-02-19', 'Robert Eggers', 'Robert Eggers', 'Anya Taylor-Joy, Ralph Ineson, Kate Dickie', 'США / Канада', 92, 'англійська', 'A24', 'Фолк-хорор', 'Містичний', 'mistychnyi', 'R', 'Похмура пуританська казка про віру, провину і зло, що росте поруч із домом.', 'Родина поселенців опиняється на краю лісу, де кожен шепіт і кожна тінь ніби знають їхні найпотаємніші страхи.', 'Темрява не приходить здалеку. Вона росте всередині.', 'https://www.youtube.com/watch?v=iQXmlf3Sefg', false),
            $this->film('Пастка', 'Get Out', 2017, '2017-02-24', 'Jordan Peele', 'Jordan Peele', 'Daniel Kaluuya, Allison Williams, Bradley Whitford', 'США', 104, 'англійська', 'Universal Pictures', 'Соціальний хорор', 'Психологічний трилер', 'psykholohichnyi-tryler', 'R', 'Соціальний жах, де кожна ввічлива усмішка приховує ще страшнішу правду.', 'Знайомство з батьками дівчини перетворюється для Кріса на витончену пастку, у якій гостинність працює не менш тривожно, ніж відверта загроза.', 'Найстрашніше тут усміхається.', 'https://www.youtube.com/watch?v=DzfpyUB60YY', false),
            $this->film('Воно приходить уночі', 'It Comes at Night', 2017, '2017-06-09', 'Trey Edward Shults', 'Trey Edward Shults', 'Joel Edgerton, Christopher Abbott, Carmen Ejogo', 'США', 91, 'англійська', 'A24', 'Надприродний хорор', 'Постапокаліптичний хорор', 'postapokaliptychnyi-khoror', 'R', 'Параноя й недовіра в замкненому просторі страшніші за будь-якого монстра.', 'Дві родини намагаються вижити в ізольованому будинку, де правила безпеки важать більше за співчуття, а кожне порушення ритуалу лякає сильніше за невідоме за дверима.', 'Ніч приходить не сама.', 'https://www.youtube.com/watch?v=6YOYHCBQn9g', false),
            $this->film('Потяг до Пусана', 'Train to Busan', 2016, '2016-07-20', 'Yeon Sang-ho', 'Park Joo-suk', 'Gong Yoo, Ma Dong-seok, Jung Yu-mi', 'Південна Корея', 118, 'корейська', 'Next Entertainment World', 'Зомбі-хорор', 'Екшен-хорор', 'ekshen-khoror', '16+', 'Напружена поїздка, де людяність доводиться рятувати разом із життям.', 'Пасажири швидкісного потяга застрягають серед блискавичної епідемії, яка перетворює вагони на арену виживання.', 'Останній шанс доїхати живим.', 'https://www.youtube.com/watch?v=pyWuHv2-Abk', false),
            $this->film('Спадковість', 'Hereditary', 2018, '2018-06-08', 'Ari Aster', 'Ari Aster', 'Toni Collette, Alex Wolff, Milly Shapiro', 'США', 127, 'англійська', 'A24', 'Надприродний хорор', 'Сімейний хорор', 'simeinyi-khoror', 'R', 'Травма, що передається як прокляття, і родина, яка не встигає зупинити розпад.', 'Після смерті бабусі родина Гремів виявляє, що її біль лише відкрив двері чомусь значно давнішому й темнішому.', 'Кожна сім\'я ховає власного демона.', 'https://www.youtube.com/watch?v=V6wWKNij_1M', false),
            $this->film('Бабадук', 'The Babadook', 2014, '2014-11-28', 'Jennifer Kent', 'Jennifer Kent', 'Essie Davis, Noah Wiseman, Daniel Henshall', 'Австралія', 94, 'англійська', 'Umbrella Entertainment', 'Психологічний хорор', 'Монстр-хорор', 'monstr-khoror', '16+', 'Монстр із дитячої книжки перетворюється на метафору горя і виснаження.', 'Самотня мати й її син стикаються з істотою, яка схожа не стільки на зовнішнього ворога, скільки на форму непрожитої втрати.', 'Не можна позбутися того, чого не прожив.', 'https://www.youtube.com/watch?v=k5WQZzDRVtw', false),
            $this->film('Закляття', 'The Conjuring', 2013, '2013-07-19', 'James Wan', 'Chad Hayes, Carey W. Hayes', 'Vera Farmiga, Patrick Wilson, Lili Taylor', 'США', 112, 'англійська', 'Warner Bros. / New Line Cinema', 'Надприродний хорор', 'Будинок із привидами', 'budynok-z-pryvydamy', 'R', 'Класичний хорор про будинок із привидами, який працює на ритмі, просторовій напрузі й точній режисурі жаху.', 'Дослідники паранормального Ед і Лоррейн Воррени допомагають родині, чий будинок стає осередком зловісної присутності.', 'Страх живе за стіною.', 'https://www.youtube.com/watch?v=k10ETZ41q5o', false),
            $this->film('Кендімен', 'Candyman', 1992, '1992-10-16', 'Bernard Rose', 'Bernard Rose', 'Virginia Madsen, Tony Todd, Xander Berkeley', 'США', 99, 'англійська', 'TriStar Pictures', 'Міський хорор', 'Легенда', 'lehenda', 'R', 'Міська легенда, у якій романтична готика й соціальна тривога сплітаються в один кошмар.', 'Аспірантка досліджує історію Кендімена і поступово стирає межу між академічним інтересом та прокляттям, що відповідає на вимову свого імені.', 'Скажи його ім\'я п\'ять разів.', 'https://www.youtube.com/watch?v=AFjb447gMIM', false),
            $this->film('Впусти мене', 'Let the Right One In', 2008, '2008-10-24', 'Tomas Alfredson', 'John Ajvide Lindqvist', 'Kare Hedebrant, Lina Leandersson, Per Ragnar', 'Швеція', 114, 'шведська', 'Sandrew Metronome', 'Фолк-хорор', 'Вампірська драма', 'vampirska-drama', '16+', 'Ніжна й жорстока історія самотності, де холодний сніг приховує вампірську близькість.', 'Хлопчик-ізгой знайомиться з дивною дівчинкою, яка приходить лише вночі й приносить із собою крихке відчуття тепла та смертельну небезпеку.', 'Любов теж може кусати.', 'https://www.youtube.com/watch?v=ICp4g9p_rgo', false),
            $this->film('28 днів потому', '28 Days Later', 2002, '2002-11-01', 'Danny Boyle', 'Alex Garland', 'Cillian Murphy, Naomie Harris, Brendan Gleeson', 'Велика Британія', 113, 'англійська', 'Fox Searchlight', 'Зомбі-хорор', 'Постапокаліпсис', 'postapokalipsis', 'R', 'Порожній Лондон і заражена лють створюють один із найвпливовіших постапокаліптичних хорорів століття.', 'Після пробудження в спорожнілій лікарні Джим виявляє, що суспільство впало за лічені тижні через вірус неконтрольованої агресії.', 'Світ скінчився дуже швидко.', 'https://www.youtube.com/watch?v=HEkJAaGHpE8', false),
            $this->film('Суспірія', 'Suspiria', 2018, '2018-11-02', 'Luca Guadagnino', 'David Kajganich', 'Dakota Johnson, Tilda Swinton, Mia Goth', 'Італія / США', 152, 'англійська', 'Amazon Studios', 'Надприродний хорор', 'Відьомський хорор', 'vidomskyi-khoror', 'R', 'Гіпнотичний ритуал із тілесним жахом, танцем і політичною напругою.', 'Юна танцівниця приїздить до Берліна в знамениту школу, де мистецтво виявляється маскою для значно давнішого й темнішого культу.', 'Кожен рух має свою ціну.', 'https://www.youtube.com/watch?v=BY6QKRl56Ok', false),
            $this->film('Поговори зі мною', 'Talk to Me', 2022, '2023-07-28', 'Danny Philippou, Michael Philippou', 'Danny Philippou, Bill Hinzman', 'Sophie Wilde, Alexandra Jensen, Joe Bird', 'Австралія', 95, 'англійська', 'A24', 'Надприродний хорор', 'Підлітковий окультний хорор', 'pidlitkovyi-okultnyi-khoror', 'R', 'Одержимість тут поширюється так само швидко, як відео в стрічці, але б\'є значно глибше.', 'Компанія друзів перетворює контакт із духами на гру, поки ритуал не починає руйнувати межу між розвагою і втратою контролю.', 'Коли страх стає розвагою, ціна зростає.', 'https://www.youtube.com/watch?v=aLAKJu9aJys', false),
            $this->film('Воно слідує за тобою', 'It Follows', 2014, '2015-03-27', 'David Robert Mitchell', 'David Robert Mitchell', 'Maika Monroe, Keir Gilchrist, Olivia Luccardi', 'США', 100, 'англійська', 'RADiUS-TWC', 'Надприродний хорор', 'Прокляття', 'prokliattia', 'R', 'Повільна хода невидимого переслідувача робить звичні простори нестерпно небезпечними.', 'Після дивного побачення дівчина дізнається, що стала мішенню сутності, яка невпинно наближається в людській подобі.', 'Воно не біжить. Воно просто йде.', 'https://www.youtube.com/watch?v=HkZYbOH0ujw', false),
            $this->film('Спуск', 'The Descent', 2005, '2006-08-04', 'Neil Marshall', 'Neil Marshall', 'Shauna Macdonald, Natalie Mendoza, Alex Reid', 'Велика Британія', 99, 'англійська', 'Lionsgate', 'Монстр-хорор', 'Клаустрофобічне виживання', 'klaustrofobichnyi-survival', 'R', 'Печери стискаються навколо героїнь так само невблаганно, як їхній внутрішній біль.', 'Група подруг вирушає в експедицію до печер і потрапляє в замкнений простір, де темрява приховує не лише травму, а й живих хижаків.', 'Унизу завжди тісніше, ніж здається.', 'https://www.youtube.com/watch?v=CSYg7Z1KS_I', false),
            $this->film('Репортаж', '[REC]', 2007, '2007-11-23', 'Jaume Balaguero, Paco Plaza', 'Jaume Balaguero, Luiso Berdejo, Paco Plaza', 'Manuela Velasco, Ferran Terraza, Jorge-Yamam Serrano', 'Іспанія', 78, 'іспанська', 'Filmax', 'Зомбі-хорор', 'Псевдодокументальний хорор', 'found-footage', '18+', 'Одна ніч у багатоквартирному будинку перетворюється на безперервну паніку, зняту зсередини хаосу.', 'Телевізійна команда їде на звичайний виїзд із пожежниками, але опиняється всередині карантинного кошмару, який не випускає жодного мешканця.', 'Камера не вміє відвертатися.', 'https://www.youtube.com/watch?v=TGJmK-Tm_6k', false),
            $this->film('Тихе місце', 'A Quiet Place', 2018, '2018-04-06', 'John Krasinski', 'Bryan Woods, Scott Beck, John Krasinski', 'Emily Blunt, John Krasinski, Millicent Simmonds', 'США', 90, 'англійська', 'Paramount Pictures', 'Надприродний хорор', 'Постапокаліптичне виживання', 'postapokaliptychnyi-survival', 'PG-13', 'Страх тут приходить разом із тишею, яка стає не стилем, а умовою існування.', 'Родина виживає у світі, де монстри полюють на звук, а кожен побутовий жест може коштувати життя.', 'Найгучніше тут звучить мовчання.', 'https://www.youtube.com/watch?v=WR7cc5t7tv8', false),
            $this->film('Сонцестояння', 'Midsommar', 2019, '2019-07-03', 'Ari Aster', 'Ari Aster', 'Florence Pugh, Jack Reynor, Will Poulter', 'США / Швеція', 147, 'англійська', 'A24', 'Фолк-хорор', 'Денний кошмар', 'dennyi-koshmar', 'R', 'Світлий день тут страшніший за темряву, бо ритуал ніколи не ховається в тіні.', 'Компанія американських студентів приїздить на шведське свято літнього сонцестояння й опиняється всередині колективного кошмару, прикрашеного квітами.', 'Тут усе видно занадто добре.', 'https://www.youtube.com/watch?v=1Vnghdsjmd0', false),
            $this->film('Дзвінок', 'The Ring', 2002, '2002-10-18', 'Gore Verbinski', 'Ehren Kruger', 'Naomi Watts, Martin Henderson, David Dorfman', 'США', 115, 'англійська', 'DreamWorks Pictures', 'Надприродний хорор', 'Прокляте відео', 'prokliate-video', 'PG-13', 'Холодне міське прокляття, яке використовує побутові медіа як джерело космічного жаху.', 'Журналістка розслідує моторошну відеокасету, перегляд якої запускає семиденний відлік до смерті.', 'Після перегляду часу майже не лишається.', 'https://www.youtube.com/watch?v=yzR2GY-ew8I', false),
            $this->film('Чужий', 'Alien', 1979, '1979-05-25', 'Ridley Scott', 'Dan O\'Bannon, Ronald Shusett', 'Sigourney Weaver, Tom Skerritt, John Hurt', 'США / Велика Британія', 117, 'англійська', '20th Century Fox', 'Космічний хорор', 'Тілесний жах', 'body-horror', 'R', 'Космос робить страх безмовним і порожнім, а кожен коридор корабля - пасткою.', 'Екіпаж торгового судна отримує сигнал лиха й випадково привозить на борт ідеального хижака.', 'У космосі твій крик ніхто не почує.', 'https://www.youtube.com/watch?v=jQ5lPt9edzQ', false),
            $this->film('Щось', 'The Thing', 1982, '1982-06-25', 'John Carpenter', 'Bill Lancaster', 'Kurt Russell, Keith David, Wilford Brimley', 'США', 109, 'англійська', 'Universal Pictures', 'Надприродний хорор', 'Параноя і тілесний жах', 'paranoia-body-horror', 'R', 'Антарктична ізоляція й недовіра створюють один із найкращих хорорів про зараження та розпад команди.', 'Група дослідників на полярній станції стикається з істотою, яка здатна копіювати будь-кого, стираючи саму ідею безпеки.', 'Найстрашніше - не знати, хто поруч.', 'https://www.youtube.com/watch?v=5ftmr17M-a4', false),
            $this->film('Ніч живих мерців', 'Night of the Living Dead', 1968, '1968-10-04', 'George A. Romero', 'George A. Romero, John A. Russo', 'Duane Jones, Judith O\'Dea, Karl Hardman', 'США', 96, 'англійська', 'Image Ten', 'Зомбі-хорор', 'Облога', 'obloha', '16+', 'Класичний хорор на виживання, у якому паніка за стінами будинку не менш небезпечна, ніж ті, хто вже стоїть за вікнами.', 'Кілька незнайомців барикадуються у фермерському будинку, поки навколо повільно збираються мерці, а всередині руйнується довіра.', 'Кінець світу починається дуже буденно.', 'https://www.youtube.com/watch?v=H91BxkBXttE', false),
            $this->film('Прокляття', 'The Grudge', 2004, '2004-10-22', 'Takashi Shimizu', 'Stephen Susco', 'Sarah Michelle Gellar, Jason Behr, Clea DuVall', 'США / Японія', 91, 'англійська', 'Sony Pictures', 'Надприродний хорор', 'Проклятий дім', 'prokliatyi-dim', 'PG-13', 'Побутовий простір тут заражений горем так глибоко, що сам факт входу вже запускає кошмар.', 'Американка в Токіо стикається з прокляттям будинку, яке переходить від людини до людини, руйнуючи спроби втечі.', 'Деякі будинки не відпускають.', 'https://www.youtube.com/watch?v=4uLJXIQ82nM', false),
        ];
    }

    private function film(
        string $title,
        string $originalTitle,
        int $year,
        string $releaseDate,
        string $director,
        string $writers,
        string $castMembers,
        string $country,
        int $duration,
        string $language,
        string $studio,
        string $genre,
        string $subgenreName,
        string $subgenreSlug,
        string $ageRating,
        string $description,
        string $plotSummary,
        string $tagline,
        string $trailerUrl,
        bool $featured
    ): array {
        return [
            'title' => $title,
            'original_title' => $originalTitle,
            'year' => $year,
            'release_date' => $releaseDate,
            'director' => $this->localizePeople($director),
            'writers' => $this->localizePeople($writers),
            'cast_members' => $this->localizePeople($castMembers),
            'country' => $country,
            'duration' => $duration,
            'language' => $language,
            'studio' => $this->localizeStudios($studio),
            'genre' => $genre,
            'subgenre_name' => $subgenreName,
            'subgenre_slug' => $subgenreSlug,
            'age_rating' => $ageRating,
            'description' => $description,
            'plot_summary' => $plotSummary,
            'tagline' => $tagline,
            'trailer_url' => $trailerUrl,
            'featured' => $featured,
        ];
    }

    private function buildScoreProfile(array $filmData, int $filmIndex): array
    {
        $baseSeries = [6.4, 6.9, 7.3, 7.8, 8.2, 8.7, 9.1];
        $base = $baseSeries[$filmIndex % count($baseSeries)];
        $genre = mb_strtolower($filmData['genre']);
        $subgenre = mb_strtolower($filmData['subgenre_name']);
        $studio = mb_strtolower($filmData['studio']);

        $atmosphere = $base + (str_contains($genre, 'психолог') || str_contains($genre, 'фолк') ? 0.9 : 0.3);
        $visuals = $base + (str_contains($studio, 'a24') || str_contains($subgenre, 'body') || str_contains($subgenre, 'містич') ? 0.8 : 0.2);
        $acting = $base + (str_contains($subgenre, 'драма') || str_contains($genre, 'соці') ? 0.6 : 0.1);
        $scares = $base + (str_contains($genre, 'слешер') || str_contains($genre, 'зомбі') || str_contains($subgenre, 'будинок') ? 0.7 : -0.1);
        $story = $base + (str_contains($genre, 'соці') || str_contains($genre, 'психолог') ? 0.7 : 0.2);
        $originality = $base + (str_contains($genre, 'фолк') || str_contains($subgenre, 'мета') || str_contains($subgenre, 'body') ? 0.7 : 0.1);

        return [
            'rating_atmosphere' => $this->clampScore($atmosphere),
            'rating_visuals' => $this->clampScore($visuals),
            'rating_acting' => $this->clampScore($acting),
            'rating_scares' => $this->clampScore($scares),
            'rating_story' => $this->clampScore($story),
            'rating_originality' => $this->clampScore($originality),
        ];
    }

    private function makeReviewPayload(
        Film $film,
        array $filmData,
        array $profile,
        int $userId,
        string $authorName,
        int $filmIndex,
        int $authorIndex
    ): array {
        $personas = [
            [
                'overall' => 0.1,
                'rating_atmosphere' => 0.3,
                'rating_visuals' => 0.2,
                'rating_acting' => 0.1,
                'rating_scares' => -0.1,
                'rating_story' => 0.2,
                'rating_originality' => 0.1,
                'tone' => 'Найкраще тут працює не окремий ефект, а контроль напруги: фільм не поспішає і завдяки цьому стає ще більш тривожним.',
                'verdict' => 'Стримано, влучно і з сильним жанровим нервом.',
            ],
            [
                'overall' => 0.2,
                'rating_atmosphere' => 0.5,
                'rating_visuals' => 0.3,
                'rating_acting' => 0.0,
                'rating_scares' => 0.1,
                'rating_story' => 0.2,
                'rating_originality' => 0.2,
                'tone' => 'Мене зачепило, як уважно стрічка працює з простором, тишею та дрібними тривожними деталями, які залишаються в голові надовго.',
                'verdict' => 'Саме той хорор, який працює на післясмак.',
            ],
            [
                'overall' => -0.1,
                'rating_atmosphere' => 0.1,
                'rating_visuals' => 0.0,
                'rating_acting' => 0.5,
                'rating_scares' => -0.2,
                'rating_story' => 0.3,
                'rating_originality' => 0.0,
                'tone' => 'Особливо добре відчувається акторська робота: без неї багато сцен були б просто ефектними, а не справді болючими чи напруженими.',
                'verdict' => 'Тримається не лише на ідеї, а й на живих людях у кадрі.',
            ],
            [
                'overall' => 0.0,
                'rating_atmosphere' => 0.1,
                'rating_visuals' => 0.1,
                'rating_acting' => -0.1,
                'rating_scares' => 0.6,
                'rating_story' => -0.1,
                'rating_originality' => 0.2,
                'tone' => 'Як жанровий досвід це працює дуже впевнено: фільм добре знає, коли тиснути на нерв, а коли залишити глядача сам на сам із очікуванням.',
                'verdict' => 'Напруга тримає міцно і майже не відпускає.',
            ],
        ];

        $persona = $personas[$authorIndex % count($personas)];
        $variation = (($filmIndex + 1) * ($authorIndex + 2)) % 3 / 10;

        $criteria = collect($profile)->mapWithKeys(function (float $value, string $field) use ($persona, $variation, $authorIndex) {
            $direction = $authorIndex % 2 === 0 ? 1 : -1;

            return [$field => $this->clampScore($value + $persona[$field] + ($variation * $direction))];
        })->all();

        $overall = round(collect($criteria)->avg() + $persona['overall'], 1);

        return [
            'user_id' => $userId,
            'author_name' => $authorName,
            'rating' => $this->clampScore($overall),
            ...$criteria,
            'content' => $this->makeReviewText($film, $filmData, $authorName, $persona['tone'], $filmIndex),
            'verdict' => $persona['verdict'],
            'contains_spoilers' => $authorIndex === 3 && $filmIndex % 5 === 0,
            'status' => 'published',
        ];
    }

    private function makeReviewText(Film $film, array $filmData, string $authorName, string $tone, int $filmIndex): string
    {
        $openings = [
            "Після перегляду {$film->title} найсильніше запам'ятовується не фабула сама по собі, а спосіб, у який стрічка вибудовує напругу від сцени до сцени.",
            "Для мене {$film->title} спрацював як дуже точний жанровий твір: він не намагається подобатися всім, зате добре розуміє свій ритм і свої акценти.",
            "У {$film->title} особливо відчутно, як форма підтримує зміст: камера, звук і монтаж майже постійно працюють на загальний емоційний тиск.",
            "Якщо дивитися {$film->title} уважно, помітно, що цей фільм значно багатший за набір ефектних моментів і тримається на послідовній внутрішній логіці.",
        ];

        $closings = [
            "У результаті це не просто ще один {$filmData['genre']}, а стрічка, до якої хочеться повертатися в розмові навіть після того, як гострий ефект переляку минає.",
            'Саме тому фільм працює не лише на рівні миттєвої реакції, а й як доволі цілісне висловлювання всередині жанру.',
            'Через це рецензія на нього неминуче виходить довшою за звичайний коментар: тут справді є що розбирати по шарах.',
            'Найприємніше, що фільм не розсипається після фіналу й залишає простір для переосмислення, а це для хорору важить дуже багато.',
        ];

        return $openings[$filmIndex % count($openings)] . ' ' .
            $tone . ' ' .
            "{$authorName} також відзначає, що режисура не розмінюється на випадкові ефекти: кожен образ, кожна пауза і кожне зміщення тону мають своє місце в загальному малюнку страху. " .
            "Окремо добре працює й піджанровий відтінок - {$filmData['subgenre_name']} тут не для формальності, а як точне продовження тону, ритму й напруги всієї стрічки. " .
            $closings[$filmIndex % count($closings)];
    }

    private function clampScore(float $value): float
    {
        return round(max(5.4, min(9.9, $value)), 1);
    }

    private function localizePeople(string $value): string
    {
        $dictionary = [
            'Alexandra Jensen' => 'Александра Єнсен',
            'Alex Garland' => 'Алекс Ґарленд',
            'Alex Reid' => 'Алекс Рід',
            'Alex Wolff' => 'Алекс Вулфф',
            'Allison Williams' => 'Еллісон Вільямс',
            'Anya Taylor-Joy' => 'Аня Тейлор-Джой',
            'Ari Aster' => 'Арі Астер',
            'Bernard Rose' => 'Бернард Роуз',
            'Bill Hinzman' => 'Білл Гінцман',
            'Bill Lancaster' => 'Білл Ланкастер',
            'Bradley Whitford' => 'Бредлі Вітфорд',
            'Brendan Gleeson' => 'Брендан Ґлісон',
            'Bryan Woods' => 'Браян Вудс',
            'Carey W. Hayes' => 'Кері В. Гейз',
            'Carmen Ejogo' => 'Кармен Еджого',
            'Chad Hayes' => 'Чед Гейз',
            'Christopher Abbott' => 'Крістофер Ебботт',
            'Cillian Murphy' => 'Кілліан Мерфі',
            'Clea DuVall' => 'Кліа Дюваль',
            'Courteney Cox' => 'Кортні Кокс',
            'Dakota Johnson' => 'Дакота Джонсон',
            'Daniel Henshall' => 'Деніел Геншолл',
            'Daniel Kaluuya' => 'Деніел Калуя',
            'Danny Boyle' => 'Денні Бойл',
            'Danny Philippou' => 'Денні Філіппу',
            'Dan O\'Bannon' => 'Ден О\'Беннон',
            'David Arquette' => 'Девід Аркетт',
            'David Dorfman' => 'Девід Дорфман',
            'David Kajganich' => 'Девід Кайґаніч',
            'David Robert Mitchell' => 'Девід Роберт Мітчелл',
            'Diane Johnson' => 'Даян Джонсон',
            'Duane Jones' => 'Двейн Джонс',
            'Ehren Kruger' => 'Ерен Крюґер',
            'Emily Blunt' => 'Емілі Блант',
            'Essie Davis' => 'Ессі Девіс',
            'Ferran Terraza' => 'Ферран Терраса',
            'Florence Pugh' => 'Флоренс Пʼю',
            'George A. Romero' => 'Джордж А. Ромеро',
            'Gong Yoo' => 'Кон Ю',
            'Gore Verbinski' => 'Ґор Вербінскі',
            'Jack Nicholson' => 'Джек Ніколсон',
            'Jack Reynor' => 'Джек Рейнор',
            'James Wan' => 'Джеймс Ван',
            'Jason Behr' => 'Джейсон Бер',
            'Jaume Balaguero' => 'Жауме Балаґеро',
            'Jennifer Kent' => 'Дженніфер Кент',
            'Joe Bird' => 'Джо Берд',
            'Joel Edgerton' => 'Джоел Едґертон',
            'John A. Russo' => 'Джон А. Руссо',
            'John Ajvide Lindqvist' => 'Юн Айвіде Ліндквіст',
            'John Carpenter' => 'Джон Карпентер',
            'John Hurt' => 'Джон Герт',
            'John Krasinski' => 'Джон Красінскі',
            'Jordan Peele' => 'Джордан Піл',
            'Jorge-Yamam Serrano' => 'Хорхе-Ямам Серрано',
            'Judith O\'Dea' => 'Джудіт ОʼДіа',
            'Jung Yu-mi' => 'Чон Ю-мі',
            'Kare Hedebrant' => 'Коре Гедебрант',
            'Karl Hardman' => 'Карл Гардман',
            'Kate Dickie' => 'Кейт Дікі',
            'Keir Gilchrist' => 'Кір Ґілкріст',
            'Keith David' => 'Кіт Девід',
            'Kevin Williamson' => 'Кевін Вільямсон',
            'Kurt Russell' => 'Курт Рассел',
            'Lili Taylor' => 'Лілі Тейлор',
            'Lina Leandersson' => 'Ліна Леандерссон',
            'Luca Guadagnino' => 'Лука Ґуаданьїно',
            'Luiso Berdejo' => 'Луїсо Бердехо',
            'Ma Dong-seok' => 'Ма Дон-сок',
            'Maika Monroe' => 'Майка Монро',
            'Manuela Velasco' => 'Мануела Веласко',
            'Martin Henderson' => 'Мартін Гендерсон',
            'Mia Goth' => 'Міа Ґот',
            'Michael Philippou' => 'Майкл Філіппу',
            'Millicent Simmonds' => 'Міллісент Сіммондс',
            'Milly Shapiro' => 'Міллі Шапіро',
            'Naomie Harris' => 'Наомі Гарріс',
            'Naomi Watts' => 'Наомі Воттс',
            'Natalie Mendoza' => 'Наталі Мендоса',
            'Neil Marshall' => 'Ніл Маршалл',
            'Neve Campbell' => 'Нів Кемпбелл',
            'Noah Wiseman' => 'Ноа Вайзман',
            'Olivia Luccardi' => 'Олівія Луккарді',
            'Paco Plaza' => 'Пако Пласа',
            'Park Joo-suk' => 'Пак Чу-сок',
            'Patrick Wilson' => 'Патрік Вілсон',
            'Per Ragnar' => 'Пер Рагнар',
            'Ralph Ineson' => 'Рейф Айнесон',
            'Ridley Scott' => 'Рідлі Скотт',
            'Robert Eggers' => 'Роберт Еґґерс',
            'Ronald Shusett' => 'Рональд Шусетт',
            'Sarah Michelle Gellar' => 'Сара Мішель Ґеллар',
            'Scatman Crothers' => 'Скетмен Кроверс',
            'Scott Beck' => 'Скотт Бек',
            'Shauna Macdonald' => 'Шона Макдональд',
            'Shelley Duvall' => 'Шеллі Дювалл',
            'Sigourney Weaver' => 'Сіґурні Вівер',
            'Sophie Wilde' => 'Софі Вайлд',
            'Stanley Kubrick' => 'Стенлі Кубрик',
            'Stephen Susco' => 'Стівен Саско',
            'Takashi Shimizu' => 'Такаші Шімізу',
            'Tilda Swinton' => 'Тільда Свінтон',
            'Tomas Alfredson' => 'Томас Альфредсон',
            'Tom Skerritt' => 'Том Скеррітт',
            'Toni Collette' => 'Тоні Коллетт',
            'Tony Todd' => 'Тоні Тодд',
            'Trey Edward Shults' => 'Трей Едвард Шултс',
            'Vera Farmiga' => 'Віра Фарміґа',
            'Virginia Madsen' => 'Вірджинія Медсен',
            'Wes Craven' => 'Вес Крейвен',
            'Wilford Brimley' => 'Вілфорд Брімлі',
            'Will Poulter' => 'Вілл Поултер',
            'Xander Berkeley' => 'Зандер Берклі',
            'Yeon Sang-ho' => 'Йон Сан-хо',
        ];

        return collect(explode(',', $value))
            ->map(fn (string $part) => trim($part))
            ->filter()
            ->map(fn (string $part) => $dictionary[$part] ?? $part)
            ->implode(', ');
    }

    private function localizeStudios(string $value): string
    {
        $dictionary = [
            'A24' => 'A24',
            'Blumhouse Productions' => 'Блумгаус Продакшнс',
            'Castle Rock Entertainment' => 'Касл Рок Ентертейнмент',
            'Columbia Pictures' => 'Коламбія Пікчерз',
            'Dimension Films / Paramount' => 'Діменшн Філмс / Парамаунт',
            'Warner Bros.' => 'Ворнер Бразерс',
            'Warner Bros. / New Line Cinema' => 'Ворнер Бразерс / Нью Лайн Сінема',
            'Universal Pictures' => 'Юніверсал Пікчерз',
            'Sony Pictures' => 'Соні Пікчерз',
            'TriStar Pictures' => 'Трайстар Пікчерз',
            'Paramount Pictures' => 'Парамаунт Пікчерз',
            'Miramax' => 'Мірамакс',
            'Lionsgate' => 'Лайонсгейт',
            'Metro-Goldwyn-Mayer' => 'Метро-Голдвін-Маєр',
            'Next Entertainment World' => 'Некст Ентертейнмент Ворлд',
            'Sandrew Metronome' => 'Сандрю Метроноум',
            'Umbrella Entertainment' => 'Амбрелла Ентертейнмент',
            'DreamWorks Pictures' => 'ДрімВоркс Пікчерз',
            '20th Century Fox' => '20th Century Fox',
        ];

        return $dictionary[$value] ?? $value;
    }

}
