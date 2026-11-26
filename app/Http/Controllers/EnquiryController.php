<?php

namespace App\Http\Controllers;

use App\Models\Enquiry;
use App\Notifications\NewEnquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;

class EnquiryController extends Controller
{
    public function store(Request $request)
    {
        // Honeypot: bots fill every field, people never see this one
        if ($request->filled('website')) {
            return $this->respond($request, null);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:20'],
            'course' => ['nullable', 'string', 'max:120'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        $phone = $this->normaliseMobile($data['phone']);
        if (! $phone) {
            return $this->respond($request, null, ['phone' => 'Please enter a valid 10-digit mobile number.']);
        }

        $enquiry = Enquiry::create([
            'student_name' => $data['name'],
            'phone' => $phone,
            'course' => $data['course'] ?? null,
            'note' => $data['note'] ?? null,
            'source_url' => substr((string) $request->headers->get('referer'), 0, 255) ?: null,
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 255),
        ]);

        if ($to = setting('enquiry_notify_email')) {
            try {
                Notification::route('mail', $to)->notify(new NewEnquiry($enquiry));
            } catch (\Throwable $e) {
                Log::warning('Enquiry notification failed: '.$e->getMessage());
            }
        }

        return $this->respond($request, $enquiry);
    }

    private function respond(Request $request, ?Enquiry $enquiry, array $errors = [])
    {
        if ($request->expectsJson()) {
            return $errors
                ? response()->json(['ok' => false, 'errors' => $errors], 422)
                : response()->json(['ok' => true]);
        }

        if ($errors) {
            return back()->withErrors($errors)->withInput();
        }

        // Without JavaScript: open WhatsApp with the details, just as the scripted form does
        if ($enquiry) {
            $text = setting('enquiry_whatsapp_intro', 'Hello, I would like to enquire.')."\n"
                .'Student: '.$enquiry->student_name."\n"
                .'Class / Course: '.$enquiry->course."\n"
                .'Parent phone: +91 '.$enquiry->phone
                .($enquiry->note ? "\n".$enquiry->note : '');

            return redirect()->away(wa_link($text));
        }

        return back()->with('enquiry_sent', true);
    }

    /** "9876543210", "+91 98765 43210", "098765-43210" -> "9876543210"; null if not a valid Indian mobile. */
    private function normaliseMobile(string $value): ?string
    {
        $digits = preg_replace('/^(\+91|91|0)(?=\d{10}$)/', '', preg_replace('/[\s()\-]/', '', $value));

        return preg_match('/^[6-9]\d{9}$/', $digits) ? $digits : null;
    }
}
