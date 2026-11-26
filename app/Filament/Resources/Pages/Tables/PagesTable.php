<?php

namespace App\Filament\Resources\Pages\Tables;

use App\Models\Page;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ReplicateAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class PagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                TextColumn::make('title')->searchable()->weight('bold'),
                TextColumn::make('slug')->formatStateUsing(fn (Page $record) => $record->is_home ? '/' : '/'.$record->slug)->color('gray'),
                IconColumn::make('is_home')->label('Home')->boolean()->trueIcon('heroicon-s-home')->falseIcon(''),
                TextColumn::make('blocks')->label('Sections')->state(fn (Page $record) => count($record->blocks ?? [])),
                ToggleColumn::make('is_published')->label('Published'),
                TextColumn::make('updated_at')->since()->sortable(),
            ])
            ->recordActions([
                Action::make('view')->icon('heroicon-o-arrow-top-right-on-square')->url(fn (Page $record) => $record->url())->openUrlInNewTab(),
                EditAction::make(),
                ReplicateAction::make()
                    ->excludeAttributes(['is_home'])
                    ->mutateRecordDataUsing(function (array $data) {
                        $data['title'] .= ' (copy)';
                        $data['slug'] .= '-copy-'.now()->format('His');
                        $data['is_published'] = false;

                        return $data;
                    }),
                DeleteAction::make()->hidden(fn (Page $record) => $record->is_home),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
