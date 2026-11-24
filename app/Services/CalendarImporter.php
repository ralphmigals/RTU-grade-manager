<?php

namespace App\Services;

use Carbon\CarbonImmutable;
use DateTimeZone;

class CalendarImporter
{
    private const MAX_EVENTS = 500;

    /**
     * Parse an iCalendar file into event arrays.
     *
     * @return array<int, array{uid: string, title: string, description: ?string, location: ?string, starts_at: CarbonImmutable, ends_at: CarbonImmutable, all_day: bool}>
     */
    public function parse(string $contents): array
    {
        $lines = preg_replace("/\r\n|\r/", "\n", $contents) ?? '';
        $unfolded = [];

        foreach (explode("\n", $lines) as $line) {
            $firstCharacter = $line[0] ?? '';

            if ($firstCharacter === ' ' || $firstCharacter === "\t") {
                $lastIndex = array_key_last($unfolded);

                if ($lastIndex !== null) {
                    $unfolded[$lastIndex] .= substr($line, 1);
                }

                continue;
            }

            $unfolded[] = $line;
        }

        $events = [];
        $current = null;

        foreach ($unfolded as $line) {
            $separator = strpos($line, ':');

            if ($separator === false) {
                continue;
            }

            $parts = explode(';', substr($line, 0, $separator));
            $name = strtoupper(array_shift($parts));
            $value = substr($line, $separator + 1);
            $parameters = [];

            foreach ($parts as $part) {
                if (str_contains($part, '=')) {
                    [$key, $parameterValue] = explode('=', $part, 2);
                    $parameters[strtoupper($key)] = trim($parameterValue, '"');
                }
            }

            if ($name === 'BEGIN' && strtoupper($value) === 'VEVENT') {
                $current = [
                    'uid' => null,
                    'title' => null,
                    'description' => null,
                    'location' => null,
                    'start' => null,
                    'end' => null,
                    'all_day' => false,
                ];

                continue;
            }

            if ($name === 'END' && strtoupper($value) === 'VEVENT') {
                if ($current !== null) {
                    $event = $this->finalizeEvent($current);

                    if ($event !== null) {
                        $events[] = $event;
                    }
                }

                $current = null;

                if (count($events) >= self::MAX_EVENTS) {
                    break;
                }

                continue;
            }

            if ($current === null) {
                continue;
            }

            switch ($name) {
                case 'UID':
                    $current['uid'] = $this->unescapeText($value);

                    break;
                case 'SUMMARY':
                    $current['title'] = $this->unescapeText($value);

                    break;
                case 'DESCRIPTION':
                    $current['description'] = $this->unescapeText($value);

                    break;
                case 'LOCATION':
                    $current['location'] = $this->unescapeText($value);

                    break;
                case 'DTSTART':
                    $current['start'] = $this->parseDate($value, $parameters);
                    $current['all_day'] = ($parameters['VALUE'] ?? '') === 'DATE' || preg_match('/^\d{8}$/', $value) === 1;

                    break;
                case 'DTEND':
                    $current['end'] = $this->parseDate($value, $parameters);

                    break;
            }
        }

        return $events;
    }

    /**
     * Parse a single iCalendar date-time value.
     *
     * @param  array<string, string>  $parameters
     */
    private function parseDate(string $value, array $parameters): ?CarbonImmutable
    {
        $timezone = $parameters['TZID'] ?? 'UTC';

        if (str_ends_with($value, 'Z')) {
            $value = substr($value, 0, -1);
            $timezone = 'UTC';
        }

        if (! in_array($timezone, DateTimeZone::listIdentifiers(), true)) {
            $timezone = 'UTC';
        }

        if (($parameters['VALUE'] ?? '') === 'DATE' || preg_match('/^\d{8}$/', $value) === 1) {
            return CarbonImmutable::createFromFormat('!Ymd', $value, $timezone) ?: null;
        }

        foreach (['!Ymd\THis', '!Y-m-d\TH:i:sP', '!Y-m-d H:i:s'] as $format) {
            $date = CarbonImmutable::createFromFormat($format, $value, $timezone);

            if ($date instanceof CarbonImmutable) {
                return $date;
            }
        }

        return null;
    }

    /**
     * Finish a parsed event and supply sensible defaults.
     *
     * @param  array{uid: ?string, title: ?string, description: ?string, location: ?string, start: ?CarbonImmutable, end: ?CarbonImmutable, all_day: bool}  $event
     * @return array{uid: string, title: string, description: ?string, location: ?string, starts_at: CarbonImmutable, ends_at: CarbonImmutable, all_day: bool}|null
     */
    private function finalizeEvent(array $event): ?array
    {
        if ($event['start'] === null) {
            return null;
        }

        $startsAt = $event['start'];
        $endsAt = $event['end'] ?? $startsAt->addHour();

        if ($endsAt < $startsAt) {
            $endsAt = $startsAt->addHour();
        }

        $title = $event['title'] ?: '(bez nosaukuma)';

        return [
            'uid' => $event['uid'] ?: md5($title.'|'.$startsAt->toIso8601String()),
            'title' => $title,
            'description' => $event['description'],
            'location' => $event['location'],
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
            'all_day' => $event['all_day'],
        ];
    }

    /**
     * Unescape iCalendar text values.
     */
    private function unescapeText(string $value): string
    {
        return preg_replace_callback(
            '/\\\\([nN,;\\\\])/',
            fn (array $matches): string => match ($matches[1]) {
                'n', 'N' => "\n",
                '\\' => '\\',
                default => $matches[1],
            },
            $value,
        ) ?? $value;
    }
}
