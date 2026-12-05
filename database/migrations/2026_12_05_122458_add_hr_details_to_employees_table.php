<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $columns = [
        'employment_status',
        'probation_end_date',
        'confirmation_mode',
        'confirmation_duration',
        'confirmation_duration_unit',
        'confirmation_date',
        'bank_name',
        'bank_branch',
        'bank_account_name',
        'bank_account_number',
        'bank_routing_number',
    ];

    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            // permanent | probation | internship | trainee
            if (! Schema::hasColumn('employees', 'employment_status')) {
                $table->string('employment_status')->default('permanent');
            }
            if (! Schema::hasColumn('employees', 'probation_end_date')) {
                $table->date('probation_end_date')->nullable();
            }
            // auto | manual
            if (! Schema::hasColumn('employees', 'confirmation_mode')) {
                $table->string('confirmation_mode')->nullable();
            }
            if (! Schema::hasColumn('employees', 'confirmation_duration')) {
                $table->unsignedSmallInteger('confirmation_duration')->nullable();
            }
            // months | days
            if (! Schema::hasColumn('employees', 'confirmation_duration_unit')) {
                $table->string('confirmation_duration_unit', 10)->nullable();
            }
            if (! Schema::hasColumn('employees', 'confirmation_date')) {
                $table->date('confirmation_date')->nullable();
            }

            // Bank details
            foreach (['bank_name', 'bank_branch', 'bank_account_name', 'bank_account_number', 'bank_routing_number'] as $col) {
                if (! Schema::hasColumn('employees', $col)) {
                    $table->string($col)->nullable();
                }
            }
        });

        if (! Schema::hasTable('employee_educations')) {
            Schema::create('employee_educations', function (Blueprint $table) {
                $table->id();
                $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
                $table->string('level', 30)->nullable();
                $table->string('degree')->nullable();
                $table->string('institution')->nullable();
                $table->string('major')->nullable();
                $table->unsignedSmallInteger('passing_year')->nullable();
                $table->string('result')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_educations');

        $drop = array_values(array_filter($this->columns, fn ($c) => Schema::hasColumn('employees', $c)));

        if ($drop) {
            Schema::table('employees', function (Blueprint $table) use ($drop) {
                $table->dropColumn($drop);
            });
        }
    }
};