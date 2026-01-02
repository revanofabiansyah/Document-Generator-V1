<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('subscription_status')->default('free')->after('membership'); // free, in_process, subscribed
            $table->string('subscription_proof')->nullable()->after('subscription_status'); // bukti transfer file path
            $table->text('subscription_decline_reason')->nullable()->after('subscription_proof'); // alasan reject
            $table->dateTime('subscription_started_at')->nullable()->after('subscription_decline_reason'); // mulai berlangganan
            $table->dateTime('subscription_expires_at')->nullable()->after('subscription_started_at'); // tanggal expired
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'subscription_status',
                'subscription_proof',
                'subscription_decline_reason',
                'subscription_started_at',
                'subscription_expires_at'
            ]);
        });
    }
};
