<?php

namespace App\Filament\Resources\Notices;

use App\Filament\Resources\Notices\Pages\CreateNotice;
use App\Filament\Resources\Notices\Pages\EditNotice;
use App\Filament\Resources\Notices\Pages\ListNotices;
use App\Filament\Support\Hindi;
use App\Models\Notice;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class NoticeResource extends Resource
{
    protected static ?string $model = Notice::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMegaphone;

    protected static string|UnitEnum|null $navigationGroup = 'Content';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Notice board';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(3)->components([
            Section::make('Notice')->columnSpan(2)->columns(2)->schema([
                TextInput::make('title')->required()->maxLength(255)->columnSpanFull(),
                Select::make('category')->options(Notice::CATEGORIES)->default('notice')->required()->selectablePlaceholder(false),
                TextInput::make('slug')->alphaDash()->unique(ignoreRecord: true)->maxLength(255)
                    ->helperText('Web address. Leave empty to create it from the title.'),
                Textarea::make('summary')->rows(2)->maxLength(500)->columnSpanFull()
                    ->helperText('One or two lines shown in the list.'),
                RichEditor::make('body')->label('Full details')->columnSpanFull()
                    ->toolbarButtons([['bold', 'italic', 'link'], ['h2', 'h3'], ['bulletList', 'orderedList'], ['table'], ['undo', 'redo']]),
                FileUpload::make('attachment')->label('Attachment (PDF or image)')
                    ->disk('public')->directory('notices')->maxSize(10240)
                    ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png', 'image/webp'])
                    ->downloadable()->openable()
                    ->helperText('e.g. the result sheet or timetable. Up to 10 MB.'),
                TextInput::make('link_url')->label('External link (optional)')->url()->placeholder('https://…'),
            ]),
            Section::make('Publishing')->columnSpan(1)->schema([
                Toggle::make('is_active')->label('Published')->default(true),
                Toggle::make('is_pinned')->label('Pin to top')->helperText('Pinned notices stay above newer ones.'),
                DateTimePicker::make('published_at')->label('Publish date')->native(false)->default(now())->seconds(false)
                    ->helperText('Set a future date to schedule it.'),
                DatePicker::make('expires_at')->label('Hide after')->native(false)->helperText('Optional.'),
            ]),
            Hindi::section([
                TextInput::make('translations.hi.title')->label('Title')->columnSpanFull(),
                Textarea::make('translations.hi.summary')->label('Summary')->rows(2)->columnSpanFull(),
                RichEditor::make('translations.hi.body')->label('Full details')->columnSpanFull()
                    ->toolbarButtons([['bold', 'italic', 'link'], ['h2', 'h3'], ['bulletList', 'orderedList'], ['table'], ['undo', 'redo']]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('published_at', 'desc')
            ->columns([
                IconColumn::make('is_pinned')->label('Pinned')->icon(fn ($state) => $state ? Heroicon::OutlinedMapPin : null)->color('warning'),
                TextColumn::make('title')->searchable()->weight('bold')->wrap()->description(fn (Notice $r) => $r->summary ? str($r->summary)->limit(80) : null),
                TextColumn::make('category')->badge()->formatStateUsing(fn ($state) => Notice::CATEGORIES[$state] ?? $state)
                    ->color(fn ($state) => match ($state) {
                        'result' => 'success', 'news' => 'info', 'class' => 'primary', default => 'warning'
                    }),
                TextColumn::make('published_at')->label('Published')->dateTime('d M Y, h:i A')->sortable()
                    ->description(fn (Notice $r) => $r->published_at->isFuture() ? 'Scheduled' : ($r->expires_at?->isPast() ? 'Expired' : null)),
                IconColumn::make('attachment')->label('File')->icon(fn ($state) => $state ? Heroicon::OutlinedPaperClip : null),
                ToggleColumn::make('is_active')->label('Published'),
            ])
            ->filters([
                SelectFilter::make('category')->options(Notice::CATEGORIES),
            ])
            ->recordActions([
                Action::make('view')->icon(Heroicon::OutlinedArrowTopRightOnSquare)->color('gray')
                    ->url(fn (Notice $r) => $r->url())->openUrlInNewTab()->visible(fn (Notice $r) => $r->isVisible()),
                EditAction::make(),
            ])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListNotices::route('/'),
            'create' => CreateNotice::route('/create'),
            'edit' => EditNotice::route('/{record}/edit'),
        ];
    }
}
