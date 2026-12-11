<?php

declare(strict_types=1);

namespace HeloEmail\Sdk\Models;

/** A custom HTTP header to include in webhook deliveries. */
final class WebhookHeader
{
    public function __construct(
        /**
         * Header name. Must start with X-Customer- (e.g. X-Customer-Id), and can't exceed 100
         * characters.
         */
        public readonly string $name,
        /** Header value. Can't exceed 4,000 characters. */
        public readonly string $value,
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
            name: $data['name'],
            value: $data['value'],
        );
    }
}
