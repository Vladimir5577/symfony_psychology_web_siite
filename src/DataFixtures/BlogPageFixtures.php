<?php

namespace App\DataFixtures;

use App\Entity\Block;
use App\Entity\Page;
use App\Entity\Post;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class BlogPageFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $page = new Page();
        $page->setTitle('Blog');
        $page->setSlug('blog');
        $page->setPosition(4);
        $page->setIsActive(true);
        $manager->persist($page);
        $this->addReference('page-blog', $page);

        $blocksConfig = [
            [
                'title' => 'Blog hero',
                'slug' => 'blog_hero',
                'description' => 'Hero block of the blog page.',
                'position' => 0,
                'posts' => [
                    [
                        'title' => 'Blog',
                        'description' => 'Articles about psychology, self‑development, and practical notes. Here I share thoughts about anxiety, stress, relationships, and ways to find support.',
                        'position' => 0,
                    ],
                ],
            ],
            [
                'title' => 'Blog intro',
                'slug' => 'blog_intro',
                'description' => 'Short introduction to the articles section.',
                'position' => 1,
                'posts' => [
                    [
                        'title' => 'What this section is about',
                        'description' => 'The blog contains educational materials: not a replacement for personal counselling, but a way to better understand topics that often come up in sessions. New articles appear as time allows.',
                        'position' => 0,
                    ],
                ],
            ],
            [
                'title' => 'Blog posts',
                'slug' => 'blog_posts',
                'description' => 'List of blog posts (title = article title, description = short summary, image = file name in uploads/images or null).',
                'position' => 2,
                'posts' => [
                    [
                        'title' => 'What is the first consultation and why it matters',
                        'description' => 'At the first meeting we get acquainted: you tell me about your request, I answer questions about how we will work. We look at what to expect and how further work is organised.',
                        'position' => 0,
                        'image' => null,
                    ],
                    [
                        'title' => 'Anxiety: when it is normal and when to seek help',
                        'description' => 'A brief look at how anxiety differs from fear, when it is within a normal range, and in which cases it makes sense to see a psychologist or psychiatrist.',
                        'position' => 1,
                        'image' => null,
                    ],
                    [
                        'title' => 'Confidentiality in therapy: what it means in practice',
                        'description' => 'What stays between you and your psychologist, what rare legal exceptions exist, and why confidentiality is the basis of trust in therapy.',
                        'position' => 2,
                        'image' => null,
                    ],
                    [
                        'title' => 'Stress and burnout: how to recognise them and what to do',
                        'description' => 'Signs of chronic stress and burnout, how they differ from ordinary fatigue, and practical steps for prevention and recovery.',
                        'position' => 3,
                        'image' => null,
                    ],
                    [
                        'title' => 'Working with boundaries in relationships',
                        'description' => 'Why it can be hard to say “no”, how to set boundaries without feeling guilty, and what to do when loved ones react painfully to them.',
                        'position' => 4,
                        'image' => null,
                    ],
                    [
                        'title' => 'Sleep and mental health',
                        'description' => 'How sleep is connected with anxiety and mood. Simple sleep hygiene rules and when sleep problems are a reason to seek professional help.',
                        'position' => 5,
                        'image' => null,
                    ],
                    [
                        'title' => 'How to choose a psychologist or therapist',
                        'description' => 'What to pay attention to when choosing a specialist: education, approach, the first meeting, and your sense of comfort in contact.',
                        'position' => 6,
                        'image' => null,
                    ],
                    [
                        'title' => 'Self‑criticism and the inner critic',
                        'description' => 'Where harsh self‑criticism comes from, how it differs from healthy reflection, and how to work with it in therapy.',
                        'position' => 7,
                        'image' => null,
                    ],
                    [
                        'title' => 'Procrastination: what lies behind it',
                        'description' => 'Procrastination is often linked to anxiety, fear of evaluation, or perfectionism. We explore possible reasons and ways of helping yourself.',
                        'position' => 8,
                        'image' => null,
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
