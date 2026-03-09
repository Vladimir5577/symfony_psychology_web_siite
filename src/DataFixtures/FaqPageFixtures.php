<?php

namespace App\DataFixtures;

use App\Entity\Block;
use App\Entity\Page;
use App\Entity\Post;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class FaqPageFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $page = new Page();
        $page->setTitle('Frequently asked questions');
        $page->setSlug('faq');
        $page->setPosition(7);
        $page->setIsActive(true);
        $manager->persist($page);
        $this->addReference('page-faq', $page);

        $blocksConfig = [
            [
                'title' => 'FAQ hero',
                'slug' => 'faq_hero',
                'description' => 'Hero block of the FAQ page.',
                'position' => 0,
                'posts' => [
                    [
                        'title' => 'Frequently asked questions',
                        'description' => 'Answers to common questions about counselling, the format of work, fees, and confidentiality. If your question is not listed here, feel free to call or write.',
                        'position' => 0,
                    ],
                ],
            ],
            [
                'title' => 'FAQ items',
                'slug' => 'faq_items',
                'description' => 'Questions and answers (title = question, description = answer).',
                'position' => 1,
                'posts' => [
                    ['title' => 'How long does one session last?', 'description' => 'Standard session length is 50–60 minutes. The exact time is agreed at the first meeting and can be revisited later if needed.', 'position' => 0],
                    ['title' => 'How often do sessions take place?', 'description' => 'Most clients choose weekly sessions. A different frequency is possible (for example, every two weeks or more often during a crisis) — we discuss this individually.', 'position' => 1],
                    ['title' => 'Is everything confidential?', 'description' => 'Yes. The content of sessions is not disclosed. Exceptions are strictly limited by law (threat to life, etc.) — I explain these at the first meeting. Data from the website form is also not shared with third parties.', 'position' => 2],
                    ['title' => 'Which is better: online or in‑person?', 'description' => 'Both formats can be effective. Online sessions are convenient if you are in another city or prefer to stay at home. In‑person work suits those for whom direct contact and a separate space are important. The choice is yours.', 'position' => 3],
                    ['title' => 'How are sessions paid for?', 'description' => 'Payment is made before or after the session — by agreement. Payment methods (card, bank transfer, etc.) are discussed when booking. The fee per session is listed on the “Pricing” page and can also be confirmed when you get in touch.', 'position' => 4],
                    ['title' => 'Can I cancel or reschedule a session?', 'description' => 'Yes. Please let me know about cancellation or rescheduling at least 24 hours in advance. In that case we can move the session without extra charge. If a session is cancelled at the last moment, payment may still be required — we discuss this in advance.', 'position' => 5],
                    ['title' => 'Do I need to prepare for the first meeting?', 'description' => 'You do not need any special preparation. It is enough to think about what you would like to focus on first. You can also write down questions for me — we will have time for them during the first session.', 'position' => 6],
                    ['title' => 'Do you work with children, teenagers, or couples?', 'description' => 'In this practice I work with adults (18+) in an individual format. If your request is about couples therapy or work with a child, I can recommend colleagues who specialise in these areas.', 'position' => 7],
                    ['title' => 'Do you make diagnoses? How is this different from a psychiatrist?', 'description' => 'A psychologist does not make medical diagnoses (for example, depression or anxiety disorder as a diagnosis — that is the responsibility of a psychiatrist). I work with experiences, behaviour, and relationships; if needed, I may recommend seeing a psychiatrist for diagnosis or medication. A psychiatrist is a medical doctor; a psychologist is a non‑medical mental health professional, and we can complement each other\'s work.', 'position' => 8],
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
