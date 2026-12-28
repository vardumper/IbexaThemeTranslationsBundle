<?php

declare(strict_types=1);

namespace vardumper\IbexaThemeTranslationsBundle\Twig;

/**
 * Substitutes {{ variable }} placeholders in a translation value from the
 * Twig context.
 *
 * Only plain variable paths are supported (e.g. {{ name }}, {{ user.name }},
 * {{ items[0] }}). Anything else (filters, function calls, operators, …) is
 * left untouched, so translation values — user-entered DB content — can never
 * execute Twig code, only read context data. A placeholder whose path does
 * not resolve to a printable value is also left untouched, keeping the
 * missing value visible instead of silently rendering an empty string.
 */
final class PlaceholderInterpolator
{
    /**
     * Matches {{ <variable path> }} where a path is a root name followed by
     * any number of .segment or [index] / ['key'] / ["key"] accessors.
     */
    private const PLACEHOLDER_PATTERN = '/\{\{\s*([A-Za-z_][A-Za-z0-9_]*(?:\.[A-Za-z0-9_]+|\[(?:-?\d+|\'[^\']*\'|"[^"]*")\])*)\s*\}\}/';

    public function interpolate(string $value, array $context): string
    {
        if (!str_contains($value, '{{')) {
            return $value;
        }

        $result = preg_replace_callback(
            self::PLACEHOLDER_PATTERN,
            fn (array $matches): string => $this->resolve($matches[1], $context) ?? $matches[0],
            $value,
        );

        return $result ?? $value;
    }

    /**
     * Resolves a variable path against the context and stringifies it,
     * or returns null when the path does not resolve to a printable value.
     */
    private function resolve(string $path, array $context): ?string
    {
        $segments = $this->parsePath($path);
        if ($segments === null || !array_key_exists($segments[0], $context)) {
            return null;
        }

        $current = $context[$segments[0]];
        foreach (array_slice($segments, 1) as $segment) {
            $current = $this->access($current, $segment);
            if ($current === self::MISSING) {
                return null;
            }
        }

        return $this->stringify($current);
    }

    /**
     * @return list<int|string>|null
     */
    private function parsePath(string $path): ?array
    {
        $segments = [];
        $offset = 0;
        $length = strlen($path);

        // Root variable name.
        if (!preg_match('/\G([A-Za-z_][A-Za-z0-9_]*)/', $path, $matches, 0, $offset)) {
            return null;
        }
        $segments[] = $matches[1];
        $offset += strlen($matches[1]);

        while ($offset < $length) {
            if ($path[$offset] === '.') {
                if (!preg_match('/\G\.([A-Za-z0-9_]+)/', $path, $matches, 0, $offset)) {
                    return null;
                }
                $segments[] = $matches[1];
                $offset += strlen($matches[0]);
            } elseif ($path[$offset] === '[') {
                if (!preg_match('/\G\[(-?\d+|\'[^\']*\'|"[^"]*")\]/', $path, $matches, 0, $offset)) {
                    return null;
                }
                $raw = $matches[1];
                $segments[] = $raw[0] === "'" || $raw[0] === '"'
                    ? trim($raw, "'\"")
                    : (int) $raw;
                $offset += strlen($matches[0]);
            } else {
                return null;
            }
        }

        return $segments;
    }

    private const MISSING = "\0missing\0";

    private function access(mixed $current, int|string $segment): mixed
    {
        if (is_array($current)) {
            return array_key_exists($segment, $current) ? $current[$segment] : self::MISSING;
        }

        if (is_object($current)) {
            try {
                $property = new \ReflectionProperty($current, (string) $segment);
            } catch (\ReflectionException) {
                $property = null;
            }
            if ($property?->isPublic() && $property->isInitialized($current)) {
                return $property->getValue($current);
            }

            foreach (['get', 'is', 'has'] as $prefix) {
                $method = $prefix . ucfirst((string) $segment);
                if (method_exists($current, $method)) {
                    return $current->{$method}();
                }
            }

            if (method_exists($current, (string) $segment)) {
                return $current->{$segment}();
            }
        }

        return self::MISSING;
    }

    private function stringify(mixed $value): ?string
    {
        return match (true) {
            is_string($value) => $value,
            is_int($value), is_float($value) => (string) $value,
            is_bool($value) => $value ? '1' : '',
            $value === null => '',
            $value instanceof \Stringable => (string) $value,
            default => null,
        };
    }
}
