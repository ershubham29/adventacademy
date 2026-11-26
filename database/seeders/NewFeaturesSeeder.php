<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\Setting;
use Illuminate\Database\Seeder;

/**
 * Notice board, events, team, testimonials, banners, careers, videos, reels,
 * WhatsApp button, pop-up and Hindi. Safe to re-run on a live site: it only adds
 * settings, pages, sections, menu links and translations that are missing.
 */
class NewFeaturesSeeder extends Seeder
{
    public function run(): void
    {
        $this->settings();
        $this->menus();
        $this->pages();
        $this->homeAndAbout();
        $this->call(HindiContentSeeder::class);
    }

    private function block(string $type, array $data): array
    {
        return ['type' => $type, 'data' => $data + ['background' => null, 'anchor' => null, 'show_from' => null, 'show_until' => null, 'hidden' => false]];
    }

    private function cta(bool $hindi = false): array
    {
        return $this->block('cta_enquiry', $hindi ? HindiContentSeeder::CTA : [
            'kicker' => 'Admissions open',
            'heading' => 'Sit in on a class before you decide.',
            'text' => 'Visit the campus, see a smart classroom in action and meet the teachers. No fee, no pressure.',
            'button_label' => 'Admission details',
            'button_url' => '/admissions',
            'form_title' => 'Book a free demo class',
        ]);
    }

    private function settings(): void
    {
        $defaults = [
            'social_in_topbar' => true,
            'x_url' => null,
            'linkedin_url' => null,
            'telegram_url' => null,
            'careers_notify_email' => null,

            'whatsapp_button' => true,
            'whatsapp_button_label' => 'WhatsApp now',
            'whatsapp_message' => 'Hello Advent Academy, I would like to know about admissions.',

            'popup_enabled' => true,
            'popup_kicker' => 'Admissions open',
            'popup_heading' => 'Book a free demo class',
            'popup_text' => 'Share your details and we will get back to you within a day to fix a time that suits you.',
            'popup_scroll' => 40,
            'popup_days' => 3,
            'popup_image' => null,

            'hindi_enabled' => true,
            'tagline_hi' => 'आज का ज्ञान • कल की उत्कृष्टता।',
            'topbar_text_hi' => 'फ़ाउंडेशन (6–10) · 11वीं और 12वीं · NEET · JEE',
            'address_hi' => 'उर्मिला मार्केट, दूसरी मंज़िल, अशोक नगर, रोड नंबर 11 कॉर्नर, कंकड़बाग, पटना',
            'footer_about_hi' => 'कंकड़बाग, पटना में स्मार्ट क्लासरूम में कक्षा 6 से 12, JEE और NEET की कोचिंग।',
            'footer_programs_hi' => 'फ़ाउंडेशन (कक्षा 6–10) | 11वीं और 12वीं | NEET | JEE',
            'footer_visit_heading_hi' => 'हमसे मिलें',
            'footer_middle_hi' => 'कक्षा 6–12 कोचिंग · JEE · NEET',
            'copyright_hi' => '© {year} एडवेंट एकेडमी। सर्वाधिकार सुरक्षित।',
            'enquiry_button_hi' => 'WhatsApp पर भेजें',
            'enquiry_help_hi' => 'आपकी जानकारी के साथ WhatsApp खुलेगा। हम एक दिन के भीतर जवाब देते हैं।',
            'enquiry_thanks_hi' => 'धन्यवाद! आपकी जानकारी के साथ WhatsApp खुल गया होगा। वहाँ भेजें दबाएँ, हम एक दिन के भीतर जवाब देंगे।',
            'whatsapp_button_label_hi' => 'अभी WhatsApp करें',
            'popup_kicker_hi' => 'प्रवेश जारी',
            'popup_heading_hi' => 'निःशुल्क डेमो क्लास बुक करें',
            'popup_text_hi' => 'अपनी जानकारी साझा करें, हम एक दिन के भीतर आपसे संपर्क करके सुविधाजनक समय तय करेंगे।',
            'meta_description_hi' => 'एडवेंट एकेडमी, कंकड़बाग, पटना: स्मार्ट-बोर्ड क्लास और अध्यायवार टेस्ट के साथ कक्षा 6–12, JEE और NEET की कोचिंग।',
            'not_found_heading_hi' => 'पेज नहीं मिला।',
            'not_found_text_hi' => 'यह पेज हटा दिया गया है या कभी था ही नहीं।',
        ];

        $existing = Setting::pluck('key')->all();
        Setting::putMany(array_diff_key($defaults, array_flip($existing)));
    }

    /** Adds the new pages to the menu and footer, and Hindi labels to links that have none. */
    private function menus(): void
    {
        $hindi = [
            'Home' => 'होम', 'About' => 'हमारे बारे में', 'About us' => 'हमारे बारे में', 'Courses' => 'कोर्स',
            'JEE & NEET' => 'JEE और NEET', 'Smart Classrooms' => 'स्मार्ट क्लासरूम', 'Smart classrooms' => 'स्मार्ट क्लासरूम',
            'Admissions' => 'प्रवेश', 'Notices' => 'सूचनाएँ', 'Notice board' => 'सूचना पट्ट', 'Gallery & events' => 'गैलरी और कार्यक्रम',
            'Careers' => 'करियर', 'Explore' => 'जानें', 'Classes' => 'कक्षाएँ',
            'Class 6 to 10 (Foundation)' => 'कक्षा 6 से 10 (फ़ाउंडेशन)', 'Class 11 & 12' => 'कक्षा 11 और 12',
            'JEE Main & Advanced' => 'JEE मेन और एडवांस्ड', 'NEET UG' => 'NEET UG', 'Book a demo class' => 'डेमो क्लास बुक करें',
        ];
        $withHindi = fn (array $item, string $key) => $item + [$key.'_hi' => $hindi[$item[$key] ?? ''] ?? null];

        $nav = Setting::get('nav_items', []);
        if ($nav && ! collect($nav)->contains(fn ($i) => ($i['url'] ?? null) === '/notices')) {
            $at = collect($nav)->search(fn ($i) => ! empty($i['is_cta']));
            array_splice($nav, $at === false ? count($nav) : $at, 0, [['label' => 'Notices', 'url' => '/notices', 'is_cta' => false]]);
        }
        $nav = array_map(fn ($i) => $withHindi($i, 'label'), $nav);

        $columns = Setting::get('footer_columns', []);
        if ($columns) {
            $urls = collect($columns)->flatMap(fn ($c) => array_column($c['links'] ?? [], 'url'));
            foreach (['/notices' => 'Notice board', '/gallery' => 'Gallery & events', '/careers' => 'Careers'] as $url => $label) {
                if (! $urls->contains($url)) {
                    $columns[0]['links'][] = ['label' => $label, 'url' => $url];
                }
            }
        }
        $columns = array_map(function ($col) use ($withHindi) {
            $col = $withHindi($col, 'heading');
            $col['links'] = array_map(fn ($l) => $withHindi($l, 'label'), $col['links'] ?? []);

            return $col;
        }, $columns);

        Setting::putMany(array_filter(['nav_items' => $nav, 'footer_columns' => $columns]));
    }

    private function pages(): void
    {
        $pages = [
            [
                'title' => 'Notice board', 'slug' => 'notices', 'sort_order' => 8,
                'meta_title' => 'Notice Board: News, Notices & Test Results | Advent Academy',
                'meta_description' => 'Latest news, notifications, test results and class updates from Advent Academy, Kankarbagh, Patna.',
                'blocks' => [
                    $this->block('page_header', ['breadcrumb' => 'Notice board', 'heading' => 'Notice board.', 'subheading' => 'News, notifications, test results and class updates.', 'badge' => null]),
                    $this->block('notices', ['show_filters' => true, 'limit' => null, 'category' => null]),
                    $this->cta(),
                ],
                'translations' => ['hi' => [
                    'title' => 'सूचना पट्ट',
                    'meta_title' => 'सूचना पट्ट: समाचार, सूचनाएँ और टेस्ट परिणाम | एडवेंट एकेडमी',
                    'blocks' => [
                        $this->block('page_header', ['breadcrumb' => 'सूचना पट्ट', 'heading' => 'सूचना पट्ट।', 'subheading' => 'समाचार, सूचनाएँ, टेस्ट परिणाम और क्लास अपडेट।', 'badge' => null]),
                        $this->block('notices', ['show_filters' => true, 'limit' => null, 'category' => null]),
                        $this->cta(true),
                    ],
                ]],
            ],
            [
                'title' => 'Gallery & events', 'slug' => 'gallery', 'sort_order' => 9,
                'meta_title' => 'Gallery & Events | Advent Academy, Kankarbagh, Patna',
                'meta_description' => 'Photos of our smart classrooms, celebrations and results days, plus upcoming events at Advent Academy, Patna.',
                'blocks' => [
                    $this->block('page_header', ['breadcrumb' => 'Gallery & events', 'heading' => 'Gallery and events.', 'subheading' => 'Classrooms, celebrations, results days and everything in between.', 'badge' => null]),
                    $this->block('events', ['anchor' => 'events', 'kicker' => 'Events', 'heading' => 'Upcoming and past events', 'show' => 'all', 'empty_text' => 'New events will be announced here soon.']),
                    $this->block('gallery', ['kicker' => 'Gallery', 'heading' => 'Life at Advent Academy', 'show_albums' => true]),
                    $this->block('videos', ['kicker' => 'Videos', 'heading' => 'Watch our classes in action', 'items' => [], 'channel_button' => true]),
                    $this->block('instagram', ['background' => 'alt-bg', 'kicker' => 'On Instagram', 'heading' => 'Latest reels', 'items' => [], 'follow_button' => true]),
                    $this->cta(),
                ],
                'translations' => ['hi' => [
                    'title' => 'गैलरी और कार्यक्रम',
                    'meta_title' => 'गैलरी और कार्यक्रम | एडवेंट एकेडमी, कंकड़बाग, पटना',
                    'blocks' => [
                        $this->block('page_header', ['breadcrumb' => 'गैलरी और कार्यक्रम', 'heading' => 'गैलरी और कार्यक्रम।', 'subheading' => 'क्लासरूम, उत्सव, परिणाम के दिन और बहुत कुछ।', 'badge' => null]),
                        $this->block('events', ['anchor' => 'events', 'kicker' => 'कार्यक्रम', 'heading' => 'आगामी और पिछले कार्यक्रम', 'show' => 'all', 'empty_text' => 'नए कार्यक्रमों की जानकारी जल्द ही यहाँ दी जाएगी।']),
                        $this->block('gallery', ['kicker' => 'गैलरी', 'heading' => 'एडवेंट एकेडमी की झलक', 'show_albums' => true]),
                        $this->block('videos', ['kicker' => 'वीडियो', 'heading' => 'हमारी क्लास देखें', 'items' => [], 'channel_button' => true]),
                        $this->block('instagram', ['background' => 'alt-bg', 'kicker' => 'Instagram पर', 'heading' => 'ताज़ा रील्स', 'items' => [], 'follow_button' => true]),
                        $this->cta(true),
                    ],
                ]],
            ],
            [
                'title' => 'Careers', 'slug' => 'careers', 'sort_order' => 10,
                'meta_title' => 'Careers: Teaching Jobs in Patna | Advent Academy',
                'meta_description' => 'Teaching jobs at Advent Academy, Kankarbagh, Patna. See current openings for Class 6–12, JEE and NEET faculty and apply online.',
                'blocks' => [
                    $this->block('page_header', ['breadcrumb' => 'Careers', 'heading' => 'Teach with us.', 'subheading' => 'We are always looking for teachers who explain clearly, care about every student and enjoy their subject.', 'badge' => null]),
                    $this->block('reasons', [
                        'background' => 'alt-bg', 'kicker' => 'Why teach here', 'heading' => 'A place built for good teaching',
                        'items' => [
                            ['marker' => '1', 'title' => 'Smart classrooms', 'text' => 'Every room has an interactive board, so you can show what is hard to draw.'],
                            ['marker' => '2', 'title' => 'Manageable batches', 'text' => 'Small enough to know every student and answer every doubt in class.'],
                            ['marker' => '3', 'title' => 'Teachers who plan together', 'text' => 'Shared plans across classes, so students meet one steady approach.'],
                            ['marker' => '4', 'title' => 'Room to grow', 'text' => 'From Foundation classes to JEE and NEET batches as your experience grows.'],
                        ],
                    ]),
                    $this->block('careers', ['anchor' => 'openings', 'kicker' => 'Open positions', 'heading' => 'Current openings', 'form_title' => 'Apply now']),
                ],
                'translations' => ['hi' => [
                    'title' => 'करियर',
                    'meta_title' => 'करियर: पटना में शिक्षक की नौकरी | एडवेंट एकेडमी',
                    'blocks' => [
                        $this->block('page_header', ['breadcrumb' => 'करियर', 'heading' => 'हमारे साथ पढ़ाएँ।', 'subheading' => 'हमें ऐसे शिक्षकों की तलाश रहती है जो साफ़ समझाते हैं, हर छात्र की परवाह करते हैं और अपने विषय से प्यार करते हैं।', 'badge' => null]),
                        $this->block('reasons', [
                            'background' => 'alt-bg', 'kicker' => 'यहाँ क्यों पढ़ाएँ', 'heading' => 'अच्छी पढ़ाई के लिए बनी जगह',
                            'items' => [
                                ['marker' => '1', 'title' => 'स्मार्ट क्लासरूम', 'text' => 'हर कमरे में इंटरैक्टिव बोर्ड है, ताकि जो चीज़ बनाना मुश्किल हो, वह दिखाई जा सके।'],
                                ['marker' => '2', 'title' => 'छोटे बैच', 'text' => 'इतने छोटे कि आप हर छात्र को जानें और हर सवाल का जवाब क्लास में दें।'],
                                ['marker' => '3', 'title' => 'मिलकर योजना बनाने वाले शिक्षक', 'text' => 'सभी कक्षाओं में साझा योजना, ताकि छात्रों को एक जैसा तरीका मिले।'],
                                ['marker' => '4', 'title' => 'आगे बढ़ने का मौका', 'text' => 'अनुभव के साथ फ़ाउंडेशन से JEE और NEET बैच तक।'],
                            ],
                        ]),
                        $this->block('careers', ['anchor' => 'openings', 'kicker' => 'खुले पद', 'heading' => 'वर्तमान रिक्तियाँ', 'form_title' => 'अभी आवेदन करें']),
                    ],
                ]],
            ],
        ];

        foreach ($pages as $page) {
            Page::firstOrCreate(['slug' => $page['slug']], $page + ['is_published' => true]);
        }
    }

    /** New sections on the existing Home and About pages, plus a Hindi Home page. */
    private function homeAndAbout(): void
    {
        if ($home = Page::where('is_home', true)->first()) {
            $blocks = $this->insert($home->blocks ?? [], [
                ['after' => 'hero', 'block' => $this->block('banners', [])],
                ['after' => 'trust', 'block' => $this->block('notices', ['background' => 'alt-bg', 'kicker' => 'Notice board', 'heading' => 'Latest news, notices and results', 'limit' => 5, 'button_label' => 'View all notices', 'button_url' => '/notices'])],
                ['before' => 'cta_enquiry', 'block' => $this->block('testimonials', ['background' => 'alt-bg', 'kicker' => 'Students, parents & teachers', 'heading' => 'In their own words', 'limit' => 9])],
                ['before' => 'cta_enquiry', 'block' => $this->block('videos', ['kicker' => 'Videos', 'heading' => 'A look inside our classrooms', 'items' => [], 'channel_button' => true])],
                ['before' => 'cta_enquiry', 'block' => $this->block('instagram', ['background' => 'alt-bg', 'kicker' => 'On Instagram', 'heading' => 'Latest reels from the academy', 'items' => [], 'follow_button' => true])],
            ]);

            $translations = $home->translations ?? [];
            if (empty($translations['hi']['blocks'])) {
                $translations['hi'] = ($translations['hi'] ?? []) + [
                    'title' => 'होम',
                    'meta_title' => 'एडवेंट एकेडमी | कंकड़बाग, पटना में कक्षा 6–12, JEE और NEET कोचिंग',
                    'meta_description' => 'एडवेंट एकेडमी, कंकड़बाग, पटना: स्मार्ट-बोर्ड क्लास और अध्यायवार टेस्ट के साथ कक्षा 6–12, JEE और NEET की कोचिंग। निःशुल्क डेमो क्लास बुक करें।',
                ];
                $translations['hi']['blocks'] = $this->hindiHome($blocks);
            }

            $home->update(['blocks' => $blocks, 'translations' => $translations]);
        }

        if ($about = Page::where('slug', 'about')->first()) {
            $about->update(['blocks' => $this->insert($about->blocks ?? [], [
                ['after' => 'reasons', 'block' => $this->block('team', ['kicker' => 'Our team', 'heading' => 'The people behind Advent Academy', 'intro' => 'Founders, teachers and staff who look after every student.', 'group_headings' => true])],
                ['before' => 'cta_enquiry', 'block' => $this->block('testimonials', ['background' => 'alt-bg', 'kicker' => 'In their words', 'heading' => 'What students, parents and teachers say'])],
            ])]);
        }
    }

    /** Adds each block after/before the first block of the given type, unless a block of its type is already there. */
    private function insert(array $blocks, array $additions): array
    {
        foreach ($additions as $add) {
            $type = $add['block']['type'];
            if (collect($blocks)->contains(fn ($b) => $b['type'] === $type)) {
                continue;
            }
            $anchor = $add['after'] ?? $add['before'];
            $at = collect($blocks)->search(fn ($b) => $b['type'] === $anchor);
            $at = $at === false ? count($blocks) : $at + (isset($add['after']) ? 1 : 0);
            array_splice($blocks, $at, 0, [$add['block']]);
        }

        return $blocks;
    }

    /** The Home sections with their text in Hindi (structure, links and dates stay the same). */
    private function hindiHome(array $blocks): array
    {
        $badge = 'नए बैच जल्द शुरू';
        $text = [
            'hero' => [
                'eyebrow' => 'कक्षा 6 से 12 · JEE · NEET',
                'heading' => 'आज का ज्ञान, कल की *उत्कृष्टता*।',
                'lead' => 'एडवेंट एकेडमी कंकड़बाग, पटना में कक्षा 6 से 12 के छात्रों और JEE व NEET की तैयारी करने वालों के लिए कोचिंग संस्थान है। हम स्मार्ट क्लासरूम में पढ़ाते हैं और हमारे शिक्षक हर छात्र की प्रगति पर नज़र रखते हैं।',
                'lead_short' => 'कंकड़बाग, पटना में कक्षा 6–12, JEE और NEET की कोचिंग।',
                'buttons' => [
                    ['label' => 'निःशुल्क डेमो क्लास बुक करें', 'url' => '/admissions', 'style' => 'gold'],
                    ['label' => 'कॉल करें 70049 10439', 'url' => 'tel:+917004910439', 'style' => 'txt'],
                    ['label' => 'सभी कोर्स देखें', 'url' => '/courses', 'style' => 'line'],
                ],
                'art_tag' => "स्मार्ट क्लासरूम,\nएकाग्र पढ़ाई के लिए।",
            ],
            'promo' => [
                'title' => 'CBSE कक्षा 10 क्रैश कोर्स · 15 दिसंबर 2026 – 31 जनवरी 2027',
                'text' => 'गणित + विज्ञान ₹2,999 | पूरा प्लान (+ अंग्रेज़ी और सामाजिक विज्ञान) ₹4,499',
                'button_label' => 'WhatsApp पर पूछें',
            ],
            'marquee' => ['items' => ['कक्षा 6', 'कक्षा 7', 'कक्षा 8', 'कक्षा 9', 'कक्षा 10', 'कक्षा 11', 'कक्षा 12', 'JEE मेन और एडवांस्ड', 'NEET UG']],
            'trust' => ['items' => [
                ['icon' => 'calendar', 'text' => 'निःशुल्क डेमो क्लास'],
                ['icon' => 'monitor', 'text' => 'स्मार्ट-बोर्ड क्लास'],
                ['icon' => 'clipboard', 'text' => 'अध्यायवार टेस्ट + विश्लेषण'],
                ['icon' => 'pin', 'text' => 'कंकड़बाग, पटना'],
            ]],
            'notices' => ['kicker' => 'सूचना पट्ट', 'heading' => 'ताज़ा समाचार, सूचनाएँ और परिणाम', 'button_label' => 'सभी सूचनाएँ देखें'],
            'programs' => [
                'kicker' => 'हम क्या पढ़ाते हैं',
                'heading' => 'चार ट्रैक, कक्षा 6 से प्रवेश परीक्षा तक एक सधा हुआ रास्ता।',
                'intro' => 'छात्र किसी भी स्तर पर जुड़ सकते हैं। ज़्यादातर छात्र आगे की कक्षाओं में भी हमारे साथ रहते हैं, क्योंकि पढ़ाई एक-दूसरे पर आधारित होती है।',
                'items' => [
                    ['title' => 'फ़ाउंडेशन', 'subtitle' => 'कक्षा 6 · 7 · 8 · 9 · 10', 'badge' => null, 'url' => '/courses#foundation', 'description' => 'गणित, विज्ञान, सामाजिक विज्ञान और अंग्रेज़ी। मज़बूत बुनियाद, बोर्ड की तैयारी और ओलंपियाड जैसी सोच की शुरुआत।'],
                    ['title' => 'सीनियर सेकेंडरी', 'subtitle' => 'कक्षा 11 · 12', 'badge' => $badge, 'url' => '/courses#senior', 'description' => 'बोर्ड परीक्षा के लिए भौतिकी, रसायन, गणित और जीवविज्ञान, प्रवेश परीक्षा के सिलेबस के साथ, ताकि कुछ भी दोबारा न पढ़ना पड़े।'],
                    ['title' => 'JEE', 'subtitle' => 'मेन और एडवांस्ड', 'badge' => $badge, 'url' => '/jee-neet#jee', 'description' => 'कॉन्सेप्ट की स्पष्टता, सवाल हल करने का अभ्यास और असली पेपर पैटर्न जैसे नियमित टेस्ट।'],
                    ['title' => 'NEET', 'subtitle' => 'UG मेडिकल', 'badge' => $badge, 'url' => '/jee-neet#neet', 'description' => 'NCERT आधारित जीवविज्ञान, मज़बूत भौतिकी और रसायन, और नियमित मॉक टेस्ट व विश्लेषण।'],
                ],
            ],
            'smart_board' => [
                'kicker' => 'स्मार्ट क्लासरूम',
                'heading' => 'हर क्लासरूम पढ़ाने के लिए तैयार है।',
                'content' => '<p>हमने अपने क्लासरूम इस तरह बनाए हैं कि आज के छात्र बेहतर सीख सकें। जो बातें चॉकबोर्ड पर बनाना मुश्किल है, जैसे घूमती कॉइल या विभाजित होती कोशिका, उन्हें स्क्रीन पर साफ़ दिखाया जाता है और फिर बोर्ड पर साथ मिलकर हल किया जाता है।</p>',
                'ticks' => [
                    ['bold' => 'इंटरैक्टिव स्मार्ट बोर्ड', 'text' => 'चित्रों, एनिमेशन और लाइव सवाल हल करने के लिए।'],
                    ['bold' => 'डिजिटल नोट्स', 'text' => 'ताकि छात्र वही पाठ दोहरा सकें जो उन्होंने क्लास में पढ़ा।'],
                    ['bold' => 'आरामदायक, शांत क्लासरूम', 'text' => 'सही रोशनी और बैठने की व्यवस्था के साथ।'],
                ],
                'button_label' => 'क्लासरूम देखें',
                'board_label' => 'भौतिकी का पाठ दिखाता स्मार्ट बोर्ड',
            ],
            'reasons' => [
                'kicker' => 'हम कैसे पढ़ाते हैं',
                'heading' => 'अभिभावक जो पूछते हैं, उनके जवाब पहले ही।',
                'items' => [
                    ['marker' => '1', 'title' => 'शिक्षक जो हर छात्र को जानते हैं', 'text' => 'बैच छोटे रखे जाते हैं ताकि सवालों के जवाब क्लास में ही मिलें, भीड़ में खो न जाएँ।'],
                    ['marker' => '2', 'title' => 'पहले कॉन्सेप्ट, फिर शॉर्टकट', 'text' => 'जल्दी वाला तरीका दिखाने से पहले हम पक्का करते हैं कि मूल बात समझ आ गई है।'],
                    ['marker' => '3', 'title' => 'नियमित टेस्ट, ईमानदार फ़ीडबैक', 'text' => 'विस्तृत विश्लेषण के साथ अध्यायवार टेस्ट से पता चलता है कि छात्र कहाँ है और आगे क्या सुधारना है।'],
                    ['marker' => '4', 'title' => 'अभिभावक हमेशा जुड़े रहते हैं', 'text' => 'टेस्ट के अंक और शिक्षकों की टिप्पणियाँ साझा की जाती हैं, साथ ही नियमित अभिभावक-शिक्षक मीटिंग होती है।'],
                ],
            ],
            'testimonials' => ['kicker' => 'छात्र, अभिभावक और शिक्षक', 'heading' => 'उन्हीं के शब्दों में'],
            'videos' => ['kicker' => 'वीडियो', 'heading' => 'हमारे क्लासरूम की एक झलक'],
            'instagram' => ['kicker' => 'Instagram पर', 'heading' => 'एकेडमी की ताज़ा रील्स'],
            'cta_enquiry' => $this->cta(true)['data'],
        ];

        return HindiContentSeeder::translateBlocks($blocks, $text);
    }
}
