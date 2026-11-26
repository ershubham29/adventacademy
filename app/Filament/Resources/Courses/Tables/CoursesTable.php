<?php

namespace App\Filament\Resources\Courses\Tables;

use App\Models\Course;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ReplicateAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class CoursesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                TextColumn::make('label')->badge()->color('gray'),
                TextColumn::make('title')->searchable()->weight('bold')->description(fn (Course $r) => $r->label_caption),
                TextColumn::make('badge')->toggleable(),
                TextColumn::make('show_until')->date('d M Y')->placeholder('Always')
                    ->color(fn (Course $r) => $r->isCurrentlyVisible() ? null : 'danger')
                    ->description(fn (Course $r) => $r->is_active && ! $r->isCurrentlyVisible() ? 'Not showing (outside dates)' : null),
                ToggleColumn::make('is_active')->label('Active'),
            ])
            ->recordActions([
                EditAction::make(),
                ReplicateAction::make()->mutateRecordDataUsing(function (array $data) {
                    $data['title'] .= ' (copy)';
                    $data['is_active'] = false;

                    return $data;
                }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
