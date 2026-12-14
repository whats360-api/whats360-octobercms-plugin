<?php namespace Whats360\OrderAlerts\Updates;

use Schema;
use October\Rain\Database\Schema\Blueprint;
use October\Rain\Database\Updates\Migration;

/**
 * The message log and send queue. One row per alert: what was queued, what the
 * service answered, and what is left to try.
 */
class CreateTables extends Migration
{
    const TABLE_NAME = 'whats360_order_alerts_messages';

    public function up()
    {
        if (Schema::hasTable(self::TABLE_NAME)) {
            return;
        }

        Schema::create(self::TABLE_NAME, function (Blueprint $obTable) {
            $obTable->increments('id');
            $obTable->string('event_key', 64);
            $obTable->string('order_number', 191)->nullable();
            $obTable->string('recipient', 64)->nullable();
            $obTable->text('message')->nullable();
            $obTable->string('language', 16)->nullable();
            $obTable->string('status', 16)->default('queued');
            $obTable->integer('attempts')->default(0);
            $obTable->integer('http_code')->nullable();
            $obTable->text('response')->nullable();
            $obTable->text('error')->nullable();
            $obTable->string('dedupe_key', 191)->nullable();
            $obTable->timestamp('next_attempt_at')->nullable();
            $obTable->timestamp('sent_at')->nullable();
            $obTable->timestamps();

            $obTable->index('status');
            $obTable->index('event_key');
            $obTable->index('next_attempt_at');
            $obTable->unique('dedupe_key');
        });
    }

    public function down()
    {
        Schema::dropIfExists(self::TABLE_NAME);
    }
}
