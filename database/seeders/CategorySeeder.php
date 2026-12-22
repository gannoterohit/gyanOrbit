<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'slug' => 'technology-ai',
                'display_order' => 1,
                'translations' => [
                    'en' => [
                        'name' => 'Technology & AI',
                        'slug' => 'technology-ai',
                        'description' => 'Guides, explainers, and updates on software, smartphones, and artificial intelligence.',
                    ],
                    'hi' => [
                        'name' => 'प्रौद्योगिकी और एआई',
                        'slug' => 'technology-ai-hi',
                        'description' => 'सॉफ्टवेयर, स्मार्टफोन और आर्टिफिशियल इंटेलिजेंस से जुड़ी उपयोगी जानकारी और गाइड।',
                    ],
                    'hi-Latn' => [
                        'name' => 'Technology aur AI',
                        'slug' => 'technology-aur-ai',
                        'description' => 'Software, smartphones aur AI se judi aasan guides aur updates.',
                    ],
                ],
            ],
            [
                'slug' => 'education-career',
                'display_order' => 2,
                'translations' => [
                    'en' => [
                        'name' => 'Education & Career',
                        'slug' => 'education-career',
                        'description' => 'Study tips, exams, scholarships, skills, and career planning advice.',
                    ],
                    'hi' => [
                        'name' => 'शिक्षा और करियर',
                        'slug' => 'education-career-hi',
                        'description' => 'पढ़ाई के टिप्स, परीक्षा, छात्रवृत्ति, स्किल्स और करियर से जुड़ी सलाह।',
                    ],
                    'hi-Latn' => [
                        'name' => 'Education aur Career',
                        'slug' => 'education-aur-career',
                        'description' => 'Padhai ke tips, exams, scholarships aur career planning ki jankari.',
                    ],
                ],
            ],
            [
                'slug' => 'finance-banking',
                'display_order' => 3,
                'translations' => [
                    'en' => [
                        'name' => 'Finance & Banking',
                        'slug' => 'finance-banking',
                        'description' => 'Personal finance basics, banking guides, saving habits, and tax explainers.',
                    ],
                    'hi' => [
                        'name' => 'वित्त और बैंकिंग',
                        'slug' => 'finance-banking-hi',
                        'description' => 'पर्सनल फाइनेंस, बैंकिंग गाइड, बचत और टैक्स से जुड़ी आसान जानकारी।',
                    ],
                    'hi-Latn' => [
                        'name' => 'Finance aur Banking',
                        'slug' => 'finance-aur-banking',
                        'description' => 'Personal finance, banking rules, bachat aur tax ki aasan guides.',
                    ],
                ],
            ],
            [
                'slug' => 'internet-digital-guides',
                'display_order' => 4,
                'translations' => [
                    'en' => [
                        'name' => 'Internet & Digital Guides',
                        'slug' => 'internet-digital-guides',
                        'description' => 'Step-by-step online tutorials, cybersecurity tips, and digital tools.',
                    ],
                    'hi' => [
                        'name' => 'इंटरनेट और डिजिटल गाइड',
                        'slug' => 'internet-digital-guides-hi',
                        'description' => 'ऑनलाइन ट्यूटोरियल, साइबर सुरक्षा टिप्स और डिजिटल टूल्स की जानकारी।',
                    ],
                    'hi-Latn' => [
                        'name' => 'Internet aur Digital Guides',
                        'slug' => 'internet-aur-digital-guides',
                        'description' => 'Online tutorials, cyber safety tips aur digital tools ki step-by-step guide.',
                    ],
                ],
            ],
            [
                'slug' => 'lifestyle-general-knowledge',
                'display_order' => 5,
                'translations' => [
                    'en' => [
                        'name' => 'Lifestyle & General Knowledge',
                        'slug' => 'lifestyle-general-knowledge',
                        'description' => 'Everyday productivity, wellness habits, facts, and general knowledge.',
                    ],
                    'hi' => [
                        'name' => 'लाइफस्टाइल और सामान्य ज्ञान',
                        'slug' => 'lifestyle-general-knowledge-hi',
                        'description' => 'दैनिक आदतें, उत्पादकता, रोचक तथ्य और सामान्य ज्ञान के लेख।',
                    ],
                    'hi-Latn' => [
                        'name' => 'Lifestyle aur General Knowledge',
                        'slug' => 'lifestyle-aur-general-knowledge',
                        'description' => 'Daily habits, productivity, rochak facts aur general knowledge ke articles.',
                    ],
                ],
            ],
        ];

        foreach ($categories as $data) {
            $category = Category::query()->updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'status' => 'active',
                    'display_order' => $data['display_order'],
                ],
            );

            foreach ($data['translations'] as $locale => $translation) {
                $category->translations()->updateOrCreate(
                    ['locale' => $locale],
                    [
                        'name' => $translation['name'],
                        'slug' => $translation['slug'],
                        'description' => $translation['description'],
                        'seo_title' => $translation['name'].' — GyanOrbit',
                        'seo_description' => $translation['description'],
                    ],
                );
            }
        }
    }
}
