<?php

namespace App\Http\Controllers\Admin\Concerns;

use App\Models\Employee;
use App\Models\EmployeeUser;
use App\Models\HrAdmin;
use App\Models\TL;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

trait IssuesEmployeeCredentials
{
    /** SH-0001, SH-0002 ... */
    protected function generateEmployeeId(): string
    {
        $last = Employee::where('employee_id', 'like', 'SH-%')
            ->orderByDesc('id')
            ->value('employee_id');

        $next = $last ? ((int) Str::after($last, 'SH-')) + 1 : 1;

        return 'SH-' . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }

    protected function generatePassword(int $length = 10): string
    {
        return Str::password($length, symbols: false);
    }

    /**
     * New password toiri -> sob login table-e sync -> email (Brevo API, fail hole SMTP).
     * Return: true = email gelo, false = email jayni.
     */
    protected function issueCredentials(Employee $employee): bool
    {
        $plain  = $this->generatePassword();
        $hashed = Hash::make($plain);

        DB::transaction(function () use ($employee, $hashed) {
            $employee->forceFill(['password' => $hashed])->save();

            EmployeeUser::where('employee_id', $employee->id)->update(['password' => $hashed]);
            TL::where('employee_id', $employee->id)->update(['password' => $hashed]);
            HrAdmin::where('email', $employee->email)->update(['password' => $hashed]);
        });

        return $this->sendCredentialsEmail($employee, $plain);
    }

    public function resendCredentials(Employee $employee)
    {
        if ($employee->isInactive()) {
            return back()->with('error', $employee->name . ' is inactive.');
        }

        return $this->issueCredentials($employee->fresh())
            ? back()->with('success', 'Login details were emailed to ' . $employee->email . '.')
            : back()->with('error', 'The login email could not be sent. Check the mail settings.');
    }

    /* ------------------------------------------------------------------ */

    protected function sendCredentialsEmail(Employee $employee, string $plainPassword): bool
    {
        if (! $employee->email) {
            return false;
        }

        $name     = e($employee->name);
        $username = e($employee->employee_id);
        $password = e($plainPassword);
        $loginUrl = e(url('/'));   // <-- apni jei login URL chan oita dian

        $html = "
            <p>Dear {$name},</p>
            <p>Your account has been created. Here are your login details:</p>
            <p>
                <strong>Username (Employee ID):</strong> {$username}<br>
                <strong>Password:</strong> {$password}
            </p>
            <p>Login here: <a href=\"{$loginUrl}\">{$loginUrl}</a></p>
            <p>Please change your password after your first login.</p>
            <p>Warm regards,<br><strong>Team Skills Hut Limited</strong></p>
        ";

        return $this->sendHtmlMail(
            $employee->email,
            $employee->name,
            'Your Login Details - ' . config('app.name'),
            $html
        );
    }

    /** 1) Brevo API  2) fallback: Laravel SMTP (.env) */
    protected function sendHtmlMail(string $toEmail, ?string $toName, string $subject, string $html): bool
    {
        $sent   = false;
        $apiKey = (string) config('services.brevo.key');

        // 1) Brevo API
        if ($apiKey !== '') {
            try {
                $response = Http::withHeaders([
                        'api-key' => $apiKey,
                        'accept'  => 'application/json',
                    ])
                    ->timeout(10)
                    ->post('https://api.brevo.com/v3/smtp/email', [
                        'sender' => [
                            'email' => config('mail.from.address'),
                            'name'  => config('mail.from.name'),
                        ],
                        'to'          => [['email' => $toEmail, 'name' => $toName ?? $toEmail]],
                        'subject'     => $subject,
                        'htmlContent' => $html,
                    ]);

                $sent = $response->successful();

                if (! $sent) {
                    Log::error('Credentials Brevo failed: ' . $response->status() . ' ' . $response->body());
                }
            } catch (\Throwable $e) {
                Log::error('Credentials Brevo exception: ' . $e->getMessage());
            }
        }

        // 2) Fallback: SMTP
        if (! $sent) {
            try {
                Mail::html($html, function ($message) use ($toEmail, $subject) {
                    $message->to($toEmail)->subject($subject);
                });
                $sent = true;
            } catch (\Throwable $e) {
                Log::error('Credentials SMTP fallback failed: ' . $e->getMessage());
            }
        }

        return $sent;
    }
}