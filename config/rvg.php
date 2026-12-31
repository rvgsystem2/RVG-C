<?php

return [
    // false karte hi homepage, About, Services aur Contact purane design par laut jaate hain.
    'new_design' => env('RVG_NEW_DESIGN', true),

    // Har nayi enquiry ka email yahan jata hai. Ek se zyada ho to comma lagaiye.
    'enquiry_email' => env('RVG_ENQUIRY_EMAIL', 'realvictorygroups@gmail.com'),

    // Google aur WhatsApp par share ke liye asli pata. Isme aakhir ka slash nahi.
    'site_url' => env('RVG_SITE_URL', 'https://www.realvictorygroups.com'),

    // Admin panel ke SEO records jo is tareekh ke baad badle gaye, wahi naye pages par lagte hain.
    // Pehle ke records purane design ke liye likhe gaye the.
    'seo_from' => env('RVG_SEO_FROM', '2026-12-31'),
];
