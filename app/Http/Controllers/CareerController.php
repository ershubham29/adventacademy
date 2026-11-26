<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use App\Models\JobOpening;
use App\Notifications\NewJobApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;

class CareerController extends Controller
{
    public function store(Request $request)
    {
        // Honeypot: bots fill every field, people never see this one
        if ($request->filled('website')) {
            return $this->done();
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:190'],
            'position' => ['required', 'string', 'max:190'],
            'qualification' => ['nullable', 'string', 'max:190'],
            'experience' => ['nullable', 'string', 'max:120'],
            'message' => ['nullable', 'string', 'max:2000'],
            'resume' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
        ], [], [
            'resume' => __('CV / resume'),
        ]);

        $phone = preg_replace('/^(\+91|91|0)(?=\d{10}$)/', '', preg_replace('/[\s()\-]/', '', $data['phone']));
        if (! preg_match('/^[6-9]\d{9}$/', $phone)) {
            return back()->withErrors(['phone' => __('Please enter a valid 10-digit mobile number.')])->withInput()->withFragment('apply');
        }

        $opening = JobOpening::visible()->where('title', $data['position'])->first();

        $application = JobApplication::create([
            'job_opening_id' => $opening?->getKey(),
            'position' => $data['position'],
            'name' => $data['name'],
            'phone' => $phone,
            'email' => $data['email'] ?? null,
            'qualification' => $data['qualification'] ?? null,
            'experience' => $data['experience'] ?? null,
            'message' => $data['message'] ?? null,
            // Private disk: CVs are only downloadable from the admin panel
            'resume' => $request->file('resume')?->store('resumes', 'local'),
            'ip_address' => $request->ip(),
        ]);

        if ($to = setting('careers_notify_email') ?: setting('enquiry_notify_email')) {
            try {
                Notification::route('mail', $to)->notify(new NewJobApplication($application));
            } catch (\Throwable $e) {
                Log::warning('Job application notification failed: '.$e->getMessage());
            }
        }

        return $this->done();
    }

    private function done()
    {
        return back()->with('application_sent', true)->withFragment('apply');
    }
}
