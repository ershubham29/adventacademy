<?php

namespace App\Filament\Resources\GalleryImages;

use App\Filament\Resources\GalleryImages\Pages\ManageGalleryImages;
use App\Models\GalleryImage;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use UnitEnum;

class GalleryImageResource extends Resource
{
    protected static ?string $model = GalleryImage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static string|UnitEnum|null $navigationGroup = 'Content';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Gallery';

    protected static ?string $modelLabel = 'photo';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            FileUpload::make('image')
                ->image()
                ->imageEditor()
                ->disk('public')
                ->directory('gallery')
                ->maxSize(4096)
                ->required()
                ->columnSpanFull(),
            TextInput::make('caption')->maxLength(255),
            TextInput::make('album')->maxLength(60)->placeholder('Classrooms, Events, Achievements…')
                ->datalist(fn () => GalleryImage::query()->whereNotNull('album')->distinct()->orderBy('album')->pluck('album')->all())
                ->helperText('Optional. Visitors can filter the gallery by album.'),
            TextInput::make('alt')->label('Alt text')->maxLength(255)->helperText('Describes the photo for screen readers and Google.'),
            Toggle::make('is_active')->label('Show on website')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                ImageColumn::make('image')->disk('public')->imageHeight(64),
                TextColumn::make('caption')->searchable()->placeholder('—'),
                TextColumn::make('album')->badge()->color('gray')->placeholder('—')->sortable(),
                ToggleColumn::make('is_active')->label('Visible'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageGalleryImages::route('/'),
        ];
    }
}
