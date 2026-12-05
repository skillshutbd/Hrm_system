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
    Schema::table('leaves', function (Blueprint $table) {
        if (! Schema::hasColumn('leaves', 'requester_type')) {
            $table->string('requester_type')->nullable();
        }
        if (! Schema::hasColumn('leaves', 'hr_status')) {
            $table->string('hr_status')->default('pending');
        }
        if (! Schema::hasColumn('leaves', 'approver_type')) {
            $table->string('approver_type')->nullable();
        }
        if (! Schema::hasColumn('leaves', 'approver_id')) {
            $table->unsignedBigInteger('approver_id')->nullable();
        }
    });
}

public function down(): void
{
    Schema::table('leaves', function (Blueprint $table) {
        $table->dropColumn(['requester_type', 'hr_status', 'approver_type', 'approver_id']);
    });
}
};
