"use client";

import type { ReactNode } from "react";
import { Card, CardContent } from "@/components/ui/card";
import {
  Activity,
  Calendar,
  CreditCard,
  DollarSign,
  RefreshCw,
  TrendingDown,
  TrendingUp,
  UserPlus,
  Users,
} from "lucide-react";
import type { AnalyticsOverview, MetricComparison } from "@/lib/analytics";
import { formatCurrency } from "@/lib/analytics";

function ChangeBadge({
  current,
  previous,
  changePct,
  invert = false,
}: {
  current: number;
  previous: number;
  changePct: number | null;
  invert?: boolean;
}) {
  if (changePct === null) {
    if (previous === 0 && current > 0) {
      const className = invert
        ? "bg-destructive/10 text-destructive"
        : "bg-primary/10 text-primary";
      return (
        <span
          className={`inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[11px] font-semibold ${className}`}
          title="Tiada data tempoh sebelumnya"
        >
          <TrendingUp className="w-3 h-3" />
          Baharu
        </span>
      );
    }
    return (
      <span className="inline-flex items-center px-1.5 py-0.5 rounded text-[11px] font-semibold bg-muted text-muted-foreground">
        —
      </span>
    );
  }

  if (changePct === 0) {
    return (
      <span className="inline-flex items-center px-1.5 py-0.5 rounded text-[11px] font-semibold bg-muted text-muted-foreground">
        0%
      </span>
    );
  }

  const positive = changePct > 0;
  const good = invert ? !positive : positive;
  return (
    <span
      className={`inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[11px] font-semibold ${
        good
          ? "bg-emerald-500/10 text-emerald-600 dark:text-emerald-400"
          : "bg-destructive/10 text-destructive"
      }`}
      title={`Tempoh sebelumnya: ${previous.toLocaleString()}`}
    >
      {positive ? <TrendingUp className="w-3 h-3" /> : <TrendingDown className="w-3 h-3" />}
      {positive ? "+" : ""}
      {changePct}%
    </span>
  );
}

function MetricCard({
  icon: Icon,
  label,
  term,
  value,
  subtitle,
  metric,
  invert = false,
  iconClass = "text-primary",
}: {
  icon: typeof Activity;
  label: string;
  term?: string;
  value: ReactNode;
  subtitle?: ReactNode;
  metric?: MetricComparison;
  invert?: boolean;
  iconClass?: string;
}) {
  return (
    <Card className="border-border bg-card shadow-sm">
      <CardContent className="p-5 space-y-3">
        <div className="flex items-center justify-between gap-2">
          <div>
            <span className="text-[11px] font-semibold uppercase tracking-wide text-muted-foreground">
              {label}
            </span>
            {term && (
              <p className="text-[11px] text-muted-foreground/90 leading-snug mt-0.5">{term}</p>
            )}
          </div>
          <Icon className={`w-4 h-4 shrink-0 ${iconClass}`} />
        </div>
        <div className="flex items-end justify-between gap-2">
          <div className="text-2xl font-extrabold tracking-tight text-foreground">{value}</div>
          {metric && (
            <ChangeBadge
              current={metric.value}
              previous={metric.previous}
              changePct={metric.change_pct}
              invert={invert}
            />
          )}
        </div>
        {subtitle && <div className="text-xs text-muted-foreground leading-snug">{subtitle}</div>}
      </CardContent>
    </Card>
  );
}

export default function UserAnalyticsCards({ overview }: { overview: AnalyticsOverview }) {
  const { dau, wau, mau, returning_users, signups, paying, churn, revenue } = overview;

  const retentionText =
    returning_users.retention_rate_pct !== null ? `${returning_users.retention_rate_pct}%` : "—";
  const churnRateText = churn.churn_rate_pct !== null ? `${churn.churn_rate_pct}%` : "—";

  return (
    <div className="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
      <MetricCard
        icon={Activity}
        label="DAU"
        term="Daily Active Users — pengguna aktif harian"
        value={dau.value.toLocaleString()}
        metric={dau}
        subtitle={`Pengguna berdaftar unik yang aktif hari ini • semalam: ${dau.previous.toLocaleString()}`}
        iconClass="text-emerald-600 dark:text-emerald-400"
      />
      <MetricCard
        icon={Calendar}
        label="WAU"
        term="Weekly Active Users — pengguna aktif mingguan"
        value={wau.value.toLocaleString()}
        metric={wau}
        subtitle={`Pengguna aktif 7 hari terakhir • sebelumnya: ${wau.previous.toLocaleString()}`}
        iconClass="text-primary"
      />
      <MetricCard
        icon={Users}
        label="MAU"
        term="Monthly Active Users — pengguna aktif bulanan"
        value={mau.value.toLocaleString()}
        metric={mau}
        subtitle={`Pengguna aktif 30 hari terakhir • sebelumnya: ${mau.previous.toLocaleString()}`}
        iconClass="text-primary"
      />
      <MetricCard
        icon={RefreshCw}
        label="Pengguna Berulang"
        term="Returning Users / Retensi — pengguna bulan lepas yang kembali aktif"
        value={returning_users.value.toLocaleString()}
        metric={returning_users}
        subtitle={`Kadar retensi: ${retentionText} • aktif bulan lepas: ${returning_users.previous_month_active.toLocaleString()}`}
        iconClass="text-emerald-600 dark:text-emerald-400"
      />
      <MetricCard
        icon={UserPlus}
        label="Pendaftaran Baharu"
        term="Sign-ups — pendaftaran akaun baharu"
        value={signups.value.toLocaleString()}
        metric={signups}
        subtitle={`Bulan ini • bulan lepas: ${signups.previous.toLocaleString()}`}
        iconClass="text-primary"
      />
      <MetricCard
        icon={CreditCard}
        label="Pelanggan Berbayar"
        term="Paying Subscribers — pelanggan yang membayar langganan"
        value={paying.active_subscribers.toLocaleString()}
        metric={paying.new_paying_customers}
        subtitle={`Pelanggan berbayar aktif • baharu bulan ini: ${paying.new_paying_customers.value.toLocaleString()} • langganan baharu: ${paying.new_subscribers.value.toLocaleString()}`}
        iconClass="text-success"
      />
      <MetricCard
        icon={TrendingDown}
        label="Churn"
        term="Churn / Pembatalan — pelanggan yang berhenti melanggan"
        value={churn.value.toLocaleString()}
        metric={churn}
        invert
        subtitle={`Kadar pembatalan: ${churnRateText} • bulan lepas: ${churn.previous.toLocaleString()}`}
        iconClass="text-destructive"
      />
      <MetricCard
        icon={DollarSign}
        label="Hasil Bulan Ini"
        term="Revenue — pendapatan daripada transaksi berbayar"
        value={formatCurrency(revenue.current)}
        metric={{
          value: revenue.current,
          previous: revenue.previous,
          change_pct: revenue.change_pct,
        }}
        subtitle={`Bulan lepas: ${formatCurrency(revenue.previous)}`}
        iconClass="text-success"
      />
    </div>
  );
}
