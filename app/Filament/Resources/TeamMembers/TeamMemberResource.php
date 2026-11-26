<?php

namespace App\Filament\Resources\TeamMembers;

use App\Filament\Resources\TeamMembers\Pages\ManageTeamMembers;
use App\Filament\Support\Hindi;
use App\Models\TeamMember;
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

class TeamMemberResource extends Resource
{
    protected static ?string $model = TeamMember::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static string|UnitEnum|null $navigationGroup = 'Content';

    protected static ?int $navigationSort = 4;

    protected static ?string $navigationLabel = 'Team';

    protected static ?string $modelLabel = 'team member';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('name')->required()->maxLength(120),
            TextInput::make('designation')->placeholder('Founder & Director / Physics Faculty')->maxLength(120),
            Select::make('group')->options(TeamMember::GROUPS)->default('teacher')->required()->selectablePlaceholder(false)
                ->helperText('Sections on the Team block are grouped by this.'),
            TextInput::make('qualification')->placeholder('M.Sc. Physics, B.Ed. · 12 years teaching')->maxLength(190),
            Textarea::make('bio')->label('Short description')->rows(3)->maxLength(400)->columnSpanFull(),
            FileUpload::make('photo')->image()->imageEditor()->imageAspectRatio('4:5')->automaticallyCropImagesToAspectRatio()
                ->disk('public')->directory('team')->maxSize(4096)
                ->helperText('Portrait (4:5). Leave empty to show initials.'),
            Toggle::make('is_active')->label('Show on website')->default(true),
            Hindi::section([
                TextInput::make('translations.hi.name')->label('Name'),
                TextInput::make('translations.hi.designation')->label('Designation'),
                TextInput::make('translations.hi.qualification')->label('Qualification'),
                Textarea::make('translations.hi.bio')->label('Short description')->rows(3)->columnSpanFull(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                ImageColumn::make('photo')->disk('public')->circular()->imageHeight(44),
                TextColumn::make('name')->searchable()->weight('bold')->description(fn (TeamMember $r) => $r->designation),
                TextColumn::make('group')->badge()->formatStateUsing(fn ($state) => TeamMember::GROUPS[$state] ?? $state)->color('gray'),
                ToggleColumn::make('is_active')->label('Visible'),
            ])
            ->filters([SelectFilter::make('group')->options(TeamMember::GROUPS)])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageTeamMembers::route('/')];
    }
}
