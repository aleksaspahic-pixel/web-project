<?php

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../AppLayer/Services/TicketService.php';
require_once __DIR__ . '/../middleware/OwnershipMiddleware.php';

class TicketController extends BaseController
{
    private TicketService $ticketService;

    public function __construct()
    {
        $this->ticketService = new TicketService();
    }

    public function getAll(): void
    {
        $this->success($this->ticketService->getAll());
    }

    public function getById(int $id): void
    {
        $ticket = $this->ticketService->getById($id);

        if (!$ticket) {
            $this->error('Ticket not found.', 404);
            return;
        }

        (new OwnershipMiddleware())->before(
            (int)$ticket['UsersID'],
            true
        );

        $this->success($ticket);
    }

    public function getMyTickets(): void
    {
        $currentUser = Flight::get('currentUser');
        $userId = (int)$currentUser->user_id;

        $this->success(
            $this->ticketService->getMyTickets($userId)
        );
    }

    public function getByScreeningId(int $screeningId): void
    {
        $tickets = $this->ticketService
            ->getByScreeningId($screeningId);

        $occupiedSeats = [];

        foreach ($tickets as $ticket) {
            $occupiedSeats[] = [
                'Row_Num' => $ticket['Row_Num'],
                'Seat_Num' => $ticket['Seat_Num']
            ];
        }

        $this->success($occupiedSeats);
    }

    public function create(): void
    {
        $data = $this->getRequestData();

        $currentUser = Flight::get('currentUser');

        $data['UsersID'] = (int)$currentUser->user_id;

        $result = $this->ticketService->create($data);

        $this->success($result, 201);
    }

    public function cancel(int $id): void
    {
        $currentUser = Flight::get('currentUser');
        $userId = (int)$currentUser->user_id;

        $ticket = $this->ticketService->getById($id);

        if (!$ticket) {
            $this->error('Ticket not found.', 404);
            return;
        }

        (new OwnershipMiddleware())->before(
            (int)$ticket['UsersID']
        );

        $result = $this->ticketService->cancel(
            $id,
            $userId
        );

        $this->success($result);
    }
}