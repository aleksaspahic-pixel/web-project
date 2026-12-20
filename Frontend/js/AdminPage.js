import {
    get,
    post,
    put,
    remove
} from '../services/BaseService.js';

import { currentUser } from '../services/AuthService.js';

const auth = { auth: true };
const pageSize = 25;

const specs = {
    movies: {
        id: 'MoviesID',

        columns: [
            'MoviesID',
            'Title',
            'Genre',
            'Duration',
            'Producer'
        ],

        fields: [
            ['Title', 'Title'],
            ['Producer', 'Director / Producer'],
            ['Actors', 'Actors'],
            ['Description', 'Description', 'textarea'],
            ['Genre', 'Genre'],
            ['Duration', 'Duration (minutes)', 'integer']
        ]
    },

    screenings: {
        id: 'ScreeningsID',

        columns: [
            'ScreeningsID',
            'MoviesID',
            'AuditoriumsID',
            'Start_time',
            'price'
        ],

        fields: [
            ['MoviesID', 'Movie', 'movies'],
            ['AuditoriumsID', 'Auditorium', 'auditoriums'],
            ['Start_time', 'Screening date and time', 'datetime-local'],
            ['price', 'Price (BAM)', 'price']
        ]
    },

    cinemas: {
        id: 'CinemasID',

        columns: [
            'CinemasID',
            'city',
            'Address',
            'Director',
            'Num_Of_Auditoriums'
        ],

        fields: [
            ['city', 'City'],
            ['Address', 'Address'],
            ['Director', 'Director'],
            ['Num_Of_Auditoriums', 'Number of auditoriums', 'integer']
        ]
    },

    auditoriums: {
        id: 'AuditoriumsID',

        columns: [
            'AuditoriumsID',
            'CinemasID',
            'Auditorium_No'
        ],

        fields: [
            ['CinemasID', 'Cinema', 'cinemas'],
            ['Auditorium_No', 'Auditorium number', 'integer']
        ]
    },

    seats: {
        id: 'SeatsID',

        columns: [
            'SeatsID',
            'AuditoriumsID',
            'Row_No',
            'Seat_Num',
            'Is_Premium'
        ],

        fields: [
            ['AuditoriumsID', 'Auditorium', 'auditoriums'],
            ['Row_No', 'Row'],
            ['Seat_Num', 'Seat number', 'integer'],
            ['Is_Premium', 'Premium', 'boolean']
        ]
    },

    staff: {
        id: 'StaffID',

        columns: [
            'StaffID',
            'Name',
            'Surname',
            'Job_Title',
            'CinemasID',
            'E_mail'
        ],

        fields: [
            ['CinemasID', 'Cinema', 'cinemas'],
            ['Name', 'First name'],
            ['Surname', 'Surname'],
            ['Job_Title', 'Job title'],
            ['Username', 'Username'],
            ['E_mail', 'Email', 'email'],
            ['Phone', 'Phone', 'tel']
        ]
    },

    users: {
        id: 'UsersID',

        columns: [
            'UsersID',
            'Name',
            'Surname',
            'Username',
            'E_mail',
            'Phone'
        ]
    },

    tickets: {
        id: 'TicketID',

        columns: [
            'TicketID',
            'ScreeningsID',
            'UsersID',
            'Title',
            'Row_Num',
            'Seat_Num',
            'Price'
        ]
    }
};

function findById(data, resource, id) {
    return data[resource].find(
        row => Number(row[specs[resource].id]) === Number(id)
    );
}

function manager() {
    const user = currentUser();

    return Boolean(
        user?.StaffID &&
        user.Job_Title === 'Manager'
    );
}

export async function loadAdmin(root) {

    if (!manager()) {
        alert('Managers only.');

        location.hash = currentUser()
            ? '/'
            : '/LogIn';

        return;
    }

    const q = selector => root.querySelector(selector);

    const resource = q('#admin-resource');
    const search = q('#admin-search');
    const add = q('#admin-add');
    const status = q('#admin-status');

    const head = q('#admin-head');
    const body = q('#admin-body');

    const editor = q('#admin-editor');
    const fields = q('#admin-fields');

    const prev = q('#admin-prev');
    const next = q('#admin-next');
    const pages = q('#admin-pages');

    let data;
    let editId = null;
    let editResource = null;
    let page = 1;
    let busy = false;

    const make = (tag, text, classes = '') => {
        const node = document.createElement(tag);

        node.textContent = text ?? '';
        node.className = classes;

        return node;
    };

    function setDisabled(button, disabled, reason = '') {
        button.disabled = disabled;
        button.style.opacity = disabled ? '0.45' : '1';
        button.title = reason;
    }

    function auditoriumName(id) {
        const a = findById(data, 'auditoriums', id);

        if (!a) {
            return '#' + id;
        }

        const city =
            findById(data, 'cinemas', a.CinemasID)?.city ||
            'Cinema ' + a.CinemasID;

        return city + ' / Auditorium ' + a.Auditorium_No;
    }

    function valueOf(row, key) {
        if (
            key === 'MoviesID' &&
            resource.value === 'screenings'
        ) {
            return findById(
                data,
                'movies',
                row[key]
            )?.Title || row[key];
        }

        if (
            key === 'AuditoriumsID' &&
            resource.value !== 'auditoriums'
        ) {
            return auditoriumName(row[key]);
        }

        if (
            key === 'CinemasID' &&
            resource.value !== 'cinemas'
        ) {
            return findById(
                data,
                'cinemas',
                row[key]
            )?.city || row[key];
        }

        if (key === 'price' || key === 'Price') {
            return Number(row[key]).toFixed(2) + ' BAM';
        }

        if (key === 'Is_Premium') {
            return Number(row[key]) ? 'Yes' : 'No';
        }

        return row[key] ?? '—';
    }

    function booked(row) {
        return data.tickets.some(
            ticket =>
                Number(ticket.ScreeningsID) ===
                Number(row.ScreeningsID)
        );
    }

    // Prevent destructive operations through the dashboard
    // when related records exist.

    function locked(r, row, deleting) {

        if (r === 'screenings' && booked(row)) {
            return 'This screening has purchased tickets.';
        }

        if (
            r === 'movies' &&
            deleting &&
            data.screenings.some(
                s => Number(s.MoviesID) === Number(row.MoviesID)
            )
        ) {
            return 'Delete the movie screenings first.';
        }

        if (
            r === 'cinemas' &&
            deleting &&
            [...data.auditoriums, ...data.staff].some(
                a => Number(a.CinemasID) === Number(row.CinemasID)
            )
        ) {
            return 'This cinema has auditoriums or staff.';
        }

        if (
            r === 'auditoriums' &&
            data.screenings.some(
                s => Number(s.AuditoriumsID) ===
                     Number(row.AuditoriumsID)
            )
        ) {
            return 'This auditorium has scheduled screenings.';
        }

        if (
            r === 'auditoriums' &&
            deleting &&
            data.seats.some(
                s => Number(s.AuditoriumsID) ===
                     Number(row.AuditoriumsID)
            )
        ) {
            return 'Delete its seats first.';
        }

        if (
            r === 'seats' &&
            data.tickets.some(t => {
                const s = findById(
                    data,
                    'screenings',
                    t.ScreeningsID
                );

                return (
                    Number(s?.AuditoriumsID) ===
                    Number(row.AuditoriumsID) &&

                    String(t.Row_Num) === String(row.Row_No) &&

                    Number(t.Seat_Num) === Number(row.Seat_Num)
                );
            })
        ) {
            return 'This seat has a purchased ticket.';
        }

        if (
            r === 'staff' &&
            Number(row.StaffID) === Number(currentUser()?.StaffID)
        ) {
            return 'You cannot change your own manager record here.';
        }

        return '';
    }

    function render() {
        const r = resource.value;
        const spec = specs[r];

        add.hidden = !spec.fields;

        const needle = search.value.trim().toLowerCase();

        const rows = data[r].filter(
            row => spec.columns.some(
                key => String(valueOf(row, key))
                    .toLowerCase()
                    .includes(needle)
            )
        );

        const count = Math.max(
            1,
            Math.ceil(rows.length / pageSize)
        );

        page = Math.min(page, count);

        pages.textContent =
            page + ' / ' + count +
            ' · ' + rows.length + ' records';

        setDisabled(prev, page <= 1);
        setDisabled(next, page >= count);

        head.replaceChildren();
        body.replaceChildren();

        const headings = make('tr');

        for (const key of spec.columns) {
            headings.append(
                make(
                    'th',
                    key.replaceAll('_', ' '),
                    'p-3'
                )
            );
        }

        if (spec.fields) {
            headings.append(make('th', 'Actions', 'p-3'));
        }

        head.append(headings);

        for (
            const row of rows.slice(
                (page - 1) * pageSize,
                page * pageSize
            )
        ) {
            const tr = make(
                'tr',
                '',
                'border border-slate-300'
            );

            for (const key of spec.columns) {
                tr.append(
                    make('td', valueOf(row, key), 'p-3')
                );
            }

            if (spec.fields) {
                const td = make('td', '', 'p-3');

                const actions = make(
                    'div',
                    '',
                    'flex gap-2'
                );

                const edit = make(
                    'button',
                    'Edit',
                    'bg-slate-700 rounded-md p-2'
                );

                const del = make(
                    'button',
                    'Delete',
                    'bg-red-500 hover:bg-red-700 rounded-md p-2'
                );

                edit.type = 'button';
                del.type = 'button';

                const editReason = locked(r, row, false);
                const deleteReason = locked(r, row, true);

                setDisabled(
                    edit,
                    Boolean(editReason),
                    editReason
                );

                setDisabled(
                    del,
                    Boolean(deleteReason),
                    deleteReason
                );

                edit.onclick = () => openEditor(r, row);
                del.onclick = () => deleteRecord(r, row);

                actions.append(edit, del);
                td.append(actions);

                if (editReason || deleteReason) {
                    td.append(
                        make(
                            'p',
                            editReason || deleteReason,
                            'text-xs text-slate-400 pt-1'
                        )
                    );
                }

                tr.append(td);
            }

            body.append(tr);
        }

        if (!rows.length) {
            const row = make('tr');

            const cell = make(
                'td',
                'No records found.',
                'p-3'
            );

            cell.colSpan =
                spec.columns.length +
                (spec.fields ? 1 : 0);

            row.append(cell);
            body.append(row);
        }
    }

    // Retrieve all eight database entities.

    async function refresh(message = '') {

        status.textContent = 'Loading records...';

        const names = Object.keys(specs);
        const results = await Promise.all(
            names.map(async name => {
                try {
                    return await get(name, auth);
                } catch (error) {
                    throw new Error(
                        name + ': ' + error.message
                    );
                }
            })
        );

        if (results.some(rows => !Array.isArray(rows))) {
            throw new Error('Could not load manager data.');
        }

        data = Object.fromEntries(
            names.map(
                (name, i) => [name, results[i]]
            )
        );

        status.textContent = message;

        render();
    }

    function optionValue(type, row) {
        if (type === 'movies') {
            return row.Title;
        }

        if (type === 'cinemas') {
            return row.city + ' / ' + row.Address;
        }

        return auditoriumName(row.AuditoriumsID);
    }

    // Create the appropriate form for each entity.

    function openEditor(r, row = null) {

        if (
            busy ||
            (row && locked(r, row, false))
        ) {
            return;
        }

        editResource = r;

        editId = row
            ? row[specs[r].id]
            : null;

        q('#admin-editor-title').textContent =
            (row ? 'Edit ' : 'Add ') + r;

        fields.replaceChildren();

        const definitions = [...specs[r].fields];

        if (r === 'staff' && !row) {
            definitions.push(
                ['password', 'Password', 'password']
            );
        }

        for (
            const [name, label, type = 'text']
            of definitions
        ) {
            const group = make('div');

            const title = make(
                'label',
                label,
                'block mb-2'
            );

            title.htmlFor = 'admin-field-' + name;

            const selectType = [
                'cinemas',
                'auditoriums',
                'movies',
                'boolean'
            ].includes(type);

            const field = make(
                selectType
                    ? 'select'
                    : type === 'textarea'
                        ? 'textarea'
                        : 'input',

                '',

                'w-full bg-slate-800 rounded-md p-3'
            );

            field.id = title.htmlFor;
            field.name = name;
            field.dataset.kind = type;

            field.required = ![
                'Actors',
                'Description',
                'Director'
            ].includes(name);

            if (selectType) {

                const options = type === 'boolean'

                    ? [[0, 'No'], [1, 'Yes']]

                    : data[type].map(item => [
                        item[specs[type].id],
                        optionValue(type, item)
                    ]);

                for (const [value, text] of options) {
                    const option = make('option', text);

                    option.value = value;

                    field.append(option);
                }

            } else if (type !== 'textarea') {

                field.type =
                    type === 'integer' || type === 'price'
                        ? 'number'
                        : type;

                if (type === 'integer') {
                    field.min = '1';
                    field.step = '1';
                }

                if (type === 'price') {
                    field.min = '0';
                    field.step = '0.01';
                }

                if (type === 'password') {
                    field.minLength = 8;
                }
            }

            if (row) {
                field.value = type === 'datetime-local'

                    ? String(row[name])
                        .replace(' ', 'T')
                        .slice(0, 16)

                    : String(row[name] ?? '');
            }

            // Changing a scheduled movie's duration could
            // cause screening overlaps.

            if (
                r === 'movies' &&
                row &&
                name === 'Duration' &&
                data.screenings.some(
                    s => Number(s.MoviesID) ===
                         Number(row.MoviesID)
                )
            ) {
                field.disabled = true;

                field.title =
                    'Duration is locked while the movie has screenings.';
            }

            group.append(title, field);
            fields.append(group);
        }

        editor.hidden = false;

        editor.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });
    }

    function closeEditor() {
        editor.hidden = true;

        editResource = null;
        editId = null;

        fields.replaceChildren();
    }

    // Delete a selected record.

    async function deleteRecord(r, row) {

        if (busy || locked(r, row, true)) {
            return;
        }

        const id = row[specs[r].id];

        if (
            !window.confirm(
                'Permanently delete ' + r +
                ' record #' + id + '?'
            )
        ) {
            return;
        }

        busy = true;

        try {
            const result = await remove(
                r + '/' + id,
                auth
            );

            if (result !== true) {
                throw new Error('Delete failed.');
            }

            closeEditor();

            await refresh('Record deleted.');

        } catch (error) {

            alert(error.message);

        } finally {

            busy = false;
        }
    }

    // Create or update a selected record.

    editor.addEventListener('submit', async event => {

        event.preventDefault();

        if (busy || !editResource) {
            return;
        }

        const r = editResource;
        const id = editId;
        const payload = {};

        for (const field of fields.querySelectorAll('[name]')) {

            if (field.disabled) {
                continue;
            }

            const kind = field.dataset.kind;

            payload[field.name] = [
                'integer',
                'price',
                'cinemas',
                'auditoriums',
                'movies',
                'boolean'
            ].includes(kind)

                ? Number(field.value)

                : field.value;
        }

        if (r === 'screenings') {
            payload.Projection_Date =
                payload.Start_time.slice(0, 10);

            payload.Start_time =
                payload.Start_time.replace('T', ' ');

            if (payload.Start_time.length === 16) {
                payload.Start_time += ':00';
            }
        }

        busy = true;

        const button = editor.querySelector('[type="submit"]');

        button.disabled = true;

        try {

            // Check screening overlaps before submitting edits.

            if (r === 'screenings') {

                const movie = findById(
                    data,
                    'movies',
                    payload.MoviesID
                );

                const start = Date.parse(
                    payload.Start_time.replace(' ', 'T') + 'Z'
                );

                if (!movie || !Number.isFinite(start)) {
                    throw new Error(
                        'Invalid movie or screening time.'
                    );
                }

                const end =
                    start + Number(movie.Duration) * 60000;

                const clash = data.screenings.some(other => {

                    if (
                        Number(other.ScreeningsID) === Number(id) ||

                        Number(other.AuditoriumsID) !==
                        Number(payload.AuditoriumsID)
                    ) {
                        return false;
                    }

                    const otherMovie = findById(
                        data,
                        'movies',
                        other.MoviesID
                    );

                    const otherStart = Date.parse(
                        String(other.Start_time)
                            .replace(' ', 'T') + 'Z'
                    );

                    const otherEnd =
                        otherStart +
                        Number(otherMovie?.Duration) * 60000;

                    return start < otherEnd && end > otherStart;

                });

                if (clash) {
                    throw new Error(
                        'That auditorium has an overlapping screening.'
                    );
                }
            }

            const result = id === null

                ? await post(r, payload, auth)

                : await put(
                    r + '/' + id,
                    payload,
                    auth
                );

            if (result !== true) {
                throw new Error('Save failed.');
            }

            closeEditor();

            await refresh('Record saved.');

        } catch (error) {

            alert(error.message);

        } finally {

            busy = false;
            button.disabled = false;
        }
    });

    q('#admin-cancel').onclick = () => {
        if (!busy) {
            closeEditor();
        }
    };

    resource.onchange = () => {
        closeEditor();

        search.value = '';
        page = 1;

        render();
    };

    search.oninput = () => {
        page = 1;
        render();
    };

    prev.onclick = () => {
        page--;
        render();
    };

    next.onclick = () => {
        page++;
        render();
    };

    add.onclick = () => {

        if (busy) {
            return;
        }

        const r = resource.value;

        if (r === 'movies' || r === 'screenings') {
            location.hash = '/AddMovie';

        } else {
            openEditor(r);
        }
    };

    try {
    await refresh();
    } catch (error) {
        console.error('Admin error:', error);

        status.textContent =
            'Admin error: ' + error.message;
    }
}