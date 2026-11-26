<?php

namespace App\Filament\Resources\Banners;

use App\Filament\Resources\Banners\Pages\ManageBanners;
use App\Models\Banner;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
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

class BannerResource extends Resource
{
    protected static ?string $model = Banner::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|UnitEnum|null $navigationGroup = 'Content';

    protected static ?int $navigationSort = 6;

    protected static ?string $navigationLabel = 'Banners & promotions';

    protected static ?string $modelLabel = 'banner';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('title')->label('Description')->required()->maxLength(190)
                ->helperText('What the creative says, e.g. "Class 10 crash course, admissions open". Read out to screen readers.')->columnSpanFull(),
            FileUpload::make('image')->label('Desktop creative')->image()->imageEditor()->disk('public')->directory('banners')->maxSize(4096)->required()
                ->helperText('1920 × 640 px (3:1).'),
            FileUpload::make('mobile_image')->label('Mobile creative (optional)')->image()->imageEditor()->disk('public')->directory('banners')->maxSize(4096)
                ->helperText('1080 × 1080 px (square). Uses the desktop creative if empty.'),
            TextInput::make('link_url')->label('Link when clicked (optional)')->placeholder('/admissions or https://wa.me/…')->columnSpanFull(),
            DatePicker::make('show_from')->native(false)->helperText('Optional. Hidden before this date.'),
            DatePicker::make('show_until')->native(false)->helperText('Optional. Hidden after this date.'),
            Toggle::make('is_active')->label('Active')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                ImageColumn::make('image')->disk('public')->imageHeight(56),
                TextColumn::make('title')->searchable()->weight('bold')->description(fn (Banner $r) => $r->link_url),
                TextColumn::make('show_until')->label('Showing')->date('d M Y')->placeholder('Always')
                    ->color(fn (Banner $r) => $r->isCurrentlyVisible() ? null : 'danger')
                    ->description(fn (Banner $r) => $r->is_active && ! $r->isCurrentlyVisible() ? 'Not showing (outside dates)' : null),
                ToggleColumn::make('is_active')->label('Active'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageBanners::route('/')];
    }
}
