<?php

namespace Fooino\Core\Concretes\Json;

use Fooino\Core\Interfaces\Jsonable;
use Illuminate\Http\JsonResponse;

class FooinoJsonHandler implements Jsonable
{
    /**
     * Determine whether a string is valid JSON
     */
    public function is(int|float|string|null|bool|array|object $value): bool
    {
        return is_string(value: $value) && json_validate(json: $value);
    }

    /**
     * Serialize a value to a JSON string, passing through values that are already valid JSON
     */
    public function encode(int|float|string|null|bool|array|object $value, int $flags = 0, int $depth = 512): string|false
    {
        return $this->is(value: $value) ? $value : json_encode(value: $value, flags: $flags, depth: $depth);
    }

    /**
     * Serialize a value to a human-readable JSON string with HTML-safe escaping for display
     */
    public function encodePretty(int|float|string|null|bool|array $value): string
    {
        if (nullIfBlank(value: $value) === null) {

            return '';
        }

        $input = (array) ($this->is(value: $value) ? $this->decodeToArray(json: $value) : $value);

        $encoded = $this->encode(value: $input, flags: JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        return e(value: $encoded);
    }

    /**
     * Convert a JSON string back to its original PHP value
     */
    public function decode(int|float|string|null|bool|array|object $json, bool|null $associative = null, int $depth = 512, int $flags = 0): int|float|string|null|bool|array|object
    {
        return !$this->is(value: $json) ? $json : json_decode(json: $json, associative: $associative, depth: $depth, flags: $flags);
    }

    /**
     * Convert a JSON string to an associative array
     */
    public function decodeToArray(int|float|string|null|bool|array|object $json): array
    {
        return (array) $this->decode(json: $json, associative: true);
    }

    /**
     * Build a JSON HTTP response with a standardized structure for API responses
     */
    public function respond(
        int $status = 200,
        string $message = '',
        array $errors = [],
        array $data = [],
        array $additional = [],
        array $headers = [],
        int $options = 0
    ): JsonResponse {

        $payload = array_merge(
            $this->responseTemplate(),
            [
                'status'     => $status,
                'success'    => $status >= 200 && $status <= 299,
                'message'    => $message,
                'errors'     => $errors,
                'data'       => $data,
                'additional' => $additional,
            ]
        );

        return response()->json(
            data: $payload,
            status: $status,
            headers: $headers,
            options: $options
        );
    }

    /**
     * Get the default structure used for JSON API responses
     */
    public function responseTemplate(): array
    {
        return [
            'status'     => 200,
            'success'    => true,
            'message'    => '',
            'errors'     => [],
            'data'       => [],
            'additional' => []
        ];
    }
}
