<?php

namespace App\Models;

use App\Models\Department;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class Employee extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'employee_id',
        'nid',
        'name',
        'email',
        'phone',
        'profile_picture',
        'date_of_birth',
        'gender',
        'address',
        'emergency_contact_name',
        'emergency_contact_phone',
        'emergency_contact_relationship',
        'department_id',
        'designation',
        'role',
        'hire_date',

        // Work status: active | pending | inactive
        'status',

        // Employment status: permanent | probation | internship | trainee
        'employment_status',

        // Probation (manual) + Confirmation (auto | manual)
        'probation_end_date',
        'confirmation_mode',
        'confirmation_duration',
        'confirmation_duration_unit',
        'confirmation_date',

        // Bank details
        'bank_name',
        'bank_branch',
        'bank_account_name',
        'bank_account_number',
        'bank_routing_number',

        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password'           => 'hashed',
            'probation_end_date' => 'date',
            'confirmation_date'  => 'date',
        ];
    }

    /* =====================================================
     |  Query Scopes
     ===================================================== */

    /**
     * Scope a query to only include inactive employees.
     */
    public function scopeInactive($query)
    {
        return $query->where('status', 'inactive');
    }

    /**
     * Scope a query to only include active/pending employees (exclude inactive).
     */
    public function scopeNotInactive($query)
    {
        return $query->where('status', '!=', 'inactive');
    }

    /**
     * Scope a query to only include strictly active employees.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /* =====================================================
     |  Helper Methods
     ===================================================== */

    /**
     * Check if the employee is inactive.
     */
    public function isInactive(): bool
    {
        return $this->status === 'inactive';
    }

    /**
     * Check if the employee is active.
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /* =====================================================
     |  Relationships
     ===================================================== */

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function educations()
    {
        return $this->hasMany(EmployeeEducation::class);
    }
}