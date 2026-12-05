<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ১. tl_status: enum হলেও 'not_required' বসানোর জন্য string করা
        if (Schema::hasColumn('leaves', 'tl_status')) {
            DB::table('leaves')->whereNull('tl_status')->update(['tl_status' => 'pending']);

            Schema::table('leaves', function (Blueprint $table) {
                $table->string('tl_status', 30)->default('pending')->change();
            });
        } else {
            Schema::table('leaves', function (Blueprint $table) {
                $table->string('tl_status', 30)->default('pending');
            });
        }

        // ২. requester_type: employee | tl | hr
        if (! Schema::hasColumn('leaves', 'requester_type')) {
            Schema::table('leaves', function (Blueprint $table) {
                $table->string('requester_type', 20)->default('employee')->after('employee_id');
            });
        }

        // ৩. hr_status
        if (! Schema::hasColumn('leaves', 'hr_status')) {
            Schema::table('leaves', function (Blueprint $table) {
                $table->string('hr_status', 30)->default('pending');
            });

            // পুরোনো সিদ্ধান্ত হওয়া ছুটির সাথে মিলিয়ে রাখা (TL decline বাদে)
            DB::table('leaves')
                ->whereIn('status', ['approved', 'rejected'])
                ->where('tl_status', '!=', 'not_recommended')
                ->update(['hr_status' => DB::raw('status')]);
        } else {
            Schema::table('leaves', function (Blueprint $table) {
                $table->string('hr_status', 30)->default('pending')->change();
            });
        }

        // ৪. tl_note (TL-এর মন্তব্য, TeamLeadController-এ ব্যবহার হয়)
        if (! Schema::hasColumn('leaves', 'tl_note')) {
            Schema::table('leaves', function (Blueprint $table) {
                $table->text('tl_note')->nullable();
            });
        }
    }

    public function down(): void
    {
        // কলামগুলো আগে থেকে ছিল কি না নিশ্চিত নয়, তাই ডেটা হারানো এড়াতে কিছু মোছা হয় না।
    }
};