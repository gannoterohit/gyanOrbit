<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class TrustPagesSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            [
                'slug' => 'editorial-policy',
                'display_order' => 7,
                'title' => 'Editorial Policy',
                'seo_description' => 'Read GyanOrbit’s editorial standards covering originality, independence, research methodology, and reader-first publishing across English, Hindi, and Hinglish.',
                'content' => <<<'HTML'
<p>At <strong>GyanOrbit</strong>, our goal is to publish accurate, original, and genuinely useful articles for readers in India and around the world. Every guide we publish—whether in English, Hindi, or Hinglish—follows clear editorial standards designed to put readers first.</p>

<h2>1. Editorial Independence</h2>
<p>Our editorial decisions are made independently by our writers and editors. Advertisers, sponsors, and affiliate partners do not influence our topic selection, opinions, or conclusions.</p>

<h2>2. Original, People-First Content</h2>
<ul>
    <li>We create original explanations, practical guides, and step-by-step tutorials tailored to real reader questions.</li>
    <li>We never copy, scrape, or republish articles from other websites.</li>
    <li>We avoid clickbait headlines, misleading claims, and unnecessary keyword stuffing.</li>
</ul>

<h2>3. Review &amp; Quality Standards</h2>
<p>Before publication, articles are reviewed for clarity, structure, factual accuracy, grammar, and mobile readability. When author approval is enabled in our CMS, contributor submissions go through an editorial review workflow before going live.</p>

<h2>4. High-Impact Topics (Finance, Career &amp; Digital Safety)</h2>
<p>Content covering personal finance, banking, careers, or online safety is written for educational purposes only. We encourage readers to verify major financial or legal decisions with qualified professionals.</p>

<h2>5. Feedback &amp; Contact</h2>
<p>If you have questions about our editorial standards, please reach out via our <a href="contact-us">Contact Us</a> page.</p>
HTML,
            ],
            [
                'slug' => 'fact-checking-policy',
                'display_order' => 8,
                'title' => 'Fact-Checking Policy',
                'seo_description' => 'Learn how GyanOrbit verifies information, cites reliable sources, and reviews time-sensitive facts before and after publication.',
                'content' => <<<'HTML'
<p>Accuracy builds trust. GyanOrbit follows a structured verification process to ensure that statistics, guides, product details, and technical instructions are reliable at the time of publication.</p>

<h2>1. Primary &amp; Authoritative Sources</h2>
<p>Whenever we cite data, policies, or technical specifications, we prioritize official documentation, government portals, primary research, and reputable industry publications over unverified third-party posts.</p>

<h2>2. Verification Before Publishing</h2>
<ul>
    <li>Names, dates, figures, and links are checked against primary sources.</li>
    <li>Step-by-step digital and software guides are reviewed for current menu labels and workflows.</li>
    <li>Claims that cannot be reasonably verified are omitted or clearly framed as opinion/context.</li>
</ul>

<h2>3. Ongoing Updates</h2>
<p>Technology, apps, and digital rules change quickly. We periodically review older articles, update outdated screenshots or instructions, and display the latest updated date when meaningful revisions are made.</p>

<h2>4. Reporting an Inaccuracy</h2>
<p>Notice something outdated or inaccurate? Please let us know through our <a href="contact-us">Contact Us</a> page with the article URL and the specific detail you believe needs review.</p>
HTML,
            ],
            [
                'slug' => 'corrections-policy',
                'display_order' => 9,
                'title' => 'Corrections Policy',
                'seo_description' => 'How GyanOrbit handles factual errors, updates, and reader-reported corrections transparently and promptly.',
                'content' => <<<'HTML'
<p>GyanOrbit is committed to transparency and accountability. While we aim to get every fact right the first time, mistakes can happen—and when they do, we correct them promptly and clearly.</p>

<h2>1. Minor Edits</h2>
<p>Spelling mistakes, punctuation issues, formatting fixes, or broken links are updated directly without altering the meaning of the article.</p>

<h2>2. Factual Corrections</h2>
<p>If an article contains a meaningful factual error, our editorial team verifies the accurate information, updates the article promptly, and refreshes the article’s <em>Last Updated</em> date so readers know the content has been revised.</p>

<h2>3. How to Request a Correction</h2>
<p>To submit a correction request, visit our <a href="contact-us">Contact Us</a> page and choose the appropriate inquiry type. Please include:</p>
<ul>
    <li>The URL or title of the article.</li>
    <li>The sentence or claim in question.</li>
    <li>A reliable source or explanation supporting the correction.</li>
</ul>
<p>Our editorial team reviews all good-faith correction requests and responds when follow-up is needed.</p>
HTML,
            ],
            [
                'slug' => 'advertising-affiliate-disclosure',
                'display_order' => 10,
                'title' => 'Advertising & Affiliate Disclosure',
                'seo_description' => 'Transparency about display advertising, Google AdSense, sponsored content, and potential affiliate links on GyanOrbit.',
                'content' => <<<'HTML'
<p>To keep GyanOrbit free and accessible for all readers, we may support our publishing operations through display advertising and select affiliate partnerships. This page explains how those disclosures work.</p>

<h2>1. Display Advertising</h2>
<p>GyanOrbit may display advertisements served by third-party networks such as Google AdSense. These ads are clearly separated from editorial content, and advertising cookies are handled in accordance with our <a href="cookie-policy">Cookie Policy</a> and your consent preferences.</p>

<h2>2. Affiliate Links</h2>
<p>Some articles may include links to products, tools, or services through affiliate programs. If you click an affiliate link and make a purchase, GyanOrbit may earn a small commission at <strong>no extra cost to you</strong>.</p>

<h2>3. Sponsored Content</h2>
<p>If we ever publish sponsored or partnered content, it will be clearly labeled as <em>Sponsored</em> or <em>Paid Partnership</em>. We do not accept compensation in exchange for dishonest positive reviews.</p>

<h2>4. Reader Trust First</h2>
<p>Our recommendations are based on usefulness and relevance to our readers. For advertising or partnership inquiries, please reach out via our <a href="contact-us">Contact Us</a> page.</p>
HTML,
            ],
        ];

        foreach ($pages as $data) {
            $page = Page::query()->updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'status' => 'published',
                    'show_in_footer' => false,
                    'display_order' => $data['display_order'],
                ],
            );

            $page->translations()->updateOrCreate(
                ['locale' => 'en'],
                [
                    'title' => $data['title'],
                    'content' => $data['content'],
                    'seo_title' => $data['title'].' — GyanOrbit',
                    'seo_description' => $data['seo_description'],
                ],
            );
        }
    }
}
