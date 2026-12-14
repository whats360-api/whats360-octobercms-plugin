<?php namespace Whats360\OrderAlerts\Models;

use Model;
use Whats360\OrderAlerts\Classes\Events;

/**
 * The plugin settings: how to reach the service, what to say for each event,
 * and which store status means which event.
 */
class Settings extends Model
{
    public $implement = ['System.Behaviors.SettingsModel'];

    public $settingsCode = 'whats360_order_alerts_settings';

    public $settingsFields = 'fields.yaml';

    /**
     * Whether one event is switched on. Only order_created is on after install.
     */
    public static function enabled(string $sEventKey): bool
    {
        return (bool) self::get(Events::settingKey($sEventKey), $sEventKey === Events::ORDER_CREATED);
    }

    /**
     * The store status map, written one per line as code=event_key. Blank
     * lines and lines starting with # are ignored, and a line naming an event
     * this plugin does not know is dropped rather than guessed at.
     */
    public static function statusMap(): array
    {
        $arMap = [];
        $sRaw = (string) self::get('status_map', '');

        foreach (preg_split('/\r\n|\r|\n/', $sRaw) ?: [] as $sLine) {
            $sLine = trim($sLine);

            if ($sLine === '' || strpos($sLine, '#') === 0 || strpos($sLine, '=') === false) {
                continue;
            }

            [$sCode, $sEventKey] = array_map('trim', explode('=', $sLine, 2));
            $sCode = strtolower($sCode);

            if ($sCode === '' || !Events::isKnown($sEventKey)) {
                continue;
            }

            $arMap[$sCode] = $sEventKey;
        }

        return $arMap;
    }
}
