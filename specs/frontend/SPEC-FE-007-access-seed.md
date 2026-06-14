# SPEC-FE-007 Access Seed

Status: Validated

## Requirement Source

Project delivery support:

- Seed the initial dashboard access users for a fresh installation.
- Document how to run the seed during setup.

## Scope

Create a Doctrine fixtures seed for the frontend authentication table.

## Acceptance Criteria

- The project can seed initial access users on a fresh install.
- The seed is idempotent and can be re-run without duplicating users.
- Seeded users can log in with password + OTP.
- README documents the seed command and the seeded demo accounts.

## Implementation Checklist

- [x] Install Doctrine Fixtures Bundle.
- [x] Create a seed fixture for `dashboard_users`.
- [x] Make the seed idempotent.
- [x] Document the seed command in README.
- [x] Document the demo credentials in README.

## Validation

```bash
php bin/console doctrine:fixtures:load --no-interaction
php bin/console doctrine:query:sql "SELECT email, otp_enabled FROM dashboard_users ORDER BY email"
```

Result: passed.

Seeded accounts:

- `demo.user@example.test`
- `admin.user@example.test`
