<?php

namespace App\DataFixtures;

use App\Entity\Block;
use App\Entity\Page;
use App\Entity\Post;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class PricingPageFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $page = new Page();
        $page->setTitle('Pricing');
        $page->setSlug('pricing');
        $page->setPosition(6);
        $page->setIsActive(true);
        $manager->persist($page);
        $this->addReference('page-pricing', $page);

        $blocksConfig = [
            [
                'title' => 'Pricing hero',
                'slug' => 'pricing_hero',
                'description' => 'Hero block of the pricing page.',
                'position' => 0,
                'posts' => [
                    [
                        'title' => 'Session fees',
                        'description' => 'Below you can see approximate rates and rules for payment, cancellation, and rescheduling. Please confirm the current fee per session when booking.',
                        'position' => 0,
                    ],
                ],
            ],
            [
                'title' => 'Pricing rates',
                'slug' => 'pricing_rates',
                'description' => 'Pricing cards. For each post: title = plan name, description = first line with the price (for example “3 000 ₽ / per session”), followed by bullet‑style lines.',
                'position' => 1,
                'posts' => [
                    [
                        'title' => 'Single session',
                        'description' => "3 000 ₽ / per session\n50–60 minutes\nIn‑person or online\nPayment before or after the session",
                        'position' => 0,
                    ],
                    [
                        'title' => 'Package of 5 sessions',
                        'description' => "14 000 ₽\n5 sessions of 50–60 minutes\nSave 1 000 ₽\nIn‑person or online",
                        'position' => 1,
                    ],
                    [
                        'title' => 'Package of 10 sessions',
                        'description' => "27 000 ₽\n10 sessions of 50–60 minutes\nSave 3 000 ₽\nIn‑person or online",
                        'position' => 2,
                    ],
                ],
            ],
            [
                'title' => 'Pricing rules',
                'slug' => 'pricing_rules',
                'description' => 'Rules for payment, cancellation, and rescheduling.',
                'position' => 2,
                'posts' => [
                    [
                        'title' => 'Payment',
                        'description' => 'Payment methods: bank card, bank transfer (details provided when booking). Payment is made before or after the session by agreement.',
                        'position' => 0,
                    ],
                    [
                        'title' => 'Cancellation and rescheduling',
                        'description' => 'Please let me know about cancellations or rescheduling no later than 24 hours before the session. In that case we can move the session without extra charge. If a session is cancelled at the last minute (less than 24 hours in advance), it may be considered as held and charged — we discuss this in detail at the first meeting.',
                        'position' => 1,
                    ],
                ],
            ],
            [
                'title' => 'Pricing CTA',
                'slug' => 'pricing_cta',
                'description' => 'Call to action to book a session.',
                'position' => 3,
                'posts' => [
                    [
                        'title' => 'Book and confirm the fee',
                        'description' => 'Write or call — I will let you know the current fee per session and offer available time slots for the first consultation.',
                        'position' => 0,
                    ],
                ],
            ],
        ];

        $images = ['default_psychology_1.jpg', 'default_psychology_2.jpg'];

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
