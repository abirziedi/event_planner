# GDP-19 — Event registration and cancellation traceability

## Jira Story

[GDP-19 — S’inscrire et se désinscrire d’un événement](https://ziediabir443.atlassian.net/browse/GDP-19)

Git branch: `feature/GDP-19-inscription-evenement`

This note records the existing application behavior linked to GDP-19. It documents the current implementation; it does not change application code.

## Existing behavior

- Authenticated users submit a registration through `POST /events/{event}/register`.
- The registration handler rejects unauthenticated users, duplicate registrations, and events with no available places. On success it creates a `Registration` for the user and event.
- Available capacity is calculated by `Event::getAvailablePlacesAttribute()` as the event capacity minus registrations, with a minimum of zero.
- An authenticated user can cancel an existing registration. The handler reports an error when no matching registration exists and deletes the registration when found.
- Authenticated users can view their registrations at `GET /my-registrations`.

## Traceable implementation

- [RegistrationController.php](../app/Http/Controllers/RegistrationController.php) — registration, cancellation, and the user's registration list.
- [Event.php](../app/Models/Event.php) — duplicate-registration and available-place checks.
- [Registration.php](../app/Models/Registration.php) — registration-to-user and registration-to-event model.
- [web.php](../routes/web.php) — authenticated routes for registration operations.

## Acceptance scenarios reflected in GDP-19

- Given an authenticated user, an event with an available place, and no existing registration, when registration is submitted, then one registration is created.
- Given the user is already registered, when they submit another registration, then the duplicate is rejected.
- Given an event has no available places, when registration is submitted, then it is rejected and no registration is created.
- Given the user has a registration, when they cancel it, then that registration is removed.
- Given no registration exists for that user and event, when cancellation is requested, then an error is returned and no data is changed.
