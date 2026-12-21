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
      className="group relative flex items-center justify-center w-14 h-14 sm:w-16 sm:h-16 rounded-full bg-gradient-to-tr from-purple-600 via-indigo-600 to-purple-500 text-white shadow-xl shadow-purple-600/40 hover:shadow-purple-600/60 border-2 border-white/20 hover:scale-105 active:scale-95 transition-all duration-300 focus:outline-none focus:ring-4 focus:ring-purple-500/40 px-0.5"
    >
      {/* Notification pulse badge on top corner */}
      <span className="absolute -top-1 -right-1 flex h-3.5 w-3.5">
        <span className="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75" />
        <span className="relative inline-flex rounded-full h-3.5 w-3.5 bg-amber-500 border border-slate-900" />
      </span>

      <span className="font-black text-[6.5px] sm:text-[7.5px] tracking-tight uppercase leading-[1.1] text-center select-none drop-shadow-sm group-hover:scale-105 transition-transform whitespace-nowrap">
        CARA
        <br />
        PENGGUNAAN
      </span>
    </button>
  );
}
