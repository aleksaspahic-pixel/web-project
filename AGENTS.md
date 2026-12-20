# MULTIPLEX Project Guidelines

## Architecture

- Preserve the Controller, Service and DAO architecture.
- Use FlightPHP for REST API routing.
- Place database operations inside DAO classes.
- Place business logic inside Service classes.
- Use middleware for authentication, authorization,
  logging and error handling.

## Frontend

- Preserve the existing HTML and Tailwind CSS design.
- Use JavaScript and AJAX requests to communicate
  with the backend.
- Do not hardcode dynamic database information.
- Use the existing SPA routing structure.

## Security

- Never expose passwords, JWT secrets or API keys.
- Validate request data on the backend.
- Enforce roles and resource ownership on the backend.
- Use prepared SQL statements.
- Calculate ticket prices on the backend.
- Prevent duplicate seat bookings.
- Preserve transaction consistency.

## Testing

- Test public and protected API endpoints.
- Verify customer and manager permissions.
- Test booking, cancellation and duplicate prevention.
- Verify pricing and screening conflict handling.
- Update the OpenAPI specification when routes change.