import { loadMovieDetails } from './MovieDetailPage.js';
import { login, register, logout, currentUser } from '../services/AuthService.js';
import { loadMovies } from './HomePage.js';
import { loadMyTickets, renderMyTicketsLink } from './MyTicketsPage.js';
import { loadSeatSelection, loadTicketPurchase } from './BookingPage.js';
import { loadAdminMovie } from './AdminMoviePage.js';
import { loadAdmin } from './AdminPage.js';

const routes = {
    '/': 'Home.html',
    '/LogIn': 'LogIn.html',
    '/SignUp': 'SignUp.html',
    '/MovieDetail': 'MovieDetail.html',
    '/SeatSelection': 'SeatSelection.html',
    '/TicketPurchase': 'TicketPurchase.html',
    '/AddMovie': 'AddMovie.html',
    '/MyTickets': 'MyTickets.html',
    '/Admin': 'Admin.html'
};

const main = document.getElementById('main-page');
let navigationId = 0;

// Existing page markup stays unchanged. Resolve old /Frontend paths relative to
// this index document so copied projects can run under their own folder name.
async function loadView(file) {
    const response = await fetch('./views/' + file, {
        cache: 'no-store'
    });
    if (!response.ok) throw new Error('Could not load ' + file + '.');
    const parsed = new DOMParser().parseFromString(await response.text(), 'text/html');
    parsed.body.querySelectorAll('#header, #footer, script').forEach(node => node.remove());
    for (const node of parsed.body.querySelectorAll('[src], [href]')) {
        for (const attr of ['src', 'href']) {
            const value = node.getAttribute(attr);
            if (value?.startsWith('/Frontend/')) {
                node.setAttribute(attr, './' + value.slice('/Frontend/'.length));
            }
        }
    }
    const fragment = document.createDocumentFragment();
    while (parsed.body.firstChild) fragment.append(parsed.body.firstChild);
    return fragment;
}

// Reuse the original login link and button; no new elements or styling.
function renderLoginLink() {
    const header = document.getElementById('header');
    const links = header.querySelectorAll('a[href="#/LogIn"]');
    const active = Boolean(currentUser());

    links.forEach(link => {
        const button = link.querySelector('button') || link;

        button.textContent = active ? 'Log out' : 'LogIn';

        link.onclick = active ? event => {
            event.preventDefault();
            logout();
            renderLoginLink();
            location.hash = '/';
        } : null;
    });
    renderMyTicketsLink();
}

function bindForm(form, action) {
    if (!form) return;
    const button = form.querySelector('[type="submit"]');
    form.addEventListener('submit', async event => {
        event.preventDefault();
        if (button.disabled) return;
        button.disabled = true;
        try {
            await action(Object.fromEntries(new FormData(form)));
            renderLoginLink();
            location.hash = '/';
        } catch (error) {
            // Error feedback without adding elements or altering the form layout.
            alert(error.message || 'Request failed.');
        } finally {
            button.disabled = false;
        }
    });
}

async function handleLocation() {
    const id = ++navigationId;
    const path = (location.hash.slice(1) || '/').split('?')[0];
    try {
        const fragment = await loadView(routes[path] || routes['/']);
        if (id !== navigationId) return;
        main.replaceChildren(fragment);
        if (path === '/') {
            await loadMovies(main.querySelector('#movie-list'));

            if (id !== navigationId) return;
        }
        if (path === '/MovieDetail') {
            const params = new URLSearchParams(
                location.hash.split('?')[1] || ''
            );

            await loadMovieDetails(main, params.get('id'));

            if (id !== navigationId) return;
        }
        if (path === '/SeatSelection' || path === '/TicketPurchase') {
            const params = new URLSearchParams(
                location.hash.split('?')[1] || ''
            );

            if (path === '/SeatSelection') {
                await loadSeatSelection(main, params);
            } else {
                await loadTicketPurchase(main, params);
            }

            if (id !== navigationId) return;
        }
        if (path === '/MyTickets') {
            await loadMyTickets(main);
            if (id !== navigationId) return;
        }
        if (path === '/AddMovie') {
            await loadAdminMovie(main);
            if (id !== navigationId) return;
        }
        if (path === '/Admin') {
            await loadAdmin(main);
            if (id !== navigationId) return;
        }
        bindForm(main.querySelector('#login-form'), data =>
            login(data.E_mail.trim(), data.Password)
        );
        bindForm(main.querySelector('#signup-form'), data => {
            if (data.Password !== data.ConfirmPassword) {
                throw new Error('Passwords do not match.');
            }
            const { ConfirmPassword, ...payload } = data;
            return register(payload);
        });
        renderLoginLink();
        window.scrollTo(0, 0);
    } catch (error) {
        if (id === navigationId) main.textContent = error.message;
    }
}

async function start() {
    try {
        const [header, footer] = await Promise.all([loadView('Header.html'), loadView('Footer.html')]);
        document.getElementById('header').replaceChildren(header);
        document.getElementById('footer').replaceChildren(footer);
    } catch (error) {
        console.error(error);
    }
    window.addEventListener('hashchange', handleLocation);
    window.addEventListener('multiplex:session-expired', () => {
        renderLoginLink();
        location.hash = '/LogIn';
    });
    await handleLocation();
}
start();
