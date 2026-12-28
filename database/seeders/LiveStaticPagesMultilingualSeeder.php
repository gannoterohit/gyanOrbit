<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\PageTranslation;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class LiveStaticPagesMultilingualSeeder extends Seeder
{
    public function run(): void
    {
        $email = trim((string) Setting::value('contact_email', 'rohitgannote9009@gmail.com')) ?: 'rohitgannote9009@gmail.com';
        $site = trim((string) Setting::value('site_name', 'GyanOrbit')) ?: 'GyanOrbit';

        $pages = [
            'about-us' => [
                'en' => [
                    'title' => 'About Us',
                    'seo_title' => 'About Us — GyanOrbit',
                    'seo_description' => 'Learn about GyanOrbit, our mission to publish clear, practical knowledge in English, Hindi, and Hinglish, and our editorial standards.',
                    'content' => <<<HTML
<p>Welcome to <strong>{$site}</strong> — an independent digital knowledge platform created to make useful, modern information simple to understand and apply in everyday life. We publish practical guides in <strong>English, Hindi (हिन्दी), and Hinglish</strong> for readers in India and around the world.</p>

<h2>Our Mission</h2>
<p>Too much online content is either buried in confusing jargon, stretched out with filler, or written only for search algorithms. Our mission is straightforward: explain technology, education, personal finance, digital safety, and everyday productivity in clear, honest language that respects your time.</p>

<h2>What We Cover</h2>
<ul>
  <li><strong>Technology &amp; AI:</strong> Practical guides on modern tools, safe AI workflows, software, and everyday tech tips.</li>
  <li><strong>Education &amp; Career:</strong> Skill roadmaps, resume checklists, interview preparation, and career growth advice.</li>
  <li><strong>Finance &amp; Banking:</strong> Simple budgeting frameworks, emergency fund basics, and digital payment safety awareness.</li>
  <li><strong>Internet &amp; Digital Guides:</strong> Account security, passkeys, smart search habits, and step-by-step online tutorials.</li>
  <li><strong>Lifestyle &amp; General Knowledge:</strong> Focus habits, digital wellbeing, routines, and useful everyday insights.</li>
</ul>

<h2>Our Editorial Standards</h2>
<p>Every guide published on {$site} is reviewed for clarity, accuracy, and real-world usefulness before going live. When tools, rules, or best practices change, we update existing articles rather than leaving outdated guidance online. You can read our complete <a href="/page/editorial-policy">Editorial Policy</a>, <a href="/page/fact-checking-policy">Fact-Checking Policy</a>, and <a href="/page/corrections-policy">Corrections Policy</a> anytime.</p>

<h2>Who Runs {$site}?</h2>
<p>{$site} is built and managed by <strong>Rohit Gannote</strong> and contributors who focus on practical, reader-first publishing. We value transparency: if an article contains a sponsored placement or affiliate link, we clearly disclose it so you always know how the platform stays sustainable.</p>

<h2>Get in Touch</h2>
<p>Have a question, topic suggestion, correction, or partnership inquiry? Visit our <a href="/page/contact-us">Contact Us</a> page or email us directly at <a href="mailto:{$email}">{$email}</a>.</p>
HTML,
                ],
                'hi' => [
                    'title' => 'हमारे बारे में (About Us)',
                    'seo_title' => 'हमारे बारे में — GyanOrbit',
                    'seo_description' => 'GyanOrbit का उद्देश्य, हमारी संपादकीय नीति और अंग्रेजी, हिंदी व हिंग्लिश में उपयोगी जानकारी देने की हमारी सोच के बारे में जानें।',
                    'content' => <<<HTML
<p><strong>{$site}</strong> में आपका स्वागत है — यह एक स्वतंत्र डिजिटल ज्ञान मंच है जिसका उद्देश्य उपयोगी और आधुनिक जानकारी को सरल भाषा में आप तक पहुँचाना है। हम भारत और दुनिया भर के पाठकों के लिए <strong>English, हिन्दी और Hinglish</strong> में व्यावहारिक गाइड प्रकाशित करते हैं।</p>

<h2>हमारा उद्देश्य</h2>
<p>इंटरनेट पर बहुत सी जानकारी या तो कठिन तकनीकी शब्दों में उलझी होती है या बिना काम की लंबी बातों से भरी होती है। हमारा लक्ष्य सीधा है: टेक्नोलॉजी, शिक्षा, करियर, पर्सनल फाइनेंस, ऑनलाइन सुरक्षा और प्रोडक्टिविटी जैसे विषयों को आसान, स्पष्ट और ईमानदार भाषा में समझाना।</p>

<h2>हम किन विषयों पर लिखते हैं?</h2>
<ul>
  <li><strong>Technology &amp; AI:</strong> आधुनिक टूल्स, सुरक्षित AI उपयोग और सॉफ्टवेयर गाइड।</li>
  <li><strong>Education &amp; Career:</strong> करियर रोडमैप, रिज्यूमे टिप्स, इंटरव्यू तैयारी और जरूरी स्किल्स।</li>
  <li><strong>Finance &amp; Banking:</strong> आसान बजट, इमरजेंसी फंड और UPI/बैंकिंग सुरक्षा जागरूकता।</li>
  <li><strong>Internet &amp; Digital Guides:</strong> पासकी, 2FA, स्मार्ट गूगल सर्च और ऑनलाइन सेफ्टी।</li>
  <li><strong>Lifestyle &amp; General Knowledge:</strong> फोकस बढ़ाने की आदतें, डिजिटल वेलबीइंग और रोज़मर्रा का ज्ञान।</li>
</ul>

<h2>संपादकीय गुणवत्ता और पारदर्शिता</h2>
<p>{$site} पर प्रकाशित हर लेख स्पष्टता और सटीकता की जांच के बाद लाइव किया जाता है। यदि किसी लेख में स्पॉन्सर सामग्री या एफिलिएट लिंक होता है, तो हम उसे स्पष्ट रूप से बताते हैं।</p>

<h2>संपर्क करें</h2>
<p>किसी सुझाव, सुधार या सहयोग के लिए हमारे <a href="/page/contact-us">Contact Us</a> पेज पर जाएं या <a href="mailto:{$email}">{$email}</a> पर ईमेल करें।</p>
HTML,
                ],
                'hi-Latn' => [
                    'title' => 'Hamare Baare Me (About Us)',
                    'seo_title' => 'About Us (Hinglish) — GyanOrbit',
                    'seo_description' => 'GyanOrbit ke mission, categories aur editorial standards ke baare me jaanein.',
                    'content' => <<<HTML
<p><strong>{$site}</strong> par aapka swagat hai — ye ek independent digital knowledge platform hai jahan hum useful, modern information ko bilkul simple language me publish karte hain. Humare guides <strong>English, Hindi (हिन्दी) aur Hinglish</strong> teeno languages me available hain.</p>

<h2>Hamara Mission</h2>
<p>Aaj internet par kaafi articles ya to heavy jargon se bhare hote hain ya unnecessary fluff se. Hamara goal simple hai: tech, career, finance, online safety aur productivity jaise topics ko seedhe, honest aur practical tareeke se samjhana.</p>

<h2>Hum Kya Cover Karte Hain?</h2>
<ul>
  <li><strong>Technology &amp; AI:</strong> Useful tools, safe AI workflows aur smart tech guides.</li>
  <li><strong>Education &amp; Career:</strong> Skills roadmap, resume checklists aur interview preparation.</li>
  <li><strong>Finance &amp; Banking:</strong> Simple budgeting, emergency fund basics aur UPI scam protection.</li>
  <li><strong>Internet &amp; Digital Guides:</strong> Account security, passkeys, Google tips aur online tutorials.</li>
  <li><strong>Lifestyle &amp; General Knowledge:</strong> Focus habits, digital detox aur daily life insights.</li>
</ul>

<h2>Contact Karein</h2>
<p>Kisi bhi question, suggestion, correction ya partnership inquiry ke liye hamara <a href="/page/contact-us">Contact Us</a> page visit karein ya seedha <a href="mailto:{$email}">{$email}</a> par email bhejein.</p>
HTML,
                ],
            ],

            'contact-us' => [
                'en' => [
                    'title' => 'Contact Us',
                    'seo_title' => 'Contact Us — GyanOrbit',
                    'seo_description' => 'Contact GyanOrbit for article questions, corrections, feedback, advertising inquiries, or business collaborations.',
                    'content' => <<<HTML
<p>We read every message sent to <strong>{$site}</strong>. Whether you want to suggest a new topic, report a factual error, ask a question about one of our guides, or discuss an advertising or sponsorship opportunity, feel free to reach out using the form below or via email.</p>

<h2>Direct Contact Information</h2>
<ul>
  <li><strong>Official Email:</strong> <a href="mailto:{$email}">{$email}</a></li>
  <li><strong>Response Time:</strong> Usually within 24–48 business hours.</li>
  <li><strong>Location:</strong> India (Operating Online Worldwide)</li>
</ul>

<h2>What You Can Message Us About</h2>
<ul>
  <li><strong>Reader Feedback &amp; Corrections:</strong> Spot an outdated step or typo? Send us the article URL and we will review it promptly.</li>
  <li><strong>Topic Requests:</strong> Tell us what guide you would like us to write next in English, Hindi, or Hinglish.</li>
  <li><strong>Advertising &amp; Sponsorships:</strong> For banner placements or honest sponsored collaborations, include your brand name, target dates, and campaign details.</li>
  <li><strong>Privacy &amp; Data Requests:</strong> Questions about cookies or your personal data can also be directed to our official email.</li>
</ul>
<p><em>Please note: Never send passwords, OTPs, bank account numbers, or sensitive personal identity documents through the contact form.</em></p>
HTML,
                ],
                'hi' => [
                    'title' => 'संपर्क करें',
                    'seo_title' => 'संपर्क करें — GyanOrbit',
                    'seo_description' => 'सुझाव, लेख सुधार, सवाल या विज्ञापन सहयोग के लिए GyanOrbit से संपर्क करें।',
                    'content' => <<<HTML
<p>हम <strong>{$site}</strong> पर आने वाले हर संदेश को ध्यान से पढ़ते हैं। यदि आपके पास किसी विषय का सुझाव है, किसी लेख में सुधार की सूचना देनी है, या विज्ञापन/स्पॉन्सरशिप के लिए बात करनी है, तो नीचे दिए गए फॉर्म या ईमेल से संपर्क करें।</p>

<h2>सीधा संपर्क विवरण</h2>
<ul>
  <li><strong>आधिकारिक ईमेल:</strong> <a href="mailto:{$email}">{$email}</a></li>
  <li><strong>जवाब का समय:</strong> आमतौर पर 24 से 48 कार्य घंटों के भीतर।</li>
  <li><strong>स्थान:</strong> भारत (विश्व स्तर पर ऑनलाइन संचालित)</li>
</ul>

<h2>आप किस विषय पर संदेश भेज सकते हैं?</h2>
<ul>
  <li><strong>पाठक सुझाव और सुधार:</strong> किसी लेख में पुरानी जानकारी या टाइपिंग त्रुटि दिखे तो उसका URL भेजें — हम तुरंत जांच करेंगे।</li>
  <li><strong>नए विषय का अनुरोध:</strong> बताएं कि आप अगला गाइड English, हिन्दी या Hinglish में किस विषय पर पढ़ना चाहते हैं।</li>
  <li><strong>विज्ञापन और स्पॉन्सरशिप:</strong> बैनर विज्ञापन या ईमानदार स्पॉन्सर सहयोग के लिए अपने ब्रांड का नाम और अभियान की जानकारी भेजें।</li>
  <li><strong>गोपनीयता और डेटा अनुरोध:</strong> कुकीज़ या आपके व्यक्तिगत डेटा से जुड़े प्रश्न भी हमारे आधिकारिक ईमेल पर भेजे जा सकते हैं।</li>
</ul>
<p><em>सुरक्षा सूचना: कृपया संपर्क फॉर्म में कभी भी अपना पासवर्ड, OTP, बैंक खाता संख्या या आधार/पैन जैसी संवेदनशील जानकारी न भेजें।</em></p>
HTML,
                ],
                'hi-Latn' => [
                    'title' => 'Sampark Karein',
                    'seo_title' => 'Contact Us (Hinglish) — GyanOrbit',
                    'seo_description' => 'Feedback, topic suggestions, corrections ya sponsor inquiry ke liye GyanOrbit se contact karein.',
                    'content' => <<<HTML
<p>Hum <strong>{$site}</strong> par aane wale har message ko carefully padhte hain. Koi naya topic suggest karna ho, article me correction batana ho, ya banner/sponsored collaboration ke liye baat karni ho — niche diye form ya email se connect karein.</p>

<h2>Direct Contact Details</h2>
<ul>
  <li><strong>Official Email:</strong> <a href="mailto:{$email}">{$email}</a></li>
  <li><strong>Response Time:</strong> Usually 24–48 business hours ke andar.</li>
  <li><strong>Location:</strong> India (Operating Online Worldwide)</li>
</ul>

<h2>Aap Kis Baare Me Message Kar Sakte Hain?</h2>
<ul>
  <li><strong>Reader Feedback &amp; Corrections:</strong> Koi outdated step ya typo dikhe to article ka URL bhejein — hum jaldi review karenge.</li>
  <li><strong>Topic Requests:</strong> Batayein ki aap next guide English, Hindi ya Hinglish me kis topic par chahte hain.</li>
  <li><strong>Advertising &amp; Sponsorships:</strong> Banner ads ya honest sponsored collaborations ke liye brand name, target dates aur details share karein.</li>
  <li><strong>Privacy &amp; Data Requests:</strong> Cookies ya personal data se jude sawaal bhi hamare official email par bhej sakte hain.</li>
</ul>
<p><em>Important: Contact form me kabhi bhi OTP, password, bank details ya private ID documents na bhejein.</em></p>
HTML,
                ],
            ],

            'privacy-policy' => [
                'en' => [
                    'title' => 'Privacy Policy',
                    'seo_title' => 'Privacy Policy — GyanOrbit',
                    'seo_description' => 'Read how GyanOrbit collects, uses, and protects your information, including cookies, Google AdSense, analytics, and your privacy rights.',
                    'content' => <<<HTML
<p><strong>Effective Date:</strong> December 2026</p>
<p>At <strong>{$site}</strong>, your privacy matters to us. This Privacy Policy explains what information we collect when you visit our website, how we use it, how advertising and analytics cookies work, and what choices you control.</p>

<h2>1. Information We Collect</h2>
<ul>
  <li><strong>Information You Voluntarily Provide:</strong> Name, email address, and message content when you submit our Contact form, post a comment, or subscribe to our newsletter.</li>
  <li><strong>Basic Technical &amp; Usage Information:</strong> Browser type, device category, pages visited, referring site, and approximate timestamp used to keep the website fast, secure, and helpful. We do not store raw visitor IP addresses in our built-in page-view analytics.</li>
  <li><strong>Cookie Preferences:</strong> Your chosen consent settings (Essential, Analytics, Advertising, Functional, Performance) stored in your browser and logged securely to respect your privacy choices.</li>
</ul>

<h2>2. How We Use Information</h2>
<ul>
  <li>To deliver requested guides, newsletter updates, and replies to contact inquiries.</li>
  <li>To moderate comments, prevent spam, and protect website security.</li>
  <li>To understand which articles readers find useful so we can improve future content.</li>
  <li>To serve advertising and measure ad performance only according to your cookie consent choices.</li>
</ul>

<h2>3. Google AdSense &amp; Advertising Cookies</h2>
<p>When enabled, third-party vendors including <strong>Google</strong> may use cookies (such as the DoubleClick/AdSense cookie) to serve ads based on a visitor's prior visits to this website or other websites on the internet. Users may opt out of personalized advertising by visiting <a href="https://adssettings.google.com/" target="_blank" rel="noopener noreferrer">Google Ads Settings</a>. Our website integrates <strong>Google Consent Mode v2</strong> and defaults optional advertising and analytics storage to <em>denied</em> until you choose your preferences.</p>

<h2>4. Analytics &amp; Push Notifications</h2>
<p>Optional analytics tools (such as Google Analytics 4) load only if you grant Analytics consent. Web push notifications (when enabled) require your explicit browser permission and can be disabled anytime from your browser settings.</p>

<h2>5. Affiliate Links &amp; External Websites</h2>
<p>Some articles may include links to third-party products or services (including affiliate links clearly disclosed). We are not responsible for the privacy practices or content of external websites you visit after leaving {$site}.</p>

<h2>6. Data Security &amp; Retention</h2>
<p>We apply reasonable technical safeguards, HTTPS encryption (in production), CSRF protection, and role-based access controls to protect submitted data. We do not sell, rent, or trade your personal email list to third parties.</p>

<h2>7. Your Privacy Rights</h2>
<p>You may unsubscribe from our newsletter anytime using the link in any email, update cookie preferences via <strong>Cookie Settings</strong> in the footer, or request access/deletion of your submitted contact or comment data by emailing <a href="mailto:{$email}">{$email}</a>.</p>

<h2>8. Policy Updates &amp; Contact</h2>
<p>We may update this Privacy Policy as our platform or legal obligations evolve. For any privacy-related questions, contact <a href="mailto:{$email}">{$email}</a>.</p>
HTML,
                ],
                'hi' => [
                    'title' => 'गोपनीयता नीति',
                    'seo_title' => 'गोपनीयता नीति — GyanOrbit',
                    'seo_description' => 'जानिए GyanOrbit आपकी जानकारी, कुकीज़, Google AdSense और एनालिटिक्स डेटा को कैसे सुरक्षित रखता है।',
                    'content' => <<<HTML
<p><strong>प्रभावी तिथि:</strong> दिसंबर 2026</p>
<p><strong>{$site}</strong> पर आपकी निजता (Privacy) हमारे लिए अत्यंत महत्वपूर्ण है। यह नीति बताती है कि हम कौन सी जानकारी एकत्र करते हैं, उसका उपयोग कैसे करते हैं, कुकीज़ और विज्ञापन कैसे काम करते हैं और आपके पास कौन से अधिकार हैं।</p>

<h2>1. हम कौन सी जानकारी एकत्र करते हैं?</h2>
<ul>
  <li><strong>स्वैच्छिक जानकारी:</strong> जब आप Contact फॉर्म भरते हैं, कमेंट करते हैं या न्यूज़लेटर सब्सक्राइब करते हैं — आपका नाम, ईमेल और संदेश।</li>
  <li><strong>सामान्य तकनीकी जानकारी:</strong> वेबसाइट को तेज़ और सुरक्षित रखने के लिए ब्राउज़र प्रकार, डिवाइस प्रकार, देखे गए पेज और समय। हम अपने इनबिल्ट एनालिटिक्स में कच्चा IP पता संग्रहीत नहीं करते।</li>
  <li><strong>कुकी प्राथमिकताएं:</strong> आपकी चुनी गई <strong>Cookie Consent</strong> सेटिंग्स ताकि आपकी पसंद का सम्मान हो सके।</li>
</ul>

<h2>2. हम जानकारी का उपयोग कैसे करते हैं?</h2>
<ul>
  <li>मांगी गई गाइड, न्यूज़लेटर अपडेट और संपर्क सवालों के जवाब देने के लिए।</li>
  <li>कमेंट मॉडरेट करने, स्पैम रोकने और वेबसाइट सुरक्षा बनाए रखने के लिए।</li>
  <li>यह समझने के लिए कि पाठकों को कौन से लेख सबसे उपयोगी लगते हैं।</li>
  <li>आपकी कुकी अनुमति के अनुसार विज्ञापन दिखाने और प्रदर्शन मापने के लिए।</li>
</ul>

<h2>3. Google AdSense और विज्ञापन कुकीज़</h2>
<p>जब विज्ञापन सक्रिय हों, तो <strong>Google</strong> सहित तृतीय-पक्ष विक्रेता आपकी पिछली विज़िट के आधार पर विज्ञापन दिखाने के लिए कुकीज़ का उपयोग कर सकते हैं। आप <a href="https://adssettings.google.com/" target="_blank" rel="noopener noreferrer">Google Ads Settings</a> में जाकर Personalized Ads बंद कर सकते हैं। हमारी वेबसाइट <strong>Google Consent Mode v2</strong> का पालन करती है।</p>

<h2>4. एनालिटिक्स और पुश नोटिफिकेशन</h2>
<p>वैकल्पिक एनालिटिक्स टूल्स केवल आपकी सहमति पर लोड होते हैं। वेब पुश नोटिफिकेशन (यदि सक्षम हो) आपकी स्पष्ट ब्राउज़र अनुमति के बाद ही काम करते हैं और आप इन्हें कभी भी बंद कर सकते हैं।</p>

<h2>5. एफिलिएट लिंक और बाहरी वेबसाइटें</h2>
<p>कुछ लेखों में तृतीय-पक्ष या एफिलिएट लिंक हो सकते हैं। {$site} छोड़कर किसी बाहरी वेबसाइट पर जाने के बाद उस साइट की गोपनीयता नीति लागू होती है।</p>

<h2>6. डेटा सुरक्षा</h2>
<p>हम आपके डेटा की सुरक्षा के लिए उपयुक्त तकनीकी सुरक्षा उपाय अपनाते हैं और आपका ईमेल किसी तृतीय पक्ष को नहीं बेचते या किराए पर नहीं देते।</p>

<h2>7. आपके अधिकार और संपर्क</h2>
<p>आप किसी भी समय न्यूज़लेटर से Unsubscribe कर सकते हैं, फुटर में दिए <strong>Cookie Settings</strong> से अपनी अनुमति बदल सकते हैं, या अपना डेटा हटाने के लिए <a href="mailto:{$email}">{$email}</a> पर ईमेल कर सकते हैं।</p>
HTML,
                ],
                'hi-Latn' => [
                    'title' => 'Privacy Policy',
                    'seo_title' => 'Privacy Policy (Hinglish) — GyanOrbit',
                    'seo_description' => 'Samjhein GyanOrbit aapka data, cookies, Google AdSense aur analytics preferences kaise handle karta hai.',
                    'content' => <<<HTML
<p><strong>Effective Date:</strong> December 2026</p>
<p><strong>{$site}</strong> par aapki privacy hamari top priority hai. Is page par bataya gaya hai ki hum kaunsa data collect karte hain, kaise use karte hain, aur aap apni choices kaise control kar sakte hain.</p>

<h2>1. Information Jo Hum Collect Karte Hain</h2>
<ul>
  <li><strong>Voluntary Details:</strong> Contact form, comment ya newsletter subscribe karte waqt aapka name, email aur message.</li>
  <li><strong>Basic Technical Stats:</strong> Site speed aur security ke liye device type, browser, pages viewed — hum raw visitor IP store nahi karte.</li>
  <li><strong>Cookie Preferences:</strong> Aapki chuni hui <strong>Cookie Consent</strong> choices.</li>
</ul>

<h2>2. Information Ka Use</h2>
<ul>
  <li>Requested guides, newsletter updates aur contact replies dene ke liye.</li>
  <li>Comments moderate karne, spam rokne aur security maintain karne ke liye.</li>
  <li>Readers ko kaunse articles useful lagte hain ye samajhne ke liye.</li>
  <li>Sirf aapki consent ke hisaab se advertising aur analytics support karne ke liye.</li>
</ul>

<h2>3. Google AdSense &amp; Cookies</h2>
<p>Jab ads enabled hon, to Google aur third-party partners relevant ads dikhane ke liye cookies use kar sakte hain. Aap <a href="https://adssettings.google.com/" target="_blank" rel="noopener noreferrer">Google Ads Settings</a> se personalized ads off kar sakte hain. Hamari website <strong>Google Consent Mode v2</strong> support karti hai — optional tracking default <em>denied</em> rehti hai jab tak aap consent na dein.</p>

<h2>4. Analytics &amp; Push Notifications</h2>
<p>Optional analytics sirf Analytics consent dene par load hota hai. Web push notifications sirf aapki explicit browser permission ke baad hi ON hoti hain aur kabhi bhi band ki ja sakti hain.</p>

<h2>5. Affiliate Links &amp; External Sites</h2>
<p>Kuch articles me third-party ya affiliate links ho sakte hain. External websites ki privacy policies alag hoti hain.</p>

<h2>6. Data Security &amp; Your Rights</h2>
<p>Hum aapki email list kabhi sell ya rent nahi karte. Aap kabhi bhi newsletter unsubscribe kar sakte hain, footer ke <strong>Cookie Settings</strong> se preferences badal sakte hain, ya data removal request ke liye <a href="mailto:{$email}">{$email}</a> par email bhej sakte hain.</p>
HTML,
                ],
            ],

            'terms-and-conditions' => [
                'en' => [
                    'title' => 'Terms & Conditions',
                    'seo_title' => 'Terms & Conditions — GyanOrbit',
                    'seo_description' => 'Terms and conditions governing your access to and use of GyanOrbit articles, guides, and website features.',
                    'content' => <<<HTML
<p><strong>Last Updated:</strong> December 2026</p>
<p>By accessing or using <strong>{$site}</strong>, you agree to be bound by these Terms &amp; Conditions. If you do not agree with any part of these terms, please discontinue using the website.</p>

<h2>1. Intellectual Property &amp; Content Use</h2>
<p>Unless otherwise stated, all original articles, guides, layouts, logos, and graphics published on {$site} are owned by {$site}. You may share links to our articles and quote short excerpts with clear credit and a direct link back. Copying, republishing, or scraping full articles without written permission is strictly prohibited.</p>

<h2>2. Informational Purpose Only</h2>
<p>All content published on {$site} is provided strictly for general educational and informational purposes. It does not constitute legal, medical, financial, tax, or certified professional advice.</p>

<h2>3. User Conduct &amp; Comments</h2>
<p>When submitting comments or contact messages, you agree not to post spam, abusive language, illegal material, malicious links, or misleading impersonations. We reserve the right to moderate or remove any submission at our discretion.</p>

<h2>4. External Links &amp; Third-Party Offers</h2>
<p>Our articles may link to external websites, tools, or affiliate partners. We do not control third-party sites and are not responsible for their availability, pricing changes, policies, or transactions.</p>

<h2>5. Limitation of Liability</h2>
<p>While we strive to keep information accurate and updated, {$site} makes no warranties regarding absolute completeness or error-free operation. You use the website and act on its information at your own discretion.</p>

<h2>6. Contact</h2>
<p>For questions about these terms, contact us at <a href="mailto:{$email}">{$email}</a>.</p>
HTML,
                ],
                'hi' => [
                    'title' => 'नियम और शर्तें',
                    'seo_title' => 'नियम और शर्तें — GyanOrbit',
                    'seo_description' => 'GyanOrbit वेबसाइट और लेखों के उपयोग से संबंधित नियम और शर्तें।',
                    'content' => <<<HTML
<p><strong>अंतिम अपडेट:</strong> दिसंबर 2026</p>
<p><strong>{$site}</strong> का उपयोग करके आप इन नियमों और शर्तों से सहमत होते हैं। यदि आप इन शर्तों के किसी भी भाग से सहमत नहीं हैं, तो कृपया वेबसाइट का उपयोग बंद कर दें।</p>

<h2>1. बौद्धिक संपदा और सामग्री का उपयोग</h2>
<p>अन्यथा उल्लेख न होने पर {$site} पर प्रकाशित सभी मौलिक लेख, गाइड, लेआउट, लोगो और ग्राफिक्स {$site} के स्वामित्व में हैं। आप उचित श्रेय और लिंक के साथ संक्षिप्त अंश साझा कर सकते हैं। बिना लिखित अनुमति पूरे लेख को कॉपी करना या दोबारा प्रकाशित करना सख्त मना है।</p>

<h2>2. केवल जानकारी के उद्देश्य से</h2>
<p>{$site} पर प्रकाशित सभी सामग्री केवल सामान्य शिक्षा और जानकारी के लिए है। इसे कानूनी, चिकित्सा, वित्तीय, कर या प्रमाणित पेशेवर सलाह नहीं माना जाना चाहिए।</p>

<h2>3. उपयोगकर्ता आचरण और टिप्पणियाँ</h2>
<p>कमेंट या संपर्क संदेश भेजते समय आप स्पैम, अपमानजनक भाषा, अवैध सामग्री, हानिकारक लिंक या भ्रामक पहचान का उपयोग न करने के लिए सहमत होते हैं। हम किसी भी टिप्पणी को मॉडरेट करने या हटाने का अधिकार सुरक्षित रखते हैं।</p>

<h2>4. बाहरी लिंक और तृतीय-पक्ष ऑफ़र</h2>
<p>हमारे लेखों में बाहरी वेबसाइटों, टूल्स या एफिलिएट भागीदारों के लिंक हो सकते हैं। हम तृतीय-पक्ष साइटों की कीमत, उपलब्धता, नीतियों या लेनदेन को नियंत्रित नहीं करते।</p>

<h2>5. दायित्व की सीमा</h2>
<p>हम जानकारी को सटीक और अपडेट रखने का पूरा प्रयास करते हैं, लेकिन पूर्णता या त्रुटि-मुक्त संचालन की गारंटी नहीं देते। आप वेबसाइट की जानकारी का उपयोग अपने विवेक पर करते हैं।</p>

<h2>6. संपर्क</h2>
<p>इन नियमों के बारे में किसी भी प्रश्न के लिए <a href="mailto:{$email}">{$email}</a> पर संपर्क करें।</p>
HTML,
                ],
                'hi-Latn' => [
                    'title' => 'Terms & Conditions',
                    'seo_title' => 'Terms & Conditions (Hinglish) — GyanOrbit',
                    'seo_description' => 'GyanOrbit website use karne ke terms aur rules.',
                    'content' => <<<HTML
<p><strong>Last Updated:</strong> December 2026</p>
<p><strong>{$site}</strong> access ya use karke aap in Terms &amp; Conditions se agree karte hain. Agar aap kisi part se agree nahi karte to please website ka use band kar dein.</p>

<h2>1. Intellectual Property &amp; Content Use</h2>
<p>{$site} par published saare original articles, guides, layouts, logos aur graphics {$site} ke hain. Proper credit aur link ke saath short excerpt share kar sakte hain, par bina written permission poora article copy-paste ya republish karna allowed nahi hai.</p>

<h2>2. Informational Purpose Only</h2>
<p>Saari guides sirf general education aur informational purpose ke liye hain — ye legal, medical, financial, tax ya certified professional advice nahi hain.</p>

<h2>3. User Conduct &amp; Comments</h2>
<p>Comments ya contact messages me spam, abusive language, illegal material, malicious links ya misleading impersonation post karna mana hai. Hum kisi bhi submission ko moderate ya remove karne ka right rakhte hain.</p>

<h2>4. External Links &amp; Third-Party Offers</h2>
<p>Hamare articles me external websites, tools ya affiliate partners ke links ho sakte hain. Third-party sites ki pricing, availability, policies ya transactions par hamara control nahi hota.</p>

<h2>5. Limitation of Liability</h2>
<p>Hum information ko accurate aur updated rakhne ki poori koshish karte hain, lekin complete error-free operation ki guarantee nahi dete. Website ki information par act karna aapki apni discretion hai.</p>

<h2>6. Contact</h2>
<p>In terms se jude kisi bhi sawaal ke liye email karein: <a href="mailto:{$email}">{$email}</a>.</p>
HTML,
                ],
            ],

            'disclaimer' => [
                'en' => [
                    'title' => 'Disclaimer',
                    'seo_title' => 'Disclaimer — GyanOrbit',
                    'seo_description' => 'Important disclaimer covering informational accuracy, financial/tech guidance, external links, and affiliate relationships on GyanOrbit.',
                    'content' => <<<HTML
<p>The information published on <strong>{$site}</strong> is shared in good faith and strictly for general educational and informational purposes.</p>

<h2>No Professional Advice</h2>
<p>Articles covering finance, banking, careers, software, or productivity are not substitutes for advice from a licensed financial advisor, tax consultant, lawyer, or healthcare professional. Always verify critical decisions with official sources and qualified experts.</p>

<h2>Accuracy &amp; Updates</h2>
<p>Digital tools, app features, pricing, and policies evolve rapidly. While we review and update articles regularly, we cannot guarantee that every external detail remains unchanged at the exact moment you read it.</p>

<h2>External &amp; Affiliate Links</h2>
<p>Some articles may link to external products or affiliate partners. If you purchase through an affiliate link, {$site} may earn a small commission at no additional cost to you. We never accept payment to misrepresent factual product limitations.</p>

<h2>Contact</h2>
<p>If you notice an error or have concerns about any article, please email <a href="mailto:{$email}">{$email}</a>.</p>
HTML,
                ],
                'hi' => [
                    'title' => 'अस्वीकरण',
                    'seo_title' => 'अस्वीकरण — GyanOrbit',
                    'seo_description' => 'GyanOrbit पर प्रकाशित जानकारी, बाहरी लिंक और एफिलिएट डिस्क्लोज़र से जुड़ा अस्वीकरण।',
                    'content' => <<<HTML
<p><strong>{$site}</strong> पर प्रकाशित जानकारी सद्भावना के साथ केवल सामान्य शिक्षा और जानकारी के उद्देश्य से साझा की जाती है।</p>

<h2>कोई पेशेवर सलाह नहीं</h2>
<p>फाइनेंस, बैंकिंग, करियर, सॉफ्टवेयर या प्रोडक्टिविटी से जुड़े लेख किसी लाइसेंस प्राप्त वित्तीय सलाहकार, कर सलाहकार, वकील या चिकित्सक की सलाह का विकल्प नहीं हैं। किसी भी महत्वपूर्ण निर्णय से पहले आधिकारिक स्रोतों और योग्य विशेषज्ञ से जांच अवश्य करें।</p>

<h2>सटीकता और अपडेट</h2>
<p>डिजिटल टूल्स, ऐप फीचर्स, कीमतें और नियम तेज़ी से बदलते हैं। हम नियमित रूप से लेखों की समीक्षा और अपडेट करते हैं, लेकिन प्रत्येक बाहरी विवरण के हर समय अपरिवर्तित रहने की गारंटी नहीं दे सकते।</p>

<h2>बाहरी और एफिलिएट लिंक</h2>
<p>कुछ लेखों में बाहरी उत्पादों या एफिलिएट भागीदारों के लिंक हो सकते हैं। यदि आप एफिलिएट लिंक से खरीदारी करते हैं, तो आपको बिना किसी अतिरिक्त शुल्क के {$site} को छोटा कमीशन मिल सकता है।</p>

<h2>संपर्क</h2>
<p>यदि आपको किसी लेख में त्रुटि दिखे या कोई चिंता हो, तो कृपया <a href="mailto:{$email}">{$email}</a> पर ईमेल करें।</p>
HTML,
                ],
                'hi-Latn' => [
                    'title' => 'Disclaimer',
                    'seo_title' => 'Disclaimer (Hinglish) — GyanOrbit',
                    'seo_description' => 'GyanOrbit content accuracy, professional advice aur affiliate links ka disclaimer.',
                    'content' => <<<HTML
<p><strong>{$site}</strong> par published information sirf general education aur awareness ke liye good faith me share ki jati hai.</p>

<h2>No Professional Advice</h2>
<p>Finance, banking, career, software ya productivity articles kisi licensed financial advisor, tax consultant, lawyer ya healthcare expert ki advice ka substitute nahi hain. Important decisions se pehle official sources aur qualified expert se verify zaroor karein.</p>

<h2>Accuracy &amp; Updates</h2>
<p>Digital tools, app features, pricing aur policies jaldi badalti hain. Hum regular updates karte hain, par har external detail har pal same rahe iski guarantee nahi de sakte.</p>

<h2>External &amp; Affiliate Links</h2>
<p>Kuch articles me external products ya affiliate partners ke links ho sakte hain. Agar aap affiliate link se purchase karte hain, to aapko bina kisi extra cost ke {$site} ko chhota commission mil sakta hai.</p>

<h2>Contact</h2>
<p>Kisi article me galti dikhe ya feedback dena ho to <a href="mailto:{$email}">{$email}</a> par email karein.</p>
HTML,
                ],
            ],

            'cookie-policy' => [
                'en' => [
                    'title' => 'Cookie Policy',
                    'seo_title' => 'Cookie Policy — GyanOrbit',
                    'seo_description' => 'Understand what cookies GyanOrbit uses, how Google Consent Mode v2 protects your choice, and how to manage preferences anytime.',
                    'content' => <<<HTML
<p>This Cookie Policy explains how <strong>{$site}</strong> uses cookies and similar browser storage technologies to keep the site functional, remember your preferences, measure readership, and support advertising when consented.</p>

<h2>What Are Cookies?</h2>
<p>Cookies are tiny text files stored in your browser when you visit a website. They help remember preferences such as your language choice, dark/light theme, and cookie consent status.</p>

<h2>How We Respect Your Choice</h2>
<p>We use <strong>Google Consent Mode v2</strong>. All optional cookies (Analytics, Advertising, Functional, and Performance) default to <strong>denied</strong> until you explicitly accept or customize them in our consent banner. You can change or withdraw consent anytime using the <strong>Cookie Settings</strong> button below or in the footer.</p>
HTML,
                ],
                'hi' => [
                    'title' => 'कुकी नीति (Cookie Policy)',
                    'seo_title' => 'कुकी नीति — GyanOrbit',
                    'seo_description' => 'जानिए GyanOrbit किन कुकीज़ का उपयोग करता है और आप अपनी प्राथमिकताएं कैसे बदल सकते हैं।',
                    'content' => <<<HTML
<p>यह कुकी नीति बताती है कि <strong>{$site}</strong> वेबसाइट को सुचारु रूप से चलाने, आपकी भाषा व थीम पसंद याद रखने और आपकी अनुमति से एनालिटिक्स या विज्ञापन सेवाएं दिखाने के लिए कुकीज़ का उपयोग कैसे करता है।</p>
<p>हम <strong>Google Consent Mode v2</strong> का उपयोग करते हैं। सभी वैकल्पिक कुकीज़ आपकी अनुमति मिलने तक बंद (denied) रहती हैं। आप कभी भी फुटर में <strong>Cookie Settings</strong> से अपनी पसंद बदल सकते हैं।</p>
HTML,
                ],
                'hi-Latn' => [
                    'title' => 'Cookie Policy (Hinglish)',
                    'seo_title' => 'Cookie Policy (Hinglish) — GyanOrbit',
                    'seo_description' => 'GyanOrbit cookies kaise use karta hai aur aap apni consent choice kaise manage karein.',
                    'content' => <<<HTML
<p>Ye Cookie Policy explain karti hai ki <strong>{$site}</strong> aapki language, theme aur consent preferences yaad rakhne ke liye cookies aur browser storage kaise use karta hai.</p>
<p>Hum <strong>Google Consent Mode v2</strong> follow karte hain — saari optional cookies default <em>denied</em> rehti hain jab tak aap allow na karein. Aap kabhi bhi niche ya footer ke <strong>Cookie Settings</strong> button se apni choice badal sakte hain.</p>
HTML,
                ],
            ],
        ];

        foreach ($pages as $slug => $locales) {
            $page = Page::query()->where('slug', $slug)->first();
            if (! $page) {
                continue;
            }
            $page->update(['status' => 'published']);
            foreach ($locales as $locale => $data) {
                PageTranslation::query()->updateOrCreate(
                    ['page_id' => $page->id, 'locale' => $locale],
                    [
                        'title' => $data['title'],
                        'content' => $data['content'],
                        'seo_title' => $data['seo_title'],
                        'seo_description' => $data['seo_description'],
                    ]
                );
            }
        }

        // Also ensure remaining Trust Pages (7..10) have clean hi & hi-Latn fallback translations
        $trustExtra = [
            'editorial-policy' => [
                'hi' => ['संपादकीय नीति (Editorial Policy)', '<p><strong>'.$site.'</strong> पर हर लेख स्पष्टता, मौलिकता और पाठक-उपयोगिता के आधार पर तैयार किया जाता है। हम कॉपी-पेस्ट या भ्रामक सामग्री प्रकाशित नहीं करते।</p>'],
                'hi-Latn' => ['Editorial Policy (Hinglish)', '<p><strong>'.$site.'</strong> par har article clarity, originality aur real-world usefulness ke basis par publish hota hai. Hum copy-paste ya misleading content publish nahi karte.</p>'],
            ],
            'fact-checking-policy' => [
                'hi' => ['तथ्य-जांच नीति (Fact-Checking Policy)', '<p>हम महत्वपूर्ण तथ्यों, कीमतों, तारीखों और नियमों को आधिकारिक प्राथमिक स्रोतों से जांचने का प्रयास करते हैं ताकि पाठकों को भरोसेमंद जानकारी मिले।</p>'],
                'hi-Latn' => ['Fact-Checking Policy (Hinglish)', '<p>Hum important facts, dates, rules aur pricing ko official primary sources se verify karne ki koshish karte hain taki readers ko accurate guidance mile.</p>'],
            ],
            'corrections-policy' => [
                'hi' => ['सुधार नीति (Corrections Policy)', '<p>यदि किसी लेख में कोई तथ्यात्मक त्रुटि पाई जाती है, तो हम उसे तुरंत सुधारते हैं। सुधार की सूचना देने के लिए <a href="mailto:'.$email.'">'.$email.'</a> पर ईमेल करें।</p>'],
                'hi-Latn' => ['Corrections Policy (Hinglish)', '<p>Agar kisi article me factual error milta hai to hum use jaldi update karte hain. Error report karne ke liye <a href="mailto:'.$email.'">'.$email.'</a> par email karein.</p>'],
            ],
            'advertising-affiliate-disclosure' => [
                'hi' => ['विज्ञापन एवं एफिलिएट डिस्क्लोज़र', '<p>वेबसाइट को निःशुल्क बनाए रखने के लिए कुछ पृष्ठों पर Google AdSense विज्ञापन, स्पॉन्सर सामग्री या एफिलिएट लिंक हो सकते हैं। इससे पाठक पर कोई अतिरिक्त शुल्क नहीं लगता।</p>'],
                'hi-Latn' => ['Advertising & Affiliate Disclosure', '<p>Website ko free rakhne ke liye kuch pages par Google AdSense ads, sponsored content ya affiliate links ho sakte hain. Reader ko iska koi extra cost nahi lagta.</p>'],
            ],
        ];

        foreach ($trustExtra as $slug => $locs) {
            $page = Page::query()->where('slug', $slug)->first();
            if (! $page) {
                continue;
            }
            foreach ($locs as $locale => [$title, $content]) {
                PageTranslation::query()->updateOrCreate(
                    ['page_id' => $page->id, 'locale' => $locale],
                    [
                        'title' => $title,
                        'content' => $content,
                        'seo_title' => $title.' — '.$site,
                        'seo_description' => strip_tags($content),
                    ]
                );
            }
        }

        Cache::forget('gyanorbit.sitemap.xml');
        Cache::forget('gyanorbit.llms.txt');
    }
}
