<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class ManageSettings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|UnitEnum|null $navigationGroup = 'Website';

    protected static ?int $navigationSort = 10;

    protected static ?string $navigationLabel = 'Site settings';

    protected static ?string $title = 'Site settings';

    protected static ?string $slug = 'settings';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(Setting::allValues());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Tabs::make('settings')->persistTabInQueryString()->tabs([
                    Tab::make('Brand')->icon(Heroicon::OutlinedSparkles)->schema([
                        Grid::make(2)->schema([
                            TextInput::make('site_name')->required(),
                            TextInput::make('tagline'),
                            TextInput::make('brand_main')->label('Logo text (large)')->placeholder('ADVENT'),
                            TextInput::make('brand_sub')->label('Logo text (small)')->placeholder('ACADEMY'),
                            FileUpload::make('logo')->label('Logo image (optional)')->image()->disk('public')->directory('settings')
                                ->helperText('Leave empty to use the built-in triangle logo.'),
                            ColorPicker::make('theme_color')->label('Browser theme colour'),
                        ]),
                    ]),
                    Tab::make('Contact')->icon(Heroicon::OutlinedPhone)->schema([
                        Grid::make(3)->schema([
                            TextInput::make('phone')->label('Phone (international, no spaces)')->placeholder('+917004910439')->required(),
                            TextInput::make('phone_display')->label('Phone (short display)')->placeholder('70049 10439'),
                            TextInput::make('phone_international')->label('Phone (full display)')->placeholder('+91 70049 10439'),
                            TextInput::make('whatsapp')->label('WhatsApp number')->placeholder('917004910439')->helperText('Country code + number, digits only. Enquiries are sent here.')->required(),
                            TextInput::make('email')->email(),
                        ]),
                        Textarea::make('address')->label('Address (as shown on the site)')->rows(2),
                        TextInput::make('maps_url')->label('Google Maps link')->url(),
                        Section::make('Address details for Google (structured data)')->collapsed()->columns(3)->schema([
                            TextInput::make('address_street')->label('Street'),
                            TextInput::make('address_locality')->label('Locality'),
                            TextInput::make('address_city')->label('City'),
                            TextInput::make('address_region')->label('State'),
                            TextInput::make('address_postcode')->label('PIN code'),
                        ]),
                        Section::make('Social media')
                            ->description('Icons appear in the header, footer, mobile menu and contact sections for every link filled in.')
                            ->columns(2)->schema([
                                TextInput::make('instagram_url')->url(),
                                TextInput::make('instagram_handle')->placeholder('@advent_academy_official'),
                                TextInput::make('facebook_url')->url(),
                                TextInput::make('youtube_url')->label('YouTube channel URL')->url(),
                                TextInput::make('x_url')->label('X (Twitter) URL')->url(),
                                TextInput::make('linkedin_url')->label('LinkedIn URL')->url(),
                                TextInput::make('telegram_url')->label('Telegram channel URL')->url()->placeholder('https://t.me/…'),
                                Toggle::make('social_in_topbar')->label('Show icons in the top bar')->default(true)->inline(false),
                            ]),
                    ]),
                    Tab::make('Header & menu')->icon(Heroicon::OutlinedBars3)->schema([
                        TextInput::make('topbar_text')->label('Top bar text'),
                        Repeater::make('nav_items')->label('Main menu')
                            ->schema([
                                TextInput::make('label')->required(),
                                TextInput::make('label_hi')->label('Label (Hindi)'),
                                TextInput::make('url')->required()->placeholder('/about'),
                                Toggle::make('is_cta')->label('Highlight as button')->inline(false),
                            ])
                            ->columns(4)->reorderable()->itemLabel(fn (array $state) => $state['label'] ?? null)->addActionLabel('Add menu item'),
                    ]),
                    Tab::make('Footer')->icon(Heroicon::OutlinedRectangleGroup)->schema([
                        Textarea::make('footer_about')->label('About text')->rows(2),
                        TextInput::make('footer_programs')->label('Programs line'),
                        Repeater::make('footer_columns')->label('Link columns')
                            ->schema([
                                TextInput::make('heading')->required(),
                                TextInput::make('heading_hi')->label('Heading (Hindi)'),
                                Repeater::make('links')->schema([
                                    TextInput::make('label')->required(),
                                    TextInput::make('label_hi')->label('Label (Hindi)'),
                                    TextInput::make('url')->required(),
                                ])->columns(3)->reorderable()->itemLabel(fn (array $state) => $state['label'] ?? null),
                            ])
                            ->reorderable()->collapsible()->itemLabel(fn (array $state) => $state['heading'] ?? null),
                        Grid::make(2)->schema([
                            TextInput::make('footer_visit_heading')->label('Address column heading')->placeholder('Visit us'),
                            TextInput::make('copyright')->helperText('{year} is replaced with the current year.'),
                            TextInput::make('footer_middle')->label('Bottom line text'),
                            TextInput::make('credit_label')->label('Developer credit'),
                            TextInput::make('credit_url')->label('Developer link')->url(),
                        ]),
                    ]),
                    Tab::make('Enquiry form')->icon(Heroicon::OutlinedChatBubbleLeftRight)->schema([
                        Repeater::make('enquiry_courses')->label('Class / course options')
                            ->schema([
                                TextInput::make('label')->required(),
                                DatePicker::make('show_until')->native(false)->helperText('Optional: hide after this date'),
                            ])
                            ->columns(2)->reorderable()->itemLabel(fn (array $state) => $state['label'] ?? null)->addActionLabel('Add option'),
                        Grid::make(2)->schema([
                            TextInput::make('enquiry_whatsapp_intro')->label('WhatsApp message greeting'),
                            TextInput::make('enquiry_button')->label('Submit button text'),
                            TextInput::make('enquiry_help')->label('Text under the button'),
                            TextInput::make('enquiry_thanks')->label('Thank-you message'),
                            TextInput::make('enquiry_notify_email')->label('Email new enquiries to')->email()
                                ->helperText('Optional. Needs mail settings (MAIL_*) in .env.'),
                            TextInput::make('careers_notify_email')->label('Email job applications to')->email()
                                ->helperText('Optional. Defaults to the enquiry email.'),
                        ]),
                    ]),
                    Tab::make('WhatsApp & pop-up')->icon(Heroicon::OutlinedChatBubbleOvalLeftEllipsis)->schema([
                        Section::make('Floating WhatsApp button')->columns(2)->schema([
                            Toggle::make('whatsapp_button')->label('Show the WhatsApp button on every page')->default(true)->columnSpanFull(),
                            TextInput::make('whatsapp_button_label')->label('Button text')->placeholder('WhatsApp now'),
                            TextInput::make('whatsapp_message')->label('Pre-filled message')->placeholder('Hello Advent Academy, I would like to know about admissions.'),
                        ]),
                        Section::make('Admission enquiry pop-up')
                            ->description('Opens once the visitor has scrolled part of the way down a page. Not shown again for a few days after it is closed, or after the visitor sends an enquiry.')
                            ->columns(2)->schema([
                                Toggle::make('popup_enabled')->label('Show the pop-up')->columnSpanFull(),
                                TextInput::make('popup_kicker')->label('Small label')->placeholder('Admissions open 2026–27'),
                                TextInput::make('popup_heading')->label('Heading')->placeholder('Book a free demo class'),
                                Textarea::make('popup_text')->label('Text')->rows(2)->columnSpanFull(),
                                TextInput::make('popup_scroll')->label('Open after scrolling (%)')->numeric()->minValue(10)->maxValue(90)->placeholder('40'),
                                TextInput::make('popup_days')->label('Wait before showing again (days)')->numeric()->minValue(0)->maxValue(60)->placeholder('3'),
                                FileUpload::make('popup_image')->label('Image (optional)')->image()->disk('public')->directory('settings')
                                    ->helperText('A creative shown beside the form on larger screens.'),
                            ]),
                    ]),
                    Tab::make('Hindi (हिन्दी)')->icon(Heroicon::OutlinedLanguage)->schema([
                        Toggle::make('hindi_enabled')->label('Offer a Hindi version of the website')->default(true)
                            ->helperText('Adds an English / हिन्दी switch to the header. Text left empty here, in pages or in content falls back to English.'),
                        Grid::make(2)->schema([
                            TextInput::make('tagline_hi')->label('Tagline'),
                            TextInput::make('topbar_text_hi')->label('Top bar text'),
                            Textarea::make('address_hi')->label('Address')->rows(2),
                            Textarea::make('footer_about_hi')->label('Footer about text')->rows(2),
                            TextInput::make('footer_programs_hi')->label('Footer programs line'),
                            TextInput::make('footer_visit_heading_hi')->label('Footer address heading'),
                            TextInput::make('footer_middle_hi')->label('Footer bottom line'),
                            TextInput::make('copyright_hi')->label('Copyright'),
                            TextInput::make('enquiry_button_hi')->label('Enquiry button text'),
                            TextInput::make('enquiry_help_hi')->label('Text under the enquiry button'),
                            TextInput::make('enquiry_thanks_hi')->label('Enquiry thank-you message'),
                            TextInput::make('whatsapp_button_label_hi')->label('WhatsApp button text'),
                            TextInput::make('popup_kicker_hi')->label('Pop-up small label'),
                            TextInput::make('popup_heading_hi')->label('Pop-up heading'),
                            Textarea::make('popup_text_hi')->label('Pop-up text')->rows(2),
                            Textarea::make('meta_description_hi')->label('Default meta description')->rows(2),
                            TextInput::make('not_found_heading_hi')->label('404 page heading'),
                            TextInput::make('not_found_text_hi')->label('404 page text'),
                        ]),
                        Text::make('Menu and footer link labels have a "Hindi" field in their own tabs. Page sections are translated in each page’s "Hindi version" tab.'),
                    ]),
                    Tab::make('SEO & tracking')->icon(Heroicon::OutlinedMagnifyingGlass)->schema([
                        Textarea::make('meta_description')->label('Default meta description')->rows(2)->maxLength(320),
                        FileUpload::make('og_image')->label('Default social share image')->image()->disk('public')->directory('settings')->helperText('1200×630. Leave empty to use the current image.'),
                        Textarea::make('schema_description')->label('Business description for Google')->rows(2),
                        TagsInput::make('schema_knows_about')->label('Subjects taught (for Google)'),
                        Textarea::make('head_code')->label('Extra code in <head>')->rows(4)->helperText('e.g. Google Analytics or Search Console tag. Only paste code from trusted sources.'),
                        Grid::make(2)->schema([
                            TextInput::make('not_found_heading')->label('404 page heading'),
                            TextInput::make('not_found_text')->label('404 page text'),
                        ]),
                    ]),
                ]),
            ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([
                    Actions::make([
                        Action::make('save')->label('Save settings')->submit('save')->keyBindings(['mod+s']),
                    ])->sticky(),
                ]),
        ]);
    }

    public function save(): void
    {
        Setting::putMany($this->form->getState());

        Notification::make()->success()->title('Settings saved')->send();
    }
}
