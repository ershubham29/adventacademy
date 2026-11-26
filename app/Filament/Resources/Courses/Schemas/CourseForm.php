<?php

namespace App\Filament\Resources\Courses\Schemas;

use App\Filament\Support\Hindi;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CourseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make('Course')
                    ->columnSpan(2)
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')->required()->maxLength(255)->columnSpanFull(),
                        TextInput::make('label')->required()->maxLength(20)->helperText('Big label on the left, e.g. "6–10" or "11–12".'),
                        TextInput::make('label_caption')->label('Label caption')->placeholder('Foundation program'),
                        TextInput::make('badge')->placeholder('New batches starting soon'),
                        TextInput::make('anchor')->label('Anchor ID')->alphaDash()->helperText('Lets you link to /courses#anchor'),
                        RichEditor::make('description')
                            ->toolbarButtons([['bold', 'italic', 'link'], ['bulletList'], ['undo', 'redo']])
                            ->columnSpanFull(),
                        TagsInput::make('subjects')->reorderable()->placeholder('Add subject')->columnSpanFull(),
                        TagsInput::make('features')->label('What students get')->reorderable()->placeholder('Add point')->columnSpanFull(),
                        Repeater::make('plans')
                            ->label('Pricing plans (optional)')
                            ->schema([
                                TextInput::make('price')->required()->placeholder('₹2,999'),
                                TextInput::make('text')->required()->placeholder('Maths + Science'),
                            ])
                            ->columns(2)->defaultItems(0)->reorderable()->columnSpanFull(),
                        TextInput::make('button_label')->placeholder('Enquire for Class 6–10'),
                        TextInput::make('button_url')->placeholder('/admissions'),
                    ]),
                Section::make('Visibility')
                    ->columnSpan(1)
                    ->schema([
                        Toggle::make('is_active')->label('Active')->default(true),
                        DatePicker::make('show_from')->native(false)->helperText('Optional. Hidden before this date.'),
                        DatePicker::make('show_until')->native(false)->helperText('Optional. Hidden automatically after this date, e.g. for crash courses.'),
                        TextInput::make('sort_order')->numeric()->default(0),
                    ]),
                Hindi::section([
                    TextInput::make('translations.hi.title')->label('Title')->columnSpanFull(),
                    TextInput::make('translations.hi.label_caption')->label('Label caption'),
                    TextInput::make('translations.hi.badge')->label('Badge'),
                    RichEditor::make('translations.hi.description')->label('Description')
                        ->toolbarButtons([['bold', 'italic', 'link'], ['bulletList'], ['undo', 'redo']])->columnSpanFull(),
                    TagsInput::make('translations.hi.subjects')->label('Subjects')->reorderable()->columnSpanFull(),
                    TagsInput::make('translations.hi.features')->label('What students get')->reorderable()->columnSpanFull(),
                    Repeater::make('translations.hi.plans')
                        ->label('Pricing plans')
                        ->schema([
                            TextInput::make('price')->required(),
                            TextInput::make('text')->required(),
                        ])
                        ->columns(2)->defaultItems(0)->reorderable()->columnSpanFull(),
                    TextInput::make('translations.hi.button_label')->label('Button label'),
                ]),
            ]);
    }
}
