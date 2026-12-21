"use client";

interface UsageGuideFabProps {
  onClick: () => void;
}

export default function UsageGuideFab({ onClick }: UsageGuideFabProps) {
  return (
    <button
      type="button"
      onClick={onClick}
      aria-label="Buka panduan cara penggunaan"
      aria-haspopup="dialog"
      title="Cara Penggunaan"
      className="group relative flex items-center justify-center w-[72px] h-[72px] sm:w-[76px] sm:h-[76px] rounded-full bg-gradient-to-tr from-sky-600 via-blue-600 to-emerald-500 text-white shadow-xl shadow-blue-600/40 hover:shadow-blue-600/60 border-2 border-white/25 hover:scale-105 active:scale-95 transition-all duration-300 focus:outline-none focus:ring-4 focus:ring-blue-500/40"
    >
      {/* Notification pulse badge on top corner */}
      <span className="absolute -top-1 -right-1 flex h-3.5 w-3.5">
        <span className="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75" />
        <span className="relative inline-flex rounded-full h-3.5 w-3.5 bg-amber-500 border border-slate-900" />
      </span>

      <span className="font-black text-[9px] sm:text-[10px] tracking-wide uppercase leading-[1.15] text-center select-none drop-shadow-sm group-hover:scale-105 transition-transform">
        CARA
        <br />
        PENGGUNAAN
      </span>
    </button>
  );
}
