<?php namespace Whats360\OrderAlerts\Classes;

/**
 * Turns whatever a store calls a phone number into the WhatsApp address the
 * service expects: digits only, then the number with @s.whatsapp.net.
 */
final class Phone
{
    /**
     * Keep the digits only, and put the store's country code in front of a
     * local number that starts with a zero.
     */
    public static function normalize(string $sPhone, string $sCountryCode = ''): string
    {
        $sDigits = (string) preg_replace('/[^0-9]/', '', $sPhone);
        $sCountryCode = (string) preg_replace('/[^0-9]/', '', $sCountryCode);

        if ($sDigits !== '' && $sCountryCode !== '' && substr($sDigits, 0, 1) === '0') {
            $sDigits = $sCountryCode . substr($sDigits, 1);
        }

        return $sDigits;
    }

    public static function jid(string $sPhone): string
    {
        $sDigits = self::normalize($sPhone);

        return $sDigits === '' ? '' : $sDigits . '@s.whatsapp.net';
    }
}
