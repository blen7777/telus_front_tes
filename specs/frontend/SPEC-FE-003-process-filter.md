# SPEC-FE-003 Process Filter

Status: Validated

## Requirement Source

Cosmos technical test frontend part II, item 1:

- Allow filter by process data using a drop list pointed to the header table.

## Scope

Add a process dropdown sourced from `process_runs`.

## Acceptance Criteria

- Dropdown lists available process dates.
- Selecting a process reloads dashboard data for that process.
- Invalid process ids fall back to the latest process or show an empty state.
- Selected process remains selected after reload.
- Dashboard summary data changes according to the selected process.

## Implementation Checklist

- [x] Query process options.
- [x] Add dropdown to Twig.
- [x] Read selected process id from query string.
- [x] Validate selected process exists.

## Validation

```bash
php bin/console lint:container
```

Result: passed.

```bash
Invoke-WebRequest http://127.0.0.1:8010/
Invoke-WebRequest "http://127.0.0.1:8010/?process=5"
Invoke-WebRequest "http://127.0.0.1:8010/?process=999999"
```

Result:

- Dashboard returns HTTP 200.
- Process dropdown is rendered.
- Selected process remains selected after reload.
- Invalid process id falls back to the latest available process and shows a warning.
