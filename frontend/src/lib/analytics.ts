export interface MetricComparison {
  value: number;
  previous: number;
  change_pct: number | null;
}

export interface DailyTrendPoint {
  date: string;
  users: number;
  guests: number;
}

export interface MonthlyTrendPoint {
  month: string;
  active_users: number;
  avg_dau: number;
  signups: number;
  new_subscribers: number;
  new_paying_customers: number;
  churned: number;
  revenue: number;
}

export interface AnalyticsOverview {
  generated_at: string;
  period: { month: string; previous_month: string };
  totals: {
    total_users: number;
    total_visitors: number;
    active_subscribers: number;
    paying_customers_total: number;
  };
  dau: MetricComparison & { date: string; previous_date: string };
  wau: MetricComparison;
  mau: MetricComparison;
  returning_users: {
    value: number;
    previous: number;
    change_pct: number | null;
    retention_rate_pct: number | null;
    previous_retention_rate_pct: number | null;
    previous_month_active: number;
  };
  signups: MetricComparison;
  paying: {
    active_subscribers: number;
    active_stripe: number;
    active_toyyibpay: number;
    new_subscribers: MetricComparison;
    new_paying_customers: MetricComparison;
  };
  churn: {
    value: number;
    previous: number;
    change_pct: number | null;
    churn_rate_pct: number | null;
    previous_churn_rate_pct: number | null;
  };
  revenue: {
    current: number;
    previous: number;
    change_pct: number | null;
  };
  daily_active_trend: DailyTrendPoint[];
  monthly_trend: MonthlyTrendPoint[];
}

export interface FeatureUsageRow {
  key: string;
  path: string;
  label: string;
  views: number;
  unique_visitors: number;
  unique_users: number;
  guest_visitors: number;
  share_pct: number;
  trend_7d_current: number;
  trend_7d_previous: number;
  trend_7d_change_pct: number | null;
  last_used_at: string | null;
}

export interface FeatureAnalytics {
  period_days: number;
  generated_at: string;
  features: FeatureUsageRow[];
  engagement: {
    quiz: {
      sessions: number;
      completed: number;
      completion_rate_pct: number;
      unique_users: number;
    };
    video: {
      learners: number;
      completed: number;
    };
    coupons: {
      redemptions: number;
      unique_users: number;
    };
  };
}

export interface AttributionBucket {
  key: string;
  label: string;
  path?: string | null;
  count: number;
  share_pct: number;
}

export interface AttributionBreakdown {
  total: number;
  by_feature: AttributionBucket[];
  by_page: AttributionBucket[];
}

export interface AttributionRecent {
  user_id: string;
  name: string | null;
  email: string | null;
  first_page: string | null;
  first_page_label: string;
  first_page_feature: string | null;
  last_page: string | null;
  last_page_label: string;
  register_page: string | null;
  method: string | null;
  pages_viewed: number;
  signed_up_at: string | null;
}

export interface AttributionAnalytics {
  generated_at: string;
  total_signups: number;
  attributed_signups: number;
  unattributed_signups: number;
  first_page: AttributionBreakdown;
  last_page: AttributionBreakdown;
  recent: AttributionRecent[];
}

export function formatMonthKey(month: string): string {
  const [year, monthNumber] = month.split("-").map(Number);
  if (!year || !monthNumber) return month;
  return new Date(year, monthNumber - 1, 1).toLocaleDateString("ms-MY", {
    month: "short",
    year: "numeric",
  });
}

export function formatShortDate(value?: string | null): string {
  if (!value) return "—";
  const date = new Date(value);
  if (Number.isNaN(date.getTime())) return "—";
  return date.toLocaleDateString("ms-MY", { day: "numeric", month: "short" });
}

export function formatDateTime(value?: string | null): string {
  if (!value) return "—";
  const date = new Date(value);
  if (Number.isNaN(date.getTime())) return "—";
  return date.toLocaleDateString("ms-MY", {
    day: "numeric",
    month: "short",
    year: "numeric",
  });
}

export function formatCurrency(value: number): string {
  return `RM${value.toLocaleString("ms-MY", {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
  })}`;
}
