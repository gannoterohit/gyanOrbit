<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Media;
use App\Models\Post;
use App\Models\PostTranslation;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class SampleBlogSeeder extends Seeder
{
    public function run(): void
    {
        $author = User::query()->orderBy('id')->first();

        if (! $author) {
            $this->command?->warn('No users found. Run AdminUserSeeder before SampleBlogSeeder.');

            return;
        }

        $tagDefinitions = [
            'ai-tools' => ['en' => 'AI Tools', 'hi' => 'एआई टूल्स', 'hi-Latn' => 'AI Tools'],
            'career-growth' => ['en' => 'Career Growth', 'hi' => 'करियर ग्रोथ', 'hi-Latn' => 'Career Growth'],
            'personal-finance' => ['en' => 'Personal Finance', 'hi' => 'पर्सनल फाइनेंस', 'hi-Latn' => 'Personal Finance'],
            'cyber-safety' => ['en' => 'Cyber Safety', 'hi' => 'साइबर सुरक्षा', 'hi-Latn' => 'Cyber Safety'],
            'productivity' => ['en' => 'Productivity', 'hi' => 'उत्पादकता', 'hi-Latn' => 'Productivity'],
        ];

        $tags = collect($tagDefinitions)->mapWithKeys(function (array $names, string $slug) {
            $tag = Tag::query()->firstOrCreate(['slug' => $slug]);
            foreach ($names as $locale => $name) {
                $tag->translations()->updateOrCreate(
                    ['locale' => $locale],
                    ['name' => $name, 'slug' => $slug.($locale === 'en' ? '' : '-'.strtolower($locale))],
                );
            }

            return [$slug => $tag];
        });

        $articles = [
            [
                'category_slug' => 'technology-ai',
                'image' => 'technology-ai.jpg',
                'tag_slugs' => ['ai-tools', 'productivity'],
                'is_featured' => true,
                'is_editors_pick' => true,
                'views_count' => 1240,
                'translations' => [
                    'en' => [
                        'title' => 'How Artificial Intelligence Is Changing Daily Work in 2026',
                        'slug' => 'how-ai-is-changing-daily-work-2026',
                        'excerpt' => 'A practical overview of how students, freelancers, and small businesses are saving hours every week using AI tools safely.',
                        'alt' => 'Abstract artificial intelligence digital brain illustration',
                        'keywords' => 'artificial intelligence, AI tools 2026, productivity, AI guide',
                        'content' => '<p>Artificial Intelligence is no longer limited to big tech companies. Today, students, bloggers, accountants, and small business owners use AI every day to save time and focus on meaningful work.</p><h2>1. Faster Writing and Research</h2><p>AI assistants help outline articles, summarize long PDFs, and translate ideas clearly across languages.</p><ul><li>Draft structured emails in seconds</li><li>Summarize meeting notes cleanly</li><li>Brainstorm practical project ideas</li></ul><blockquote>Always review AI-generated facts before publishing or sharing them professionally.</blockquote><h2>2. Smarter Learning for Students</h2><p>Instead of memorizing blindly, learners now ask step-by-step explanations and practice quizzes tailored to their level.</p><h2>Final Thought</h2><p>Use AI as a helpful assistant—not a replacement for critical thinking and original judgment.</p>',
                    ],
                    'hi' => [
                        'title' => '2026 में आर्टिफिशियल इंटेलिजेंस रोज़मर्रा के काम को कैसे बदल रहा है',
                        'slug' => 'ai-rojmara-kaam-ko-kaise-badal-raha-hai',
                        'excerpt' => 'छात्र, फ्रीलांसर और छोटे व्यवसाय एआई टूल्स का सुरक्षित उपयोग करके हर हफ्ते कई घंटे कैसे बचा रहे हैं।',
                        'alt' => 'आर्टिफिशियल इंटेलिजेंस का डिजिटल चित्रण',
                        'keywords' => 'आर्टिफिशियल इंटेलिजेंस, एआई टूल्स, प्रोडक्टिविटी, हिंदी गाइड',
                        'content' => '<p>आर्टिफिशियल इंटेलिजेंस अब सिर्फ बड़ी टेक कंपनियों तक सीमित नहीं है। आज छात्र, ब्लॉगर और छोटे व्यवसायी रोज़मर्रा के काम आसान बनाने के लिए एआई का उपयोग कर रहे हैं।</p><h2>1. तेज़ लेखन और रिसर्च</h2><p>एआई असिस्टेंट लंबे दस्तावेज़ों का सार बनाने, ईमेल लिखने और नए विचार खोजने में मदद करते हैं।</p><ul><li>कुछ सेकंड में ईमेल का ड्राफ्ट तैयार करें</li><li>मीटिंग नोट्स का सार बनाएं</li><li>नए प्रोजेक्ट के आइडिया सोचें</li></ul><blockquote>किसी भी एआई जानकारी को पब्लिश करने से पहले हमेशा खुद जाँचें।</blockquote><h2>निष्कर्ष</h2><p>एआई को एक सहायक के रूप में उपयोग करें, अपनी सोच और अनुभव का विकल्प नहीं।</p>',
                    ],
                    'hi-Latn' => [
                        'title' => '2026 Mein AI Rozmarra Ke Kaam Ko Kaise Badal Raha Hai',
                        'slug' => 'ai-rozmarra-kaam-ko-kaise-badal-raha-hai-hinglish',
                        'excerpt' => 'Students, freelancers aur small businesses AI tools se har hafte kai ghante kaise bacha rahe hain.',
                        'alt' => 'Artificial intelligence digital illustration',
                        'keywords' => 'AI tools, hinglish tech guide, artificial intelligence, productivity',
                        'content' => '<p>Artificial Intelligence ab sirf badi companies tak limited nahi hai. Aaj students, bloggers aur business owners apna kaam fast karne ke liye AI use kar rahe hain.</p><h2>1. Fast Writing aur Research</h2><p>AI tools se aap lambi PDFs summarize kar sakte ho, emails draft kar sakte ho aur ideas jaldi organize kar sakte ho.</p><ul><li>Emails seconds mein draft karein</li><li>Meeting notes ka clean summary banayein</li><li>Naye project ideas brainstorm karein</li></ul><blockquote>AI se mile facts ko publish karne se pehle hamesha cross-check zaroor karein.</blockquote><h2>Conclusion</h2><p>AI ko smart assistant ki tarah use karein — apne judgment ka replacement nahi.</p>',
                    ],
                ],
            ],
            [
                'category_slug' => 'education-career',
                'image' => 'education-career.jpg',
                'tag_slugs' => ['career-growth', 'productivity'],
                'is_featured' => true,
                'is_editors_pick' => false,
                'views_count' => 980,
                'translations' => [
                    'en' => [
                        'title' => '7 High-Demand Digital Skills to Build a Strong Career',
                        'slug' => '7-high-demand-digital-skills-strong-career',
                        'excerpt' => 'Practical digital skills you can learn online to improve job opportunities, freelancing income, and long-term career growth.',
                        'alt' => 'Students collaborating with laptops for career learning',
                        'keywords' => 'digital skills, career growth, online learning, jobs 2026',
                        'content' => '<p>Building a strong career today depends less on memorizing theory and more on applying practical skills to real problems.</p><h2>Top Skills Worth Learning</h2><ol><li><strong>Data Literacy:</strong> Working confidently with spreadsheets and dashboards.</li><li><strong>Content Writing &amp; SEO:</strong> Explaining ideas clearly so search engines and readers love them.</li><li><strong>Web Fundamentals:</strong> Understanding HTML, CSS, and modern web tools.</li><li><strong>AI Workflow Design:</strong> Automating repetitive work responsibly.</li></ol><blockquote>Pick one skill, practice it for 60 minutes daily, and build real sample projects.</blockquote><h2>How to Start Today</h2><p>Consistency beats intensity. Document what you learn in a small portfolio and keep improving week by week.</p>',
                    ],
                    'hi' => [
                        'title' => 'मज़बूत करियर बनाने के लिए 7 ज़रूरी डिजिटल स्किल्स',
                        'slug' => 'majboot-career-ke-liye-7-digital-skills',
                        'excerpt' => 'वे डिजिटल स्किल्स जिन्हें ऑनलाइन सीखकर आप नौकरी और फ्रीलांसिंग में बेहतर अवसर पा सकते हैं।',
                        'alt' => 'लैपटॉप पर साथ पढ़ाई करते छात्र',
                        'keywords' => 'डिजिटल स्किल्स, करियर गाइड, ऑनलाइन लर्निंग, रोजगार',
                        'content' => '<p>आज मज़बूत करियर बनाने के लिए किताबी ज्ञान से ज़्यादा प्रैक्टिकल स्किल्स मायने रखती हैं।</p><h2>ज़रूरी स्किल्स</h2><ol><li><strong>डेटा समझ:</strong> स्प्रेडशीट और रिपोर्ट्स के साथ आत्मविश्वास से काम करना।</li><li><strong>कंटेंट राइटिंग और SEO:</strong> आसान भाषा में उपयोगी जानकारी लिखना।</li><li><strong>वेब बेसिक्स:</strong> HTML, CSS और आधुनिक ऑनलाइन टूल्स की समझ।</li></ol><blockquote>एक स्किल चुनें और रोज़ 60 मिनट अभ्यास करके छोटे प्रोजेक्ट बनाएं।</blockquote>',
                    ],
                    'hi-Latn' => [
                        'title' => 'Strong Career Ke Liye 7 Zaroori Digital Skills',
                        'slug' => 'strong-career-ke-liye-7-digital-skills',
                        'excerpt' => 'Woh practical digital skills jinhe online seekh kar aap jobs aur freelancing mein aage badh sakte ho.',
                        'alt' => 'Students learning digital skills on laptops',
                        'keywords' => 'digital skills, career tips hinglish, online learning',
                        'content' => '<p>Aaj strong career banane ke liye sirf degree nahi, balki practical skills sabse zyada matter karti hain.</p><h2>Best Skills to Start</h2><ol><li><strong>Data &amp; Spreadsheets:</strong> Excel/Google Sheets se reports banana.</li><li><strong>Content &amp; SEO:</strong> Useful articles likhna jo Google par rank karein.</li><li><strong>Web Basics:</strong> HTML, CSS aur modern websites kaise kaam karti hain.</li></ol><blockquote>Roz sirf 1 ghanta practice karein aur real sample projects banate jayein.</blockquote>',
                    ],
                ],
            ],
            [
                'category_slug' => 'finance-banking',
                'image' => 'finance-banking.jpg',
                'tag_slugs' => ['personal-finance'],
                'is_featured' => true,
                'is_editors_pick' => true,
                'views_count' => 1520,
                'translations' => [
                    'en' => [
                        'title' => 'Beginner Guide to Building an Emergency Fund Step by Step',
                        'slug' => 'beginner-guide-building-emergency-fund',
                        'excerpt' => 'Learn why an emergency fund protects your peace of mind and how to build 3 to 6 months of expenses comfortably.',
                        'alt' => 'Personal finance budgeting calculator and notebook',
                        'keywords' => 'emergency fund, personal finance, saving tips, banking guide',
                        'content' => '<p>An emergency fund is money set aside purely for unexpected life events—medical bills, urgent repairs, or sudden job changes.</p><h2>How Much Should You Save?</h2><p>Most financial planners suggest starting with a goal of <strong>1 month of essential expenses</strong>, then gradually growing it to <strong>3 to 6 months</strong>.</p><ul><li>Keep it in a separate, easily accessible savings account</li><li>Automate a small transfer right after payday</li><li>Avoid dipping into it for non-urgent shopping</li></ul><blockquote>Financial security starts with a simple cushion, not a huge salary.</blockquote>',
                    ],
                    'hi' => [
                        'title' => 'इमरजेंसी फंड कैसे बनाएं: शुरुआती लोगों के लिए आसान गाइड',
                        'slug' => 'emergency-fund-kaise-banayein-guide',
                        'excerpt' => 'जानें इमरजेंसी फंड क्यों ज़रूरी है और 3 से 6 महीने के खर्च की बचत धीरे-धीरे कैसे तैयार करें।',
                        'alt' => 'पर्सनल फाइनेंस और बजटिंग की नोटबुक व कैलकुलेटर',
                        'keywords' => 'इमरजेंसी फंड, बचत टिप्स, पर्सनल फाइनेंस, बैंकिंग',
                        'content' => '<p>इमरजेंसी फंड वह सुरक्षित पैसा है जो अचानक आई ज़रूरत जैसे मेडिकल खर्च या नौकरी बदलने के समय काम आता है।</p><h2>कितनी बचत करनी चाहिए?</h2><p>शुरुआत में कम से कम <strong>1 महीने के ज़रूरी खर्च</strong> का लक्ष्य रखें और धीरे-धीरे इसे <strong>3 से 6 महीने</strong> तक बढ़ाएं।</p><ul><li>इसे अलग सेविंग अकाउंट में रखें</li><li>सैलरी आते ही एक छोटा अमाउंट ट्रांसफर करें</li></ul>',
                    ],
                    'hi-Latn' => [
                        'title' => 'Emergency Fund Kaise Banayein: Beginners Ke Liye Guide',
                        'slug' => 'emergency-fund-kaise-banayein-hinglish',
                        'excerpt' => 'Janiye emergency fund kyun zaroori hai aur 3 se 6 mahine ke kharch ki bachat kaise banayein.',
                        'alt' => 'Personal finance budgeting calculator and notes',
                        'keywords' => 'emergency fund hinglish, bachat tips, personal finance india',
                        'content' => '<p>Emergency fund woh paisa hota hai jo achanak aayi zaroorat—jaise medical emergency ya job change—mein aapki madad karta hai.</p><h2>Kitna Save Karein?</h2><p>Pehle <strong>1 mahine ke zaroori kharch</strong> ka target rakhein, phir dheere-dheere <strong>3 se 6 mahine</strong> tak badhayein.</p><ul><li>Alag savings account mein rakhein</li><li>Salary aate hi auto-transfer set karein</li></ul>',
                    ],
                ],
            ],
            [
                'category_slug' => 'internet-digital-guides',
                'image' => 'internet-digital-guides.jpg',
                'tag_slugs' => ['cyber-safety', 'ai-tools'],
                'is_featured' => false,
                'is_editors_pick' => true,
                'views_count' => 860,
                'translations' => [
                    'en' => [
                        'title' => 'Essential Online Safety Checklist to Protect Your Accounts',
                        'slug' => 'essential-online-safety-checklist',
                        'excerpt' => 'Simple security habits—strong passwords, two-factor authentication, and spotting phishing links—that keep your digital life safe.',
                        'alt' => 'Cyber security digital protection concept on laptop screen',
                        'keywords' => 'online safety, cyber security, two factor authentication, phishing',
                        'content' => '<p>Most online account hacks happen because of simple mistakes like reused passwords or clicking fake links. A few basic habits block nearly all common threats.</p><h2>4 Must-Follow Habits</h2><ul><li><strong>Use a Password Manager:</strong> Create a unique password for every important site.</li><li><strong>Enable 2FA:</strong> Turn on Two-Factor Authentication for email, banking, and social accounts.</li><li><strong>Verify Links First:</strong> Never share OTPs or enter passwords from unexpected SMS links.</li><li><strong>Keep Devices Updated:</strong> Security patches close vulnerabilities automatically.</li></ul>',
                    ],
                    'hi' => [
                        'title' => 'अपने ऑनलाइन अकाउंट सुरक्षित रखने की ज़रूरी चेकलिस्ट',
                        'slug' => 'online-account-suraksha-checklist',
                        'excerpt' => 'मज़बूत पासवर्ड, 2FA और फर्जी लिंक पहचानने जैसे आसान सुरक्षा उपाय जो आपके डिजिटल जीवन को सुरक्षित रखते हैं।',
                        'alt' => 'साइबर सुरक्षा और ऑनलाइन अकाउंट प्रोटेक्शन',
                        'keywords' => 'ऑनलाइन सुरक्षा, साइबर सुरक्षा, पासवर्ड, 2FA गाइड',
                        'content' => '<p>अधिकांश ऑनलाइन अकाउंट हैक आसान गलतियों जैसे एक ही पासवर्ड का बार-बार उपयोग करने से होते हैं।</p><h2>4 ज़रूरी आदतें</h2><ul><li>हर अकाउंट के लिए अलग और मज़बूत पासवर्ड रखें</li><li>ईमेल और बैंकिंग पर 2FA चालू करें</li><li>किसी भी अनजान SMS या कॉल पर OTP कभी शेयर न करें</li><li>फोन और कंप्यूटर को हमेशा अपडेट रखें</li></ul>',
                    ],
                    'hi-Latn' => [
                        'title' => 'Apne Online Accounts Safe Rakhne Ki Zaroori Checklist',
                        'slug' => 'online-accounts-safe-rakhne-ki-checklist',
                        'excerpt' => 'Strong passwords, 2FA aur fake links pehchanne ke simple habits jo aapke accounts safe rakhte hain.',
                        'alt' => 'Cyber safety checklist on digital screen',
                        'keywords' => 'online safety hinglish, cyber security tips, OTP safety',
                        'content' => '<p>Zyadatar online hacks simple mistakes—jaise same password har jagah use karna—ki wajah se hote hain.</p><h2>4 Must-Follow Rules</h2><ul><li>Har website ke liye alag strong password rakhein</li><li>Email aur bank accounts par 2FA on karein</li><li>Unknown links par password ya OTP kabhi na dalein</li><li>Apna phone aur browser updated rakhein</li></ul>',
                    ],
                ],
            ],
            [
                'category_slug' => 'lifestyle-general-knowledge',
                'image' => 'lifestyle-general-knowledge.jpg',
                'tag_slugs' => ['productivity'],
                'is_featured' => false,
                'is_editors_pick' => false,
                'views_count' => 740,
                'translations' => [
                    'en' => [
                        'title' => 'A Simple Morning Routine for Better Focus All Day',
                        'slug' => 'simple-morning-routine-better-focus',
                        'excerpt' => 'You do not need a 5 AM miracle routine—just three realistic morning habits that reduce stress and boost clarity.',
                        'alt' => 'Calm morning workspace with coffee, notebook, and laptop',
                        'keywords' => 'morning routine, productivity habits, focus, lifestyle tips',
                        'content' => '<p>A good morning routine is not about waking up painfully early. It is about starting your day intentionally instead of immediately reacting to notifications.</p><h2>Three Realistic Habits</h2><ol><li><strong>Hydrate Before Scrolling:</strong> Drink a glass of water before opening social apps.</li><li><strong>Pick One Top Priority:</strong> Write down the single task that matters most today.</li><li><strong>Start With 25 Minutes of Focus:</strong> Finish one meaningful block before checking messages.</li></ol><blockquote>Small, repeatable habits beat ambitious routines you abandon after three days.</blockquote>',
                    ],
                    'hi' => [
                        'title' => 'दिन भर बेहतर फोकस के लिए एक आसान मॉर्निंग रूटीन',
                        'slug' => 'behtar-focus-ke-liye-morning-routine',
                        'excerpt' => 'सिर्फ तीन आसान सुबह की आदतें जो तनाव कम करके पूरे दिन आपका ध्यान और ऊर्जा बढ़ाती हैं।',
                        'alt' => 'सुबह की शांत वर्कस्पेस कॉफी और नोटबुक के साथ',
                        'keywords' => 'मॉर्निंग रूटीन, फोकस टिप्स, लाइफस्टाइल, आदतें',
                        'content' => '<p>अच्छे मॉर्निंग रूटीन का मतलब ज़बरदस्ती सुबह 5 बजे उठना नहीं है, बल्कि दिन की शुरुआत शांत और स्पष्ट सोच के साथ करना है।</p><h2>तीन आसान आदतें</h2><ol><li>फोन देखने से पहले एक गिलास पानी पिएं</li><li>आज का सबसे ज़रूरी एक काम लिखें</li><li>मैसेज चेक करने से पहले 25 मिनट फोकस के साथ काम करें</li></ol>',
                    ],
                    'hi-Latn' => [
                        'title' => 'Din Bhar Better Focus Ke Liye Simple Morning Routine',
                        'slug' => 'simple-morning-routine-hinglish',
                        'excerpt' => 'Sirf 3 practical subah ki aadatein jo stress kam karke aapka focus aur energy badhati hain.',
                        'alt' => 'Calm morning desk with coffee and notebook',
                        'keywords' => 'morning routine hinglish, focus tips, productivity habits',
                        'content' => '<p>Achha morning routine matlab zabardasti 5 AM uthna nahi hota — bas din ki shuruaat bina stress aur notifications ke karna hai.</p><h2>3 Simple Habits</h2><ol><li>Phone scroll karne se pehle paani piyein</li><li>Aaj ka ek sabse important task likh lein</li><li>Messages se pehle 25 minutes focus block complete karein</li></ol>',
                    ],
                ],
            ],
            [
                'category_slug' => 'technology-ai',
                'image' => 'technology-ai-2.jpg',
                'tag_slugs' => ['ai-tools', 'cyber-safety'],
                'is_featured' => false,
                'is_editors_pick' => false,
                'views_count' => 1120,
                'translations' => [
                    'en' => [
                        'title' => 'Best Free AI Productivity Tools for Students and Creators',
                        'slug' => 'best-free-ai-productivity-tools-students-creators',
                        'excerpt' => 'A curated list of genuinely free AI tools that help you take better notes, summarize research, and plan projects faster.',
                        'alt' => 'Modern circuit board representing digital technology tools',
                        'keywords' => 'free AI tools, student productivity, creator tools, AI apps',
                        'content' => '<p>You do not need expensive monthly subscriptions to benefit from modern AI. Several reliable free tiers already cover everyday writing, research, and study workflows.</p><h2>Where Free Tools Shine</h2><ul><li><strong>Study Summaries:</strong> Turn long chapters into clear revision bullets.</li><li><strong>Idea Organization:</strong> Map out blog outlines, scripts, and presentations quickly.</li><li><strong>Language Clarity:</strong> Fix grammar and simplify complex sentences.</li></ul><blockquote>Stick to 2 or 3 tools you actually use every week instead of collecting twenty apps.</blockquote>',
                    ],
                    'hi' => [
                        'title' => 'छात्रों और क्रिएटर्स के लिए बेहतरीन फ्री एआई प्रोडक्टिविटी टूल्स',
                        'slug' => 'best-free-ai-tools-students-creators-hi',
                        'excerpt' => 'उपयोगी फ्री एआई टूल्स की सूची जो नोट्स बनाने, रिसर्च समझने और प्रोजेक्ट प्लान करने में समय बचाते हैं।',
                        'alt' => 'तकनीकी सर्किट बोर्ड का नज़दीकी दृश्य',
                        'keywords' => 'फ्री एआई टूल्स, छात्र गाइड, प्रोडक्टिविटी, हिंदी टेक',
                        'content' => '<p>आधुनिक एआई का फायदा उठाने के लिए महंगे सब्सक्रिप्शन की ज़रूरत नहीं है। कई भरोसेमंद फ्री टूल्स पढ़ाई और लेखन के रोज़ के काम आसानी से कर देते हैं।</p><ul><li>लंबे अध्यायों का सार बनाना</li><li>प्रेजेंटेशन और आर्टिकल की आउटलाइन तैयार करना</li><li>भाषा और व्याकरण को साफ व सरल करना</li></ul>',
                    ],
                    'hi-Latn' => [
                        'title' => 'Students aur Creators Ke Liye Best Free AI Productivity Tools',
                        'slug' => 'best-free-ai-tools-students-creators-hinglish',
                        'excerpt' => 'Useful free AI tools jo notes banane, research samajhne aur projects plan karne mein aapka time bachate hain.',
                        'alt' => 'Modern technology circuit board close-up',
                        'keywords' => 'free AI tools hinglish, student productivity, creator apps',
                        'content' => '<p>AI ka fayda lene ke liye mehenge subscriptions ki zaroorat nahi hai. Kayi free plans writing, research aur study ke kaam easily handle kar lete hain.</p><ul><li>Long chapters ko bullet points mein summarize karein</li><li>Blog outlines aur scripts jaldi banayein</li><li>Grammar aur readability improve karein</li></ul>',
                    ],
                ],
            ],
            [
                'category_slug' => 'education-career',
                'image' => 'education-career-2.jpg',
                'tag_slugs' => ['career-growth'],
                'is_featured' => false,
                'is_editors_pick' => false,
                'views_count' => 1340,
                'translations' => [
                    'en' => [
                        'title' => 'How to Write a Clean, Interview-Ready Resume (With Checklist)',
                        'slug' => 'how-to-write-clean-interview-ready-resume',
                        'excerpt' => 'Recruiters spend only seconds scanning a resume. Use this simple structure to highlight skills, projects, and measurable results.',
                        'alt' => 'Desk setup showing resume planning documents and laptop',
                        'keywords' => 'resume tips, job interview, career guide, CV format',
                        'content' => '<p>A strong resume is easy to scan, free of clutter, and tailored to the job you are applying for. Fancy graphics often hurt readability and applicant tracking systems (ATS).</p><h2>Essential Resume Checklist</h2><ol><li>Keep it to <strong>1 page</strong> if you have under 5 years of experience</li><li>Start bullet points with action verbs and measurable outcomes</li><li>Highlight real projects, internships, or certifications</li><li>Proofread carefully for spelling and contact details</li></ol>',
                    ],
                    'hi' => [
                        'title' => 'इंटरव्यू के लिए एक साफ और प्रोफेशनल रिज़्यूमे कैसे बनाएं',
                        'slug' => 'professional-resume-kaise-banayein-hi',
                        'excerpt' => 'रिक्रूटर रिज़्यूमे देखने में सिर्फ कुछ सेकंड लेते हैं। इस आसान चेकलिस्ट से अपनी स्किल्स और प्रोजेक्ट सही तरह दिखाएं।',
                        'alt' => 'लैपटॉप और डॉक्यूमेंट्स के साथ करियर प्लानिंग डेस्क',
                        'keywords' => 'रिज़्यूमे कैसे बनाएं, जॉब इंटरव्यू, करियर टिप्स',
                        'content' => '<p>अच्छा रिज़्यूमे साफ-सुथरा, संक्षिप्त और नौकरी की ज़रूरत के अनुसार होता है। बहुत ज़्यादा डिज़ाइन कई बार पढ़ने में मुश्किल पैदा करता है।</p><ol><li>5 साल से कम अनुभव हो तो रिज़्यूमे <strong>1 पेज</strong> का रखें</li><li>अपनी स्किल्स और असली प्रोजेक्ट साफ लिखें</li><li>ईमेल और फोन नंबर दोबारा ज़रूर जांचें</li></ol>',
                    ],
                    'hi-Latn' => [
                        'title' => 'Interview Ke Liye Clean aur Professional Resume Kaise Banayein',
                        'slug' => 'professional-resume-kaise-banayein-hinglish',
                        'excerpt' => 'Recruiters resume dekhne mein sirf kuch seconds lete hain. Is simple checklist se apni skills aur projects highlight karein.',
                        'alt' => 'Laptop and resume planning documents on desk',
                        'keywords' => 'resume tips hinglish, job interview, career guide india',
                        'content' => '<p>Strong resume clean, readable aur job role ke hisaab se tailored hota hai. Zyada graphics ATS software mein problem kar sakte hain.</p><ol><li>Fresher ho to resume <strong>1 page</strong> ka hi rakhein</li><li>Action verbs aur real projects add karein</li><li>Spelling aur phone number dubara verify karein</li></ol>',
                    ],
                ],
            ],
            [
                'category_slug' => 'finance-banking',
                'image' => 'finance-banking-2.jpg',
                'tag_slugs' => ['personal-finance'],
                'is_featured' => false,
                'is_editors_pick' => false,
                'views_count' => 1680,
                'translations' => [
                    'en' => [
                        'title' => 'The 50/30/20 Budget Rule Explained Simply for Everyday Earners',
                        'slug' => '50-30-20-budget-rule-explained-simply',
                        'excerpt' => 'Manage your monthly income without complicated spreadsheets by dividing it into needs, wants, and savings.',
                        'alt' => 'Growing plant symbolizing steady personal savings and finance',
                        'keywords' => '50 30 20 rule, monthly budget, saving tips, personal finance',
                        'content' => '<p>Budgeting fails when it feels too strict. The <strong>50/30/20 rule</strong> is popular because it gives you a simple, flexible framework for every paycheck.</p><ul><li><strong>50% Needs:</strong> Rent, groceries, electricity, transport, and essential bills</li><li><strong>30% Wants:</strong> Dining out, entertainment, hobbies, and non-essential shopping</li><li><strong>20% Savings &amp; Goals:</strong> Emergency fund, investments, or paying down debt</li></ul><blockquote>Track your spending for just 30 days first—awareness alone cuts wasteful expenses.</blockquote>',
                    ],
                    'hi' => [
                        'title' => '50/30/20 बजट नियम: महीने की सैलरी मैनेज करने का सबसे आसान तरीका',
                        'slug' => '50-30-20-budget-rule-hi',
                        'excerpt' => 'बिना मुश्किल स्प्रेडशीट के अपनी आय को ज़रूरत, पसंद और बचत में बाँटने का सरल तरीका।',
                        'alt' => 'बचत और निवेश का प्रतीक हरा पौधा',
                        'keywords' => '50 30 20 नियम, मासिक बजट, बचत कैसे करें, फाइनेंस',
                        'content' => '<p>कठिन बजट अक्सर बीच में छूट जाते हैं। <strong>50/30/20 नियम</strong> आसान है क्योंकि यह हर सैलरी को तीन साफ हिस्सों में बाँटता है:</p><ul><li><strong>50% ज़रूरतें:</strong> किराया, राशन, बिजली, और ज़रूरी बिल</li><li><strong>30% पसंद:</strong> घूमना, मनोरंजन और शॉपिंग</li><li><strong>20% बचत:</strong> इमरजेंसी फंड, निवेश और लक्ष्य</li></ul>',
                    ],
                    'hi-Latn' => [
                        'title' => '50/30/20 Budget Rule: Monthly Salary Manage Karne Ka Simple Tarika',
                        'slug' => '50-30-20-budget-rule-hinglish',
                        'excerpt' => 'Bina mushkil spreadsheets ke apni salary ko needs, wants aur savings mein divide karne ka easy formula.',
                        'alt' => 'Savings growth concept with green plant and coins',
                        'keywords' => '50 30 20 rule hinglish, salary budgeting, saving tips',
                        'content' => '<p>Strict budgets aksar jaldi break ho jaate hain. <strong>50/30/20 formula</strong> simple aur flexible hai:</p><ul><li><strong>50% Needs:</strong> Rent, rashan, bills aur travel</li><li><strong>30% Wants:</strong> Outing, entertainment aur shopping</li><li><strong>20% Savings:</strong> Emergency fund aur investments</li></ul>',
                    ],
                ],
            ],
            [
                'category_slug' => 'internet-digital-guides',
                'image' => 'internet-digital-guides-2.jpg',
                'tag_slugs' => ['cyber-safety', 'productivity'],
                'is_featured' => false,
                'is_editors_pick' => false,
                'views_count' => 910,
                'translations' => [
                    'en' => [
                        'title' => 'How to Search Google Like a Pro and Find Accurate Answers Faster',
                        'slug' => 'how-to-search-google-like-a-pro',
                        'excerpt' => 'Master exact quotes, site filters, and filetype shortcuts to cut through clutter and find trustworthy information in seconds.',
                        'alt' => 'Analytics and search research dashboard on a laptop screen',
                        'keywords' => 'Google search tips, search operators, digital guide, productivity',
                        'content' => '<p>Most people type full sentences into Google and scroll past endless results. A few simple search operators return exact, high-quality answers immediately.</p><h2>4 Shortcuts Everyone Should Know</h2><ul><li><code>"exact phrase"</code> — Matches the exact wording in quotes</li><li><code>site:gov.in</code> — Searches only official government websites</li><li><code>filetype:pdf</code> — Finds downloadable guides and reports</li><li><code>-word</code> — Excludes unwanted keywords from results</li></ul>',
                    ],
                    'hi' => [
                        'title' => 'गूगल पर प्रो की तरह सर्च करें और सटीक जानकारी जल्दी पाएं',
                        'slug' => 'google-search-tips-hi',
                        'excerpt' => 'इनवर्टेड कॉमा, साइट फ़िल्टर और PDF शॉर्टकट से कुछ ही सेकंड में भरोसेमंद जानकारी खोजें।',
                        'alt' => 'लैपटॉप स्क्रीन पर सर्च और एनालिटिक्स डैशबोर्ड',
                        'keywords' => 'गूगल सर्च टिप्स, डिजिटल गाइड, इंटरनेट टिप्स हिंदी',
                        'content' => '<p>सही सर्च ऑपरेटर्स का उपयोग करके आप बिना समय बर्बाद किए गूगल से सटीक और भरोसेमंद जानकारी पा सकते हैं।</p><ul><li><code>"सटीक वाक्य"</code> — बिल्कुल वही शब्द खोजता है</li><li><code>site:gov.in</code> — सिर्फ सरकारी वेबसाइट से परिणाम दिखाता है</li><li><code>filetype:pdf</code> — सीधे PDF गाइड और रिपोर्ट ढूंढता है</li></ul>',
                    ],
                    'hi-Latn' => [
                        'title' => 'Google Par Pro Ki Tarah Search Kaise Karein (Fast & Accurate)',
                        'slug' => 'google-search-tips-hinglish',
                        'excerpt' => 'Quotes, site filter aur PDF shortcut se seconds mein accurate aur trusted results paayein.',
                        'alt' => 'Laptop screen showing search analytics dashboard',
                        'keywords' => 'google search tips hinglish, digital guide, internet tricks',
                        'content' => '<p>Simple search operators use karke aap bina scroll kiye exact results pa sakte ho:</p><ul><li><code>"exact phrase"</code> — bilkul wahi words match karega</li><li><code>site:gov.in</code> — sirf official government sites dikhayega</li><li><code>filetype:pdf</code> — direct PDF guides aur reports search karega</li></ul>',
                    ],
                ],
            ],
            [
                'category_slug' => 'lifestyle-general-knowledge',
                'image' => 'lifestyle-general-knowledge-2.jpg',
                'tag_slugs' => ['productivity'],
                'is_featured' => false,
                'is_editors_pick' => false,
                'views_count' => 830,
                'translations' => [
                    'en' => [
                        'title' => 'Digital Detox Basics: Simple Ways to Reduce Screen Time Daily',
                        'slug' => 'digital-detox-simple-ways-reduce-screen-time',
                        'excerpt' => 'Practical, realistic adjustments—no throwing away your phone—that help you sleep better, focus deeper, and feel less drained.',
                        'alt' => 'Calm outdoor mindfulness moment representing healthy screen balance',
                        'keywords' => 'digital detox, reduce screen time, healthy habits, lifestyle',
                        'content' => '<p>A digital detox does not mean quitting technology. It means putting simple boundaries around apps so your phone works for you—not the other way around.</p><h2>Easy Daily Boundaries</h2><ol><li>Turn off non-essential social media notifications</li><li>Keep your phone charging outside reach 30 minutes before sleep</li><li>Move distracting apps off your main home screen</li></ol><blockquote>Even saving 45 minutes a day gives you over 5 extra hours every single week.</blockquote>',
                    ],
                    'hi' => [
                        'title' => 'डिजिटल डिटॉक्स: रोज़ स्क्रीन टाइम कम करने के आसान तरीके',
                        'slug' => 'digital-detox-screen-time-kam-kaise-karein-hi',
                        'excerpt' => 'फोन छोड़े बिना ही बेहतर नींद, गहरा फोकस और मानसिक शांति पाने की सरल आदतें।',
                        'alt' => 'शांत प्राकृतिक माहौल जो डिजिटल बैलेंस को दर्शाता है',
                        'keywords' => 'डिजिटल डिटॉक्स, स्क्रीन टाइम, अच्छी आदतें, लाइफस्टाइल',
                        'content' => '<p>डिजिटल डिटॉक्स का मतलब तकनीक को पूरी तरह छोड़ना नहीं, बल्कि फोन के उपयोग की स्वस्थ सीमा तय करना है।</p><ol><li>गैर-ज़रूरी सोशल मीडिया नोटिफिकेशन बंद करें</li><li>सोने से 30 मिनट पहले फोन दूर रखें</li><li>ध्यान भटकाने वाले ऐप्स होम स्क्रीन से हटा दें</li></ol>',
                    ],
                    'hi-Latn' => [
                        'title' => 'Digital Detox: Roz Screen Time Kam Karne Ke Easy Tarike',
                        'slug' => 'digital-detox-screen-time-kam-kaise-karein-hinglish',
                        'excerpt' => 'Phone chhode bina better sleep, focus aur peace of mind paane ke simple daily habits.',
                        'alt' => 'Peaceful wellness moment representing digital balance',
                        'keywords' => 'digital detox hinglish, screen time, lifestyle tips',
                        'content' => '<p>Digital detox ka matlab phone band kar dena nahi hai — bas healthy boundaries banana hai:</p><ol><li>Unnecessary notifications off karein</li><li>Sone se 30 minutes pehle phone side rakh dein</li><li>Distracting apps home screen se hata dein</li></ol>',
                    ],
                ],
            ],
        ];

        foreach ($articles as $data) {
            $category = Category::query()->where('slug', $data['category_slug'])->first();

            // Register locally downloaded seed image in media library
            $fileName = $data['image'];
            $relativePath = 'media/seed/'.$fileName;
            $fullPath = Storage::disk('public')->path($relativePath);
            $media = null;

            if (is_file($fullPath)) {
                $dimensions = @getimagesize($fullPath);
                $media = Media::query()->updateOrCreate(
                    ['folder' => 'media/seed', 'file_name' => $fileName],
                    [
                        'uploaded_by' => $author->id,
                        'disk' => 'public',
                        'original_name' => $fileName,
                        'mime_type' => 'image/jpeg',
                        'extension' => 'jpg',
                        'size_bytes' => filesize($fullPath) ?: 0,
                        'width' => $dimensions[0] ?? 1200,
                        'height' => $dimensions[1] ?? 675,
                        'alt_text' => $data['translations']['en']['alt'],
                    ],
                );
            }

            $enSlug = $data['translations']['en']['slug'];
            $existingTranslation = PostTranslation::query()
                ->where('locale', 'en')
                ->where('slug', $enSlug)
                ->first();

            $post = $existingTranslation
                ? $existingTranslation->post
                : Post::query()->create([
                    'author_id' => $author->id,
                    'category_id' => $category?->id,
                    'featured_media_id' => $media?->id,
                    'is_featured' => $data['is_featured'],
                    'is_editors_pick' => $data['is_editors_pick'],
                    'allow_comments' => true,
                    'views_count' => $data['views_count'],
                ]);

            if ($existingTranslation) {
                $post->update([
                    'category_id' => $category?->id,
                    'featured_media_id' => $media?->id,
                    'is_featured' => $data['is_featured'],
                    'is_editors_pick' => $data['is_editors_pick'],
                ]);
            }

            $post->tags()->sync(
                collect($data['tag_slugs'])
                    ->map(fn ($slug) => $tags->get($slug)?->id)
                    ->filter()
                    ->values()
                    ->all()
            );

            foreach ($data['translations'] as $locale => $tr) {
                $post->translations()->updateOrCreate(
                    ['locale' => $locale],
                    [
                        'title' => $tr['title'],
                        'slug' => $tr['slug'],
                        'excerpt' => $tr['excerpt'],
                        'content' => $tr['content'],
                        'featured_image_alt' => $tr['alt'],
                        'seo_title' => $tr['title'].' — GyanOrbit',
                        'seo_description' => $tr['excerpt'],
                        'seo_keywords' => $tr['keywords'],
                        'status' => 'published',
                        'reviewed_by' => $author->id,
                        'reviewed_at' => now(),
                        'published_at' => now(),
                    ],
                );
            }
        }
    }
}
