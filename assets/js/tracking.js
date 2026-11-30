/* Sparklin — événements de mesure poussés dans le dataLayer (lus par GTM).
 * Chargé par sk_tracking_head() (includes/seo.php), donc sur toutes les pages publiques.
 * Aucun cookie ici : consentement Consent Mode v2 (défaut dans seo.php, mise à jour ci-dessous).
 * Événements : blog_scroll, blog_read, cta_click, file_download.
 * À brancher dans GTM : déclencheur « Événement personnalisé » + variables de couche de données. */
(function () {
  'use strict';
  var dl = (window.dataLayer = window.dataLayer || []);
  function push(o) { try { dl.push(o); } catch (e) {} }

  /* ── Bandeau cookies : mise à jour du consentement ──
     Écouté ici (et non dans les footers, copiés dans chaque page) pour valoir partout. */
  document.addEventListener('click', function (e) {
    var b = e.target.closest && e.target.closest('#sk-cookie-accept, #sk-cookie-reject');
    if (!b || typeof window.gtag !== 'function') return;
    var accepted = b.id === 'sk-cookie-accept', v = accepted ? 'granted' : 'denied';
    window.gtag('consent', 'update', { ad_storage: v, ad_user_data: v, ad_personalization: v, analytics_storage: v });
    push({ event: 'cookie_consent_' + (accepted ? 'accepted' : 'refused') });
  }, true);

  var article = document.querySelector('article[data-sk-article]');
  var lang = document.documentElement.lang || 'fr';
  var base = article ? {
    article_slug: article.getAttribute('data-sk-article'),
    article_title: article.getAttribute('data-sk-title') || document.title,
    article_category: article.getAttribute('data-sk-category') || '',
    content_language: lang
  } : null;

  function extend(a, b) { for (var k in b) a[k] = b[k]; return a; }

  /* ── Blog : profondeur de lecture (mesurée sur le texte de l'article) ── */
  if (article) {
    var marks = [25, 50, 75, 90], done = {}, maxPct = 0, visibleMs = 0, last = Date.now(), readSent = false;
    function progress() {
      var r = article.getBoundingClientRect();
      var total = r.height - window.innerHeight * 0.4;
      if (total <= 0) return 100;
      var seen = window.innerHeight * 0.6 - r.top;
      return Math.max(0, Math.min(100, Math.round(seen / total * 100)));
    }
    function tick() {
      var now = Date.now();
      if (document.visibilityState === 'visible') visibleMs += now - last;
      last = now;
      var p = progress();
      if (p > maxPct) maxPct = p;
      marks.forEach(function (m) {
        if (maxPct >= m && !done[m]) { done[m] = 1; push(extend({ event: 'blog_scroll', percent_scrolled: m }, base)); }
      });
      // « Lu » = au moins 60 % parcourus et 45 s passées onglet visible (écarte les rebonds et les scrolls éclairs)
      if (!readSent && maxPct >= 60 && visibleMs >= 45000) {
        readSent = true;
        push(extend({ event: 'blog_read', engaged_seconds: Math.round(visibleMs / 1000) }, base));
      }
    }
    window.addEventListener('scroll', tick, { passive: true });
    window.addEventListener('resize', tick);
    setInterval(tick, 2000);
    tick();
  }

  /* ── Clics sur les appels à l'action et téléchargements (toutes pages) ── */
  var CTA = [
    [/^\/contact\/?/, 'contact'], [/^\/livre-blanc\/?/, 'livre_blanc'], [/^\/spark-pilot\/?/, 'spark_pilot'],
    [/^\/spark-(1|plus|go-e)\/?/, 'borne'], [/^\/app\/?/, 'app'], [/^\/cas\//, 'cas_client'], [/^\/evenements\/?/, 'evenements']
  ];
  function where(a) {
    if (a.closest('article[data-sk-article]')) return 'blog_article';
    if (a.closest('nav, .main-nav')) return 'nav';
    if (a.closest('footer')) return 'footer';
    return 'page';
  }
  document.addEventListener('click', function (e) {
    var a = e.target.closest && e.target.closest('a[href]');
    if (!a) return;
    var href = a.getAttribute('href') || '', u;
    try { u = new URL(href, location.href); } catch (x) { return; }
    var text = (a.textContent || '').replace(/\s+/g, ' ').trim().slice(0, 80);

    if (/\.(pdf|zip|xlsx?|docx?)$/i.test(u.pathname)) {
      push({ event: 'file_download', file_name: u.pathname.split('/').pop(), file_extension: u.pathname.split('.').pop().toLowerCase(), link_url: u.href, link_text: text, location: where(a) });
      return;
    }
    if (u.protocol === 'mailto:' || u.protocol === 'tel:') {
      push({ event: 'cta_click', cta_type: u.protocol === 'tel:' ? 'phone' : 'email', link_text: text, location: where(a) });
      return;
    }
    var type = null;
    if (u.host === location.host) {
      for (var i = 0; i < CTA.length; i++) if (CTA[i][0].test(u.pathname)) { type = CTA[i][1]; break; }
    } else if (/(^|\.)sparklin\.io$/.test(u.hostname)) {
      type = u.hostname === 'manager.sparklin.io' ? 'spark_pilot_login' : null;
    }
    if (!type) return;
    // Dans la navigation / le pied de page, on ne garde que les liens vers la page courante hors-blog pour limiter le bruit
    var loc = where(a);
    if (loc !== 'blog_article' && loc !== 'page') return;
    push(extend({ event: 'cta_click', cta_type: type, link_url: u.pathname, link_text: text, location: loc }, base || {}));
  }, true);
})();
