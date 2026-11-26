<?php

namespace App\Filament\Resources\Enquiries\Schemas;

use App\Models\Enquiry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class EnquiryInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make('Enquiry')
                    ->columnSpan(2)
                    ->columns(2)
                    ->schema([
                        TextEntry::make('student_name'),
                        TextEntry::make('phone')->label('Parent phone')->prefix('+91 ')->copyable()->url(fn (Enquiry $r) => 'tel:+91'.$r->phone),
                        TextEntry::make('course')->label('Class / course')->placeholder('—'),
                        TextEntry::make('created_at')->label('Received')->dateTime('d M Y, h:i A'),
                        TextEntry::make('note')->placeholder('—')->columnSpanFull(),
                    ]),
                Section::make('Follow-up')
                    ->columnSpan(1)
                    ->schema([
                        TextEntry::make('status')->badge()->formatStateUsing(fn ($state) => Enquiry::STATUSES[$state] ?? $state)->color(fn ($state) => EnquiryStatusColor::for($state)),
                        TextEntry::make('admin_notes')->label('Internal notes')->placeholder('—'),
                        TextEntry::make('source_url')->label('Sent from page')->placeholder('—'),
                    ]),
            ]);
    }
}
