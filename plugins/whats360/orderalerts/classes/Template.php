<?php namespace Whats360\OrderAlerts\Classes;

use Lang;
use Whats360\OrderAlerts\Models\Settings;

/**
 * One message per event. The template is the store owner's text with the
 * placeholders filled from the order. An empty box falls back to the built-in
 * default for that event.
 */
final class Template
{
    /**
     * The placeholders a template may use. An unknown one is left as written,
     * so a typo shows up in the message instead of vanishing.
     */
    const PLACEHOLDERS = [
        'order_number',
        'order_total',
        'order_currency',
        'customer_name',
        'site_name',
        'order_status',
        'order_url',
    ];

    public static function render(string $sEventKey, array $arData): string
    {
        $sTemplate = trim((string) Settings::get('template_' . $sEventKey, ''));

        if ($sTemplate === '') {
            $sTemplate = (string) Lang::get('whats360.orderalerts::lang.defaults.' . $sEventKey);
        }

        $arReplace = [];

        foreach (self::PLACEHOLDERS as $sName) {
            $arReplace['{' . $sName . '}'] = (string) ($arData[$sName] ?? '');
        }

        return trim(strtr($sTemplate, $arReplace));
    }

    /**
     * Placeholders the template uses that had no value for this order. The log
     * row keeps them so a message that reads oddly can be explained.
     */
    public static function emptyPlaceholders(string $sTemplate, array $arData): array
    {
        $arEmpty = [];

        foreach (self::PLACEHOLDERS as $sName) {
            if (strpos($sTemplate, '{' . $sName . '}') !== false && (string) ($arData[$sName] ?? '') === '') {
                $arEmpty[] = $sName;
            }
        }

        return $arEmpty;
    }
}
