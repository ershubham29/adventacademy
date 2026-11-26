<?php

namespace App\Filament\Resources\Enquiries\Schemas;

class EnquiryStatusColor
{
    public static function for(?string $status): string
    {
        return match ($status) {
            'new' => 'warning',
            'contacted' => 'info',
            'demo_booked' => 'primary',
            'admitted' => 'success',
            default => 'gray',
        };
    }
}
