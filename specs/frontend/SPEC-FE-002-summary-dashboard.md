# SPEC-FE-002 Summary Dashboard

Status: Validated

## Requirement Source

Cosmos technical test frontend part II, item 1:

- Display the summary information.
- Allow filtering by process data using a dropdown pointed to the header table.

## Scope

Build the first dashboard page that reads backend ETL data from MySQL and renders summary information.

## Data Source

The frontend reads these backend-owned tables:

- `process_runs`
- `summary_rows`

## Acceptance Criteria

- Route `/` displays the dashboard.
- Dashboard reads latest `process_runs` row by default.
- Dashboard displays summary rows grouped by section.
- Empty state appears when no backend process exists.
- Frontend does not mutate backend ETL tables.

## Implementation Checklist

- [x] Create read model/service for dashboard data.
- [x] Create controller.
- [x] Create Twig layout.
- [x] Render summary sections.
- [x] Add empty state.

## Validation

Passed:

```bash
php bin/console lint:container
php bin/console debug:router
```

Observed local result:

- Dashboard route: `/`.
- HTTP status: `200`.
- Latest process date: `2026-06-13`.
- Registered users: `208`.
- ETL detail rows: `208`.
- Summary rows: `38`.
