<?php

require_once __DIR__ . '/../../Controllers/TicketController.php';
require_once __DIR__ . '/../../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../../middleware/RoleMiddleware.php';

// Customer's own tickets
Flight::route('GET /api/tickets/my-tickets', function () {
    (new AuthMiddleware())->before();
    (new RoleMiddleware(['user']))->before();

    (new TicketController())->getMyTickets();
});

// Occupied seats for seat selection
Flight::route('GET /api/tickets/screening/@screeningId', function ($screeningId) {
    (new AuthMiddleware())->before();
    (new RoleMiddleware(['user', 'staff']))->before();

    (new TicketController())->getByScreeningId((int)$screeningId);
});

// Managers only
Flight::route('GET /api/tickets', function () {
    (new AuthMiddleware())->before();
    (new RoleMiddleware(['staff'], ['Manager']))->before();

    (new TicketController())->getAll();
});

// Ticket owner or manager
Flight::route('GET /api/tickets/@id', function ($id) {
    (new AuthMiddleware())->before();

    (new TicketController())->getById((int)$id);
});

// Purchase a ticket
Flight::route('POST /api/tickets', function () {
    (new AuthMiddleware())->before();
    (new RoleMiddleware(['user']))->before();

    (new TicketController())->create();
});

// Cancel own ticket
Flight::route('DELETE /api/tickets/@id', function ($id) {
    (new AuthMiddleware())->before();
    (new RoleMiddleware(['user']))->before();

    (new TicketController())->cancel((int)$id);
});