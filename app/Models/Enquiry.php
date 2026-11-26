<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    public const STATUSES = [
        'new' => 'New',
        'contacted' => 'Contacted',
        'demo_booked' => 'Demo booked',
        'admitted' => 'Admitted',
        'closed' => 'Closed',
    ];

    protected $fillable = [
        'student_name', 'phone', 'course', 'note', 'status', 'admin_notes',
        'source_url', 'ip_address', 'user_agent',
    ];
}
