<?php namespace Whats360\OrderAlerts\Classes;

use Whats360\OrderAlerts\Models\Message;
use Whats360\OrderAlerts\Models\Settings;

/**
 * The send path: the guards, one API call, and the log row that records what
 * came back. Nothing else in the plugin calls the API directly.
 */
final class Sender
{
    /**
     * Why an address may not be used, or null when it may.
     *
     * The token travels with every request, so the request has to be encrypted
     * and has to reach a public host. Loopback, private and reserved addresses
     * are refused, and redirects are never followed: a 301 is reported, not
     * obeyed.
     */
    public static function endpointError(string $sUrl, bool $bAllowLocal = false): ?string
    {
        if ($bAllowLocal) {
            return null;
        }

        $arParts = parse_url($sUrl);

        if (empty($arParts['scheme']) || strtolower($arParts['scheme']) !== 'https') {
            return 'The service address must start with https://.';
        }

        $sHost = strtolower($arParts['host'] ?? '');

        if ($sHost === '') {
            return 'The service address has no host.';
        }

        if (in_array($sHost, ['localhost', '127.0.0.1', '::1'], true)) {
            return 'The service address must be a public host.';
        }

        $arIpList = gethostbynamel($sHost) ?: [];

        if (empty($arIpList)) {
            return 'The service address does not resolve.';
        }

        foreach ($arIpList as $sIp) {
            if (filter_var($sIp, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
                return 'The service address must be a public host.';
            }
        }

        return null;
    }

    /**
     * Try one queued message. Returns true when the service accepted it.
     */
    public static function send(Message $obMessage): bool
    {
        $sBase = (string) Settings::get('base_url', Api::DEFAULT_BASE);
        $sDevice = trim((string) Settings::get('device_id', ''));
        $iMaxAttempts = max(1, (int) Settings::get('max_attempts', 3));

        $sError = self::endpointError($sBase, (bool) Settings::get('allow_local_endpoint', false));

        if ($sError !== null) {
            return self::fail($obMessage, 0, $sError, $iMaxAttempts);
        }

        if ($sDevice === '') {
            return self::fail($obMessage, 0, 'No device is chosen.', $iMaxAttempts);
        }

        $obApi = new Api(
            (string) Settings::get('api_token', ''),
            $sBase,
            (int) Settings::get('timeout', 20),
            (bool) Settings::get('allow_local_endpoint', false)
        );
        $arResult = $obApi->sendText($sDevice, Phone::jid($obMessage->recipient), (string) $obMessage->message);

        $obMessage->attempts = (int) $obMessage->attempts + 1;
        $obMessage->http_code = $arResult['code'] ?: null;
        $obMessage->response = $arResult['raw'] !== '' ? $arResult['raw'] : null;

        if ($arResult['ok']) {
            $obMessage->status = Message::STATUS_SENT;
            $obMessage->error = null;
            $obMessage->sent_at = $obMessage->freshTimestamp();
            $obMessage->next_attempt_at = null;
            $obMessage->save();

            return true;
        }

        $obMessage->error = $arResult['error'];
        self::scheduleRetry($obMessage, $iMaxAttempts);

        return false;
    }

    protected static function fail(Message $obMessage, int $iCode, string $sError, int $iMaxAttempts): bool
    {
        $obMessage->attempts = (int) $obMessage->attempts + 1;
        $obMessage->http_code = $iCode ?: null;
        $obMessage->error = $sError;
        self::scheduleRetry($obMessage, $iMaxAttempts);

        return false;
    }

    /**
     * A refusal leaves the next attempt free: the row waits and tries again
     * until it runs out of attempts.
     */
    protected static function scheduleRetry(Message $obMessage, int $iMaxAttempts): void
    {
        if ((int) $obMessage->attempts >= $iMaxAttempts) {
            $obMessage->status = Message::STATUS_FAILED;
            $obMessage->next_attempt_at = null;
            $obMessage->save();

            return;
        }

        $iDelay = max(1, (int) Settings::get('retry_delay', 5));
        $obMessage->status = Message::STATUS_QUEUED;
        $obMessage->next_attempt_at = $obMessage->freshTimestamp()->addMinutes($iDelay * (int) $obMessage->attempts);
        $obMessage->save();
    }
}
