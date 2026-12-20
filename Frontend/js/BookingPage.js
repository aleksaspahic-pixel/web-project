import { currentUser } from '../services/AuthService.js';
import { getMovieById } from '../services/MovieService.js';
import { getScreening, getSeats, getOccupiedSeats, purchaseTicket } from '../services/TicketService.js';

const MAX_SEATS = 8;

function required(root, selector) {
    const element = root.querySelector(selector);
    if (!element) throw new Error('Booking element not found: ' + selector);
    return element;
}

function positiveId(value) {
    if (!/^\d+$/.test(String(value)) || !Number.isSafeInteger(Number(value)) || Number(value) < 1) {
        throw new Error('Invalid or missing screening or seat ID.');
    }
    return Number(value);
}

function customerOnly() {
    const user = currentUser();
    if (user?.UsersID) return true;
    if (user) {
        alert('Only customer accounts can purchase tickets.');
        location.hash = '/';
    } else {
        alert('Please log in before purchasing a ticket.');
        location.hash = '/LogIn';
    }
    return false;
}

function key(row, number) {
    return String(row) + ':' + Number(number);
}

function url(path, values) {
    return '#' + path + '?' + new URLSearchParams(values).toString();
}

function amount(value) {
    const price = Number(value);
    if (!Number.isFinite(price) || price < 0) throw new Error('Invalid screening price.');
    return price.toFixed(2) + ' BAM';
}

async function bookingData(id) {
    const screening = await getScreening(id);
    if (!screening) throw new Error('Screening not found.');
    const [seats, occupied] = await Promise.all([
        getSeats(screening.AuditoriumsID),
        getOccupiedSeats(id)
    ]);
    return {
        screening,
        seats,
        occupied: new Set(occupied.map(s => key(s.Row_Num, s.Seat_Num)))
    };
}

export async function loadSeatSelection(root, params) {
    if (!customerOnly()) return;
    const id = positiveId(params.get('screening'));

    // Reuse the original grid, SCREEN button and existing seat/button classes.
    const grid = required(root, '.grid.grid-cols-10');
    const originalButtons = [...grid.querySelectorAll('button')];
    const screen = originalButtons[0];
    const standard = originalButtons.find(b => b.textContent.trim() === 'A1');
    const premium = originalButtons.find(b => b.textContent.trim() === 'D4');
    if (!screen || !standard || !premium) throw new Error('Original seat templates not found.');
    const confirmLink = required(root, 'a[href="#/TicketPurchase"]');
    const confirm = required(confirmLink, 'button');

    confirm.disabled = true;
    confirmLink.removeAttribute('href');
    screen.disabled = true;

    const { seats, occupied } = await bookingData(id);

    const cards = [];
    const selected = new Map();
    for (const seat of [...seats].sort((a,b) =>
        String(a.Row_No).localeCompare(String(b.Row_No)) || Number(a.Seat_Num)-Number(b.Seat_Num)
    )) {
        const label = String(seat.Row_No) + seat.Seat_Num;
        const booked = occupied.has(key(seat.Row_No, seat.Seat_Num));
        const isPremium = Boolean(Number(seat.Is_Premium));
        const exact = originalButtons.find(button =>
            button.textContent.trim() === label &&
            !button.classList.contains('col-span-2') &&
            button.classList.contains('bg-red-500') === isPremium
        );
        const button = (exact || (isPremium ? premium : standard)).cloneNode(true);
        button.type = 'button';
        button.dataset.label = label;
        button.textContent = label + (booked ? ' ×' : '');
        button.disabled = booked;
        if (booked) {
            button.style.backgroundColor = '#475569';
            button.style.color = '#ffffff';
            button.style.outlineColor = '#475569';
            button.style.cursor = 'not-allowed';
        }
        button.title = booked ? 'This seat is already booked' : isPremium ? 'Premium seat' : 'Available seat';
        button.setAttribute('aria-pressed', 'false');
        button.addEventListener('click', () => {
            if (button.disabled) return;
            const idKey = key(seat.Row_No, seat.Seat_Num);
            if (selected.has(idKey)) {
                selected.delete(idKey);
                button.textContent = label;
                button.setAttribute('aria-pressed', 'false');
                button.style.removeProperty('background-color');
                button.style.removeProperty('color');
                button.style.removeProperty('outline-color');
            } else {
                if (selected.size >= MAX_SEATS) {
                    alert('You can select up to ' + MAX_SEATS + ' seats per purchase.');
                    return;
                }
                selected.set(idKey, {
                    Row_Num: String(seat.Row_No),
                    Seat_Num: Number(seat.Seat_Num)
                });
                button.textContent = '✓ ' + label;
                button.setAttribute('aria-pressed', 'true');
                button.style.backgroundColor = '#15803d';
                button.style.color = '#ffffff';
                button.style.outlineColor = '#15803d';
            }

            const count = selected.size;
            confirm.disabled = count === 0;
            confirm.textContent = count === 0
                ? 'Confirm'
                : 'Confirm ' + count + (count === 1 ? ' seat' : ' seats');
            if (count === 0) {
                confirmLink.removeAttribute('href');
            } else {
                confirmLink.href = url('/TicketPurchase', {
                    screening: id,
                    seats: JSON.stringify([...selected.values()])
                });
            }
        });
        cards.push(button);
    }

    grid.replaceChildren(screen, ...cards);
    if (!cards.some(card => !card.disabled)) {
        confirm.textContent = 'No seats available';
    }
    // There is no database write on this page.
}

export async function loadTicketPurchase(root, params) {
    if (!customerOnly()) return;
    const id = positiveId(params.get('screening'));
    let selection;
    try {
        // Preserve compatibility with the previous single-seat URLs.
        selection = params.has('seats')
            ? JSON.parse(params.get('seats'))
            : [{ Row_Num: params.get('row'), Seat_Num: positiveId(params.get('seat')) }];
    } catch {
        throw new Error('Please choose your seats first.');
    }
    if (!Array.isArray(selection) || selection.length < 1 || selection.length > MAX_SEATS) {
        throw new Error('Please choose between 1 and ' + MAX_SEATS + ' seats.');
    }
    const unique = new Set();
    selection = selection.map(seat => {
        if (!seat || typeof seat.Row_Num !== 'string' || !seat.Row_Num.trim()) {
            throw new Error('Invalid seat selection.');
        }
        const number = positiveId(seat.Seat_Num);
        const idKey = key(seat.Row_Num, number);
        if (unique.has(idKey)) throw new Error('A seat cannot be selected twice.');
        unique.add(idKey);
        return { Row_Num: seat.Row_Num, Seat_Num: number };
    });

    // Capture original receipt fields, keeping every class and layout unchanged.
    const titleAndDate = root.querySelectorAll('h6.text-xl');
    if (titleAndDate.length !== 2) throw new Error('Original purchase details not found.');
    const hour = required(root, 'h3.text-end.text-xl');
    const seatLabel = required(root, 'h3.text-xl:not(.text-end)');
    const values = [...root.querySelectorAll('.grid.grid-cols-2')].find(grid =>
        grid.querySelector('h1')?.textContent.trim() === 'Seats'
    );
    if (!values) throw new Error('Original price summary not found.');
    const fields = values.querySelectorAll('h1');
    if (fields.length !== 4) throw new Error('Original price fields not found.');
    const total = required(root, 'h1.text-end.font-bold.text-2xl');
    const confirmLink = required(root, 'a[href="#/"]');
    const confirm = required(confirmLink, 'button');

    confirm.disabled = true;
    confirmLink.removeAttribute('href');

    const { screening, seats, occupied } = await bookingData(id);
    const movie = await getMovieById(screening.MoviesID);

    const validSeats = new Set(seats.map(seat => key(seat.Row_No, seat.Seat_Num)));
    if (selection.some(seat => !validSeats.has(key(seat.Row_Num, seat.Seat_Num)))) {
        throw new Error('A selected seat does not exist in this auditorium.');
    }
    if (selection.some(seat => occupied.has(key(seat.Row_Num, seat.Seat_Num)))) {
        alert('A selected seat is already booked. Please choose your seats again.');
        location.hash = url('/SeatSelection', { screening:id });
        return;
    }

    titleAndDate[0].textContent = movie.Title;
    titleAndDate[1].textContent = String(screening.Projection_Date).slice(0, 10);
    const start = String(screening.Start_time || '');
    hour.textContent = start.match(/(?:T| )(\d{2}:\d{2})/)?.[1] || start.slice(0, 5);
    seatLabel.textContent = selection.map(seat => seat.Row_Num + seat.Seat_Num).join(', ');

    // Each ticket uses the screening price from the database.
    const baseCents = Math.round(
        Number(screening.price) * 100
    );

    let premiumTotal = 0;
    let taxTotal = 0;
    let grandTotal = 0;

    for (const chosen of selection) {
        const seat = seats.find(s =>
            s.Row_No === chosen.Row_Num &&
            Number(s.Seat_Num) === Number(chosen.Seat_Num)
        );

        const isPremium = Number(seat.Is_Premium) === 1;

        const premiumCents = isPremium
            ? Math.floor((baseCents * 15 + 50) / 100)
            : 0;

        const subtotalCents = baseCents + premiumCents;

        const taxCents = Math.floor(
            (subtotalCents * 17 + 50) / 100
        );

        premiumTotal += premiumCents;
        taxTotal += taxCents;
        grandTotal += subtotalCents + taxCents;
    }

    fields[1].textContent =
        amount(baseCents / 100) + ' × ' + selection.length;

    // Add the premium surcharge row using existing styling.
    const premiumLabel = fields[2].cloneNode(true);
    const premiumValue = fields[3].cloneNode(true);

    premiumLabel.textContent = 'Premium (15%)';
    premiumValue.textContent = amount(premiumTotal / 100);

    values.insertBefore(premiumLabel, fields[2]);
    values.insertBefore(premiumValue, fields[2]);

    fields[2].textContent = 'Tax (17%)';
    fields[3].textContent = amount(taxTotal / 100);

    total.textContent = amount(grandTotal / 100);

    confirm.disabled = false;
    confirm.addEventListener('click', async event => {
        event.preventDefault();
        if (confirm.disabled) return;
        confirm.disabled = true;
        try {
            const created = await purchaseTicket({
                ScreeningsID: id,
                Seats: selection
            });
            if (created !== true) throw new Error('Ticket purchase could not be confirmed.');
            confirm.textContent = 'Purchased';
            alert(selection.length + (selection.length === 1 ? ' ticket purchased successfully.' : ' tickets purchased successfully.'));
            location.hash = '/';
        } catch (error) {
            alert(error.message || 'Ticket purchase failed.');
            if (error.status === 409) {
                location.hash = url('/SeatSelection', { screening:id });
            } else {
                confirm.disabled = false;
            }
        }
    });
}
