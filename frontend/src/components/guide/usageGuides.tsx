import type { ReactNode } from "react";
import {
  BookOpenCheck,
  Brain,
  CheckCircle2,
  MousePointerClick,
  RotateCcw,
  Sparkles,
  Video,
  Volume2,
} from "lucide-react";
import type { UsageGuideSlide } from "./UsageGuideModal";

function Point({ children }: { children: ReactNode }) {
  return (
    <div className="flex items-start gap-2 rounded-xl border border-slate-700/60 bg-slate-800/60 p-2.5 sm:p-3">
      <CheckCircle2 className="w-4 h-4 text-emerald-400 shrink-0 mt-0.5" />
      <p className="text-xs sm:text-[13px] leading-relaxed text-slate-200">{children}</p>
    </div>
  );
}

function Highlight({ children }: { children: ReactNode }) {
  return (
    <div className="rounded-xl border border-emerald-500/30 bg-emerald-500/10 p-2.5 sm:p-3 text-xs sm:text-[13px] leading-relaxed text-emerald-200">
      {children}
    </div>
  );
}

function Paragraph({ children }: { children: ReactNode }) {
  return (
    <p className="text-xs sm:text-[13px] leading-relaxed text-slate-300">{children}</p>
  );
}

function Step({ number, children }: { number: number; children: ReactNode }) {
  return (
    <div className="flex items-start gap-2.5 rounded-xl border border-slate-700/60 bg-slate-800/60 p-2.5 sm:p-3">
      <span className="shrink-0 w-5 h-5 sm:w-6 sm:h-6 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-500/40 text-[11px] sm:text-xs font-black flex items-center justify-center mt-0.5">
        {number}
      </span>
      <div className="text-xs sm:text-[13px] leading-relaxed text-slate-200 flex-1">
        {children}
      </div>
    </div>
  );
}

function WhereToFind({ children }: { children: ReactNode }) {
  return (
    <div className="rounded-xl border border-amber-500/40 bg-amber-500/10 p-2.5 sm:p-3 text-xs sm:text-[13px] leading-relaxed text-amber-100">
      <div className="font-bold text-amber-300 mb-1 flex items-center gap-1.5">
        <MousePointerClick className="w-3.5 h-3.5 shrink-0" />
        Di mana butangnya?
      </div>
      {children}
    </div>
  );
}

const videoSlides: UsageGuideSlide[] = [
  {
    badge: "Dwi-Sari Kata",
    title: "Sari Kata English + BM Automatik",
    icon: Video,
    body: (
      <div className="space-y-2.5">
        <Paragraph>
          Sari kata dwi-bahasa muncul secara automatik mengikut audio perbualan. Baris utama
          dalam Bahasa Inggeris dan baris bawah terjemahan Bahasa Melayu.
        </Paragraph>
        <Point>
          <strong className="text-white">Transkrip Interaktif</strong> di sebelah kanan (atau
          bawah pada telefon) menyenaraikan semua baris sari kata.
        </Point>
        <Point>
          <strong className="text-white">Klik mana-mana baris transkrip</strong> untuk lompat
          terus ke babak tersebut dalam video.
        </Point>
        <Point>
          Guna butang anak panah untuk bergerak baris demi baris, atau tekan butang main untuk
          terus menonton.
        </Point>
      </div>
    ),
    nextLabel: "Kamus Interaktif",
  },
  {
    badge: "Kamus Interaktif",
    title: "Hover atau Tekan Perkataan untuk Maksud",
    icon: MousePointerClick,
    body: (
      <div className="space-y-2.5">
        <Paragraph>
          Perkataan dalam sari kata yang mempunyai{" "}
          <span className="text-amber-300 font-semibold border-b border-dashed border-amber-500/60">
            garis putus-putus
          </span>{" "}
          adalah interaktif.
        </Paragraph>
        <Point>
          <strong className="text-white">Di komputer:</strong> hover untuk pratonton maksud,
          klik untuk buka dan kunci popup.
        </Point>
        <Point>
          <strong className="text-white">Di telefon:</strong> tekan terus pada perkataan untuk
          lihat maksud, frasa dan bentuk asal perkataan.
        </Point>
        <Point>
          Klik perkataan juga akan <strong className="text-white">menyebut perkataan</strong>{" "}
          dan video dijeda secara automatik semasa anda membaca maksud.
        </Point>
        <Point>
          Sebutan audio kadang-kadang mengambil sedikit masa untuk dimuatkan. Popup akan
          memaparkan <strong className="text-white">&quot;Memuatkan audio sebutan…&quot;</strong>{" "}
          sehingga audio mula dimainkan, kemudian{" "}
          <strong className="text-white">&quot;Sedang menyebut…&quot;</strong>.
        </Point>
        <Point>
          Tekan butang <strong className="text-white">Ulang</strong> (ikon pembesar suara) di
          popup untuk mendengar sebutan perkataan itu semula seberapa banyak kali yang anda mahu.
        </Point>
        <Highlight>
          Popup akan tertutup dan video bersambung semula apabila anda menekan butang tutup atau
          mengalihkan kursor keluar.
        </Highlight>
      </div>
    ),
    nextLabel: "Kosa Kata & Frasa",
  },
  {
    badge: "Kosa Kata & Frasa",
    title: "Kosa Kata Menarik & Frasa Praktikal",
    icon: Sparkles,
    body: (
      <div className="space-y-2.5">
        <Paragraph>
          Setiap video turut dilengkapi senarai{" "}
          <strong className="text-white">Kosa Kata Menarik &amp; Frasa Praktikal</strong> yang
          dipetik daripada perbualan dalam video — berserta maksud Bahasa Melayu dan contoh
          ayat.
        </Paragraph>
        <WhereToFind>
          Di panel sebelah kanan (atau bahagian bawah pada telefon), di sebelah tab{" "}
          <strong className="text-white">Transkrip</strong>, ada tab{" "}
          <strong className="text-white">Kosa Kata</strong> dengan ikon buku dan nombor kecil
          (contoh: <strong className="text-white">Kosa Kata 12</strong>). Nombor itu ialah
          bilangan kosa kata bagi video tersebut. Ketik tab itu untuk membukanya.
        </WhereToFind>
        <Point>
          Setiap kad memaparkan <strong className="text-white">perkataan atau frasa</strong>{" "}
          (kategori seperti Phrasal Verb, Idiom, Collocation atau Ungkapan Praktikal),{" "}
          <strong className="text-white">maksud dalam Bahasa Melayu</strong>, dan{" "}
          <strong className="text-white">contoh ayat</strong> berserta terjemahannya.
        </Point>
        <Point>
          Baca maksud dan contoh ayat, kemudian ulang kaji kad-kad ini selepas habis menonton
          untuk memperkukuh kosa kata anda.
        </Point>
        <Highlight>
          Tab <strong className="text-white">Kosa Kata</strong> hanya muncul pada video yang
          mempunyai senarai kosa kata. Tekan tab{" "}
          <strong className="text-white">Transkrip</strong> untuk kembali ke sari kata
          interaktif bila-bila masa.
        </Highlight>
      </div>
    ),
    nextLabel: "Kemajuan & Akses",
  },
  {
    badge: "Kemajuan & Akses",
    title: "Sambung Tonton Bila-bila Masa",
    icon: CheckCircle2,
    body: (
      <div className="space-y-2.5">
        <Paragraph>
          Kemajuan tontonan anda disimpan secara automatik. Bila anda kembali ke senarai video,
          butang akan menunjukkan sambung tonton atau tonton semula.
        </Paragraph>
        <Point>
          Guna butang <strong className="text-white">Tanda Selesai</strong> di bahagian atas
          pemain untuk menanda video sebagai selesai atau belum selesai.
        </Point>
        <Point>
          Butang <strong className="text-white">Seterusnya</strong> membawa anda ke video
          berikutnya dengan cepat.
        </Point>
        <Point>
          Dwi-sari kata <strong className="text-white">10 minit pertama adalah percuma</strong>.
          Selepas itu, akses penuh memerlukan langganan Premium.
        </Point>
        <Highlight>
          Log masuk diperlukan untuk menyimpan kemajuan tontonan anda.
        </Highlight>
      </div>
    ),
  },
];

export const VIDEO_USAGE_SLIDES: UsageGuideSlide[] = videoSlides;

export const SPECIAL_USAGE_SLIDES: UsageGuideSlide[] = [
  {
    badge: "Dwi-Sari Kata",
    title: "Sari Kata English + BM Automatik",
    icon: Video,
    body: (
      <div className="space-y-2.5">
        <Paragraph>
          Setiap ceramah dalam Video Khas dilengkapi sari kata dwibahasa yang muncul secara
          automatik mengikut audio.
        </Paragraph>
        <Point>
          <strong className="text-white">Transkrip Interaktif</strong> di sebelah kanan (atau
          bawah pada telefon) menyenaraikan semua baris sari kata.
        </Point>
        <Point>
          <strong className="text-white">Klik mana-mana baris transkrip</strong> untuk lompat
          terus ke babak ceramah tersebut.
        </Point>
        <Point>
          Guna butang anak panah untuk bergerak baris demi baris, atau tekan butang main untuk
          terus menonton.
        </Point>
      </div>
    ),
    nextLabel: "Kamus Interaktif",
  },
  {
    badge: "Kamus Interaktif",
    title: "Hover atau Tekan Perkataan untuk Maksud",
    icon: MousePointerClick,
    body: (
      <div className="space-y-2.5">
        <Paragraph>
          Perkataan dalam sari kata yang mempunyai{" "}
          <span className="text-amber-300 font-semibold border-b border-dashed border-amber-500/60">
            garis putus-putus
          </span>{" "}
          adalah interaktif.
        </Paragraph>
        <Point>
          <strong className="text-white">Di komputer:</strong> hover untuk pratonton maksud,
          klik untuk buka dan kunci popup.
        </Point>
        <Point>
          <strong className="text-white">Di telefon:</strong> tekan terus pada perkataan untuk
          lihat maksud, frasa dan bentuk asal perkataan.
        </Point>
        <Point>
          Klik perkataan juga akan <strong className="text-white">menyebut perkataan</strong>{" "}
          dan video dijeda secara automatik semasa anda membaca maksud.
        </Point>
        <Point>
          Sebutan audio kadang-kadang mengambil sedikit masa untuk dimuatkan. Popup akan
          memaparkan <strong className="text-white">&quot;Memuatkan audio sebutan…&quot;</strong>{" "}
          sehingga audio mula dimainkan, kemudian{" "}
          <strong className="text-white">&quot;Sedang menyebut…&quot;</strong>.
        </Point>
        <Point>
          Tekan butang <strong className="text-white">Ulang</strong> (ikon pembesar suara) di
          popup untuk mendengar sebutan perkataan itu semula seberapa banyak kali yang anda mahu.
        </Point>
        <Highlight>
          Popup akan tertutup dan video bersambung semula apabila anda menekan butang tutup atau
          mengalihkan kursor keluar.
        </Highlight>
      </div>
    ),
    nextLabel: "Kosa Kata & Frasa",
  },
  {
    badge: "Kosa Kata & Frasa",
    title: "Kosa Kata Menarik & Frasa Praktikal",
    icon: Sparkles,
    body: (
      <div className="space-y-2.5">
        <Paragraph>
          Setiap ceramah dalam Video Khas turut dilengkapi senarai{" "}
          <strong className="text-white">Kosa Kata Menarik &amp; Frasa Praktikal</strong> yang
          dipetik daripada ceramah — berserta maksud Bahasa Melayu dan contoh ayat.
        </Paragraph>
        <WhereToFind>
          Di panel sebelah kanan (atau bahagian bawah pada telefon), di sebelah tab{" "}
          <strong className="text-white">Transkrip</strong>, ada tab{" "}
          <strong className="text-white">Kosa Kata</strong> dengan ikon buku dan nombor kecil
          (contoh: <strong className="text-white">Kosa Kata 12</strong>). Nombor itu ialah
          bilangan kosa kata bagi ceramah tersebut. Ketik tab itu untuk membukanya.
        </WhereToFind>
        <Point>
          Setiap kad memaparkan <strong className="text-white">perkataan atau frasa</strong>{" "}
          (kategori seperti Phrasal Verb, Idiom, Collocation atau Ungkapan Praktikal),{" "}
          <strong className="text-white">maksud dalam Bahasa Melayu</strong>, dan{" "}
          <strong className="text-white">contoh ayat</strong> berserta terjemahannya.
        </Point>
        <Point>
          Baca maksud dan contoh ayat, kemudian ulang kaji kad-kad ini selepas habis menonton
          ceramah untuk memperkukuh kosa kata anda.
        </Point>
        <Highlight>
          Tab <strong className="text-white">Kosa Kata</strong> hanya muncul pada ceramah yang
          mempunyai senarai kosa kata. Tekan tab{" "}
          <strong className="text-white">Transkrip</strong> untuk kembali ke sari kata
          interaktif bila-bila masa.
        </Highlight>
      </div>
    ),
    nextLabel: "Kemajuan & Akses",
  },
  {
    badge: "Kemajuan & Akses",
    title: "Sambung Tonton Bila-bila Masa",
    icon: CheckCircle2,
    body: (
      <div className="space-y-2.5">
        <Paragraph>
          Kemajuan tontonan anda disimpan secara automatik. Bila anda kembali ke senarai Video
          Khas, butang akan menunjukkan sambung tonton atau tonton semula.
        </Paragraph>
        <Point>
          Guna butang <strong className="text-white">Tanda Selesai</strong> di bahagian atas
          pemain untuk menanda ceramah sebagai selesai atau belum selesai.
        </Point>
        <Point>
          Butang <strong className="text-white">Seterusnya</strong> membawa anda ke ceramah
          berikutnya dengan cepat.
        </Point>
        <Point>
          Dwi-sari kata <strong className="text-white">10 minit pertama adalah percuma</strong>.
          Selepas itu, akses penuh memerlukan langganan Premium.
        </Point>
        <Highlight>
          Log masuk diperlukan untuk menyimpan kemajuan tontonan anda.
        </Highlight>
      </div>
    ),
  },
];

export const HOME_USAGE_SLIDES: UsageGuideSlide[] = [
  {
    badge: "Konsep Hafalan",
    title: "Macam Hafal Al-Quran — Kena Ulang!",
    icon: Brain,
    body: (
      <div className="space-y-2.5">
        <Paragraph>
          Setiap level mengandungi ayat untuk dihafal. Konsepnya{" "}
          <strong className="text-white">sama seperti menghafal Al-Quran</strong> — kena ulang
          selalu supaya kekal ingat.
        </Paragraph>
        <Point>
          Hafal <strong className="text-white">Level 1</strong> sehingga lancar.
        </Point>
        <Point>
          Bila dah hafal <strong className="text-white">Level 2</strong>, ulang balik{" "}
          <strong className="text-white">Level 1</strong> untuk pastikan masih ingat.
        </Point>
        <Point>
          Teruskan untuk Level 3, 4 dan seterusnya — setiap kali naik level baharu,{" "}
          <strong className="text-white">recap semula level-level sebelumnya</strong>.
        </Point>
        <Point>
          Walaupun dah hafal sampai <strong className="text-white">Level 50</strong>, tetap
          kena recap balik ke <strong className="text-white">Level 1</strong>.
        </Point>
        <Highlight>
          Sebab itulah ada ciri <strong className="text-white">Ulang Level (Review)</strong> dan{" "}
          <strong className="text-white">Listening Mode</strong> untuk memudahkan ulangan.
        </Highlight>
      </div>
    ),
    nextLabel: "Cara Main Kuiz",
  },
  {
    badge: "Cara Main Kuiz",
    title: "Taip, Semak & Ulang Tulis",
    icon: BookOpenCheck,
    body: (
      <div className="space-y-2.5">
        <Point>
          Baca ayat yang dipaparkan, kemudian{" "}
          <strong className="text-white">taip terjemahan</strong> dalam bahasa yang dipilih.
        </Point>
        <Point>
          Tekan <strong className="text-white">Semak Jawapan</strong>. Jika tersekat, tekan{" "}
          <strong className="text-white">Bagi Jawapan</strong> untuk melihat jawapan betul.
        </Point>
        <Point>
          Tekan ikon <strong className="text-white">pembesar suara</strong> untuk mendengar
          sebutan ayat dengan lebih jelas.
        </Point>
        <Point>
          Selepas jawapan dipaparkan, gunakan{" "}
          <strong className="text-white">Ruang Latihan Menulis (Ulang &amp; Hafal)</strong> —
          taip semula jawapan betul berulang kali sehingga lancar. Tekan{" "}
          <strong className="text-white">Bagi klu</strong> jika perlu bantuan.
        </Point>
        <Point>
          Tekan <strong className="text-white">Ulang Soalan 1</strong> untuk mengulang level
          dari soalan pertama.
        </Point>
      </div>
    ),
    nextLabel: "Listening Mode",
  },
  {
    badge: "Listening Mode",
    title: "Malas Tulis? Dengar & Hafal Sahaja",
    icon: Volume2,
    body: (
      <div className="space-y-2.5">
        <Paragraph>
          <strong className="text-white">Listening Mode</strong> ialah cara menghafal tanpa perlu
          menaip — anda hanya dengar, teka dalam hati dan ulang. Sesuai untuk recap pantas,
          sama seperti mengulang bacaan Al-Quran.
        </Paragraph>

        <WhereToFind>
          Buka mana-mana level (tekan <strong className="text-white">Mula Level</strong> atau{" "}
          <strong className="text-white">Sambung Belajar</strong> di laman utama). Di bahagian
          atas kanan skrin kuiz, sebelah nombor soalan (contoh: <strong className="text-white">1 / 20</strong>),
          cari butang bergambar pembesar suara bertulis{" "}
          <strong className="text-white">Listening Mode</strong>. Di komputer, hover pada butang
          itu untuk melihat penerangan ringkasnya.
        </WhereToFind>

        <Step number={1}>
          Tekan butang <strong className="text-white">Listening Mode</strong>. Butang akan
          bertukar warna <strong className="text-amber-300">oren</strong> — tandanya Listening
          Mode sudah aktif. (Tekan sekali lagi untuk mematikannya dan kembali ke mod menaip
          biasa.)
        </Step>
        <Step number={2}>
          Untuk setiap soalan, baca ayat yang dipaparkan dan cuba teka sebutan serta
          terjemahannya dalam hati.
        </Step>
        <Step number={3}>
          Tekan butang oren <strong className="text-white">Tunjuk Jawapan &amp; Dengar Sebutan</strong>.
          Jawapan betul akan dipaparkan dan sebutan akan dimainkan secara automatik.
        </Step>
        <Step number={4}>
          Tekan ikon <strong className="text-white">pembesar suara</strong> untuk mendengar
          semula sebutan seberapa banyak kali yang anda mahu — ulang sehingga lancar.
        </Step>
        <Step number={5}>
          Tekan <strong className="text-white">Soalan Seterusnya</strong> untuk teruskan ke ayat
          berikutnya. Tekan <strong className="text-white">Ulang Soalan 1</strong> jika mahu
          mengulang dari awal.
        </Step>
        <Step number={6}>
          Selepas soalan terakhir, tekan <strong className="text-white">Lihat Keputusan</strong>.
          Level akan selesai dan level seterusnya terus dibuka walaupun tanpa menaip jawapan.
        </Step>

        <Highlight>
          Dengan Listening Mode, anda boleh ke <strong className="text-white">level seterusnya</strong>{" "}
          tanpa perlu mendapat markah 100% — sangat sesuai untuk recap pantas!
        </Highlight>
      </div>
    ),
    nextLabel: "Ulang & Recap",
  },
  {
    badge: "Ulang & Recap",
    title: "Level Lama Boleh Diulang Bila-bila Masa",
    icon: RotateCcw,
    body: (
      <div className="space-y-2.5">
        <Point>
          Bila sesuatu level sudah <strong className="text-white">100% selesai</strong>, butang
          di laman utama bertukar kepada{" "}
          <strong className="text-white">Ulang Level (Review)</strong>.
        </Point>
        <Point>
          Halaman Review menyenaraikan{" "}
          <strong className="text-white">ayat yang belum hafal</strong> sahaja untuk diulang.
          Tekan <strong className="text-white">Mula Ulangan Quiz</strong> untuk mengulang quiz
          level tersebut.
        </Point>
        <Point>
          Anda boleh buka mana-mana level lama melalui{" "}
          <strong className="text-white">Senarai Semua Level</strong> di laman utama untuk recap
          — walaupun sudah sampai ke level terakhir.
        </Point>
        <Point>
          Level seterusnya dibuka selepas level semasa dihafal (atau dengan menggunakan
          Listening Mode).
        </Point>
        <Highlight>
          Ulang selalu level lama, macam ulang hafalan Al-Quran — supaya tidak lupa.
        </Highlight>
      </div>
    ),
  },
];