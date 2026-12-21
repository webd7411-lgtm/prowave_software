<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->index('created_at', 'leads_created_at_index');
        });

        Schema::table('lead_followups', function (Blueprint $table) {
            $table->index(['reminder', 'status', 'follow_up_date'], 'lead_followups_reminder_status_date_index');
        });

        Schema::table('activity_log', function (Blueprint $table) {
            $table->index('created_at', 'activity_log_created_at_index');
        });

        Schema::table('login_logs', function (Blueprint $table) {
            $table->index('login_at', 'login_logs_login_at_index');
        });

        Schema::table('notifications', function (Blueprint $table) {
            $table->index(['notifiable_type', 'notifiable_id', 'created_at'], 'notifications_notifiable_created_index');
        });

        Schema::table('invoices', function (Blueprint $table) {
            $table->index('due_date', 'invoices_due_date_index');
        });

        Schema::table('clients', function (Blueprint $table) {
            $table->index('created_at', 'clients_created_at_index');
        });
    }

    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->dropIndex('leads_created_at_index');
        });

        Schema::table('lead_followups', function (Blueprint $table) {
            $table->dropIndex('lead_followups_reminder_status_date_index');
        });

        Schema::table('activity_log', function (Blueprint $table) {
            $table->dropIndex('activity_log_created_at_index');
        });

        Schema::table('login_logs', function (Blueprint $table) {
            $table->dropIndex('login_logs_login_at_index');
        });

        Schema::table('notifications', function (Blueprint $table) {
            $table->dropIndex('notifications_notifiable_created_index');
        });

        Schema::table('invoices', function (Blueprint $table) {
            $table->dropIndex('invoices_due_date_index');
        });

        Schema::table('clients', function (Blueprint $table) {
            $table->dropIndex('clients_created_at_index');
        });
    }
};
