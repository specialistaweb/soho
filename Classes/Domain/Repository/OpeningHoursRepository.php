<?php

declare(strict_types=1);

/*
 * This file is part of the TYPO3 CMS extension "soho".
 *
 * It is free software; you can redistribute it and/or modify it under
 * the terms of the GNU General Public License, either version 2
 * of the License, or any later version.
 */

namespace Specialistaweb\Soho\Domain\Repository;

use Specialistaweb\Soho\Service\OpeningHoursCalculator;
use TYPO3\CMS\Core\Database\Connection;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Database\Query\Restriction\FrontendRestrictionContainer;

/**
 * Reads the opening hours records with one query per table (4 in total), only the needed
 * columns and only records that end today or later. Rows are returned as plain arrays:
 * no Extbase object mapping. Hidden, deleted, start/end time and workspace restrictions apply.
 */
final class OpeningHoursRepository
{
    public const TABLE_NORMAL = 'tx_soho_domain_model_normal';
    public const TABLE_EXCEPTIONS = 'tx_soho_domain_model_exceptions';
    public const TABLE_CLOSED = 'tx_soho_domain_model_closed';
    public const TABLE_HOLIDAY = 'tx_soho_domain_model_holiday';

    public const TABLES = [self::TABLE_NORMAL, self::TABLE_EXCEPTIONS, self::TABLE_CLOSED, self::TABLE_HOLIDAY];

    /**
     * Safety limit of records per table.
     */
    private const LIMIT = 200;

    public function __construct(private readonly ConnectionPool $connectionPool) {}

    /**
     * @param list<int> $storagePids
     * @param list<int> $holidayPids additional pages for shared holidays
     * @return array{normal: list<array>, exceptions: list<array>, closed: list<array>, holiday: list<array>}
     */
    public function findCurrent(array $storagePids, array $holidayPids, int $fromTimestamp): array
    {
        $records = ['normal' => [], 'exceptions' => [], 'closed' => [], 'holiday' => []];
        if ($storagePids === [] && $holidayPids === []) {
            return $records;
        }

        $hourFields = [];
        foreach (OpeningHoursCalculator::WEEKDAYS as $weekday) {
            array_push($hourFields, $weekday . 'amf', $weekday . 'amt', $weekday . 'pmf', $weekday . 'pmt');
        }

        if ($storagePids !== []) {
            foreach ($this->fetch(self::TABLE_NORMAL, 'normal', $storagePids, $fromTimestamp, $hourFields, 'end') as $row) {
                $hours = [];
                foreach (OpeningHoursCalculator::WEEKDAYS as $weekday) {
                    $hours[$weekday] = [
                        (int)$row[$weekday . 'amf'], (int)$row[$weekday . 'amt'],
                        (int)$row[$weekday . 'pmf'], (int)$row[$weekday . 'pmt'],
                    ];
                }
                $records['normal'][] = $this->base($row) + ['hours' => $hours];
            }
            foreach ($this->fetch(self::TABLE_EXCEPTIONS, 'exceptions', $storagePids, $fromTimestamp, ['amf', 'amt', 'pmf', 'pmt', 'pagelink'], 'start') as $row) {
                $records['exceptions'][] = $this->base($row) + [
                    'hours' => [(int)$row['amf'], (int)$row['amt'], (int)$row['pmf'], (int)$row['pmt']],
                    'pagelink' => (int)$row['pagelink'],
                ];
            }
            foreach ($this->fetch(self::TABLE_CLOSED, 'closed', $storagePids, $fromTimestamp, [], 'start') as $row) {
                $records['closed'][] = $this->base($row);
            }
        }
        $holidayStorage = array_values(array_unique(array_merge($storagePids, $holidayPids)));
        foreach ($this->fetch(self::TABLE_HOLIDAY, 'holiday', $holidayStorage, $fromTimestamp, [], 'start') as $row) {
            $records['holiday'][] = $this->base($row);
        }
        return $records;
    }

    /**
     * @param list<int> $pids
     * @param list<string> $extraFields
     * @return list<array<string, mixed>>
     */
    private function fetch(string $table, string $type, array $pids, int $fromTimestamp, array $extraFields, string $orderBy): array
    {
        $startField = 'starttime' . $type . 'date';
        $endField = 'endtime' . $type . 'date';

        $queryBuilder = $this->connectionPool->getQueryBuilderForTable($table);
        $queryBuilder->setRestrictions(new FrontendRestrictionContainer());
        $queryBuilder
            ->select('uid', 'name', 'text', ...$extraFields)
            ->addSelectLiteral(
                $queryBuilder->quoteIdentifier($startField) . ' AS ' . $queryBuilder->quoteIdentifier('start'),
                $queryBuilder->quoteIdentifier($endField) . ' AS ' . $queryBuilder->quoteIdentifier('end')
            )
            ->from($table)
            ->where(
                $queryBuilder->expr()->in('pid', $queryBuilder->createNamedParameter($pids, Connection::PARAM_INT_ARRAY)),
                $queryBuilder->expr()->gte($endField, $queryBuilder->createNamedParameter($fromTimestamp, Connection::PARAM_INT)),
                $queryBuilder->expr()->in('sys_language_uid', $queryBuilder->createNamedParameter([0, -1], Connection::PARAM_INT_ARRAY))
            )
            ->orderBy($orderBy === 'end' ? $endField : $startField, 'ASC')
            ->addOrderBy('uid', 'ASC')
            ->setMaxResults(self::LIMIT);

        return $queryBuilder->executeQuery()->fetchAllAssociative();
    }

    private function base(array $row): array
    {
        return [
            'uid' => (int)$row['uid'],
            'name' => (string)$row['name'],
            'text' => (string)$row['text'],
            'start' => (int)$row['start'],
            'end' => (int)$row['end'],
        ];
    }
}
