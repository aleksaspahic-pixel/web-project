import { getMovieById, getScreeningsByMovie } from '../services/MovieService.js';
import { get } from '../services/BaseService.js';

const artwork = [
    ['dune', 'DUNE3.jpg', 'DUNE.jpg'],
    ['avengers', 'Avengers.jpeg', 'AvengersBanner.jpeg'],
    ['hunger games', 'HungerGames.jpg', 'HungerGames.jpg'],
    ['cat in the hat', 'CatinTheHat.jpg', 'CatIntthehat.jpg'],
    ['hail mary', 'hailMary.jpg', 'HailMary.jpg'],
    ['rocky', 'Rocky.jpg', 'Rocky.png'],
    ['animal farm', 'AnimalFarm.jpg', 'Animals.png'],
    ['spider-man', 'Spiderman.jpg', 'Spiderman.png']
];

function requireElement(parent, selector) {
    const element = parent.querySelector(selector);
    if (!element) throw new Error('Movie detail element not found: ' + selector);
    return element;
}

function timeOf(screening) {
    const time = String(screening.Start_time || '');
    return time.match(/(?:T| )(\d{2}:\d{2})/)?.[1] || time.slice(0, 5);
}

async function getMovieYear(movie) {
    if (movie.Year) {
        return movie.Year;
    }

    try {
        const results = await get(
            'external/search?title=' +
            encodeURIComponent(movie.Title)
        );

        const normalize = title =>
            title.toLowerCase().replace(/[^\p{L}\p{N}]/gu, '');

        const matches = (results.Search || []).filter(
            result =>
                normalize(result.Title) ===
                normalize(movie.Title)
        );

        const years = [...new Set(
            matches
                .map(result => result.Year)
                .filter(year => /^\d{4}$/.test(year))
        )];

        return years.length === 1 ? years[0] : '—';

    } catch (error) {
        return '—';
    }
}

export async function loadMovieDetails(root, movieId) {
    if (!/^\d+$/.test(String(movieId)) || Number(movieId) < 1) {
        throw new Error('Please choose a movie from the homepage.');
    }

    // Capture the elements from the original movie-detail view before fetching.
    // Only text, image sources, links and button state change; every class stays intact.
    const banner = requireElement(root, 'img[alt="Base"]');
    const poster = requireElement(root, 'img[alt="Overlay"]');
    const title = requireElement(root, 'p.pl-110');
    const synopsis = requireElement(root, 'p.text-slate-300');
    const dateRow = requireElement(root, '.mt-70.ml-300');
    const timeRow = requireElement(root, '.mt-110.ml-300');
    const price = requireElement(root, '.mt-135 h1');
    const buyLink = requireElement(root, 'a[href="#/SeatSelection"]');
    const buyButton = requireElement(buyLink, 'button');
    const meta = requireElement(root, '.grid.grid-cols-2.ml-5').querySelectorAll('p');
    if (meta.length < 3) throw new Error('Movie detail metadata not found.');
    const dateTemplate = requireElement(dateRow, 'button').cloneNode(true);
    const timeTemplate = requireElement(timeRow, 'button').cloneNode(true);

    buyButton.disabled = true;
    buyLink.removeAttribute('href');

    const [movie, screenings] = await Promise.all([
        getMovieById(Number(movieId)),
        getScreeningsByMovie(Number(movieId))
    ]);

    const art = artwork.find(([name]) => movie.Title.toLowerCase().includes(name));
    banner.src = art
        ? './static assets/Baneri/' + art[2]
        : './static assets/IMGNotFound.jpg';
    poster.src = './static assets/' + (art?.[1] || 'IMGNotFound.jpg');
    title.textContent = movie.Title;
    synopsis.textContent = movie.Description || '';
    // Movies currently has no release-year column: do not display a fabricated year.
    meta[0].textContent = 'Released: ...';

    getMovieYear(movie).then(year => {
        meta[0].textContent = 'Released: ' + year;
    });

    meta[1].textContent = 'Duration: ' + movie.Duration + ' min';

    meta[2].textContent = 'Genre: ' + movie.Genre;

    const groups = new Map();
    for (const screening of screenings) {
        const date = String(screening.Projection_Date).slice(0, 10);
        if (!groups.has(date)) groups.set(date, []);
        groups.get(date).push(screening);
    }

    dateRow.replaceChildren();
    timeRow.replaceChildren();
    if (!groups.size) {
        dateRow.textContent = 'No screenings scheduled';
        price.textContent = '—';
        buyButton.textContent = 'Unavailable';
        return;
    }

    function selectScreening(screening, button) {
        for (const candidate of timeRow.querySelectorAll('button')) {
            const selected = candidate === button;

            candidate.setAttribute('aria-pressed', String(selected));
            candidate.style.backgroundColor = selected
                ? 'var(--color-red-500, #ef4444)'
                : '';
            candidate.textContent = candidate.dataset.time;
        }
        const amount = Number(screening.price);
        price.textContent = Number.isFinite(amount) ? amount.toFixed(2) + ' KM' : '—';
        buyLink.href = '#/SeatSelection?screening=' + encodeURIComponent(screening.ScreeningsID);
        buyButton.disabled = false;
        buyButton.textContent = 'Buy ticket';
    }

    function selectDate(date, dateButton) {
        for (const candidate of dateRow.querySelectorAll('button')) {
            const selected = candidate === dateButton;

            candidate.setAttribute('aria-pressed', String(selected));
            candidate.style.backgroundColor = selected
                ? 'var(--color-red-500, #ef4444)'
                : '';
        }
        timeRow.replaceChildren();
        const list = [...groups.get(date)].sort((a,b) => timeOf(a).localeCompare(timeOf(b)));
        for (const screening of list) {
            const button = timeTemplate.cloneNode(true);
            button.type = 'button';
            button.dataset.time = timeOf(screening);
            button.textContent = button.dataset.time;
            button.title = 'Auditorium ' + screening.AuditoriumsID;
            button.addEventListener('click', () => selectScreening(screening, button));
            timeRow.append(button);
        }
        const first = timeRow.querySelector('button');
        if (first) selectScreening(list[0], first);
    }

    for (const date of [...groups.keys()].sort()) {
        const button = dateTemplate.cloneNode(true);
        const parsed = new Date(date + 'T12:00:00Z');
        const valid = !Number.isNaN(parsed.getTime());
        const dayMonth = valid
            ? new Intl.DateTimeFormat('en-GB', { day: 'numeric', month: 'short', timeZone: 'UTC' }).format(parsed)
            : date;
        const weekday = valid
            ? new Intl.DateTimeFormat('en-GB', { weekday: 'short', timeZone: 'UTC' }).format(parsed)
            : '';
        button.type = 'button';
        button.replaceChildren(document.createTextNode(dayMonth + ' '), document.createElement('br'), document.createTextNode(weekday));
        button.addEventListener('click', () => selectDate(date, button));
        dateRow.append(button);
    }
    dateRow.querySelector('button').click();
}
