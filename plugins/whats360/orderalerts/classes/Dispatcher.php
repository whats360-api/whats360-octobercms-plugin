<?php namespace Whats360\OrderAlerts\Classes;

use Whats360\OrderAlerts\Models\Message;
use Whats360\OrderAlerts\Models\Settings;

/**
 * What an adapter calls: one event key and the order data. Everything a store
 * plugin has to know about Whats360 ends here.
 */
final class Dispatcher
{
    /**
     * Queue one alert. Returns the log row, or null when the event is unknown
     * or switched off.
     */
    public static function dispatch(string $sEventKey, array $arData): ?Message
    {
        if (!Events::isKnown($sEventKey) || !Settings::enabled($sEventKey)) {
            return null;
        }

        $sRecipient = Phone::normalize(
            (string) ($arData['phone'] ?? ''),
            (string) Settings::get('country_code', '')
        );

        $sMessage = Template::render($sEventKey, $arData);

        $sDedupe = sha1(implode('|', [
            $sEventKey,
            (string) ($arData['order_number'] ?? ''),
            $sRecipient,
            $sMessage,
        ]));

        $obExisting = Message::query()
            ->where('dedupe_key', $sDedupe)
            ->whereIn('status', [Message::STATUS_QUEUED, Message::STATUS_SENT])
            ->first();

        // The duplicate guard would rather lose a message than send it twice.
        if ($obExisting) {
            return $obExisting;
        }

        $obMessage = Message::create([
            'event_key'       => $sEventKey,
            'order_number'    => (string) ($arData['order_number'] ?? ''),
            'recipient'       => $sRecipient,
            'message'         => $sMessage,
            'language'        => (string) ($arData['language'] ?? ''),
            'status'          => $sRecipient === '' ? Message::STATUS_SKIPPED : Message::STATUS_QUEUED,
            'attempts'        => 0,
            'next_attempt_at' => $sRecipient === '' ? null : date('Y-m-d H:i:s'),
            'error'           => $sRecipient === '' ? 'No recipient phone for this order.' : null,
            'dedupe_key'      => $sDedupe,
        ]);

        if ($obMessage->status === Message::STATUS_QUEUED && (bool) Settings::get('send_immediately', true)) {
            Sender::send($obMessage);
        }

        return $obMessage;
    }
}
