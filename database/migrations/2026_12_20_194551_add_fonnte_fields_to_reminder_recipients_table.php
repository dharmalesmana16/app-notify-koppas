<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reminder_recipients', function (Blueprint $table) {
            $table->string('fonnte_id')->nullable()->index();
            $table->string('fonnte_stateid')->nullable()->index();
            $table->string('fonnte_status')->nullable();
            $table->text('fonnte_state')->nullable();

            $table->json('fonnte_response')->nullable();
            $table->json('delivery_response')->nullable();

            $table->unsignedInteger('attempts')->default(0);
            $table->timestamp('success_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('reminder_recipients', function (Blueprint $table) {
            $table->dropColumn([
                'fonnte_id',
                'fonnte_stateid',
                'fonnte_status',
                'fonnte_state',
                'fonnte_response',
                'delivery_response',
                'attempts',
                'success_at',
            ]);
        });
    }
};