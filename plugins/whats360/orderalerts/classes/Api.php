<?php namespace Whats360\OrderAlerts\Classes;

use Illuminate\Support\Facades\Http;

/**
 * The one place this plugin talks to the messaging service.
 *
 * The documented surface is GET {base}/send-text with instance_id, jid, msg and
 * the account token as query parameters. The answer is
 * {success: true, message, response} or {success: false, error}. Everything
 * here is turned into one shape:
 * ['ok' => bool, 'code' => int, 'message' => string, 'data' => mixed, 'error' => string, 'raw' => string].
 */
final class Api
{
    const DEFAULT_BASE = 'https://whats360.live/api/v1';

    /** @var string */
    protected $sToken;

    /** @var string */
    protected $sBase;

    /** @var int */
    protected $iTimeout;

    /** @var bool */
    protected $bAllowInsecure;

    public function __construct(string $sToken, string $sBase = '', int $iTimeout = 20, bool $bAllowInsecure = false)
    {
        $this->sToken = trim($sToken);
        $this->sBase = rtrim(trim($sBase), '/');
        $this->sBase = $this->sBase !== '' ? $this->sBase : self::DEFAULT_BASE;
        $this->iTimeout = $iTimeout > 0 ? $iTimeout : 20;
        $this->bAllowInsecure = $bAllowInsecure;
    }

    public function hasToken(): bool
    {
        return $this->sToken !== '';
    }

    public function base(): string
    {
        return $this->sBase;
    }

    /**
     * Send one text message.
     */
    public function sendText(string $sDevice, string $sJid, string $sMessage): array
    {
        return $this->request('send-text', [
            'instance_id' => $sDevice,
            'jid'         => $sJid,
            'msg'         => $sMessage,
        ]);
    }

    /**
     * Run one request and normalise the answer.
     */
    protected function request(string $sPath, array $arParams): array
    {
        if ($this->sToken === '') {
            return self::failure(0, 'No API token is saved.');
        }

        if (!$this->bAllowInsecure && stripos($this->sBase, 'https://') !== 0) {
            return self::failure(0, 'The service address must start with https://.');
        }

        $arParams['token'] = $this->sToken;
        $sUrl = $this->sBase . '/' . ltrim($sPath, '/');

        try {
            $obResponse = Http::withOptions(['allow_redirects' => false])
                ->timeout($this->iTimeout)
                ->acceptJson()
                ->get($sUrl, $arParams);

            $iCode = (int) $obResponse->status();
            $sRaw = (string) $obResponse->body();
            $arJson = json_decode($sRaw, true);

            if (is_array($arJson) && ($arJson['success'] ?? null) === true) {
                return [
                    'ok'      => true,
                    'code'    => $iCode,
                    'message' => isset($arJson['message']) ? (string) $arJson['message'] : '',
                    'data'    => $arJson['response'] ?? [],
                    'error'   => '',
                    'raw'     => $this->redact($sRaw),
                ];
            }

            return [
                'ok'      => false,
                'code'    => $iCode,
                'message' => '',
                'data'    => [],
                'error'   => $this->redact(self::codeMessage($iCode)),
                'raw'     => $this->redact($sRaw),
            ];
        }
        catch (\Throwable $obException) {
            return [
                'ok'      => false,
                'code'    => 0,
                'message' => '',
                'data'    => [],
                'error'   => $this->redact($obException->getMessage()),
                'raw'     => '',
            ];
        }
    }

    /**
     * Remove the token from any text before it is stored. An endpoint that
     * echoes its request back cannot write a secret into the log.
     */
    public function redact(string $sText): string
    {
        if ($this->sToken === '' || $sText === '') {
            return $sText;
        }

        return str_replace([$this->sToken, rawurlencode($this->sToken)], '***', $sText);
    }

    public static function failure(int $iCode, string $sMessage): array
    {
        return ['ok' => false, 'code' => $iCode, 'message' => '', 'data' => [], 'error' => $sMessage, 'raw' => ''];
    }

    /**
     * What an HTTP code means, in words, when the service sends no text of its own.
     */
    public static function codeMessage(int $iCode): string
    {
        switch ($iCode) {
            case 400:
                return 'The service rejected the request (400).';
            case 401:
                return 'The API token was not accepted (401).';
            case 403:
                return 'The account is not allowed to send (403).';
            case 404:
                return 'The service address was not found (404).';
            case 463:
                return 'The device is not connected to WhatsApp (463).';
            case 500:
                return 'The service failed to send the message (500).';
            default:
                return 'The service answered with HTTP ' . $iCode . '.';
        }
    }
}
