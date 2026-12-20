import { get } from './BaseService.js';

export function getAllMovies() {
    return get('movies');
}

export function getMovieById(id) {
    return get(`movies/${id}`);
}

export function getScreeningsByMovie(id) {
    return get(`screenings/movie/${id}`);
}