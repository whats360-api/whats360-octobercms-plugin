<?php namespace Whats360\OrderAlerts\Classes;

use Whats360\OrderAlerts\Models\Message;

/**
 * The send queue. Every alert is a row, and the console command (run every
 * minute by the scheduler) works through the rows that are due.
 */
final class Queue
{
    /**
     * Send the messages that are due. Returns ['sent' => int, 'failed' => int, 'left' => int].
     */
    public static function process(int $iLimit = 25): array
    {
        $arResult = ['sent' => 0, 'failed' => 0, 'left' => 0];

        $obMessageList = Message::query()
            ->where('status', Message::STATUS_QUEUED)
            ->where(function ($obQuery) {
                $obQuery->whereNull('next_attempt_at')->orWhere('next_attempt_at', '<=', date('Y-m-d H:i:s'));
            })
            ->orderBy('id')
            ->limit($iLimit)
            ->get();

        foreach ($obMessageList as $obMessage) {
            if (Sender::send($obMessage)) {
                $arResult['sent']++;
            }
            else {
                $arResult['failed']++;
            }
        }

        $arResult['left'] = Message::query()->where('status', Message::STATUS_QUEUED)->count();

        return $arResult;
    }
}
