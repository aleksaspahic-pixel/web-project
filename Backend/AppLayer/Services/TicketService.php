<?php

require_once __DIR__ . '/BaseService.php';

require_once __DIR__ . '/../DAO/TicketDAO.php';
require_once __DIR__ . '/../DAO/UserDAO.php';
require_once __DIR__ . '/../DAO/ScreeningDAO.php';
require_once __DIR__ . '/../DAO/MovieDAO.php';
require_once __DIR__ . '/../DAO/SeatDAO.php';

class TicketService extends BaseService
{
    private TicketDAO $ticketDAO;
    private UserDAO $userDAO;
    private ScreeningDAO $screeningDAO;
    private MovieDAO $movieDAO;
    private SeatDAO $seatDAO;

    public function __construct()
    {
        $this->ticketDAO = new TicketDAO();
        $this->userDAO = new UserDAO();
        $this->screeningDAO = new ScreeningDAO();
        $this->movieDAO = new MovieDAO();
        $this->seatDAO = new SeatDAO();
    }

    public function getAll(): array
    {
        return $this->ticketDAO->getAll();
    }

    public function getById(int $id): array|false
    {
        $this->validateId($id);

        return $this->ticketDAO->getById($id);
    }

    public function getMyTickets(int $userId): array
    {
        $this->validateId($userId);

        return $this->ticketDAO->getByUserId($userId);
    }

    public function getByScreeningId(int $screeningId): array
    {
        $this->validateId($screeningId);

        return $this->ticketDAO->getByScreeningId($screeningId);
    }

    public function create(array $data): bool
    {
        if (array_key_exists('Seats', $data)) {
            return $this->createMultiple($data);
        }
        if (!$this->ticketDAO->inTransaction()) {
            return $this->ticketDAO->transaction(
                fn(): bool => $this->create($data)
            );
        }

        $this->validateRequiredFields(
            $data,
            [
                'UsersID',
                'ScreeningsID',
                'Row_Num',
                'Seat_Num'
            ]
        );

        $userId = (int)$data['UsersID'];
        $screeningId = (int)$data['ScreeningsID'];
        $rowNumber = (string)$data['Row_Num'];
        $seatNumber = (int)$data['Seat_Num'];

        $user = $this->userDAO->getById($userId);

        if (!$user) {
            throw new RuntimeException("User not found.");
        }

        $screening = $this->screeningDAO->lockById($screeningId);

        if (!$screening) {
            throw new RuntimeException("Screening not found.");
        }

        if ($seatNumber <= 0 || $rowNumber === '') {
            throw new InvalidArgumentException("Invalid seat selection.");
        }

        // Check that the selected seat belongs to the screening's auditorium.
        $seats = $this->seatDAO->getByAuditoriumId(
            (int)$screening['AuditoriumsID']
        );

        $seatExists = false;
        $isPremium = false;

        foreach ($seats as $seat) {
            if (
                (string)$seat['Row_No'] === $rowNumber &&
                (int)$seat['Seat_Num'] === $seatNumber
            ) {
                $seatExists = true;
                $isPremium = (int)$seat['Is_Premium'] === 1;
                break;
            }
        }

        if (!$seatExists) {
            throw new InvalidArgumentException(
                "The selected seat does not exist in this auditorium."
            );
        }

        // Check whether this seat has already been booked.
        $existingTickets = $this->ticketDAO->getByScreeningId(
            $screeningId
        );

        foreach ($existingTickets as $ticket) {
            if (
                (string)$ticket['Row_Num'] === $rowNumber &&
                (int)$ticket['Seat_Num'] === $seatNumber
            ) {
            throw new RuntimeException(
                "This seat has already been booked.",
                409
            );
            }
        }

        $movie = $this->movieDAO->getById(
            (int)$screening['MoviesID']
        );

        if (!$movie) {
            throw new RuntimeException(
                "The movie for this screening was not found."
            );
        }

        $baseCents = (int) round(
            (float)$screening['price'] * 100
        );

        $premiumCents = $isPremium
            ? intdiv($baseCents * 15 + 50, 100)
            : 0;

        $subtotalCents = $baseCents + $premiumCents;

        $taxCents = intdiv(
            $subtotalCents * 17 + 50,
            100
        );

        $finalCents = $subtotalCents + $taxCents;

        $ticketData = [
            'ScreeningsID' => $screeningId,
            'UsersID' => $userId,
            'Username' => $user['Username'],
            'Title' => $movie['Title'],
            'Price' => number_format($finalCents / 100, 2, '.', ''),
            'Projection_Time' => $screening['Start_time'],
            'Row_Num' => $rowNumber,
            'Seat_Num' => $seatNumber
        ];

        try {
            return $this->ticketDAO->insert($ticketData);
        } catch (PDOException $e) {
            if (
                ($e->errorInfo[0] ?? '') === '23000' &&
                (int)($e->errorInfo[1] ?? 0) === 1062 &&
                str_contains(
                    $e->errorInfo[2] ?? '',
                    'uq_ticket_screening_seat'
                )
            ) {
                throw new RuntimeException(
                    "This seat has already been booked.",
                    409,
                    $e
                );
            }

            throw $e;
        }
    }

    // Keep the original single-seat API while adding an atomic multi-seat purchase.
    private function createMultiple(array $data): bool
    {
        $this->validateRequiredFields($data, ['UsersID', 'ScreeningsID', 'Seats']);

        $screeningId = filter_var($data['ScreeningsID'], FILTER_VALIDATE_INT);
        if ($screeningId === false || $screeningId < 1) {
            throw new InvalidArgumentException('Invalid screening ID.');
        }

        $seats = $data['Seats'];
        if (
            !is_array($seats) || !array_is_list($seats) ||
            count($seats) < 1 || count($seats) > 8
        ) {
            throw new InvalidArgumentException('Choose between 1 and 8 seats.');
        }

        $unique = [];
        foreach ($seats as $seat) {
            if (
                !is_array($seat) ||
                !isset($seat['Row_Num'], $seat['Seat_Num']) ||
                !is_string($seat['Row_Num']) ||
                trim($seat['Row_Num']) === '' ||
                strlen($seat['Row_Num']) > 10 ||
                !is_int($seat['Seat_Num']) ||
                $seat['Seat_Num'] < 1 ||
                $seat['Seat_Num'] > 65535
            ) {
                throw new InvalidArgumentException('Invalid seat selection.');
            }

            $key = $seat['Row_Num'] . ':' . $seat['Seat_Num'];
            if (isset($unique[$key])) {
                throw new InvalidArgumentException('A seat cannot be selected twice.');
            }
            $unique[$key] = [
                'Row_Num' => $seat['Row_Num'],
                'Seat_Num' => $seat['Seat_Num']
            ];
        }

        // Use a consistent insertion order to reduce potential lock conflicts.
        ksort($unique, SORT_STRING);

        // create() validates the actual auditorium and obtains the price from MySQL.
        // Every insert uses the same TicketDAO connection and transaction.
        return $this->ticketDAO->transaction(function () use ($data, $screeningId, $unique): bool {
            foreach ($unique as $seat) {
                $created = $this->create([
                    'UsersID' => (int)$data['UsersID'],
                    'ScreeningsID' => $screeningId,
                    'Row_Num' => $seat['Row_Num'],
                    'Seat_Num' => $seat['Seat_Num']
                ]);
                if (!$created) {
                    throw new RuntimeException('Ticket purchase failed.');
                }
            }
            return true;
        });
    }

    public function cancel(int $ticketId, int $userId): bool
    {
        $this->validateId($ticketId);
        $this->validateId($userId);

        $ticket = $this->ticketDAO->getById($ticketId);

        if (!$ticket) {
            throw new RuntimeException("Ticket not found.");
        }

        if ((int)$ticket['UsersID'] !== $userId) {
            throw new RuntimeException(
                "You cannot cancel another user's ticket."
            );
        }

        return $this->ticketDAO->delete($ticketId);
    }
}
