"use client";

import { useEffect, useState } from "react";
import {
  Card,
  CardContent,
  CardDescription,
  CardFooter,
  CardHeader,
  CardTitle,
} from "@/components/ui/card";
import { Button } from "@/components/ui/button";
import { Badge } from "@/components/ui/badge";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { Textarea } from "@/components/ui/textarea";
import { Switch } from "@/components/ui/switch";
import {
  Loader2,
  AlertCircle,
  Wallet,
  CheckCircle2,
  Save,
  Zap,
  ShieldCheck,
  CreditCard,
} from "lucide-react";
import { useAuth } from "@/lib/auth";
import { useAlert } from "@/components/ui/AlertConfirmProvider";

interface Gateway {
  id: string;
  code: string;
  name: string;
  description?: string | null;
  is_active: boolean;
  configured: boolean;
  config_source?: "admin" | "env" | "none";
  source_label?: string;
  env_configured?: boolean;
  env_vars?: string[];
  editable: boolean;
  sandbox: boolean;
  payment_channels: number[];
  masked: {
    secret_key?: string;
    category_code?: string;
    api_token?: string;
    api_secret?: string;
    portal_key?: string;
  };
}

interface GatewayResponse {
  active: string;
  active_label?: string;
  gateways: Gateway[];
  available_channels: Record<string, string>;
}

interface TestResult {
  ok: boolean;
  message: string;
}

export default function AdminPaymentGatewaysPage() {
  const { token } = useAuth();
  const { toast } = useAlert();

  const [data, setData] = useState<GatewayResponse | null>(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState("");

  // Borang ToyyibPay
  const [toyyibSecret, setToyyibSecret] = useState("");
  const [toyyibCategory, setToyyibCategory] = useState("");
  const [toyyibSandbox, setToyyibSandbox] = useState(true);

  // Borang Bayarcash
  const [bcToken, setBcToken] = useState("");
  const [bcSecret, setBcSecret] = useState("");
  const [bcPortal, setBcPortal] = useState("");
  const [bcSandbox, setBcSandbox] = useState(true);
  const [bcChannels, setBcChannels] = useState<number[]>([1]);

  const [saving, setSaving] = useState<string | null>(null);
  const [activating, setActivating] = useState<string | null>(null);
  const [testing, setTesting] = useState<string | null>(null);
  const [testResults, setTestResults] = useState<Record<string, TestResult>>({});
  const [openForms, setOpenForms] = useState<Record<string, boolean>>({});

  const headers = () => ({
    Authorization: `Bearer ${token}`,
    Accept: "application/json",
    "Content-Type": "application/json",
  });

  const syncForms = (res: GatewayResponse) => {
    const list = res.gateways || [];
    const ty = list.find((g) => g.code === "toyyibpay");
    if (ty) {
      setToyyibSandbox(!!ty.sandbox);
      setToyyibSecret("");
      setToyyibCategory("");
    }
    const bc = list.find((g) => g.code === "bayarcash");
    if (bc) {
      setBcSandbox(!!bc.sandbox);
      setBcChannels(bc.payment_channels?.length ? bc.payment_channels : [1]);
      setBcToken("");
      setBcSecret("");
      setBcPortal("");
    }
  };

  const fetchGateways = async () => {
    if (!token) return;
    try {
      setLoading(true);
      setError("");
      const res = await fetch("/api/admin/payment-gateways", { headers: headers() });
      if (!res.ok) throw new Error("Gagal mengambil senarai payment gateway.");
      const json: GatewayResponse = await res.json();
      setData(json);
      syncForms(json);
    } catch (err: any) {
      setError(err.message || "Ralat berlaku.");
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    fetchGateways();
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [token]);

  const saveToyyibpay = async () => {
    if (!token) return;
    setSaving("toyyibpay");
    try {
      const res = await fetch("/api/admin/payment-gateways/toyyibpay", {
        method: "PUT",
        headers: headers(),
        body: JSON.stringify({
          secret_key: toyyibSecret || null,
          category_code: toyyibCategory || null,
          sandbox: toyyibSandbox,
        }),
      });
      const json = await res.json();
      if (!res.ok) throw new Error(json.message || "Gagal menyimpan konfigurasi ToyyibPay.");
      toast(json.message || "Konfigurasi ToyyibPay disimpan.", "success");
      await fetchGateways();
    } catch (err: any) {
      toast(err.message || "Ralat menyambung ke pelayan.", "error");
    } finally {
      setSaving(null);
    }
  };

  const saveBayarcash = async () => {
    if (!token) return;
    if (bcChannels.length === 0) {
      toast("Pilih sekurang-kurangnya satu channel pembayaran.", "error");
      return;
    }
    setSaving("bayarcash");
    try {
      const res = await fetch("/api/admin/payment-gateways/bayarcash", {
        method: "PUT",
        headers: headers(),
        body: JSON.stringify({
          api_token: bcToken || null,
          api_secret: bcSecret || null,
          portal_key: bcPortal || null,
          sandbox: bcSandbox,
          payment_channels: bcChannels,
        }),
      });
      const json = await res.json();
      if (!res.ok) throw new Error(json.message || "Gagal menyimpan konfigurasi Bayarcash.");
      toast(json.message || "Konfigurasi Bayarcash disimpan.", "success");
      await fetchGateways();
    } catch (err: any) {
      toast(err.message || "Ralat menyambung ke pelayan.", "error");
    } finally {
      setSaving(null);
    }
  };

  const activateGateway = async (gateway: Gateway) => {
    if (!token) return;
    setActivating(gateway.code);
    try {
      const res = await fetch(`/api/admin/payment-gateways/${gateway.code}/activate`, {
        method: "POST",
        headers: headers(),
      });
      const json = await res.json();
      if (!res.ok) throw new Error(json.message || "Gagal menukar payment gateway.");
      toast(json.message || `${gateway.name} kini gateway aktif.`, "success");
      await fetchGateways();
    } catch (err: any) {
      toast(err.message || "Ralat menyambung ke pelayan.", "error");
    } finally {
      setActivating(null);
    }
  };

  const testGateway = async (gateway: Gateway) => {
    if (!token) return;
    setTesting(gateway.code);
    try {
      const res = await fetch(`/api/admin/payment-gateways/${gateway.code}/test`, {
        method: "POST",
        headers: headers(),
      });
      const json = await res.json();
      const result: TestResult = {
        ok: !!json.ok,
        message: json.message || (json.ok ? "Sambungan berjaya." : "Ujian gagal."),
      };
      setTestResults((prev) => ({ ...prev, [gateway.code]: result }));
      toast(result.message, result.ok ? "success" : "error");
    } catch {
      const result = { ok: false, message: "Ralat menyambung ke pelayan." };
      setTestResults((prev) => ({ ...prev, [gateway.code]: result }));
      toast(result.message, "error");
    } finally {
      setTesting(null);
    }
  };

  const toggleChannel = (id: number) => {
    setBcChannels((prev) =>
      prev.includes(id) ? prev.filter((c) => c !== id) : [...prev, id].sort((a, b) => a - b)
    );
  };

  const gatewayIcon = (code: string) => {
    if (code === "bayarcash") return <Wallet className="w-5 h-5" />;
    if (code === "stripe") return <CreditCard className="w-5 h-5" />;
    return <ShieldCheck className="w-5 h-5" />;
  };

  const isFormOpen = (gateway: Gateway) => {
    if (gateway.code in openForms) return openForms[gateway.code];
    // Borang admin disembunyikan secara lalai bila kredential sudah ada dalam .env pelayan.
    return gateway.config_source !== "env";
  };

  const toggleForm = (code: string, current: boolean) => {
    setOpenForms((prev) => ({ ...prev, [code]: !current }));
  };

  if (loading) {
    return (
      <div className="p-6 flex justify-center items-center min-h-[40vh]">
        <Loader2 className="w-8 h-8 animate-spin text-primary" />
      </div>
    );
  }

  if (error || !data) {
    return (
      <div className="p-6 flex flex-col items-center gap-3 min-h-[40vh] justify-center">
        <AlertCircle className="w-10 h-10 text-destructive" />
        <p className="text-sm text-muted-foreground">{error || "Data tidak tersedia."}</p>
        <Button onClick={fetchGateways} variant="outline" size="sm">
          Cuba Semula
        </Button>
      </div>
    );
  }

  const channels = data.available_channels || {};

  return (
    <div className="p-6 space-y-6">
      <div className="flex flex-wrap items-center justify-between gap-3">
        <div>
          <h1 className="text-2xl font-bold flex items-center gap-2">
            <Wallet className="w-6 h-6 text-primary" />
            Payment Gateway
          </h1>
          <p className="text-sm text-muted-foreground mt-1">
            Pilih gateway yang digunakan untuk pembayaran pelanggan. Hanya satu gateway aktif pada satu masa —
            tetapan ini terus mengawal aliran pembayaran di halaman <code>/promo</code> dan <code>/pricing</code>.
          </p>
        </div>
        <Badge variant="secondary" className="text-sm px-3 py-1.5">
          Aktif: {data.active_label || data.active}
        </Badge>
      </div>

      <div className="grid gap-6 xl:grid-cols-3">
        {data.gateways.map((gateway) => {
          const testResult = testResults[gateway.code];
          return (
            <Card
              key={gateway.code}
              className={gateway.is_active ? "border-primary ring-1 ring-primary" : ""}
            >
              <CardHeader>
                <div className="flex items-start justify-between gap-2">
                  <div className="flex items-center gap-2">
                    <div className="w-9 h-9 rounded-lg bg-primary/10 text-primary flex items-center justify-center shrink-0">
                      {gatewayIcon(gateway.code)}
                    </div>
                    <div>
                      <CardTitle className="text-lg">{gateway.name}</CardTitle>
                      <CardDescription className="text-xs">{gateway.description}</CardDescription>
                    </div>
                  </div>
                  {gateway.is_active ? (
                    <Badge className="bg-success/20 text-success border-success/30 shrink-0">Aktif</Badge>
                  ) : (
                    <Badge variant="secondary" className="shrink-0">
                      Tidak Aktif
                    </Badge>
                  )}
                </div>
                <div className="flex flex-wrap items-center gap-2 pt-2">
                  {gateway.configured ? (
                    <Badge variant="outline" className="text-success border-success/40 gap-1">
                      <CheckCircle2 className="w-3 h-3" />
                      {gateway.config_source === "env"
                        ? "Kredential lengkap (dari .env)"
                        : "Kredential lengkap (melalui Admin)"}
                    </Badge>
                  ) : (
                    <Badge variant="outline" className="text-destructive border-destructive/40 gap-1">
                      <AlertCircle className="w-3 h-3" /> Belum dikonfigurasi
                    </Badge>
                  )}
                  {gateway.code !== "stripe" && (
                    <Badge variant="outline">{gateway.sandbox ? "Sandbox" : "Production"}</Badge>
                  )}
                </div>
              </CardHeader>

              <CardContent className="space-y-4">
                {gateway.editable && (
                  <div className="rounded-lg border border-border bg-muted/40 p-3 text-xs space-y-2">
                    <p className="font-medium text-foreground">
                      Kredential diutamakan dari fail <code>.env</code> pelayan
                    </p>
                    <p className="text-muted-foreground">
                      Tetapkan dalam <code>.env</code> di pelayan, kemudian jalankan{" "}
                      <code>php artisan config:cache</code> (atau restart container), dan tekan{" "}
                      &ldquo;Jadikan Aktif&rdquo; — borang di bawah tidak perlu diisi.
                    </p>
                    <pre className="whitespace-pre-wrap break-words rounded bg-background border border-border px-2 py-1 font-mono text-[11px]">
                      {(gateway.env_vars || []).join("\n")}
                    </pre>
                    {gateway.config_source === "env" ? (
                      <p className="text-success">
                        Kredential sudah dibaca dari .env pelayan — tiada perlu isi apa-apa di sini.
                      </p>
                    ) : gateway.config_source === "admin" ? (
                      <p className="text-muted-foreground">
                        Nilai melalui Admin sedang mengatasi nilai .env.
                      </p>
                    ) : null}
                  </div>
                )}

                {gateway.code === "stripe" && (
                  <p className="text-sm text-muted-foreground">
                    Kredential Stripe ditetapkan melalui fail <code>.env</code> pelayan
                    (<code>STRIPE_SECRET_KEY</code>, <code>STRIPE_WEBHOOK_SECRET</code>). Stripe digunakan
                    untuk pelan langganan bulanan.
                  </p>
                )}

                {gateway.editable && isFormOpen(gateway) && (
                  <>
                {gateway.code === "toyyibpay" && (
                  <>
                    <div className="space-y-1.5">
                      <Label htmlFor="ty-secret">Secret Key</Label>
                      <Input
                        id="ty-secret"
                        type="password"
                        autoComplete="off"
                        value={toyyibSecret}
                        onChange={(e) => setToyyibSecret(e.target.value)}
                        placeholder={
                          gateway.masked.secret_key
                            ? `Tersimpan (${gateway.masked.secret_key})`
                            : "Belum ditetapkan"
                        }
                      />
                    </div>
                    <div className="space-y-1.5">
                      <Label htmlFor="ty-category">Category Code</Label>
                      <Input
                        id="ty-category"
                        autoComplete="off"
                        value={toyyibCategory}
                        onChange={(e) => setToyyibCategory(e.target.value)}
                        placeholder={
                          gateway.masked.category_code
                            ? `Tersimpan (${gateway.masked.category_code})`
                            : "Belum ditetapkan"
                        }
                      />
                    </div>
                    <div className="flex items-center justify-between gap-3 rounded-lg border border-border p-3">
                      <div>
                        <Label htmlFor="ty-sandbox" className="text-sm font-medium">
                          Mod Sandbox
                        </Label>
                        <p className="text-xs text-muted-foreground">dev.toyyibpay.com (ujian)</p>
                      </div>
                      <Switch id="ty-sandbox" checked={toyyibSandbox} onCheckedChange={setToyyibSandbox} />
                    </div>
                    <p className="text-xs text-muted-foreground">
                      Biarkan kosong untuk mengekalkan kredential yang tersimpan.
                    </p>
                  </>
                )}

                {gateway.code === "bayarcash" && (
                  <>
                    <div className="space-y-1.5">
                      <Label htmlFor="bc-token">Personal Access Token (PAT)</Label>
                      <Textarea
                        id="bc-token"
                        rows={3}
                        autoComplete="off"
                        value={bcToken}
                        onChange={(e) => setBcToken(e.target.value)}
                        placeholder={
                          gateway.masked.api_token
                            ? `Tersimpan (${gateway.masked.api_token})`
                            : "Belum ditetapkan"
                        }
                        className="font-mono text-xs break-all"
                      />
                    </div>
                    <div className="space-y-1.5">
                      <Label htmlFor="bc-secret">API Secret Key</Label>
                      <Input
                        id="bc-secret"
                        type="password"
                        autoComplete="off"
                        value={bcSecret}
                        onChange={(e) => setBcSecret(e.target.value)}
                        placeholder={
                          gateway.masked.api_secret
                            ? `Tersimpan (${gateway.masked.api_secret})`
                            : "Belum ditetapkan"
                        }
                      />
                    </div>
                    <div className="space-y-1.5">
                      <Label htmlFor="bc-portal">Portal Key</Label>
                      <Input
                        id="bc-portal"
                        autoComplete="off"
                        value={bcPortal}
                        onChange={(e) => setBcPortal(e.target.value)}
                        placeholder={
                          gateway.masked.portal_key
                            ? `Tersimpan (${gateway.masked.portal_key})`
                            : "Belum ditetapkan"
                        }
                      />
                    </div>
                    <div className="flex items-center justify-between gap-3 rounded-lg border border-border p-3">
                      <div>
                        <Label htmlFor="bc-sandbox" className="text-sm font-medium">
                          Mod Sandbox
                        </Label>
                        <p className="text-xs text-muted-foreground">
                          api.console.bayarcash-sandbox.com (ujian)
                        </p>
                      </div>
                      <Switch id="bc-sandbox" checked={bcSandbox} onCheckedChange={setBcSandbox} />
                    </div>
                    <div className="space-y-2">
                      <Label>Channel Pembayaran</Label>
                      <div className="grid gap-1.5">
                        {Object.entries(channels).map(([id, name]) => {
                          const numId = Number(id);
                          return (
                            <label key={id} className="flex items-center gap-2 text-sm cursor-pointer">
                              <input
                                type="checkbox"
                                className="h-4 w-4 accent-primary"
                                checked={bcChannels.includes(numId)}
                                onChange={() => toggleChannel(numId)}
                              />
                              <span>
                                {name} <span className="text-muted-foreground">({id})</span>
                              </span>
                            </label>
                          );
                        })}
                      </div>
                    </div>
                    <p className="text-xs text-muted-foreground">
                      Biarkan token/secret/portal kosong untuk mengekalkan nilai tersimpan.
                    </p>
                  </>
                )}
                  </>
                )}

                {gateway.editable && (
                  <Button
                    type="button"
                    variant="ghost"
                    size="sm"
                    className="w-full justify-center text-xs"
                    onClick={() => toggleForm(gateway.code, isFormOpen(gateway))}
                  >
                    {isFormOpen(gateway)
                      ? "Sembunyikan borang kredential admin"
                      : "Kemas kini kredential melalui admin (pilihan)"}
                  </Button>
                )}

                {testResult && (
                  <div
                    className={`flex items-start gap-2 rounded-lg border p-3 text-xs ${
                      testResult.ok
                        ? "border-success/40 bg-success/10 text-success"
                        : "border-destructive/40 bg-destructive/10 text-destructive"
                    }`}
                  >
                    {testResult.ok ? (
                      <CheckCircle2 className="w-4 h-4 shrink-0 mt-0.5" />
                    ) : (
                      <AlertCircle className="w-4 h-4 shrink-0 mt-0.5" />
                    )}
                    <span className="break-words">{testResult.message}</span>
                  </div>
                )}
              </CardContent>

              <CardFooter className="flex flex-col gap-2">
                {gateway.is_active ? (
                  <Button className="w-full" disabled>
                    <CheckCircle2 className="w-4 h-4 mr-2" /> Sedang Digunakan
                  </Button>
                ) : (
                  <Button
                    className="w-full"
                    onClick={() => activateGateway(gateway)}
                    disabled={activating === gateway.code || !gateway.configured}
                    title={
                      !gateway.configured
                        ? "Tetapkan kredential dalam .env pelayan (atau melalui borang admin) dahulu"
                        : undefined
                    }
                  >
                    {activating === gateway.code ? (
                      <Loader2 className="w-4 h-4 mr-2 animate-spin" />
                    ) : (
                      <Zap className="w-4 h-4 mr-2" />
                    )}
                    Jadikan Aktif
                  </Button>
                )}
                <div className="flex w-full gap-2">
                  {gateway.editable && isFormOpen(gateway) && (
                    <Button
                      variant="outline"
                      className="flex-1"
                      onClick={gateway.code === "bayarcash" ? saveBayarcash : saveToyyibpay}
                      disabled={saving === gateway.code}
                    >
                      {saving === gateway.code ? (
                        <Loader2 className="w-4 h-4 mr-1.5 animate-spin" />
                      ) : (
                        <Save className="w-4 h-4 mr-1.5" />
                      )}
                      Simpan
                    </Button>
                  )}
                  <Button
                    variant="secondary"
                    className={gateway.editable ? "flex-1" : "w-full"}
                    onClick={() => testGateway(gateway)}
                    disabled={testing === gateway.code}
                  >
                    {testing === gateway.code ? (
                      <Loader2 className="w-4 h-4 mr-1.5 animate-spin" />
                    ) : (
                      <Zap className="w-4 h-4 mr-1.5" />
                    )}
                    Uji Sambungan
                  </Button>
                </div>
              </CardFooter>
            </Card>
          );
        })}
      </div>

      <div className="text-xs text-muted-foreground rounded-lg border border-border bg-card p-4">
        <strong>Nota:</strong> Menukar gateway aktif tidak memadam langganan atau transaksi lama. Langganan sedia
        ada kekal aktif; pembayaran baharu akan menggunakan gateway yang dipilih. Callback/webhook setiap gateway:
        <code className="ml-1">/api/subscription/toyyibpay/webhook</code> dan
        <code className="ml-1">/api/subscription/bayarcash/callback</code>.
      </div>
    </div>
  );
}
