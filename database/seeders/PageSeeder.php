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
                'content' => <<<'HTML'
<p>At <strong>GyanOrbit</strong>, we respect your privacy and are committed to protecting the personal information you share with us. This Privacy Policy explains what information we collect, why we collect it, how we use it, and how you can manage or delete your data.</p>

<h2>1. Information We Collect</h2>
<ul>
    <li><strong>Contact Form Submissions:</strong> Name, email address, inquiry type, subject, and message when you contact us.</li>
    <li><strong>Newsletter Subscriptions:</strong> Your email address when you voluntarily subscribe to updates.</li>
    <li><strong>Comments:</strong> Name, email address (kept private and never displayed publicly), and comment text when you post on an article.</li>
    <li><strong>Anonymous Cookie &amp; Consent Preferences:</strong> An anonymous visitor ID, selected cookie categories, timestamp, and policy version to honor your choices.</li>
    <li><strong>Basic Technical Data:</strong> With your consent where required, standard analytics metrics such as page views and device/browser type via Google Analytics 4.</li>
</ul>

<h2>2. How We Use Your Information</h2>
<ul>
    <li>To respond to inquiries, feedback, and correction requests.</li>
    <li>To send newsletter updates only when you have subscribed.</li>
    <li>To moderate comments and prevent spam or abuse.</li>
    <li>To remember your language and cookie consent preferences.</li>
    <li>To improve our articles, performance, and reader experience.</li>
</ul>
<p>We <strong>never sell or rent</strong> your personal information to third parties.</p>

<h2>3. Cookies &amp; Third-Party Services</h2>
<p>Optional analytics (Google Analytics 4) and advertising (Google AdSense) scripts respect your consent preferences through Google Consent Mode v2. You can view every registered cookie and change or withdraw your consent anytime via our <a href="cookie-policy">Cookie Policy</a> or the <strong>Cookie Settings</strong> link in the footer.</p>

<h2>4. Newsletter Consent &amp; Unsubscribing</h2>
<p>Subscribing to our newsletter is completely voluntary. You can unsubscribe at any time using the unsubscribe link included in our emails or by contacting us directly.</p>

<h2>5. Data Retention</h2>
<p>We retain personal data only as long as necessary for the purpose it was collected (for example, while your newsletter subscription remains active or while a contact inquiry is being resolved), or as required by applicable law. Anonymous cookie consent logs expire automatically based on the configured retention window.</p>

<h2>6. Your Rights &amp; Data Deletion Requests</h2>
<p>You may request access to, correction of, or deletion of personal information you have submitted to GyanOrbit (such as a contact message, comment, or newsletter subscription). To make a request, please reach out via our <a href="contact-us">Contact Us</a> page and select the relevant inquiry type. Please include the email address associated with your submission so we can locate and process your request promptly.</p>

<h2>7. Updates to This Policy</h2>
<p>We may update this Privacy Policy from time to time to reflect changes in our practices or legal requirements. Any updates will be published on this page.</p>
HTML,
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
