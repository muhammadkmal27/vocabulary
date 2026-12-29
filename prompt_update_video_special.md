# Prompt: Update Video Khas (`/special`) — versi dengan fallback transkripsi audio

okay sekarang update video <VIDEO_ID> dalam /special

dan pastikan  :

1) ai native translate:
boleh tak awak guna kehebatan ai awak untuk tolong translate ke bahasa melayu dan masukkan terjemahan nya, kalau saya translate manual guna google translate dan masukkan memang jawabnya pelik lah bunyi terjemahannya. awak terjemah je guna antigavity/ai ni jadi tak perlu pakai apa apa api ai lagi.
Jangan guna formula atau interpolasi untuk mapping data. Buat array terjemahan secara hardcode dengan bilangan yang TEPAT sama seperti source data. Sebelum proses, validate dulu bahawa len(source) == len(translations). Kalau tak sama, program berhenti dengan error. Tiada shortcut, tiada calculation — satu source = satu terjemahan pada index yang sama.
Buat direct 1:1 array mapping. Bilangan item dalam array terjemahan MESTI sama dengan bilangan item source. Tambah validation: kalau count tak sama, throw error. Jangan guna formula, interpolasi, atau percentage-based index.

2) dapatkan subtitle english yang tepat dengan timing pada video (gunakan logik feature Scan/Import di setting admin — `Admin\VideoController::importSubtitles`):
- Langkah A: semak caption video rasmi dahulu (`python -m yt_dlp --skip-download --list-subs "https://www.youtube.com/watch?v=<VIDEO_ID>"`). Kalau ada caption EN (manual/auto) → guna terus logik import yang sama (json3 → grouping ayat) dan tambah `$mirrorMap` hanya jika fetch melalui mirror.
- Langkah B: kalau video rasmi TIADA caption → cari mirror. Sahkan mirror itu betul-betul ceramah yang SAMA sebelum guna: bandingkan tajuk, channel, tempoh (±beza kecil), tarikh/deskripsi, dan kandungan. JANGAN guna mirror yang berbeza tajuk/kandungan (kesilapan lepas: `w8G2piyhNlY` guna mirror `7izUfgg4zX0` yang merupakan khutbah lain — semua subtitle jadi salah). Tambah entri `'<VIDEO_ID>' => '<MIRROR_ID>'` dalam `$mirrorMap` hanya selepas mirror disahkan.
- Langkah C (FALLBACK kalau tak jumpa mirror / tiada caption): transkripsi sendiri audio video rasmi:
  a. Muat turun audio video rasmi: `python -m yt_dlp -f bestaudio/best --output "scratch/<tag>/audio.%(ext)s" "https://www.youtube.com/watch?v=<VIDEO_ID>"`
  b. Tukar ke 16 kHz mono: `ffmpeg -y -i audio.* -ar 16000 -ac 1 -c:a pcm_s16le audio16k.wav` (atau `-f f32le` untuk input numpy)
  c. Transkripsi tempatan (offline, tiada API) dengan `faster-whisper` model `small`, `device="cpu"`, `compute_type="int8"`, `cpu_threads=8`, `language="en"`, `vad_filter=True`, `word_timestamps=True`, `condition_on_previous_text=False`
  d. Kumpul semula perkataan → ayat IKUT LOGIK `VideoController::importSubtitles` yang sama: sort ikut timestamp mutlak, dedupe perkataan sama dalam 150ms, pecah baris pada `.?!` / >120 aksara / senyap >1500ms, `end = perkataan akhir + 1800ms` dihadkan `next word − 100ms`, minimum `400ms`, kemudian pass anti-overlap (`end = next.start − 0.001`).
  e. Simpan transkrip ke `...\files\specialwork\transcripts\lines_NNN_<VIDEO_ID>.json` (`source_kind: "official-audio-whisper"`)
  f. JANGAN tambah entri `$mirrorMap` untuk video yang tiada caption (butang Scan/Import admin akan gagal — itu dijangka)
  g. Dalam nota pemasaan md: nyatakan sumber sebenar (caption YouTube rasmi / mirror rasmi disahkan / transkripsi audio Whisper)
  Nota: teks EN hasil Whisper mungkin ada perkataan tersalah dengar (cth. "Hussnud Dan" = husnuz zan) — terjemah BM ikut MAKSUD sebenar, bukan transliterasi literal.
  Nota teknikal: model `faster-whisper` (small ≈ 483 MB) — muat turun guna curl chunked/resume jika Hugging Face perlahan; simpan cache model supaya tidak muat turun semula.

3) update correction-video-special.md (Master Hub) dan local dictionary untuk word (Bahagian 1A) dan vocarb ayat collocations phrasal verbs idioms etc (Bahagian 1B) dan base form (Bahagian 1C). Semua frasa 1B mesti verbatim dalam teks EN supaya `findMatchingPhrase` padan.

4) update feature "Kosa Kata Menarik & Frasa Praktikal" (`backend/database/data/video_expressions.php`) dan update "Bahagian 1D: Useful Vocabulary & Practical Expressions" (30 ungkapan + 30 definisi EN `exp_en`; contoh ayat EN & BM mesti petikan TEPAT daripada baris transkrip).

5) selepas siap Jalankan scan sari kata video + lapisan semakan AI (Abu Hanifah) terhadap video tersebut:
- jika video baharu: jalankan `python scripts/fetch_video_meta.py` untuk simpan metadata YouTube
  (tajuk, saluran, tempoh, tempoh mirror `$mirrorMap`) dalam `scripts/video_meta_cache.json`
- jalankan `scripts/scan_subtitles.py`
- semak semula dengan AI semua baris yang ditanda heuristik
   (ok / drift / untranslated / split / partial)
- semak isu **keselarasan kandungan video ↔ sari kata** (bahagian 🎯 dalam `video_test.md`):
   tempoh sari kata vs tempoh video, tempoh/tajuk mirror, sari kata sama persis antara video
   (mengelak kesilapan mirror salah seperti `w8G2piyhNlY` → `7izUfgg4zX0`)
- kemas kini `scripts/ai_review_subtitles.json` dan jana semula `video_test.md`
- laporkan ringkasan isu 🔴 Tinggi
- dan terus betulkan
