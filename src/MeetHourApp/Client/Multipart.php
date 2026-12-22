<?php

namespace MeetHourApp\Client;

/**
 * Builds the multipart/form-data parts of a request that carries a file.
 *
 * Other fields go as form fields the API reads like JSON: nested arrays in bracket notation (questions[0][label]),
 * true/false as 1/0, and null or an empty list as an empty value, which the API reads as null (price null = free,
 * reminders empty = none).
 *
 * @internal
 */
final class Multipart
{
    /**
     * @param array<string, mixed>  $body
     * @param array<string, Upload> $files
     * @return list<array<string, mixed>>
     */
    public static function parts(array $body, array $files): array
    {
        $parts = [];
        foreach ($body as $name => $value) {
            if (isset($files[$name])) {
                continue;
            }
            self::field($parts, (string) $name, $value);
        }
        foreach ($files as $name => $file) {
            $part = ['name' => $name, 'contents' => $file->stream(), 'filename' => $file->getFilename()];
            if ($file->getContentType() !== null) {
                $part['headers'] = ['Content-Type' => $file->getContentType()];
            }
            $parts[] = $part;
        }

        return $parts;
    }

    /**
     * @param list<array<string, mixed>> $parts
     * @param mixed                      $value
     */
    private static function field(array &$parts, string $name, $value): void
    {
        if (is_object($value)) {
            $value = $value instanceof \JsonSerializable ? $value->jsonSerialize() : get_object_vars($value);
        }
        if (is_array($value)) {
            if ($value === []) {
                $parts[] = ['name' => $name, 'contents' => ''];

                return;
            }
            foreach ($value as $key => $item) {
                self::field($parts, $name . '[' . $key . ']', $item);
            }

            return;
        }
        if (is_bool($value)) {
            $value = $value ? '1' : '0';
        }
        $parts[] = ['name' => $name, 'contents' => $value === null ? '' : (string) $value];
    }
}
