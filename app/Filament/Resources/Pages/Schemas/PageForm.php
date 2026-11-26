<?php

namespace App\Filament\Resources\Pages\Schemas;

use App\Filament\Support\PageBlocks;
use Filament\Forms\Components\Builder;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class PageForm
{
    protected static function sections(string $name): Builder
    {
        return Builder::make($name)
            ->label('Sections')
            ->blocks(PageBlocks::all())
            ->reorderableWithButtons()
            ->collapsible()
            ->collapsed(fn (string $operation) => $operation === 'edit')
            ->cloneable()
            ->blockPickerColumns(3)
            ->addActionLabel('Add section');
    }

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make('Page')
                    ->columnSpan(2)
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (Get $get, Set $set, ?string $state, string $operation) {
                                if ($operation === 'create' && blank($get('slug'))) {
                                    $set('slug', Str::slug($state));
                                }
                            }),
                        TextInput::make('slug')
                            ->required()
                            ->alphaDash()
                            ->unique(ignoreRecord: true)
                            ->prefix(url('/').'/')
                            ->helperText('The page address. Changing it breaks existing links.'),
                    ]),
                Section::make('Publishing')
                    ->columnSpan(1)
                    ->schema([
                        Toggle::make('is_published')->label('Published')->default(true),
                        Toggle::make('is_home')->label('Use as home page')->helperText('Shown at the site root.'),
                        Toggle::make('in_sitemap')->label('Include in sitemap')->default(true),
                        TextInput::make('sort_order')->numeric()->default(0),
                    ]),
                Tabs::make('language')
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make('Sections (English)')
                            ->icon('heroicon-o-squares-plus')
                            ->schema([
                                static::sections('blocks')
                                    ->helperText('Stack, reorder and edit the sections that make up this page.'),
                            ]),
                        Tab::make('Hindi version (हिन्दी)')
                            ->icon('heroicon-o-language')
                            ->schema([
                                TextInput::make('translations.hi.title')->label('Page title in Hindi'),
                                static::sections('translations.hi.blocks')
                                    ->helperText('Shown when a visitor switches to Hindi. Leave empty to show the English sections. Tip: use "Copy English sections to Hindi" at the top, then translate the text.'),
                                TextInput::make('translations.hi.meta_title')->label('Google title (Hindi)')->maxLength(255),
                                Textarea::make('translations.hi.meta_description')->label('Meta description (Hindi)')->rows(2)->maxLength(320),
                            ]),
                    ]),
                Section::make('SEO')
                    ->columnSpanFull()
                    ->columns(2)
                    ->collapsed()
                    ->schema([
                        TextInput::make('meta_title')->maxLength(255)->helperText('Browser tab / Google title. Defaults to "Title | Site name".'),
                        FileUpload::make('og_image')->label('Social share image')->image()->disk('public')->directory('pages')->helperText('1200×630 recommended. Defaults to the site image.'),
                        Textarea::make('meta_description')->rows(3)->maxLength(320)->columnSpanFull(),
                    ]),
            ]);
    }
}
