<?php

namespace App\Filament\Resources\Testimonials;

use App\Filament\Resources\Testimonials\Pages\ManageTestimonials;
use App\Filament\Support\Hindi;
use App\Models\Testimonial;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class TestimonialResource extends Resource
{
    protected static ?string $model = Testimonial::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleBottomCenterText;

    protected static string|UnitEnum|null $navigationGroup = 'Content';

    protected static ?int $navigationSort = 5;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('name')->required()->maxLength(120),
            Select::make('type')->label('Said by')->options(Testimonial::TYPES)->default('student')->required()->selectablePlaceholder(false),
            TextInput::make('detail')->placeholder('Class 12, 2026 · NEET 640/720')->maxLength(190)
                ->helperText('Class, batch, result or subject.'),
            Select::make('rating')->label('Star rating (optional)')->options([5 => '★★★★★', 4 => '★★★★', 3 => '★★★']),
            Textarea::make('quote')->required()->rows(4)->maxLength(800)->columnSpanFull(),
            FileUpload::make('photo')->image()->avatar()->imageEditor()->disk('public')->directory('testimonials')->maxSize(2048),
            Toggle::make('is_active')->label('Show on website')->default(true),
            Hindi::section([
                TextInput::make('translations.hi.name')->label('Name'),
                TextInput::make('translations.hi.detail')->label('Detail'),
                Textarea::make('translations.hi.quote')->label('Quote')->rows(4)->columnSpanFull(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                ImageColumn::make('photo')->disk('public')->circular()->imageHeight(40),
                TextColumn::make('name')->searchable()->weight('bold')->description(fn (Testimonial $r) => $r->detail),
                TextColumn::make('type')->badge()->formatStateUsing(fn ($state) => Testimonial::TYPES[$state] ?? $state)
                    ->color(fn ($state) => match ($state) {
                        'teacher' => 'primary', 'parent' => 'info', default => 'success'
                    }),
                TextColumn::make('quote')->limit(70)->wrap(),
                ToggleColumn::make('is_active')->label('Visible'),
            ])
            ->filters([SelectFilter::make('type')->options(Testimonial::TYPES)])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageTestimonials::route('/')];
    }
}
