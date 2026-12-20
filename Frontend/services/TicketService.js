import { get, post, remove } from './BaseService.js';

const auth = { auth: true };

export const getScreening = id => get('screenings/' + id);
export const getSeats = auditoriumId => get('seats/auditorium/' + auditoriumId);
export const getOccupiedSeats = screeningId => get('tickets/screening/' + screeningId, auth);
export const purchaseTicket = data => post('tickets', data, auth);
export const getMyTickets = () => get('tickets/my-tickets', auth);
export const cancelTicket = id => remove('tickets/' + id, auth);
