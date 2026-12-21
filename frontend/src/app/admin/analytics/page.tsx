"use client";

import { useEffect, useState } from "react";
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from "@/components/ui/card";
import { Button } from "@/components/ui/button";
import { Badge } from "@/components/ui/badge";
import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from "@/components/ui/table";
import {
  Activity,
  AlertCircle,
  BarChart3,
  Clock,
  Eye,
  Info,
  Loader2,
  MousePointerClick,
  RefreshCw,
  Target,
  Ticket,
  TrendingDown,
  TrendingUp,
  UserPlus,
  Users,
  Video,
} from "lucide-react";
import { useAuth } from "@/lib/auth";
import UserAnalyticsCards from "@/components/admin/UserAnalyticsCards";
import type {
  AnalyticsOverview,
  AttributionAnalytics,
  AttributionBreakdown,
  AttributionBucket,
  DailyTrendPoint,
  FeatureAnalytics,
  FeatureUsageRow,
} from "@/lib/analytics";
import {
  formatCurrency,
  formatDateTime,
  formatMonthKey,
  formatShortDate,
} from "@/lib/analytics";

function InfoNote({ children }: { children: React.ReactNode }) {
  return (
    <div className="flex items-start gap-2 rounded-lg border border-border bg-muted/40 p-3 text-xs text-muted-foreground">
      <Info className="w-4 h-4 shrink-0 mt-0.5 text-primary" />
      <p className="leading-relaxed">{children}</p>
    </div>
  );
}

function DailyActiveChart({ data }: { data: DailyTrendPoint[] }) {
  const max = Math.max(...data.map((point) => point.users), 1);
  const hasAny = data.some((point) => point.users > 0);
  const totalGuests = data.reduce((sum, point) => sum + point.guests, 0);

  return (
    <div className="space-y-4">
      <div className="relative">
        <div className="flex items-end gap-1 h-44 w-full">
          {data.map((point) => {
            const heightPct = point.users > 0 ? Math.max((point.users / max) * 100, 4) : 0;
            return (
              <div key={point.date} className="flex-1 h-full flex flex-col justify-end group">
                <div
                  className="w-full rounded-t bg-primary/60 group-hover:bg-primary transition-all"
                  style={{ height: `${heightPct}%` }}
                  title={`${point.date} — ${point.users} pengguna berdaftar aktif, ${point.guests} tetamu`}
                />
              </div>
            );
          })}
        </div>
        {!hasAny && (
          <div className="absolute inset-0 flex items-center justify-center text-xs text-muted-foreground bg-muted/20 rounded">
            Belum ada aktiviti pengguna berdaftar direkodkan untuk 30 hari ini.
          </div>
        )}
      </div>
      <div className="flex items-center justify-between text-[11px] text-muted-foreground">
        <span>{formatShortDate(data[0]?.date)}</span>
        <span>{formatShortDate(data[Math.floor(data.length / 2)]?.date)}</span>
        <span>{formatShortDate(data[data.length - 1]?.date)}</span>
      </div>
      <div className="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-muted-foreground">
        <span className="flex items-center gap-1.5">
          <span className="w-2.5 h-2.5 rounded-sm bg-primary" /> Pengguna berdaftar aktif
        </span>
        <span>Jumlah aktiviti tetamu (30 hari): {totalGuests.toLocaleString()}</span>
      </div>
    </div>
  );
}

function FeatureTrendBadge({ row }: { row: FeatureUsageRow }) {
  const pct = row.trend_7d_change_pct;
  const title = `7 hari terkini: ${row.trend_7d_current} pelawat • 7 hari sebelumnya: ${row.trend_7d_previous} pelawat`;

  if (pct === null) {
    if (row.trend_7d_previous === 0 && row.trend_7d_current > 0) {
      return (
        <span
          className="inline-flex items-center gap-0.5 text-xs font-semibold text-primary"
          title={title}
        >
          <TrendingUp className="w-3 h-3" /> Baharu
        </span>
      );
    }
    return (
      <span className="text-xs text-muted-foreground" title={title}>
        —
      </span>
    );
  }

  if (pct === 0) {
    return (
      <span className="text-xs text-muted-foreground" title={title}>
        0%
      </span>
    );
  }

  const positive = pct > 0;
  return (
    <span
      className={`inline-flex items-center gap-0.5 text-xs font-semibold ${
        positive ? "text-emerald-600 dark:text-emerald-400" : "text-destructive"
      }`}
      title={title}
    >
      {positive ? <TrendingUp className="w-3 h-3" /> : <TrendingDown className="w-3 h-3" />}
      {positive ? "+" : ""}
      {pct}%
    </span>
  );
}

function BreakdownCard({
  title,
  description,
  breakdown,
  mode,
  onModeChange,
  barClass,
}: {
  title: string;
  description: string;
  breakdown: AttributionBreakdown;
  mode: "feature" | "page";
  onModeChange: (mode: "feature" | "page") => void;
  barClass: string;
}) {
  const buckets: AttributionBucket[] =
    mode === "feature" ? breakdown.by_feature : breakdown.by_page;
  const max = Math.max(...buckets.map((bucket) => bucket.count), 1);

  return (
    <Card>
      <CardHeader className="pb-3">
        <div className="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-2">
          <div>
            <CardTitle className="text-base flex items-center gap-2">
              <MousePointerClick className="w-4 h-4 text-primary" />
              {title}
            </CardTitle>
            <CardDescription className="mt-1">{description}</CardDescription>
          </div>
          <div className="flex items-center gap-1 rounded-md border border-border p-0.5 bg-muted/40 shrink-0 w-fit">
            <Button
              type="button"
              size="sm"
              variant={mode === "feature" ? "secondary" : "ghost"}
              className="h-7 px-2 text-xs"
              onClick={() => onModeChange("feature")}
            >
              Ikut Ciri
            </Button>
            <Button
              type="button"
              size="sm"
              variant={mode === "page" ? "secondary" : "ghost"}
              className="h-7 px-2 text-xs"
              onClick={() => onModeChange("page")}
            >
              Ikut Halaman
            </Button>
          </div>
        </div>
      </CardHeader>
      <CardContent>
        {buckets.length === 0 ? (
          <p className="text-sm text-muted-foreground">Belum ada data atribusi.</p>
        ) : (
          <div className="space-y-3">
            {buckets.map((bucket) => {
              const primaryText = mode === "page" ? bucket.path ?? "Tidak diketahui" : bucket.label;
              return (
                <div key={bucket.key}>
                  <div className="flex items-start justify-between gap-3 text-sm">
                    <div className="min-w-0">
                      <p className="font-medium truncate">{primaryText}</p>
                      {mode === "page" && bucket.path && bucket.label !== bucket.path && (
                        <p className="text-[11px] text-muted-foreground">{bucket.label}</p>
                      )}
                    </div>
                    <div className="shrink-0 text-right">
                      <span className="font-semibold">{bucket.count.toLocaleString()}</span>
                      <span className="text-xs text-muted-foreground ml-1">
                        ({bucket.share_pct}%)
                      </span>
                    </div>
                  </div>
                  <div className="mt-1.5 h-2 w-full rounded-full bg-muted overflow-hidden">
                    <div
                      className={`h-full rounded-full ${barClass}`}
                      style={{ width: `${(bucket.count / max) * 100}%` }}
                    />
                  </div>
                </div>
              );
            })}
          </div>
        )}
      </CardContent>
    </Card>
  );
}

export default function AdminAnalyticsPage() {
  const { token } = useAuth();
  const [overview, setOverview] = useState<AnalyticsOverview | null>(null);
  const [attribution, setAttribution] = useState<AttributionAnalytics | null>(null);
  const [features, setFeatures] = useState<FeatureAnalytics | null>(null);
  const [days, setDays] = useState(30);
  const [loading, setLoading] = useState(true);
  const [featuresLoading, setFeaturesLoading] = useState(true);
  const [error, setError] = useState("");
  const [featuresError, setFeaturesError] = useState("");
  const [firstMode, setFirstMode] = useState<"feature" | "page">("feature");
  const [lastMode, setLastMode] = useState<"feature" | "page">("feature");

  useEffect(() => {
    let isMounted = true;

    const loadSummary = async () => {
      if (!token) return;
      try {
        setLoading(true);
        setError("");
        const headers = {
          Authorization: `Bearer ${token}`,
          Accept: "application/json",
        };
        const [overviewRes, attributionRes] = await Promise.all([
          fetch("/api/admin/analytics/overview", { headers }),
          fetch("/api/admin/analytics/attribution", { headers }),
        ]);
        if (!overviewRes.ok || !attributionRes.ok) {
          throw new Error("Gagal memuatkan data analitik.");
        }
        const [overviewData, attributionData] = await Promise.all([
          overviewRes.json(),
          attributionRes.json(),
        ]);
        if (isMounted) {
          setOverview(overviewData);
          setAttribution(attributionData);
        }
      } catch (err) {
        if (isMounted) {
          setError(err instanceof Error ? err.message : "Ralat sambungan pelayan.");
        }
      } finally {
        if (isMounted) setLoading(false);
      }
    };

    loadSummary();

    return () => {
      isMounted = false;
    };
  }, [token]);

  useEffect(() => {
    let isMounted = true;

    const loadFeatures = async () => {
      if (!token) return;
      try {
        setFeaturesLoading(true);
        setFeaturesError("");
        const res = await fetch(`/api/admin/analytics/features?days=${days}`, {
          headers: {
            Authorization: `Bearer ${token}`,
            Accept: "application/json",
          },
        });
        if (!res.ok) throw new Error("Gagal memuatkan data penggunaan ciri.");
        const data = await res.json();
        if (isMounted) setFeatures(data);
      } catch (err) {
        if (isMounted) {
          setFeaturesError(err instanceof Error ? err.message : "Ralat berlaku.");
        }
      } finally {
        if (isMounted) setFeaturesLoading(false);
      }
    };

    loadFeatures();

    return () => {
      isMounted = false;
    };
  }, [token, days]);

  if (loading) {
    return (
      <div className="p-6 flex flex-col justify-center items-center min-h-[40vh] gap-2">
        <Loader2 className="w-8 h-8 animate-spin text-primary" />
        <p className="text-muted-foreground text-sm">Memuatkan pusat analitik...</p>
      </div>
    );
  }

  if (error && !overview) {
    return (
      <div className="p-6 flex flex-col items-center gap-3 min-h-[40vh] justify-center">
        <AlertCircle className="w-10 h-10 text-destructive" />
        <p className="text-sm text-muted-foreground">{error}</p>
        <Button onClick={() => window.location.reload()} variant="outline" size="sm">
          Cuba Semula
        </Button>
      </div>
    );
  }

  if (!overview || !attribution) return null;

  const engagement = features?.engagement;

  return (
    <div className="p-6 space-y-6">
      <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
        <div>
          <h1 className="text-2xl font-bold flex items-center gap-2">
            <BarChart3 className="w-6 h-6 text-primary" />
            Pusat Analitik
          </h1>
          <p className="text-sm text-muted-foreground mt-1">
            Pantau penggunaan ciri, pertumbuhan pengguna dan atribusi pendaftaran
          </p>
        </div>
        <Button
          variant="outline"
          size="sm"
          onClick={() => window.location.reload()}
          className="w-fit"
        >
          <RefreshCw className="w-4 h-4 mr-2" />
          Segar Semula
        </Button>
      </div>

      <UserAnalyticsCards overview={overview} />

      <Card>
        <CardHeader className="pb-3">
          <CardTitle className="text-base flex items-center gap-2">
            <Info className="w-4 h-4 text-primary" />
            Panduan Istilah
          </CardTitle>
          <CardDescription>
            Maksud singkatan & istilah Inggeris yang digunakan dalam laporan ini
          </CardDescription>
        </CardHeader>
        <CardContent>
          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-3 text-xs">
            {[
              {
                term: "DAU (Daily Active Users)",
                desc: "Pengguna berdaftar unik yang aktif dalam sesuatu hari.",
              },
              {
                term: "WAU (Weekly Active Users)",
                desc: "Pengguna berdaftar unik yang aktif dalam 7 hari terakhir.",
              },
              {
                term: "MAU (Monthly Active Users)",
                desc: "Pengguna berdaftar unik yang aktif dalam 30 hari terakhir.",
              },
              {
                term: "Retensi / Returning Users",
                desc: "Pengguna bulan lepas yang kembali aktif bulan ini. Kadar retensi = peratus mereka daripada pengguna aktif bulan lepas.",
              },
              {
                term: "Sign-ups (Pendaftaran)",
                desc: "Bilangan akaun pengguna baharu yang didaftarkan.",
              },
              {
                term: "Paying Subscribers (Pelanggan Berbayar)",
                desc: "Pengguna dengan langganan berbayar yang masih aktif.",
              },
              {
                term: "Churn (Pembatalan)",
                desc: "Pelanggan yang memberhentikan langganan. Pertukaran atau naik taraf plan tidak dikira sebagai churn.",
              },
              {
                term: "Revenue (Hasil)",
                desc: "Jumlah nilai transaksi berbayar dalam tempoh dipaparkan.",
              },
              {
                term: "Atribusi Pendaftaran",
                desc: "Halaman yang dilihat pengguna sebelum mereka mendaftar — membantu melihat ciri yang menarik minat.",
              },
            ].map((item) => (
              <div key={item.term}>
                <p className="font-semibold text-foreground">{item.term}</p>
                <p className="text-muted-foreground leading-relaxed mt-0.5">{item.desc}</p>
              </div>
            ))}
          </div>
        </CardContent>
      </Card>

      <Card>
        <CardHeader className="pb-3">
          <CardTitle className="text-base flex items-center gap-2">
            <Activity className="w-4 h-4 text-primary" />
            Pengguna Aktif Harian (30 Hari Terakhir)
          </CardTitle>
          <CardDescription>
            Bilangan pengguna berdaftar unik yang aktif setiap hari (lawatan halaman, kuiz atau video)
          </CardDescription>
        </CardHeader>
        <CardContent>
          <DailyActiveChart data={overview.daily_active_trend} />
        </CardContent>
      </Card>

      <Card>
        <CardHeader className="pb-3">
          <CardTitle className="text-base flex items-center gap-2">
            <BarChart3 className="w-4 h-4 text-primary" />
            Trend Bulanan (12 Bulan)
          </CardTitle>
          <CardDescription>
            Prestasi pengguna, pendaftaran, langganan, churn (pembatalan) dan hasil mengikut bulan
          </CardDescription>
        </CardHeader>
        <CardContent className="p-0">
          <div className="overflow-x-auto">
            <Table>
              <TableHeader>
                <TableRow>
                  <TableHead>Bulan</TableHead>
                  <TableHead className="text-right">Pengguna Aktif</TableHead>
                  <TableHead className="text-right">Purata DAU (harian)</TableHead>
                  <TableHead className="text-right">Pendaftaran</TableHead>
                  <TableHead className="text-right">Langganan Baharu</TableHead>
                  <TableHead className="text-right">Pelanggan Berbayar Baharu</TableHead>
                  <TableHead className="text-right">Churn (pembatalan)</TableHead>
                  <TableHead className="text-right">Hasil</TableHead>
                </TableRow>
              </TableHeader>
              <TableBody>
                {overview.monthly_trend.map((month, index) => (
                  <TableRow
                    key={month.month}
                    className={index === overview.monthly_trend.length - 1 ? "bg-muted/30" : ""}
                  >
                    <TableCell className="font-medium whitespace-nowrap">
                      {formatMonthKey(month.month)}
                    </TableCell>
                    <TableCell className="text-right">
                      {month.active_users.toLocaleString()}
                    </TableCell>
                    <TableCell className="text-right">{month.avg_dau.toLocaleString()}</TableCell>
                    <TableCell className="text-right">{month.signups.toLocaleString()}</TableCell>
                    <TableCell className="text-right">
                      {month.new_subscribers.toLocaleString()}
                    </TableCell>
                    <TableCell className="text-right">
                      {month.new_paying_customers.toLocaleString()}
                    </TableCell>
                    <TableCell className="text-right">{month.churned.toLocaleString()}</TableCell>
                    <TableCell className="text-right whitespace-nowrap">
                      {formatCurrency(month.revenue)}
                    </TableCell>
                  </TableRow>
                ))}
              </TableBody>
            </Table>
          </div>
        </CardContent>
      </Card>

      <div className="space-y-4">
        <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
          <div>
            <h2 className="text-lg font-bold flex items-center gap-2">
              <Eye className="w-5 h-5 text-primary" />
              Penggunaan Ciri
            </h2>
            <p className="text-xs text-muted-foreground">
              Halaman & ciri yang paling kerap digunakan — tentukan sama ada ciri benar-benar memberi
              manfaat
            </p>
          </div>
          <div className="flex items-center gap-1 rounded-lg border border-border p-1 bg-muted/40 w-fit">
            {[7, 30, 90].map((period) => (
              <Button
                key={period}
                type="button"
                size="sm"
                variant={days === period ? "secondary" : "ghost"}
                className="h-7 px-2.5 text-xs"
                onClick={() => setDays(period)}
              >
                {period} Hari
              </Button>
            ))}
          </div>
        </div>

        {featuresError && (
          <Card className="border-destructive/30 bg-destructive/5 text-destructive p-4 flex items-center gap-3">
            <AlertCircle className="w-5 h-5 shrink-0" />
            <p className="text-sm font-medium">{featuresError}</p>
          </Card>
        )}

        {engagement && (
          <div className="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <Card>
              <CardContent className="p-4 space-y-1">
                <div className="flex items-center justify-between">
                  <span className="text-xs font-semibold uppercase tracking-wide text-muted-foreground">
                    Kuiz
                  </span>
                  <Target className="w-4 h-4 text-primary" />
                </div>
                <p className="text-2xl font-extrabold">{engagement.quiz.sessions.toLocaleString()}</p>
                <p className="text-xs text-muted-foreground">
                  Sesi dimulakan • {engagement.quiz.completed.toLocaleString()} siap (
                  {engagement.quiz.completion_rate_pct}%) •{" "}
                  {engagement.quiz.unique_users.toLocaleString()} pengguna unik
                </p>
              </CardContent>
            </Card>
            <Card>
              <CardContent className="p-4 space-y-1">
                <div className="flex items-center justify-between">
                  <span className="text-xs font-semibold uppercase tracking-wide text-muted-foreground">
                    Video
                  </span>
                  <Video className="w-4 h-4 text-primary" />
                </div>
                <p className="text-2xl font-extrabold">
                  {engagement.video.learners.toLocaleString()}
                </p>
                <p className="text-xs text-muted-foreground">
                  Pelajar menonton video • {engagement.video.completed.toLocaleString()} video siap
                  ditonton
                </p>
              </CardContent>
            </Card>
            <Card>
              <CardContent className="p-4 space-y-1">
                <div className="flex items-center justify-between">
                  <span className="text-xs font-semibold uppercase tracking-wide text-muted-foreground">
                    Kupon / Promo
                  </span>
                  <Ticket className="w-4 h-4 text-primary" />
                </div>
                <p className="text-2xl font-extrabold">
                  {engagement.coupons.redemptions.toLocaleString()}
                </p>
                <p className="text-xs text-muted-foreground">
                  Tebusan kupon • {engagement.coupons.unique_users.toLocaleString()} pengguna unik
                </p>
              </CardContent>
            </Card>
          </div>
        )}

        <Card>
          <CardContent className="p-0">
            {featuresLoading && !features ? (
              <div className="p-8 flex justify-center">
                <Loader2 className="w-6 h-6 animate-spin text-primary" />
              </div>
            ) : features ? (
              <div
                className={`overflow-x-auto transition-opacity ${
                  featuresLoading ? "opacity-60" : ""
                }`}
              >
                <Table>
                  <TableHeader>
                    <TableRow>
                      <TableHead>Ciri / Halaman</TableHead>
                      <TableHead className="text-right">Paparan</TableHead>
                      <TableHead className="text-right">Pelawat Unik</TableHead>
                      <TableHead className="text-right">Pengguna Berdaftar</TableHead>
                      <TableHead className="text-right">Tetamu</TableHead>
                      <TableHead className="text-right">Bahagian</TableHead>
                      <TableHead className="text-right">Trend 7 Hari</TableHead>
                      <TableHead className="text-right">Terakhir Digunakan</TableHead>
                    </TableRow>
                  </TableHeader>
                  <TableBody>
                    {features.features.map((feature) => (
                      <TableRow
                        key={feature.key}
                        className={feature.views === 0 ? "opacity-50" : ""}
                      >
                        <TableCell>
                          <div>
                            <p className="font-medium">{feature.label}</p>
                            <p className="text-[11px] text-muted-foreground font-mono">
                              {feature.path}
                            </p>
                          </div>
                        </TableCell>
                        <TableCell className="text-right font-semibold">
                          {feature.views.toLocaleString()}
                        </TableCell>
                        <TableCell className="text-right">
                          {feature.unique_visitors.toLocaleString()}
                        </TableCell>
                        <TableCell className="text-right">
                          {feature.unique_users.toLocaleString()}
                        </TableCell>
                        <TableCell className="text-right">
                          {feature.guest_visitors.toLocaleString()}
                        </TableCell>
                        <TableCell className="text-right">
                          <div className="flex items-center justify-end gap-2">
                            <span className="text-xs text-muted-foreground w-10 text-right">
                              {feature.share_pct}%
                            </span>
                            <div className="w-16 h-1.5 rounded-full bg-muted overflow-hidden hidden md:block">
                              <div
                                className="h-full bg-primary rounded-full"
                                style={{ width: `${Math.min(feature.share_pct, 100)}%` }}
                              />
                            </div>
                          </div>
                        </TableCell>
                        <TableCell className="text-right">
                          <FeatureTrendBadge row={feature} />
                        </TableCell>
                        <TableCell className="text-right text-xs text-muted-foreground whitespace-nowrap">
                          {formatDateTime(feature.last_used_at)}
                        </TableCell>
                      </TableRow>
                    ))}
                  </TableBody>
                </Table>
              </div>
            ) : null}
          </CardContent>
        </Card>
        {features && features.features.every((feature) => feature.views === 0) && (
          <InfoNote>
            Belum ada data paparan halaman untuk tempoh ini. Data penggunaan ciri mula dikumpul secara
            automatik selepas ciri analitik ini diaktifkan.
          </InfoNote>
        )}
      </div>

      <div className="space-y-4">
        <div>
          <h2 className="text-lg font-bold flex items-center gap-2">
            <UserPlus className="w-5 h-5 text-primary" />
            Atribusi Pendaftaran
          </h2>
          <p className="text-xs text-muted-foreground">
            Fahami halaman yang menarik minat pengguna sebelum mereka mendaftar
          </p>
        </div>

        <InfoNote>
          Halaman pertama & halaman terakhir sebelum pendaftaran direkodkan secara automatik untuk
          pendaftaran baharu (e-mel & Google). Pengguna yang mendaftar sebelum ciri ini diaktifkan
          dipaparkan sebagai tanpa data atribusi.
        </InfoNote>

        <div className="grid grid-cols-1 sm:grid-cols-3 gap-4">
          <Card>
            <CardContent className="p-4 flex items-center gap-3">
              <Users className="w-7 h-7 text-primary shrink-0" />
              <div>
                <div className="text-2xl font-extrabold">
                  {attribution.total_signups.toLocaleString()}
                </div>
                <div className="text-xs text-muted-foreground">Jumlah pengguna berdaftar</div>
              </div>
            </CardContent>
          </Card>
          <Card>
            <CardContent className="p-4 flex items-center gap-3">
              <MousePointerClick className="w-7 h-7 text-emerald-600 dark:text-emerald-400 shrink-0" />
              <div>
                <div className="text-2xl font-extrabold">
                  {attribution.attributed_signups.toLocaleString()}
                </div>
                <div className="text-xs text-muted-foreground">Pendaftaran dengan data atribusi</div>
              </div>
            </CardContent>
          </Card>
          <Card>
            <CardContent className="p-4 flex items-center gap-3">
              <Clock className="w-7 h-7 text-muted-foreground shrink-0" />
              <div>
                <div className="text-2xl font-extrabold">
                  {attribution.unattributed_signups.toLocaleString()}
                </div>
                <div className="text-xs text-muted-foreground">Tanpa data (pengguna lama)</div>
              </div>
            </CardContent>
          </Card>
        </div>

        <div className="grid grid-cols-1 lg:grid-cols-2 gap-4">
          <BreakdownCard
            title="Halaman Terakhir Sebelum Daftar"
            description="Halaman yang sedang dibuka sebelum pengguna membuat pendaftaran — petunjuk utama perkara yang menarik mereka"
            breakdown={attribution.last_page}
            mode={lastMode}
            onModeChange={setLastMode}
            barClass="bg-primary"
          />
          <BreakdownCard
            title="Halaman Pertama Dibuka"
            description="Halaman pertama yang dibuka oleh pelawat — petunjuk minat awal mereka"
            breakdown={attribution.first_page}
            mode={firstMode}
            onModeChange={setFirstMode}
            barClass="bg-emerald-500"
          />
        </div>

        <Card>
          <CardHeader className="pb-3">
            <CardTitle className="text-base flex items-center gap-2">
              <UserPlus className="w-4 h-4 text-primary" />
              Pendaftaran Terkini & Atribusi
            </CardTitle>
            <CardDescription>
              25 pendaftaran terkini berserta halaman pertama dan halaman terakhir sebelum mendaftar
            </CardDescription>
          </CardHeader>
          <CardContent className="p-0">
            <div className="overflow-x-auto">
              <Table>
                <TableHeader>
                  <TableRow>
                    <TableHead>Pengguna</TableHead>
                    <TableHead>Kaedah</TableHead>
                    <TableHead>Halaman Pertama</TableHead>
                    <TableHead>Halaman Terakhir Sebelum Daftar</TableHead>
                    <TableHead className="text-right">Tarikh</TableHead>
                  </TableRow>
                </TableHeader>
                <TableBody>
                  {attribution.recent.length === 0 ? (
                    <TableRow>
                      <TableCell colSpan={5} className="text-center py-8 text-muted-foreground">
                        Belum ada rekod atribusi. Pendaftaran baharu akan direkodkan secara automatik.
                      </TableCell>
                    </TableRow>
                  ) : (
                    attribution.recent.map((record) => (
                      <TableRow key={record.user_id}>
                        <TableCell>
                          <p className="font-medium text-sm">{record.name ?? "—"}</p>
                          <p className="text-xs text-muted-foreground">{record.email ?? "—"}</p>
                        </TableCell>
                        <TableCell>
                          <Badge variant="secondary" className="text-[11px]">
                            {record.method === "google"
                              ? "Google"
                              : record.method === "password"
                                ? "E-mel"
                                : "—"}
                          </Badge>
                        </TableCell>
                        <TableCell>
                          <p className="text-sm font-medium">{record.first_page_label}</p>
                          {record.first_page && (
                            <p className="text-[11px] text-muted-foreground font-mono">
                              {record.first_page}
                            </p>
                          )}
                        </TableCell>
                        <TableCell>
                          <p className="text-sm font-medium">{record.last_page_label}</p>
                          {record.last_page && (
                            <p className="text-[11px] text-muted-foreground font-mono">
                              {record.last_page}
                            </p>
                          )}
                        </TableCell>
                        <TableCell className="text-right text-xs text-muted-foreground whitespace-nowrap">
                          {formatDateTime(record.signed_up_at)}
                        </TableCell>
                      </TableRow>
                    ))
                  )}
                </TableBody>
              </Table>
            </div>
          </CardContent>
        </Card>
      </div>
    </div>
  );
}
