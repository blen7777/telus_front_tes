<?php

namespace App\Service\Dashboard;

use Doctrine\DBAL\Connection;

final class DashboardDataProvider
{
    public function __construct(
        private readonly Connection $connection,
    ) {
    }

    /**
     * @return array{
     *     process: array<string, mixed>|null,
     *     processes: list<array<string, mixed>>,
     *     selected_process_id: int|null,
     *     invalid_selection: bool,
     *     sections: array<string, list<array<string, mixed>>>,
     *     charts: array<string, array{title: string, total: int, rows: list<array{label: string, count: int, percentage: float}>}>,
     *     totals: array<string, int>
     * }
     */
    public function dashboard(?int $processId = null): array
    {
        $processes = $this->processOptions();
        $invalidSelection = false;
        $process = null;

        if (null !== $processId) {
            $process = $this->processById($processId);
            $invalidSelection = null === $process;
        }

        if (null === $process) {
            $process = $this->latestProcess();
        }

        if (null === $process) {
            return [
                'process' => null,
                'processes' => $processes,
                'selected_process_id' => null,
                'invalid_selection' => $invalidSelection,
                'sections' => [],
                'charts' => $this->buildCharts([]),
                'totals' => ['users' => 0, 'summary_rows' => 0, 'etl_rows' => 0],
            ];
        }

        $summaryRows = $this->connection->fetchAllAssociative(
            'SELECT section, label, male_count, female_count, other_count, total_count, sort_order
             FROM summary_rows
             WHERE process_run_id = :process_run_id
             ORDER BY sort_order ASC',
            ['process_run_id' => $process['id']]
        );

        $sections = [];

        foreach ($summaryRows as $row) {
            $section = (string) $row['section'];
            $sections[$section][] = $row;
        }

        $etlRowsCount = (int) $this->connection->fetchOne(
            'SELECT COUNT(*) FROM etl_users WHERE process_run_id = :process_run_id',
            ['process_run_id' => $process['id']]
        );

        return [
            'process' => $process,
            'processes' => $processes,
            'selected_process_id' => (int) $process['id'],
            'invalid_selection' => $invalidSelection,
            'sections' => $sections,
            'charts' => $this->buildCharts($sections),
            'totals' => [
                'users' => $this->extractUsersTotal($sections),
                'summary_rows' => count($summaryRows),
                'etl_rows' => $etlRowsCount,
            ],
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function processOptions(): array
    {
        return $this->connection->fetchAllAssociative(
            'SELECT id, process_date, status, created_at
             FROM process_runs
             ORDER BY process_date DESC, id DESC'
        );
    }

    /**
     * @return array<string, mixed>|null
     */
    private function processById(int $processId): ?array
    {
        $process = $this->connection->fetchAssociative(
            'SELECT id, process_date, status, raw_file, etl_file, summary_file, started_at, finished_at
             FROM process_runs
             WHERE id = :id
             LIMIT 1',
            ['id' => $processId]
        );

        return false === $process ? null : $process;
    }

    /**
     * @return array<string, mixed>|null
     */
    private function latestProcess(): ?array
    {
        $process = $this->connection->fetchAssociative(
            'SELECT id, process_date, status, raw_file, etl_file, summary_file, started_at, finished_at
             FROM process_runs
             ORDER BY process_date DESC, id DESC
             LIMIT 1'
        );

        return false === $process ? null : $process;
    }

    /**
     * @param array<string, list<array<string, mixed>>> $sections
     *
     * @return array<string, array{title: string, total: int, rows: list<array{label: string, count: int, percentage: float}>}>
     */
    private function buildCharts(array $sections): array
    {
        return [
            'gender' => [
                'title' => 'Gender Distribution',
                ...$this->totalCountChart($sections['gender'] ?? []),
            ],
            'os' => [
                'title' => 'Operating System Distribution',
                ...$this->totalCountChart($sections['os'] ?? []),
            ],
        ];
    }

    /**
     * @param list<array<string, mixed>> $rows
     *
     * @return array{total: int, rows: list<array{label: string, count: int, percentage: float}>}
     */
    private function totalCountChart(array $rows): array
    {
        $total = 0;
        $chartRows = [];

        foreach ($rows as $row) {
            $count = (int) ($row['total_count'] ?? 0);
            $total += $count;
            $chartRows[] = [
                'label' => (string) ($row['label'] ?? ''),
                'count' => $count,
                'percentage' => 0.0,
            ];
        }

        if ($total > 0) {
            foreach ($chartRows as $index => $row) {
                $chartRows[$index]['percentage'] = round(($row['count'] / $total) * 100, 1);
            }
        }

        return [
            'total' => $total,
            'rows' => $chartRows,
        ];
    }

    /**
     * @param array<string, list<array<string, mixed>>> $sections
     */
    private function extractUsersTotal(array $sections): int
    {
        foreach ($sections['register'] ?? [] as $row) {
            if (($row['label'] ?? null) === 'users') {
                return (int) ($row['total_count'] ?? 0);
            }
        }

        return 0;
    }
}
