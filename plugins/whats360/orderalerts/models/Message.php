<?php namespace Whats360\OrderAlerts\Models;

use Model;

/**
 * One alert. The row is written when an adapter dispatches an event, and it
 * keeps the answer the service gave, so the log is a record of what happened
 * rather than a copy of the settings.
 */
class Message extends Model
{
    const STATUS_QUEUED  = 'queued';
    const STATUS_SENT    = 'sent';
    const STATUS_FAILED  = 'failed';
    const STATUS_SKIPPED = 'skipped';

    public $table = 'whats360_order_alerts_messages';

    public $guarded = ['id'];

    protected $dates = ['sent_at', 'next_attempt_at'];

    public function scopeStatus($obQuery, string $sStatus)
    {
        return $obQuery->where('status', $sStatus);
    }

    public static function statusOptions(): array
    {
        return [
            self::STATUS_QUEUED  => 'Queued',
            self::STATUS_SENT    => 'Sent',
            self::STATUS_FAILED  => 'Failed',
            self::STATUS_SKIPPED => 'Skipped',
        ];
    }
}
