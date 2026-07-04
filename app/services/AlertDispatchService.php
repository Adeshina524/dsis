<?php

namespace App\Services;

use App\Mail\CounsellorAlertMail;
use App\Mail\WellbeingCheckInMail;
use App\Models\Alert;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class AlertDispatchService
{
    public function __construct(protected TermiiSmsService $sms) {}

    public function dispatch(Alert $alert): void
    {
        $student = $alert->student;

        // 1. Email to the student
        try {
            Mail::to($student->user->email ?? null)->send(new WellbeingCheckInMail($student));
            $alert->email_status = 'sent';
        } catch (\Throwable $e) {
            $alert->email_status = 'failed';
        }

        // 2. SMS to the student
        $phone = $student->user->phone ?? null;
        if ($phone) {
            $sent = $this->sms->send(
                $phone,
                "FUTA Wellbeing: We'd like to check in with you. Please reach out to the Student Counselling Unit, or check your portal for details."
            );
            $alert->sms_status = $sent ? 'sent' : 'failed';
        } else {
            $alert->sms_status = 'failed';
        }

        $alert->save();

        // 3. Notify active counsellors (best-effort; not individually tracked in the schema)
        $riskScore = $student->riskScores()->latest('score_date')->first();

        if ($riskScore) {
            User::where('role', 'counsellor')->where('is_active', true)->get()
                ->each(function (User $counsellor) use ($riskScore) {
                    try {
                        Mail::to($counsellor->email)->send(new CounsellorAlertMail($riskScore));
                    } catch (\Throwable $e) {
                        // best-effort — doesn't block the student-facing alert above
                    }
                });
        }
    }
}