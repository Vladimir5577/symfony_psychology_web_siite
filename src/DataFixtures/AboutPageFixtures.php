<?php

namespace App\DataFixtures;

use App\Entity\Block;
use App\Entity\Page;
use App\Entity\Post;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AboutPageFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $page = new Page();
        $page->setTitle('About me');
        $page->setSlug('about');
        $page->setPosition(2);
        $page->setIsActive(true);
        $manager->persist($page);
        $this->addReference('page-about', $page);

        $blocksConfig = [
            [
                'title' => 'About hero',
                'slug' => 'about_hero',
                'description' => 'Hero block of the “About me” page: main heading and introduction.',
                'position' => 0,
                'posts' => [
                    [
                        'title' => 'About me',
                        'description' => 'I am a psychologist working with adults in the format of individual counselling. I help people with anxiety, stress, relationships, and crisis states. My work is grounded in evidence‑based approaches and professional ethics: confidentiality, respect for your choices and pace, and a non‑judgemental attitude.',
                        'position' => 0,
                        'image' => null,
                    ],
                ],
            ],
            [
                'title' => 'Mission / Story',
                'slug' => 'about_mission',
                'description' => 'Why I work in psychology and how I see my role.',
                'position' => 1,
                'posts' => [
                    [
                        'title' => 'Why I chose this profession',
                        'description' => 'I believe everyone needs a space where they can be heard and can explore their experiences without pressure or advice on “how you should be”. My task is not to give ready‑made answers, but to create conditions in which you can better understand yourself, your feelings, and needs, and find your own solutions. I follow evidence‑based methods and do not use esoteric or unproven practices.',
                        'position' => 0,
                    ],
                ],
            ],
            [
                'title' => 'Values / Approach',
                'slug' => 'about_values',
                'description' => 'Values and principles of my work.',
                'position' => 2,
                'posts' => [
                    [
                        'title' => 'Safety and acceptance',
                        'description' => 'I create a space where you can talk about difficult things without fear of being judged. Your feelings and experiences are not labelled as “right” or “wrong” — they are accepted as part of your story.',
                        'position' => 0,
                    ],
                    [
                        'title' => 'Confidentiality',
                        'description' => 'Everything you share in sessions stays between us. I follow professional ethics and do not share your information with third parties. I explain the limits of confidentiality (rare, legally required exceptions) at the first meeting.',
                        'position' => 1,
                    ],
                    [
                        'title' => 'Evidence‑based practice',
                        'description' => 'I use methods with proven effectiveness and regularly update my training. I do not make medical diagnoses and, if necessary, can recommend seeing a psychiatrist or another specialist.',
                        'position' => 2,
                    ],
                    [
                        'title' => 'Your pace and your goals',
                        'description' => 'I do not try to fit you into a “norm” or impose the length of the work. We define the pace and goals together; you are free to stop or change the format of the sessions at any time.',
                        'position' => 3,
                    ],
                ],
            ],
            [
                'title' => 'Education & credentials',
                'slug' => 'about_education',
                'description' => 'Education and ongoing professional development.',
                'position' => 3,
                'posts' => [
                    [
                        'title' => 'Higher education',
                        'description' => 'Psychology (add your university and graduation year). Specialisation: clinical / general / social psychology (edit to match your profile).',
                        'position' => 0,
                    ],
                    [
                        'title' => 'Additional training',
                        'description' => 'Further education in psychological counselling, short‑term programmes on working with anxiety, crises, couples, etc. (add your courses and years). I regularly attend supervision.',
                        'position' => 1,
                    ],
                    [
                        'title' => 'Membership and ethics',
                        'description' => 'I follow the ethical code of the psychological profession (add your professional association, if applicable). I work within the framework of confidentiality and do not disclose the content of sessions.',
                        'position' => 2,
                    ],
                ],
            ],
            [
                'title' => 'Reassurance',
                'slug' => 'about_reassurance',
                'description' => 'Briefly about the format of work and the first meeting.',
                'position' => 4,
                'posts' => [
                    [
                        'title' => 'Who I work with and how',
                        'description' => 'I work with adults (18+) in an individual format. Topics include anxiety, stress, burnout, relationships, self‑esteem, crises, and loss. The first meeting is a chance to get to know each other, talk about your request, and ask questions. The decision about continuing is always yours. If your request lies outside my competence, I will say so honestly and, if possible, recommend colleagues.',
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
