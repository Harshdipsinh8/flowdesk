<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('activity_logs', function (Blueprint $table) {
            $table->string('event_type')->after('id');
            $table->foreignId('contact_id')->nullable()->after('event_type')->constrained()->nullOnDelete();
            $table->text('description')->after('contact_id');
        });
    }

    public function down(): void
    {
        Schema::table('activity_logs', function (Blueprint $table) {
            $table->dropForeign(['contact_id']);
            $table->dropColumn(['event_type', 'contact_id', 'description']);
        });
    }
};