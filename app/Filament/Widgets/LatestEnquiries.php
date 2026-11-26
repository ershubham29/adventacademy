<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Enquiries\EnquiryResource;
use App\Models\Enquiry;
use Filament\Actions\Action;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestEnquiries extends TableWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Latest enquiries')
            ->query(Enquiry::query()->latest()->limit(10))
            ->paginated(false)
            ->columns([
                TextColumn::make('created_at')->label('Received')->since(),
                TextColumn::make('student_name')->weight('bold'),
                TextColumn::make('phone')->prefix('+91 ')->copyable(),
                TextColumn::make('course')->badge()->color('gray'),
                SelectColumn::make('status')->options(Enquiry::STATUSES)->selectablePlaceholder(false),
            ])
            ->recordActions([
                Action::make('whatsapp')->icon('heroicon-o-chat-bubble-oval-left')->color('success')->iconButton()
                    ->url(fn (Enquiry $r) => 'https://wa.me/91'.$r->phone)->openUrlInNewTab(),
            ])
            ->headerActions([
                Action::make('all')->label('View all')->url(EnquiryResource::getUrl('index'))->link(),
            ]);
    }
}
