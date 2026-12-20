import { get, post } from '../services/BaseService.js';
import { currentUser } from '../services/AuthService.js';

const placeholder = './static assets/IMGNotFound.jpg';

function manager() {
    const user = currentUser();

    return Boolean(
        user?.StaffID &&
        user.Job_Title === 'Manager'
    );
}

function findField(form, labelText) {
    const label = [...form.querySelectorAll('label')].find(
        item => item.textContent.trim() === labelText
    );

    const field = label?.parentElement.querySelector(
        'input, textarea, select'
    );

    if (!field) {
        throw new Error(
            'AddMovie field not found: ' + labelText
        );
    }

    return field;
}

function imageUrl(value) {
    try {
        const source = new URL(value);

        if (source.protocol === 'https:') {
            return source.href;
        }
    } catch {}

    return placeholder;
}

export async function loadAdminMovie(root) {

    if (!manager()) {
        alert('Only managers can add movies.');

        location.hash = currentUser()
            ? '/'
            : '/LogIn';

        return;
    }

    const form = root.querySelector('form');

    if (!form) {
        throw new Error('AddMovie form not found.');
    }

    const title = findField(form, 'Title');
    const year = findField(form, 'Year');
    const summary = findField(form, 'Summary');
    const duration = findField(form, 'Duration');
    const genre = findField(form, 'Genres');
    const date = findField(form, 'Dates');
    const time = findField(form, 'Times');
    const price = findField(form, 'Price');

    const images = form.querySelectorAll('img');
    const submit = form.querySelector('button');

    if (!submit) {
        throw new Error('AddMovie submit button not found.');
    }

    title.required = true;
    title.placeholder = 'Movie title or IMDb ID (press Enter)';
    title.autocomplete = 'off';

    submit.type = 'submit';

    for (const field of [year, summary, duration, genre]) {
        field.readOnly = true;
    }

    // Add the auditorium field without changing existing styles.

    const auditoriumLabel = document.createElement('label');

    auditoriumLabel.className = price.parentElement
        .querySelector('label').className;

    auditoriumLabel.htmlFor = 'screening-auditorium';
    auditoriumLabel.textContent = 'Auditorium';

    const auditorium = document.createElement('select');

    auditorium.id = 'screening-auditorium';
    auditorium.required = true;

    // Reuse the exact classes from the Price input.
    auditorium.className = price.className;

    const initial = document.createElement('option');

    initial.value = '';
    initial.textContent = 'Choose auditorium';
    initial.disabled = true;
    initial.selected = true;

    auditorium.append(initial);

    price.parentElement.append(
        auditoriumLabel,
        document.createElement('br'),
        auditorium,
        document.createElement('br'),
        document.createElement('br')
    );

    date.type = 'date';
    date.required = true;

    time.type = 'time';
    time.required = true;

    price.type = 'number';
    price.min = '0';
    price.max = '99999999.99';
    price.step = '0.01';
    price.required = true;

    // Load auditoriums and cinemas from MySQL.

    submit.disabled = true;

    const [auditoriums, cinemas] = await Promise.all([
        get('auditoriums'),
        get('cinemas')
    ]);

    if (
        !Array.isArray(auditoriums) ||
        !Array.isArray(cinemas)
    ) {
        throw new Error('Could not load the auditoriums.');
    }

    const cinemaNames = new Map(
        cinemas.map(cinema => [
            Number(cinema.CinemasID),
            cinema.city
        ])
    );

    const sortedAuditoriums = [...auditoriums].sort(
        (a, b) =>
            Number(a.CinemasID) - Number(b.CinemasID) ||
            Number(a.Auditorium_No) - Number(b.Auditorium_No)
    );

    for (const item of sortedAuditoriums) {
        const option = document.createElement('option');

        option.value = String(item.AuditoriumsID);

        option.textContent =
            (
                cinemaNames.get(Number(item.CinemasID)) ||
                'Cinema ' + item.CinemasID
            ) +
            ' — Auditorium ' +
            item.Auditorium_No;

        auditorium.append(option);
    }

    if (!auditoriums.length) {
        throw new Error(
            'No auditoriums are available for scheduling.'
        );
    }

    submit.disabled = false;

    let movie = null;
    let revision = 0;
    let busy = false;

    let suggestions = new Map();

    const datalist = document.createElement('datalist');

    datalist.id = 'omdb-movie-suggestions';

    title.setAttribute('list', datalist.id);

    form.append(datalist);

    function resetDetails() {
        movie = null;

        for (const field of [year, summary, duration, genre]) {
            field.value = '';
        }

        for (const img of images) {
            img.src = placeholder;
        }
    }

    // Populate the form using OMDb data.

    function fillExternal(details) {
        if (!details?.imdbID || !details.Title) {
            throw new Error(
                'OMDb returned incomplete movie details.'
            );
        }

        movie = {
            Title: details.Title,
            imdbID: details.imdbID,
            source: 'external'
        };

        title.value = details.Title;
        year.value = details.Year || '';
        summary.value = details.Plot || '';
        duration.value = details.Runtime || '';
        genre.value = details.Genre || '';

        if (images[0]) {
            images[0].src = imageUrl(details.Poster);
            images[0].alt = details.Title + ' poster';

            images[0].onerror = () => {
                images[0].onerror = null;
                images[0].src = placeholder;
            };
        }

        if (images[1]) {
            images[1].src = placeholder;
        }

        datalist.replaceChildren();
        suggestions.clear();
    }

    // Populate the form using an existing database movie.

    function fillLocal(details) {
        if (!details?.MoviesID || !details.Title) {
            throw new Error('Movie not found in MySQL.');
        }

        movie = {
            Title: details.Title,
            MoviesID: Number(details.MoviesID),
            source: 'local'
        };

        title.value = details.Title;
        year.value = details.Year || '';
        summary.value = details.Description || '';
        duration.value = details.Duration + ' min';
        genre.value = details.Genre || '';

        const posters = [
            ['dune', 'DUNE3.jpg'],
            ['avengers', 'Avengers.jpeg'],
            ['hunger games', 'HungerGames.jpg'],
            ['cat in the hat', 'CatinTheHat.jpg'],
            ['hail mary', 'hailMary.jpg'],
            ['rocky', 'Rocky.jpg'],
            ['animal farm', 'AnimalFarm.jpg'],
            ['spider-man', 'Spiderman.jpg']
        ];

        const poster = posters.find(
            ([name]) =>
                details.Title.toLowerCase().includes(name)
        );

        if (images[0]) {
            images[0].src = details.Poster
                ? imageUrl(details.Poster)
                : poster
                    ? './static assets/' + poster[1]
                    : placeholder;
        }

        if (images[1]) {
            images[1].src = placeholder;
        }

        datalist.replaceChildren();
        suggestions.clear();
    }

    function showSuggestions(items, message) {
        suggestions = new Map();

        datalist.replaceChildren();

        for (const item of items) {
            suggestions.set(
                item.label,
                item.value
            );

            const option = document.createElement('option');

            option.value = item.label;

            datalist.append(option);
        }

        alert(message);
        title.focus();
    }

    // Search first in the database, then through OMDb.

    async function lookup() {
        const query = title.value.trim();

        if (!query) {
            alert('Enter a movie title or IMDb ID.');
            return false;
        }

        if (movie && query === movie.Title) {
            return true;
        }

        const request = ++revision;

        submit.disabled = true;
        submit.textContent = 'Searching...';

        try {
            const choice = suggestions.get(query);

            if (choice?.source === 'local') {
                fillLocal(choice.movie);
                return true;
            }

            const selectedId =
                choice?.imdbID ||
                query.match(/\btt\d+\b/)?.[0];

            if (selectedId) {
                const details = await get(
                    'external/' +
                    encodeURIComponent(selectedId)
                );

                if (request !== revision) {
                    return false;
                }

                fillExternal(details);

                return true;
            }

            const local = await get(
                'movies/title?title=' +
                encodeURIComponent(query)
            );

            if (request !== revision) {
                return false;
            }

            if (!Array.isArray(local)) {
                throw new Error(
                    'Could not verify the local catalogue.'
                );
            }

            if (local.length === 1) {
                fillLocal(local[0]);
                return true;
            }

            if (local.length > 1) {
                showSuggestions(
                    local.map(item => ({
                        label:
                            item.Title +
                            ' — catalogue ID ' +
                            item.MoviesID,

                        value: {
                            source: 'local',
                            movie: item
                        }
                    })),
                    'More than one local movie has this title. Select the correct catalogue record.'
                );

                return false;
            }

            const data = await get(
                'external/search?title=' +
                encodeURIComponent(query)
            );

            if (request !== revision) {
                return false;
            }

            const matches = Array.isArray(data?.Search)
                ? data.Search.filter(
                    item => /^tt\d+$/.test(item.imdbID)
                )
                : [];

            if (!matches.length) {
                alert(
                    'No matching movies found. Try an IMDb ID.'
                );

                return false;
            }

            const exact = matches.filter(
                item =>
                    item.Title.toLowerCase() ===
                    query.toLowerCase()
            );

            if (
                matches.length === 1 ||
                exact.length === 1
            ) {
                const result = matches.length === 1
                    ? matches[0]
                    : exact[0];

                const details = await get(
                    'external/' +
                    encodeURIComponent(result.imdbID)
                );

                if (request !== revision) {
                    return false;
                }

                fillExternal(details);

                return true;
            }

            showSuggestions(
                matches.map(item => ({
                    label:
                        item.Title +
                        ' (' +
                        item.Year +
                        ') — ' +
                        item.imdbID,

                    value: {
                        source: 'external',
                        imdbID: item.imdbID
                    }
                })),
                'Multiple movies found. Select a title from the suggestions, or paste its IMDb ID.'
            );

            return false;

        } catch (error) {

            if (request === revision) {
                alert(
                    error.message || 'OMDb lookup failed.'
                );
            }

            return false;

        } finally {

            if (request === revision) {
                submit.disabled = false;
                submit.textContent = 'ADD';
            }
        }
    }

    title.addEventListener('input', () => {
        revision++;

        resetDetails();

        submit.disabled = false;
        submit.textContent = 'ADD';

        if (suggestions.has(title.value)) {
            void lookup();
        }
    });

    title.addEventListener('keydown', async event => {
        if (event.key !== 'Enter') {
            return;
        }

        event.preventDefault();

        if (!busy) {
            await lookup();
        }
    });

    // Save the screening or import the movie with a screening.

    form.addEventListener('submit', async event => {
        event.preventDefault();

        if (busy || submit.disabled) {
            return;
        }

        if (!movie) {
            await lookup();
            return;
        }

        if (!manager()) {
            alert('Please log in as a manager.');
            location.hash = '/LogIn';
            return;
        }

        busy = true;

        title.readOnly = true;
        submit.disabled = true;
        submit.textContent = 'Adding...';

        try {
            const selectedAuditorium = Number(
                auditorium.value
            );

            const validAuditorium = auditoriums.some(
                item =>
                    Number(item.AuditoriumsID) ===
                    selectedAuditorium
            );

            if (!validAuditorium) {
                throw new Error('Select an auditorium.');
            }

            if (
                !date.value ||
                !time.value ||
                price.value.trim() === ''
            ) {
                throw new Error(
                    'Choose a date, time and price.'
                );
            }

            const amount = Number(price.value);

            if (
                !Number.isFinite(amount) ||
                amount < 0 ||
                amount > 99999999.99
            ) {
                throw new Error(
                    'Enter a valid screening price.'
                );
            }

            const screening = {
                AuditoriumsID: selectedAuditorium,

                Projection_Date: date.value,

                Start_time:
                    date.value +
                    ' ' +
                    time.value +
                    (time.value.length === 5 ? ':00' : ''),

                price: Number(amount.toFixed(2))
            };

            let result;

            // The movie already exists in the database.

            if (movie.source === 'local') {

                result = await post(
                    'screenings',
                    {
                        ...screening,
                        MoviesID: movie.MoviesID
                    },
                    { auth: true }
                );

            } else {

                const existing = await get(
                    'movies/title?title=' +
                    encodeURIComponent(movie.Title)
                );

                if (!Array.isArray(existing)) {
                    throw new Error(
                        'Could not verify the movie catalogue.'
                    );
                }

                if (existing.length) {
                    throw new Error(
                        'This title already exists. Enter its title again to select the local movie.'
                    );
                }

                // Import a new movie and its first screening.

                result = await post(
                    'external/import',
                    {
                        imdbID: movie.imdbID,
                        Screening: screening
                    },
                    { auth: true }
                );
            }

            if (result !== true) {
                throw new Error(
                    'The screening creation was not confirmed.'
                );
            }

            alert(
                movie.Title +
                ' screening was scheduled successfully.'
            );

            location.hash = '/';

        } catch (error) {

            alert(
                error.message ||
                'Could not schedule screening.'
            );

        } finally {

            busy = false;
            title.readOnly = false;
            submit.disabled = false;
            submit.textContent = 'ADD';
        }
    });
}