<?php

namespace App\Filament\Resources\JobApplications;

use App\Filament\Resources\JobApplications\Pages\EditJobApplication;
use App\Filament\Resources\JobApplications\Pages\ListJobApplications;
use App\Filament\Resources\JobApplications\Pages\ViewJobApplication;
use App\Models\JobApplication;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;
use UnitEnum;

class JobApplicationResource extends Resource
{
    protected static ?string $model = JobApplication::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedIdentification;

    protected static string|UnitEnum|null $navigationGroup = 'Leads';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Job applications';

    protected static ?string $recordTitleAttribute = 'name';

    public static function getNavigationBadge(): ?string
    {
        $new = JobApplication::where('status', 'new')->count();

        return $new ? (string) $new : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function canCreate(): bool
    {
        return false;
    }

    /** Admin-only download of a CV from the private disk. */
    public static function downloadCvAction(): Action
    {
        return Action::make('cv')
            ->label('Download CV')
            ->icon(Heroicon::OutlinedArrowDownTray)
            ->color('gray')
            ->visible(fn (JobApplication $r) => $r->resume && Storage::disk('local')->exists($r->resume))
            ->action(fn (JobApplication $r) => Storage::disk('local')->download(
                $r->resume,
                str($r->name)->slug().'-cv.'.pathinfo($r->resume, PATHINFO_EXTENSION),
            ));
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('status')->options(JobApplication::STATUSES)->required()->selectablePlaceholder(false),
            Textarea::make('admin_notes')->label('Internal notes')->rows(4)->columnSpanFull(),
        ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->columns(3)->components([
            Section::make('Applicant')->columnSpan(2)->columns(2)->schema([
                TextEntry::make('name'),
                TextEntry::make('position'),
                TextEntry::make('phone')->prefix('+91 ')->copyable()->url(fn (JobApplication $r) => 'tel:+91'.$r->phone),
                TextEntry::make('email')->placeholder('—')->copyable()->url(fn (JobApplication $r) => $r->email ? 'mailto:'.$r->email : null),
                TextEntry::make('qualification')->placeholder('—'),
                TextEntry::make('experience')->placeholder('—'),
                TextEntry::make('message')->placeholder('—')->columnSpanFull(),
            ]),
            Section::make('Follow-up')->columnSpan(1)->schema([
                TextEntry::make('status')->badge()->formatStateUsing(fn ($state) => JobApplication::STATUSES[$state] ?? $state),
                TextEntry::make('admin_notes')->label('Internal notes')->placeholder('—'),
                TextEntry::make('created_at')->label('Received')->dateTime('d M Y, h:i A'),
                TextEntry::make('resume')->label('CV')->formatStateUsing(fn ($state) => $state ? 'Uploaded ('.strtoupper(pathinfo($state, PATHINFO_EXTENSION)).')' : null)->placeholder('Not uploaded'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')->label('Received')->dateTime('d M Y')->sortable()->description(fn (JobApplication $r) => $r->created_at->diffForHumans()),
                TextColumn::make('name')->searchable()->weight('bold')->description(fn (JobApplication $r) => $r->qualification),
                TextColumn::make('position')->searchable()->badge()->color('gray'),
                TextColumn::make('phone')->prefix('+91 ')->searchable()->copyable(),
                IconColumn::make('resume')->label('CV')->icon(fn ($state) => $state ? Heroicon::OutlinedPaperClip : null),
                SelectColumn::make('status')->options(JobApplication::STATUSES)->selectablePlaceholder(false),
            ])
            ->filters([
                SelectFilter::make('status')->options(JobApplication::STATUSES)->multiple(),
                SelectFilter::make('position')->options(fn () => JobApplication::query()->distinct()->orderBy('position')->pluck('position', 'position')->all()),
            ])
            ->recordActions([
                static::downloadCvAction()->iconButton(),
                Action::make('whatsapp')->icon(Heroicon::OutlinedChatBubbleOvalLeft)->color('success')->iconButton()
                    ->url(fn (JobApplication $r) => 'https://wa.me/91'.$r->phone)->openUrlInNewTab(),
                ActionGroup::make([ViewAction::make(), EditAction::make(), DeleteAction::make()]),
            ])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListJobApplications::route('/'),
            'view' => ViewJobApplication::route('/{record}'),
            'edit' => EditJobApplication::route('/{record}/edit'),
        ];
    }
}
