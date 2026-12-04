<?php

/*
 * Profil penulis artikel untuk E-E-A-T (Google) dan rujukan AI.
 * Akun dengan nama generik ("Super Admin", "Admin User", "Editor User") tidak dipercaya mesin pencari/AI,
 * jadi artikel dari akun itu ditampilkan atas nama penulis utama di bawah.
 * Penulis sungguhan dengan nama asli tetap tampil dengan namanya sendiri.
 */
return [
    'default_author' => [
        'name' => 'Muhammad Andi Mubarok',
        'job_title' => 'Founder & Lead System Architect, Scalify Intelligence',
        'bio' => 'Praktisi Sistem Informasi dan arsitektur backend yang membangun website, web app, dan automation untuk ratusan UMKM dan bisnis di Indonesia sejak 2020.',
        'image' => 'images/founder.jpg',
        'url' => '/#ownerprofile',
        'id' => '/#founder', // sama dengan @id Person di JSON-LD beranda
        'same_as' => [
            'https://www.linkedin.com/in/muhammad-andi-mubarok',
        ],
        'knows_about' => [
            'Pembuatan website UMKM',
            'Laravel & arsitektur backend',
            'Automation WhatsApp & media sosial',
            'AI Agent & RAG',
            'SEO teknis',
        ],
    ],

    // Nama akun yang dianggap generik (huruf kecil, dicocokkan per kata).
    'generic_author_words' => ['admin', 'administrator', 'editor', 'user', 'super', 'superadmin', 'test'],
];
