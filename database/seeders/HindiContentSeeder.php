<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Page;
use Illuminate\Database\Seeder;

/**
 * Hindi versions of the original pages (About, Courses, JEE & NEET, Smart
 * Classrooms, Admissions, Fees) and of the courses. Each page or course is only
 * filled when it has no Hindi yet, so translations edited in the admin are kept.
 *
 * The Hindi sections are built from the page's current English sections: the
 * text below replaces the matching text, while images, links, dates and any
 * section added later stay as they are (and show in English until translated).
 */
class HindiContentSeeder extends Seeder
{
    public const CTA = [
        'kicker' => 'प्रवेश जारी',
        'heading' => 'फ़ैसला करने से पहले एक क्लास में बैठकर देखें।',
        'text' => 'कैंपस आएँ, स्मार्ट क्लासरूम देखें और शिक्षकों से मिलें। कोई फ़ीस नहीं, कोई दबाव नहीं।',
        'button_label' => 'प्रवेश की जानकारी',
        'button_url' => '/admissions',
        'form_title' => 'निःशुल्क डेमो क्लास बुक करें',
    ];

    private const BADGE = 'नए बैच जल्द शुरू';

    private const PLACEHOLDER = '[Owner to supply]';

    public function run(): void
    {
        foreach ($this->pages() as $slug => $hindi) {
            $page = Page::where('slug', $slug)->first();
            $translations = $page?->translations ?? [];
            if (! $page || ! empty($translations['hi']['blocks'])) {
                continue;
            }

            $translations['hi'] = array_filter($translations['hi'] ?? []) + [
                'title' => $hindi['title'],
                'meta_title' => $hindi['meta_title'],
                'meta_description' => $hindi['meta_description'],
                'blocks' => self::translateBlocks($page->blocks ?? [], $hindi['text']),
            ];

            $page->update(['translations' => $translations]);
        }

        foreach ($this->courses() as $match => $hindi) {
            $course = Course::where('anchor', $match)->first() ?? Course::where('title', $match)->first();
            $translations = $course?->translations ?? [];
            if (! $course || ! empty($translations['hi']['title'])) {
                continue;
            }

            $translations['hi'] = $hindi;
            $course->update(['translations' => $translations]);
        }
    }

    /**
     * Swaps in the Hindi text for each section. $text is keyed by section type,
     * or "type#anchor" when a page has two sections of the same type.
     */
    public static function translateBlocks(array $blocks, array $text): array
    {
        return array_map(function ($block) use ($text) {
            $anchor = $block['data']['anchor'] ?? null;
            $hindi = ($anchor ? $text[$block['type'].'#'.$anchor] ?? null : null) ?? $text[$block['type']] ?? null;

            if ($hindi instanceof \Closure) {
                $hindi = $hindi($block['data']);
            }
            if ($hindi) {
                $block['data'] = array_replace($block['data'], $hindi);
            }

            return $block;
        }, $blocks);
    }

    private function pages(): array
    {
        return [
            'about' => [
                'title' => 'हमारे बारे में',
                'meta_title' => 'एडवेंट एकेडमी के बारे में | कक्षा 6–12, JEE और NEET कोचिंग संस्थान',
                'meta_description' => 'कंकड़बाग, पटना की एडवेंट एकेडमी के बारे में जानें: स्मार्ट क्लासरूम वाला कोचिंग संस्थान, जहाँ कक्षा 6 से 12 की पढ़ाई और JEE व NEET की तैयारी होती है।',
                'text' => [
                    'page_header' => ['breadcrumb' => 'हमारे बारे में', 'heading' => 'आज का ज्ञान • कल की उत्कृष्टता।', 'subheading' => 'एडवेंट एकेडमी की कहानी, हमारा तरीका और हमारा वादा।'],
                    'text_split' => [
                        'kicker' => 'हम कौन हैं',
                        'heading' => 'एक ही सोच पर बनी एकेडमी: जो छात्र समझ लेता है, उसे रटने की ज़रूरत नहीं पड़ती।',
                        'content' => '<p>एडवेंट एकेडमी की शुरुआत इसलिए हुई ताकि कक्षा 6 से 12 के छात्रों को ऐसी जगह मिले जहाँ पढ़ाई बिना जल्दबाज़ी के, साफ़ और ईमानदारी से हो। हम छात्रों को स्कूल की परीक्षाओं, CBSE और राज्य बोर्ड, और JEE व NEET प्रवेश परीक्षाओं के लिए तैयार करते हैं।</p><p>हमारे क्लासरूम स्मार्ट-लर्निंग तकनीक से लैस हैं, ताकि हर पाठ समय पर और पढ़ाई के लिए बनी जगह में शुरू हो। हमारे शिक्षक सभी कक्षाओं की योजना मिलकर बनाते हैं, इसलिए कक्षा 10 से 11 में जाने वाले छात्र को अचानक बदलाव नहीं, बल्कि जाना-पहचाना तरीका मिलता है।</p><p>"एडवेंट" का अर्थ है "आगमन"। हमारी कामना है कि हर छात्र अपनी कक्षा, अपनी परीक्षा और अपने करियर तक पूरी तैयारी और आत्मविश्वास के साथ पहुँचे।</p>',
                    ],
                    'reasons' => [
                        'kicker' => 'हमारे मूल्य',
                        'heading' => 'छात्रों और अभिभावकों से हमारा वादा',
                        'items' => [
                            ['marker' => '1', 'title' => 'ध्यान', 'text' => 'हर छात्र पर ध्यान दिया जाता है, सवाल पूछने का स्वागत है और कोई भी पीछे नहीं छूटता।'],
                            ['marker' => '2', 'title' => 'अनुशासन', 'text' => 'तय समय-सारणी, नियमित टेस्ट और लगातार होमवर्क से ऐसी आदतें बनती हैं जो परीक्षा के बाद भी काम आती हैं।'],
                            ['marker' => '3', 'title' => 'मूल्य', 'text' => 'हम प्रगति के बारे में ईमानदार रहते हैं और जो वादा करते हैं, उसमें स्पष्ट रहते हैं।'],
                            ['marker' => '4', 'title' => 'तकनीक', 'text' => 'स्मार्ट क्लासरूम का इस्तेमाल बातों को और साफ़ समझाने के लिए होता है, शिक्षक की जगह लेने के लिए कभी नहीं।'],
                        ],
                    ],
                    'team' => ['kicker' => 'हमारी टीम', 'heading' => 'एडवेंट एकेडमी के पीछे के लोग', 'intro' => 'संस्थापक, शिक्षक और स्टाफ़, जो हर छात्र का ध्यान रखते हैं।'],
                    'facts' => ['items' => [
                        ['title' => 'कक्षा 6–12', 'text' => 'स्कूल स्तर की पूरी कोचिंग'],
                        ['title' => 'JEE और NEET', 'text' => 'प्रवेश परीक्षा के लिए अलग प्रोग्राम'],
                        ['title' => 'स्मार्ट क्लासरूम', 'text' => 'हर कमरे में इंटरैक्टिव बोर्ड'],
                    ]],
                    'testimonials' => ['kicker' => 'उन्हीं के शब्दों में', 'heading' => 'छात्र, अभिभावक और शिक्षक क्या कहते हैं'],
                    'cta_enquiry' => self::CTA,
                ],
            ],
            'courses' => [
                'title' => 'कोर्स',
                'meta_title' => 'कोर्स: कक्षा 6 से 12, JEE और NEET कोचिंग | एडवेंट एकेडमी',
                'meta_description' => 'कंकड़बाग, पटना में एडवेंट एकेडमी के कोर्स: कक्षा 6–10 के लिए फ़ाउंडेशन, कक्षा 11–12 के लिए साइंस (PCM और PCB), JEE और NEET प्रोग्राम, और CBSE कक्षा 10 क्रैश कोर्स।',
                'text' => [
                    'page_header' => ['breadcrumb' => 'कोर्स', 'heading' => 'कक्षा 6 से 12 तक, हर कक्षा के लिए कोर्स।', 'subheading' => 'फ़ाउंडेशन, बोर्ड और प्रवेश परीक्षा के प्रोग्राम, एक लगातार सफ़र की तरह तैयार किए गए।'],
                    'cta_enquiry' => self::CTA,
                ],
            ],
            'jee-neet' => [
                'title' => 'JEE और NEET',
                'meta_title' => 'JEE मेन, JEE एडवांस्ड और NEET UG कोचिंग | एडवेंट एकेडमी',
                'meta_description' => 'कंकड़बाग, पटना में एडवेंट एकेडमी की JEE और NEET कोचिंग: कॉन्सेप्ट पर आधारित पढ़ाई, विस्तृत विश्लेषण वाले अध्यायवार टेस्ट और पूरे पेपर वाले मॉक टेस्ट। नए बैच जल्द शुरू।',
                'text' => [
                    'page_header' => ['breadcrumb' => 'JEE और NEET', 'heading' => 'JEE और NEET कोचिंग, कॉन्सेप्ट की मज़बूत नींव पर।', 'subheading' => 'दो प्रवेश परीक्षा प्रोग्राम, केंद्रित पढ़ाई, नियमित टेस्ट और व्यक्तिगत फ़ीडबैक के साथ।', 'badge' => self::BADGE],
                    'checklist#jee' => [
                        'kicker' => 'इंजीनियरिंग',
                        'heading' => 'JEE मेन और एडवांस्ड',
                        'badge' => self::BADGE,
                        'content' => '<p>हमारे JEE प्रोग्राम में भौतिकी, रसायन और गणित गहराई से पढ़ाए जाते हैं, इस पर ध्यान देते हुए कि परीक्षा में सवाल असल में कैसे पूछे जाते हैं। छात्र पहले कॉन्सेप्ट सीखते हैं, फिर तीन कठिनाई स्तरों पर उसका अभ्यास करते हैं और फिर तय समय में उसका टेस्ट देते हैं।</p>',
                        'button_label' => 'JEE के बारे में पूछें',
                        'ticks' => [
                            ['bold' => 'दो साल का प्रोग्राम', 'text' => 'कक्षा 11 और 12 के साथ।'],
                            ['bold' => 'सवाल हल करने के सेशन', 'text' => 'थ्योरी क्लास से अलग।'],
                            ['bold' => 'अध्याय, भाग और पूरे सिलेबस के टेस्ट', 'text' => 'JEE मेन और एडवांस्ड पैटर्न में।'],
                            ['bold' => 'विस्तृत टेस्ट विश्लेषण', 'text' => 'हर छात्र के लिए व्यक्तिगत योजना के साथ।'],
                        ],
                    ],
                    'checklist#neet' => [
                        'kicker' => 'मेडिकल',
                        'heading' => 'NEET UG',
                        'badge' => self::BADGE,
                        'content' => '<p>NEET में सफलता जीवविज्ञान और सटीकता से मिलती है। हम NCERT से जीवविज्ञान लाइन-दर-लाइन पढ़ाते हैं, भौतिकी और रसायन के न्यूमेरिकल मज़बूत करते हैं, और छात्रों को तीन घंटे के पेपर में शांत और सटीक रहना सिखाते हैं।</p>',
                        'button_label' => 'NEET के बारे में पूछें',
                        'ticks' => [
                            ['bold' => 'NCERT आधारित जीवविज्ञान', 'text' => 'चित्रों, तालिकाओं और नियमित रिकॉल टेस्ट के साथ।'],
                            ['bold' => 'भौतिकी और रसायन', 'text' => 'बुनियादी स्तर से NEET स्तर तक।'],
                            ['bold' => 'पूरे पेपर वाले मॉक टेस्ट', 'text' => 'परीक्षा से पहले NEET पैटर्न में, विस्तृत विश्लेषण के साथ।'],
                            ['bold' => 'मेंटरिंग', 'text' => 'समय प्रबंधन और परीक्षा के दबाव को संभालने के लिए।'],
                        ],
                    ],
                    'faq' => [
                        'kicker' => 'जानने योग्य बातें',
                        'heading' => 'सबसे ज़्यादा पूछे जाने वाले सवाल',
                        'items' => [
                            ['question' => 'क्या मेरा बच्चा कक्षा 11 में जुड़कर कक्षा 12 तक पढ़ सकता है?', 'answer' => 'हाँ। छात्र कक्षा 11 में जुड़कर कक्षा 12 तक जारी रख सकते हैं। नए बैच के लिए जल्दी पूछताछ करें।'],
                            ['question' => 'क्या प्रवेश परीक्षा की तैयारी के साथ स्कूल का सिलेबस भी पढ़ाया जाता है?', 'answer' => 'हाँ। बोर्ड और प्रवेश परीक्षा के टॉपिक साथ-साथ पढ़ाए जाते हैं, इसलिए अलग से बोर्ड ट्यूशन की ज़रूरत नहीं पड़ती।'],
                            ['question' => 'क्या आप एक साल का या रिपीटर बैच चलाते हैं?', 'answer' => 'अभी नहीं। शुरू होने पर जानकारी पाने के लिए हमसे संपर्क करें।'],
                            ['question' => 'टेस्ट कितनी बार होते हैं?', 'answer' => 'विस्तृत विश्लेषण के साथ अध्यायवार टेस्ट, और परीक्षा से पहले पूरे पेपर वाले मॉक टेस्ट।'],
                        ],
                    ],
                    'cta_enquiry' => self::CTA,
                ],
            ],
            'smart-classrooms' => [
                'title' => 'स्मार्ट क्लासरूम',
                'meta_title' => 'स्मार्ट क्लासरूम | एडवेंट एकेडमी कोचिंग संस्थान',
                'meta_description' => 'कंकड़बाग, पटना में एडवेंट एकेडमी के स्मार्ट क्लासरूम देखें: कक्षा 6–12, JEE और NEET के छात्रों के लिए इंटरैक्टिव बोर्ड, डिजिटल नोट्स और आरामदायक पढ़ाई की जगह।',
                'text' => [
                    'page_header' => ['breadcrumb' => 'स्मार्ट क्लासरूम', 'heading' => 'स्मार्ट क्लासरूम, आज की पढ़ाई के लिए बने।', 'subheading' => 'इंटरैक्टिव बोर्ड, डिजिटल नोट्स और एकाग्रता के लिए बनी जगह।'],
                    'smart_board' => [
                        'kicker' => 'हमारा कैंपस',
                        'heading' => 'पढ़ाई, जो आँखों से दिखे।',
                        'content' => '<p>एडवेंट एकेडमी का हर क्लासरूम स्मार्ट-लर्निंग तकनीक से लैस है। शिक्षक बड़े इंटरैक्टिव डिस्प्ले पर चित्र बनाते हैं, एनिमेशन दिखाते हैं और समझाते हुए लिखते हैं, और पाठ सेव हो जाता है ताकि छात्र उसे दोबारा देख सकें।</p><p>तकनीक सिर्फ़ एक साधन है। असली बात है क्लास में मौजूद शिक्षक, सवाल का मिलता हुआ जवाब और वह छात्र जिसे आख़िरकार बात समझ आ जाती है।</p>',
                        'board_lines' => "*जीवविज्ञान · कोशिका विभाजन*\nप्रोफ़ेज़ → मेटाफ़ेज़\n→ एनाफ़ेज़ → टेलोफ़ेज़\n\n*// स्क्रीन पर एनिमेशन*",
                        'board_label' => 'स्मार्ट बोर्ड का चित्र',
                    ],
                    'reasons' => [
                        'kicker' => 'अंदर क्या है',
                        'heading' => 'एकाग्रता के लिए बना, स्पष्टता के लिए सजा।',
                        'items' => [
                            ['marker' => '1', 'title' => 'इंटरैक्टिव स्मार्ट बोर्ड', 'text' => 'ऐसे चित्र, ग्राफ़ और 3D मॉडल जो चॉकबोर्ड पर नहीं दिखाए जा सकते, लाइव समझाए जाते हैं।'],
                            ['marker' => '2', 'title' => 'डिजिटल लेसन नोट्स', 'text' => 'हर पाठ के बाद छात्रों को क्लास के नोट्स मिलते हैं, ताकि वे टेस्ट से पहले दोहरा सकें।'],
                            ['marker' => '3', 'title' => 'आरामदायक बैठक और रोशनी', 'text' => 'लंबे समय की पढ़ाई के लिए अच्छे कमरे चाहिए: सही रोशनी, हवा और हर सीट से साफ़ दिखता बोर्ड।'],
                        ],
                    ],
                    'gallery' => ['kicker' => 'गैलरी', 'heading' => 'ख़ुद देखें।'],
                    'cta_enquiry' => self::CTA,
                ],
            ],
            'admissions' => [
                'title' => 'प्रवेश',
                'meta_title' => 'प्रवेश और संपर्क | एडवेंट एकेडमी',
                'meta_description' => 'एडवेंट एकेडमी, कंकड़बाग, पटना में कक्षा 6–12, JEE और NEET के लिए प्रवेश जारी। निःशुल्क डेमो क्लास बुक करें, हमसे मिलें या पूछताछ भेजें। कॉल करें 70049 10439।',
                'text' => [
                    'page_header' => ['breadcrumb' => 'प्रवेश', 'heading' => 'प्रवेश जारी हैं।', 'subheading' => 'निःशुल्क डेमो क्लास बुक करें और हमारे स्मार्ट क्लासरूम ख़ुद देखें।'],
                    'admissions' => [
                        'kicker' => 'कैसे जुड़ें',
                        'heading' => 'तीन आसान कदम।',
                        'steps' => [
                            ['marker' => '1', 'title' => 'आएँ या कॉल करें', 'text' => 'कैंपस देखने और शिक्षकों से मिलने आएँ, <a href="{tel}"><b>{phone}</b></a> पर कॉल करें, या यहीं पूछताछ भेजें।'],
                            ['marker' => '2', 'title' => 'डेमो क्लास में बैठें', 'text' => 'आपका बच्चा एक नियमित क्लास में निःशुल्क बैठकर देखता है।'],
                            ['marker' => '3', 'title' => 'प्रवेश पक्का करें', 'text' => 'हम सही बैच चुनने में मदद करते हैं, फिर फ़ीस और टाइमटेबल साझा करते हैं।'],
                        ],
                        'map_button_label' => 'Google Maps पर रास्ता देखें',
                        'form_title' => 'पूछताछ भेजें',
                    ],
                ],
            ],
            'fees-and-refund' => [
                'title' => 'फ़ीस और रिफ़ंड',
                'meta_title' => 'फ़ीस और रिफ़ंड नीति | एडवेंट एकेडमी',
                'meta_description' => 'एडवेंट एकेडमी, कंकड़बाग, पटना के कोर्स और अवधि, फ़ीस संरचना और रिफ़ंड नीति।',
                'text' => [
                    'page_header' => ['breadcrumb' => 'फ़ीस और रिफ़ंड', 'heading' => 'फ़ीस और रिफ़ंड नीति।', 'subheading' => 'साफ़ फ़ीस, साफ़ शर्तें।'],
                    // Only the unfinished template is translated; real policy text is left for a person to translate.
                    'rich_text' => fn (array $data) => str_contains($data['content'] ?? '', self::PLACEHOLDER) ? [
                        'content' => '<h2>कोर्स और अवधि</h2><p>'.self::PLACEHOLDER.'</p><h2>फ़ीस संरचना</h2><p>'.self::PLACEHOLDER.'</p><h2>रिफ़ंड नीति</h2><p>'.self::PLACEHOLDER.'</p>',
                    ] : null,
                ],
            ],
        ];
    }

    /** Keyed by the course's anchor, or by its English title when it has none. */
    private function courses(): array
    {
        return [
            'foundation' => [
                'title' => 'कक्षा 6, 7, 8, 9 और 10',
                'label_caption' => 'फ़ाउंडेशन प्रोग्राम',
                'description' => '<p>ये वे साल हैं जो तय करते हैं कि छात्र पढ़ाई को लेकर कैसा महसूस करेगा। हम हर मुख्य विषय की मज़बूत बुनियाद बनाते हैं, स्कूल और बोर्ड परीक्षाओं की पूरी तैयारी कराते हैं, और आगे JEE या NEET का लक्ष्य रखने वाले छात्रों के लिए ओलंपियाड और फ़ाउंडेशन की हल्की शुरुआत करते हैं।</p>',
                'subjects' => ['गणित', 'विज्ञान', 'सामाजिक विज्ञान', 'अंग्रेज़ी'],
                'features' => [
                    'स्कूल सिलेबस के अनुसार अध्यायवार पढ़ाई',
                    'विस्तृत विश्लेषण के साथ अध्यायवार टेस्ट',
                    'कक्षा 10 में बोर्ड परीक्षा के अभ्यास पेपर',
                    'हर हफ़्ते डाउट-क्लियरिंग सेशन',
                    'आगे JEE / NEET के लिए फ़ाउंडेशन सेशन',
                    'नियमित अभिभावक-शिक्षक मीटिंग',
                    'हर अध्याय के लिए स्मार्ट-बोर्ड क्लास',
                ],
                'button_label' => 'कक्षा 6–10 के लिए पूछताछ करें',
            ],
            'crash' => [
                'title' => 'CBSE कक्षा 10 क्रैश कोर्स',
                'label_caption' => 'CBSE क्रैश कोर्स',
                'badge' => '15 दिसंबर 2026 – 31 जनवरी 2027',
                'description' => '<p>CBSE कक्षा 10 बोर्ड परीक्षा से पहले केंद्रित रिवीज़न, 15 दिसंबर 2026 से 31 जनवरी 2027 तक।</p>',
                'plans' => [
                    ['price' => '₹2,999', 'text' => 'गणित + विज्ञान'],
                    ['price' => '₹4,499', 'text' => 'पूरा प्लान: गणित, विज्ञान, अंग्रेज़ी और सामाजिक विज्ञान'],
                ],
                'button_label' => 'WhatsApp पर पूछें',
            ],
            'senior' => [
                'title' => 'कक्षा 11 और 12 साइंस',
                'label_caption' => 'सीनियर सेकेंडरी',
                'badge' => self::BADGE,
                'description' => '<p>भौतिकी, रसायन, और गणित या जीवविज्ञान, बोर्ड और प्रवेश परीक्षा दोनों के लिए एक साथ पढ़ाए जाते हैं। छात्र PCM या PCB चुनते हैं, और हमारे शिक्षक सिलेबस को CBSE और राज्य बोर्ड के अनुसार रखते हैं।</p>',
                'subjects' => ['भौतिकी', 'रसायन', 'गणित', 'जीवविज्ञान'],
                'features' => [
                    'बोर्ड और प्रवेश परीक्षा का सिलेबस एक साथ',
                    'विस्तृत विश्लेषण के साथ अध्यायवार टेस्ट',
                    'हर अध्याय के लिए स्मार्ट-बोर्ड क्लास',
                    'चाहें तो JEE / NEET ट्रैक के साथ जोड़ सकते हैं',
                ],
                'button_label' => 'कक्षा 11–12 के लिए पूछताछ करें',
            ],
            'JEE and NEET programs' => [
                'title' => 'JEE और NEET प्रोग्राम',
                'label_caption' => 'प्रवेश परीक्षाएँ',
                'badge' => self::BADGE,
                'description' => '<p>इंजीनियरिंग या मेडिकल प्रवेश परीक्षा की तैयारी करनी है? हमारे विशेष प्रोग्राम कक्षा 11 और 12 के साथ-साथ चलते हैं।</p>',
                'button_label' => 'JEE और NEET की जानकारी',
            ],
        ];
    }
}
