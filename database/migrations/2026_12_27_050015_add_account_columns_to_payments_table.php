<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            if (! Schema::hasColumn('payments', 'account_type')) {
                $table->string('account_type', 20)->nullable()->after('method');
            }
            if (! Schema::hasColumn('payments', 'cash_account_id')) {
                $table->foreignId('cash_account_id')->nullable()->after('account_type')->constrained('cash_accounts')->nullOnDelete();
            }
            if (! Schema::hasColumn('payments', 'bank_account_id')) {
                $table->foreignId('bank_account_id')->nullable()->after('cash_account_id')->constrained('bank_accounts')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            if (Schema::hasColumn('payments', 'bank_account_id')) {
                $table->dropConstrainedForeignId('bank_account_id');
            }
            if (Schema::hasColumn('payments', 'cash_account_id')) {
                $table->dropConstrainedForeignId('cash_account_id');
            }
            if (Schema::hasColumn('payments', 'account_type')) {
                $table->dropColumn('account_type');
            }
        });
    }
};
