<?php

namespace App\Filament\Resources\Events;

use App\Filament\Resources\Events\Pages\CreateEvent;
use App\Filament\Resources\Events\Pages\EditEvent;
use App\Filament\Resources\Events\Pages\ListEvents;
use App\Filament\Support\Hindi;
use App\Models\Event;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use UnitEnum;

class EventResource extends Resource
{
    protected static ?string $model = Event::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static string|UnitEnum|null $navigationGroup = 'Content';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(3)->components([
            Section::make('Event')->columnSpan(2)->columns(2)->schema([
                TextInput::make('title')->required()->maxLength(255)->columnSpanFull(),
                DatePicker::make('starts_on')->label('Date')->native(false)->required(),
                DatePicker::make('ends_on')->label('End date (multi-day events)')->native(false)->afterOrEqual('starts_on'),
                TextInput::make('time')->placeholder('10:00 AM – 1:00 PM'),
                TextInput::make('location')->placeholder('Advent Academy, Kankarbagh'),
                Textarea::make('summary')->rows(2)->maxLength(500)->columnSpanFull()->helperText('Shown on the event card.'),
                RichEditor::make('description')->columnSpanFull()
                    ->toolbarButtons([['bold', 'italic', 'link'], ['h2', 'h3'], ['bulletList', 'orderedList'], ['undo', 'redo']]),
            ]),
            Section::make('Publishing')->columnSpan(1)->schema([
                Toggle::make('is_active')->label('Show on website')->default(true),
                TextInput::make('slug')->alphaDash()->unique(ignoreRecord: true)->helperText('Web address. Leave empty to create it from the title.'),
                FileUpload::make('cover_image')->image()->imageEditor()->disk('public')->directory('events')->maxSize(4096)
                    ->helperText('Card image. Defaults to the first photo.'),
            ]),
            Section::make('Photos')->description('Drag to reorder. Visitors can open them full screen.')->columnSpanFull()->schema([
                FileUpload::make('photos')->hiddenLabel()->image()->multiple()->reorderable()->appendFiles()
                    ->panelLayout('grid')->disk('public')->directory('events')->maxSize(4096)->maxFiles(60),
            ]),
            Hindi::section([
                TextInput::make('translations.hi.title')->label('Title'),
                TextInput::make('translations.hi.location')->label('Location'),
                Textarea::make('translations.hi.summary')->label('Summary')->rows(2)->columnSpanFull(),
                RichEditor::make('translations.hi.description')->label('Description')->columnSpanFull()
                    ->toolbarButtons([['bold', 'italic', 'link'], ['h2', 'h3'], ['bulletList', 'orderedList'], ['undo', 'redo']]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('starts_on', 'desc')
            ->columns([
                ImageColumn::make('cover')->state(fn (Event $r) => $r->cover_image ?: ($r->photos[0] ?? null))->disk('public')->imageHeight(48),
                TextColumn::make('title')->searchable()->weight('bold')->description(fn (Event $r) => $r->location),
                TextColumn::make('starts_on')->label('Date')->sortable()->state(fn (Event $r) => $r->dateRange())
                    ->description(fn (Event $r) => $r->isUpcoming() ? 'Upcoming' : 'Past'),
                TextColumn::make('photos')->label('Photos')->state(fn (Event $r) => count($r->photos ?? [])),
                ToggleColumn::make('is_active')->label('Visible'),
            ])
            ->recordActions([
                Action::make('view')->icon(Heroicon::OutlinedArrowTopRightOnSquare)->color('gray')
                    ->url(fn (Event $r) => $r->url())->openUrlInNewTab()->visible(fn (Event $r) => $r->is_active),
                EditAction::make(),
            ])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListEvents::route('/'),
            'create' => CreateEvent::route('/create'),
            'edit' => EditEvent::route('/{record}/edit'),
        ];
    }
}
