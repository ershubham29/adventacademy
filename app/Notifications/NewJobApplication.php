<?php

namespace App\Notifications;

use App\Models\JobApplication;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewJobApplication extends Notification
{
    public function __construct(public JobApplication $application) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $a = $this->application;

        return (new MailMessage)
            ->subject('New job application: '.$a->name.' ('.$a->position.')')
            ->line('Position: '.$a->position)
            ->line('Name: '.$a->name)
            ->line('Phone: +91 '.$a->phone)
            ->when($a->email, fn ($m) => $m->line('Email: '.$a->email))
            ->when($a->qualification, fn ($m) => $m->line('Qualification: '.$a->qualification))
            ->when($a->experience, fn ($m) => $m->line('Experience: '.$a->experience))
            ->line($a->resume ? 'A CV is attached in the admin panel.' : 'No CV uploaded.')
            ->action('Open in admin', url('/admin/job-applications/'.$a->getKey()));
    }
}
