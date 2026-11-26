<?php

namespace App\Filament\Resources\Enquiries\Schemas;

use App\Models\Enquiry;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class EnquiryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Section::make('Enquiry')
                    ->columns(2)
                    ->schema([
                        TextInput::make('student_name')->required()->maxLength(120),
                        TextInput::make('phone')->label('Parent phone')->tel()->required()->prefix('+91')->regex('/^[6-9]\d{9}$/')->validationMessages(['regex' => 'Enter a 10-digit mobile number.']),
                        Select::make('course')
                            ->label('Class / course')
                            ->options(fn () => collect(setting('enquiry_courses', []))->pluck('label', 'label')->filter()->all())
                            ->searchable(),
                        Textarea::make('note')->rows(3)->columnSpanFull(),
                    ]),
                Section::make('Follow-up')
                    ->schema([
                        Select::make('status')->options(Enquiry::STATUSES)->default('new')->required()->selectablePlaceholder(false),
                        Textarea::make('admin_notes')->label('Internal notes')->rows(5),
                    ]),
            ]);
    }
}
