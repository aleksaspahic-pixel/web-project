import { getAllMovies } from '../services/MovieService.js';

const posters = [
    ['hunger games', 'HungerGames.jpg'],
    ['animal farm', 'AnimalFarm.jpg'],
    ['avengers', 'Avengers.jpeg'],
    ['cat in the hat', 'CatinTheHat.jpg'],
    ['dune', 'DUNE3.jpg'],
    ['hail mary', 'hailMary.jpg'],
    ['rocky', 'Rocky.jpg'],
    ['spider-man', 'Spiderman.jpg']
];

export async function loadMovies(grid) {
    if (!grid) {
        throw new Error('Movie grid not found.');
    }

    const movies = await getAllMovies();
    const templates = Array.from(grid.children);

    if (!templates.length) return;

    const cards = movies.map(movie => {
        const title = movie.Title.toLowerCase();

        const poster = posters.find(([name]) =>
            title.includes(name)
        )?.[1] || 'IMGNotFound.jpg';

        const template = templates.find(card =>
            card.querySelector('img')
                ?.getAttribute('src')
                ?.endsWith('/' + poster)
        ) || templates[0];

        const card = template.cloneNode(true);

        card.querySelector('h1').textContent = movie.Title;

        card.querySelector('p').textContent =
            movie.Duration + ' min';

        card.querySelector('img').src =
            './static assets/' + poster;

        card.querySelector('img').alt = movie.Title;

        card.querySelector('a').href =
            '#/MovieDetail?id=' + movie.MoviesID;

        return card;
    });

    grid.replaceChildren(...cards);
}