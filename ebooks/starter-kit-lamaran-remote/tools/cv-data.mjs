// Isi contoh untuk 10 template CV (5 profesi × Inggris + Indonesia).
// Semua nama, kontak, perusahaan, dan angka fiktif. Pembeli mengganti dengan datanya sendiri.

export const HEADINGS = {
    en: { summary: 'Summary', skills: 'Skills', experience: 'Experience', education: 'Education', extra: 'Certifications & Projects' },
    id: { summary: 'Ringkasan', skills: 'Keahlian', experience: 'Pengalaman Kerja', education: 'Pendidikan', extra: 'Sertifikasi & Proyek' },
};

export const CVS = [
    {
        slug: 'Customer-Support',
        en: {
            name: 'Dewi Anggraini',
            title: 'Customer Support Specialist · Chat & Email',
            contact: 'Surabaya, Indonesia (GMT+7) · dewi.anggraini@email.com · +62 812-0000-2201 · linkedin.com/in/dewianggraini',
            summary: 'Customer support specialist with 4 years of front-line service experience in banking and e-commerce. Resolve 80+ customer requests a day while keeping a 4.7/5 satisfaction score. Clear in writing, calm under pressure, and available for Australian and Singapore business hours.',
            skills: [
                ['Support', 'Ticket handling, live chat, complaint resolution, FAQ and macro writing'],
                ['Tools', 'Zendesk, Freshdesk, Google Workspace, Slack, Trello'],
                ['Languages', 'Indonesian (native), English (professional working proficiency)'],
            ],
            jobs: [
                { role: 'Customer Service Representative', org: 'PT Contoh Belanja Online, Surabaya (hybrid)', date: 'Mar 2023 – Present', bullets: [
                    'Handle 80+ chat and email tickets a day for an online store with 40,000 monthly orders.',
                    'Keep a 4.7/5 customer satisfaction score for 6 straight quarters.',
                    'Wrote 25 reply templates that cut average first response time from 9 to 4 minutes.',
                ] },
                { role: 'Bank Teller', org: 'PT Bank Contoh Nusantara, Surabaya', date: 'Jan 2021 – Feb 2023', bullets: [
                    'Processed 120+ transactions a day with zero cash discrepancies for 18 months.',
                    'Trained 3 new tellers on service standards and the transaction system.',
                ] },
            ],
            education: [['Bachelor of Economics, Accounting', 'Universitas Contoh Surabaya · GPA 3.41/4.00', '2020']],
            extra: ['Customer Service Fundamentals, online course with final project (2026)', 'Practice project: 30-article help center for a mock e-commerce store (Notion)'],
        },
        id: {
            name: 'Dewi Anggraini',
            title: 'Customer Support Specialist · Chat & Email',
            contact: 'Surabaya, Indonesia · dewi.anggraini@email.com · +62 812-0000-2201 · linkedin.com/in/dewianggraini',
            summary: 'Customer support dengan 4 tahun pengalaman melayani pelanggan di perbankan dan e-commerce. Menangani 80+ permintaan pelanggan per hari dengan skor kepuasan 4,7/5. Komunikatif secara tertulis, tenang menghadapi komplain, dan terbiasa bekerja dengan target.',
            skills: [
                ['Layanan', 'Penanganan tiket, live chat, penyelesaian komplain, penulisan FAQ dan template balasan'],
                ['Aplikasi', 'Zendesk, Freshdesk, Google Workspace, Slack, Trello'],
                ['Bahasa', 'Indonesia (aktif), Inggris (aktif untuk pekerjaan)'],
            ],
            jobs: [
                { role: 'Customer Service Representative', org: 'PT Contoh Belanja Online, Surabaya (hybrid)', date: 'Mar 2023 – Sekarang', bullets: [
                    'Menangani 80+ tiket chat dan email per hari untuk toko online dengan 40.000 pesanan per bulan.',
                    'Menjaga skor kepuasan pelanggan 4,7/5 selama 6 kuartal berturut-turut.',
                    'Menyusun 25 template balasan yang mempercepat waktu respons pertama dari 9 menjadi 4 menit.',
                ] },
                { role: 'Teller', org: 'PT Bank Contoh Nusantara, Surabaya', date: 'Jan 2021 – Feb 2023', bullets: [
                    'Memproses 120+ transaksi per hari tanpa selisih kas selama 18 bulan.',
                    'Melatih 3 teller baru tentang standar layanan dan sistem transaksi.',
                ] },
            ],
            education: [['S1 Akuntansi', 'Universitas Contoh Surabaya · IPK 3,41', '2020']],
            extra: ['Kursus online Customer Service Fundamentals dengan proyek akhir (2026)', 'Proyek latihan: pusat bantuan 30 artikel untuk toko online fiktif (Notion)'],
        },
    },
    {
        slug: 'Virtual-Assistant',
        en: {
            name: 'Fajar Nugroho',
            title: 'Virtual Assistant · Inbox, Calendar & Data',
            contact: 'Yogyakarta, Indonesia (GMT+7) · fajar.nugroho@email.com · +62 813-0000-4410 · fajarnugroho.notion.site',
            summary: 'Organized business administration graduate with 2 years of part-time admin experience. Keep schedules, inboxes, files, and spreadsheets tidy for busy people. Fast typist (65 WPM), fluent in Google Workspace, and available 6 AM–2 PM WIB to overlap with Australian clients.',
            skills: [
                ['Admin', 'Inbox management, calendar scheduling, data entry, travel research, meeting notes'],
                ['Tools', 'Google Workspace, Microsoft Excel, Trello, Canva, Calendly, Notion'],
                ['Languages', 'Indonesian (native), English (professional working proficiency)'],
            ],
            jobs: [
                { role: 'Part-time Administrative Assistant', org: 'Faculty of Economics, Universitas Contoh Yogyakarta', date: 'Aug 2023 – Jul 2025', bullets: [
                    'Scheduled 40+ meetings a month for 6 lecturers using a shared Google Calendar.',
                    'Digitized 2,500 student records into Google Sheets, making files searchable in seconds.',
                    'Answered 30+ student emails a day using ready-to-use reply templates.',
                ] },
                { role: 'Secretary, Student Entrepreneurship Club', org: 'Universitas Contoh Yogyakarta', date: '2022 – 2024', bullets: [
                    'Ran the club Trello board and weekly online meetings for 25 members.',
                    'Organized a 3-day online bazaar with 18 student sellers and 1,200 visitors.',
                ] },
            ],
            education: [['Bachelor of Business Administration', 'Universitas Contoh Yogyakarta · GPA 3.64/4.00', '2025']],
            extra: ['VA portfolio (Notion): inbox cleanup demo, weekly calendar template, travel itinerary sample', 'Google Workspace productivity course (online, 2025)'],
            educationFirst: true,
        },
        id: {
            name: 'Fajar Nugroho',
            title: 'Virtual Assistant · Email, Jadwal & Data',
            contact: 'Yogyakarta, Indonesia · fajar.nugroho@email.com · +62 813-0000-4410 · fajarnugroho.notion.site',
            summary: 'Lulusan administrasi bisnis dengan 2 tahun pengalaman admin paruh waktu. Terbiasa merapikan jadwal, email, dokumen, dan spreadsheet untuk orang yang sibuk. Mengetik cepat (65 kata per menit) dan mahir Google Workspace.',
            skills: [
                ['Administrasi', 'Pengelolaan email, penjadwalan, input data, riset perjalanan, notulen rapat'],
                ['Aplikasi', 'Google Workspace, Microsoft Excel, Trello, Canva, Calendly, Notion'],
                ['Bahasa', 'Indonesia (aktif), Inggris (aktif untuk pekerjaan)'],
            ],
            jobs: [
                { role: 'Asisten Administrasi Paruh Waktu', org: 'Fakultas Ekonomi, Universitas Contoh Yogyakarta', date: 'Agu 2023 – Jul 2025', bullets: [
                    'Menjadwalkan 40+ rapat per bulan untuk 6 dosen lewat Google Calendar bersama.',
                    'Mendigitalkan 2.500 data mahasiswa ke Google Sheets sehingga bisa dicari dalam hitungan detik.',
                    'Membalas 30+ email mahasiswa per hari dengan template balasan.',
                ] },
                { role: 'Sekretaris, UKM Kewirausahaan', org: 'Universitas Contoh Yogyakarta', date: '2022 – 2024', bullets: [
                    'Mengelola papan Trello dan rapat online mingguan untuk 25 anggota.',
                    'Menyelenggarakan bazar online 3 hari dengan 18 penjual dan 1.200 pengunjung.',
                ] },
            ],
            education: [['S1 Administrasi Bisnis', 'Universitas Contoh Yogyakarta · IPK 3,64', '2025']],
            extra: ['Portofolio VA (Notion): contoh merapikan inbox, template jadwal mingguan, contoh itinerary', 'Kursus produktivitas Google Workspace (online, 2025)'],
            educationFirst: true,
        },
    },
    {
        slug: 'Content-Writer',
        en: {
            name: 'Maya Sari Hutapea',
            title: 'SEO Content Writer · B2B SaaS & Fintech',
            contact: 'Medan, Indonesia (GMT+7) · maya.hutapea@email.com · +62 811-0000-7788 · mayahutapea.com/portfolio',
            summary: 'SEO content writer with 5 years of experience creating long-form content for SaaS and fintech brands in the US and Southeast Asia. Articles ranked on Google page one for 40+ target keywords. Work independently from brief to publish with Notion, Ahrefs, and WordPress.',
            skills: [
                ['Writing', 'Blog posts, landing pages, case studies, email newsletters'],
                ['SEO', 'Keyword research, on-page SEO, content briefs, internal linking'],
                ['Tools', 'Ahrefs, Google Search Console, WordPress, Grammarly, Notion'],
            ],
            jobs: [
                { role: 'Freelance Content Writer', org: 'Self-employed · clients in the US, Singapore, and Indonesia', date: 'Jun 2022 – Present', bullets: [
                    'Write 8–10 long-form articles a month for 4 retained B2B SaaS clients.',
                    'Grew organic traffic for a US accounting software blog from 6,000 to 21,000 monthly visits in 10 months.',
                    'Built a content brief template that cut client revision rounds from 3 to 1.',
                ] },
                { role: 'Content Writer', org: 'PT Contoh Fintech Indonesia, Jakarta (remote)', date: 'Feb 2020 – May 2022', bullets: [
                    'Published 150+ personal finance articles that reached 1.2 million readers in total.',
                    'Worked async with editors through Google Docs comments and Slack.',
                ] },
            ],
            education: [['Bachelor of Arts, English Literature', 'Universitas Contoh Sumatera Utara', '2019']],
            extra: ['HubSpot Content Marketing Certification (2025)', 'Google Analytics Certification (2025)'],
        },
        id: {
            name: 'Maya Sari Hutapea',
            title: 'SEO Content Writer · B2B SaaS & Fintech',
            contact: 'Medan, Indonesia · maya.hutapea@email.com · +62 811-0000-7788 · mayahutapea.com/portfolio',
            summary: 'Penulis konten SEO dengan 5 tahun pengalaman menulis artikel panjang untuk brand SaaS dan fintech di Amerika Serikat dan Asia Tenggara. Artikel saya masuk halaman pertama Google untuk 40+ kata kunci target. Terbiasa bekerja mandiri dari brief sampai publikasi.',
            skills: [
                ['Penulisan', 'Artikel blog, landing page, studi kasus, newsletter email'],
                ['SEO', 'Riset kata kunci, SEO on-page, content brief, internal linking'],
                ['Aplikasi', 'Ahrefs, Google Search Console, WordPress, Grammarly, Notion'],
            ],
            jobs: [
                { role: 'Content Writer Lepas', org: 'Mandiri · klien di AS, Singapura, dan Indonesia', date: 'Jun 2022 – Sekarang', bullets: [
                    'Menulis 8–10 artikel panjang per bulan untuk 4 klien tetap B2B SaaS.',
                    'Menaikkan trafik organik blog software akuntansi asal AS dari 6.000 menjadi 21.000 kunjungan per bulan dalam 10 bulan.',
                    'Membuat template content brief yang memangkas revisi klien dari 3 kali menjadi 1 kali.',
                ] },
                { role: 'Content Writer', org: 'PT Contoh Fintech Indonesia, Jakarta (remote)', date: 'Feb 2020 – Mei 2022', bullets: [
                    'Menerbitkan 150+ artikel keuangan pribadi dengan total 1,2 juta pembaca.',
                    'Bekerja jarak jauh dengan editor lewat komentar Google Docs dan Slack.',
                ] },
            ],
            education: [['S1 Sastra Inggris', 'Universitas Contoh Sumatera Utara', '2019']],
            extra: ['HubSpot Content Marketing Certification (2025)', 'Google Analytics Certification (2025)'],
        },
    },
    {
        slug: 'Social-Media',
        en: {
            name: 'Nadia Putri Ramadhani',
            title: 'Social Media Specialist · Instagram, TikTok & Community',
            contact: 'Makassar, Indonesia (GMT+8) · nadia.ramadhani@email.com · +62 821-0000-5590 · linkedin.com/in/nadiaramadhani',
            summary: 'Social media specialist with 3 years of experience growing small business accounts on Instagram and TikTok. Grew a TikTok account from zero to 48,000 followers in 8 months with a weekly content system. Data-driven, organized, and used to working with clients in other time zones.',
            skills: [
                ['Social', 'Content calendars, short-form video, community management, paid boosts'],
                ['Analytics', 'Meta Business Suite, TikTok Analytics, Google Sheets dashboards'],
                ['Tools', 'CapCut, Canva, Later, Notion'],
            ],
            jobs: [
                { role: 'Social Media Manager (Contract)', org: 'Contoh Skincare, Singapore · remote', date: 'Apr 2024 – Present', bullets: [
                    'Plan and publish 20 posts a month across Instagram and TikTok for the Southeast Asian market.',
                    'Raised average engagement rate from 1.8% to 4.6% by testing hooks and posting times.',
                    'Send a monthly performance report with 3 clear next steps to the marketing lead.',
                ] },
                { role: 'Founder & Social Media Lead', org: 'Kue Contoh Makassar (family home bakery)', date: 'Jan 2022 – Mar 2024', bullets: [
                    'Grew Instagram from 900 to 12,000 followers; 60% of orders came from Instagram DMs.',
                    'Built a TikTok account from zero to 48,000 followers in 8 months.',
                ] },
            ],
            education: [['Bachelor of Communication Science', 'Universitas Contoh Makassar', '2021']],
            extra: ['Meta Certified Digital Marketing Associate (2025)'],
        },
        id: {
            name: 'Nadia Putri Ramadhani',
            title: 'Social Media Specialist · Instagram, TikTok & Komunitas',
            contact: 'Makassar, Indonesia · nadia.ramadhani@email.com · +62 821-0000-5590 · linkedin.com/in/nadiaramadhani',
            summary: 'Social media specialist dengan 3 tahun pengalaman menumbuhkan akun bisnis di Instagram dan TikTok. Membangun akun TikTok dari nol sampai 48.000 pengikut dalam 8 bulan dengan sistem konten mingguan. Berbasis data, rapi, dan terbiasa bekerja dengan klien jarak jauh.',
            skills: [
                ['Media sosial', 'Kalender konten, video pendek, pengelolaan komunitas, iklan berbayar sederhana'],
                ['Analitik', 'Meta Business Suite, TikTok Analytics, dashboard Google Sheets'],
                ['Aplikasi', 'CapCut, Canva, Later, Notion'],
            ],
            jobs: [
                { role: 'Social Media Manager (Kontrak)', org: 'Contoh Skincare, Singapura · remote', date: 'Apr 2024 – Sekarang', bullets: [
                    'Merencanakan dan menerbitkan 20 konten per bulan di Instagram dan TikTok untuk pasar Asia Tenggara.',
                    'Menaikkan rata-rata engagement rate dari 1,8% menjadi 4,6% lewat uji coba hook dan jam unggah.',
                    'Mengirim laporan performa bulanan berisi 3 rekomendasi langkah berikutnya.',
                ] },
                { role: 'Pendiri & Pengelola Media Sosial', org: 'Kue Contoh Makassar (usaha kue rumahan keluarga)', date: 'Jan 2022 – Mar 2024', bullets: [
                    'Menumbuhkan Instagram dari 900 menjadi 12.000 pengikut; 60% pesanan datang dari DM Instagram.',
                    'Membangun akun TikTok dari nol sampai 48.000 pengikut dalam 8 bulan.',
                ] },
            ],
            education: [['S1 Ilmu Komunikasi', 'Universitas Contoh Makassar', '2021']],
            extra: ['Meta Certified Digital Marketing Associate (2025)'],
        },
    },
    {
        slug: 'Graphic-Designer',
        en: {
            name: 'Bayu Pratama',
            title: 'Graphic Designer · Brand Identity & Social Media',
            contact: 'Denpasar, Indonesia (GMT+8) · bayu.pratama@email.com · +62 819-0000-3321 · behance.net/bayupratama',
            summary: 'Graphic designer with 3 years of experience creating brand identities and social media assets for hospitality and lifestyle brands. Delivered 60+ projects for clients in Australia, the Netherlands, and Indonesia. Strong in Figma and Adobe Illustrator, with fast turnaround and clear design rationale.',
            skills: [
                ['Design', 'Logo and brand identity, social media templates, packaging, presentation decks'],
                ['Tools', 'Figma, Adobe Illustrator, Photoshop, InDesign, Canva Pro'],
                ['Collaboration', 'Slack, Loom, Trello'],
            ],
            jobs: [
                { role: 'Freelance Graphic Designer', org: 'Self-employed · 4.9/5 average client rating', date: 'Jan 2023 – Present', bullets: [
                    'Designed brand identities for 14 cafés and villas in Bali and Australia.',
                    'Created a 120-template Instagram kit that saves a client 5 hours of design work a week.',
                    'Explain design choices through short Loom videos, reducing revision rounds.',
                ] },
                { role: 'Junior Graphic Designer', org: 'Contoh Creative Studio, Denpasar', date: 'Mar 2021 – Dec 2022', bullets: [
                    'Produced 40+ social media designs a week for 6 hospitality clients.',
                    'Designed menus and signage for a resort group with 5 locations.',
                ] },
            ],
            education: [['Diploma III (Associate Degree), Visual Communication Design', 'Politeknik Contoh Bali', '2021']],
            extra: ['Rebrand of a Bali surf school: logo, website visuals, merchandise (link in portfolio)', 'Packaging for a Melbourne coffee roaster: 4 bag designs (link in portfolio)'],
        },
        id: {
            name: 'Bayu Pratama',
            title: 'Desainer Grafis · Identitas Brand & Media Sosial',
            contact: 'Denpasar, Indonesia · bayu.pratama@email.com · +62 819-0000-3321 · behance.net/bayupratama',
            summary: 'Desainer grafis dengan 3 tahun pengalaman membuat identitas brand dan materi media sosial untuk bisnis hospitality dan lifestyle. Menyelesaikan 60+ proyek untuk klien di Australia, Belanda, dan Indonesia. Mahir Figma dan Adobe Illustrator, cepat, dan bisa menjelaskan alasan setiap pilihan desain.',
            skills: [
                ['Desain', 'Logo dan identitas brand, template media sosial, kemasan, slide presentasi'],
                ['Aplikasi', 'Figma, Adobe Illustrator, Photoshop, InDesign, Canva Pro'],
                ['Kolaborasi', 'Slack, Loom, Trello'],
            ],
            jobs: [
                { role: 'Desainer Grafis Lepas', org: 'Mandiri · rata-rata rating klien 4,9/5', date: 'Jan 2023 – Sekarang', bullets: [
                    'Merancang identitas brand untuk 14 kafe dan vila di Bali dan Australia.',
                    'Membuat 120 template Instagram yang menghemat 5 jam kerja desain klien per minggu.',
                    'Menjelaskan pilihan desain lewat video Loom singkat sehingga revisi berkurang.',
                ] },
                { role: 'Junior Graphic Designer', org: 'Contoh Creative Studio, Denpasar', date: 'Mar 2021 – Des 2022', bullets: [
                    'Membuat 40+ desain media sosial per minggu untuk 6 klien hospitality.',
                    'Merancang menu dan papan petunjuk untuk grup resor dengan 5 lokasi.',
                ] },
            ],
            education: [['D3 Desain Komunikasi Visual', 'Politeknik Contoh Bali', '2021']],
            extra: ['Rebranding sekolah selancar di Bali: logo, visual website, merchandise (link di portofolio)', 'Kemasan untuk roaster kopi di Melbourne: 4 desain kemasan (link di portofolio)'],
        },
    },
];
