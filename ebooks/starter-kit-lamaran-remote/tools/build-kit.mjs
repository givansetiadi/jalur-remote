// Membuat semua file Word di Starter Kit Lamaran Remote.
// Pemakaian (dari folder tools):  npm install  lalu  node build-kit.mjs
import fs from 'node:fs';
import path from 'node:path';
import {
    AlignmentType, BorderStyle, Document, Footer, Header, LevelFormat, Packer, PageBreak,
    Paragraph, Tab, TabStopType, TextRun,
} from 'docx';
import { CVS, HEADINGS } from './cv-data.mjs';
import { COVER_LETTERS, EMAILS, LINKEDIN } from './docs-data.mjs';

const OUT = path.resolve(import.meta.dirname, '..', 'kit');
const ACCENT = '2A3AA3';
const MUTED = '6B6A63';
const COPY = '© 2026 Queenova Tech · Instagram @queenovatech · WhatsApp 0819-4746-4105';
const PROPS = {
    creator: 'Queenova Tech',
    lastModifiedBy: 'Queenova Tech',
    description: `Starter Kit Lamaran Remote · Remote Kerja. ${COPY}. Untuk pemakaian pribadi pembeli, dilarang dijual ulang atau disebarluaskan.`,
};

// A4, margin 2 cm.
const PAGE = { size: { width: 11906, height: 16838 }, margin: { top: 1000, bottom: 1000, left: 1134, right: 1134 } };
const TEXT_W = 11906 - 1134 * 2;

const numbering = {
    config: [{
        reference: 'dot',
        levels: [{ level: 0, format: LevelFormat.BULLET, text: '•', alignment: AlignmentType.LEFT, style: { paragraph: { indent: { left: 300, hanging: 220 } } } }],
    }],
};
const styles = {
    default: {
        document: { run: { font: 'Calibri', size: 21 }, paragraph: { spacing: { after: 40, line: 264 } } },
    },
};

/** Teks dengan [penanda] disorot kuning, **tebal**, dan baris baru. */
function runs(text, base = {}) {
    const out = [];
    text.split('\n').forEach((line, li) => {
        line.split(/(\[[^\]]+\]|\*\*[^*]+\*\*)/).filter(Boolean).forEach((part, pi) => {
            const br = li > 0 && pi === 0 ? 1 : 0;
            if (part.startsWith('[')) out.push(new TextRun({ ...base, text: part, highlight: 'yellow', break: br }));
            else if (part.startsWith('**')) out.push(new TextRun({ ...base, text: part.slice(2, -2), bold: true, break: br }));
            else out.push(new TextRun({ ...base, text: part, break: br }));
        });
        if (line === '' && li > 0) out.push(new TextRun({ text: '', break: 1 }));
    });
    return out;
}

const p = (text, opts = {}) => new Paragraph({ children: runs(text, opts.run), spacing: opts.spacing, alignment: opts.alignment, keepNext: opts.keepNext });
const bullet = (text) => new Paragraph({ numbering: { reference: 'dot', level: 0 }, children: runs(text), spacing: { after: 30 } });

function sectionTitle(text) {
    return new Paragraph({
        children: [new TextRun({ text: text.toUpperCase(), bold: true, size: 20, color: '161616' })],
        border: { bottom: { color: '161616', space: 1, style: BorderStyle.SINGLE, size: 6 } },
        spacing: { before: 200, after: 80 },
        keepNext: true,
    });
}

function rowWithDate(left, date, bold = true) {
    return new Paragraph({
        tabStops: [{ type: TabStopType.RIGHT, position: TEXT_W }],
        keepNext: true,
        spacing: { before: 100, after: 10 },
        children: [new TextRun({ text: left, bold }), new TextRun({ children: [new Tab(), date], color: MUTED })],
    });
}

// ---------- CV ----------
function cvDoc(d, lang) {
    const h = HEADINGS[lang];
    const kids = [
        new Paragraph({ children: [new TextRun({ text: d.name, bold: true, size: 40 })], spacing: { after: 20 } }),
        new Paragraph({ children: [new TextRun({ text: d.title, bold: true, size: 23, color: ACCENT })], spacing: { after: 30 } }),
        new Paragraph({ children: [new TextRun({ text: d.contact, size: 19, color: '47463F' })], spacing: { after: 60 } }),
        sectionTitle(h.summary),
        p(d.summary),
        sectionTitle(h.skills),
        ...d.skills.map(([k, v]) => new Paragraph({ children: [new TextRun({ text: `${k}: `, bold: true }), new TextRun(v)], spacing: { after: 30 } })),
    ];
    const edu = [
        sectionTitle(h.education),
        ...d.education.flatMap(([deg, school, year]) => [rowWithDate(deg, year), p(school, { run: { italics: true, color: '47463F' } })]),
    ];
    const exp = [
        sectionTitle(h.experience),
        ...d.jobs.flatMap((j) => [
            rowWithDate(j.role, j.date),
            p(j.org, { run: { italics: true, color: '47463F' }, keepNext: true }),
            ...j.bullets.map(bullet),
        ]),
    ];
    kids.push(...(d.educationFirst ? [...edu, ...exp] : [...exp, ...edu]));
    if (d.extra?.length) kids.push(sectionTitle(h.extra), ...d.extra.map(bullet));

    return new Document({
        ...PROPS,
        title: `CV ${d.name}`,
        styles, numbering,
        sections: [{ properties: { page: PAGE }, children: kids }],
    });
}

// ---------- Dokumen pendukung (cover letter, email, LinkedIn) ----------
function kitHeader(label) {
    return {
        headers: { default: new Header({ children: [new Paragraph({ children: [new TextRun({ text: `Starter Kit Lamaran Remote · ${label}`, size: 16, color: MUTED })] })] }) },
        footers: { default: new Footer({ children: [new Paragraph({ alignment: AlignmentType.CENTER, children: [new TextRun({ text: `${COPY} · Untuk pemakaian pribadi pembeli`, size: 15, color: MUTED })] })] }) },
    };
}
const h1 = (t) => new Paragraph({ children: [new TextRun({ text: t, bold: true, size: 36 })], spacing: { after: 120 } });
const h2 = (t, pageBreak = false) => new Paragraph({ children: [...(pageBreak ? [new PageBreak()] : []), new TextRun({ text: t, bold: true, size: 28, color: ACCENT })], spacing: { before: 120, after: 80 }, keepNext: true });
const note = (t) => new Paragraph({
    children: runs(t, { size: 19, color: '47463F' }),
    shading: { fill: 'E7E9F8' }, spacing: { before: 40, after: 160 },
    border: { left: { color: ACCENT, space: 6, style: BorderStyle.SINGLE, size: 18 } },
});
const label = (t) => new Paragraph({ children: [new TextRun({ text: t.toUpperCase(), bold: true, size: 16, color: MUTED })], spacing: { before: 120, after: 40 }, keepNext: true });
const howTo = [
    note('Cara pakai: teks yang **disorot kuning** dalam [kurung siku] wajib kamu ganti. Setelah diganti, hapus kurung sikunya dan hilangkan sorotan kuningnya (Word: Home → Text Highlight Color → No Color. Google Docs: ikon spidol → None). Jangan kirim template ini apa adanya ke banyak perusahaan: sesuaikan minimal satu kalimat dengan perusahaannya.'),
];

function coverLetterDoc() {
    const kids = [h1('6 Template Cover Letter Bahasa Inggris'), ...howTo,
        p('Panjang ideal cover letter: 150–250 kata, 3–4 paragraf. Paragraf pertama menyebut posisi dan alasanmu tertarik, paragraf tengah berisi bukti dengan angka, paragraf terakhir berisi ajakan untuk interview.'),
        label('Daftar isi'),
        ...COVER_LETTERS.map((c, i) => bullet(`${i + 1}. ${c.title}`)),
    ];
    COVER_LETTERS.forEach((c, i) => {
        kids.push(h2(`${i + 1}. ${c.title}`, true), note(c.note));
        c.body.forEach((para) => kids.push(p(para, { spacing: { after: 160 } })));
    });
    return new Document({ ...PROPS, title: 'Template Cover Letter', styles, numbering, sections: [{ properties: { page: PAGE }, ...kitHeader('Cover Letter'), children: kids }] });
}

function emailDoc() {
    const kids = [h1('Template Email Lamaran & Follow-up'), ...howTo,
        p('Aturan umum: subjek jelas (posisi + nama), isi pendek, sopan, dan tanpa singkatan chat. Follow-up cukup satu kali per tahap. Lampirkan file dalam PDF dengan nama rapi, misalnya Nama-Posisi-Resume.pdf.'),
        label('Daftar isi'),
        ...EMAILS.map((e, i) => bullet(`${i + 1}. ${e.title}`)),
    ];
    EMAILS.forEach((e, i) => {
        kids.push(h2(`${i + 1}. ${e.title}`, i > 0 && i % 2 === 0), note(`Kapan dipakai: ${e.when}`));
        kids.push(new Paragraph({ children: [new TextRun({ text: 'Subject: ', bold: true }), ...runs(e.subject)], spacing: { after: 120 } }));
        e.body.forEach((para) => kids.push(p(para, { spacing: { after: 140 } })));
    });
    return new Document({ ...PROPS, title: 'Template Email Lamaran', styles, numbering, sections: [{ properties: { page: PAGE }, ...kitHeader('Email Lamaran & Follow-up'), children: kids }] });
}

function linkedinDoc() {
    const L = LINKEDIN;
    const kids = [h1('Template Profil LinkedIn untuk Kerja Remote'), ...howTo,
        p('Perekrut hampir selalu membuka LinkedIn setelah membaca CV. Samakan judul profesi, tanggal kerja, dan nama perusahaan dengan CV-mu.'),
        h2('1. Headline (maksimal 220 karakter)'),
        label('Rumus'), p(L.headline.formula),
        label('Contoh'), ...L.headline.examples.map(bullet),
        h2('2. About'),
        label('Template, 5–6 kalimat'), ...L.about.map((t) => p(t, { spacing: { after: 100 } })),
        label('Contoh jadi'), p(L.aboutExample),
        h2('3. Experience', true), ...L.experience.map(bullet),
        h2('4. Checklist profil'), ...L.checklist.map((t) => bullet(`☐  ${t}`)),
    ];
    return new Document({ ...PROPS, title: 'Template Profil LinkedIn', styles, numbering, sections: [{ properties: { page: PAGE }, ...kitHeader('Profil LinkedIn'), children: kids }] });
}

async function save(doc, rel) {
    const file = path.join(OUT, rel);
    fs.mkdirSync(path.dirname(file), { recursive: true });
    fs.writeFileSync(file, await Packer.toBuffer(doc));
    return rel;
}

const made = [];
for (const cv of CVS) {
    made.push(await save(cvDoc(cv.en, 'en'), `01-Template-CV/CV-${cv.slug}-English.docx`));
    made.push(await save(cvDoc(cv.id, 'id'), `01-Template-CV/CV-${cv.slug}-Indonesia.docx`));
}
made.push(await save(coverLetterDoc(), '02-Cover-Letter-Bahasa-Inggris.docx'));
made.push(await save(emailDoc(), '03-Email-Lamaran-dan-Follow-up.docx'));
made.push(await save(linkedinDoc(), '04-Template-Profil-LinkedIn.docx'));
console.log(made.join('\n'));
