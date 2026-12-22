<?php

declare(strict_types=1);

/*
 * This file is part of the TYPO3 CMS extension "soho".
 *
 * It is free software; you can redistribute it and/or modify it under
 * the terms of the GNU General Public License, either version 2
 * of the License, or any later version.
 */

namespace Specialistaweb\Soho\Service;

/**
 * Pure calculation of the opening status, without TYPO3 or database access.
 *
 * Records are normalized arrays (see OpeningHoursRepository):
 *   normal:     uid, name, text, start, end, hours => [mon => [amf, amt, pmf, pmt], ...]
 *   exceptions: uid, name, text, start, end, hours => [amf, amt, pmf, pmt], pagelink
 *   closed:     uid, name, text, start, end
 *   holiday:    uid, name, text, start, end
 *
 * Dates are compared as calendar days in the PHP default time zone, so daylight saving time
 * changes do not shift any day. Priority for a day: exception > holiday > closed > normal.
 */
final class OpeningHoursCalculator
{
    public const WEEKDAYS = ['mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun'];

    public const STATUS_EXCEPTION = 'exception';
    public const STATUS_HOLIDAY = 'holiday';
    public const STATUS_CLOSED = 'closed';
    public const STATUS_NORMAL = 'normal';
    public const STATUS_NONE = '';

    private readonly \DateTimeImmutable $today;
    private readonly \DateTimeZone $timeZone;

    public function __construct(
        \DateTimeImmutable $today,
        private readonly string $timeFormat = 'H:i',
        private readonly int $lookaheadDays = 92,
    ) {
        $this->timeZone = $today->getTimezone();
        $this->today = $today->setTime(0, 0);
    }

    public function getToday(): \DateTimeImmutable
    {
        return $this->today;
    }

    /**
     * "08:30-12:30 / 15:00-19:00", "08:30-19:00" (continuous) or "" (closed).
     * Times are seconds since midnight, 0 = empty.
     */
    public function formatHours(int $amf, int $amt = 0, int $pmf = 0, int $pmt = 0): string
    {
        $time = fn(int $seconds): string => $seconds > 0 ? gmdate($this->timeFormat, $seconds) : '';
        [$amf, $amt, $pmf, $pmt] = [$time($amf), $time($amt), $time($pmf), $time($pmt)];

        // Continuous opening: morning start and afternoon end only
        if ($amf !== '' && $pmt !== '' && $amt === '' && $pmf === '') {
            return $amf . '-' . $pmt;
        }
        $parts = [];
        if ($amf !== '' && $amt !== '' && $amf !== $amt) {
            $parts[] = $amf . '-' . $amt;
        }
        if ($pmf !== '' && $pmt !== '' && $pmf !== $pmt) {
            $parts[] = $pmf . '-' . $pmt;
        }
        return implode(' / ', $parts);
    }

    /**
     * Hours of a normal record for one weekday ("mon" … "sun").
     */
    public function formatWeekdayHours(array $normal, string $weekday): string
    {
        $hours = $normal['hours'][$weekday] ?? [0, 0, 0, 0];
        return $this->formatHours((int)$hours[0], (int)$hours[1], (int)$hours[2], (int)$hours[3]);
    }

    public function getWeekday(\DateTimeImmutable $day): string
    {
        return self::WEEKDAYS[(int)$day->format('N') - 1];
    }

    /**
     * Status for today, as shown by the short view.
     *
     * @return array{status: string, items: list<array>, hours: string, open: bool, reopen: ?\DateTimeImmutable}
     */
    public function getTodayStatus(array $records): array
    {
        $result = ['status' => self::STATUS_NONE, 'items' => [], 'hours' => '', 'open' => false, 'reopen' => null];

        $exceptions = $this->coveringToday($records['exceptions'] ?? []);
        if ($exceptions !== []) {
            // Like version 8: every exception of the day is listed, the hours of the last one are shown
            $last = end($exceptions);
            $hours = $last['hours'] ?? [0, 0, 0, 0];
            $result['status'] = self::STATUS_EXCEPTION;
            $result['items'] = $exceptions;
            $result['hours'] = $this->formatHours((int)$hours[0], (int)$hours[1], (int)$hours[2], (int)$hours[3]);
        } elseif (($holiday = $this->firstEnding($this->coveringToday($records['holiday'] ?? []))) !== null) {
            $result['status'] = self::STATUS_HOLIDAY;
            $result['items'] = [$holiday];
        } elseif (($closed = $this->firstEnding($this->coveringToday($records['closed'] ?? []))) !== null) {
            $result['status'] = self::STATUS_CLOSED;
            $result['items'] = [$closed];
        } elseif (($normal = $this->firstEnding($this->coveringToday($records['normal'] ?? []))) !== null) {
            $result['status'] = self::STATUS_NORMAL;
            $result['items'] = [$normal];
            $result['hours'] = $this->formatWeekdayHours($normal, $this->getWeekday($this->today));
        }

        $result['open'] = $result['hours'] !== '';
        if (!$result['open'] && $result['status'] !== self::STATUS_NONE) {
            $result['reopen'] = $this->getReopenDate($records);
        }
        return $result;
    }

    /**
     * First open day within the lookahead window (today included), or null.
     */
    public function getReopenDate(array $records): ?\DateTimeImmutable
    {
        $open = $this->getOpenDays($records);
        foreach ($open as $index => $isOpen) {
            if ($isOpen) {
                return $this->today->modify('+' . $index . ' days');
            }
        }
        return null;
    }

    /**
     * Open (true) / closed (false) for each day of the lookahead window, index 0 = today.
     *
     * @return array<int, bool>
     */
    public function getOpenDays(array $records): array
    {
        $days = array_fill(0, max(1, $this->lookaheadDays), false);
        $last = count($days) - 1;

        foreach ($records['normal'] ?? [] as $normal) {
            $openWeekdays = [];
            foreach (self::WEEKDAYS as $weekday) {
                $openWeekdays[$weekday] = $this->formatWeekdayHours($normal, $weekday) !== '';
            }
            foreach ($this->dayRange($normal, $last) as $index) {
                if (!$days[$index] && $openWeekdays[$this->getWeekday($this->today->modify('+' . $index . ' days'))]) {
                    $days[$index] = true;
                }
            }
        }
        foreach (['holiday', 'closed'] as $type) {
            foreach ($records[$type] ?? [] as $record) {
                foreach ($this->dayRange($record, $last) as $index) {
                    $days[$index] = false;
                }
            }
        }
        foreach ($records['exceptions'] ?? [] as $exception) {
            $hours = $exception['hours'] ?? [0, 0, 0, 0];
            $isOpen = $this->formatHours((int)$hours[0], (int)$hours[1], (int)$hours[2], (int)$hours[3]) !== '';
            foreach ($this->dayRange($exception, $last) as $index) {
                $days[$index] = $isOpen;
            }
        }
        return $days;
    }

    public function coversToday(array $record): bool
    {
        [$start, $end] = $this->dayIndexes($record);
        return $start <= 0 && $end >= 0;
    }

    /**
     * Calendar day of a timestamp (midnight, default time zone).
     */
    public function toDay(int $timestamp): \DateTimeImmutable
    {
        return (new \DateTimeImmutable('@' . $timestamp))->setTimezone($this->timeZone)->setTime(0, 0);
    }

    /**
     * @return list<array>
     */
    private function coveringToday(array $records): array
    {
        return array_values(array_filter($records, fn(array $record): bool => $this->coversToday($record)));
    }

    private function firstEnding(array $records): ?array
    {
        $first = null;
        foreach ($records as $record) {
            if ($first === null || (int)$record['end'] < (int)$first['end']) {
                $first = $record;
            }
        }
        return $first;
    }

    /**
     * Indexes (0 = today) of the days of a record inside the window [0, $last].
     *
     * @return iterable<int>
     */
    private function dayRange(array $record, int $last): iterable
    {
        [$start, $end] = $this->dayIndexes($record);
        $start = max(0, $start);
        $end = min($last, $end);
        for ($index = $start; $index <= $end; $index++) {
            yield $index;
        }
    }

    /**
     * Start and end of a record as day offsets from today. An end before the start means a single day.
     *
     * @return array{int, int}
     */
    private function dayIndexes(array $record): array
    {
        $start = $this->dayOffset((int)($record['start'] ?? 0));
        $end = $this->dayOffset((int)($record['end'] ?? 0));
        return [$start, max($start, $end)];
    }

    private function dayOffset(int $timestamp): int
    {
        return (int)$this->today->diff($this->toDay($timestamp))->format('%r%a');
    }
}
