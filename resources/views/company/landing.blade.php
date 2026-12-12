@extends('layouts.app')

@section('meta_tags')
<title>Jasa Pembuatan Website Profesional & Web App | Scalify Intelligence</title>
<meta name="title" content="Jasa Pembuatan Website Profesional & Web App | Scalify Intelligence" />
<meta name="description" content="Jasa pembuatan website &amp; web app terintegrasi Shopee, Tokopedia, Shopify, WhatsApp, Instagram, Facebook, Threads, TikTok &amp; Telegram dalam satu sistem." />
<meta name="keywords" content="jasa pembuatan website, jasa bikin website, jasa company profile, jasa landing page, jasa web app laravel, website umkm, jasa toko online, integrasi shopee tokopedia shopify, integrasi omnichannel, integrasi whatsapp instagram facebook tiktok threads telegram, chatbot whatsapp ai, aplikasi skripsi k-means c4.5 spk" />
<meta name="author" content="Scalify Intelligence" />
<meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1" />
<meta name="language" content="Indonesian" />
<meta name="geo.region" content="ID-JK" />
<meta name="geo.placename" content="Jakarta" />
<link rel="alternate" hreflang="id-ID" href="{{ url('/') }}" />
<link rel="alternate" hreflang="x-default" href="{{ url('/') }}" />

{{-- Open Graph / Facebook / WhatsApp --}}
<meta property="og:type" content="website" />
<meta property="og:locale" content="id_ID" />
<meta property="og:url" content="{{ url()->current() }}" />
<meta property="og:site_name" content="Scalify Intelligence" />
<meta property="og:title" content="Jasa Pembuatan Website Profesional & Web App | Scalify Intelligence" />
<meta property="og:description" content="Website company profile, landing page, toko online & web app kustom untuk UMKM dan bisnis Indonesia. Gratis domain, hosting & SSL." />
<meta property="og:image" content="{{ asset('og-image.png') }}" />
<meta property="og:image:width" content="1200" />
<meta property="og:image:height" content="630" />
<meta property="og:image:alt" content="Scalify Intelligence — Jasa Pembuatan Website & Web App" />

{{-- Twitter --}}
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:url" content="{{ url()->current() }}" />
<meta name="twitter:title" content="Jasa Pembuatan Website Profesional & Web App | Scalify Intelligence" />
<meta name="twitter:description" content="Website company profile, landing page, toko online & web app kustom untuk UMKM dan bisnis Indonesia. Gratis domain, hosting & SSL." />
<meta name="twitter:image" content="{{ asset('og-image.png') }}" />

{{-- JSON-LD: node #organization digabung dengan Organization di layouts.app (satu entitas bisnis untuk Google); FAQPage harus sama persis dengan FAQ yang tampil di halaman --}}
@verbatim
<script type="application/ld+json">
    {
        "@context": "https://schema.org"
        , "@graph": [{
                "@type": [
                    "Organization"
                    , "ProfessionalService"
                ]
                , "@id": "https://scalifyintellegence.my.id/#organization"
                , "name": "Scalify Intelligence"
                , "url": "https://scalifyintellegence.my.id"
                , "logo": {
                    "@type": "ImageObject"
                    , "url": "https://scalifyintellegence.my.id/scalify.png"
                }
                , "image": "https://scalifyintellegence.my.id/og-image.png"
                , "description": "Digital agency Indonesia untuk jasa pembuatan website company profile, landing page, toko online, web application & SaaS kustom, chatbot WhatsApp AI, serta implementasi sistem berbasis metode data science (K-Means, C4.5, SPK, RAG)."
                , "telephone": "+6285221694067"
                , "email": "sales@scalifyintellegence.my.id"
                , "priceRange": "Rp700.000 - Rp3.000.000"
                , "address": {
                    "@type": "PostalAddress"
                    , "addressLocality": "Jakarta"
                    , "addressRegion": "DKI Jakarta"
                    , "addressCountry": "ID"
                }
                , "areaServed": {
                    "@type": "Country"
                    , "name": "Indonesia"
                }
                , "openingHours": "Mo-Su 00:00-23:59"
                , "foundingDate": "2020"
                , "contactPoint": [{
                        "@type": "ContactPoint"
                        , "telephone": "+6287761036385"
                        , "contactType": "sales"
                        , "availableLanguage": [
                            "Indonesian"
                            , "English"
                        ]
                    }
                    , {
                        "@type": "ContactPoint"
                        , "telephone": "+6285221694067"
                        , "contactType": "customer service"
                        , "availableLanguage": [
                            "Indonesian"
                            , "English"
                        ]
                    }
                ]
                , "founder": {
                    "@id": "https://scalifyintellegence.my.id/#founder"
                }
                , "knowsAbout": [
                    "Jasa pembuatan website"
                    , "Landing page"
                    , "Integrasi marketplace Shopee, Tokopedia & Shopify"
                    , "Integrasi WhatsApp, Instagram, Facebook, Threads, TikTok & Telegram"
                    , "Sistem omnichannel terintegrasi"
                    , "Laravel"
                    , "Web application"
                    , "SaaS"
                    , "WhatsApp AI chatbot"
                    , "K-Means Clustering"
                    , "Decision Tree C4.5"
                    , "Sistem Pendukung Keputusan (SAW, TOPSIS, AHP)"
                    , "RAG"
                ]
                , "hasOfferCatalog": {
                    "@type": "OfferCatalog"
                    , "name": "Katalog Layanan Pembuatan Website & Sistem Cerdas"
                    , "itemListElement": [{
                            "@type": "Offer"
                            , "itemOffered": {
                                "@type": "Service"
                                , "name": "Integrasi Sistem Omnichannel (Marketplace, Sosial Media & Chat)"
                                , "description": "Menghubungkan Shopee, Tokopedia, Shopify, website, WhatsApp, Instagram, Facebook, Threads, TikTok, dan Telegram ke satu sistem: sinkron stok & pesanan, inbox chat terpadu, posting konten serentak, dan laporan di satu dashboard."
                            }
                        }
                        , {
                            "@type": "Offer"
                            , "itemOffered": {
                                "@type": "Service"
                                , "name": "Jasa Pembuatan Company Profile & Landing Page"
                                , "description": "Website representasi bisnis profesional dan landing page berkecepatan tinggi untuk konversi iklan Google Ads & Meta Ads."
                            }
                        }
                        , {
                            "@type": "Offer"
                            , "itemOffered": {
                                "@type": "Service"
                                , "name": "Jasa Pembuatan Toko Online / E-Commerce"
                                , "description": "Toko online dengan payment gateway otomatis, cek ongkir, dan notifikasi WhatsApp."
                            }
                        }
                        , {
                            "@type": "Offer"
                            , "itemOffered": {
                                "@type": "Service"
                                , "name": "Jasa Pembuatan Web Application & SaaS Kustom"
                                , "description": "Sistem kasir POS multi-outlet, portal multi-tenant, dan sistem manajemen operasional perusahaan."
                            }
                        }
                        , {
                            "@type": "Offer"
                            , "itemOffered": {
                                "@type": "Service"
                                , "name": "Implementasi Sistem Berbasis Metode (K-Means, C4.5, SPK)"
                                , "description": "Website dan aplikasi berbasis algoritma data science: clustering K-Means, klasifikasi C4.5, dan Sistem Pendukung Keputusan (SAW, TOPSIS, AHP) untuk bisnis dan riset akademik/skripsi."
                            }
                        }
                        , {
                            "@type": "Offer"
                            , "itemOffered": {
                                "@type": "Service"
                                , "name": "Integrasi WhatsApp AI Agent Automation (Flowise & RAG)"
                                , "description": "Chatbot AI 24/7 yang membalas chat pelanggan otomatis berdasarkan SOP dan dokumen knowledge base."
                            }
                        }
                    ]
                }
            }
            , {
                "@type": "WebPage"
                , "@id": "https://scalifyintellegence.my.id/#webpage"
                , "url": "https://scalifyintellegence.my.id/"
                , "name": "Jasa Pembuatan Website Profesional & Web App | Scalify Intelligence"
                , "inLanguage": "id-ID"
                , "isPartOf": {
                    "@id": "https://scalifyintellegence.my.id/#website"
                }
                , "about": {
                    "@id": "https://scalifyintellegence.my.id/#organization"
                }
                , "primaryImageOfPage": {
                    "@type": "ImageObject"
                    , "url": "https://scalifyintellegence.my.id/og-image.png"
                }
                , "description": "Jasa pembuatan website company profile, landing page, toko online & web app Laravel untuk UMKM dan bisnis. Gratis domain, hosting & SSL."
            }
            , {
                "@type": "FAQPage"
                , "@id": "https://scalifyintellegence.my.id/#faq"
                , "mainEntity": [{
                        "@type": "Question"
                        , "name": "Apa saja jenis website yang bisa dibuat di Scalify Intelligence?"
                        , "acceptedAnswer": {
                            "@type": "Answer"
                            , "text": "Kami melayani Company Profile, Landing Page Iklan (Meta Ads & Google Ads), Toko Online / E-Commerce dengan payment gateway otomatis (Midtrans/Xendit) dan cek ongkir, Web Application & SaaS kustom (dashboard internal, POS kasir, portal multi-tenant), serta WhatsApp AI Automation berbasis dokumen SOP / knowledge base."
                        }
                    }
                    , {
                        "@type": "Question"
                        , "name": "Apakah Scalify bisa mengintegrasikan marketplace dan sosial media ke satu sistem?"
                        , "acceptedAnswer": {
                            "@type": "Answer"
                            , "text": "Bisa. Kami menghubungkan Shopee, Tokopedia, Shopify, dan website Anda sehingga stok dan pesanan tersinkron otomatis, serta WhatsApp, Instagram, Facebook, Threads, TikTok, dan Telegram sehingga chat masuk ke satu inbox dengan bot AI dan konten bisa diposting serentak. Semua dipantau dari satu dashboard."
                        }
                    }
                    , {
                        "@type": "Question"
                        , "name": "Apakah Scalify melayani pembuatan website & sistem dengan implementasi metode ilmiah / skripsi / riset?"
                        , "acceptedAnswer": {
                            "@type": "Answer"
                            , "text": "Ya. Kami mengimplementasikan Data Mining & Machine Learning (K-Means Clustering, C4.5, Naive Bayes, Random Forest, Regresi Linier), Sistem Pendukung Keputusan (SAW, TOPSIS, AHP, WP, SMART), Generative AI & NLP (RAG, Flowise AI, integrasi LLM dan WhatsApp API), dengan backend Laravel, Python, atau Node.js dan database MySQL/PostgreSQL."
                        }
                    }
                    , {
                        "@type": "Question"
                        , "name": "Berapa lama proses pengerjaan website hingga siap live?"
                        , "acceptedAnswer": {
                            "@type": "Answer"
                            , "text": "Landing Page & Company Profile selesai 3–7 hari kerja. Toko Online / Web App standar 7–14 hari kerja. Sistem kustom, Web App SaaS, atau sistem berbasis metode 14–30 hari kerja dengan tahapan milestone."
                        }
                    }
                    , {
                        "@type": "Question"
                        , "name": "Apakah sudah termasuk domain, cloud hosting, dan garansi resmi?"
                        , "acceptedAnswer": {
                            "@type": "Answer"
                            , "text": "Sudah all-in. Setiap paket pembuatan website sudah termasuk gratis domain (.com / .my.id / .id), Cloud Server VPS, sertifikat SSL HTTPS, serta garansi pemeliharaan & perbaikan bug selama masa kontrak aktif."
                        }
                    }
                    , {
                        "@type": "Question"
                        , "name": "Bagaimana cara memulai konsultasi proyek saya?"
                        , "acceptedAnswer": {
                            "@type": "Answer"
                            , "text": "Hubungi kami via WhatsApp di +62 852-2169-4067. Tim kami siap berdiskusi mengenai kebutuhan fitur, desain, jadwal pengerjaan, hingga penawaran harga."
                        }
                    }
                ]
            }
        ]
    }

</script>
@endverbatim
@endsection

@section('content')
<div data-motion>

    {{-- 1. Hero Section & 4 Key Stats --}}
    @include('company.partials.hero')

    {{-- 1b. Integrasi Sistem Terpadu: marketplace + sosial media + chat jadi satu sistem (keunggulan utama) --}}
    @include('company.partials.integrations')

    {{-- 2. Kenapa Pilih Scalify (Value Proposition) --}}
    @include('company.partials.why_us')

    {{-- 3. Katalog Solusi Website Kami (6 Layanan Utama) --}}
    @include('company.partials.solutions')

    {{-- Website per jenis usaha (halaman SEO calon klien) --}}
    @include('company.partials.niches')

    {{-- 4. Tech Stack & Infrastruktur Marquee --}}
    @include('company.partials.tech_stack')

    {{-- 5. Solusi Cerdas & Rekayasa Sistem (Services Sticky) --}}
    @include('company.partials.services')

    {{-- 8. Paket Layanan & Harga --}}
    @include('company.partials.pricing')
    {{-- PROMO VIRAL: GOOGLE REVIEW CARD CUMA RP 20.000
@include('company.partials.google_card_promo') --}}

    {{-- 9. Showcase 4 Produk SaaS Nyata Live & Berjalan --}}
    @include('company.partials.products_live')
    {{-- 6. Katalog Portofolio Video Carousel --}}
    @include('company.partials.portfolio')

    {{-- 7. Profil Founder & Lead System Architect (Track Record Nasional) --}}
    @include('company.partials.owner_profile')

    {{-- 10. FAQ (Frequently Asked Questions) untuk Bisnis & Mahasiswa/Riset --}}
    @include('company.partials.faq')

    {{-- 11. Call to Action (CTA) --}}
    @include('company.partials.cta')
</div>

@endsection
