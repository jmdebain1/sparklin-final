<?php
/**
 * SEO helpers — architecture multilingue "?lang= indexable"
 * Génère : canonical auto-référent par langue, hreflang (10 langues + x-default),
 * Open Graph / Twitter, et noindex automatique hors production.
 *
 * Usage dans le <head> de chaque page :
 *   <?php require_once $_SERVER['DOCUMENT_ROOT'].'/includes/seo.php'; sk_seo_head(); ?>
 * Options : sk_seo_head(['image' => '...', 'type' => 'article']);
 */
if (!function_exists('sk_seo_head')) {

    // Domaine de production canonique (les canonicals pointent toujours ici,
    // même servi depuis la preprod → évite le duplicate content).
    function sk_seo_base(): string {
        return 'https://sparklin.io';
    }

    // Chemin courant sans query string (ex. /spark-pilot/).
    function sk_seo_path(): string {
        // Les articles sont pré-rendus via /blog/post.php?slug=X : la page impose
        // alors son URL publique ($GLOBALS['sk_seo_path']).
        if (!empty($GLOBALS['sk_seo_path'])) return $GLOBALS['sk_seo_path'];
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        return ($path === null || $path === '') ? '/' : $path;
    }

    // URL absolue d'une langue donnée (fr = sans paramètre).
    function sk_seo_url(string $lang): string {
        $u = sk_seo_base() . sk_seo_path();
        return $lang === 'fr' ? $u : $u . '?lang=' . $lang;
    }

    // Balises de mesure (Consent Mode v2 + gtag Google Ads + GTM) — point d'entrée
    // unique, volontairement absent de l'admin. Le consentement par défaut est
    // « refusé » ; il est restauré immédiatement depuis le choix mémorisé par le
    // bandeau cookies (localStorage « sk_cookie_consent », cf. includes/footer.php),
    // AVANT le chargement de gtag.js / GTM. L'acceptation déclenche
    // gtag('consent','update',…) depuis assets/js/tracking.js.
    function sk_tracking_head(): void {
        ?>
  <!-- Consent Mode v2 : refusé par défaut, restauré avant le chargement des tags -->
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    (function(){
      var granted = false;
      try { granted = localStorage.getItem('sk_cookie_consent') === 'accepted'; } catch(e){}
      gtag('consent', 'default', {
        ad_storage: granted ? 'granted' : 'denied',
        ad_user_data: granted ? 'granted' : 'denied',
        ad_personalization: granted ? 'granted' : 'denied',
        analytics_storage: granted ? 'granted' : 'denied',
        functionality_storage: 'granted',
        security_storage: 'granted',
        wait_for_update: 500
      });
      gtag('set', 'ads_data_redaction', true);
      gtag('set', 'url_passthrough', true);
    })();
  </script>
  <!-- Google tag (gtag.js) -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=AW-18111265049"></script>
  <script>
    gtag('js', new Date());
    gtag('config', 'AW-18111265049');
  </script>
  <!-- Google Tag Manager -->
  <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
  new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
  j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
  'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
  })(window,document,'script','dataLayer','GTM-MLZH6M32');</script>
  <!-- End Google Tag Manager -->
  <script src="/assets/js/tracking.js" defer></script>
<?php
    }

    function sk_seo_head(array $opts = []): void {
        sk_tracking_head();

        $langs = ['fr','en','de','es','th','ms','id','tr','vi','fil'];
        $cur   = function_exists('lang') ? lang() : 'fr';
        $img   = $opts['image'] ?? (sk_seo_base() . '/assets/images/dashboard-laptop.jpg');
        $type  = $opts['type'] ?? 'website';
        $esc   = fn($s) => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');

        // noindex hors production (preprod, localhost…) ou si demandé (ex. page merci).
        // En pré-rendu statique (build Netlify), le Host vu par PHP est localhost —
        // SK_STATIC_BUILD permet de forcer l'indexabilité indépendamment de ce Host.
        $isStaticBuild = ($_ENV['SK_STATIC_BUILD'] ?? getenv('SK_STATIC_BUILD')) === '1';
        $host = $_SERVER['HTTP_HOST'] ?? '';
        $offProd = $isStaticBuild ? false : (stripos($host, 'sparklin.io') === false);
        if (!empty($opts['noindex']) || $offProd) {
            echo "  <meta name=\"robots\" content=\"noindex, nofollow\"/>\n";
        }

        // hreflang : une alternance par langue publiée + x-default (fr, sinon
        // anglais, sinon la première) ; 'langs' restreint la liste (articles).
        $alt = !empty($opts['langs']) ? array_values(array_intersect($langs, $opts['langs'])) : $langs;
        $def = in_array('fr', $alt, true) ? 'fr' : (in_array('en', $alt, true) ? 'en' : $alt[0]);
        // Canonical auto-référent (par langue publiée), sinon langue de référence
        echo '  <link rel="canonical" href="' . $esc(sk_seo_url(in_array($cur, $alt, true) ? $cur : $def)) . "\"/>\n";
        foreach ($alt as $l) {
            echo '  <link rel="alternate" hreflang="' . $l . '" href="' . $esc(sk_seo_url($l)) . "\"/>\n";
        }
        echo '  <link rel="alternate" hreflang="x-default" href="' . $esc(sk_seo_url($def)) . "\"/>\n";

        // Open Graph / Twitter
        $loc = ['fr'=>'fr_FR','en'=>'en_US','de'=>'de_DE','es'=>'es_ES','th'=>'th_TH','ms'=>'ms_MY','id'=>'id_ID','tr'=>'tr_TR','vi'=>'vi_VN','fil'=>'fil_PH'];
        echo '  <meta property="og:type" content="' . $esc($type) . "\"/>\n";
        echo '  <meta property="og:site_name" content="Sparklin"/>' . "\n";
        if (!empty($opts['title'])) {
            echo '  <meta property="og:title" content="' . $esc($opts['title']) . "\"/>\n";
            echo '  <meta name="twitter:title" content="' . $esc($opts['title']) . "\"/>\n";
        }
        if (!empty($opts['desc'])) {
            echo '  <meta property="og:description" content="' . $esc($opts['desc']) . "\"/>\n";
            echo '  <meta name="twitter:description" content="' . $esc($opts['desc']) . "\"/>\n";
        }
        echo '  <meta property="og:url" content="' . $esc(sk_seo_url($cur)) . "\"/>\n";
        echo '  <meta property="og:image" content="' . $esc($img) . "\"/>\n";
        if (!empty($opts['imageAlt'])) {
            echo '  <meta property="og:image:alt" content="' . $esc($opts['imageAlt']) . "\"/>\n";
            echo '  <meta name="twitter:image:alt" content="' . $esc($opts['imageAlt']) . "\"/>\n";
        }
        echo '  <meta property="og:locale" content="' . ($loc[$cur] ?? 'fr_FR') . "\"/>\n";
        foreach ($loc as $l => $lc) {
            if ($l !== $cur && in_array($l, $alt, true)) echo '  <meta property="og:locale:alternate" content="' . $lc . "\"/>\n";
        }
        echo '  <meta name="twitter:card" content="summary_large_image"/>' . "\n";
        echo '  <meta name="twitter:image" content="' . $esc($img) . "\"/>\n";
    }
}
