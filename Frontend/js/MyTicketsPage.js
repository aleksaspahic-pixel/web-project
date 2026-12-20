import { currentUser } from '../services/AuthService.js';
import { getMyTickets, cancelTicket } from '../services/TicketService.js';

export function renderMyTicketsLink() {

    const user = currentUser();

    const customer = Boolean(user?.UsersID);

    const manager = Boolean(
        user?.StaffID &&
        user.Job_Title === 'Manager'
    );

    const header = document.getElementById('header');

    if (!header) return;

    const links = header.querySelectorAll(
        'a[href="#/SignUp"], ' +
        'a[href="#/MyTickets"], ' +
        'a[href="#/AddMovie"], ' +
        'a[href="#/Admin"]'
    );

    for (const link of links) {

        const label = link.querySelector('button') || link;

        label.textContent = customer
            ? 'My Tickets'
            : manager
                ? 'Manage'
                : 'SignUp';

        link.href = customer
            ? '#/MyTickets'
            : manager
                ? '#/Admin'
                : '#/SignUp';
    }
}

export async function loadMyTickets(root) {
    const user = currentUser();
    if (!user?.UsersID) {
        alert(user ? 'My Tickets is available to customers only.' : 'Please log in to view your tickets.');
        location.hash = user ? '/' : '/LogIn';
        return;
    }

    const list = root.querySelector('#my-tickets-list');
    const status = root.querySelector('#my-tickets-status');
    const template = root.querySelector('#my-ticket-template');

    if (!list || !status || !template) {
        throw new Error('My Tickets view is incomplete.');
    }

    const tickets = await getMyTickets();
    if (!Array.isArray(tickets)) throw new Error('Could not load tickets.');

    list.replaceChildren();
    if (!tickets.length) {
        status.textContent = 'You have no booked tickets yet.';
        return;
    }
    status.textContent = '';

    function set(card, selector, value) {
        card.querySelector(selector).textContent = String(value);
    }

    for (const ticket of [...tickets].sort((a, b) => Number(b.TicketID) - Number(a.TicketID))) {
        const card = template.content.firstElementChild.cloneNode(true);
        const time = String(ticket.Projection_Time || '');
        const price = Number(ticket.Price);
        const label = String(ticket.Row_Num) + ticket.Seat_Num;

        set(card, '[data-ticket-id]', 'Ticket #' + ticket.TicketID);
        set(card, '[data-ticket-title]', ticket.Title || 'Movie');
        set(card, '[data-ticket-date]', time.slice(0, 10) || '—');
        set(card, '[data-ticket-time]', time.match(/(?:T| )(\d{2}:\d{2})/)?.[1] || '—');
        set(card, '[data-ticket-seat]', label);
        set(card, '[data-ticket-price]', Number.isFinite(price) ? price.toFixed(2) + ' BAM' : '—');

        const cancel = card.querySelector('[data-ticket-cancel]');

        cancel.addEventListener('click', async () => {
            if (cancel.disabled) return;
            if (!window.confirm('Cancel your ticket for ' + ticket.Title + ', seat ' + label + '?')) return;

            cancel.disabled = true;
            cancel.textContent = 'Cancelling...';

            try {
                // The API checks the JWT and ticket ownership before deleting.
                const result = await cancelTicket(ticket.TicketID);
                if (result !== true) throw new Error('Ticket cancellation was not confirmed.');

                card.remove();
                status.textContent = list.children.length
                    ? 'Ticket cancelled. Seat ' + label + ' is available again.'
                    : 'Ticket cancelled. You have no booked tickets left.';
            } catch (error) {
                alert(error.message || 'Could not cancel the ticket.');
                cancel.disabled = false;
                cancel.textContent = 'Cancel ticket';
            }
        });

        list.append(card);
    }
}
