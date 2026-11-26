<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class JobApplication extends Model
{
    public const STATUSES = [
        'new' => 'New',
        'shortlisted' => 'Shortlisted',
        'interview' => 'Interview',
        'hired' => 'Hired',
        'rejected' => 'Not selected',
    ];

    protected $fillable = [
        'job_opening_id', 'position', 'name', 'phone', 'email', 'qualification',
        'experience', 'message', 'resume', 'status', 'admin_notes', 'ip_address',
    ];

    public function opening(): BelongsTo
    {
        return $this->belongsTo(JobOpening::class, 'job_opening_id');
    }

    protected static function booted(): void
    {
        // CVs hold personal data: remove the file with the application
        static::deleted(fn (JobApplication $a) => $a->resume && Storage::disk('local')->delete($a->resume));
    }
}
