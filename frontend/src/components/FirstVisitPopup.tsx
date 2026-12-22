"use client";

import { useCallback, useEffect, useState } from "react";
import { usePathname } from "next/navigation";
import { X, Brain, Flame } from "lucide-react";
import { Button } from "@/components/ui/button";

const STORAGE_KEY = "be_first_visit_popup_v1";

export function FirstVisitPopup() {
  const pathname = usePathname();
  const [isOpen, setIsOpen] = useState(false);

  useEffect(() => {
    if (pathname !== "/") return;

    let alreadySeen = false;
    try {
      alreadySeen = localStorage.getItem(STORAGE_KEY) === "1";
    } catch {
      alreadySeen = false;
    }

    if (alreadySeen) return;

    const timer = window.setTimeout(() => setIsOpen(true), 700);
    return () => window.clearTimeout(timer);
  }, [pathname]);

  const dismiss = useCallback(() => {
    try {
      localStorage.setItem(STORAGE_KEY, "1");
    } catch {
      // Abaikan jika localStorage tidak tersedia
    }
    setIsOpen(false);
  }, []);

  useEffect(() => {
    if (!isOpen) return;

    const previousOverflow = document.body.style.overflow;
    document.body.style.overflow = "hidden";

    const handleKeyDown = (event: KeyboardEvent) => {
      if (event.key === "Escape") dismiss();
    };
    window.addEventListener("keydown", handleKeyDown);

    return () => {
      document.body.style.overflow = previousOverflow;
      window.removeEventListener("keydown", handleKeyDown);
    };
  }, [isOpen, dismiss]);

  if (!isOpen) return null;

  return (
    <div
      className="fixed inset-0 z-[70] flex items-center justify-center p-3 sm:p-4 bg-black/80 backdrop-blur-sm animate-in fade-in duration-200"
      onClick={dismiss}
      role="dialog"
      aria-modal="true"
      aria-labelledby="first-visit-popup-title"
    >
      <div
        className="relative w-full max-w-[560px] max-h-[calc(100dvh-1.5rem)] overflow-y-auto rounded-[26px] sm:rounded-[32px] border border-violet-500/30 bg-gradient-to-b from-slate-900 via-slate-950 to-slate-900 text-white shadow-2xl shadow-violet-950/60 p-5 sm:p-7 space-y-4 animate-in zoom-in-95 duration-200"
        onClick={(e) => e.stopPropagation()}
      >
        <button
          type="button"
          onClick={dismiss}
          aria-label="Tutup popup"
          className="absolute right-3 top-3 sm:right-4 sm:top-4 p-1.5 rounded-full bg-slate-800/80 hover:bg-slate-700 text-slate-300 hover:text-white border border-slate-700 transition-colors"
        >
          <X className="w-4 h-4" />
        </button>

        <div className="inline-flex items-center gap-1.5 rounded-full bg-violet-500/20 border border-violet-500/30 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-violet-300">
          <Brain className="w-3.5 h-3.5" />
          Rahsia Bercakap English
        </div>

        <h2
          id="first-visit-popup-title"
          className="text-xl sm:text-2xl font-black leading-snug pr-8"
        >
          Nak tahu kenapa ramai orang susah bercakap dalam English?
        </h2>

        <p className="text-base sm:text-lg font-bold text-amber-400 leading-relaxed">
          Semuanya sebab kurang vocarb! Tu je! 🤔
        </p>

        <div className="space-y-2">
          <p className="text-xs sm:text-sm font-medium text-slate-400">
            Tengok gambar ni 👇
          </p>
          {/* eslint-disable-next-line @next/next/no-img-element */}
          <img
            src="/images/first-visit-vocab.png"
            alt="Kenapa ramai orang susah bercakap dalam English - kurang vocarb"
            width={808}
            height={332}
            className="w-full h-auto rounded-xl border border-slate-700/80 shadow-lg"
          />
        </div>

        <div className="space-y-3 text-sm sm:text-base leading-relaxed text-slate-200">
          <p>
            Sebab tu <span className="font-bold text-white">BIJAK ENGLISH</span> ada
            section quiz hafal ayat dan section video (video dan special).
          </p>
          <div className="grid gap-2 sm:grid-cols-2">
            <div className="rounded-xl bg-violet-500/10 border border-violet-500/25 p-3">
              <p className="font-bold text-violet-300 text-sm">📝 Quiz Hafal Ayat</p>
              <p className="text-sm text-slate-300 mt-1">
                Untuk tambah <span className="font-semibold text-white">vocarb ayat</span>{" "}
                dalam kepala anda!
              </p>
            </div>
            <div className="rounded-xl bg-emerald-500/10 border border-emerald-500/25 p-3">
              <p className="font-bold text-emerald-300 text-sm">🎬 Video &amp; Special</p>
              <p className="text-sm text-slate-300 mt-1">
                Untuk tambah <span className="font-semibold text-white">vocarb word</span>{" "}
                dalam kepala anda!
              </p>
            </div>
          </div>
        </div>

        <p className="flex items-start gap-2 rounded-xl bg-amber-500/10 border border-amber-500/30 p-3 text-sm sm:text-base font-bold text-amber-300">
          <Flame className="w-5 h-5 shrink-0 mt-0.5 text-orange-400" />
          <span>Yang penting jangan malas belajar, lawan malas tu!!!</span>
        </p>

        <Button
          onClick={dismiss}
          className="w-full h-11 sm:h-12 bg-emerald-600 hover:bg-emerald-500 text-white font-black text-sm sm:text-base rounded-xl shadow-lg shadow-emerald-600/30"
        >
          Faham, Jom Belajar! 🔥
        </Button>
      </div>
    </div>
  );
}
