"use client";

import { useRef, useState } from "react";
import type { ReactNode } from "react";
import type { LucideIcon } from "lucide-react";
import { X, ChevronLeft, ChevronRight, Lock, CheckCircle2 } from "lucide-react";
import { Button } from "@/components/ui/button";
import { Badge } from "@/components/ui/badge";

export interface UsageGuideSlide {
  badge: string;
  title: string;
  icon: LucideIcon;
  body: ReactNode;
  nextLabel?: string;
}

interface UsageGuideModalProps {
  isOpen: boolean;
  onClose: () => void;
  slides: UsageGuideSlide[];
}

export default function UsageGuideModal({ isOpen, onClose, slides }: UsageGuideModalProps) {
  if (!isOpen) return null;
  return <UsageGuideDialog onClose={onClose} slides={slides} />;
}

function UsageGuideDialog({
  onClose,
  slides,
}: {
  onClose: () => void;
  slides: UsageGuideSlide[];
}) {
  const [currentSlide, setCurrentSlide] = useState(0);
  const [hasReachedEnd, setHasReachedEnd] = useState(slides.length <= 1);

  const touchStart = useRef<{ x: number; y: number } | null>(null);

  const totalSlides = slides.length;
  const isLastSlide = currentSlide === totalSlides - 1;

  const goToSlide = (index: number) => {
    if (index < 0 || index >= totalSlides) return;
    setCurrentSlide(index);
    if (index === totalSlides - 1) {
      setHasReachedEnd(true);
    }
  };

  const handleNext = () => {
    if (currentSlide < totalSlides - 1) {
      goToSlide(currentSlide + 1);
    }
  };

  const handlePrev = () => {
    if (currentSlide > 0) {
      setCurrentSlide(currentSlide - 1);
    }
  };

  const handleClose = () => {
    if (!hasReachedEnd) return;
    onClose();
  };

  const handleTouchStart = (e: React.TouchEvent) => {
    touchStart.current = {
      x: e.targetTouches[0].clientX,
      y: e.targetTouches[0].clientY,
    };
  };

  const handleTouchEnd = (e: React.TouchEvent) => {
    if (!touchStart.current) return;
    const endX = e.changedTouches[0].clientX;
    const endY = e.changedTouches[0].clientY;
    const dx = touchStart.current.x - endX;
    const dy = touchStart.current.y - endY;

    if (Math.abs(dx) > 50 && Math.abs(dx) > Math.abs(dy)) {
      if (dx > 0) {
        handleNext();
      } else {
        handlePrev();
      }
    }

    touchStart.current = null;
  };

  if (totalSlides === 0) return null;

  const slide = slides[currentSlide];
  const SlideIcon = slide.icon;

  return (
    <div
      className="fixed inset-0 z-[60] flex items-center justify-center p-3 sm:p-4 bg-black/85 backdrop-blur-md animate-in fade-in duration-200"
      onClick={hasReachedEnd ? handleClose : undefined}
      role="dialog"
      aria-modal="true"
      aria-label="Panduan Cara Penggunaan"
    >
      <div
        className="relative w-full max-w-[560px] bg-slate-900/95 border-2 border-slate-700/80 p-2 sm:p-3 rounded-[28px] sm:rounded-[32px] shadow-2xl animate-in zoom-in-95 duration-200 select-none"
        onClick={(e) => e.stopPropagation()}
        onTouchStart={handleTouchStart}
        onTouchEnd={handleTouchEnd}
      >
        {/* CLOSE BUTTON (X) - LOCKED UNTIL USER FINISHES ALL SLIDES */}
        <button
          type="button"
          onClick={handleClose}
          disabled={!hasReachedEnd}
          aria-label={
            hasReachedEnd
              ? "Tutup panduan"
              : "Sila baca hingga slide terakhir untuk menutup"
          }
          title={
            hasReachedEnd
              ? "Tutup panduan"
              : `Sila baca hingga slide akhir (${totalSlides}/${totalSlides}) untuk membuka butang pangkah`
          }
          className={`absolute -top-3 -right-3 z-40 p-2 sm:p-2.5 rounded-full border shadow-xl transition-all duration-300 ${
            hasReachedEnd
              ? "bg-slate-800 hover:bg-slate-700 text-white border-slate-600 cursor-pointer hover:scale-105 active:scale-95 ring-2 ring-emerald-500/50"
              : "bg-slate-800/80 text-slate-500 border-slate-700/50 cursor-not-allowed opacity-60"
          }`}
        >
          {hasReachedEnd ? (
            <X className="w-4 h-4 sm:w-5 sm:h-5 stroke-[2.5]" />
          ) : (
            <div className="relative">
              <X className="w-4 h-4 sm:w-5 sm:h-5 opacity-40" />
              <Lock className="w-2.5 h-2.5 text-amber-400 absolute -bottom-1 -right-1" />
            </div>
          )}
        </button>

        {/* NAVIGATION ARROW LEFT */}
        {currentSlide > 0 && (
          <button
            type="button"
            onClick={handlePrev}
            aria-label="Slide sebelumnya"
            className="absolute -left-3 sm:-left-4 top-1/2 -translate-y-1/2 z-30 p-2 sm:p-2.5 rounded-full bg-slate-800/90 hover:bg-slate-700 text-white border border-slate-600/80 shadow-xl transition-all hover:scale-110 active:scale-95"
          >
            <ChevronLeft className="w-4 h-4 sm:w-5 sm:h-5 stroke-[2.5]" />
          </button>
        )}

        {/* NAVIGATION ARROW RIGHT */}
        {currentSlide < totalSlides - 1 && (
          <button
            type="button"
            onClick={handleNext}
            aria-label="Slide seterusnya"
            className="absolute -right-3 sm:-right-4 top-1/2 -translate-y-1/2 z-30 p-2 sm:p-2.5 rounded-full bg-slate-800/90 hover:bg-slate-700 text-white border border-slate-600/80 shadow-xl transition-all hover:scale-110 active:scale-95"
          >
            <ChevronRight className="w-4 h-4 sm:w-5 sm:h-5 stroke-[2.5]" />
          </button>
        )}

        {/* INNER SCREEN CARD */}
        <div
          className="relative w-full bg-gradient-to-b from-slate-950 via-slate-900 to-slate-950 text-white rounded-[20px] sm:rounded-[24px] border border-slate-800 overflow-hidden flex flex-col p-4 sm:p-6"
          style={{ height: "min(600px, calc(100dvh - 9rem))" }}
        >
          <div className="flex-1 min-h-0 flex flex-col gap-3">
            <div className="flex items-center justify-between gap-2">
              <Badge className="bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 text-[11px] sm:text-xs py-1 px-2.5 font-bold gap-1 max-w-[70%]">
                <SlideIcon className="w-3.5 h-3.5 shrink-0" />
                <span className="truncate">{slide.badge}</span>
              </Badge>
              <span className="text-[11px] font-semibold text-slate-400 bg-slate-800/80 px-2 py-0.5 rounded-full shrink-0">
                Slide {currentSlide + 1} / {totalSlides}
              </span>
            </div>

            <h3 className="text-lg sm:text-2xl font-black tracking-tight text-white leading-tight shrink-0">
              {slide.title}
            </h3>

            <div className="flex-1 min-h-0 overflow-y-auto pr-1 -mr-1">
              <div className="pb-1">{slide.body}</div>
            </div>
          </div>

          {/* ACTION FOOTER */}
          <div className="flex gap-2 pt-3 shrink-0">
            {currentSlide > 0 && (
              <Button
                variant="outline"
                onClick={handlePrev}
                className="w-1/3 h-10 sm:h-11 border-slate-700 text-slate-300 hover:bg-slate-800 text-xs sm:text-sm rounded-xl"
              >
                Kembali
              </Button>
            )}
            {isLastSlide ? (
              <Button
                onClick={handleClose}
                className="flex-1 h-10 sm:h-11 bg-emerald-600 hover:bg-emerald-500 text-white font-black text-xs sm:text-sm rounded-xl shadow-lg shadow-emerald-600/40"
              >
                Faham & Mula
              </Button>
            ) : (
              <Button
                onClick={handleNext}
                className="flex-1 h-10 sm:h-11 bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs sm:text-sm rounded-xl shadow-lg shadow-emerald-600/30 gap-1.5"
              >
                <span>{slide.nextLabel || "Seterusnya"}</span>
                <ChevronRight className="w-4 h-4" />
              </Button>
            )}
          </div>

          {/* BOTTOM CAROUSEL INDICATOR */}
          <div className="pt-2 flex items-center justify-center gap-1.5 shrink-0">
            {slides.map((_, idx) => (
              <button
                key={idx}
                type="button"
                onClick={() => goToSlide(idx)}
                className={`transition-all duration-300 rounded-full ${
                  currentSlide === idx
                    ? "w-8 h-2 bg-amber-500 shadow-sm shadow-amber-500/50"
                    : "w-2 h-2 bg-slate-700 hover:bg-slate-600"
                }`}
                aria-label={`Pergi ke slide ${idx + 1}`}
              />
            ))}
          </div>
        </div>

        {/* HELPER TEXT BELOW FRAME */}
        <div className="text-center pt-2">
          <p className="text-[10px] sm:text-[11px] text-slate-400 font-medium">
            {!hasReachedEnd ? (
              <span className="text-amber-400 font-semibold">
                👉 Sila swipe atau tekan seterusnya hingga slide {totalSlides} untuk membuka butang pangkah (✕).
              </span>
            ) : (
              <span className="text-emerald-400 font-semibold flex items-center justify-center gap-1">
                <CheckCircle2 className="w-3.5 h-3.5" />
                Selesai membaca! Anda kini boleh menutup panduan ini.
              </span>
            )}
          </p>
        </div>
      </div>
    </div>
  );
}
