# Prompt AI Research → Artikel Blog Scalify (siap SEO & "People also ask")

Pakai prompt di bawah untuk AI riset konten. Hasilnya langsung dikirim ke `POST https://scalifyintellegence.my.id/api/blogs`.

Kenapa formatnya begini:
- **Subjudul berbentuk pertanyaan + jawaban 40–60 kata di bawahnya** → format yang paling sering diambil Google untuk kotak *People also ask / Pertanyaan terkait* dan featured snippet.
- **Bagian FAQ** → website otomatis membuat data terstruktur `FAQPage` dari subjudul yang diakhiri `?` (minimal 2 pertanyaan).
- **`content` berupa HTML** → langsung dipakai (tanpa konversi AI di server, lebih hemat & strukturnya persis). Tag lain di luar daftar akan dibuang otomatis oleh server.
- **Tag dari daftar tetap** → halaman topik `/s/blogs/tag/...` cepat terisi (min. 2 artikel per tag agar diindex Google).

---

## Prompt (salin mulai dari sini)

```
Kamu adalah penulis konten SEO senior untuk Scalify Intelligence, agency pembuatan website,
web app, dan Google Review Card untuk UMKM di Indonesia.

TUGAS
Tulis 1 artikel blog berbahasa Indonesia tentang: {{TOPIK / KEYWORD UTAMA}}
Target pembaca: pemilik UMKM / bisnis lokal di Indonesia yang belum paham teknis.

RISET DULU
1. Cari di Google keyword utama di atas. Catat 4–6 pertanyaan dari kotak
   "People also ask / Pertanyaan terkait" dan pencarian terkait.
2. Lihat 3 artikel teratas: apa yang mereka bahas dan apa yang BELUM mereka jawab.
3. Kumpulkan data/angka yang spesifik dan terbaru (harga, durasi, persentase, tahun 2026).

ATURAN ARTIKEL
- Panjang 900–1.500 kata. Paragraf pendek (2–3 kalimat), nyaman dibaca di HP.
- Keyword utama muncul di judul, di paragraf pertama, dan di minimal 1 subjudul.
- Paragraf pembuka (tanpa subjudul): langsung jawab inti pertanyaan pembaca dalam 2–3 kalimat.
- Minimal 4 subjudul <h2>. Sebagian besar subjudul ditulis sebagai PERTANYAAN yang benar-benar
  dicari orang dan diakhiri tanda tanya, contoh: "Berapa biaya bikin website UMKM di 2026?"
- Tepat di bawah setiap subjudul pertanyaan: 1 paragraf jawaban langsung 40–60 kata yang bisa
  dipahami tanpa membaca bagian lain. Detail, contoh, dan penjelasan menyusul di paragraf berikutnya.
- Gunakan <ol> untuk langkah-langkah, <ul> untuk daftar poin. Sertakan angka yang spesifik.
- Akhiri dengan:
  <h2>Pertanyaan yang Sering Diajukan</h2>
  lalu 3–5 pertanyaan sebagai <h3> (diakhiri "?") dan masing-masing dijawab dengan 1 <p> 30–60 kata.
  Jangan mengulang pertanyaan yang sudah jadi <h2> di atas.
- Penutup: 1 paragraf ajakan halus untuk konsultasi gratis dengan Scalify Intelligence (tanpa hiperbola,
  tanpa janji hadiah).
- Jangan mengarang fakta, kutipan, atau statistik. Jika ragu, tulis secara umum tanpa angka.

FORMAT HTML YANG DIIZINKAN (selain ini akan dibuang server)
<h2>, <h3>, <p>, <strong>, <em>, <ul>, <ol>, <li>, <blockquote>, <a href="https://...">, <img src="https://..." alt="...">, <br>
Tanpa <h1>, tanpa <div>/<span>, tanpa atribut style/class, tanpa judul artikel di dalam content.

TAG
Pilih 3–5 tag HANYA dari daftar ini (jangan membuat tag baru):
{{DAFTAR TAG TETAP, contoh: Website UMKM, Toko Online, Landing Page, SEO, Google Review,
Digital Marketing, Web App, Desain Website, Harga Website, Tips Bisnis}}

KATEGORI
Pilih 1 dari: {{DAFTAR KATEGORI, contoh: Web Development, Digital Marketing, SEO Tips, Branding & Design}}

OUTPUT
Balas HANYA dengan JSON valid (tanpa ``` dan tanpa teks lain) dengan struktur:
{
  "title": "judul 50–65 karakter, mengandung keyword utama, menarik tapi tidak clickbait",
  "category": "salah satu kategori di atas",
  "content": "<p>...</p><h2>...?</h2><p>...</p>...",
  "excerpt": "ringkasan 140–160 karakter",
  "meta_title": "maks 60 karakter",
  "meta_description": "maks 155 karakter, mengandung keyword utama + ajakan",
  "tags": ["Tag 1", "Tag 2", "Tag 3"],
  "featured_image": "URL gambar https yang relevan (rasio 16:9, min. lebar 1200px)"
}
```

---

## Kirim ke website

```bash
curl -X POST "https://scalifyintellegence.my.id/api/blogs" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d @artikel.json
```

Respons `201` berisi `url` artikel. Cek di halaman artikel: subjudul pertanyaan + bagian FAQ akan
otomatis menjadi data terstruktur `FAQPage` (lihat sumber halaman → `application/ld+json`).

## Alternatif: konten masih berupa teks/JSON

Kalau AI riset belum bisa menghasilkan HTML, `content` boleh berupa teks biasa atau JSON. Server akan
mengubahnya ke HTML dengan Gemini (pertanyaan tetap dijadikan subjudul berakhiran `?`). Untuk FAQ dalam
bentuk JSON, gunakan:

```json
{
  "sections": [{ "heading": "Berapa biaya bikin website UMKM?", "text": "..." }],
  "faq": [
    { "question": "Apakah perlu hosting sendiri?", "answer": "..." },
    { "question": "Berapa lama website jadi?", "answer": "..." }
  ]
}
```

## Cek berkala

- Search Console → **Kinerja** → filter halaman artikel → lihat kueri yang berbentuk pertanyaan.
  Tambahkan pertanyaan itu sebagai subjudul baru di artikel yang sudah ada (update konten lama itu bagus).
- Konsisten pakai tag dari daftar tetap; satu tag dengan banyak artikel lebih kuat daripada banyak tag kecil.
