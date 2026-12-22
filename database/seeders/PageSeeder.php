<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            [
                'slug' => 'about-us',
                'display_order' => 1,
                'title' => 'About Us',
                'content' => "GyanOrbit is a modern knowledge-sharing platform created for readers in India and around the world.\n\nOur mission is to publish clear, practical, and well-researched articles across Technology & AI, Education & Career, Finance & Banking, Internet & Digital Guides, and Lifestyle & General Knowledge.\n\nContent is available in English, Hindi, and Hinglish so knowledge stays accessible to everyone.",
            ],
            [
                'slug' => 'contact-us',
                'display_order' => 2,
                'title' => 'Contact Us',
                'content' => "We welcome feedback, content corrections, business inquiries, and guest post proposals.\n\nYou can reach the GyanOrbit editorial team using our official contact channels. A direct inquiry form will be available shortly in Phase 6.",
            ],
            [
                'slug' => 'privacy-policy',
                'display_order' => 3,
                'title' => 'Privacy Policy',
                'content' => "At GyanOrbit, we respect your privacy. We only collect information that you voluntarily provide (such as newsletter emails or contact messages) and standard anonymous usage metrics.\n\nWe do not sell your personal information to third parties. Future advertising partners such as Google AdSense may use cookies to serve relevant ads in accordance with their policies.",
            ],
            [
                'slug' => 'terms-and-conditions',
                'display_order' => 4,
                'title' => 'Terms & Conditions',
                'content' => "By accessing GyanOrbit, you agree to use our content for lawful, informational purposes only.\n\nAll articles are published in good faith for general knowledge. While we strive for accuracy, readers should verify important financial, legal, or career decisions with qualified professionals.",
            ],
            [
                'slug' => 'disclaimer',
                'display_order' => 5,
                'title' => 'Disclaimer',
                'content' => "The information published on GyanOrbit is for general educational and informational purposes only.\n\nWe make no warranties regarding completeness, reliability, or accuracy. Any action you take upon the information found on this website is strictly at your own risk.",
            ],
            [
                'slug' => 'cookie-policy',
                'display_order' => 6,
                'title' => 'Cookie Policy',
                'content' => "GyanOrbit uses essential cookies to remember preferences such as your selected language and session state.\n\nYou can disable cookies at any time through your browser settings, though some features may not work as expected.",
            ],
        ];

        foreach ($pages as $data) {
            $page = Page::query()->updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'status' => 'published',
                    'show_in_footer' => true,
                    'display_order' => $data['display_order'],
                ],
            );

            $page->translations()->updateOrCreate(
                ['locale' => 'en'],
                [
                    'title' => $data['title'],
                    'content' => $data['content'],
                    'seo_title' => $data['title'].' — GyanOrbit',
                    'seo_description' => str($data['content'])->limit(150, '...')->toString(),
                ],
            );
        }
    }
}
