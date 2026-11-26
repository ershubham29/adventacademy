<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Page;
use App\Models\Setting;
use Illuminate\Database\Seeder;

/**
 * Imports the content of the original static site. Safe to re-run: it only adds
 * settings, pages and courses that don't exist yet, so admin edits are kept.
 */
class SiteContentSeeder extends Seeder
{
    private const CRASH_WA = 'https://wa.me/917004910439?text=Hi%2C%20I%20want%20details%20of%20the%20Class%2010%20Crash%20Course';

    public function run(): void
    {
        $this->settings();
        $this->pages();
        $this->courses();
        $this->call(NewFeaturesSeeder::class);
    }

    private function settings(): void
    {
        $defaults = [
            'site_name' => 'Advent Academy',
            'brand_main' => 'ADVENT',
            'brand_sub' => 'ACADEMY',
            'tagline' => 'Knowledge Today • Excellence Tomorrow.',
            'theme_color' => '#2f1b5c',

            'phone' => '+917004910439',
            'phone_display' => '70049 10439',
            'phone_international' => '+91 70049 10439',
            'whatsapp' => '917004910439',
            'email' => null,
            'address' => 'Urmila Market, 2nd Floor, Ashok Nagar, Road No. 11 Corner, Kankarbagh, Patna',
            'address_street' => 'Urmila Market, 2nd Floor, Ashok Nagar, Road No. 11 Corner',
            'address_locality' => 'Kankarbagh, Patna',
            'address_city' => 'Patna',
            'address_region' => 'Bihar',
            'address_postcode' => null,
            'maps_url' => 'https://www.google.com/maps/search/?api=1&query=Urmila+Market+Ashok+Nagar+Road+No+11+Kankarbagh+Patna',
            'instagram_url' => 'https://www.instagram.com/advent_academy_official/',
            'instagram_handle' => '@advent_academy_official',

            'topbar_text' => 'Foundation (6–10) · 11th & 12th · NEET · JEE',
            'nav_items' => [
                ['label' => 'Home', 'url' => '/', 'is_cta' => false],
                ['label' => 'About', 'url' => '/about', 'is_cta' => false],
                ['label' => 'Courses', 'url' => '/courses', 'is_cta' => false],
                ['label' => 'JEE & NEET', 'url' => '/jee-neet', 'is_cta' => false],
                ['label' => 'Smart Classrooms', 'url' => '/smart-classrooms', 'is_cta' => false],
                ['label' => 'Admissions', 'url' => '/admissions', 'is_cta' => true],
            ],

            'footer_about' => 'Coaching for Class 6 to 12, JEE and NEET, taught in smart classrooms in Kankarbagh, Patna.',
            'footer_programs' => 'Foundation (Class 6th–10th) | 11th & 12th | NEET | JEE',
            'footer_columns' => [
                ['heading' => 'Explore', 'links' => [
                    ['label' => 'About us', 'url' => '/about'],
                    ['label' => 'Courses', 'url' => '/courses'],
                    ['label' => 'JEE & NEET', 'url' => '/jee-neet'],
                    ['label' => 'Smart classrooms', 'url' => '/smart-classrooms'],
                    ['label' => 'Admissions', 'url' => '/admissions'],
                ]],
                ['heading' => 'Classes', 'links' => [
                    ['label' => 'Class 6 to 10 (Foundation)', 'url' => '/courses#foundation'],
                    ['label' => 'Class 11 & 12', 'url' => '/courses#senior'],
                    ['label' => 'JEE Main & Advanced', 'url' => '/jee-neet#jee'],
                    ['label' => 'NEET UG', 'url' => '/jee-neet#neet'],
                    ['label' => 'Book a demo class', 'url' => '/admissions'],
                ]],
            ],
            'footer_visit_heading' => 'Visit us',
            'copyright' => '© {year} Advent Academy. All rights reserved.',
            'footer_middle' => 'Class 6–12 coaching · JEE · NEET',
            'credit_label' => 'Technicus Infotech',
            'credit_url' => 'https://technicusinfotech.com',

            'enquiry_courses' => array_map(fn ($label) => ['label' => $label, 'show_until' => $label === 'Class 10 Crash Course' ? '2027-01-31' : null], [
                'Class 6', 'Class 7', 'Class 8', 'Class 9', 'Class 10', 'Class 10 Crash Course',
                'Class 11', 'Class 12', 'JEE (Main & Advanced)', 'NEET (UG)',
            ]),
            'enquiry_whatsapp_intro' => 'Hello Advent Academy, I would like to enquire.',
            'enquiry_button' => 'Send on WhatsApp',
            'enquiry_help' => 'Opens WhatsApp with your details filled in. We reply within a day.',
            'enquiry_thanks' => 'Thank you! WhatsApp should now be open with your details. Press send there and we will reply within a day.',
            'enquiry_notify_email' => null,

            'meta_description' => 'Advent Academy, Kankarbagh, Patna: coaching for Class 6–12, JEE and NEET with smart-board classes and chapter-wise tests.',
            'og_image' => null,
            'schema_description' => 'Coaching institute in Kankarbagh, Patna for Class 6 to 12, JEE and NEET, with smart-board classes and chapter-wise tests.',
            'schema_knows_about' => ['Class 6-12 coaching', 'JEE Main', 'JEE Advanced', 'NEET UG'],
            'head_code' => null,
            'not_found_heading' => 'Page not found.',
            'not_found_text' => 'That page has moved or never existed.',
        ];

        $existing = Setting::pluck('key')->all();
        Setting::putMany(array_diff_key($defaults, array_flip($existing)));
    }

    private function cta(): array
    {
        return $this->block('cta_enquiry', [
            'kicker' => 'Admissions open',
            'heading' => 'Sit in on a class before you decide.',
            'text' => 'Visit the campus, see a smart classroom in action and meet the teachers. No fee, no pressure.',
            'button_label' => 'Admission details',
            'button_url' => '/admissions',
            'form_title' => 'Book a free demo class',
        ]);
    }

    private function block(string $type, array $data): array
    {
        return ['type' => $type, 'data' => $data + ['background' => null, 'anchor' => null, 'show_from' => null, 'show_until' => null, 'hidden' => false]];
    }

    private function pages(): void
    {
        $pages = [
            [
                'title' => 'Home', 'slug' => 'home', 'is_home' => true, 'sort_order' => 1,
                'meta_title' => 'Advent Academy | Class 6–12, JEE & NEET Coaching in Kankarbagh, Patna',
                'meta_description' => 'Advent Academy, Kankarbagh, Patna: coaching for Class 6–12, JEE and NEET with smart-board classes and chapter-wise tests. Book a free demo class. Call 70049 10439.',
                'blocks' => [
                    $this->block('hero', [
                        'eyebrow' => 'Class 6 to 12 · JEE · NEET',
                        'heading' => 'Knowledge today. *Excellence* tomorrow.',
                        'lead' => "Advent Academy is a coaching institute in Kankarbagh, Patna for students from Class 6 to 12 and for JEE and NEET aspirants. We teach in smart classrooms, with teachers who track every student's progress.",
                        'lead_short' => 'Coaching for Class 6–12, JEE & NEET in Kankarbagh, Patna.',
                        'buttons' => [
                            ['label' => 'Book a free demo class', 'url' => '/admissions', 'style' => 'gold'],
                            ['label' => 'Call 70049 10439', 'url' => 'tel:+917004910439', 'style' => 'txt'],
                            ['label' => 'See all courses', 'url' => '/courses', 'style' => 'line'],
                        ],
                        'art_tag' => "Smart classrooms,\nbuilt for focused learning.",
                    ]),
                    $this->block('promo', [
                        'title' => 'CBSE Class 10 Crash Course · 15 Dec 2026 – 31 Jan 2027',
                        'text' => 'Maths + Science ₹2,999 | Full plan (+ English & Social Science) ₹4,499',
                        'button_label' => 'Enquire on WhatsApp',
                        'button_url' => self::CRASH_WA,
                        'show_until' => '2027-01-31',
                    ]),
                    $this->block('marquee', ['items' => ['Class 6', 'Class 7', 'Class 8', 'Class 9', 'Class 10', 'Class 11', 'Class 12', 'JEE Main & Advanced', 'NEET UG']]),
                    $this->block('trust', ['items' => [
                        ['icon' => 'calendar', 'text' => 'Free demo class'],
                        ['icon' => 'monitor', 'text' => 'Smart-board classes'],
                        ['icon' => 'clipboard', 'text' => 'Chapter-wise tests + analysis'],
                        ['icon' => 'pin', 'text' => 'Kankarbagh, Patna'],
                    ]]),
                    $this->block('programs', [
                        'kicker' => 'What we teach',
                        'heading' => 'Four tracks, one steady path from Class 6 to the entrance exam.',
                        'intro' => 'Students can join at any stage. Most stay with us as they move up, because the teaching builds on itself.',
                        'items' => [
                            ['title' => 'Foundation', 'subtitle' => 'Class 6 · 7 · 8 · 9 · 10', 'badge' => null, 'url' => '/courses#foundation', 'description' => 'Maths, Science, Social Science and English. Strong basics, board preparation and an early start on Olympiad-style thinking.'],
                            ['title' => 'Senior Secondary', 'subtitle' => 'Class 11 · 12', 'badge' => 'New batches starting soon', 'url' => '/courses#senior', 'description' => 'Physics, Chemistry, Maths and Biology for the board exams, taught alongside the entrance syllabus so nothing is learned twice.'],
                            ['title' => 'JEE', 'subtitle' => 'Main & Advanced', 'badge' => 'New batches starting soon', 'url' => '/jee-neet#jee', 'description' => 'Concept clarity, problem-solving practice and regular tests that mirror the real paper pattern.'],
                            ['title' => 'NEET', 'subtitle' => 'UG Medical', 'badge' => 'New batches starting soon', 'url' => '/jee-neet#neet', 'description' => 'NCERT-first Biology, solid Physics and Chemistry, and a steady rhythm of mock tests and analysis.'],
                        ],
                    ]),
                    $this->block('smart_board', [
                        'background' => 'dark-bg',
                        'kicker' => 'Smart classrooms',
                        'heading' => 'Every classroom is set up to teach.',
                        'content' => '<p>We built our classrooms around how students learn today. Concepts that are hard to draw on a chalkboard, like a rotating coil or a cell dividing, are shown clearly on screen and then worked out together on the board.</p>',
                        'ticks' => [
                            ['bold' => 'Interactive smart boards', 'text' => 'for diagrams, animations and live problem-solving.'],
                            ['bold' => 'Digital notes', 'text' => 'so students can revise the exact lesson they sat through.'],
                            ['bold' => 'Comfortable, distraction-free rooms', 'text' => 'with proper lighting and seating.'],
                        ],
                        'button_label' => 'See the classrooms',
                        'button_url' => '/smart-classrooms',
                        'button_style' => 'gold',
                        'board_lines' => "*Lesson 14.2* — Motion in a plane\nv = u + at\ns = ut + ½at²\nv² = u² + 2as\n\n*// try Q.7 on your own*",
                        'board_label' => 'Illustration of a smart board showing a physics lesson',
                    ]),
                    $this->block('reasons', [
                        'kicker' => 'How we teach',
                        'heading' => 'The things parents ask us about, answered up front.',
                        'items' => [
                            ['marker' => '1', 'title' => 'Teachers who know each student', 'text' => 'Batches are kept manageable so doubts get answered in class, not lost in a crowd.'],
                            ['marker' => '2', 'title' => 'Concept first, shortcuts later', 'text' => 'We make sure the idea is understood before we show the quick method.'],
                            ['marker' => '3', 'title' => 'Regular tests, honest feedback', 'text' => 'Chapter-wise tests with detailed analysis show exactly where a student stands and what to fix next.'],
                            ['marker' => '4', 'title' => 'Parents stay in the loop', 'text' => 'Test scores and teacher notes are shared, with regular parent-teacher meetings.'],
                        ],
                    ]),
                    $this->cta(),
                ],
            ],
            [
                'title' => 'About', 'slug' => 'about', 'sort_order' => 2,
                'meta_title' => 'About Advent Academy | Coaching Institute for Class 6–12, JEE & NEET',
                'meta_description' => 'Learn about Advent Academy in Kankarbagh, Patna: a coaching institute with smart classrooms, serving students from Class 6 to 12 and preparing JEE and NEET aspirants.',
                'blocks' => [
                    $this->block('page_header', ['breadcrumb' => 'About', 'heading' => 'Knowledge Today • Excellence Tomorrow.', 'subheading' => 'The story, the approach and the promise behind Advent Academy.', 'badge' => null]),
                    $this->block('text_split', [
                        'kicker' => 'Who we are',
                        'heading' => 'An academy built around one idea: a student who understands never needs to cram.',
                        'content' => '<p>Advent Academy was started to give students from Class 6 to 12 a place where teaching is unhurried, clear and honest. We prepare students for school exams, the CBSE and state boards, and for the JEE and NEET entrance tests.</p><p>Our classrooms are equipped with smart-learning technology, so every lesson starts on time and in a space designed for learning. Our teachers plan together across classes, so a student moving from Class 10 to Class 11 meets a familiar approach, not a sudden jump.</p><p>Our name means "arrival". We hope each student arrives at their class, their exam and their career prepared and sure of themselves.</p>',
                    ]),
                    $this->block('reasons', [
                        'background' => 'alt-bg',
                        'kicker' => 'What we stand for',
                        'heading' => 'Our promise to students and parents',
                        'items' => [
                            ['marker' => 'A', 'title' => 'Attention', 'text' => 'Every student is seen, questions are welcome and nobody is left behind.'],
                            ['marker' => 'D', 'title' => 'Discipline', 'text' => 'Fixed schedules, regular tests and steady homework build habits that last beyond exams.'],
                            ['marker' => 'V', 'title' => 'Values', 'text' => 'We are honest about progress and clear in what we promise.'],
                            ['marker' => 'T', 'title' => 'Technology', 'text' => 'Smart classrooms are used to make ideas clearer, never to replace the teacher.'],
                        ],
                    ]),
                    $this->block('facts', ['items' => [
                        ['title' => 'Class 6–12', 'text' => 'Complete school-level coaching'],
                        ['title' => 'JEE & NEET', 'text' => 'Dedicated entrance programs'],
                        ['title' => 'Smart classrooms', 'text' => 'Interactive boards in every room'],
                    ]]),
                    $this->cta(),
                ],
            ],
            [
                'title' => 'Courses', 'slug' => 'courses', 'sort_order' => 3,
                'meta_title' => 'Courses: Class 6 to 12, JEE & NEET Coaching | Advent Academy',
                'meta_description' => 'Explore Advent Academy courses in Kankarbagh, Patna: Foundation for Class 6–10, Science for Class 11–12 (PCM and PCB), JEE and NEET programs, and a CBSE Class 10 crash course.',
                'blocks' => [
                    $this->block('page_header', ['breadcrumb' => 'Courses', 'heading' => 'Courses for every class from 6 to 12.', 'subheading' => 'Foundation, board and entrance programs, planned as one continuous journey.', 'badge' => null]),
                    $this->block('courses', []),
                    $this->cta(),
                ],
            ],
            [
                'title' => 'JEE & NEET', 'slug' => 'jee-neet', 'sort_order' => 4,
                'meta_title' => 'JEE Main, JEE Advanced & NEET UG Coaching | Advent Academy',
                'meta_description' => 'JEE and NEET coaching at Advent Academy, Kankarbagh, Patna: concept-first teaching, chapter-wise tests with detailed analysis and full-length mock tests. New batches starting soon.',
                'blocks' => [
                    $this->block('page_header', ['breadcrumb' => 'JEE & NEET', 'heading' => 'JEE and NEET coaching, built on concepts.', 'subheading' => 'Two entrance programs with focused teaching, regular testing and personal feedback.', 'badge' => 'New batches starting soon']),
                    $this->block('checklist', [
                        'anchor' => 'jee',
                        'kicker' => 'Engineering',
                        'heading' => 'JEE Main & Advanced',
                        'badge' => 'New batches starting soon',
                        'content' => '<p>Our JEE program covers Physics, Chemistry and Mathematics in depth, with a focus on how questions are actually asked. Students learn the concept, practise it at three difficulty levels and then test it under timed conditions.</p>',
                        'button_label' => 'Enquire about JEE',
                        'button_url' => '/admissions',
                        'ticks' => [
                            ['bold' => 'Two-year program', 'text' => 'alongside Class 11 and 12.'],
                            ['bold' => 'Problem-solving sessions', 'text' => 'separate from theory classes.'],
                            ['bold' => 'Chapter, part and full syllabus tests', 'text' => 'in JEE Main and Advanced formats.'],
                            ['bold' => 'Detailed test analysis', 'text' => 'with a personal plan for each student.'],
                        ],
                    ]),
                    $this->block('checklist', [
                        'anchor' => 'neet',
                        'background' => 'alt-bg',
                        'kicker' => 'Medical',
                        'heading' => 'NEET UG',
                        'badge' => 'New batches starting soon',
                        'content' => '<p>NEET is won on Biology and accuracy. We teach Biology line by line from NCERT, strengthen Physics and Chemistry numericals, and train students to stay calm and accurate through a three-hour paper.</p>',
                        'button_label' => 'Enquire about NEET',
                        'button_url' => '/admissions',
                        'ticks' => [
                            ['bold' => 'NCERT-first Biology', 'text' => 'with diagrams, tables and regular recall tests.'],
                            ['bold' => 'Physics and Chemistry', 'text' => 'taught from basic to NEET level.'],
                            ['bold' => 'Full-length mock tests', 'text' => 'in the NEET pattern before the exam, with detailed analysis.'],
                            ['bold' => 'Mentoring', 'text' => 'for time management and exam temperament.'],
                        ],
                    ]),
                    $this->block('faq', [
                        'kicker' => 'Good to know',
                        'heading' => 'Questions we hear most',
                        'items' => [
                            ['question' => 'Can my child join in Class 11 and continue to Class 12?', 'answer' => 'Yes. Students can join in Class 11 and continue to Class 12. Enquire early for the new batch.'],
                            ['question' => 'Is school syllabus covered along with the entrance preparation?', 'answer' => "Yes. Board and entrance topics are taught together, so students don't need a separate board tuition."],
                            ['question' => 'Do you offer a one-year or repeater batch?', 'answer' => 'Not yet. Contact us to be told when it opens.'],
                            ['question' => 'How often are tests held?', 'answer' => 'Chapter-wise tests with detailed analysis, plus full-length mocks before the exam.'],
                        ],
                    ]),
                    $this->cta(),
                ],
            ],
            [
                'title' => 'Smart Classrooms', 'slug' => 'smart-classrooms', 'sort_order' => 5,
                'meta_title' => 'Smart Classrooms | Advent Academy Coaching Institute',
                'meta_description' => "Take a look at Advent Academy's smart classrooms in Kankarbagh, Patna: interactive boards, digital notes and comfortable learning spaces for Class 6–12, JEE and NEET students.",
                'blocks' => [
                    $this->block('page_header', ['breadcrumb' => 'Smart classrooms', 'heading' => 'Smart classrooms, built for modern learning.', 'subheading' => 'Interactive boards, digital notes and spaces designed for focus.', 'badge' => null]),
                    $this->block('smart_board', [
                        'background' => 'dark-bg',
                        'kicker' => 'Our campus',
                        'heading' => 'Learning that you can see.',
                        'content' => '<p>Every Advent Academy classroom is equipped with smart-learning technology. Teachers draw, animate and annotate on large interactive displays, and the lesson is saved so students can revisit it.</p><p>The technology is only a tool. What matters is a teacher in the room, a question being answered and a student who finally gets it.</p>',
                        'ticks' => [],
                        'board_lines' => "*Biology · Cell division*\nProphase → Metaphase\n→ Anaphase → Telophase\n\n*// animation on screen*",
                        'board_label' => 'Smart board illustration',
                    ]),
                    $this->block('reasons', [
                        'kicker' => "What's inside",
                        'heading' => 'Built for focus, designed for clarity.',
                        'items' => [
                            ['marker' => '1', 'title' => 'Interactive smart boards', 'text' => 'Diagrams, graphs and 3D models that a chalkboard cannot show, annotated live.'],
                            ['marker' => '2', 'title' => 'Digital lesson notes', 'text' => 'Students get the class notes after every lesson and can revise before tests.'],
                            ['marker' => '3', 'title' => 'Comfortable seating and light', 'text' => 'Long hours need good rooms, with proper lighting, airflow and a clear view of the board from every seat.'],
                        ],
                    ]),
                    $this->block('gallery', ['anchor' => 'gallery', 'background' => 'alt-bg', 'kicker' => 'Gallery', 'heading' => 'See it for yourself.']),
                    $this->cta(),
                ],
            ],
            [
                'title' => 'Admissions', 'slug' => 'admissions', 'sort_order' => 6,
                'meta_title' => 'Admissions & Contact | Advent Academy',
                'meta_description' => 'Admissions open at Advent Academy, Kankarbagh, Patna for Class 6–12, JEE and NEET. Book a free demo class, visit us or send an enquiry. Call 70049 10439.',
                'blocks' => [
                    $this->block('page_header', ['breadcrumb' => 'Admissions', 'heading' => 'Admissions are open.', 'subheading' => 'Book a free demo class and see our smart classrooms for yourself.', 'badge' => null]),
                    $this->block('admissions', [
                        'kicker' => 'How to join',
                        'heading' => 'Three simple steps.',
                        'steps' => [
                            ['marker' => '1', 'title' => 'Visit or call us', 'text' => 'Come see the campus and meet the teachers, call <a href="{tel}"><b>{phone}</b></a>, or send an enquiry here.'],
                            ['marker' => '2', 'title' => 'Attend a demo class', 'text' => 'Your child sits in on a regular class, free of charge.'],
                            ['marker' => '3', 'title' => 'Confirm the admission', 'text' => 'We help you pick the right batch, then share the fee structure and the timetable.'],
                        ],
                        'show_contact' => true,
                        'map_button_label' => 'Get directions on Google Maps',
                        'map_embed' => null,
                        'form_title' => 'Send an enquiry',
                    ]),
                ],
            ],
            [
                'title' => 'Fees & Refunds', 'slug' => 'fees-and-refund', 'sort_order' => 7, 'in_sitemap' => false,
                'meta_title' => 'Fee and Refund Policy | Advent Academy',
                'meta_description' => 'Courses and duration, fee structure and refund policy at Advent Academy, Kankarbagh, Patna.',
                'blocks' => [
                    $this->block('page_header', ['breadcrumb' => 'Fees & refunds', 'heading' => 'Fee and refund policy.', 'subheading' => 'Clear fees, clear terms.', 'badge' => null]),
                    $this->block('rich_text', ['content' => '<h2>Courses &amp; duration</h2><p>[Owner to supply]</p><h2>Fee structure</h2><p>[Owner to supply]</p><h2>Refund policy</h2><p>[Owner to supply]</p>']),
                ],
            ],
        ];

        foreach ($pages as $page) {
            Page::firstOrCreate(['slug' => $page['slug']], $page + ['is_published' => true]);
        }
    }

    private function courses(): void
    {
        if (Course::exists()) {
            return;
        }

        $courses = [
            [
                'anchor' => 'foundation', 'label' => '6–10', 'label_caption' => 'Foundation program',
                'title' => 'Class 6, 7, 8, 9 and 10',
                'description' => '<p>The years that decide how a student feels about studying. We build strong basics in every core subject, prepare thoroughly for school and board exams, and begin light Olympiad and foundation work for students aiming at JEE or NEET later.</p>',
                'subjects' => ['Mathematics', 'Science', 'Social Science', 'English'],
                'features' => ['Chapter-wise teaching aligned with the school syllabus', 'Chapter-wise tests with detailed analysis', 'Board exam practice papers in Class 10', 'Doubt-clearing sessions every week', 'Foundation sessions for future JEE / NEET', 'Regular parent-teacher meetings', 'Smart-board classes for every chapter'],
                'button_label' => 'Enquire for Class 6–10', 'button_url' => '/admissions',
            ],
            [
                'anchor' => 'crash', 'label' => '10', 'label_caption' => 'CBSE crash course', 'badge' => '15 Dec 2026 – 31 Jan 2027',
                'title' => 'CBSE Class 10 Crash Course',
                'description' => '<p>Focused revision before the CBSE Class 10 board exams, from 15 December 2026 to 31 January 2027.</p>',
                'plans' => [['price' => '₹2,999', 'text' => 'Maths + Science'], ['price' => '₹4,499', 'text' => 'Full plan: Maths, Science, English & Social Science']],
                'button_label' => 'Enquire on WhatsApp', 'button_url' => self::CRASH_WA,
                'show_until' => '2027-01-31',
            ],
            [
                'anchor' => 'senior', 'label' => '11–12', 'label_caption' => 'Senior secondary', 'badge' => 'New batches starting soon',
                'title' => 'Class 11 and 12 Science',
                'description' => '<p>Physics, Chemistry, and Mathematics or Biology, taught for the board exams and the entrance exams together. Students choose a PCM or PCB path, and our teachers keep the syllabus aligned with CBSE and state boards.</p>',
                'subjects' => ['Physics', 'Chemistry', 'Mathematics', 'Biology'],
                'features' => ['Board and entrance syllabus taught together', 'Chapter-wise tests with detailed analysis', 'Smart-board classes for every chapter', 'Optional integration with the JEE / NEET track'],
                'button_label' => 'Enquire for Class 11–12', 'button_url' => '/admissions',
            ],
            [
                'anchor' => null, 'label' => '+', 'label_caption' => 'Entrance exams', 'badge' => 'New batches starting soon',
                'title' => 'JEE and NEET programs',
                'description' => '<p>Planning for engineering or medical entrance? Our dedicated programs run alongside Class 11 and 12.</p>',
                'button_label' => 'JEE & NEET details', 'button_url' => '/jee-neet',
            ],
        ];

        foreach ($courses as $i => $course) {
            Course::create($course + ['sort_order' => $i + 1, 'is_active' => true]);
        }
    }
}
