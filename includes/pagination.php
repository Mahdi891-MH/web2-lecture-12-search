<?php
require_once __DIR__ . '/search.php';
const PAGE_SIZES = [5, 10, 20, 50];

function paginationOptions(array $input): array
{
    $page = filter_var($input['page'] ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $perPage = filter_var($input['per_page'] ?? 10, FILTER_VALIDATE_INT);
    $sort = $input['sort'] ?? 'created_at';
    $direction = $input['direction'] ?? 'DESC';
    return [
        'page' => $page === false ? 1 : $page,
        'per_page' => in_array($perPage, PAGE_SIZES, true) ? $perPage : 10,
        'sort' => in_array($sort, ['name', 'created_at'], true) ? $sort : 'created_at',
        'direction' => in_array($direction, ['ASC', 'DESC'], true) ? $direction : 'DESC',
        'q' => searchTerm($input['q'] ?? ''),
        'department' => departmentFilter($input['department'] ?? ''),
        'scope' => searchScope($input['scope'] ?? 'all'),
    ];
}

function pagination(int $total, int $perPage, int $requestedPage): array
{
    if ($total < 0 || $perPage < 1) throw new InvalidArgumentException('Invalid pagination values.');
    $totalPages = intdiv($total, $perPage) + ($total % $perPage !== 0 ? 1 : 0);
    $page = min(max(1, $requestedPage), max(1, $totalPages));
    $offset = ($page - 1) * $perPage;
    return [
        'total' => $total, 'total_pages' => $totalPages, 'page' => $page,
        'per_page' => $perPage, 'offset' => $offset,
        'first' => $total === 0 ? 0 : $offset + 1,
        'last' => min($total, $offset + $perPage),
    ];
}

function pageWindow(int $page, int $totalPages): array
{
    if ($totalPages === 0) return [];
    $start = max(1, min($page - 2, $totalPages - 4));
    return range($start, min($totalPages, $start + 4));
}

function pageUrl(array $options, int $page): string
{
    $options['page'] = $page;
    return 'index.php?' . http_build_query($options, '', '&', PHP_QUERY_RFC3986);
}

function pageControl(string $label, int $page, bool $enabled, array $options): void
{
    if ($enabled) echo '<a href="' . e(pageUrl($options, $page)) . '">' . e($label) . '</a>';
    else echo '<span class="disabled" aria-disabled="true">' . e($label) . '</span>';
}

function renderPagination(array $state, array $options): void
{
    $page = $state['page']; $last = $state['total_pages'];
    if ($last === 0) return;
    echo '<nav class="pagination" aria-label="Student pages">';
    pageControl('First', 1, $page > 1, $options);
    pageControl('Previous', $page - 1, $page > 1, $options);
    foreach (pageWindow($page, $last) as $number) {
        if ($number === $page) echo '<span class="current" aria-current="page">' . $number . '</span>';
        else pageControl((string) $number, $number, true, $options);
    }
    pageControl('Next', $page + 1, $page < $last, $options);
    pageControl('Last', $last, $page < $last, $options);
    echo '</nav>';
}
