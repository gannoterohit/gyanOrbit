<?php

return [

    /*
    | Supported public locales. Content for each locale is stored separately
    | in later phases. hi-Latn is Hindi written in Latin script (Hinglish).
    */
    'locales' => [
        'en' => [
            'label' => 'English',
            'native' => 'English',
            'hreflang' => 'en',
        ],
        'hi' => [
            'label' => 'Hindi',
            'native' => 'हिन्दी',
            'hreflang' => 'hi',
        ],
        'hi-Latn' => [
            'label' => 'Hinglish',
            'native' => 'Hinglish',
            'hreflang' => 'hi-Latn',
        ],
    ],

    'tagline' => 'Explore Knowledge. Discover More.',

    /*
    | Built-in permissions. The seeder upserts these. They cannot be deleted
    | from the admin panel because routes still check these slugs.
    */
    'permissions' => [
        ['slug' => 'dashboard.view', 'name' => 'View dashboard', 'group' => 'dashboard'],
        ['slug' => 'analytics.view', 'name' => 'View traffic analytics', 'group' => 'analytics'],
        ['slug' => 'users.view', 'name' => 'View users', 'group' => 'users'],
        ['slug' => 'users.create', 'name' => 'Create users', 'group' => 'users'],
        ['slug' => 'users.update', 'name' => 'Update users', 'group' => 'users'],
        ['slug' => 'users.delete', 'name' => 'Delete users', 'group' => 'users'],
        ['slug' => 'roles.view', 'name' => 'View roles', 'group' => 'roles'],
        ['slug' => 'roles.manage', 'name' => 'Manage roles', 'group' => 'roles'],
        ['slug' => 'articles.view', 'name' => 'View articles', 'group' => 'articles'],
        ['slug' => 'articles.create', 'name' => 'Create articles', 'group' => 'articles'],
        ['slug' => 'articles.update', 'name' => 'Update articles', 'group' => 'articles'],
        ['slug' => 'articles.delete', 'name' => 'Delete articles', 'group' => 'articles'],
        ['slug' => 'articles.submit', 'name' => 'Submit articles for review', 'group' => 'articles'],
        ['slug' => 'articles.review', 'name' => 'Review articles', 'group' => 'articles'],
        ['slug' => 'articles.publish', 'name' => 'Publish articles', 'group' => 'articles'],
        ['slug' => 'categories.manage', 'name' => 'Manage categories', 'group' => 'categories'],
        ['slug' => 'tags.manage', 'name' => 'Manage tags', 'group' => 'tags'],
        ['slug' => 'media.manage', 'name' => 'Manage media', 'group' => 'media'],
        ['slug' => 'pages.manage', 'name' => 'Manage pages', 'group' => 'pages'],
        ['slug' => 'builder.manage', 'name' => 'Manage content types & homepage builder', 'group' => 'platform'],
        ['slug' => 'seo.manage', 'name' => 'Manage SEO & redirects', 'group' => 'seo'],
        ['slug' => 'comments.manage', 'name' => 'Manage comments', 'group' => 'comments'],
        ['slug' => 'newsletter.manage', 'name' => 'Manage newsletter', 'group' => 'newsletter'],
        ['slug' => 'contacts.manage', 'name' => 'Manage contact inbox', 'group' => 'contacts'],
        ['slug' => 'leads.manage', 'name' => 'Manage leads & sponsors', 'group' => 'leads'],
        ['slug' => 'ads.manage', 'name' => 'Manage advertisements (AdSense)', 'group' => 'monetization'],
        ['slug' => 'affiliate.manage', 'name' => 'Manage affiliate marketing', 'group' => 'monetization'],
        ['slug' => 'finance.manage', 'name' => 'Manage central financial ledger', 'group' => 'finance'],
        ['slug' => 'cookies.manage', 'name' => 'Manage cookie consent (CMP)', 'group' => 'privacy'],
        ['slug' => 'automations.manage', 'name' => 'Manage modules & automations', 'group' => 'platform'],
        ['slug' => 'settings.manage', 'name' => 'Manage website settings', 'group' => 'settings'],
        ['slug' => 'activity.view', 'name' => 'View activity logs', 'group' => 'activity'],
    ],

];
