<?php

declare(strict_types=1);

namespace Moipayway\Utils;

/**
 * Pagination helper — generator-based auto-pagination for list endpoints.
 */
final class Pagination
{
    /**
     * Create a generator that automatically fetches subsequent pages.
     *
     * @template T
     * @param callable(int): array{data: list<T>, totalPages?: int} $fetcher
     *     Function that accepts a page number and returns a paginated response
     * @return \Generator<int, T, void, void> Yields items from each page
     *
     * @example
     * ```php
     * $items = \Moipayway\Utils\Pagination::paginate(
     *     fn(int $page) => $client->transactions()->list(['page' => (string)$page])
     * );
     *
     * foreach ($items as $item) {
     *     echo $item['reference'] . "\n";
     * }
     * ```
     */
    public static function paginate(callable $fetcher): \Generator
    {
        $currentPage = 1;
        $totalPages = 1;

        do {
            $response = $fetcher($currentPage);
            $totalPages = $response['totalPages'] ?? 1;

            if (isset($response['data']) && is_array($response['data'])) {
                foreach ($response['data'] as $item) {
                    yield $item;
                }
            }

            $currentPage++;
        } while ($currentPage <= $totalPages);
    }

    /**
     * Collect all pages into a single array.
     *
     * @template T
     * @param callable(int): array{data: list<T>, totalPages?: int} $fetcher
     * @return list<T> Array of all items across all pages
     */
    public static function collectAll(callable $fetcher): array
    {
        $items = [];
        foreach (self::paginate($fetcher) as $item) {
            $items[] = $item;
        }
        return $items;
    }
}
