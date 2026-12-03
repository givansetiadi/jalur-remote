// Isi cover letter, email, dan profil LinkedIn. Teks di dalam [kurung siku] = ganti dengan datamu (disorot kuning di Word).

export const COVER_LETTERS = [
    {
        title: 'Customer Support Specialist',
        note: 'Cocok untuk posisi customer support, customer success, atau live chat agent.',
        body: [
            'Dear [Hiring Manager Name],',
            'I am applying for the [Customer Support Specialist] role at [Company]. Your customers deserve fast, friendly answers, and that is exactly what I have delivered for the past [4] years.',
            'At [PT Contoh Belanja Online], I handle [80+] chat and email tickets a day and keep a [4.7/5] customer satisfaction score. I also wrote [25] reply templates that cut our first response time from [9] to [4] minutes. I am comfortable with [Zendesk], Slack, and Google Workspace, and I am used to writing clear, calm replies to frustrated customers.',
            'I noticed that [Company] supports customers in [Australia and Southeast Asia]. I am based in Indonesia (GMT+7) and can work [Australian business hours] consistently.',
            'I would love to bring the same care to your support team. Thank you for your time, and I look forward to hearing from you.',
            'Best regards,\n[Your Name]\n[Email] · [Phone with +62] · [LinkedIn URL]',
        ],
    },
    {
        title: 'Virtual Assistant',
        note: 'Cocok untuk VA, executive assistant, admin assistant, atau operations assistant.',
        body: [
            'Dear [Client or Hiring Manager Name],',
            'Busy [founders / agents / coaches] lose hours every week to email, scheduling, and scattered files. I would like to take that work off your plate as your [Virtual Assistant] at [Company].',
            'For the past [2] years, I have supported [6 lecturers] as a part-time administrative assistant. I scheduled [40+] meetings a month, answered [30+] emails a day with reply templates, and moved [2,500] records into a searchable Google Sheet. I work daily with Google Workspace, Trello, Calendly, and Notion.',
            'I am organized, quick to respond, and comfortable working on my own. I am based in Indonesia (GMT+7) and available [6 AM–2 PM WIB], which overlaps with [Australian mornings].',
            'You can see sample work, including an inbox cleanup and a weekly calendar system, here: [portfolio link]. I would be happy to start with a short paid trial task.',
            'Kind regards,\n[Your Name]\n[Email] · [Phone with +62] · [Portfolio URL]',
        ],
    },
    {
        title: 'Content Writer',
        note: 'Cocok untuk content writer, copywriter, SEO writer, atau blog writer.',
        body: [
            'Dear [Hiring Manager Name],',
            'I enjoyed your recent article on [topic from their blog]. It is the kind of practical, reader-first content I write every week, and I would love to do it for [Company] as your [Content Writer].',
            'Over the past [5] years, I have written long-form content for [B2B SaaS and fintech] brands. For one US client, my articles grew organic traffic from [6,000] to [21,000] monthly visits in [10] months, and [40+] of my articles rank on Google page one. I handle the full process, from keyword research and briefs to editing and publishing in [WordPress].',
            'I work independently, meet deadlines, and communicate clearly through comments and short updates. I am based in Indonesia (GMT+7) and used to working async with editors in [the US and Singapore].',
            'You can read three relevant samples here: [link 1], [link 2], [link 3]. Thank you for considering my application.',
            'Best regards,\n[Your Name]\n[Email] · [Portfolio URL]',
        ],
    },
    {
        title: 'Social Media Specialist',
        note: 'Cocok untuk social media specialist, content creator, atau community manager.',
        body: [
            'Dear [Hiring Manager Name],',
            'I have been following [Company] on [Instagram], and I love how [specific thing they do well]. I see an opportunity to grow it even further with [short-form video], and I would like to help as your [Social Media Specialist].',
            'In the past [3] years, I have grown small business accounts with simple, repeatable content systems. I built a TikTok account from zero to [48,000] followers in [8] months, and for a Singapore skincare brand I raised the average engagement rate from [1.8%] to [4.6%] by testing hooks and posting times.',
            'I plan content a month ahead, report results with clear next steps, and work smoothly with remote teams through [Notion and Slack]. I am based in Indonesia (GMT+8).',
            'Here is my portfolio with results for each account: [portfolio link]. I would be glad to share a quick content idea for [Company] in an interview.',
            'Best regards,\n[Your Name]\n[Email] · [Portfolio URL]',
        ],
    },
    {
        title: 'Graphic Designer',
        note: 'Cocok untuk graphic designer, brand designer, atau social media designer.',
        body: [
            'Dear [Hiring Manager Name],',
            'Good design makes a brand easy to remember. I would like to bring that to [Company] as your [Graphic Designer].',
            'For the past [3] years, I have designed brand identities and social media assets for [hospitality and lifestyle] brands, with [60+] projects delivered for clients in [Australia, the Netherlands, and Indonesia]. One recent example: a [120]-template Instagram kit that now saves a client [5] hours of design work every week.',
            'I work mainly in [Figma and Adobe Illustrator]. I explain design decisions with short Loom videos, which keeps feedback clear and revisions low. I am based in Indonesia (GMT+8) and used to collaborating with clients in other time zones.',
            'My portfolio is here: [Behance or website link]. The [project name] case study is closest to what you are looking for.',
            'Thank you for your time. I look forward to talking with you.\n\nBest regards,\n[Your Name]\n[Email] · [Portfolio URL]',
        ],
    },
    {
        title: 'Junior Web Developer',
        note: 'Cocok untuk junior front-end, web developer, atau WordPress developer.',
        body: [
            'Dear [Hiring Manager Name],',
            'I am excited to apply for the [Junior Front-End Developer] role at [Company]. Your product [product name] is something I have [used / studied], and I would love to help build it.',
            'I build with [React, TypeScript, and Next.js]. As a freelancer, I have shipped [5] marketing websites that all score [95+] on Google Lighthouse, and I cut one client\'s page load time from [6.2s] to [1.4s]. I have also merged [4] pull requests to an open-source React component library.',
            'I write clear pull request descriptions, ask questions early, and am comfortable with async work through GitHub, Slack, and [Linear]. I am based in Indonesia (GMT+7).',
            'You can see my code at [GitHub URL] and a live project at [demo URL]. Thank you for considering my application.',
            'Best regards,\n[Your Name]\n[Email] · [GitHub URL] · [Portfolio URL]',
        ],
    },
];

export const EMAILS = [
    {
        title: 'Email lamaran (Inggris)',
        when: 'Saat lowongan meminta lamaran lewat email. CV dan cover letter dilampirkan dalam PDF.',
        subject: 'Application: [Position] – [Your Name]',
        body: [
            'Hi [Hiring Manager Name / Hiring Team],',
            'I would like to apply for the [Position] role I saw on [where you found it]. I bring [number] years of experience in [main skill], and I am available during [their business hours / time zone].',
            'My resume and cover letter are attached. I would be glad to talk at a time that suits you.',
            'Best regards,\n[Your Name]\n[Phone with +62] · [LinkedIn URL]',
        ],
    },
    {
        title: 'Follow-up setelah melamar (Inggris)',
        when: 'Kirim 7–10 hari kerja setelah melamar kalau belum ada kabar. Cukup sekali.',
        subject: 'Following up: [Position] application – [Your Name]',
        body: [
            'Hi [Name],',
            'I applied for the [Position] role on [date] and wanted to follow up. I am still very interested in joining [Company], especially because of [one specific reason].',
            'If it helps, I am happy to share more work samples or answer any questions.',
            'Thank you for your time.\n[Your Name]',
        ],
    },
    {
        title: 'Membalas undangan interview (Inggris)',
        when: 'Selalu tulis jam dalam zona waktu mereka DAN zona waktumu supaya tidak salah jadwal.',
        subject: 'Re: Interview for [Position]',
        body: [
            'Hi [Name],',
            'Thank you for the invitation. I am happy to confirm the interview on [day, date] at [time] [their time zone], which is [time] WIB for me.',
            'If another time works better, I am also available on [option 1] or [option 2] [their time zone].',
            'Looking forward to speaking with you.\n[Your Name]',
        ],
    },
    {
        title: 'Terima kasih setelah interview (Inggris)',
        when: 'Kirim di hari yang sama atau paling lambat besoknya.',
        subject: 'Thank you – [Position] interview',
        body: [
            'Hi [Name],',
            'Thank you for taking the time to talk with me today. I enjoyed learning about [something specific they mentioned], and it made me even more excited about the role.',
            'As we discussed, I believe my experience with [relevant skill or result] would help the team [goal they mentioned].',
            'Please let me know if you need anything else from me.\n\nBest regards,\n[Your Name]',
        ],
    },
    {
        title: 'Follow-up setelah interview (Inggris)',
        when: 'Kalau sudah lewat dari tanggal yang mereka janjikan dan belum ada kabar.',
        subject: 'Checking in: [Position] – [Your Name]',
        body: [
            'Hi [Name],',
            'I hope you are well. I wanted to check in on the [Position] role after our interview on [date]. I am still very interested and happy to provide anything else you need.',
            'Thank you again for your time.\n[Your Name]',
        ],
    },
    {
        title: 'Mundur dari proses dengan sopan (Inggris)',
        when: 'Kalau kamu sudah menerima tawaran lain atau berubah pikiran. Jaga hubungan baik.',
        subject: 'Withdrawing my application – [Position]',
        body: [
            'Hi [Name],',
            'Thank you for considering me for the [Position] role. I have decided to accept another offer, so I would like to withdraw my application.',
            'I really appreciated learning about [Company], and I hope our paths cross again.',
            'Best regards,\n[Your Name]',
        ],
    },
    {
        title: 'Email lamaran (Indonesia)',
        when: 'Untuk perusahaan Indonesia yang membuka posisi remote atau WFH.',
        subject: 'Lamaran [Posisi] – [Nama Lengkap]',
        body: [
            'Yth. Tim Rekrutmen [Nama Perusahaan],',
            'Saya ingin melamar posisi [Posisi] yang saya lihat di [sumber lowongan]. Saya memiliki [jumlah] tahun pengalaman di bidang [bidang], dengan pencapaian terakhir [satu hasil dengan angka].',
            'CV dan portofolio saya lampirkan dalam format PDF. Saya siap mengikuti proses seleksi secara online kapan pun dibutuhkan.',
            'Terima kasih atas waktu dan perhatiannya.\n\nHormat saya,\n[Nama Lengkap]\n[Nomor WhatsApp] · [Link LinkedIn]',
        ],
    },
    {
        title: 'Follow-up lamaran (Indonesia)',
        when: 'Kirim 7–10 hari kerja setelah melamar kalau belum ada kabar.',
        subject: 'Tindak lanjut lamaran [Posisi] – [Nama Lengkap]',
        body: [
            'Yth. Tim Rekrutmen [Nama Perusahaan],',
            'Saya telah mengirimkan lamaran untuk posisi [Posisi] pada [tanggal]. Saya ingin menanyakan perkembangan proses seleksinya, dan menyampaikan bahwa saya masih sangat tertarik bergabung.',
            'Bila diperlukan, saya dengan senang hati mengirimkan contoh kerja tambahan.',
            'Terima kasih.\n\nHormat saya,\n[Nama Lengkap]',
        ],
    },
];

export const LINKEDIN = {
    headline: {
        formula: '[Posisi yang kamu incar] | [Spesialisasi atau industri] | [Bukti atau tools utama]',
        examples: [
            'Customer Support Specialist | E-commerce & SaaS | Zendesk, Live Chat',
            'Virtual Assistant | Inbox, Calendar & CRM | Helping busy founders save 10+ hours a week',
            'SEO Content Writer | B2B SaaS & Fintech | 40+ articles on Google page one',
            'Social Media Specialist | Instagram & TikTok Growth | Short-form video',
            'Graphic Designer | Brand Identity for Hospitality | Figma & Illustrator',
        ],
    },
    about: [
        '[Kalimat 1: siapa kamu dan untuk siapa kamu bekerja.] I help [type of company or client] [solve what problem] through [your main skill].',
        '[Kalimat 2–3: bukti terbaik dengan angka.] In the past [number] years, I have [result 1] and [result 2].',
        '[Kalimat 4: cara kerjamu.] I work [independently / async] with tools like [tool 1], [tool 2], and [tool 3].',
        '[Kalimat 5: lokasi dan ketersediaan.] Based in Indonesia (GMT+7), available for [region] business hours.',
        '[Kalimat 6: ajakan.] Open to [remote full-time roles / freelance projects] in [field]. Message me or email [email].',
    ],
    aboutExample: 'I help e-commerce and SaaS companies keep their customers happy through fast, friendly chat and email support. In the past 4 years, I have handled 80+ tickets a day with a 4.7/5 satisfaction score and wrote 25 reply templates that cut first response time by more than half. I work independently with Zendesk, Slack, and Google Workspace. Based in Indonesia (GMT+7), available for Australian and Singapore business hours. Open to remote customer support roles. Message me here or email dewi.anggraini@email.com.',
    experience: [
        'Judul posisi: pakai judul internasional (lihat ebook CV, kamus istilah).',
        'Nama perusahaan: pilih dari daftar LinkedIn kalau ada, supaya logonya muncul.',
        'Tipe kerja: isi Remote, Hybrid, atau On-site dengan jujur.',
        'Deskripsi: salin 3–5 poin hasil terbaik dari CV-mu. Samakan tanggalnya dengan CV.',
        'Freelance: tulis "Freelance [Bidang]" dengan perusahaan "Self-employed".',
    ],
    checklist: [
        'Foto wajah jelas, latar polos, tersenyum. Tidak perlu jas.',
        'Banner berisi profesi dan tawaranmu (bisa dibuat di Canva).',
        'URL profil diubah jadi pendek: linkedin.com/in/namakamu.',
        'Headline mengikuti rumus di atas, bukan "Fresh graduate looking for job".',
        'About ditulis dalam bahasa Inggris, 5–6 kalimat.',
        'Bagian Featured berisi 2–3 contoh karya atau link portofolio.',
        'Skills: pilih 5 skill teratas yang sama dengan kata kunci lowongan.',
        'Open to Work diaktifkan dengan pilihan "Recruiters only" dan lokasi "Remote".',
        'Lokasi profil: kota + Indonesia. Bahasa profil: English.',
        'Minta 2–3 rekomendasi dari atasan, dosen, atau klien.',
    ],
};
