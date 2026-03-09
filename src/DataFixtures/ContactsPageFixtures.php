<?php

namespace App\DataFixtures;

use App\Entity\Block;
use App\Entity\Page;
use App\Entity\Post;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class ContactsPageFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $page = new Page();
        $page->setTitle('Contacts');
        $page->setSlug('contacts');
        $page->setPosition(3);
        $page->setIsActive(true);
        $manager->persist($page);
        $this->addReference('page-contacts', $page);

        $blocksConfig = [
            [
                'title' => 'Contact hero',
                'slug' => 'contact_hero_block',
                'description' => 'Hero block of the contacts page: main heading and introduction.',
                'position' => 0,
                'posts' => [
                    [
                        'title' => 'Get in touch',
                        'description' => 'You can book a consultation by phone, via messengers (WhatsApp, Telegram), or using the form below. You may briefly describe your request (if you wish) — I usually reply within 1–2 working days and offer time slots for the first meeting. All data is processed confidentially.',
                        'position' => 0,
                    ],
                ],
            ],
            [
                'title' => 'Contact info',
                'slug' => 'contact_info_block',
                'description' => 'Phone, email, messengers, and availability.',
                'position' => 1,
                'posts' => [
                    [
                        'title' => 'Phone',
                        'description' => "+7 (XXX) XXX-XX-XX\nMon–Fri: 10:00–19:00 (calls and messages). Outside these hours I will return your call on the next working day.",
                        'position' => 0,
                    ],
                    [
                        'title' => 'Email',
                        'description' => "example@example.com\nI usually reply within 1–2 working days. For urgent matters it is better to call.",
                        'position' => 1,
                    ],
                    [
                        'title' => 'Messengers and social media',
                        'description' => "Telegram: @your_username\nWhatsApp: via the phone number\n(Add your own contacts here and, if needed, links to social media where you share updates about your practice.)",
                        'position' => 2,
                    ],
                ],
            ],
            [
                'title' => 'Contact form',
                'slug' => 'contact_form_block',
                'description' => 'Text displayed above the contact form.',
                'position' => 2,
                'posts' => [
                    [
                        'title' => 'Request a consultation',
                        'description' => "Fill out the form — I will contact you within 1–2 working days to arrange a time for the first meeting. Please indicate your preferred way of communication (phone, email, messenger). Everything you write is confidential and is not shared with third parties.",
                        'position' => 0,
                    ],
                ],
            ],
            [
                'title' => 'Contact reassurance',
                'slug' => 'contact_reassurance_block',
                'description' => 'About confidentiality and data security.',
                'position' => 3,
                'posts' => [
                    [
                        'title' => 'Confidentiality',
                        'description' => "Your confidentiality matters. Data from the form and our correspondence is not shared with third parties and is used only to contact you and organise sessions. The content of consultations is not disclosed — I explain this at the first meeting and follow the ethical code of the profession.",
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
