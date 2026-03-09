<?php

namespace App\DataFixtures;

use App\Entity\Block;
use App\Entity\Page;
use App\Entity\Post;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class ServicesPageFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $page = new Page();
        $page->setTitle('Services');
        $page->setSlug('services');
        $page->setPosition(5);
        $page->setIsActive(true);
        $manager->persist($page);
        $this->addReference('page-services', $page);

        $blocksConfig = [
            [
                'title' => 'Services hero',
                'slug' => 'services_hero',
                'description' => 'Hero block of the services page.',
                'position' => 0,
                'posts' => [
                    [
                        'title' => 'Formats of work',
                        'description' => 'Individual consultations for adults, both in‑person and online. Below you will find descriptions of the formats and topics you can bring. Prices and conditions are listed on a separate page.',
                        'position' => 0,
                    ],
                ],
            ],
            [
                'title' => 'Services formats',
                'slug' => 'services_formats',
                'description' => 'Formats: individual, online / in‑person. Posts may include an image (file name from uploads/images).',
                'position' => 1,
                'posts' => [
                    [
                        'title' => 'Individual consultations',
                        'description' => 'One‑to‑one work: just you and the psychologist. Each session lasts 50–60 minutes. The frequency of meetings (usually once a week) and the duration of the work are decided together, depending on your request.',
                        'position' => 0,
                        'image' => null,
                    ],
                    [
                        'title' => 'Online consultations',
                        'description' => 'Sessions via secure video platform. This is convenient if you live in another city or prefer not to travel to the office. The quality of work is preserved if you have a quiet space and a stable internet connection.',
                        'position' => 1,
                        'image' => null,
                    ],
                    [
                        'title' => 'In‑person consultations',
                        'description' => 'Meetings in the office. This format suits those for whom direct personal contact and a separate space outside the home are important. The address and details are discussed when booking.',
                        'position' => 2,
                        'image' => null,
                    ],
                ],
            ],
            [
                'title' => 'Services themes',
                'slug' => 'services_themes',
                'description' => 'What kind of issues you can bring to counselling. Posts may include an image.',
                'position' => 2,
                'posts' => [
                    ['title' => 'Anxiety and panic', 'description' => 'Generalised anxiety, panic attacks, intrusive thoughts, chronic tension.', 'position' => 0, 'image' => null],
                    ['title' => 'Stress and burnout', 'description' => 'Occupational and emotional burnout, difficulty setting boundaries, feeling like you “have no energy left”.', 'position' => 1, 'image' => null],
                    ['title' => 'Relationships and boundaries', 'description' => 'Difficulties in a couple, with relatives, loneliness, dependent relationships, building boundaries.', 'position' => 2, 'image' => null],
                    ['title' => 'Self‑esteem and life crises', 'description' => 'Insecurity, harsh self‑criticism, life choices, existential and age‑related crises.', 'position' => 3, 'image' => null],
                    ['title' => 'Loss and grief', 'description' => 'Support in coping with the loss of a loved one, divorce, loss of health, or other important life anchors.', 'position' => 4, 'image' => null],
                ],
            ],
            [
                'title' => 'Services CTA',
                'slug' => 'services_cta',
                'description' => 'Call to action to book a session.',
                'position' => 3,
                'posts' => [
                    [
                        'title' => 'Book a consultation',
                        'description' => 'Choose a convenient way to contact me on the “Contacts” page or write via the form. I usually reply within 1–2 working days.',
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
