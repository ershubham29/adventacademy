<?php

namespace App\Filament\Resources\Enquiries\Tables;

use App\Models\Enquiry;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class EnquiriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')->label('Received')->dateTime('d M Y, h:i A')->sortable()->description(fn (Enquiry $r) => $r->created_at->diffForHumans()),
                TextColumn::make('student_name')->searchable()->weight('bold'),
                TextColumn::make('phone')->label('Parent phone')->searchable()->prefix('+91 ')->copyable(),
                TextColumn::make('course')->label('Class / course')->badge()->color('gray')->searchable()->placeholder('—'),
                TextColumn::make('note')->limit(40)->tooltip(fn (Enquiry $r) => $r->note)->toggleable(isToggledHiddenByDefault: true),
                SelectColumn::make('status')->options(Enquiry::STATUSES)->selectablePlaceholder(false),
            ])
            ->filters([
                SelectFilter::make('status')->options(Enquiry::STATUSES)->multiple(),
                SelectFilter::make('course')->label('Class / course')
                    ->options(fn () => Enquiry::query()->whereNotNull('course')->distinct()->orderBy('course')->pluck('course', 'course')->all()),
                Filter::make('received')
                    ->schema([
                        DatePicker::make('from')->native(false),
                        DatePicker::make('until')->native(false),
                    ])
                    ->query(fn (Builder $q, array $data) => $q
                        ->when($data['from'] ?? null, fn ($q, $d) => $q->whereDate('created_at', '>=', $d))
                        ->when($data['until'] ?? null, fn ($q, $d) => $q->whereDate('created_at', '<=', $d))),
            ])
            ->recordActions([
                Action::make('whatsapp')
                    ->label('WhatsApp')
                    ->icon('heroicon-o-chat-bubble-oval-left')
                    ->color('success')
                    ->url(fn (Enquiry $r) => 'https://wa.me/91'.$r->phone.'?text='.rawurlencode('Hello, this is '.setting('site_name', 'Advent Academy').' regarding your enquiry for '.$r->student_name.'.'))
                    ->openUrlInNewTab(),
                Action::make('call')->icon('heroicon-o-phone')->color('gray')->url(fn (Enquiry $r) => 'tel:+91'.$r->phone),
                ActionGroup::make([
                    ViewAction::make(),
                    EditAction::make(),
                    DeleteAction::make(),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('status')
                        ->label('Change status')
                        ->icon('heroicon-o-tag')
                        ->schema([Select::make('status')->options(Enquiry::STATUSES)->required()])
                        ->action(fn (Collection $records, array $data) => Enquiry::whereKey($records->modelKeys())->update(['status' => $data['status']]))
                        ->deselectRecordsAfterCompletion(),
                    BulkAction::make('export')
                        ->label('Export CSV')
                        ->icon('heroicon-o-arrow-down-tray')
                        ->action(fn (Collection $records) => static::csv($records)),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function csv(Collection $records)
    {
        return response()->streamDownload(function () use ($records) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Received', 'Student', 'Parent phone', 'Class / course', 'Note', 'Status', 'Internal notes']);
            foreach ($records as $r) {
                fputcsv($out, [$r->created_at->format('Y-m-d H:i'), $r->student_name, '+91 '.$r->phone, $r->course, $r->note, Enquiry::STATUSES[$r->status] ?? $r->status, $r->admin_notes]);
            }
            fclose($out);
        }, 'enquiries-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv']);
    }
}
