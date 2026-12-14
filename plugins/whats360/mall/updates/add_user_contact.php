<?php namespace Whats360\Mall\Updates;

use October\Rain\Database\Updates\Migration;
use Schema;

class AddUserContact extends Migration
{
    public function up(): void
    {
        Schema::table('users', function ($table): void { $table->text('whats360_mall_contact')->nullable(); });
    }

    public function down(): void
    {
        Schema::table('users', function ($table): void { $table->dropColumn('whats360_mall_contact'); });
    }
}
