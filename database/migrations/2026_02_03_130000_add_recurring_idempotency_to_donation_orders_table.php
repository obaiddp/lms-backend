<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Idempotency for cron: one DonationOrder per (recurring_schedule_id, recurring_period).
     *
     * @return void
     */
    public function up()
    {
        Schema::table('donation_orders', function (Blueprint $table) {
            $table->unsignedBigInteger('recurring_schedule_id')->nullable()->comment('Set when order created by recurring cron');
            $table->string('recurring_period', 32)->nullable()->comment('Y-m for monthly, Y for annually');
            // $table->index(['recurring_schedule_id', 'recurring_period']);
            $table->unique(['recurring_schedule_id', 'recurring_period'], 'donation_orders_recurring_unique');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('donation_orders', function (Blueprint $table) {
            //$table->dropIndex(['recurring_schedule_id', 'recurring_period']);
            $table->dropUnique('donation_orders_recurring_unique');
            $table->dropColumn(['recurring_schedule_id', 'recurring_period']);
        });
    }
};
