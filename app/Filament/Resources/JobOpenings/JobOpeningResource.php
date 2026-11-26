<?php

namespace App\Filament\Resources\JobOpenings;

use App\Filament\Resources\JobOpenings\Pages\ManageJobOpenings;
use App\Filament\Support\Hindi;
use App\Models\JobOpening;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use UnitEnum;

class JobOpeningResource extends Resource
{
    protected static ?string $model = JobOpening::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBriefcase;

    protected static string|UnitEnum|null $navigationGroup = 'Content';

    protected static ?int $navigationSort = 7;

    protected static ?string $navigationLabel = 'Job openings';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('title')->label('Position')->required()->maxLength(190)->placeholder('Chemistry Faculty (Class 11–12, NEET)')->columnSpanFull(),
            Select::make('employment_type')->label('Type')->options(JobOpening::TYPES)->default('full_time')->required()->selectablePlaceholder(false),
            TextInput::make('experience')->placeholder('2+ years teaching'),
            TextInput::make('location')->placeholder('Kankarbagh, Patna'),
            DatePicker::make('show_until')->label('Hide after')->native(false)->helperText('Optional closing date.'),
            RichEditor::make('description')->label('Responsibilities & requirements')->columnSpanFull()
                ->toolbarButtons([['bold', 'italic', 'link'], ['bulletList', 'orderedList'], ['undo', 'redo']]),
            Toggle::make('is_active')->label('Open (show on website)')->default(true),
            Hindi::section([
                TextInput::make('translations.hi.title')->label('Position'),
                TextInput::make('translations.hi.experience')->label('Experience'),
                RichEditor::make('translations.hi.description')->label('Responsibilities & requirements')->columnSpanFull()
                    ->toolbarButtons([['bold', 'italic', 'link'], ['bulletList', 'orderedList'], ['undo', 'redo']]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                TextColumn::make('title')->label('Position')->searchable()->weight('bold')->description(fn (JobOpening $r) => $r->experience),
                TextColumn::make('employment_type')->label('Type')->badge()->color('gray')->formatStateUsing(fn ($state) => JobOpening::TYPES[$state] ?? $state),
                TextColumn::make('applications_count')->counts('applications')->label('Applications'),
                TextColumn::make('show_until')->label('Closes')->date('d M Y')->placeholder('—'),
                ToggleColumn::make('is_active')->label('Open'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageJobOpenings::route('/')];
    }
}
