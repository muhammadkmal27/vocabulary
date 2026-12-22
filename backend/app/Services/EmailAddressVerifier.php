<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;

class EmailAddressVerifier
{
    public const CACHE_PREFIX = 'mail_domain_deliverable:';

    public function normalize(?string $email): ?string
    {
        if ($email === null) {
            return null;
        }

        $email = strtolower(trim($email));

        return $email === '' ? null : $email;
    }

    public function hasValidFormat(?string $email): bool
    {
        $normalized = $this->normalize($email);

        return $normalized !== null && filter_var($normalized, FILTER_VALIDATE_EMAIL) !== false;
    }

    /**
     * Semak alamat emel mempunyai format sah dan domainnya benar-benar
     * boleh menerima emel (mempunyai rekod MX atau A).
     */
    public function isDeliverable(?string $email): bool
    {
        if (! $this->hasValidFormat($email)) {
            return false;
        }

        return $this->domainAcceptsMail($this->normalize($email));
    }

    public function domainAcceptsMail(string $email): bool
    {
        if (! (bool) config('broadcast.verify_domain', true)) {
            return true;
        }

        $domain = substr(strrchr($email, '@') ?: '', 1);
        if ($domain === '') {
            return false;
        }

        // Dalam persekitaran ujian, elak DNS lookup sebenar.
        if (app()->environment('testing')) {
            return true;
        }

        return (bool) Cache::remember(self::CACHE_PREFIX . $domain, now()->addDay(), function () use ($domain) {
            return $this->lookupDomain($domain);
        });
    }

    protected function lookupDomain(string $domain): bool
    {
        $mx = @dns_get_record($domain, DNS_MX);
        if (is_array($mx) && $mx !== []) {
            return true;
        }

        $a = @dns_get_record($domain, DNS_A);
        if (is_array($a) && $a !== []) {
            return true;
        }

        // Lookup gagal sepenuhnya (contoh masalah DNS sementara): jangan sekat.
        if ($mx === false || $a === false) {
            return true;
        }

        // Tiada rekod MX atau A: domain tidak wujud / tidak boleh terima emel.
        return false;
    }
}
