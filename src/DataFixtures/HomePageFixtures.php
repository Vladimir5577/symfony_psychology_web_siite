<?php

namespace App\DataFixtures;

use App\Entity\Block;
use App\Entity\Page;
use App\Entity\Post;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class HomePageFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $page = new Page();
        $page->setTitle('Home');
        $page->setSlug('home');
        $page->setPosition(0);
        $page->setIsActive(true);
        $manager->persist($page);
        $this->addReference('page-home', $page);

        $blocksConfig = [
            [
                'title' => 'Hero',
                'slug' => 'hero',
                'description' => 'Main banner on the home page.',
                'position' => 0,
                'posts' => [
                    [
                        'title' => 'Psychological counselling in an atmosphere of acceptance and trust',
                        'description' => 'Individual counselling for adults. I work with anxiety, stress, relationships, and crisis states, relying on evidence‑based methods and professional ethics.',
                        'position' => 0,
                        'image' => 'default_psychology_1.jpg',
                    ],
                    [
                        'title' => 'Your request is at the centre',
                        'description' => 'I do not diagnose or give advice on “how to live”. I help you make sense of your feelings, find support and your own solutions. We decide on the pace and goals of work together.',
                        'position' => 1,
                    ],
                    [
                        'title' => 'The first step is to book a session',
                        'description' => 'You can contact me by phone or via the form on the website. At the first meeting we will discuss your request and the format of the work. There is no obligation to continue — the decision is always yours.',
                        'position' => 2,
                    ],
                ],
            ],
            [
                'title' => 'Marketing row',
                'slug' => 'marketing_block_row',
                'description' => 'Key advantages of the way we work.',
                'position' => 1,
                'posts' => [
                    [
                        'title' => 'Individual consultations',
                        'description' => 'One‑to‑one work: just you and the psychologist. The format adapts to your request: short‑term support or longer‑term work on deeper topics.',
                        'position' => 0,
                    ],
                    [
                        'title' => 'Online and in‑person',
                        'description' => 'Sessions via secure video platform or in‑person in the office. You choose the format — the quality of work is maintained in both options.',
                        'position' => 1,
                    ],
                    [
                        'title' => 'Confidentiality and ethics',
                        'description' => 'Everything you say in sessions stays between us. I follow the professional code of ethics and do not share information with third parties.',
                        'position' => 2,
                    ],
                ],
            ],
            [
                'title' => 'Marketing featurette',
                'slug' => 'marketing_block_featurette',
                'description' => 'More about the format and principles of the work.',
                'position' => 2,
                'posts' => [
                    [
                        'title' => 'What happens at the first session',
                        'description' => 'At the first meeting we get acquainted: you tell me about your request and expectations, and I answer questions about how we will work. You can assess how comfortable you feel and decide whether to continue. There are no obligations — only your informed choice.',
                        'position' => 0,
                    ],
                    [
                        'title' => 'Approaches I work with',
                        'description' => 'I rely on methods with scientific support (including cognitive‑behavioural and humanistic approaches). I do not use esoteric practices, “diagnostics by photo”, or other unproven methods. The focus is on your goals and your value system.',
                        'position' => 1,
                    ],
                    [
                        'title' => 'Who these sessions are for',
                        'description' => 'Adults (18+) who experience anxiety, stress, burnout, relationship or self‑esteem difficulties, crises, or losses. I do not work with children and do not prescribe medication — if needed, I can recommend seeing a psychiatrist or another specialist.',
                        'position' => 2,
                    ],
                    [
                        'title' => 'Session length and duration of work',
                        'description' => 'One session lasts 50–60 minutes. The frequency of meetings (usually once a week) and the duration of work are discussed individually and can change over time. Both short‑term and longer‑term work are possible.',
                        'position' => 3,
                    ],
                    [
                        'title' => 'Booking, cancellation, and rescheduling',
                        'description' => 'You can book a session by phone or via the form on the website. Please cancel or reschedule at least 24 hours in advance so I can offer this time to another client. In case of sudden illness or force majeure, we discuss rescheduling separately.',
                        'position' => 4,
                    ],
                ],
            ],
            [
                'title' => 'Themes / Topics',
                'slug' => 'home_themes',
                'description' => 'What kind of issues you can bring to therapy.',
                'position' => 3,
                'posts' => [
                    [
                        'title' => 'Anxiety and panic',
                        'description' => 'Generalised anxiety, panic attacks, intrusive thoughts, chronic tension. We work on understanding triggers and developing coping strategies.',
                        'position' => 0,
                    ],
                    [
                        'title' => 'Stress and burnout',
                        'description' => 'Occupational and emotional burnout, difficulty setting boundaries, feeling like you “have no energy left”. Support in restoring your resources and revising your workload.',
                        'position' => 1,
                    ],
                    [
                        'title' => 'Relationships and boundaries',
                        'description' => 'Difficulties in a couple, with relatives or colleagues; loneliness; dependent relationships; building healthy boundaries.',
                        'position' => 2,
                    ],
                    [
                        'title' => 'Self‑esteem and self‑definition',
                        'description' => 'Insecurity, harsh self‑criticism, difficulties with choices and goals, existential or age‑related crises, searching for yourself.',
                        'position' => 3,
                    ],
                    [
                        'title' => 'Loss and grief',
                        'description' => 'Support in coping with the loss of a loved one, divorce, loss of health, or other important life anchors. No invalidation of your feelings and no pressure to “get over it quickly”.',
                        'position' => 4,
                    ],
                    [
                        'title' => 'Low mood and depression',
                        'description' => 'Persistently low mood, apathy, loss of interest in life. We work on restoring contact with yourself and finding sources of support. If needed, I may recommend seeing a psychiatrist.',
                        'position' => 5,
                    ],
                    [
                        'title' => 'Family and parenting',
                        'description' => 'Difficulties in relationships with children or parents, guilt, parental burnout, generational conflicts, and boundaries within the family.',
                        'position' => 6,
                    ],
                ],
            ],
            [
                'title' => 'How it works',
                'slug' => 'home_how_it_works',
                'description' => 'Steps from first contact to the start of our work.',
                'position' => 4,
                'posts' => [
                    [
                        'title' => 'Get in touch',
                        'description' => 'Call me or write via the contact form. You can briefly describe what you would like to work on (if you wish). I usually reply within 1–2 working days and offer several time slots for the first meeting.',
                        'position' => 0,
                    ],
                    [
                        'title' => 'Choose time and format',
                        'description' => 'We agree on the date and time of the first consultation. The format can be online (video call) or in‑person in the office — whichever is more convenient for you.',
                        'position' => 1,
                    ],
                    [
                        'title' => 'First consultation',
                        'description' => 'We discuss your request, your expectations, and how the work is organised. You can ask any questions you have. After the meeting you decide whether you want to continue — without any pressure from me.',
                        'position' => 2,
                    ],
                    [
                        'title' => 'Further work',
                        'description' => 'If you decide to continue, we agree on the frequency of sessions and the focus of our work. We can adjust the pace and duration of the course as we go.',
                        'position' => 3,
                    ],
                ],
            ],
            [
                'title' => 'CTA',
                'slug' => 'home_cta',
                'description' => 'Call to action to book a consultation.',
                'position' => 5,
                'posts' => [
                    [
                        'title' => 'Ready to talk about your request?',
                        'description' => 'Write or call — we will agree on a time for the first consultation. At the meeting you can describe your situation and ask any questions about the format of the work. I usually respond within 1–2 working days.',
                        'position' => 0,
                    ],
                ],
            ],
        ];

        foreach ($blocksConfig as $data) {
            $block = new Block();
            $block->setPage($page);
            $block->setTitle($data['title']);
            $block->setSlug($data['slug']);
            $block->setDescription($data['description']);
            $block->setPosition($data['position']);
            $block->setIsActive(true);
            $manager->persist($block);

            foreach ($data['posts'] as $postData) {
                $post = new Post();
                $post->setBlock($block);
                $post->setTitle($postData['title']);
                $post->setDescription($postData['description']);
                $post->setPosition($postData['position']);
                $post->setImage($postData['image'] ?? 'default_psychology_1.jpg');
                $post->setIsActive(true);
                $manager->persist($post);
            }
        }

        $manager->flush();
    }
}
