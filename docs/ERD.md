# Entity Relationship Diagram

```mermaid
erDiagram
    CINEMAS ||--o{ AUDITORIUMS : contains
    CINEMAS ||--o{ STAFF : employs
    AUDITORIUMS ||--o{ SEATS : contains
    AUDITORIUMS ||--o{ SCREENINGS : hosts
    MOVIES ||--o{ SCREENINGS : scheduled_for
    SCREENINGS ||--o{ TICKET : includes
    USERS ||--o{ TICKET : purchases

    CINEMAS {
        int CinemasID PK
        varchar city
        varchar Address
        varchar Director
        int Num_Of_Auditoriums
    }

    AUDITORIUMS {
        int AuditoriumsID PK
        int CinemasID FK
        int Auditorium_No
    }

    SEATS {
        int SeatsID PK
        int AuditoriumsID FK
        varchar Row_No
        int Seat_Num
        boolean Is_Premium
    }

    MOVIES {
        int MoviesID PK
        varchar Title
        varchar Producer
        text Actors
        text Description
        varchar Genre
        int Duration
    }

    SCREENINGS {
        int ScreeningsID PK
        int AuditoriumsID FK
        int MoviesID FK
        date Projection_Date
        datetime Start_time
        decimal price
    }

    USERS {
        int UsersID PK
        varchar Name
        varchar Surname
        varchar Username
        varchar Password
        varchar E_mail
        varchar Phone
    }

    STAFF {
        int StaffID PK
        int CinemasID FK
        varchar Name
        varchar Surname
        varchar Job_Title
        varchar Username
        varchar password
        varchar E_mail
        varchar Phone
    }

    TICKET {
        int TicketID PK
        int ScreeningsID FK
        int UsersID FK
        varchar Username
        varchar Title
        decimal Price
        datetime Projection_Time
        varchar Row_Num
        int Seat_Num
    }
```

Seats are uniquely identified by auditorium,
row and seat number.

Tickets are uniquely constrained by screening,
row and seat number to prevent double booking.