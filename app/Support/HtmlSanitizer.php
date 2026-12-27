<?php

namespace App\Support;

class HtmlSanitizer
{
    private const ALLOWED_TAGS = '<p><br><b><strong><i><em><u><s><ul><ol><li><h1><h2><h3><h4><h5><h6><a><blockquote><table><thead><tbody><tfoot><tr><th><td><span><div><img><hr><sup><sub>';

    /**
     * Bersihkan HTML dari tag/atribut berbahaya (script, iframe, on* handler, javascript: URL)
     * sambil tetap mempertahankan format rich-text yang aman.
     */
    public static function clean(?string $html): string
    {
        if ($html === null || trim($html) === '') {
            return '';
        }

        // Hapus blok berbahaya beserta isinya
        $cleaned = preg_replace('#<(script|style|iframe|object|embed|applet|form|svg|math)\b[^>]*>.*?</\1>#is', '', $html);
        $cleaned = preg_replace('#<(script|style|iframe|object|embed|applet|form|input|button|meta|link|base)\b[^>]*\/?>#is', '', $cleaned ?? '');

        // Pertahankan hanya tag rich-text yang diizinkan
        $cleaned = strip_tags($cleaned ?? '', self::ALLOWED_TAGS);

        // Hapus atribut event handler (onclick, onerror, onload, dll.)
        $cleaned = preg_replace('/\s+on[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $cleaned);

        // Netralkan skema berbahaya pada href / src (javascript:, vbscript:, data:text/html)
        $cleaned = preg_replace('/\b(href|src)\s*=\s*(["\']?)\s*(?:javascript|vbscript|data)\s*:/i', '$1=$2#blocked:', $cleaned ?? '');

        return trim($cleaned ?? '');
    }
}
