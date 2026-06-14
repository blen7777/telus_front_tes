# SPEC-FE-005 Authentication Bonus

Status: Validated

## Requirement Source

Cosmos technical test frontend bonus:

- Create login and signup pages with OTP using Google Authenticator, or
- Authenticate using Google OAuth 2.0 for client-side web applications.

## Scope

Optional bonus authentication layer for the Symfony/Twig dashboard.

## Decision

Implement OTP/TOTP with Google Authenticator using Symfony Security and Scheb Two-Factor Bundle.

Reason:

- It does not require external Google Cloud OAuth credentials.
- It demonstrates Symfony Security, password hashing, Doctrine migrations, and two-factor authentication.
- It can be validated locally in XAMPP/Laragon.

## Target Flow

Signup:

- User creates an account with email and password.
- The system hashes the password using Symfony's password hasher.
- The system generates a Google Authenticator secret.
- The user scans the OTP URI with Google Authenticator.
- The user confirms one valid 6-digit code before the account is enabled for dashboard access.

Login:

- User enters email and password.
- If credentials are valid, Symfony starts the second-factor step.
- User enters the Google Authenticator code.
- If the code is valid, the user can access the dashboard.

Dashboard:

- `/` requires an authenticated user with completed two-factor authentication.
- `/signup`, `/login`, `/logout`, `/2fa`, and `/2fa_check` are handled by the auth flow.

## Acceptance Criteria

- Authentication choice is documented before implementation.
- Configuration remains externalized in `.env`.
- Dashboard access can be protected if authentication is implemented.
- Users are stored in a frontend-owned table, separate from backend ETL tables.
- Database changes are delivered through Symfony migrations.
- Login and signup pages are rendered with Twig and Tailwind.
- OTP setup works with Google Authenticator compatible apps.

## Implementation Checklist

- [x] Decide OTP or Google OAuth.
- [x] Create auth spec details.
- [x] Install Symfony Security and 2FA dependencies.
- [x] Create dashboard user entity and repository.
- [x] Create Symfony migration for frontend auth table.
- [x] Implement signup and OTP enrollment.
- [x] Implement login and logout.
- [x] Implement 2FA form.
- [x] Protect dashboard access.
- [x] Add tests or manual validation notes.

## Validation

```bash
composer validate
php bin/console lint:yaml config
php bin/console lint:container
php bin/console lint:twig templates
php bin/console debug:router
php bin/console doctrine:migrations:migrate
```

Result: passed.

Manual HTTP validation:

- `/` redirects to `/login` when unauthenticated.
- `/signup` renders email/password fields, QR code, manual OTP key, and OTP code field.
- Signup succeeds only after a valid Google Authenticator compatible TOTP code.
- `/login` accepts valid email/password credentials.
- `/2fa` is shown after password authentication.
- `/2fa_check` accepts a valid OTP code.
- Dashboard loads after the second factor is completed.

Implementation notes:

- The frontend auth table is `dashboard_users`.
- Frontend migration metadata uses `frontend_migration_versions`.
- A temporary validation user was created during testing and removed after the smoke test.
