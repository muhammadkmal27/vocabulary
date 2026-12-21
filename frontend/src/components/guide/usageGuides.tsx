import type { ReactNode } from "react";
import {
  BookOpenCheck,
  Brain,
  CheckCircle2,
  Film,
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

const videoAndSpecialSlides: UsageGuideSlide[] = [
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
        <Highlight>
          Popup akan tertutup dan video bersambung semula apabila anda menekan butang tutup atau
          mengalihkan kursor keluar.
        </Highlight>
      </div>
    ),
    nextLabel: "Simpan Ayat",
  },
  {
    badge: "Transkrip Interaktif",
    title: "Hover Baris untuk Simpan Ayat",
    icon: BookOpenCheck,
    body: (
      <div className="space-y-2.5">
        <Paragraph>
          Anda boleh simpan ayat daripada sari kata untuk dihafal dalam kuiz harian.
        </Paragraph>
        <Point>
          <strong className="text-white">Di komputer:</strong> hover pada baris transkrip untuk
          memunculkan butang <strong className="text-white">+ Hafal Ayat</strong>.
        </Point>
        <Point>
          <strong className="text-white">Di telefon:</strong> butang{" "}
          <strong className="text-white">+ Hafal Ayat</strong> sudah dipaparkan pada setiap baris
          transkrip.
        </Point>
        <Point>
          Klik <strong className="text-white">+ Hafal Ayat</strong> untuk menyimpan ayat
          tersebut ke sesi hafalan anda.
        </Point>
        <Highlight>
          Jangan terlepas pandang butang ini — ia muncul apabila anda hover atau sentuh baris
          transkrip!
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
          Log masuk diperlukan untuk menyimpan kemajuan dan ayat yang dihafal.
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
          bertukar kepada <strong className="text-white">Ulang Level (Review)</strong>.
        </Point>
        <Point>
          Ciri Review menyenaraikan <strong className="text-white">ayat yang belum hafal</strong>{" "}
          sahaja untuk diulang. Tekan{" "}
          <strong className="text-white">Mula Ulangan Quiz</strong> untuk mengulang level
          tersebut.
        </Point>
        <Point>
          Anda boleh buka mana-mana level lama melalui{" "}
          <strong className="text-white">Senarai Semua Level</strong> untuk recap — walaupun
          sudah sampai ke level terakhir.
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
    nextLabel: "Listening Mode",
  },
  {
    badge: "Listening Mode",
    title: "Malas Tulis? Dengar & Hafal Sahaja",
    icon: Volume2,
    body: (
      <div className="space-y-2.5">
        <Paragraph>
          Menghafal Al-Quran pun jarang orang tulis — kebanyakan orang mendengar dan mengulang.
          Ciri <strong className="text-white">Listening Mode</strong> dicipta untuk situasi ini.
        </Paragraph>
        <Point>
          Tekan butang <strong className="text-white">Listening Mode</strong> di bahagian atas
          skrin kuiz.
        </Point>
        <Point>
          Teka sebutan dan terjemahan dalam hati, kemudian tekan{" "}
          <strong className="text-white">Tunjuk Jawapan &amp; Dengar Sebutan</strong>.
        </Point>
        <Point>
          Jawapan akan dipaparkan dan sebutan akan dimainkan. Ulang langkah ini untuk setiap
          ayat.
        </Point>
        <Highlight>
          Dengan Listening Mode, anda boleh ke <strong className="text-white">level seterusnya</strong>{" "}
          tanpa perlu mendapat markah 100% — sangat sesuai untuk recap pantas!
        </Highlight>
      </div>
    ),
    nextLabel: "Ciri Lain",
  },
  {
    badge: "Ciri Lain",
    title: "Video Dwi-Sari Kata & Video Khas",
    icon: Sparkles,
    body: (
      <div className="space-y-2.5">
        <Point>
          <strong className="text-white">Video:</strong> tonton video dengan sari kata English
          + BM automatik. Hover atau tekan perkataan bergaris untuk maksud; klik transkrip
          untuk lompat ke babak; simpan ayat untuk hafalan.
        </Point>
        <Point>
          <strong className="text-white">Video Khas:</strong> koleksi ceramah agama antarabangsa
          dengan sari kata dwibahasa — belajar English sambil mendapat pahala. Video baharu
          ditambah dari semasa ke semasa.
        </Point>
        <Point>
          Log masuk untuk menyimpan kemajuan, streak harian dan level yang telah dihafal.
        </Point>
        <Highlight>
          Tekan butang <strong className="text-white">CARA PENGGUNAAN</strong> di halaman Video
          dan Video Khas untuk panduan khusus ciri video.
        </Highlight>
      </div>
    ),
  },
];

export const VIDEO_USAGE_SLIDES: UsageGuideSlide[] = videoAndSpecialSlides;

export const SPECIAL_USAGE_SLIDES: UsageGuideSlide[] = [
  {
    badge: "Video Khas",
    title: "Belajar English Sambil Dengar Ceramah Agama",
    icon: Film,
    body: (
      <div className="space-y-2.5">
        <Paragraph>
          Koleksi <strong className="text-white">Video Khas</strong> menghimpunkan ceramah agama
          antarabangsa pilihan dengan sari kata dwibahasa (Bahasa Inggeris + terjemahan Bahasa
          Melayu).
        </Paragraph>
        <Point>
          Belajar Bahasa Inggeris melalui pertuturan penceramah yang fasih, sopan dan penuh
          hikmah — sambil mendapat pahala mendengar ceramah agama.
        </Point>
        <Point>
          Koleksi video masih sedikit buat masa ini, tetapi{" "}
          <strong className="text-white">video baharu ditambah secara berterusan</strong> dari
          semasa ke semasa.
        </Point>
        <Point>
          Notis di sebelah butang ini menerangkan inspirasi dan kelebihan ciri Video Khas.
        </Point>
      </div>
    ),
    nextLabel: "Dwi-Sari Kata",
  },
  ...videoAndSpecialSlides,
];
