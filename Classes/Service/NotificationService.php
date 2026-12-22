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

use Psr\Log\LoggerInterface;
use Symfony\Component\Mime\Address;
use TYPO3\CMS\Core\Core\Environment;
use TYPO3\CMS\Core\Mail\MailMessage;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Core\Utility\MailUtility;

/**
 * Sends one alert when a plugin has no normal opening hours any more, and re-arms the alert
 * when normal hours are available again. The state is a small file in var/soho/ (no database).
 */
final class NotificationService
{
    public function __construct(private readonly LoggerInterface $logger) {}

    public function notifyMissingNormalHours(string $recipient, int $contentUid, string $siteName): void
    {
        $recipient = trim($recipient);
        if ($recipient === '' || !GeneralUtility::validEmail($recipient)) {
            return;
        }
        $lockFile = $this->getLockFile($contentUid);
        if (is_file($lockFile)) {
            return;
        }
        GeneralUtility::mkdir_deep(dirname($lockFile));
        // "x" fails if another request created the file in the meantime: only one mail is sent
        $handle = @fopen($lockFile, 'x');
        if ($handle === false) {
            return;
        }
        fwrite($handle, (string)time());
        fclose($handle);

        try {
            $from = MailUtility::getSystemFrom();
            $mail = GeneralUtility::makeInstance(MailMessage::class);
            $mail
                ->to(new Address($recipient))
                ->subject('soho: no normal opening hours on ' . $siteName)
                ->text(
                    'The opening hours plugin (content element ' . $contentUid . ') has no current normal opening hours.'
                    . "\n" . 'Please add or extend a "Normal opening hours" record.'
                );
            // getSystemFrom(): ['email' => 'name'] or ['email']
            if (is_array($from) && $from !== []) {
                $key = array_key_first($from);
                $mail->from(is_string($key) ? new Address($key, (string)$from[$key]) : new Address((string)$from[$key]));
            }
            $mail->send();
        } catch (\Throwable $e) {
            $this->logger->error('soho: notification mail could not be sent', ['exception' => $e]);
            @unlink($lockFile);
        }
    }

    public function reset(int $contentUid): void
    {
        $lockFile = $this->getLockFile($contentUid);
        if (is_file($lockFile)) {
            @unlink($lockFile);
        }
    }

    private function getLockFile(int $contentUid): string
    {
        return Environment::getVarPath() . '/soho/notification-' . max(0, $contentUid) . '.lock';
    }
}
