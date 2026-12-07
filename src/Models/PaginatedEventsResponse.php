<?php

declare(strict_types=1);

namespace HeloEmail\Sdk\Models;

final class PaginatedEventsResponse
{
    public function __construct(
        public readonly float $totalCount,
        /** @var list<ActivityEvent> */
        public readonly array $results,
        /** Pagination cursor for the next page; absent when there are no more results. */
        public readonly ?string $cursor = null,
        /** Deprecated, use `cursor`. Only present so older clients can detect a next page. */
        public readonly ?int $after = null,
    ) {
    }

    /**
     * Builds the model from a decoded JSON response.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            totalCount: $data['totalCount'],
            results: array_map(static fn ($item) => ActivityEvent::fromArray($item), $data['results']),
            cursor: $data['cursor'] ?? null,
            after: $data['after'] ?? null,
        );
    }
}
