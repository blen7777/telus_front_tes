# SPEC-FE-004 Summary Charts

Status: Validated

## Requirement Source

Cosmos technical test frontend part II, item 2:

- Add at least two charts showing the summary information.

## Scope

Render at least two charts using dashboard summary data.

## Initial Chart Plan

- Gender totals chart.
- Operating system totals chart.

Optional:

- Age range by gender chart.
- City by gender chart.

## Acceptance Criteria

- Dashboard shows at least two charts.
- Charts are based on `summary_rows`.
- Charts handle empty data.
- Charts are readable on desktop and mobile.

## Implementation Checklist

- [x] Choose chart rendering method.
- [x] Prepare chart datasets in PHP.
- [x] Render two charts in Twig.
- [x] Validate responsive layout.

## Validation

```bash
php -l src/Service/Dashboard/DashboardDataProvider.php
php bin/console lint:container
```

Result: passed.

```bash
Invoke-WebRequest http://127.0.0.1:8010/
```

Result:

- Dashboard returns HTTP 200.
- Gender Distribution chart is rendered.
- Operating System Distribution chart is rendered.
- Charts use summary rows from the selected process.
- Empty chart data is handled with an inline empty state.
