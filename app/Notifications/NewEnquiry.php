<?php

namespace App\Notifications;

use App\Models\Enquiry;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewEnquiry extends Notification
{
    public function __construct(public Enquiry $enquiry) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $e = $this->enquiry;

        return (new MailMessage)
            ->subject('New enquiry: '.$e->student_name.' ('.($e->course ?: 'course not chosen').')')
            ->line('Student: '.$e->student_name)
            ->line('Parent phone: +91 '.$e->phone)
            ->line('Class / course: '.($e->course ?: '—'))
            ->when($e->note, fn ($m) => $m->line('Note: '.$e->note))
            ->action('Open in admin', url('/admin/enquiries/'.$e->getKey()));
    }
}
