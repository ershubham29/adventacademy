<?php

namespace App\Filament\Resources\Posts;

use App\Filament\Resources\Posts\Pages\CreatePost;
use App\Filament\Resources\Posts\Pages\EditPost;
use App\Filament\Resources\Posts\Pages\ListPosts;
use App\Filament\Support\Hindi;
use App\Models\Post;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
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

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedNewspaper;

    protected static string|UnitEnum|null $navigationGroup = 'Content';

    protected static ?int $navigationSort = 8;

    protected static ?string $navigationLabel = 'Blog posts';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(3)->components([
            Section::make('Post')->columnSpan(2)->schema([
                TextInput::make('title')->required()->maxLength(255),
                Textarea::make('excerpt')->rows(2)->maxLength(500)
                    ->helperText('Short summary shown on the blog card and in search/social previews.'),
                RichEditor::make('body')->required()
                    ->toolbarButtons([['bold', 'italic', 'underline', 'link'], ['h2', 'h3', 'blockquote'], ['bulletList', 'orderedList'], ['attachFiles', 'table'], ['undo', 'redo']])
                    ->fileAttachmentsDisk('public')->fileAttachmentsDirectory('blog')->fileAttachmentsVisibility('public'),
            ]),
            Section::make('Publishing')->columnSpan(1)->schema([
                Toggle::make('is_active')->label('Published')->default(true),
                DateTimePicker::make('published_at')->label('Publish date')->native(false)->default(now())->seconds(false)
                    ->helperText('Set a future date to schedule it.'),
                TextInput::make('author')->placeholder('Advent Academy'),
                TextInput::make('slug')->alphaDash()->unique(ignoreRecord: true)->helperText('Web address. Leave empty to create it from the title.'),
                FileUpload::make('cover_image')->image()->imageEditor()->disk('public')->directory('blog')->maxSize(4096)
                    ->helperText('Shown on the card and when the post is shared. 1200×630 works best.'),
            ]),
            Hindi::section([
                TextInput::make('translations.hi.title')->label('Title')->columnSpanFull(),
                Textarea::make('translations.hi.excerpt')->label('Excerpt')->rows(2)->columnSpanFull(),
                RichEditor::make('translations.hi.body')->label('Body')->columnSpanFull()
                    ->toolbarButtons([['bold', 'italic', 'underline', 'link'], ['h2', 'h3', 'blockquote'], ['bulletList', 'orderedList'], ['table'], ['undo', 'redo']]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('published_at', 'desc')
            ->columns([
                ImageColumn::make('cover_image')->label('Cover')->disk('public')->imageHeight(48),
                TextColumn::make('title')->searchable()->weight('bold')->description(fn (Post $r) => $r->author),
                TextColumn::make('published_at')->label('Published')->dateTime('j M Y, g:i A')->sortable()
                    ->description(fn (Post $r) => $r->published_at?->isFuture() ? 'Scheduled' : null),
                ToggleColumn::make('is_active')->label('Visible'),
            ])
            ->recordActions([
                Action::make('view')->icon(Heroicon::OutlinedArrowTopRightOnSquare)->color('gray')
                    ->url(fn (Post $r) => $r->url())->openUrlInNewTab()->visible(fn (Post $r) => $r->isVisible()),
                EditAction::make(),
            ])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPosts::route('/'),
            'create' => CreatePost::route('/create'),
            'edit' => EditPost::route('/{record}/edit'),
        ];
    }
}
