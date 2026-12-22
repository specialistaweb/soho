<?php

declare(strict_types=1);

/*
 * This file is part of the TYPO3 CMS extension "soho".
 *
 * It is free software; you can redistribute it and/or modify it under
 * the terms of the GNU General Public License, either version 2
 * of the License, or any later version.
 */

namespace Specialistaweb\Soho\Controller;

use Psr\Http\Message\ResponseInterface;
use Specialistaweb\Soho\Domain\Repository\OpeningHoursRepository;
use Specialistaweb\Soho\Service\NotificationService;
use Specialistaweb\Soho\Service\OpeningHoursCalculator;
use TYPO3\CMS\Core\Cache\CacheDataCollector;
use TYPO3\CMS\Core\Cache\CacheTag;
use TYPO3\CMS\Core\Localization\DateFormatter;
use TYPO3\CMS\Core\Localization\Locale;
use TYPO3\CMS\Core\Routing\PageArguments;
use TYPO3\CMS\Core\Site\Entity\SiteLanguage;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Configuration\ConfigurationManagerInterface;
use TYPO3\CMS\Extbase\Mvc\Controller\ActionController;
use TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer;

/**
 * Opening hours plugin. Both views are cacheable: the page cache expires at midnight and is
 * flushed by TYPO3 whenever a soho record is changed (cache tags = table names).
 */
final class NormalController extends ActionController
{
    public const MODE_SHORT = 'short';
    public const MODE_LIST = 'list';

    private const DEFAULT_DATE_FORMAT = 'EEEE d MMMM';
    private const DEFAULT_TIME_FORMAT = 'H:i';

    public function __construct(
        private readonly OpeningHoursRepository $repository,
        private readonly NotificationService $notificationService,
        private readonly DateFormatter $dateFormatter,
    ) {}

    /**
     * Default action: short or list view, as selected in the plugin.
     */
    public function indexAction(): ResponseInterface
    {
        return $this->getMode() === self::MODE_LIST ? $this->renderList() : $this->renderShort();
    }

    /**
     * Full list, also reachable from the "all opening hours" link of the short view.
     */
    public function listAction(): ResponseInterface
    {
        return $this->renderList();
    }

    private function renderShort(): ResponseInterface
    {
        $calculator = $this->createCalculator();
        $records = $this->findRecords($calculator);
        $status = $calculator->getTodayStatus($records);

        $this->handleNotification($calculator, $records);

        $this->view->assignMultiple($this->getCommonVariables($calculator, self::MODE_SHORT) + [
            'status' => $status['status'],
            'items' => $status['items'],
            'hours' => $status['hours'],
            'open' => $status['open'],
            'reopen' => $status['reopen'] !== null ? $this->formatDate($status['reopen']) : '',
            'listPagePid' => max(0, (int)($this->settings['listPagePid'] ?? 0)),
        ]);
        return $this->htmlResponse();
    }

    private function renderList(): ResponseInterface
    {
        $calculator = $this->createCalculator();
        $records = $this->findRecords($calculator);
        $todayWeekday = $calculator->getWeekday($calculator->getToday());

        $normals = [];
        foreach ($records['normal'] as $index => $normal) {
            $days = [];
            foreach ($this->getWeekdayOrder() as $weekday) {
                $hours = $calculator->formatWeekdayHours($normal, $weekday);
                $days[] = [
                    'key' => $weekday,
                    'hours' => $hours,
                    'ranges' => $hours === '' ? [] : explode(' / ', $hours),
                    'today' => $weekday === $todayWeekday && $calculator->coversToday($normal),
                ];
            }
            $normals[] = $this->withPeriod($calculator, $normal) + [
                'days' => $days,
                'current' => $calculator->coversToday($normal),
                'open' => $index === 0,
            ];
        }
        $exceptions = [];
        foreach ($records['exceptions'] as $exception) {
            [$amf, $amt, $pmf, $pmt] = $exception['hours'];
            $exceptions[] = $this->withPeriod($calculator, $exception) + [
                'hours' => $calculator->formatHours($amf, $amt, $pmf, $pmt),
                'pagelink' => $exception['pagelink'],
            ];
        }

        $this->view->assignMultiple($this->getCommonVariables($calculator, self::MODE_LIST) + [
            'normals' => $normals,
            'exceptions' => $exceptions,
            'closed' => array_map(fn(array $row): array => $this->withPeriod($calculator, $row), $records['closed']),
            'holidays' => array_map(fn(array $row): array => $this->withPeriod($calculator, $row), $records['holiday']),
        ]);
        return $this->htmlResponse();
    }

    private function getCommonVariables(OpeningHoursCalculator $calculator, string $mode): array
    {
        return [
            'mode' => $mode,
            'today' => $this->formatDate($calculator->getToday()),
            'simulated' => $this->getSimulatedDate() !== null,
            'settings' => $this->settings,
            'contentUid' => (int)($this->getContentData()['uid'] ?? 0),
        ];
    }

    private function createCalculator(): OpeningHoursCalculator
    {
        $today = $this->getSimulatedDate() ?? new \DateTimeImmutable('today');
        $timeFormat = trim((string)(($this->settings['timeformat'] ?? '') ?: ($this->settings['timeFormat'] ?? '')));
        $lookahead = (int)($this->settings['reopenLookahead'] ?? 92);
        return new OpeningHoursCalculator(
            $today,
            $timeFormat !== '' ? $timeFormat : self::DEFAULT_TIME_FORMAT,
            min(366, max(1, $lookahead))
        );
    }

    private function findRecords(OpeningHoursCalculator $calculator): array
    {
        $this->addCacheInformation();
        return $this->repository->findCurrent(
            $this->getStoragePids(),
            $this->intList((string)($this->settings['holidayPid'] ?? '')),
            $calculator->getToday()->getTimestamp()
        );
    }

    private function handleNotification(OpeningHoursCalculator $calculator, array $records): void
    {
        $recipient = (string)(($this->settings['emailnotification'] ?? '') ?: ($this->settings['emailNotification'] ?? ''));
        if ($recipient === '' || $this->getSimulatedDate() !== null) {
            return;
        }
        $contentUid = (int)($this->getContentData()['uid'] ?? 0);
        foreach ($records['normal'] as $normal) {
            if ($calculator->coversToday($normal)) {
                $this->notificationService->reset($contentUid);
                return;
            }
        }
        $site = $this->request->getAttribute('site');
        $siteName = $site !== null && method_exists($site, 'getConfiguration')
            ? (string)($site->getConfiguration()['websiteTitle'] ?? $site->getIdentifier())
            : (string)($GLOBALS['TYPO3_CONF_VARS']['SYS']['sitename'] ?? 'TYPO3');
        $this->notificationService->notifyMissingNormalHours($recipient, $contentUid, $siteName);
    }

    /**
     * Cached until next midnight; flushed when any soho record changes.
     */
    private function addCacheInformation(): void
    {
        $collector = $this->request->getAttribute('frontend.cache.collector');
        if (!$collector instanceof CacheDataCollector) {
            return;
        }
        $collector->addCacheTags(...array_map(
            static fn(string $table): CacheTag => new CacheTag($table),
            OpeningHoursRepository::TABLES
        ));
        $now = time();
        $collector->restrictMaximumLifetime(max(60, (new \DateTimeImmutable('tomorrow'))->getTimestamp() - $now));
    }

    /**
     * Record storage pages of the plugin (including "recursive"), or the current page.
     *
     * @return list<int>
     */
    private function getStoragePids(): array
    {
        $framework = $this->configurationManager->getConfiguration(ConfigurationManagerInterface::CONFIGURATION_TYPE_FRAMEWORK);
        $pids = $this->intList((string)($framework['persistence']['storagePid'] ?? ''));
        if ($pids === []) {
            $routing = $this->request->getAttribute('routing');
            if ($routing instanceof PageArguments && $routing->getPageId() > 0) {
                $pids = [$routing->getPageId()];
            }
        }
        return $pids;
    }

    /**
     * "Display mode" of the plugin. The FlexForm field keeps its historical name
     * "switchableControllerActions" (values "Normal->list" / "Normal->short"), so existing
     * plugins keep their mode without any data migration.
     */
    private function getMode(): string
    {
        $flexForm = $this->getContentData()['pi_flexform'] ?? '';
        if (is_array($flexForm)) {
            $flexForm = (string)json_encode($flexForm);
        }
        $flexForm = (string)$flexForm;
        return str_contains($flexForm, 'Normal-&gt;list') || str_contains($flexForm, 'Normal->list') || str_contains($flexForm, 'Normal-\u003Elist')
            ? self::MODE_LIST
            : self::MODE_SHORT;
    }

    private function getSimulatedDate(): ?\DateTimeImmutable
    {
        $value = $this->settings['simulatedate'] ?? '';
        if (is_numeric($value) && (int)$value > 0) {
            return (new \DateTimeImmutable('@' . (int)$value))
                ->setTimezone(new \DateTimeZone(date_default_timezone_get()))
                ->setTime(0, 0);
        }
        if (is_string($value) && preg_match('/^\d{4}-\d{2}-\d{2}/', $value) === 1) {
            try {
                return (new \DateTimeImmutable(substr($value, 0, 10)))->setTime(0, 0);
            } catch (\Exception) {
                return null;
            }
        }
        return null;
    }

    private function withPeriod(OpeningHoursCalculator $calculator, array $record): array
    {
        $start = $calculator->toDay($record['start']);
        $end = $calculator->toDay(max($record['start'], $record['end']));
        return [
            'uid' => $record['uid'],
            'name' => $record['name'],
            'text' => $record['text'],
            'from' => $this->formatDate($start),
            'to' => $this->formatDate($end),
            'sameDay' => $start == $end,
        ];
    }

    /**
     * ICU pattern (e.g. "EEEE d MMMM") or, for configurations of version 8, strftime format ("%A %e %B").
     * Month and day names follow the language of the site.
     */
    private function formatDate(\DateTimeImmutable $date): string
    {
        $format = trim((string)(($this->settings['dateformat'] ?? '') ?: ($this->settings['dateFormat'] ?? '')));
        if ($format === '') {
            $format = self::DEFAULT_DATE_FORMAT;
        }
        $locale = $this->getLocale();
        try {
            return str_contains($format, '%')
                ? $this->dateFormatter->strftime($format, $date, $locale)
                : $this->dateFormatter->format($date, $format, $locale);
        } catch (\Throwable) {
            return $date->format('d.m.Y');
        }
    }

    private function getLocale(): Locale
    {
        $language = $this->request->getAttribute('language');
        return $language instanceof SiteLanguage ? $language->getLocale() : new Locale();
    }

    /**
     * @return list<string>
     */
    private function getWeekdayOrder(): array
    {
        // displayMode 0 = US (week starts on Sunday), anything else = EU (Monday)
        $weekdays = OpeningHoursCalculator::WEEKDAYS;
        if ((string)($this->settings['displayMode'] ?? '1') === '0') {
            array_unshift($weekdays, array_pop($weekdays));
        }
        return $weekdays;
    }

    private function getContentData(): array
    {
        $contentObject = $this->request->getAttribute('currentContentObject');
        return $contentObject instanceof ContentObjectRenderer && is_array($contentObject->data) ? $contentObject->data : [];
    }

    /**
     * @return list<int>
     */
    private function intList(string $value): array
    {
        return array_values(array_unique(array_filter(
            GeneralUtility::intExplode(',', $value, true),
            static fn(int $pid): bool => $pid > 0
        )));
    }
}
