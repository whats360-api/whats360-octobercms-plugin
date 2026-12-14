<?php namespace Whats360\OrderAlerts\Console;

use Illuminate\Console\Command;
use Whats360\OrderAlerts\Classes\Queue;

/**
 * Sends the alerts that are waiting. The scheduler runs it every minute; it
 * can also be run by hand after a change of settings.
 */
class SendQueue extends Command
{
    protected $signature = 'whats360:alerts:send {--limit=25 : How many messages to try in one run}';

    protected $description = 'Send the Whats360 order alerts that are waiting in the queue.';

    public function handle()
    {
        $arResult = Queue::process((int) $this->option('limit'));

        $this->info(sprintf(
            'Sent %d, failed %d, %d still queued.',
            $arResult['sent'],
            $arResult['failed'],
            $arResult['left']
        ));

        return 0;
    }
}
