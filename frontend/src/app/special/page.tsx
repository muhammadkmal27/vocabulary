"use client";

import { useEffect, useState } from "react";
import Link from "next/link";
import { Button } from "@/components/ui/button";
import { Card, CardContent } from "@/components/ui/card";
import { Badge } from "@/components/ui/badge";
import { Play, Lock, Sparkles, Loader2, Video, CheckCircle2, Circle, RotateCcw } from "lucide-react";
import { useAuth } from "@/lib/auth";
import { useAlert } from "@/components/ui/AlertConfirmProvider";
import BottomNav from "@/components/BottomNav";
import SpecialNoticeModal from "@/components/special/SpecialNoticeModal";
import UsageGuideFab from "@/components/guide/UsageGuideFab";
import UsageGuideModal from "@/components/guide/UsageGuideModal";
import { SPECIAL_USAGE_SLIDES } from "@/components/guide/usageGuides";

interface UserVideoProgress {
  is_completed: boolean;
  last_watched_seconds: number;
  duration_seconds: number;
  progress_percent: number;
  last_watched_at: string | null;
}

interface YoutubeVideoData {
  id: string;
  title: string;
  youtube_video_id: string;
  thumbnail_url: string;
  category: string;
  is_premium: boolean;
  is_free: boolean;
  is_locked: boolean;
  is_user_premium?: boolean;
  user_progress?: UserVideoProgress;
}

export default function SpecialVideoPage() {
  const { user, token, isLoading: authLoading } = useAuth();
  const { toast } = useAlert();
  const [videos, setVideos] = useState<YoutubeVideoData[]>([]);
  const [loading, setLoading] = useState(true);
  const [togglingId, setTogglingId] = useState<string | null>(null);
  const [showNoticeModal, setShowNoticeModal] = useState(false);
  const [showGuideModal, setShowGuideModal] = useState(false);

  useEffect(() => {
    if (authLoading) return;

    const fetchVideos = async () => {
      try {
        const headers: Record<string, string> = {
          Accept: "application/json",
        };
        if (token) {
          headers["Authorization"] = `Bearer ${token}`;
        }
        const res = await fetch("/api/videos?category=Special", { headers });
        if (res.ok) {
          const data = await res.json();
          setVideos(data);
        }
      } catch (err) {
        console.error("Gagal mengambil senarai video khas", err);
      } finally {
        setLoading(false);
      }
    };

    fetchVideos();
  }, [token, authLoading]);

  const handleToggleComplete = async (e: React.MouseEvent, videoId: string) => {
    e.preventDefault();
    e.stopPropagation();

    if (!token) {
      toast("Sila log masuk untuk menanda kemajuan video.", "error");
      return;
    }

    setTogglingId(videoId);

    // Optimistic UI update
    setVideos((prev) =>
      prev.map((v) => {
        if (v.id === videoId) {
          const currentStatus = v.user_progress?.is_completed || false;
          const nextStatus = !currentStatus;
          return {
            ...v,
            user_progress: {
              is_completed: nextStatus,
              last_watched_seconds: nextStatus ? (v.user_progress?.duration_seconds || 0) : 0,
              duration_seconds: v.user_progress?.duration_seconds || 0,
              progress_percent: nextStatus ? 100 : 0,
              last_watched_at: new Date().toISOString(),
            },
          };
        }
        return v;
      })
    );

    try {
      const res = await fetch(`/api/videos/${videoId}/toggle-complete`, {
        method: "POST",
        headers: {
          Authorization: `Bearer ${token}`,
          Accept: "application/json",
        },
      });

      if (!res.ok) {
        toast("Gagal mengemaskini status video.", "error");
      }
    } catch {
      toast("Ralat menyambung ke pelayan.", "error");
    } finally {
      setTogglingId(null);
    }
  };

  return (
    <div className="min-h-screen bg-background flex flex-col">
      {/* HEADER SECTION */}
      <header className="border-b border-border bg-background/80 backdrop-blur-sm sticky top-0 z-50">
        <nav className="max-w-4xl mx-auto px-4 h-16 flex items-center justify-between">
          <div className="flex-1 flex items-center justify-start min-w-0">
            <div className="flex items-center gap-3 min-w-0">
              <div className="p-2 bg-primary/10 rounded-xl text-primary shrink-0">
                <Video className="w-5 h-5" />
              </div>
              <div className="min-w-0">
                <h1 className="font-bold text-lg leading-none truncate">Video Khas</h1>
                <p className="text-xs text-muted-foreground mt-1 hidden sm:block truncate">Siri Ceramah Agama Dwi-Bahasa</p>
              </div>
            </div>
          </div>

          <div className="hidden lg:flex items-center justify-center gap-2 shrink-0">
            <Link href="/">
              <Button variant="ghost" size="sm">Rumah</Button>
            </Link>
            <Link href="/video">
              <Button variant="ghost" size="sm">Video</Button>
            </Link>
            <Link href="/special">
              <Button variant="secondary" size="sm" className="gap-1.5 border border-emerald-500/30 text-emerald-400">
                <Sparkles className="w-3.5 h-3.5 fill-current" />
                Special
              </Button>
            </Link>
            <Link href="/subscription">
              <Button variant="ghost" size="sm">Langganan</Button>
            </Link>
            <Link href="/profile">
              <Button variant="ghost" size="sm">Profil</Button>
            </Link>
          </div>

          <div className="flex-1 flex items-center justify-end min-w-0">
            <Badge variant="outline" className="border-primary/20 text-primary gap-1.5 py-1 shrink-0">
              <span className="w-2 h-2 rounded-full bg-emerald-500 animate-pulse" />
              Edisi Khas
            </Badge>
          </div>
        </nav>
      </header>

      <main className="max-w-5xl mx-auto px-4 py-6 space-y-8 pb-24 lg:pb-8 flex-1 w-full">
        {/* HERO BANNER - HIGHLIGHT DUAL SUBTITLES */}
        <section className="relative overflow-hidden rounded-2xl bg-gradient-to-r from-emerald-500/10 via-teal-500/10 to-transparent border border-emerald-500/20 p-6 sm:p-8">
          <div className="absolute right-0 top-0 translate-x-10 -translate-y-10 w-40 h-40 bg-primary/20 blur-3xl rounded-full" />
          <div className="max-w-2xl space-y-4">
            <Badge className="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold gap-1 py-1">
              <Sparkles className="w-3 h-3 fill-current" /> Siri Khas Agama
            </Badge>
            <h2 className="text-2xl sm:text-4xl font-extrabold tracking-tight leading-tight">
              Special! Belajar Agama Sambil Belajar Bahasa English dengan <span className="text-primary bg-primary/10 px-2 py-0.5 rounded-lg border border-primary/20">Dual Subtitles</span>
            </h2>
            <p className="text-muted-foreground text-sm sm:text-base leading-relaxed">
              Tonton ceramah agama pilihan bertaraf antarabangsa yang dilengkapi dengan dwi-sari kata (Bahasa Inggeris + terjemahan Bahasa Melayu) serentak. Klik pada transkrip interaktif untuk melompat ke babak kegemaran anda atau simpan ayat terus ke sesi hafalan anda!
            </p>
          </div>
        </section>

        {/* SENARAI VIDEO */}
        <section className="space-y-4">
          <div className="flex items-center justify-between">
            <h3 className="text-lg font-bold">Senarai Video Ceramah Khas</h3>
            {videos.length > 0 && token && (
              <span className="text-xs text-muted-foreground">
                Selesai:{" "}
                <span className="font-bold text-emerald-400">
                  {videos.filter((v) => v.user_progress?.is_completed).length}
                </span>{" "}
                / {videos.length} video
              </span>
            )}
          </div>

          {loading ? (
            <div className="flex justify-center py-12">
              <Loader2 className="w-8 h-8 animate-spin text-primary" />
            </div>
          ) : videos.length === 0 ? (
            <div className="text-center py-12 text-muted-foreground">
              Tiada video khas yang dijumpai buat masa ini.
            </div>
          ) : (
            <div className="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
              {videos.map((video) => {
                const isCompleted = video.user_progress?.is_completed || false;
                const progressPercent = video.user_progress?.progress_percent || 0;
                const hasWatchedSome = progressPercent > 0 && !isCompleted;
                const isFullAccess = Boolean(video.is_user_premium || user?.subscribed || user?.role === "admin");

                return (
                  <Card key={video.id} className="overflow-hidden border-border bg-card group hover:border-primary/50 transition-all flex flex-col h-full relative">
                    {/* THUMBNAIL */}
                    <div className="relative aspect-video bg-muted overflow-hidden">
                      {/* eslint-disable-next-line @next/next/no-img-element */}
                      <img
                        src={video.thumbnail_url || `https://img.youtube.com/vi/${video.youtube_video_id}/mqdefault.jpg`}
                        alt={video.title}
                        className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                      />
                      <div className="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                        <Play className="w-10 h-10 text-white fill-white" />
                      </div>

                      {/* BADGES KIRI: "Feature Penuh" jika Langganan Aktif, atau "Percuma" + "Feature Terbatas" jika Percuma */}
                      <div className="absolute top-2 left-2 z-10 flex flex-col items-start gap-1">
                        {isFullAccess ? (
                          <Badge className="bg-amber-500 hover:bg-amber-500 text-black text-[11px] px-2 py-0.5 font-bold shadow-sm border border-amber-400/40 flex items-center gap-1">
                            <Sparkles className="w-3 h-3 fill-current" />
                            Feature Penuh
                          </Badge>
                        ) : (
                          <>
                            <Badge className="bg-green-600 hover:bg-green-600 text-white text-[11px] px-2 py-0.5 font-semibold shadow-sm">
                              Percuma
                            </Badge>
                            <Badge className="bg-amber-600 hover:bg-amber-600 text-black text-[10px] px-2 py-0.5 font-bold shadow-sm border border-amber-500/30">
                              Feature Terbatas
                            </Badge>
                          </>
                        )}
                      </div>

                      {/* BADGES KANAN (Status Selesai / Tick box) */}
                      <div className="absolute top-2 right-2 z-10 flex items-center gap-1.5">
                        {isCompleted && (
                          <Badge className="bg-emerald-600 hover:bg-emerald-600 text-white gap-1 text-[11px] px-2 py-0.5 shadow-md">
                            <CheckCircle2 className="w-3.5 h-3.5" /> Selesai
                          </Badge>
                        )}
                        {token && (
                          <button
                            type="button"
                            onClick={(e) => handleToggleComplete(e, video.id)}
                            disabled={togglingId === video.id}
                            title={isCompleted ? "Tandakan belum selesai" : "Tandakan sudah selesai"}
                            className={`p-1 rounded-full transition-all shadow-md backdrop-blur-md ${
                              isCompleted
                                ? "bg-emerald-500/90 text-white hover:bg-emerald-600"
                                : "bg-black/60 text-white/80 hover:bg-black/80 hover:text-white"
                            }`}
                          >
                            {togglingId === video.id ? (
                              <Loader2 className="w-4 h-4 animate-spin" />
                            ) : isCompleted ? (
                              <CheckCircle2 className="w-4 h-4 text-emerald-400" />
                            ) : (
                              <Circle className="w-4 h-4" />
                            )}
                          </button>
                        )}
                      </div>

                      {/* PROGRESS BAR */}
                      {progressPercent > 0 && (
                        <div className="absolute bottom-0 left-0 right-0 h-1 bg-black/40">
                          <div
                            className={`h-full ${isCompleted ? "bg-emerald-500" : "bg-primary"}`}
                            style={{ width: `${progressPercent}%` }}
                          />
                        </div>
                      )}
                    </div>

                    {/* CONTENT */}
                    <CardContent className="p-4 flex flex-col justify-between flex-grow gap-4">
                      <div className="space-y-1.5">
                        <div className="flex items-center justify-between text-xs text-muted-foreground font-semibold">
                          <span className="uppercase tracking-wider">{video.category || "Special"}</span>
                          {hasWatchedSome && (
                            <span className="text-primary text-[11px]">
                              {progressPercent}% ditonton
                            </span>
                          )}
                        </div>
                        <h4 className="font-bold text-base leading-snug line-clamp-2">
                          {video.title}
                        </h4>
                      </div>

                      <div className="space-y-2">
                        <Link href={`/special/${video.id}`} className="w-full block">
                          {isCompleted ? (
                            <Button variant="outline" className="w-full gap-2 border-emerald-500/40 text-emerald-400 hover:bg-emerald-500/10">
                              <RotateCcw className="w-4 h-4" /> Tonton Semula
                            </Button>
                          ) : hasWatchedSome ? (
                            <Button className="w-full gap-2">
                              <Play className="w-4 h-4 fill-current" /> Sambung Tonton ({progressPercent}%)
                            </Button>
                          ) : (
                            <Button className="w-full gap-2">
                              <Play className="w-4 h-4 fill-current" /> Mula Belajar
                            </Button>
                          )}
                        </Link>
                      </div>
                    </CardContent>
                  </Card>
                );
              })}
            </div>
          )}
        </section>
      </main>

      {/* FLOATING ACTION BUTTONS: CARA PENGGUNAAN (ATAS) & NOTIS (BAWAH) */}
      <div className="fixed bottom-20 right-4 sm:right-6 lg:bottom-6 lg:right-8 z-40 flex flex-col items-center gap-3">
        <UsageGuideFab onClick={() => setShowGuideModal(true)} />

        <button
          type="button"
          onClick={() => setShowNoticeModal(true)}
          aria-label="Buka notis makluman ciri khas"
          title="Buka Notis Ciri Khas"
          className="group relative flex items-center justify-center w-14 h-14 sm:w-16 sm:h-16 rounded-full bg-gradient-to-tr from-purple-600 via-indigo-600 to-purple-500 text-white shadow-xl shadow-purple-600/40 hover:shadow-purple-600/60 border-2 border-white/20 hover:scale-105 active:scale-95 transition-all duration-300 focus:outline-none focus:ring-4 focus:ring-purple-500/40"
        >
          {/* Notification pulse badge on top corner */}
          <span className="absolute -top-1 -right-1 flex h-3.5 w-3.5">
            <span className="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75" />
            <span className="relative inline-flex rounded-full h-3.5 w-3.5 bg-amber-500 border border-slate-900" />
          </span>

          {/* Text 'Notis' inside */}
          <span className="font-black text-xs sm:text-sm tracking-wider uppercase select-none drop-shadow-sm group-hover:scale-105 transition-transform">
            Notis
          </span>
        </button>
      </div>

      {/* POPUP NOTIS CIRI KHAS */}
      <SpecialNoticeModal
        isOpen={showNoticeModal}
        onClose={() => setShowNoticeModal(false)}
      />

      {/* POPUP CARA PENGGUNAAN */}
      <UsageGuideModal
        isOpen={showGuideModal}
        onClose={() => setShowGuideModal(false)}
        slides={SPECIAL_USAGE_SLIDES}
      />

      <BottomNav />
    </div>
  );
}
