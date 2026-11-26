<?php

namespace App\Filament\Support;

use App\Models\Notice;
use App\Models\TeamMember;
use App\Models\Testimonial;
use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;

/**
 * The section types an admin can stack on a page. Each block has a matching
 * Blade view in resources/views/blocks/{name}.blade.php.
 */
class PageBlocks
{
    public const INLINE_HELP = 'Simple HTML allowed: <b>, <i>, <a href="…">, <br>.';

    public static function all(): array
    {
        return [
            static::hero(),
            static::pageHeader(),
            static::banners(),
            static::promo(),
            static::marquee(),
            static::trust(),
            static::programs(),
            static::smartBoard(),
            static::reasons(),
            static::textSplit(),
            static::facts(),
            static::courses(),
            static::checklist(),
            static::faq(),
            static::gallery(),
            static::notices(),
            static::events(),
            static::team(),
            static::testimonials(),
            static::videos(),
            static::instagram(),
            static::careers(),
            static::ctaEnquiry(),
            static::admissions(),
            static::richText(),
        ];
    }

    protected static function make(string $name, string $label, string $icon, array $fields, array $backgrounds = ['' => 'White', 'alt-bg' => 'Cream', 'dark-bg' => 'Dark indigo']): Block
    {
        return Block::make($name)
            ->label(fn (?array $state) => $label.(filled($state['heading'] ?? $state['title'] ?? null) ? ' — '.str($state['heading'] ?? $state['title'])->replace('*', '')->limit(50) : ''))
            ->icon($icon)
            ->schema([
                ...$fields,
                Section::make('Display options')
                    ->collapsed()
                    ->compact()
                    ->columns(4)
                    ->schema(array_values(array_filter([
                        $backgrounds ? Select::make('background')->options($backgrounds)->placeholder('Default')->selectablePlaceholder(true) : null,
                        TextInput::make('anchor')->label('Anchor ID')->helperText('For links like /page#anchor')->alphaDash(),
                        DatePicker::make('show_from')->native(false)->helperText('Hide before this date'),
                        DatePicker::make('show_until')->native(false)->helperText('Hide after this date'),
                        Toggle::make('hidden')->label('Hide this section')->columnSpanFull(),
                    ]))),
            ]);
    }

    protected static function kickerHeadingIntro(bool $intro = true): array
    {
        return array_values(array_filter([
            TextInput::make('kicker')->label('Small label above heading'),
            TextInput::make('heading'),
            $intro ? Textarea::make('intro')->rows(2)->columnSpanFull() : null,
        ]));
    }

    protected static function buttonStyle(string $name = 'style'): Select
    {
        return Select::make($name)->options([
            'gold' => 'Gold (primary)',
            'dark' => 'Dark',
            'line' => 'Outline',
            'txt' => 'Text link',
        ])->default('gold')->selectablePlaceholder(false);
    }

    protected static function ticks(string $name = 'ticks', string $label = 'Bullet points'): Repeater
    {
        return Repeater::make($name)->label($label)
            ->schema([
                TextInput::make('bold')->label('Bold start')->placeholder('Interactive smart boards'),
                TextInput::make('text')->label('Rest of the sentence'),
            ])
            ->columns(2)->reorderable()->collapsible()->defaultItems(0)
            ->itemLabel(fn (array $state) => trim(($state['bold'] ?? '').' '.($state['text'] ?? '')) ?: null);
    }

    public static function hero(): Block
    {
        return static::make('hero', 'Hero banner', 'heroicon-o-sparkles', [
            Grid::make(2)->schema([
                TextInput::make('eyebrow')->label('Small label'),
                TextInput::make('heading')->required()->helperText('Wrap words in *asterisks* to highlight them in gold.'),
                Textarea::make('lead')->label('Intro (desktop)')->rows(3),
                Textarea::make('lead_short')->label('Intro (mobile, shorter)')->rows(3),
            ]),
            Repeater::make('buttons')->schema([
                TextInput::make('label')->required(),
                TextInput::make('url')->required()->placeholder('/admissions or tel:+91… or https://…'),
                static::buttonStyle(),
            ])->columns(3)->reorderable()->defaultItems(0)->itemLabel(fn (array $state) => $state['label'] ?? null),
            Textarea::make('art_tag')->label('Caption beside the logo')->rows(2)->helperText('Each line shows on its own line.'),
        ], []);
    }

    public static function pageHeader(): Block
    {
        return static::make('page_header', 'Page header', 'heroicon-o-bars-3-bottom-left', [
            Grid::make(2)->schema([
                TextInput::make('breadcrumb')->helperText('Text after "Home /". Defaults to the page title.'),
                TextInput::make('heading')->required(),
                TextInput::make('subheading')->columnSpanFull(),
                TextInput::make('badge')->placeholder('New batches starting soon'),
            ]),
        ], []);
    }

    public static function promo(): Block
    {
        return static::make('promo', 'Offer banner', 'heroicon-o-megaphone', [
            Grid::make(2)->schema([
                TextInput::make('title')->required()->placeholder('CBSE Class 10 Crash Course · 15 Dec – 31 Jan'),
                TextInput::make('text')->placeholder('Maths + Science ₹2,999'),
                TextInput::make('button_label'),
                TextInput::make('button_url'),
            ]),
        ], []);
    }

    public static function marquee(): Block
    {
        return static::make('marquee', 'Scrolling class strip', 'heroicon-o-arrows-right-left', [
            TagsInput::make('items')->reorderable()->placeholder('Add item and press Enter'),
        ], []);
    }

    public static function trust(): Block
    {
        return static::make('trust', 'Highlights bar (icons)', 'heroicon-o-check-badge', [
            Repeater::make('items')->schema([
                Select::make('icon')->options([
                    'calendar' => 'Calendar', 'monitor' => 'Screen / board', 'clipboard' => 'Test / clipboard',
                    'pin' => 'Location pin', 'phone' => 'Phone', 'book' => 'Book', 'users' => 'People',
                    'award' => 'Award', 'clock' => 'Clock', 'star' => 'Star',
                ])->default('star')->required(),
                TextInput::make('text')->required(),
            ])->columns(2)->reorderable()->itemLabel(fn (array $state) => $state['text'] ?? null),
        ], []);
    }

    public static function programs(): Block
    {
        return static::make('programs', 'Program list (numbered rows)', 'heroicon-o-queue-list', [
            Grid::make(2)->schema(static::kickerHeadingIntro()),
            Repeater::make('items')->schema([
                TextInput::make('title')->required(),
                TextInput::make('subtitle')->placeholder('Class 6 · 7 · 8'),
                TextInput::make('badge'),
                TextInput::make('url')->placeholder('/courses#foundation'),
                Textarea::make('description')->rows(2)->columnSpanFull(),
            ])->columns(2)->reorderable()->collapsible()->itemLabel(fn (array $state) => $state['title'] ?? null),
        ]);
    }

    public static function smartBoard(): Block
    {
        return static::make('smart_board', 'Text + smart board illustration', 'heroicon-o-presentation-chart-line', [
            Grid::make(2)->schema(static::kickerHeadingIntro(false)),
            RichEditor::make('content')->toolbarButtons([['bold', 'italic', 'link'], ['bulletList', 'orderedList'], ['undo', 'redo']]),
            static::ticks(),
            Grid::make(3)->schema([
                TextInput::make('button_label'),
                TextInput::make('button_url'),
                static::buttonStyle('button_style'),
            ]),
            Textarea::make('board_lines')->label('Smart board text')->rows(6)
                ->helperText('One line per row. Wrap text in *asterisks* for the italic gold style.'),
            TextInput::make('board_label')->label('Board description (for screen readers)'),
        ]);
    }

    public static function reasons(): Block
    {
        return static::make('reasons', 'Feature cards (numbered)', 'heroicon-o-squares-2x2', [
            Grid::make(2)->schema(static::kickerHeadingIntro()),
            Repeater::make('items')->schema([
                TextInput::make('marker')->label('Number / letter')->maxLength(3)->placeholder('1'),
                TextInput::make('title')->required(),
                Textarea::make('text')->rows(2)->columnSpanFull()->helperText(self::INLINE_HELP),
            ])->columns(2)->reorderable()->collapsible()->itemLabel(fn (array $state) => $state['title'] ?? null),
        ]);
    }

    public static function textSplit(): Block
    {
        return static::make('text_split', 'Heading + text (two columns)', 'heroicon-o-document-text', [
            Grid::make(2)->schema(static::kickerHeadingIntro(false)),
            RichEditor::make('content'),
        ]);
    }

    public static function facts(): Block
    {
        return static::make('facts', 'Key facts row', 'heroicon-o-chart-bar', [
            Grid::make(2)->schema(static::kickerHeadingIntro()),
            Repeater::make('items')->schema([
                TextInput::make('title')->required()->placeholder('Class 6–12'),
                TextInput::make('text')->placeholder('Complete school-level coaching'),
            ])->columns(2)->reorderable()->itemLabel(fn (array $state) => $state['title'] ?? null),
        ]);
    }

    public static function courses(): Block
    {
        return static::make('courses', 'Course list (from Courses)', 'heroicon-o-academic-cap', [
            Grid::make(2)->schema(static::kickerHeadingIntro()),
        ]);
    }

    public static function checklist(): Block
    {
        return static::make('checklist', 'Text + checklist (two columns)', 'heroicon-o-list-bullet', [
            Grid::make(3)->schema([
                TextInput::make('kicker')->label('Small label above heading'),
                TextInput::make('heading')->required(),
                TextInput::make('badge'),
            ]),
            RichEditor::make('content')->toolbarButtons([['bold', 'italic', 'link'], ['bulletList'], ['undo', 'redo']]),
            Grid::make(2)->schema([
                TextInput::make('button_label'),
                TextInput::make('button_url'),
            ]),
            static::ticks(),
        ]);
    }

    public static function faq(): Block
    {
        return static::make('faq', 'FAQ', 'heroicon-o-question-mark-circle', [
            Grid::make(2)->schema(static::kickerHeadingIntro()),
            Repeater::make('items')->schema([
                TextInput::make('question')->required(),
                Textarea::make('answer')->rows(2)->required()->helperText(self::INLINE_HELP),
            ])->reorderable()->collapsible()->itemLabel(fn (array $state) => $state['question'] ?? null),
        ]);
    }

    public static function gallery(): Block
    {
        return static::make('gallery', 'Photo gallery (from Gallery)', 'heroicon-o-photo', [
            Grid::make(2)->schema(static::kickerHeadingIntro()),
            Grid::make(2)->schema([
                TextInput::make('limit')->label('Number of photos')->numeric()->minValue(1)->placeholder('All'),
                Toggle::make('show_albums')->label('Show album filter buttons')->default(true)->inline(false),
                TextInput::make('button_label')->placeholder('See the full gallery'),
                TextInput::make('button_url')->placeholder('/gallery'),
            ]),
        ]);
    }

    public static function banners(): Block
    {
        return static::make('banners', 'Banners & promotions (from Banners)', 'heroicon-o-rectangle-stack', [
            TextInput::make('interval')->label('Seconds per slide')->numeric()->minValue(2)->maxValue(20)->placeholder('5')
                ->helperText('Upload the creatives under Content → Banners & promotions. Several active banners rotate as a slider.'),
        ], ['' => 'Cream', 'white-bg' => 'White', 'dark-bg' => 'Dark indigo']);
    }

    public static function notices(): Block
    {
        return static::make('notices', 'Notice board (from Notice board)', 'heroicon-o-megaphone', [
            Grid::make(2)->schema(static::kickerHeadingIntro()),
            Grid::make(2)->schema([
                Select::make('category')->label('Only this category')->options(Notice::CATEGORIES)->placeholder('All categories'),
                TextInput::make('limit')->label('Number of notices')->numeric()->minValue(1)->placeholder('All (with pages)')
                    ->helperText('e.g. 5 on the home page. Leave empty for the full notice board.'),
                Toggle::make('show_filters')->label('Show category tabs')->inline(false),
                TextInput::make('empty_text')->label('Text when there are no notices')->placeholder('No notices right now. Please check back soon.'),
                TextInput::make('button_label')->placeholder('View all notices'),
                TextInput::make('button_url')->placeholder('/notices'),
            ]),
        ]);
    }

    public static function events(): Block
    {
        return static::make('events', 'Events (from Events)', 'heroicon-o-calendar-days', [
            Grid::make(2)->schema(static::kickerHeadingIntro()),
            Grid::make(3)->schema([
                Select::make('show')->options(['all' => 'Upcoming, then past', 'upcoming' => 'Upcoming only', 'past' => 'Past only'])
                    ->default('all')->selectablePlaceholder(false),
                TextInput::make('limit')->label('Number of events')->numeric()->minValue(1)->placeholder('All'),
                TextInput::make('empty_text')->label('Text when there are no events'),
                TextInput::make('button_label'),
                TextInput::make('button_url')->placeholder('/gallery#events'),
            ]),
        ]);
    }

    public static function team(): Block
    {
        return static::make('team', 'Team (from Team)', 'heroicon-o-user-group', [
            Grid::make(2)->schema(static::kickerHeadingIntro()),
            CheckboxList::make('groups')->label('Show')->options(TeamMember::GROUPS)->columns(4)
                ->helperText('Leave all unticked to show everyone.'),
            Toggle::make('group_headings')->label('Show a heading for each group')->default(true),
        ]);
    }

    public static function testimonials(): Block
    {
        return static::make('testimonials', 'Testimonials (from Testimonials)', 'heroicon-o-chat-bubble-bottom-center-text', [
            Grid::make(2)->schema(static::kickerHeadingIntro()),
            Grid::make(2)->schema([
                CheckboxList::make('types')->label('Show')->options(Testimonial::TYPES)->columns(3)->helperText('Leave all unticked to show all.'),
                TextInput::make('limit')->label('Number of testimonials')->numeric()->minValue(1)->placeholder('All'),
            ]),
        ]);
    }

    public static function videos(): Block
    {
        return static::make('videos', 'YouTube videos', 'heroicon-o-play-circle', [
            Grid::make(2)->schema(static::kickerHeadingIntro()),
            Repeater::make('items')->label('Videos')->schema([
                TextInput::make('url')->label('YouTube link')->required()->placeholder('https://www.youtube.com/watch?v=… or https://youtu.be/…')
                    ->rule(fn () => function (string $attribute, $value, \Closure $fail) {
                        if (! youtube_id($value)) {
                            $fail('This is not a YouTube video link.');
                        }
                    }),
                TextInput::make('title'),
            ])->columns(2)->reorderable()->collapsible()->defaultItems(0)->addActionLabel('Add video')
                ->itemLabel(fn (array $state) => $state['title'] ?? $state['url'] ?? null),
            Toggle::make('channel_button')->label('Show a "Visit our YouTube channel" button (link from Site settings)')->default(true),
        ]);
    }

    public static function instagram(): Block
    {
        return static::make('instagram', 'Instagram reels / posts', 'heroicon-o-camera', [
            Grid::make(2)->schema(static::kickerHeadingIntro()),
            Repeater::make('items')->label('Reels / posts')->simple(
                TextInput::make('url')->required()->placeholder('https://www.instagram.com/reel/…')
                    ->rule(fn () => function (string $attribute, $value, \Closure $fail) {
                        if (! instagram_permalink($value)) {
                            $fail('Paste the link of an Instagram reel or post.');
                        }
                    }),
            )->reorderable()->defaultItems(0)->addActionLabel('Add reel'),
            Toggle::make('follow_button')->label('Show a "Follow us on Instagram" button (link from Site settings)')->default(true),
        ]);
    }

    public static function careers(): Block
    {
        return static::make('careers', 'Careers: openings + application form', 'heroicon-o-briefcase', [
            Grid::make(2)->schema(static::kickerHeadingIntro()),
            Grid::make(2)->schema([
                TextInput::make('empty_text')->label('Text when there are no openings')
                    ->placeholder('No openings right now, but we are always glad to hear from good teachers. Send us your CV below.'),
                TextInput::make('form_title')->default('Apply now'),
                Textarea::make('form_text')->label('Text above the form')->rows(2)->columnSpanFull(),
            ]),
        ]);
    }

    public static function ctaEnquiry(): Block
    {
        return static::make('cta_enquiry', 'Call to action + enquiry form', 'heroicon-o-chat-bubble-left-right', [
            Grid::make(2)->schema([
                TextInput::make('kicker')->default('Admissions open'),
                TextInput::make('heading')->required(),
                Textarea::make('text')->rows(2)->columnSpanFull(),
                TextInput::make('button_label'),
                TextInput::make('button_url'),
                TextInput::make('form_title')->default('Book a free demo class'),
            ]),
        ], []);
    }

    public static function admissions(): Block
    {
        return static::make('admissions', 'Steps + contact details + enquiry form', 'heroicon-o-map-pin', [
            Grid::make(2)->schema([
                TextInput::make('kicker'),
                TextInput::make('heading')->required(),
            ]),
            Repeater::make('steps')->schema([
                TextInput::make('marker')->label('Number')->maxLength(3),
                TextInput::make('title')->required(),
                Textarea::make('text')->rows(2)->columnSpanFull()->helperText(self::INLINE_HELP.' Use {phone} for the phone number and {tel} for a call link.'),
            ])->columns(2)->reorderable()->collapsible()->itemLabel(fn (array $state) => $state['title'] ?? null),
            Grid::make(2)->schema([
                Toggle::make('show_contact')->label('Show address, phone and WhatsApp (from Settings)')->default(true),
                TextInput::make('map_button_label')->default('Get directions on Google Maps'),
                TextInput::make('form_title')->default('Send an enquiry'),
                Textarea::make('map_embed')->label('Google Maps embed code (optional)')->rows(2)->helperText('Paste the <iframe> from Google Maps → Share → Embed a map.'),
            ]),
        ]);
    }

    public static function richText(): Block
    {
        return static::make('rich_text', 'Rich text (policies, long content)', 'heroicon-o-document', [
            RichEditor::make('content')->required(),
        ]);
    }
}
