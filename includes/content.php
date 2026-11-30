<?php
/**
 * Contenu dynamique public (événements, presse) — lecture Supabase
 * avec cache fichier (5 min), même principe que getTranslations().
 */

function getEvents(string $status = ''): array {
    $cacheKey  = 'events' . ($status ? "_$status" : '');
    $cacheDir  = sys_get_temp_dir() . '/sparklin_content';
    $cacheFile = "$cacheDir/$cacheKey.json";
    $ttl       = 300;

    if (file_exists($cacheFile) && (time() - filemtime($cacheFile)) < $ttl) {
        $data = json_decode(file_get_contents($cacheFile), true);
        if (is_array($data)) return $data;
    }

    $query = 'select=*&order=sort_order.asc,id.desc';
    if ($status) $query .= '&status=eq.' . urlencode($status);
    $rows = supabaseGet('events', $query) ?? [];

    @mkdir($cacheDir, 0755, true);
    file_put_contents($cacheFile, json_encode($rows, JSON_UNESCAPED_UNICODE));
    return $rows;
}

function getPressMentions(): array {
    $cacheDir  = sys_get_temp_dir() . '/sparklin_content';
    $cacheFile = "$cacheDir/press.json";
    $ttl       = 300;

    if (file_exists($cacheFile) && (time() - filemtime($cacheFile)) < $ttl) {
        $data = json_decode(file_get_contents($cacheFile), true);
        if (is_array($data)) return $data;
    }

    $rows = supabaseGet('press_mentions', 'select=*&order=sort_order.asc,id.desc') ?? [];

    @mkdir($cacheDir, 0755, true);
    file_put_contents($cacheFile, json_encode($rows, JSON_UNESCAPED_UNICODE));
    return $rows;
}

// Traductions d'articles (table post_translations) : une ligne par (post_id, lang).
// Un champ vide ou absent retombe sur le français du post d'origine.
function getPostTranslations(string $lang): array {
    if ($lang === 'fr') return [];
    $cacheDir  = sys_get_temp_dir() . '/sparklin_content';
    $cacheFile = "$cacheDir/post_translations_" . preg_replace('/[^a-z]/', '', $lang) . ".json";
    $ttl       = 300;

    if (file_exists($cacheFile) && (time() - filemtime($cacheFile)) < $ttl) {
        $data = json_decode(file_get_contents($cacheFile), true);
        if (is_array($data)) return $data;
    }

    $rows = supabaseGet('post_translations', 'select=*&lang=eq.' . urlencode($lang)) ?? [];
    $byId = [];
    foreach ($rows as $r) $byId[(string)$r['post_id']] = $r;

    @mkdir($cacheDir, 0755, true);
    file_put_contents($cacheFile, json_encode($byId, JSON_UNESCAPED_UNICODE));
    return $byId;
}

// Un article n'est proposé dans une langue que si elle fait partie de ses
// "languages" (choix fait dans l'admin, français compris) ; NULL = toutes.
function sk_post_in_lang(array $post, string $lang): bool {
    $l = $post['languages'] ?? null;
    return !is_array($l) || !$l || in_array($lang, $l, true);
}

// Visible dans cette langue : sélectionnée et, si l'article ne sort pas en
// français, déjà traduite (sinon le texte français apparaîtrait en repli).
function sk_post_available(array $post, string $lang): bool {
    if (!sk_post_in_lang($post, $lang)) return false;
    if ($lang === 'fr' || sk_post_in_lang($post, 'fr')) return true;
    return isset(getPostTranslations($lang)[(string)$post['id']]);
}

// Langue de repli d'un article indisponible : anglais, sinon la première disponible.
function sk_post_fallback_lang(array $post): ?string {
    foreach (['en','fr','ms','de','es','th','id','tr','vi','fil'] as $l) {
        if (sk_post_available($post, $l)) return $l;
    }
    return null;
}

function sk_apply_post_translation(array $post, string $lang): array {
    if (!sk_post_in_lang($post, $lang)) return $post;
    $tr = getPostTranslations($lang)[(string)$post['id']] ?? null;
    if (!$tr) return $post;
    foreach (['title','excerpt','category','meta_title','meta_desc','hero_image_alt','read_time','body_html'] as $f) {
        if (isset($tr[$f]) && trim((string)$tr[$f]) !== '') $post[$f] = $tr[$f];
    }
    return $post;
}

function getPublishedPosts(?string $lang = null): array {
    $lang = $lang ?? (function_exists('lang') ? lang() : 'fr');
    $posts = array_filter(getPublishedPostsFr(), fn($p) => sk_post_available($p, $lang));
    return array_values(array_map(fn($p) => sk_apply_post_translation($p, $lang), $posts));
}

function getPublishedPostsFr(): array {
    $cacheDir  = sys_get_temp_dir() . '/sparklin_content';
    $cacheFile = "$cacheDir/posts_published.json";
    $ttl       = 300;

    if (file_exists($cacheFile) && (time() - filemtime($cacheFile)) < $ttl) {
        $data = json_decode(file_get_contents($cacheFile), true);
        if (is_array($data)) return $data;
    }

    $rows = supabaseGet('posts', 'select=*&status=eq.published&order=sort_order.asc,published_at.desc') ?? [];

    @mkdir($cacheDir, 0755, true);
    file_put_contents($cacheFile, json_encode($rows, JSON_UNESCAPED_UNICODE));
    return $rows;
}

function getPostBySlug(string $slug, ?string $lang = null): ?array {
    $lang = $lang ?? (function_exists('lang') ? lang() : 'fr');
    $post = getPostBySlugFr($slug);
    return $post ? sk_apply_post_translation($post, $lang) : null;
}

function getPostBySlugFr(string $slug): ?array {
    $cacheDir  = sys_get_temp_dir() . '/sparklin_content';
    $cacheFile = "$cacheDir/post_" . preg_replace('/[^a-z0-9\-]/', '', $slug) . ".json";
    $ttl       = 300;

    if (file_exists($cacheFile) && (time() - filemtime($cacheFile)) < $ttl) {
        $data = json_decode(file_get_contents($cacheFile), true);
        return $data ?: null;
    }

    $rows = supabaseGet('posts', 'select=*&slug=eq.' . urlencode($slug) . '&limit=1') ?? [];
    $post = $rows[0] ?? null;

    @mkdir($cacheDir, 0755, true);
    file_put_contents($cacheFile, json_encode($post, JSON_UNESCAPED_UNICODE));
    return $post;
}
