# SPEC-FE-006 Tailwind UI Standard

Status: Validated

## Requirement Source

Project working standard:

- Frontend UI should be modern, maintainable, and consistent.
- All implementation must be backed by specs.

## Scope

Adopt Tailwind CSS utility classes as the styling standard for the frontend dashboard.

## Decision

Use Tailwind Browser CDN for the technical test implementation.

Reason:

- Keeps the Symfony MVC/Twig deployment simple for XAMPP/Laragon.
- Avoids adding a Node build pipeline before the mandatory dashboard features are complete.
- Can be replaced later with a production Tailwind build if required.

## Acceptance Criteria

- Base layout loads Tailwind.
- Dashboard templates use Tailwind utility classes.
- Old custom CSS block is removed.
- README documents the Tailwind decision.
- UI remains responsive on desktop and mobile.

## Implementation Checklist

- [x] Add Tailwind browser script in base layout.
- [x] Convert dashboard layout to Tailwind classes.
- [x] Keep semantic HTML structure.
- [x] Update README.
- [x] Validate route renders.

## Validation

```bash
php bin/console lint:container
```

Result: passed.

```bash
Invoke-WebRequest http://127.0.0.1:8010/
```

Result:

- Dashboard returns HTTP 200.
- Base layout loads `@tailwindcss/browser@4`.
- Dashboard uses Tailwind utility classes.
- Process filter and summary sections remain usable after the style migration.
