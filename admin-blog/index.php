<?php
require_once __DIR__ . '/../includes/env.php';
require_once __DIR__ . '/../includes/supabase.php';
require_once __DIR__ . '/../includes/i18n.php';
loadEnv(__DIR__ . '/../.env');
$lang = initI18n();
?>
<!DOCTYPE html>
<html lang="<?= lang() ?>">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<meta name="robots" content="noindex,nofollow"/>
<title>Sparklin — Espace Rédaction</title>
<script src="/assets/js/admin-i18n.js"></script>
<link rel="icon" href="/favicon.ico" sizes="any"/>
<link rel="icon" type="image/png" sizes="32x32" href="/assets/images/favicon-32.png"/>
<link rel="apple-touch-icon" sizes="180x180" href="/assets/images/apple-touch-icon.png"/>
<link href="https://fonts.googleapis.com/css2?family=Wix+Madefor+Display:wght@500;600;700;800&family=Wix+Madefor+Text:wght@300;400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet"/>
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{
  --bg:#F7F6F2;
  --bg2:#EEECEA;
  --white:#FFFFFF;
  --border:#E4E2DC;
  --border2:#D0CEC7;
  --orange:#E8563A;
  --orange2:#C94B31;
  --orange-bg:rgba(232,86,58,.07);
  --orange-bg2:rgba(232,86,58,.14);
  --text:#1A1916;
  --text2:#4A4844;
  --text3:#8A8780;
  --green:#15803D;
  --green-bg:#F0FDF4;
  --amber:#B45309;
  --amber-bg:#FFFBEB;
  --red:#DC2626;
  --red-bg:#FEF2F2;
  --blue:#1D4ED8;
  --blue-bg:#EFF6FF;
  --purple:#7C3AED;
  --purple-bg:#F5F3FF;
  --sidebar:220px;
  --header:56px;
  --fd:'Wix Madefor Display',system-ui,sans-serif;
  --fb:'Wix Madefor Text',system-ui,sans-serif;
  --fm:'JetBrains Mono',monospace;
  --r:10px;
  --r2:7px;
  --shadow:0 1px 3px rgba(0,0,0,.06),0 1px 2px rgba(0,0,0,.04);
  --shadow2:0 4px 16px rgba(0,0,0,.08),0 1px 3px rgba(0,0,0,.04);
}
html,body{height:100%;font-family:var(--fb);font-size:14px;line-height:1.6;color:var(--text);background:var(--bg);overflow:hidden}

/* ── SHELL ── */
.shell{display:grid;grid-template-columns:var(--sidebar) 1fr;grid-template-rows:var(--header) 1fr;height:100vh}
.topbar{grid-column:1/-1;background:var(--white);border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;padding:0 20px;z-index:100}
.sidebar{background:var(--white);border-right:1px solid var(--border);display:flex;flex-direction:column;overflow-y:auto;padding:12px 8px}
.main{overflow-y:auto;background:var(--bg)}

/* ── TOPBAR ── */
.tb-brand{display:flex;align-items:center;gap:8px;font-family:var(--fd);font-size:16px;font-weight:700;color:var(--text)}
.tb-brand-dot{width:8px;height:8px;border-radius:50%;background:var(--orange)}
.tb-badge{font-size:10px;font-weight:600;text-transform:uppercase;letter-spacing:.08em;background:var(--orange-bg);color:var(--orange);padding:2px 7px;border-radius:100px;border:1px solid var(--orange-bg2)}
.tb-center{flex:1;display:flex;justify-content:center}
.tb-search{display:flex;align-items:center;gap:8px;background:var(--bg);border:1px solid var(--border);border-radius:var(--r2);padding:7px 12px;width:280px;transition:border-color .15s}
.tb-search:focus-within{border-color:var(--orange);background:var(--white)}
.tb-search input{background:none;border:none;outline:none;font-family:var(--fb);font-size:13px;color:var(--text);width:100%}
.tb-search input::placeholder{color:var(--text3)}
.tb-right{display:flex;align-items:center;gap:8px}
.tb-save{font-size:11px;color:var(--text3);font-family:var(--fm);display:none;align-items:center;gap:5px}
.tb-save.show{display:flex}
.save-dot{width:6px;height:6px;border-radius:50%;background:var(--green);animation:pulse 2s ease-in-out infinite}
@keyframes pulse{0%,100%{opacity:1}50%{opacity:.4}}
.avatar{width:30px;height:30px;border-radius:50%;background:var(--orange-bg2);border:1.5px solid var(--orange);display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;color:var(--orange);cursor:pointer}

/* ── SIDEBAR ── */
.sb-section{font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.1em;color:var(--text3);padding:8px 10px 4px;margin-top:4px}
.sb-item{display:flex;align-items:center;gap:8px;padding:7px 10px;border-radius:var(--r2);color:var(--text2);cursor:pointer;font-size:13px;font-weight:500;transition:all .12s;border:none;background:none;width:100%;text-align:left;font-family:var(--fb);text-decoration:none}
.sb-item:hover{background:var(--bg);color:var(--text)}
.sb-item.active{background:var(--orange-bg);color:var(--orange);font-weight:600}
.sb-item svg{flex-shrink:0;opacity:.65}
.sb-item.active svg{opacity:1}
.sb-badge{margin-left:auto;font-size:10px;font-family:var(--fm);background:var(--bg2);color:var(--text3);padding:1px 5px;border-radius:4px}
.sb-badge-beta{margin-left:auto;font-size:9px;font-weight:700;letter-spacing:.03em;text-transform:uppercase;font-family:var(--fm);background:var(--orange-bg);color:var(--orange);padding:2px 6px;border-radius:4px}
.sb-badge.new{background:var(--orange-bg2);color:var(--orange)}
.sb-divider{height:1px;background:var(--border);margin:8px 4px}
.sb-new-btn{display:flex;align-items:center;justify-content:center;gap:6px;padding:9px;border-radius:var(--r2);background:var(--orange);color:#fff;font-size:13px;font-weight:600;cursor:pointer;border:none;width:100%;font-family:var(--fb);transition:background .15s;margin-bottom:8px}
.sb-new-btn:hover{background:var(--orange2)}

/* ── VIEWS ── */
.view{display:none;padding:28px 32px;flex-direction:column;gap:24px;min-height:100%}
.view.active{display:flex}

/* ── CARDS ── */
.card{background:var(--white);border:1px solid var(--border);border-radius:var(--r);box-shadow:var(--shadow)}
.card-inner{padding:20px}

/* ── BTNS ── */
.btn{display:inline-flex;align-items:center;gap:6px;padding:7px 14px;border-radius:var(--r2);font-size:13px;font-weight:600;font-family:var(--fb);cursor:pointer;border:none;transition:all .15s;white-space:nowrap;text-decoration:none}
.btn-primary{background:var(--orange);color:#fff}.btn-primary:hover{background:var(--orange2)}
.btn-secondary{background:var(--white);color:var(--text2);border:1px solid var(--border)}.btn-secondary:hover{border-color:var(--border2);color:var(--text);background:var(--bg)}
.btn-ghost{background:none;color:var(--text3);border:none;padding:6px 10px}.btn-ghost:hover{background:var(--bg);color:var(--text2)}
.btn-danger{background:var(--red-bg);color:var(--red);border:1px solid #FECACA}.btn-danger:hover{background:#FEE2E2}
.btn-ai{background:linear-gradient(135deg,#7C3AED,#6D28D9);color:#fff}.btn-ai:hover{background:linear-gradient(135deg,#6D28D9,#5B21B6);box-shadow:0 4px 16px rgba(124,58,237,.3)}
.btn-green{background:var(--green);color:#fff}.btn-green:hover{background:#166534}
.btn-sm{padding:5px 10px;font-size:12px}
.btn-icon{width:30px;height:30px;padding:0;justify-content:center;border-radius:var(--r2)}

/* ── STATUS ── */
.status{display:inline-flex;align-items:center;gap:5px;font-size:11px;font-weight:600;padding:3px 8px;border-radius:100px;white-space:nowrap}
.status::before{content:'';width:5px;height:5px;border-radius:50%;flex-shrink:0}
.s-published{background:var(--green-bg);color:var(--green)}.s-published::before{background:var(--green)}
.s-draft{background:var(--bg2);color:var(--text3)}.s-draft::before{background:var(--text3)}
.s-scheduled{background:var(--blue-bg);color:var(--blue)}.s-scheduled::before{background:var(--blue)}
.s-review{background:var(--amber-bg);color:var(--amber)}.s-review::before{background:var(--amber)}

/* ── METRICS ── */
.metrics{display:grid;grid-template-columns:repeat(3,1fr);gap:14px}
.metric{background:var(--white);border:1px solid var(--border);border-radius:var(--r);padding:18px 20px;box-shadow:var(--shadow);transition:box-shadow .2s}
.metric:hover{box-shadow:var(--shadow2)}
.metric-row{display:flex;align-items:center;justify-content:space-between;margin-bottom:12px}
.metric-icon{width:32px;height:32px;border-radius:8px;display:flex;align-items:center;justify-content:center}
.metric-trend{font-size:11px;font-weight:600;padding:2px 6px;border-radius:4px}
.t-up{background:var(--green-bg);color:var(--green)}
.t-down{background:var(--red-bg);color:var(--red)}
.t-flat{background:var(--bg2);color:var(--text3)}
.metric-val{font-family:var(--fd);font-size:1.8rem;font-weight:800;color:var(--text);line-height:1;margin-bottom:4px}
.metric-lbl{font-size:12px;color:var(--text3)}

/* ── PAGE HEADER ── */
.ph{display:flex;align-items:flex-start;justify-content:space-between;gap:16px;flex-wrap:wrap}
.ph-title{font-family:var(--fd);font-size:22px;font-weight:800;color:var(--text);margin-bottom:2px}
.ph-sub{font-size:13px;color:var(--text3)}

/* ── ARTICLE TABLE ── */
.art-table{width:100%;border-collapse:collapse}
.art-table th{text-align:left;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:var(--text3);padding:10px 16px;border-bottom:1px solid var(--border);background:var(--bg);user-select:none}
.art-table th:first-child{border-radius:var(--r) 0 0 0}
.art-table th:last-child{border-radius:0 var(--r) 0 0}
.art-row{cursor:pointer;transition:background .12s}
.art-row:hover{background:#FBF9F7}
.art-row td{padding:13px 16px;border-bottom:1px solid var(--border);vertical-align:middle}
.art-row:last-child td{border-bottom:none}
.art-check{width:16px;height:16px;border:1.5px solid var(--border2);border-radius:4px;cursor:pointer;accent-color:var(--orange)}
.art-title-cell{font-size:13px;font-weight:500;color:var(--text);margin-bottom:3px;max-width:320px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.art-slug{font-size:11px;font-family:var(--fm);color:var(--text3)}
.cat-pill{display:inline-flex;font-size:10px;font-weight:700;padding:2px 7px;border-radius:100px;text-transform:uppercase;letter-spacing:.05em}
.art-actions{display:flex;gap:4px;opacity:0;transition:opacity .12s}
.art-row:hover .art-actions{opacity:1}

/* ── FILTER PILLS ── */
.filters{display:flex;gap:6px;flex-wrap:wrap;align-items:center}
.fpill{padding:5px 12px;border:1px solid var(--border);border-radius:100px;font-size:12px;font-weight:500;color:var(--text3);background:var(--white);cursor:pointer;font-family:var(--fb);transition:all .12s}
.fpill:hover{border-color:var(--border2);color:var(--text2)}
.fpill.active{background:var(--orange);border-color:var(--orange);color:#fff}
.sort-btn{display:flex;align-items:center;gap:4px;padding:5px 10px;border:1px solid var(--border);border-radius:100px;font-size:12px;color:var(--text3);background:var(--white);cursor:pointer;font-family:var(--fb);transition:all .12s}
.sort-btn:hover{border-color:var(--border2);color:var(--text2)}

/* ── EDITOR LAYOUT ── */
.editor-wrap{display:grid;grid-template-columns:1fr 288px;gap:0;height:calc(100vh - var(--header));background:var(--white);overflow:hidden}
.editor-wrap.fm{grid-template-columns:1fr}
.editor-body{display:flex;flex-direction:column;overflow-y:auto;border-right:1px solid var(--border);min-height:0}
.editor-topbar{display:flex;align-items:center;gap:10px;padding:8px 20px;border-bottom:1px solid var(--border);position:sticky;top:0;background:var(--white);z-index:20;flex-shrink:0;box-shadow:0 1px 0 rgba(0,0,0,.02)}
.editor-content{padding:40px 56px 80px;max-width:760px;margin:0 auto;width:100%}
.editor-panel{overflow-y:auto;padding:16px;display:flex;flex-direction:column;gap:14px}

/* ── EDITOR TITLE ── */
.editor-title-input{font-family:var(--fd);font-size:2rem;font-weight:800;color:var(--text);border:none;outline:none;width:100%;background:none;resize:none;line-height:1.2;padding:0;margin-bottom:6px}
.editor-title-input::placeholder{color:var(--border2)}
.editor-slug-row{display:flex;align-items:center;gap:6px;margin-bottom:20px;padding-bottom:20px;border-bottom:1px solid var(--border)}
.editor-slug-base{font-size:12px;color:var(--text3);font-family:var(--fm)}
.editor-slug-input{font-family:var(--fm);font-size:12px;color:var(--orange);border:none;outline:none;background:none;min-width:40px;border-bottom:1px dashed var(--orange-bg2);padding-bottom:1px}
.editor-slug-input:focus{border-bottom-color:var(--orange)}

/* ── RICH TEXT TOOLBAR ── */
.rte-bar{display:flex;align-items:center;gap:1px;flex-wrap:wrap}
.rte-btn{width:28px;height:28px;display:flex;align-items:center;justify-content:center;border:none;background:none;cursor:pointer;border-radius:5px;color:var(--text2);font-family:var(--fm);font-size:12px;font-weight:600;transition:all .12s}
.rte-btn:hover{background:var(--bg)}
.rte-btn.on{background:var(--orange-bg);color:var(--orange)}
.rte-btn:active{transform:scale(.94)}
.rte-btn.txt{width:auto;min-width:28px;padding:0 6px}
.seo-auto-btn{display:inline-flex;align-items:center;gap:5px;font-size:11px;font-weight:600;color:var(--orange);background:var(--orange-bg);border:none;border-radius:6px;padding:5px 9px;cursor:pointer;font-family:var(--fb)}
.seo-auto-btn:hover{filter:brightness(.96)}
.seo-auto-btn[disabled]{opacity:.6;cursor:wait}
.pv-seg{display:inline-flex;border:1px solid var(--border);border-radius:7px;overflow:hidden}
.pv-seg button{border:none;background:none;padding:5px 11px;font-size:12px;font-family:var(--fb);cursor:pointer;color:var(--text2)}
.pv-seg button.on{background:var(--orange-bg);color:var(--orange);font-weight:600}
.rte-sep{width:1px;height:18px;background:var(--border);margin:0 4px}
.rte-body{font-family:var(--fb);font-size:15px;line-height:1.85;color:var(--text);min-height:400px;outline:none;caret-color:var(--orange)}
.rte-body:empty::before{content:attr(data-ph);color:var(--border2);pointer-events:none}
.rte-body h2{font-family:var(--fd);font-size:1.4em;font-weight:700;margin:1.6em 0 .6em;color:var(--text);border-bottom:2px solid var(--border);padding-bottom:.3em}
.rte-body h3{font-family:var(--fd);font-size:1.15em;font-weight:600;margin:1.4em 0 .5em;color:var(--text)}
.rte-body p{margin:0 0 .9em}
.rte-body ul,.rte-body ol{margin:.5em 0 .9em;padding-left:1.4em}
.rte-body li{margin-bottom:.25em}
.rte-body blockquote{border-left:3px solid var(--orange);padding:.6em 1em;margin:1.2em 0;background:var(--orange-bg);border-radius:0 var(--r2) var(--r2) 0;font-style:italic;color:var(--text2)}
.rte-body a{color:var(--orange);text-decoration:underline}
.rte-body strong{font-weight:700}
.rte-body em{font-style:italic}
.rte-body code{font-family:var(--fm);font-size:.88em;background:var(--bg2);padding:1px 5px;border-radius:4px;color:var(--orange2)}
.rte-body pre{background:var(--text);color:#e2e8f0;padding:16px 20px;border-radius:var(--r);font-family:var(--fm);font-size:.85em;overflow-x:auto;margin:1em 0}
.rte-body hr{border:none;border-top:2px solid var(--border);margin:2em 0}
.rte-footer{display:flex;align-items:center;justify-content:space-between;padding:10px 0 0;border-top:1px solid var(--border);margin-top:20px}
.rte-stat{font-size:11px;font-family:var(--fm);color:var(--text3)}

/* ── WORD GOAL ── */
.word-goal-wrap{height:3px;background:var(--border);border-radius:100px;overflow:hidden;margin-top:4px}
.word-goal-bar{height:100%;border-radius:100px;transition:width .5s,background .3s}

/* ── FOCUS MODE ── */
body.focus-mode .sidebar,body.focus-mode .editor-panel{display:none}
body.focus-mode .shell{grid-template-columns:1fr}
.focus-indicator{position:fixed;top:12px;left:50%;transform:translateX(-50%);background:var(--text);color:#fff;font-size:11px;font-family:var(--fm);padding:4px 12px;border-radius:100px;z-index:500;opacity:0;pointer-events:none;transition:opacity .3s}

/* ── PANEL SECTIONS ── */
.panel-section{display:flex;flex-direction:column;gap:8px}
.panel-label{font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.1em;color:var(--text3)}
.panel-card{background:var(--bg);border:1px solid var(--border);border-radius:var(--r2);padding:12px 14px}
.field-row{display:flex;flex-direction:column;gap:4px}
.field-row label{font-size:11px;font-weight:600;color:var(--text3)}
.field-row input,.field-row textarea,.field-row select{background:var(--white);border:1px solid var(--border);border-radius:6px;color:var(--text);font-family:var(--fb);font-size:12px;padding:7px 10px;outline:none;transition:border-color .15s;width:100%}
.field-row input:focus,.field-row textarea:focus,.field-row select:focus{border-color:var(--orange)}
.field-row textarea{resize:vertical;min-height:70px;line-height:1.6}
.field-row select option{background:var(--white)}
.char-hint{font-size:10px;font-family:var(--fm);color:var(--text3);text-align:right;transition:color .2s}
.ch-ok{color:var(--green)}
.ch-warn{color:var(--amber)}

/* ── SEO SCORE ── */
.seo-ring-wrap{display:flex;align-items:center;gap:12px;margin-bottom:10px}
.seo-ring{position:relative;width:52px;height:52px;flex-shrink:0}
.seo-ring svg{transform:rotate(-90deg)}
.seo-ring-val{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;font-family:var(--fd);font-size:14px;font-weight:800;color:var(--text)}
.seo-items{display:flex;flex-direction:column;gap:6px}
.seo-item{display:flex;align-items:center;gap:6px;font-size:11px;color:var(--text2)}
.seo-item svg{flex-shrink:0}
.seo-ok svg{color:var(--green)}
.seo-warn svg{color:var(--amber)}
.seo-fail svg{color:var(--text3)}

/* ── AI PANEL ── */
.ai-panel{background:linear-gradient(135deg,var(--purple-bg),#EDE9FE);border:1px solid #DDD6FE;border-radius:var(--r2);padding:14px}
.ai-header{display:flex;align-items:center;gap:6px;font-size:12px;font-weight:700;color:var(--purple);margin-bottom:12px}
.ai-modes{display:grid;grid-template-columns:1fr 1fr;gap:6px;margin-bottom:10px}
.ai-mode{display:flex;flex-direction:column;gap:2px;padding:8px;background:var(--white);border:1.5px solid #DDD6FE;border-radius:6px;cursor:pointer;transition:all .15s}
.ai-mode:hover{border-color:#A78BFA}
.ai-mode.sel{border-color:var(--purple);background:#F5F3FF}
.ai-mode-name{font-size:11px;font-weight:700;color:var(--text2)}
.ai-mode-sub{font-size:10px;color:var(--text3)}
.ai-tones{display:flex;gap:4px;flex-wrap:wrap;margin-bottom:10px}
.ai-tone{padding:3px 8px;border-radius:100px;border:1px solid #DDD6FE;background:var(--white);font-size:10px;font-weight:600;color:var(--text3);cursor:pointer;font-family:var(--fb);transition:all .15s}
.ai-tone.active,.ai-tone:hover{background:#7C3AED;border-color:#7C3AED;color:#fff}
.ai-kw{display:flex;flex-wrap:wrap;gap:4px;margin-bottom:10px}
.ai-chip{display:inline-flex;align-items:center;gap:4px;font-size:10px;padding:2px 7px;border-radius:100px;background:#EDE9FE;border:1px solid #C4B5FD;color:#5B21B6;cursor:pointer}
.ai-chip:hover{background:#DDD6FE}
.gen-steps-wrap{margin:8px 0}
.gen-step{display:flex;align-items:center;gap:6px;font-size:11px;color:var(--text3);padding:3px 0;opacity:.4;transition:opacity .3s}
.gen-step.on{opacity:1;color:var(--text2)}
.gen-step.done{opacity:.6;color:var(--green)}
.gen-step.done::before,.gen-step.on::before{content:'';width:5px;height:5px;border-radius:50%;background:currentColor;flex-shrink:0}
.gen-step::before{content:'';width:5px;height:5px;border-radius:50%;background:var(--border2);flex-shrink:0}
.gen-prog{height:2px;background:var(--border);border-radius:100px;overflow:hidden;margin:6px 0}
.gen-prog-bar{height:100%;background:linear-gradient(90deg,#7C3AED,var(--orange));border-radius:100px;transition:width .5s cubic-bezier(.22,1,.36,1)}

/* ── PUBLISH PANEL ── */
.pub-tabs{display:flex;gap:0;background:var(--bg2);border-radius:6px;padding:2px;margin-bottom:10px}
.pub-tab{flex:1;text-align:center;padding:5px 8px;border-radius:5px;font-size:11px;font-weight:600;cursor:pointer;color:var(--text3);transition:all .15s}
.pub-tab.active{background:var(--white);color:var(--text);box-shadow:var(--shadow)}
.pub-meta{display:flex;flex-direction:column;gap:6px;margin-bottom:10px}
.pub-row{display:flex;align-items:center;justify-content:space-between}
.pub-row-l{font-size:11px;color:var(--text3)}
.pub-row-r{font-size:11px;font-weight:600;color:var(--text2)}
.pub-url{background:var(--bg);border:1px solid var(--border);border-radius:5px;padding:6px 8px;font-size:10px;font-family:var(--fm);color:var(--orange);word-break:break-all;margin-bottom:8px}
.og-preview{background:var(--white);border:1px solid var(--border);border-radius:6px;overflow:hidden;margin-bottom:10px}
.og-img{height:60px;background:linear-gradient(135deg,var(--orange-bg2),var(--orange-bg));display:flex;align-items:center;justify-content:center}
.og-body{padding:8px 10px}
.og-domain{font-size:10px;color:var(--text3);text-transform:uppercase;letter-spacing:.05em;margin-bottom:2px}
.og-title{font-size:12px;font-weight:600;color:var(--text);line-height:1.3;margin-bottom:2px;overflow:hidden;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical}
.og-desc{font-size:10px;color:var(--text3);overflow:hidden;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical}
.schedule-input{background:var(--white);border:1px solid var(--border);border-radius:6px;color:var(--text);font-family:var(--fb);font-size:12px;padding:7px 10px;outline:none;width:100%;margin-top:4px;display:none}
.schedule-input:focus{border-color:var(--orange)}
.schedule-input.show{display:block}

/* ── IMAGE DROP ── */
.img-drop{border:2px dashed var(--border2);border-radius:var(--r2);padding:20px;text-align:center;cursor:pointer;transition:all .2s}
.img-drop:hover,.img-drop.over{border-color:var(--orange);background:var(--orange-bg)}
.img-drop-icon{margin-bottom:6px;color:var(--text3)}
.img-drop p{font-size:12px;color:var(--text3)}
.img-drop small{font-size:10px;color:var(--text3);opacity:.7}
.img-thumb{position:relative;border-radius:var(--r2);overflow:hidden}
.img-thumb img{width:100%;height:80px;object-fit:cover;display:block}
.img-thumb-del{position:absolute;top:4px;right:4px;width:22px;height:22px;background:rgba(0,0,0,.5);border:none;border-radius:50%;cursor:pointer;display:flex;align-items:center;justify-content:center;color:#fff}

/* ── VERSIONS ── */
.version-item{display:flex;align-items:center;justify-content:space-between;padding:6px 0;border-bottom:1px solid var(--border)}
.version-item:last-child{border-bottom:none}
.ver-time{font-size:11px;color:var(--text2)}
.ver-words{font-size:10px;font-family:var(--fm);color:var(--text3)}
.ver-restore{font-size:11px;color:var(--orange);cursor:pointer;border:none;background:none;font-family:var(--fb);padding:0}
.ver-restore:hover{text-decoration:underline}

/* ── ANALYTICS CHART ── */
.chart-container{position:relative;height:140px;background:var(--bg);border-radius:var(--r2);overflow:hidden;margin-bottom:4px}
.chart-bars{display:flex;align-items:flex-end;gap:3px;height:100%;padding:8px 8px 0}
.chart-bar{flex:1;border-radius:3px 3px 0 0;transition:height .8s cubic-bezier(.22,1,.36,1),opacity .2s;cursor:pointer;min-height:3px}
.chart-bar:hover{opacity:.8}
.chart-labels{display:flex;justify-content:space-between;padding:4px 8px 0;font-size:10px;font-family:var(--fm);color:var(--text3)}
.top-art{display:flex;align-items:center;gap:10px;padding:10px 0;border-bottom:1px solid var(--border)}
.top-art:last-child{border-bottom:none}
.top-art-rank{width:20px;font-size:11px;font-family:var(--fm);color:var(--text3);text-align:center;flex-shrink:0}
.top-art-info{flex:1;min-width:0}
.top-art-title{font-size:12px;font-weight:500;color:var(--text);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;margin-bottom:3px}
.top-art-bar-wrap{height:3px;background:var(--border);border-radius:100px;overflow:hidden}
.top-art-bar{height:100%;background:var(--orange);border-radius:100px}
.top-art-views{font-size:11px;font-family:var(--fm);color:var(--text2);flex-shrink:0}

/* ── ACTIVITY ── */
.act-item{display:flex;align-items:flex-start;gap:10px;padding:9px 0;border-bottom:1px solid var(--border)}
.act-item:last-child{border-bottom:none}
.act-ico{width:28px;height:28px;border-radius:7px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.act-text{font-size:12px;color:var(--text2);flex:1;line-height:1.5}
.act-text strong{color:var(--text);font-weight:600}
.act-time{font-size:10px;font-family:var(--fm);color:var(--text3);flex-shrink:0}

/* ── SETTINGS ── */
.setting-row{display:flex;align-items:center;justify-content:space-between;padding:12px 0;border-bottom:1px solid var(--border)}
.setting-row:last-child{border-bottom:none}
.setting-info{flex:1;min-width:0}
.setting-label{font-size:13px;font-weight:500;color:var(--text);margin-bottom:2px}
.setting-desc{font-size:11px;color:var(--text3)}
.toggle{position:relative;width:36px;height:20px;flex-shrink:0}
.toggle input{opacity:0;width:0;height:0;position:absolute}
.toggle-track{display:block;width:36px;height:20px;background:var(--border2);border-radius:100px;cursor:pointer;transition:background .2s}
.toggle input:checked+.toggle-track{background:var(--orange)}
.toggle-thumb{position:absolute;top:2px;left:2px;width:16px;height:16px;background:#fff;border-radius:50%;transition:left .2s;box-shadow:0 1px 3px rgba(0,0,0,.2)}
.toggle input:checked~.toggle-thumb{left:18px}

/* ── TOAST ── */
.toast{position:fixed;bottom:20px;right:20px;z-index:1000;display:flex;flex-direction:column;gap:8px;max-width:300px}
.toast-item{display:flex;align-items:center;gap:10px;background:var(--text);color:#fff;border-radius:var(--r2);padding:10px 14px;font-size:12px;box-shadow:var(--shadow2);animation:slideup .3s cubic-bezier(.22,1,.36,1) both}
@keyframes slideup{from{opacity:0;transform:translateY(12px)}to{opacity:1;transform:none}}
.toast-dot2{width:6px;height:6px;border-radius:50%;flex-shrink:0}

/* ── MODAL ── */
.modal-bg{position:fixed;inset:0;background:rgba(0,0,0,.3);z-index:200;display:flex;align-items:center;justify-content:center;opacity:0;pointer-events:none;transition:opacity .2s}
.modal-bg.open{opacity:1;pointer-events:all}
.modal{background:var(--white);border:1px solid var(--border);border-radius:var(--r);box-shadow:var(--shadow2);padding:24px;max-width:520px;width:95%;transform:scale(.97) translateY(8px);transition:transform .2s}
.modal-bg.open .modal{transform:none}
.modal-title{font-family:var(--fd);font-size:17px;font-weight:700;margin-bottom:4px}
.modal-sub{font-size:13px;color:var(--text3);margin-bottom:18px}
.imgpick-item{border:1.5px solid var(--border);border-radius:var(--r2);overflow:hidden;cursor:pointer;background:var(--bg2);transition:border-color .15s,transform .1s;text-align:left}
.imgpick-item:hover{border-color:var(--orange);transform:translateY(-1px)}
.imgpick-thumb{width:100%;height:84px;object-fit:cover;display:block;background:var(--bg2)}
.imgpick-name{font-size:10px;font-family:var(--fm);color:var(--text3);padding:5px 6px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.imgpick-empty{grid-column:1/-1;text-align:center;color:var(--text3);font-size:13px;padding:30px 0}

/* ── MISC ── */
.tag{display:inline-flex;align-items:center;gap:3px;font-size:10px;padding:2px 7px;border-radius:100px;background:var(--bg2);color:var(--text3);border:1px solid var(--border)}
.link-icon-btn{background:none;border:none;cursor:pointer;padding:4px;border-radius:4px;color:var(--text3);display:flex;align-items:center;transition:all .12s}
.link-icon-btn:hover{background:var(--bg);color:var(--text2)}
::-webkit-scrollbar{width:4px;height:4px}
::-webkit-scrollbar-thumb{background:var(--border2);border-radius:4px}
::-webkit-scrollbar-track{background:transparent}
.divider{height:1px;background:var(--border);margin:4px 0}
@keyframes spin{to{transform:rotate(360deg)}}

/* ── Interface Language Selector (topbar) ── */
.tb-ui-lang {
  display: flex;
  align-items: center;
  gap: 4px;
  padding: 0 4px;
  border-right: 1px solid var(--border);
  margin-right: 4px;
}
.tb-ui-lang-btn {
  background: none;
  border: none;
  padding: 4px 7px;
  border-radius: 6px;
  font-size: 12px;
  font-family: var(--fm);
  font-weight: 600;
  color: var(--text3);
  cursor: pointer;
  transition: background .15s, color .15s;
  line-height: 1;
}
.tb-ui-lang-btn.active {
  background: var(--bg2);
  color: var(--text1);
}
.tb-ui-lang-btn:hover:not(.active) {
  background: var(--bg2);
  color: var(--text2);
}

/* ── Article Language Selector (editor right panel) ── */
.art-lang-selector {
  display: flex;
  flex-direction: column;
  gap: 8px;
}
.art-lang-grid {
  display: grid;
  grid-template-columns: 1fr 1fr 1fr;
  gap: 6px;
}
.art-lang-btn {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 3px;
  padding: 8px 4px 6px;
  border: 1.5px solid var(--border);
  border-radius: 8px;
  background: var(--bg1);
  cursor: pointer;
  transition: border-color .15s, background .15s;
  font-family: var(--fm);
}
.art-lang-btn:hover {
  border-color: var(--orange);
  background: rgba(232,86,58,.04);
}
.art-lang-btn.selected {
  border-color: var(--orange);
  background: rgba(232,86,58,.07);
}
.art-lang-btn .lang-flag {
  font-size: 18px;
  line-height: 1;
}
.art-lang-btn .lang-code {
  font-size: 10px;
  font-weight: 700;
  color: var(--text2);
  letter-spacing: .04em;
  text-transform: uppercase;
}
.art-lang-btn .lang-label {
  font-size: 9px;
  color: var(--text3);
  text-align: center;
  line-height: 1.2;
}
.art-lang-btn.selected .lang-code {
  color: var(--orange);
}
.art-lang-btn { position: relative; }
.art-lang-btn.selected::after {
  content: '✓';
  position: absolute; top: 3px; right: 5px;
  font-size: 9px; font-weight: 700; color: var(--orange);
}
.art-lang-btn.locked { cursor: default; }
.art-lang-actions { display: flex; gap: 12px; }
.art-lang-link {
  background: none; border: none; padding: 0; cursor: pointer;
  font-family: var(--fm); font-size: 11px; color: var(--text3);
  text-decoration: underline; text-underline-offset: 2px;
}
.art-lang-link:hover { color: var(--orange); }

/* ── Language badge in article list ── */
.lang-badge {
  display: inline-flex;
  align-items: center;
  gap: 3px;
  font-size: 10px;
  font-family: var(--fm);
  font-weight: 600;
  padding: 2px 6px;
  border-radius: 4px;
  background: var(--bg2);
  color: var(--text2);
  letter-spacing: .03em;
}
.lang-badge .lbf { font-size: 12px; line-height: 1; }
.lang-badges { display: inline-flex; flex-wrap: wrap; gap: 2px; max-width: 90px; font-size: 12px; line-height: 1.2; }
.lang-badges .more { font-family: var(--fm); font-size: 10px; font-weight: 600; color: var(--text3); align-self: center; }

/* ── URL preview with lang prefix ── */
.pub-url-lang {
  color: var(--orange);
  font-weight: 700;
}

/* ── Translation matrix (articles view) ── */
.trans-matrix {
  margin-top: 20px;
  border: 1px solid var(--border);
  border-radius: 10px;
  overflow: hidden;
}
.trans-matrix-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 12px 16px;
  background: var(--bg2);
  font-size: 13px;
  font-weight: 700;
  color: var(--text1);
  border-bottom: 1px solid var(--border);
}
.trans-row {
  display: grid;
  grid-template-columns: 1fr repeat(7, 36px);
  gap: 0;
  align-items: center;
  padding: 10px 16px;
  border-bottom: 1px solid var(--border);
  font-size: 12px;
}
.trans-row:last-child { border-bottom: none; }
.trans-row:hover { background: var(--bg2); }
.trans-row .tr-title { color: var(--text1); font-weight: 500; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.trans-cell {
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 14px;
  cursor: pointer;
}
.trans-cell .tc-ok { color: #16A34A; }
.trans-cell .tc-miss { color: var(--border); }
.trans-cell .tc-miss:hover { color: var(--orange); }
.trans-header-cell {
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 14px;
  opacity: .7;
}

</style>

<!-- ══ AUTH GUARD ═══════════════════════════════════════════
     Vérifie la session avant d'afficher le dashboard.
     Si pas de session valide → redirect login.html
     Si token magique dans URL → échange contre session token.
     ══════════════════════════════════════════════════════ -->
<script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2"></script>
<script>
(function() {
  'use strict';

  var LOGIN_URL = '/admin-blog/login.php';
  var sb = window.supabase.createClient(<?= json_encode($_ENV['SUPABASE_URL'] ?? '') ?>, <?= json_encode($_ENV['SUPABASE_ANON_KEY'] ?? '') ?>);

  /* ── Vérifie si la session locale est valide ── */
  function isSessionValid() {
    var token = sessionStorage.getItem(SESSION_KEY) || localStorage.getItem(SESSION_KEY);
    var exp   = parseInt(sessionStorage.getItem(SESSION_EXP) || localStorage.getItem(SESSION_EXP) || '0', 10);
    return token && Date.now() < exp;
  }

  /* ── Enregistre la session ── */
  function saveSession(sessionToken, email, expiresInSeconds) {
    var exp = Date.now() + expiresInSeconds * 1000;
    sessionStorage.setItem(SESSION_KEY,   sessionToken);
    sessionStorage.setItem(SESSION_EMAIL, email);
    sessionStorage.setItem(SESSION_EXP,   String(exp));
    // Aussi dans localStorage pour persistence onglets
    localStorage.setItem(SESSION_KEY,   sessionToken);
    localStorage.setItem(SESSION_EMAIL, email);
    localStorage.setItem(SESSION_EXP,   String(exp));
  }

  /* ── Montre le dashboard (retire le masque de chargement) ── */
  function showDashboard(email) {
    document.getElementById('auth-loading').style.display = 'none';
    document.getElementById('app-shell').style.display = 'block';
    // Affiche l'email de l'utilisateur dans l'avatar
    var av = document.getElementById('user-avatar-label');
    if (av && email) av.textContent = email.charAt(0).toUpperCase();
    var ue = document.getElementById('user-email-label');
    if (ue && email) ue.textContent = email;
  }

  /* ── Redirige vers login ── */
  function redirectLogin(reason) {
    console.log('[auth] redirect to login —', reason);
    window.location.replace(LOGIN_URL);
  }

  /* ── Main auth flow (Supabase Auth) ── */
  async function checkAuth() {
    // Supabase traite automatiquement le token du lien magique présent dans l'URL.
    try {
      var r = await sb.auth.getSession();
      var session = (r && r.data) ? r.data.session : null;
      if (session && session.user) {
        history.replaceState(null, '', window.location.pathname); // URL propre
        showDashboard(session.user.email || '');
        return;
      }
    } catch (err) {
      console.error('[auth] getSession error:', err);
    }
    redirectLogin('no_session');
  }

  // Lance la vérification dès le chargement du DOM
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', checkAuth);
  } else {
    checkAuth();
  }

  // Expose logout
  window.adminLogout = function() {
    sb.auth.signOut().finally(function(){ redirectLogin('logout'); });
  };
})();
</script>
</head>
<body>

<!-- ══ AUTH LOADING SCREEN ══════════════════════════════════ -->
<div id="auth-loading" style="
  position:fixed;inset:0;
  background:#F7F6F2;
  display:flex;flex-direction:column;align-items:center;justify-content:center;
  gap:16px;z-index:9999;font-family:'Wix Madefor Text',sans-serif;
">
  <div style="font-family:'Wix Madefor Display',sans-serif;font-size:24px;font-weight:800;color:#E8563A;">sparklin</div>
  <div style="width:32px;height:32px;border:3px solid rgba(232,86,58,.2);border-top-color:#E8563A;border-radius:50%;animation:ld-spin .7s linear infinite;"></div>
  <div style="font-size:13px;color:#8A8780;">Vérification de la session…</div>
</div>
<style>
  @keyframes ld-spin{to{transform:rotate(360deg)}}
  #app-shell{display:none;}
</style>


<div id="app-shell"><div class="shell">

<!-- ══ TOPBAR ══════════════════════════════════════════════════ -->
<header class="topbar">
  <div class="tb-brand">
    <div class="tb-brand-dot"></div>
    sparklin
    <span class="tb-badge" id="tb-badge-label">Rédaction</span>
  </div>
  <div class="tb-center">
    <div class="tb-search">
      <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" viewBox="0 0 24 24" style="color:var(--text3);flex-shrink:0"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.35-4.35"/></svg>
      <input id="search-input" placeholder="Rechercher…" oninput="liveSearch(this.value)"/>
      <kbd style="font-size:10px;font-family:var(--fm);color:var(--text3);background:var(--bg2);padding:1px 4px;border-radius:3px">⌘K</kbd>
    </div>
  </div>
  <div class="tb-right">
    <div class="tb-ui-lang" id="tb-ui-lang" title="Langue de l'interface">
      <button class="tb-ui-lang-btn active" data-ui-lang="fr" onclick="setUiLang('fr',this)">FR</button>
      <button class="tb-ui-lang-btn" data-ui-lang="en" onclick="setUiLang('en',this)">EN</button>
    </div>
    <div class="tb-save" id="autosave-indicator">
      <div class="save-dot"></div>
      Sauvegardé
    </div>
    <button class="btn btn-ghost btn-sm" onclick="showView('settings')">
      <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
    </button>
    <a class="btn btn-ghost btn-sm" href="/blog/" target="_blank" id="btn-view-blog">
      <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" viewBox="0 0 24 24"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
      Voir le blog
    </a>
    <div class="avatar" title="Admin Sparklin" id="user-avatar-label">A</div>
    <button class="btn btn-ghost btn-sm" id="btn-logout" onclick="adminLogout()" title="Déconnexion" style="font-size:12px;padding:5px 10px;">
      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
    </button>
  </div>
</header>

<!-- ══ SIDEBAR ══════════════════════════════════════════════════ -->
<aside class="sidebar">
  <button class="sb-new-btn" onclick="openEditor()">
    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
    Nouvel article
  </button>
  <div class="sb-section">Navigation</div>
  <button class="sb-item active" id="nav-dashboard" onclick="showView('dashboard')">
    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/></svg>
    Tableau de bord
  </button>
  <button class="sb-item" id="nav-articles" onclick="showView('articles')">
    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
    Articles
    <span class="sb-badge" id="sb-count">7</span>
  </button>
  <button class="sb-item" id="nav-editor" onclick="openEditor()">
    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4L18.5 2.5z"/></svg>
    Éditeur
  </button>
  <div class="sb-section">Contenu</div>
  <button class="sb-item" id="nav-events" onclick="showView('events')">
    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
    Événements
    <span class="sb-badge" id="sb-events-count">—</span>
  </button>
  <button class="sb-item" id="nav-press" onclick="showView('press')">
    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" viewBox="0 0 24 24"><path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2"/><path d="M18 14h-8"/><path d="M15 18h-5"/><path d="M10 6h8v4h-8V6Z"/></svg>
    Presse
    <span class="sb-badge" id="sb-press-count">—</span>
  </button>
  <button class="sb-item" id="nav-analytics" onclick="showView('analytics')">
    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" viewBox="0 0 24 24"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
    Analytiques
    <span class="sb-badge-beta">Beta</span>
  </button>
  <button class="sb-item" id="nav-settings" onclick="showView('settings')">
    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
    Paramètres
  </button>
</aside>

<!-- ══ MAIN ════════════════════════════════════════════════════ -->
<main class="main">

<!-- ─── DASHBOARD ────────────────────────────────────────────── -->
<div class="view active" id="view-dashboard">
  <div class="ph">
    <div><div class="ph-title" id="dash-ph-title">Tableau de bord</div><div class="ph-sub" id="dash-date"></div></div>
    <button class="btn btn-primary btn-sm" id="dash-new-btn" onclick="openEditor()">
      <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
      Nouvel article
    </button>
  </div>

  <div class="metrics">
    <div class="metric">
      <div class="metric-row"><div class="metric-icon" style="background:var(--green-bg)"><svg width="15" height="15" fill="none" stroke="var(--green)" stroke-width="1.8" stroke-linecap="round" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></div><span class="metric-trend t-up" id="m-pub-trend">+2 mois</span></div>
      <div class="metric-val" id="m-pub">4</div><div class="metric-lbl" id="m-pub-lbl">Publiés</div>
    </div>
    <div class="metric">
      <div class="metric-row"><div class="metric-icon" style="background:var(--bg2)"><svg width="15" height="15" fill="none" stroke="var(--text3)" stroke-width="1.8" stroke-linecap="round" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4L18.5 2.5z"/></svg></div><span class="metric-trend t-flat" id="m-draft-trend">Stable</span></div>
      <div class="metric-val" id="m-draft">2</div><div class="metric-lbl" id="m-draft-lbl">Brouillons</div>
    </div>
    <div class="metric">
      <div class="metric-row"><div class="metric-icon" style="background:var(--blue-bg)"><svg width="15" height="15" fill="none" stroke="var(--blue)" stroke-width="1.8" stroke-linecap="round" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg></div><span class="metric-trend t-flat" id="m-sched-trend">1 prévu</span></div>
      <div class="metric-val" id="m-sched">1</div><div class="metric-lbl" id="m-sched-lbl">Planifiés</div>
    </div>
  </div>

  <div style="display:grid;grid-template-columns:1fr 300px;gap:20px;align-items:start">
    <div class="card">
      <div class="card-inner" style="padding-bottom:0">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px">
          <div style="font-size:14px;font-weight:700;color:var(--text)" id="dash-recent-title">Articles récents</div>
          <button class="btn btn-ghost btn-sm" id="dash-all-btn" onclick="showView('articles')">Tous →</button>
        </div>
      </div>
      <table class="art-table" id="dash-table"><thead><tr><th style="width:40px"><input type="checkbox" class="art-check" onchange="toggleAll(this)"/></th><th id="th-dash-title">Titre</th><th id="th-dash-status">Statut</th><th></th></tr></thead><tbody id="dash-tbody"></tbody></table>
    </div>

    <div style="display:flex;flex-direction:column;gap:16px">
      <div class="card">
        <div class="card-inner">
          <div style="font-size:13px;font-weight:700;color:var(--text);margin-bottom:12px" id="dash-activity-title">Activité</div>
          <div id="dash-activity"></div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ─── ARTICLES LIST ─────────────────────────────────────────── -->
<div class="view" id="view-articles">
  <div class="ph">
    <div><div class="ph-title" id="art-ph-title">Articles</div><div class="ph-sub" id="art-count-sub">7 articles</div></div>
    <div style="display:flex;gap:8px">
      <button class="btn btn-secondary btn-sm" id="batch-btn" style="display:none" onclick="batchAction()">
        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" viewBox="0 0 24 24"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
        <span id="batch-label">Action</span> (<span id="batch-count">0</span>)
      </button>
      <button class="btn btn-primary btn-sm" id="art-new-btn" onclick="openEditor()">
        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
        Nouveau
      </button>
    </div>
  </div>
  <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap">
    <div class="filters" id="art-filters">
      <button class="fpill active" data-f="all" id="filter-all-btn" onclick="setFilter('all',this)">Tous <span style="opacity:.6" id="fc-all">(0)</span></button>
      <!-- lang filters -->
      <div style="width:1px;height:16px;background:var(--border);margin:0 4px;align-self:center;"></div>
      <button class="fpill" data-f="lang-fr" onclick="setLangFilter('fr',this)" title="Français">🇫🇷</button>
      <button class="fpill" data-f="lang-en" onclick="setLangFilter('en',this)" title="English">🇬🇧</button>
      <button class="fpill" data-f="lang-de" onclick="setLangFilter('de',this)" title="Deutsch">🇩🇪</button>
      <button class="fpill" data-f="lang-es" onclick="setLangFilter('es',this)" title="Español">🇪🇸</button>
      <button class="fpill" data-f="lang-th" onclick="setLangFilter('th',this)" title="ภาษาไทย">🇹🇭</button>
      <button class="fpill" data-f="lang-ms" onclick="setLangFilter('ms',this)" title="Bahasa Melayu">🇲🇾</button>
      <button class="fpill" data-f="lang-id" onclick="setLangFilter('id',this)" title="Bahasa Indonesia">🇮🇩</button>
      <button class="fpill" data-f="lang-tr" onclick="setLangFilter('tr',this)" title="Türkçe">🇹🇷</button>
      <button class="fpill" data-f="lang-vi" onclick="setLangFilter('vi',this)" title="Tiếng Việt">🇻🇳</button>
      <button class="fpill" data-f="lang-fil" onclick="setLangFilter('fil',this)" title="Filipino">🇵🇭</button>
      <button class="fpill" data-f="published" id="filter-published-btn" onclick="setFilter('published',this)">Publiés <span style="opacity:.6" id="fc-published">(0)</span></button>
      <button class="fpill" data-f="draft" id="filter-draft-btn" onclick="setFilter('draft',this)">Brouillons <span style="opacity:.6" id="fc-draft">(0)</span></button>
      <button class="fpill" data-f="scheduled" id="filter-scheduled-btn" onclick="setFilter('scheduled',this)">Planifiés <span style="opacity:.6" id="fc-scheduled">(0)</span></button>
    </div>
    <div style="display:flex;gap:6px">
      <button class="sort-btn" id="sort-date-btn" onclick="sortBy('date')">
        <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" viewBox="0 0 24 24"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
        Date
      </button>
      <button class="sort-btn" id="sort-views-btn" onclick="sortBy('views')">Vues</button>
    </div>
  </div>
  <div class="card" style="overflow:hidden;padding:0">
    <table class="art-table" id="art-table">
      <thead>
        <tr>
          <th style="width:40px"><input type="checkbox" class="art-check" onchange="toggleAll(this)"/></th>
          <th id="th-art-title">Titre</th>
          <th style="width:60px" id="col-lang-header">Langue</th>
          <th style="width:110px" id="th-art-category">Catégorie</th>
          <th style="width:100px" id="th-art-status">Statut</th>
          <th style="width:90px" id="th-art-date">Date</th>
          <th style="width:80px;text-align:right" id="th-art-views">Vues</th>
          <th style="width:80px"></th>
        </tr>
      </thead>
      <tbody id="art-tbody"></tbody>
    </table>
  </div>
</div>

<!-- ─── EDITOR ───────────────────────────────────────────────── -->
<div class="view" id="view-editor" style="padding:0;gap:0;flex-direction:row">
  <div class="editor-wrap">
    <!-- TOOLBAR -->
    <div class="editor-body">
      <div class="editor-topbar">
        <button class="btn btn-ghost btn-sm" id="editor-back-btn" onclick="showView('articles')" style="padding:5px 8px">
          <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" viewBox="0 0 24 24"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
          Articles
        </button>
        <div class="divider" style="width:1px;height:20px;margin:0 4px;background:var(--border)"></div>
        <div class="rte-bar" id="rte-toolbar">
          <button type="button" class="rte-btn" id="rte-bold" data-cmd="bold" title="Gras (Ctrl+B)"><b>B</b></button>
          <button type="button" class="rte-btn" id="rte-italic" data-cmd="italic" title="Italique (Ctrl+I)"><i>I</i></button>
          <button type="button" class="rte-btn" id="rte-underline" data-cmd="underline" title="Souligné (Ctrl+U)"><u>U</u></button>
          <button type="button" class="rte-btn" id="rte-strike" data-cmd="strikeThrough" title="Barré"><s>S</s></button>
          <button type="button" class="rte-btn" id="rte-code" data-cmd="code" title="Code">{ }</button>
          <div class="rte-sep"></div>
          <button type="button" class="rte-btn" id="rte-h2" data-cmd="block" data-val="h2" title="Titre H2">H2</button>
          <button type="button" class="rte-btn" id="rte-h3" data-cmd="block" data-val="h3" title="Titre H3">H3</button>
          <button type="button" class="rte-btn" id="rte-p" data-cmd="block" data-val="p" title="Paragraphe">¶</button>
          <div class="rte-sep"></div>
          <button type="button" class="rte-btn" id="rte-ul" data-cmd="insertUnorderedList" title="Liste à puces">•—</button>
          <button type="button" class="rte-btn" id="rte-ol" data-cmd="insertOrderedList" title="Liste numérotée">1.</button>
          <button type="button" class="rte-btn" id="rte-quote" data-cmd="block" data-val="blockquote" title="Citation">"</button>
          <button type="button" class="rte-btn" id="rte-hr" data-cmd="hr" title="Séparateur">—</button>
          <div class="rte-sep"></div>
          <button type="button" class="rte-btn" id="rte-link" data-cmd="link" title="Lien (Ctrl+K)">🔗</button>
          <button type="button" class="rte-btn" id="rte-unlink" data-cmd="unlink" title="Retirer le lien">⛓</button>
          <button type="button" class="rte-btn" id="rte-img" data-cmd="image" title="Image">🖼</button>
          <input type="file" id="rte-img-input" accept="image/*" style="display:none" onchange="insertImage(this)"/>
          <button type="button" class="rte-btn" id="rte-clear" data-cmd="clean" title="Effacer la mise en forme">Tx</button>
          <div class="rte-sep"></div>
          <button type="button" class="rte-btn" id="rte-undo" data-cmd="undo" title="Annuler (Ctrl+Z)">↩</button>
          <button type="button" class="rte-btn" id="rte-redo" data-cmd="redo" title="Rétablir (Ctrl+Shift+Z)">↪</button>
        </div>
        <div style="margin-left:auto;display:flex;align-items:center;gap:6px">
          <div class="tb-save show" id="editor-save-status">
            <div class="save-dot"></div>
            <span id="editor-save-text">Brouillon</span>
          </div>
          <button class="btn btn-ghost btn-sm" id="btn-preview-article" onclick="openArticlePreview()" title="Aperçu de l'article">
            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
            <span id="btn-preview-article-label">Aperçu</span>
          </button>
          <button class="btn btn-ghost btn-sm" id="btn-focus-mode" onclick="toggleFocusMode()" title="Mode focus (F11)">
            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" viewBox="0 0 24 24"><path d="M8 3H5a2 2 0 0 0-2 2v3m18 0V5a2 2 0 0 0-2-2h-3m0 18h3a2 2 0 0 0 2-2v-3M3 16v3a2 2 0 0 0 2 2h3"/></svg>
          </button>
        </div>
      </div>

      <!-- CONTENT AREA -->
      <div class="editor-content">
        <div id="ed-en-note" style="display:none;font-size:12px;line-height:1.5;color:#B45309;background:#FFF3E0;border-radius:6px;padding:8px 12px;margin-bottom:10px;">Vous éditez le texte source en français. Utilisez Aperçu pour lire la traduction anglaise de l'article.</div>
        <textarea id="ed-title" class="editor-title-input" placeholder="Titre de l'article…" rows="2" oninput="onTitle(this.value)"></textarea>
        <div class="editor-slug-row">
          <span class="editor-slug-base">sparklin.io/blog/</span>
          <input id="ed-slug" class="editor-slug-input" value="" placeholder="slug-url" oninput="onSlug(this.value)" size="30"/>
          <button class="link-icon-btn" id="btn-copy-slug" title="Copier l'URL" onclick="copySlug()">
            <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" viewBox="0 0 24 24"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
          </button>
        </div>
        <div id="rte-editor" class="rte-body" contenteditable="true"
          data-ph="Commencez à écrire votre article… Utilisez la barre d'outils ci-dessus ou le panneau IA à droite pour générer du contenu."
          oninput="onEditorInput()" onkeydown="handleShortcuts(event)" onpaste="onEditorPaste(event)"></div>
        <div class="rte-footer">
          <span class="rte-stat" id="rte-words">0 mot · 0 min</span>
          <div style="display:flex;align-items:center;gap:8px">
            <span class="rte-stat" id="rte-level"></span>
            <span class="rte-stat" id="rte-goal-text"></span>
          </div>
        </div>
        <div class="word-goal-wrap"><div class="word-goal-bar" id="word-goal-bar" style="width:0%"></div></div>
      </div>
    </div>

    <!-- RIGHT PANEL -->
    <div class="editor-panel" id="editor-panel">

      <!-- PUBLISH -->
      <div class="panel-section">
        <div class="panel-label" id="lbl-pub-label">Publication</div>
        <div class="panel-card">
          <div class="pub-tabs" id="pub-tabs">
            <div class="pub-tab active" onclick="setPubTab('now',this)">Maintenant</div>
            <div class="pub-tab" onclick="setPubTab('sched',this)">Planifier</div>
            <div class="pub-tab" onclick="setPubTab('draft',this)">Brouillon</div>
          </div>
          <div class="pub-meta">
            <div class="pub-row"><span class="pub-row-l">Statut</span><span id="pub-status" class="status s-draft">Brouillon</span></div>
            <div class="pub-row"><span class="pub-row-l">Visibilité</span><span class="pub-row-r">Public</span></div>
            <div class="pub-row"><span class="pub-row-l">Auteur</span><span class="pub-row-r">Mhaia</span></div>
          </div>
          <div class="pub-url" id="pub-url-preview">sparklin.io/blog/<span id="pub-slug-preview">…</span></div>
          <input type="datetime-local" id="schedule-dt" class="schedule-input" onchange="onScheduleChange(this.value)"/>
          <div class="og-preview">
            <div class="og-img">
              <svg width="24" height="24" fill="none" stroke="var(--orange)" stroke-width="1.5" stroke-linecap="round" viewBox="0 0 24 24" opacity=".5"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
            </div>
            <div class="og-body">
              <div class="og-domain">sparklin.io</div>
              <div class="og-title" id="og-title">Titre de votre article</div>
              <div class="og-desc" id="og-desc">La méta description apparaîtra ici…</div>
            </div>
          </div>
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:6px">
            <button class="btn btn-secondary btn-sm" id="btn-save-draft" style="justify-content:center" onclick="saveDraft()">
              <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" viewBox="0 0 24 24"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13"/><polyline points="7 3 7 8 15 8"/></svg>
              Brouillon
            </button>
            <button class="btn btn-primary btn-sm" id="pub-main-btn" style="justify-content:center" onclick="publishNow()">
              <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
              Publier
            </button>
          </div>
        </div>
      </div>

      <!-- META / SEO -->
      <div class="panel-section">
        <div class="panel-label" id="lbl-seo" style="display:flex;align-items:center;justify-content:space-between">SEO <button type="button" class="seo-auto-btn" id="btn-seo-auto" onclick="autoFillSeo({force:true})" title="Génère extrait, méta description et mot-clé à partir de l'article">✨ Générer auto</button></div>
        <div class="panel-card" style="display:flex;flex-direction:column;gap:10px">
          <div class="field-row">
            <label id="lbl-excerpt">Extrait (résumé public)</label>
            <textarea id="ed-excerpt" rows="3" placeholder="Court résumé affiché dans la liste des articles…"></textarea>
          </div>
          <div class="field-row">
            <label id="lbl-meta-desc">Méta description</label>
            <textarea id="ed-meta" rows="3" placeholder="120–160 caractères…" oninput="onMeta(this.value)"></textarea>
            <div class="char-hint" id="meta-hint">0 / 160</div>
          </div>
          <div class="field-row">
            <label id="lbl-focus-kw">Mot-clé principal</label>
            <input type="text" id="ed-focus-kw" placeholder="Ex : recharge IRVE entreprise" oninput="updateSeo()"/>
          </div>
          <div class="seo-ring-wrap">
            <div class="seo-ring">
              <svg width="52" height="52" viewBox="0 0 52 52">
                <circle cx="26" cy="26" r="20" fill="none" stroke="var(--border)" stroke-width="5"/>
                <circle cx="26" cy="26" r="20" fill="none" stroke="var(--orange)" stroke-width="5" stroke-linecap="round" id="seo-circle" stroke-dasharray="125.6" stroke-dashoffset="125.6" style="transition:stroke-dashoffset .8s,stroke .3s"/>
              </svg>
              <div class="seo-ring-val" id="seo-score-val">—</div>
            </div>
            <div style="font-size:12px;color:var(--text3);line-height:1.5"><span id="lbl-seo-score">Score SEO</span><br><strong id="seo-label" style="color:var(--text2)">En attente</strong></div>
          </div>
          <div class="seo-items" id="seo-checks"></div>
        </div>
      </div>

      <!-- ARTICLE LANGUAGE -->
      <div class="panel-section" id="panel-article-lang">
        <div class="panel-label" id="lbl-article-lang">Langues de l'article</div>
        <div class="panel-card">
          <div class="art-lang-selector">
            <div class="art-lang-grid" id="art-lang-grid"></div>
            <div class="art-lang-actions">
              <button type="button" class="art-lang-link" id="art-lang-all" onclick="setAllArtLangs(true)">Toutes les langues</button>
              <button type="button" class="art-lang-link" id="art-lang-none" onclick="setAllArtLangs(false)">Français seul</button>
            </div>
            <div id="art-lang-info" style="font-size:11px;color:var(--text3);line-height:1.5;padding:8px 10px;background:var(--bg2);border-radius:6px;"></div>
          </div>
        </div>
      </div>

      <!-- SETTINGS -->
      <div class="panel-section">
        <div class="panel-label" id="lbl-article-settings">Paramètres article</div>
        <div class="panel-card" style="display:flex;flex-direction:column;gap:10px">
          <div class="field-row">
            <label id="lbl-category">Catégorie</label>
            <select id="ed-cat">
              <option value="Actualité">Actualité</option>
              <option value="Réglementation">Réglementation</option>
              <option value="Technique">Technique</option>
              <option value="Technique & finance">Technique & finance</option>
              <option value="Finance">Finance</option>
              <option value="RH & fiscalité">RH & fiscalité</option>
              <option value="Achat & installation">Achat & installation</option>
              <option value="Cas client">Cas client</option>
              <option value="Produit">Produit</option>
            </select>
          </div>
          <div class="field-row">
            <label id="lbl-tags">Tags</label>
            <input type="text" id="ed-tags" placeholder="IRVE, LOM, load balancing…"/>
          </div>
          <div class="field-row">
            <label id="lbl-cover-image">Image de couverture</label>
            <div style="display:flex;gap:6px;align-items:stretch">
              <input type="text" id="ed-hero" placeholder="/assets/images/mon-image.jpg" style="flex:1" oninput="onHeroInput()"/>
              <button type="button" class="btn btn-secondary btn-sm" id="btn-pick-image" onclick="openImagePicker()" style="white-space:nowrap">
                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                <span id="btn-pick-image-label">Choisir</span>
              </button>
            </div>
            <img id="ed-hero-preview" src="" alt="" style="display:none;margin-top:8px;width:100%;max-height:120px;border-radius:8px;border:1px solid var(--border);object-fit:cover"/>
          </div>
          <div class="field-row">
            <label id="lbl-hero-alt">Texte alternatif de l'image</label>
            <input type="text" id="ed-hero-alt" placeholder="Description de l'image pour le SEO/accessibilité"/>
          </div>
          <div class="field-row">
            <label id="lbl-word-goal">Objectif mots</label>
            <select id="ed-wordgoal" onchange="updateWordGoal(this.value)">
              <option value="0">Pas d'objectif</option>
              <option value="300">Court — 300 mots</option>
              <option value="600" selected>Moyen — 600 mots</option>
              <option value="1200">Long — 1 200 mots</option>
              <option value="2000">Article complet — 2 000 mots</option>
            </select>
          </div>
        </div>
      </div>

      <!-- AI PANEL -->
      <div class="panel-section">
        <div class="panel-label" id="lbl-ai">Intelligence artificielle</div>
        <div class="ai-panel">
          <div class="ai-header">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" viewBox="0 0 24 24"><path d="m12 2-3.5 7H3l5.5 4-2 7L12 16l5.5 4-2-7L21 9h-5.5L12 2z"/></svg>
            <span id="lbl-ai-generate">Générer avec l'IA</span>
          </div>
          <div class="ai-modes">
            <div class="ai-mode sel" id="ai-full" onclick="setAiMode('full')"><div class="ai-mode-name">Article complet</div><div class="ai-mode-sub">Intro + corps + conclusion</div></div>
            <div class="ai-mode" id="ai-intro" onclick="setAiMode('intro')"><div class="ai-mode-name">Introduction</div><div class="ai-mode-sub">Accroche seule</div></div>
            <div class="ai-mode" id="ai-outline" onclick="setAiMode('outline')"><div class="ai-mode-name">Plan</div><div class="ai-mode-sub">H2 + structure</div></div>
            <div class="ai-mode" id="ai-meta" onclick="setAiMode('meta')"><div class="ai-mode-name">SEO auto</div><div class="ai-mode-sub">Titre + méta</div></div>
          </div>
          <div id="lbl-ai-tone" style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.1em;color:#7C3AED;margin-bottom:6px">Ton</div>
          <div class="ai-tones">
            <button class="ai-tone active" data-t="expert" onclick="setTone(this)">Expert</button>
            <button class="ai-tone" data-t="simple" onclick="setTone(this)">Accessible</button>
            <button class="ai-tone" data-t="commercial" onclick="setTone(this)">Commercial</button>
            <button class="ai-tone" data-t="edu" onclick="setTone(this)">Pédagogique</button>
          </div>
          <div id="lbl-ai-keywords" style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.1em;color:#7C3AED;margin:8px 0 6px">Mots-clés</div>
          <div class="ai-kw" id="ai-kw-list">
            <span class="ai-chip" onclick="rmKw(this)">IRVE <span style="opacity:.5">×</span></span>
            <span class="ai-chip" onclick="rmKw(this)">Sparklin <span style="opacity:.5">×</span></span>
            <span class="ai-chip" onclick="rmKw(this)">recharge entreprise <span style="opacity:.5">×</span></span>
            <span class="ai-chip" id="btn-add-kw" style="background:none;border-color:#C4B5FD;color:#7C3AED;cursor:pointer" onclick="addKw()">+ Ajouter</span>
          </div>
          <div id="gen-wrap" style="display:none">
            <div class="gen-prog"><div class="gen-prog-bar" id="gen-bar" style="width:0%"></div></div>
            <div class="gen-steps-wrap" id="gen-steps"></div>
          </div>
          <button class="btn btn-ai" id="ai-btn" style="width:100%;justify-content:center;margin-top:10px" onclick="runAI()">
            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" viewBox="0 0 24 24"><path d="m12 2-3.5 7H3l5.5 4-2 7L12 16l5.5 4-2-7L21 9h-5.5L12 2z"/></svg>
            Générer
          </button>
        </div>
      </div>

      <!-- VERSIONS -->
      <div class="panel-section">
        <div class="panel-label" id="lbl-history">Historique</div>
        <div class="panel-card">
          <div id="versions-list"></div>
        </div>
      </div>

    </div><!-- end editor-panel -->
  </div><!-- end editor-wrap -->
</div>

<!-- ─── ÉVÉNEMENTS ───────────────────────────────────────────── -->
<div class="view" id="view-events">
  <div class="ph">
    <div><div class="ph-title" id="ev-ph-title">Événements</div><div class="ph-sub" id="ev-count-sub">Chargement…</div></div>
    <button class="btn btn-primary btn-sm" id="ev-new-btn" onclick="openEventForm()">
      <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
      Nouvel événement
    </button>
  </div>
  <div class="filters" id="ev-filters">
    <button class="fpill active" data-f="all" id="ev-filter-all" onclick="setEventFilter('all',this)">Tous</button>
    <button class="fpill" data-f="upcoming" id="ev-filter-upcoming" onclick="setEventFilter('upcoming',this)">À venir</button>
    <button class="fpill" data-f="past" id="ev-filter-past" onclick="setEventFilter('past',this)">Passés</button>
  </div>

  <!-- Form (create/edit) -->
  <div class="card" id="ev-form-card" style="display:none;">
    <div class="card-inner" style="display:flex;flex-direction:column;gap:12px;">
      <div style="font-weight:700;font-size:14px;" id="ev-form-title">Nouvel événement</div>
      <input type="hidden" id="ev-f-id"/>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
        <div>
          <label style="font-size:11px;font-weight:600;color:var(--text2);display:block;margin-bottom:4px;" id="lbl-ev-status">Statut</label>
          <select id="ev-f-status" style="width:100%;padding:8px 10px;border:1px solid var(--border);border-radius:var(--r2);font-family:var(--fb);font-size:13px;">
            <option value="upcoming" id="ev-opt-upcoming">À venir</option>
            <option value="past" id="ev-opt-past">Passé</option>
          </select>
        </div>
        <div>
          <label style="font-size:11px;font-weight:600;color:var(--text2);display:block;margin-bottom:4px;" id="lbl-ev-badge">Badge (ex. « Juin 2026 »)</label>
          <input id="ev-f-badge" placeholder="Juin 2026" style="width:100%;padding:8px 10px;border:1px solid var(--border);border-radius:var(--r2);font-family:var(--fb);font-size:13px;"/>
        </div>
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
        <div>
          <label style="font-size:11px;font-weight:600;color:var(--text2);display:block;margin-bottom:4px;" id="lbl-ev-title">Titre</label>
          <input id="ev-f-title" placeholder="Nom du salon / événement" style="width:100%;padding:8px 10px;border:1px solid var(--border);border-radius:var(--r2);font-family:var(--fb);font-size:13px;"/>
        </div>
        <div>
          <label style="font-size:11px;font-weight:600;color:var(--text2);display:block;margin-bottom:4px;" id="lbl-ev-icon">Icône (emoji)</label>
          <input id="ev-f-icon" placeholder="⚡" style="width:100%;padding:8px 10px;border:1px solid var(--border);border-radius:var(--r2);font-family:var(--fb);font-size:13px;"/>
        </div>
      </div>
      <div>
        <label style="font-size:11px;font-weight:600;color:var(--text2);display:block;margin-bottom:4px;" id="lbl-ev-desc">Description</label>
        <textarea id="ev-f-desc" rows="2" style="width:100%;padding:8px 10px;border:1px solid var(--border);border-radius:var(--r2);font-family:var(--fb);font-size:13px;resize:vertical;"></textarea>
      </div>
      <div>
        <label style="font-size:11px;font-weight:600;color:var(--text2);display:block;margin-bottom:4px;" id="lbl-ev-highlights">Points clés (un par ligne)</label>
        <textarea id="ev-f-highlights" rows="3" placeholder="🤝 Contacts qualifiés&#10;🔌 Démo live des bornes" style="width:100%;padding:8px 10px;border:1px solid var(--border);border-radius:var(--r2);font-family:var(--fb);font-size:13px;resize:vertical;"></textarea>
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
        <div>
          <label style="font-size:11px;font-weight:600;color:var(--text2);display:block;margin-bottom:4px;" id="lbl-ev-link">Lien (optionnel)</label>
          <input id="ev-f-link" placeholder="https://…" style="width:100%;padding:8px 10px;border:1px solid var(--border);border-radius:var(--r2);font-family:var(--fb);font-size:13px;"/>
        </div>
        <div>
          <label style="font-size:11px;font-weight:600;color:var(--text2);display:block;margin-bottom:4px;" id="lbl-ev-link-label">Libellé du lien</label>
          <input id="ev-f-link-label" placeholder="Site officiel" style="width:100%;padding:8px 10px;border:1px solid var(--border);border-radius:var(--r2);font-family:var(--fb);font-size:13px;"/>
        </div>
      </div>
      <div style="display:flex;gap:8px;justify-content:flex-end;">
        <button class="btn btn-secondary btn-sm" id="btn-ev-cancel" onclick="closeEventForm()">Annuler</button>
        <button class="btn btn-primary btn-sm" id="btn-ev-save" onclick="submitEventForm()">Enregistrer</button>
      </div>
    </div>
  </div>

  <div id="ev-list" style="display:flex;flex-direction:column;gap:12px;"></div>
</div>

<!-- ─── PRESSE ───────────────────────────────────────────────── -->
<div class="view" id="view-press">
  <div class="ph">
    <div><div class="ph-title" id="press-ph-title">Presse</div><div class="ph-sub" id="press-count-sub">Chargement…</div></div>
    <button class="btn btn-primary btn-sm" id="press-new-btn" onclick="openPressForm()">
      <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
      Ajouter un lien
    </button>
  </div>
  <p style="font-size:12px;color:var(--text3);margin-top:-8px;" id="press-helper-text">Les liens ci-dessous s'affichent dans la section « Ils parlent de nous » en bas de la page <a href="/blog/" target="_blank" style="color:var(--orange);">/blog/</a>.</p>

  <div class="card" id="press-form-card" style="display:none;">
    <div class="card-inner" style="display:flex;flex-direction:column;gap:12px;">
      <div style="font-weight:700;font-size:14px;" id="press-form-title">Nouveau lien presse</div>
      <div>
        <label style="font-size:11px;font-weight:600;color:var(--text2);display:block;margin-bottom:4px;" id="lbl-press-title">Titre de l'article</label>
        <input id="press-f-title" placeholder="Titre tel qu'affiché" style="width:100%;padding:8px 10px;border:1px solid var(--border);border-radius:var(--r2);font-family:var(--fb);font-size:13px;"/>
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
        <div>
          <label style="font-size:11px;font-weight:600;color:var(--text2);display:block;margin-bottom:4px;" id="lbl-press-source">Média</label>
          <input id="press-f-source" placeholder="Automobile Propre" style="width:100%;padding:8px 10px;border:1px solid var(--border);border-radius:var(--r2);font-family:var(--fb);font-size:13px;"/>
        </div>
        <div>
          <label style="font-size:11px;font-weight:600;color:var(--text2);display:block;margin-bottom:4px;" id="lbl-press-date">Date (optionnel)</label>
          <input id="press-f-date" placeholder="Décembre 2021" style="width:100%;padding:8px 10px;border:1px solid var(--border);border-radius:var(--r2);font-family:var(--fb);font-size:13px;"/>
        </div>
      </div>
      <div>
        <label style="font-size:11px;font-weight:600;color:var(--text2);display:block;margin-bottom:4px;" id="lbl-press-url">URL de l'article</label>
        <input id="press-f-url" placeholder="https://…" style="width:100%;padding:8px 10px;border:1px solid var(--border);border-radius:var(--r2);font-family:var(--fb);font-size:13px;"/>
      </div>
      <div>
        <label style="font-size:11px;font-weight:600;color:var(--text2);display:block;margin-bottom:4px;" id="lbl-press-image">Image (optionnel — récupérée automatiquement depuis l'article sinon)</label>
        <input id="press-f-image" placeholder="https://…jpg" style="width:100%;padding:8px 10px;border:1px solid var(--border);border-radius:var(--r2);font-family:var(--fb);font-size:13px;"/>
      </div>
      <div style="display:flex;gap:8px;justify-content:flex-end;">
        <button class="btn btn-secondary btn-sm" id="btn-press-cancel" onclick="closePressForm()">Annuler</button>
        <button class="btn btn-primary btn-sm" id="btn-press-add" onclick="submitPressForm()">Ajouter</button>
      </div>
    </div>
  </div>

  <div id="press-list" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:14px;"></div>
</div>

<!-- ─── ANALYTICS ────────────────────────────────────────────── -->
<div class="view" id="view-analytics">
  <div class="ph"><div><div class="ph-title">Analytiques <span class="sb-badge-beta" style="margin-left:8px;vertical-align:middle">Beta</span></div><div class="ph-sub">30 derniers jours — données de démonstration, en cours de connexion</div></div></div>
  <div class="metrics">
    <div class="metric"><div class="metric-row"><div class="metric-icon" style="background:var(--orange-bg)"><svg width="15" height="15" fill="none" stroke="var(--orange)" stroke-width="1.8" stroke-linecap="round" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg></div><span class="metric-trend t-up">+18 %</span></div><div class="metric-val">3 284</div><div class="metric-lbl">Vues totales</div></div>
    <div class="metric"><div class="metric-row"><div class="metric-icon" style="background:var(--blue-bg)"><svg width="15" height="15" fill="none" stroke="var(--blue)" stroke-width="1.8" stroke-linecap="round" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg></div><span class="metric-trend t-up">+7 %</span></div><div class="metric-val">1 841</div><div class="metric-lbl">Visiteurs uniques</div></div>
    <div class="metric"><div class="metric-row"><div class="metric-icon" style="background:var(--green-bg)"><svg width="15" height="15" fill="none" stroke="var(--green)" stroke-width="1.8" stroke-linecap="round" viewBox="0 0 24 24"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg></div><span class="metric-trend t-up">+3 %</span></div><div class="metric-val">4 min 12 s</div><div class="metric-lbl">Temps moyen</div></div>
    <div class="metric"><div class="metric-row"><div class="metric-icon" style="background:var(--amber-bg)"><svg width="15" height="15" fill="none" stroke="var(--amber)" stroke-width="1.8" stroke-linecap="round" viewBox="0 0 24 24"><polyline points="4 17 10 11 4 5"/><line x1="12" y1="19" x2="20" y2="19"/></svg></div><span class="metric-trend t-flat">Stable</span></div><div class="metric-val">62 %</div><div class="metric-lbl">Taux de rebond</div></div>
  </div>
  <div style="display:grid;grid-template-columns:1fr 320px;gap:20px">
    <div class="card"><div class="card-inner">
      <div style="font-size:13px;font-weight:700;color:var(--text);margin-bottom:16px">Vues par jour · 30 jours</div>
      <div class="chart-container" style="height:180px" id="analytics-chart"></div>
      <div class="chart-labels"><span>1 avr.</span><span>30 avr.</span></div>
    </div></div>
    <div class="card"><div class="card-inner">
      <div style="font-size:13px;font-weight:700;color:var(--text);margin-bottom:14px">Top articles</div>
      <div id="top-arts"></div>
    </div></div>
  </div>
</div>

<!-- ─── SETTINGS ─────────────────────────────────────────────── -->
<div class="view" id="view-settings">
  <div class="ph"><div><div class="ph-title" id="settings-ph-title">Paramètres</div><div class="ph-sub" id="settings-ph-sub">Configuration du blog Sparklin</div></div></div>
  <div class="card"><div class="card-inner">
        <div style="font-size:14px;font-weight:700;margin-bottom:16px" id="settings-lang-title">Langues</div>
        <div style="font-size:12px;color:var(--text3);margin-bottom:12px" id="settings-lang-desc">Définissez les marchés géographiques actifs pour le blog Sparklin.</div>
        <div style="display:flex;flex-direction:column;gap:8px" id="settings-lang-list">
          <div class="setting-row"><div class="setting-info"><div class="setting-label">🇫🇷 Français — sparklin.io/blog/</div><div class="setting-desc" id="li-desc-fr">Marché principal — France</div></div><label class="toggle"><input type="checkbox" checked><div class="toggle-track"></div><div class="toggle-thumb"></div></label></div>
          <div class="setting-row"><div class="setting-info"><div class="setting-label">🇬🇧 English — sparklin.io/blog/?lang=en</div><div class="setting-desc" id="li-desc-en">International — English-speaking markets</div></div><label class="toggle"><input type="checkbox" checked><div class="toggle-track"></div><div class="toggle-thumb"></div></label></div>
          <div class="setting-row"><div class="setting-info"><div class="setting-label">🇩🇪 Deutsch — sparklin.io/blog/?lang=de</div><div class="setting-desc" id="li-desc-de">Marché Allemagne · Autriche · Suisse</div></div><label class="toggle"><input type="checkbox" checked><div class="toggle-track"></div><div class="toggle-thumb"></div></label></div>
          <div class="setting-row"><div class="setting-info"><div class="setting-label">🇪🇸 Español — sparklin.io/blog/?lang=es</div><div class="setting-desc" id="li-desc-es">Marché Espagne · Amérique latine</div></div><label class="toggle"><input type="checkbox" checked><div class="toggle-track"></div><div class="toggle-thumb"></div></label></div>
          <div class="setting-row"><div class="setting-info"><div class="setting-label">🇹🇭 ภาษาไทย — sparklin.io/blog/?lang=th</div><div class="setting-desc" id="li-desc-th">Marché Thaïlande</div></div><label class="toggle"><input type="checkbox" checked><div class="toggle-track"></div><div class="toggle-thumb"></div></label></div>
          <div class="setting-row"><div class="setting-info"><div class="setting-label">🇲🇾 Melayu — sparklin.io/blog/?lang=ms</div><div class="setting-desc" id="li-desc-ms">Marché Malaisie</div></div><label class="toggle"><input type="checkbox" checked><div class="toggle-track"></div><div class="toggle-thumb"></div></label></div>
          <div class="setting-row"><div class="setting-info"><div class="setting-label">🇮🇩 Indonesia — sparklin.io/blog/?lang=id</div><div class="setting-desc" id="li-desc-id">Marché Indonésie</div></div><label class="toggle"><input type="checkbox" checked><div class="toggle-track"></div><div class="toggle-thumb"></div></label></div>
          <div class="setting-row"><div class="setting-info"><div class="setting-label">🇹🇷 Türkçe — sparklin.io/blog/?lang=tr</div><div class="setting-desc" id="li-desc-tr">Marché Turquie</div></div><label class="toggle"><input type="checkbox" checked><div class="toggle-track"></div><div class="toggle-thumb"></div></label></div>
          <div class="setting-row"><div class="setting-info"><div class="setting-label">🇻🇳 Tiếng Việt — sparklin.io/blog/?lang=vi</div><div class="setting-desc" id="li-desc-vi">Marché Vietnam</div></div><label class="toggle"><input type="checkbox" checked><div class="toggle-track"></div><div class="toggle-thumb"></div></label></div>
          <div class="setting-row"><div class="setting-info"><div class="setting-label">🇵🇭 Filipino — sparklin.io/blog/?lang=fil</div><div class="setting-desc" id="li-desc-fil">Marché Philippines</div></div><label class="toggle"><input type="checkbox" checked><div class="toggle-track"></div><div class="toggle-thumb"></div></label></div>
        </div>
      </div></div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;align-items:start">
    <div style="display:flex;flex-direction:column;gap:16px">
      <div class="card"><div class="card-inner">
        <div style="font-size:14px;font-weight:700;margin-bottom:16px" id="lbl-settings-general">Général</div>
        <div class="field-row" style="margin-bottom:12px"><label id="lbl-blog-name">Nom du blog</label><input type="text" value="Blog IRVE Sparklin"/></div>
        <div class="field-row" style="margin-bottom:12px"><label id="lbl-base-url">URL de base</label><input type="text" id="base-url-input" value=""/></div>
        <div class="field-row" style="margin-bottom:12px"><label id="lbl-default-author">Auteur par défaut</label><input type="text" value="Équipe Sparklin"/></div>
        <div class="field-row"><label id="lbl-global-meta">Méta description globale</label><textarea rows="2">Solutions de recharge IRVE connectées pour entreprises, collectivités et hôtels.</textarea></div>
      </div></div>
      <div class="card"><div class="card-inner">
        <div style="font-size:14px;font-weight:700;margin-bottom:16px" id="lbl-settings-seo">SEO & Réseaux sociaux</div>
        <div class="setting-row"><div class="setting-info"><div class="setting-label" id="lbl-sitemap">Sitemap automatique</div><div class="setting-desc" id="desc-sitemap">Régénère le sitemap.xml à chaque publication</div></div><label class="toggle"><input type="checkbox" checked><div class="toggle-track"></div><div class="toggle-thumb"></div></label></div>
        <div class="setting-row"><div class="setting-info"><div class="setting-label">Open Graph images</div><div class="setting-desc" id="desc-og">Génère une image OG par article</div></div><label class="toggle"><input type="checkbox" checked><div class="toggle-track"></div><div class="toggle-thumb"></div></label></div>
        <div class="setting-row"><div class="setting-info"><div class="setting-label" id="lbl-linkedin">Partage LinkedIn automatique</div><div class="setting-desc" id="desc-linkedin">Publie un extrait à la publication</div></div><label class="toggle"><input type="checkbox"><div class="toggle-track"></div><div class="toggle-thumb"></div></label></div>
      </div></div>
    </div>
    <div style="display:flex;flex-direction:column;gap:16px">
      <div class="card"><div class="card-inner">
        <div style="font-size:14px;font-weight:700;margin-bottom:16px" id="lbl-settings-editor">Éditeur</div>
        <div class="setting-row"><div class="setting-info"><div class="setting-label" id="lbl-autosave">Sauvegarde automatique</div><div class="setting-desc" id="desc-autosave">Toutes les 30 secondes</div></div><label class="toggle"><input type="checkbox" checked><div class="toggle-track"></div><div class="toggle-thumb"></div></label></div>
        <div class="setting-row"><div class="setting-info"><div class="setting-label" id="lbl-live-preview">Aperçu temps réel</div><div class="setting-desc" id="desc-live-preview">Prévisualisation OG synchronisée</div></div><label class="toggle"><input type="checkbox" checked><div class="toggle-track"></div><div class="toggle-thumb"></div></label></div>
        <div class="setting-row"><div class="setting-info"><div class="setting-label" id="lbl-default-focus">Mode focus par défaut</div><div class="setting-desc" id="desc-default-focus">Masque la barre latérale en édition</div></div><label class="toggle"><input type="checkbox"><div class="toggle-track"></div><div class="toggle-thumb"></div></label></div>
        <div class="setting-row"><div class="setting-info"><div class="setting-label" id="lbl-word-count">Compte de mots</div><div class="setting-desc" id="desc-word-count">Affiche les statistiques de lecture</div></div><label class="toggle"><input type="checkbox" checked><div class="toggle-track"></div><div class="toggle-thumb"></div></label></div>
      </div></div>
      <div class="card"><div class="card-inner">
        <div style="font-size:14px;font-weight:700;margin-bottom:16px" id="lbl-settings-integrations">Intégrations</div>
        <div class="setting-row"><div class="setting-info"><div class="setting-label">Google Analytics</div><div class="setting-desc" id="ga-status" style="color:var(--green)">Connecté · UA-XXXXXX</div></div><button class="btn btn-secondary btn-sm" id="btn-ga-configure">Configurer</button></div>
        <div class="setting-row"><div class="setting-info"><div class="setting-label">Netlify Forms</div><div class="setting-desc" style="color:var(--green)">Actif · 3 formulaires</div></div><button class="btn btn-secondary btn-sm" id="btn-netlify-manage">Gérer</button></div>
        <div class="setting-row"><div class="setting-info"><div class="setting-label">API IA (Anthropic)</div><div class="setting-desc" id="desc-ai-api" style="color:var(--text3)">Non configurée — ajoutez votre clé</div></div><button class="btn btn-primary btn-sm" id="btn-ai-connect">Connecter</button></div>
      </div></div>
      <div class="card"><div class="card-inner">
        <div style="font-size:14px;font-weight:700;margin-bottom:4px" id="lbl-danger-zone">Danger zone</div>
        <div style="font-size:12px;color:var(--text3);margin-bottom:14px" id="lbl-danger-sub">Ces actions sont irréversibles</div>
        <div style="display:flex;flex-direction:column;gap:8px">
          <button class="btn btn-danger btn-sm" id="btn-delete-drafts" style="justify-content:flex-start">Supprimer tous les brouillons</button>
          <button class="btn btn-danger btn-sm" id="btn-reset-analytics" style="justify-content:flex-start">Réinitialiser les analytiques</button>
        </div>
      </div></div>
    </div>
  </div>
</div>

</main>
</div></div>

<!-- ══ TOAST CONTAINER ════════════════════════════════════════ -->
<div class="toast" id="toast-container"></div>

<!-- ══ LINK MODAL ═════════════════════════════════════════════ -->
<div class="modal-bg" id="link-modal">
  <div class="modal">
    <div class="modal-title" id="lbl-link-modal-title">Insérer un lien</div>
    <div class="modal-sub" id="lbl-link-modal-sub">Entrez l'URL de destination</div>
    <div class="field-row"><label id="lbl-link-text">Texte du lien</label><input type="text" id="link-text" placeholder="Texte affiché" style="margin-bottom:8px"/></div>
    <div class="field-row"><label id="lbl-link-url">URL</label><input type="url" id="link-url" placeholder="https://…"/></div>
    <div style="display:flex;gap:8px;justify-content:flex-end;margin-top:16px">
      <button class="btn btn-secondary" id="btn-link-cancel" onclick="closeLinkModal()">Annuler</button>
      <button class="btn btn-primary" id="btn-link-insert" onclick="confirmLink()">Insérer</button>
    </div>
  </div>
</div>

<!-- ══ IMAGE PICKER MODAL ═════════════════════════════════════ -->
<div class="modal-bg" id="image-picker-modal">
  <div class="modal" style="max-width:720px">
    <div class="modal-title" id="lbl-imgpick-title">Choisir une image</div>
    <div class="modal-sub" id="lbl-imgpick-sub">Images déjà disponibles dans la base Sparklin (assets/images)</div>
    <input type="text" id="imgpick-search" placeholder="Rechercher…" oninput="filterImagePicker(this.value)" style="width:100%;padding:9px 11px;border:1.5px solid var(--border);border-radius:var(--r2);font-family:var(--fb);font-size:13px;margin-bottom:14px"/>
    <div id="imgpick-status" style="font-size:12px;color:var(--text3);margin-bottom:10px"></div>
    <div id="imgpick-grid" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(120px,1fr));gap:10px;max-height:420px;overflow-y:auto;padding-right:4px"></div>
    <div style="display:flex;gap:8px;justify-content:flex-end;margin-top:16px">
      <button class="btn btn-secondary" id="btn-imgpick-cancel" onclick="closeImagePicker()">Annuler</button>
    </div>
  </div>
</div>

<!-- ══ ARTICLE PREVIEW MODAL ══════════════════════════════════ -->
<div class="modal-bg" id="article-preview-modal">
  <div class="modal" id="article-preview-box" style="max-width:1040px;width:94vw;height:92vh;padding:0;overflow:hidden;display:flex;flex-direction:column">
    <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;padding:12px 18px;border-bottom:1px solid var(--border);flex-shrink:0">
      <div class="modal-title" id="lbl-preview-title" style="margin:0">Aperçu de l'article</div>
      <div class="pv-seg" id="pv-seg">
        <button type="button" class="on" data-pv="desktop" onclick="setPreviewDevice('desktop')">Ordinateur</button>
        <button type="button" data-pv="tablet" onclick="setPreviewDevice('tablet')">Tablette</button>
        <button type="button" data-pv="mobile" onclick="setPreviewDevice('mobile')">Mobile</button>
      </div>
      <button class="btn btn-ghost btn-sm" id="btn-preview-close" onclick="closeArticlePreview()">✕</button>
    </div>
    <div id="pv-stage" style="flex:1;min-height:0;background:var(--bg2);display:flex;justify-content:center;overflow:auto;padding:0">
      <iframe id="article-preview-frame" style="width:100%;height:100%;border:0;background:#fff;transition:width .2s" title="Aperçu de l'article"></iframe>
    </div>
  </div>
</div>

<script>
/* ═══════════════════════════════════════════════════════════
   DATA
═══════════════════════════════════════════════════════════ */
var ARTICLES=[];
var articlesLoaded=false;
function fmtDateFr(iso){
  if(!iso)return '—';
  var d=new Date(iso);
  if(isNaN(d.getTime()))return '—';
  return d.toLocaleDateString(uiLocale(),{day:'numeric',month:'short',year:'numeric'});
}
function postToArticleRow(p){
  var words=(p.body_html||'').replace(/<[^>]*>/g,' ').trim().split(/\s+/).filter(Boolean).length;
  return {
    id:p.id,lang:'fr',title:p.title,slug:p.slug,cat:p.category||'Actualité',
    status:p.status,date:fmtDateFr(p.published_at||p.created_at),
    views:p.views||0,readTime:p.read_time||(words?Math.max(1,Math.ceil(words/200))+' min':'—'),
    words:words,raw:p
  };
}
var CAT={technique:{label:'Technique',color:'#1D4ED8',bg:'#EFF6FF'},reglementation:{label:'Réglementation',color:'#7C3AED',bg:'#F5F3FF'},finance:{label:'Finance',color:'#15803D',bg:'#F0FDF4'},produit:{label:'Produit',color:'#E8563A',bg:'#FFF7F5'},cas:{label:'Cas client',color:'#B45309',bg:'#FFFBEB'},news:{label:'Actualité',color:'#0891B2',bg:'#ECFEFF'}};
var WEEK=[180,240,195,320,290,410,380];
var MONTH=[60,80,45,120,90,140,100,160,130,180,200,160,190,220,180,250,210,240,280,260,300,280,310,290,330,300,350,380,410,380];
var currentFilter='all';
var currentSort='date';
var selectedIds=new Set();
var aiMode='full';
var aiTone='expert';
var aiRunning=false;
var wordGoal=600;
var versions=[];
var autosaveTimer;
var currentEditId=null;
var pubTab='now';
var savedRange=null;

/* ═══════════════════════════════════════════════════════════
   NAVIGATION
═══════════════════════════════════════════════════════════ */
function showView(v){
  document.querySelectorAll('.view').forEach(el=>el.classList.remove('active'));
  document.querySelectorAll('.sb-item').forEach(el=>el.classList.remove('active'));
  document.getElementById('view-'+v).classList.add('active');
  var nav=document.getElementById('nav-'+v);
  if(nav)nav.classList.add('active');
  if(v==='dashboard'){renderDash();}
  if(v==='articles'){renderArts(currentFilter);}
  if(v==='analytics'){renderAnalytics();}
  if(v==='events'){loadEvents();}
  if(v==='press'){loadPress();}
  if(v==='settings'){checkAiStatus();}
  window.scrollTo(0,0);
}
function openEditor(id){
  if(id){
    var a=ARTICLES.find(x=>x.id===id);
    if(a){
      var p=a.raw||{};
      document.getElementById('ed-title').value=a.title;
      document.getElementById('ed-slug').value=a.slug;
      document.getElementById('pub-slug-preview').textContent=a.slug;
      document.getElementById('ed-cat').value=a.cat;
      document.getElementById('ed-excerpt').value=p.excerpt||'';
      document.getElementById('ed-meta').value=p.meta_desc||'';
      document.getElementById('ed-focus-kw').value=p.keywords||'';
      document.getElementById('ed-hero').value=p.hero_image||'';
      document.getElementById('ed-hero-alt').value=p.hero_image_alt||'';
      onHeroInput();
      document.getElementById('rte-editor').innerHTML=p.body_html||'';
      document.getElementById('pub-status').className='status '+(a.status==='published'?'s-published':a.status==='scheduled'?'s-scheduled':'s-draft');
      document.getElementById('pub-status').textContent=a.status==='published'?'Publié':a.status==='scheduled'?'Planifié':'Brouillon';
      currentEditId=id;
    }
  } else {
    document.getElementById('ed-title').value='';
    document.getElementById('ed-slug').value='';
    document.getElementById('rte-editor').innerHTML='';
    document.getElementById('ed-excerpt').value='';
    document.getElementById('ed-meta').value='';
    document.getElementById('ed-focus-kw').value='';
    document.getElementById('ed-hero').value='';
    document.getElementById('ed-hero-alt').value='';
    onHeroInput();
    document.getElementById('ed-cat').value='Actualité';
    document.getElementById('pub-slug-preview').textContent='…';
    document.getElementById('pub-status').className='status s-draft';
    document.getElementById('pub-status').textContent='Brouillon';
    currentEditId=null;
  }
  seoDirty={excerpt:!!document.getElementById('ed-excerpt').value.trim(),meta:!!document.getElementById('ed-meta').value.trim(),kw:!!document.getElementById('ed-focus-kw').value.trim()};
  versions=[];renderVersions();
  updateSeo();updateWords();updateWordGoal(wordGoal);
  document.getElementById('og-title').textContent=document.getElementById('ed-title').value||'Titre de votre article';
  document.getElementById('og-desc').textContent=document.getElementById('ed-meta').value||'La méta description apparaîtra ici…';
  showView('editor');
  setTimeout(()=>document.getElementById('ed-title').focus(),100);
}

/* ═══════════════════════════════════════════════════════════
   DASHBOARD
═══════════════════════════════════════════════════════════ */
function renderDash(){
  var today=new Date();
  document.getElementById('dash-date').textContent='Mise à jour : '+today.toLocaleDateString(uiLocale(),{weekday:'long',day:'numeric',month:'long'});
  
  // Mini table
  var tbody=document.getElementById('dash-tbody');
  tbody.innerHTML=ARTICLES.slice(0,5).map((a,i)=>`
    <tr class="art-row" onclick="openEditor(${a.id})">
      <td><input type="checkbox" class="art-check" onclick="e=>e.stopPropagation()"/></td>
      <td><div class="art-title-cell" data-tx>${a.title}</div><div class="art-slug">/blog/${a.slug}</div></td>
      <td><span class="status s-${a.status}">${statusLabel(a.status)}</span></td>
      <td><div class="art-actions"><button class="btn btn-ghost btn-icon btn-sm link-icon-btn" onclick="event.stopPropagation();openEditor(${a.id})" title="Modifier"><svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4L18.5 2.5z"/></svg></button></div></td>
    </tr>`).join('');

  // Activity
  var en=currentUiLang==='en';
  var acts=[
    {ico:'✓',color:CAT.technique.bg,tcolor:CAT.technique.color,text:en?'<strong>EVSE load balancing</strong> published — 1,240 views':'<strong>Load balancing IRVE</strong> publié — 1 240 vues',time:en?'2h':'2h'},
    {ico:'✎',color:'var(--bg2)',tcolor:'var(--text3)',text:en?'Draft <strong>Regulation 2025</strong> updated':'Brouillon <strong>Réglementation 2025</strong> mis à jour',time:en?'Yesterday':'Hier'},
    {ico:'⏰',color:CAT.finance.bg,tcolor:CAT.finance.color,text:en?'<strong>URSSAF Guide 2025</strong> scheduled for 1 May':'<strong>Guide URSSAF 2025</strong> planifié pour le 1er mai',time:en?'2d':'2j'},
    {ico:'👁',color:CAT.reglementation.bg,tcolor:CAT.reglementation.color,text:en?'<strong>LOM 2025</strong> reaches 800 views this month':'<strong>LOM 2025</strong> atteint 800 vues ce mois',time:en?'3d':'3j'},
  ];
  document.getElementById('dash-activity').innerHTML=acts.map(a=>`
    <div class="act-item">
      <div class="act-ico" style="background:${a.color};color:${a.tcolor};font-size:12px">${a.ico}</div>
      <div class="act-text">${a.text}</div>
      <div class="act-time">${a.time}</div>
    </div>`).join('');
}

/* ═══════════════════════════════════════════════════════════
   ARTICLES LIST
═══════════════════════════════════════════════════════════ */
function statusLabel(s){return{published:'Publié',draft:'Brouillon',scheduled:'Planifié',review:'Révision'}[s]||s;}
function catPill(c){if(!c)return'';var d=CAT[c]||{label:c,color:'#7C5B45',bg:'#F5F0EA'};return`<span class="cat-pill" style="background:${d.bg};color:${d.color}">${d.label}</span>`;}

function renderArts(filter){
  var list=filter==='all'?ARTICLES:ARTICLES.filter(a=>a.status===filter);
  if(currentSort==='views') list=[...list].sort((a,b)=>b.views-a.views);
  document.getElementById('art-count-sub').textContent=list.length+' article'+(list.length>1?'s':'');
  document.getElementById('fc-all').textContent='('+ARTICLES.length+')';
  document.getElementById('fc-published').textContent='('+ARTICLES.filter(a=>a.status==='published').length+')';
  document.getElementById('fc-draft').textContent='('+ARTICLES.filter(a=>a.status==='draft').length+')';
  document.getElementById('fc-scheduled').textContent='('+ARTICLES.filter(a=>a.status==='scheduled').length+')';
  var tbody=document.getElementById('art-tbody');
  if(!list.length){tbody.innerHTML='<tr><td colspan="7" style="text-align:center;padding:40px 20px;color:var(--text3);font-size:13px">Aucun article dans cette catégorie</td></tr>';return;}
  tbody.innerHTML=list.map((a,i)=>`
    <tr class="art-row" onclick="openEditor(${a.id})" data-id="${a.id}">
      <td><input type="checkbox" class="art-check" onclick="e=>{e.stopPropagation();toggleSel(${a.id},e.target.checked)}" ${selectedIds.has(a.id)?'checked':''}/></td>
      <td>
        <div class="art-title-cell" data-tx>${a.title}</div>
        <div class="art-slug">/blog/${a.slug}/${a.words?' · '+a.words+' mots':''}</div>
      </td>
      <td>${catPill(a.cat)}</td>
      <td><span class="status s-${a.status}">${statusLabel(a.status)}</span></td>
      <td style="font-size:11px;font-family:var(--fm);color:var(--text3)">${a.date}</td>
      <td style="font-size:12px;font-family:var(--fm);color:var(--text2);text-align:right">${a.views?a.views.toLocaleString(uiLocale()):'—'}</td>
      <td>
        <div class="art-actions">
          <button class="btn btn-ghost btn-icon btn-sm link-icon-btn" title="Modifier" onclick="event.stopPropagation();openEditor(${a.id})"><svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4L18.5 2.5z"/></svg></button>
          <button class="btn btn-ghost btn-icon btn-sm link-icon-btn" title="Dupliquer" onclick="event.stopPropagation();duplicateArt(${a.id})" style="color:var(--blue)"><svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" viewBox="0 0 24 24"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg></button>
          <button class="btn btn-ghost btn-icon btn-sm link-icon-btn" title="Supprimer" onclick="event.stopPropagation();deleteArt(${a.id})" style="color:var(--red)"><svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg></button>
        </div>
      </td>
    </tr>`).join('');
}

function setFilter(f,btn){
  currentFilter=f;
  document.querySelectorAll('.fpill').forEach(p=>p.classList.remove('active'));
  btn.classList.add('active');
  selectedIds.clear();updateBatchBtn();
  renderArts(f);
}
function sortBy(k){currentSort=k;renderArts(currentFilter);}

function toggleSel(id,checked){
  if(checked)selectedIds.add(id);else selectedIds.delete(id);
  updateBatchBtn();
}
function toggleAll(cb){
  var list=currentFilter==='all'?ARTICLES:ARTICLES.filter(a=>a.status===currentFilter);
  list.forEach(a=>{if(cb.checked)selectedIds.add(a.id);else selectedIds.delete(a.id);});
  updateBatchBtn();renderArts(currentFilter);
}
function updateBatchBtn(){
  var btn=document.getElementById('batch-btn');
  var n=selectedIds.size;
  btn.style.display=n?'inline-flex':'none';
  document.getElementById('batch-count').textContent=n;
}
async function batchAction(){
  if(!selectedIds.size)return;
  if(!confirm('Supprimer les '+selectedIds.size+' articles sélectionnés ?'))return;
  var ids=[...selectedIds];
  for(var i=0;i<ids.length;i++){ await window.adminPostsCall('DELETE',null,ids[i]); }
  selectedIds.clear();updateBatchBtn();
  await loadArticles();
  toast('Articles supprimés','red');
}
async function duplicateArt(id){
  var a=ARTICLES.find(x=>x.id===id);if(!a)return;
  var p=a.raw||{};
  var res=await window.adminPostsCall('POST',{
    title:'Copie de '+a.title,slug:a.slug+'-copie-'+Date.now(),category:a.cat,status:'draft',
    excerpt:p.excerpt,meta_title:p.meta_title,meta_desc:p.meta_desc,keywords:p.keywords,
    hero_image:p.hero_image,hero_image_alt:p.hero_image_alt,body_html:p.body_html,read_time:p.read_time,
  });
  if(!res)return;
  await loadArticles();
  toast('Article dupliqué en brouillon','green');
}
async function deleteArt(id){
  var a=ARTICLES.find(x=>x.id===id);if(!a)return;
  if(!confirm('Supprimer "'+a.title.substring(0,50)+'…" ?'))return;
  var res=await window.adminPostsCall('DELETE',null,id);
  if(!res)return;
  await loadArticles();
  toast('Article supprimé','red');
}
function updateMetrics(){
  document.getElementById('m-pub').textContent=ARTICLES.filter(a=>a.status==='published').length;
  document.getElementById('m-draft').textContent=ARTICLES.filter(a=>a.status==='draft').length;
  document.getElementById('m-sched').textContent=ARTICLES.filter(a=>a.status==='scheduled').length;
  document.getElementById('sb-count').textContent=ARTICLES.length;
}

/* ═══════════════════════════════════════════════════════════
   EDITOR
═══════════════════════════════════════════════════════════ */
function fmt(cmd,val){var ed=document.getElementById('rte-editor');if(document.activeElement!==ed)ed.focus();document.execCommand(cmd,false,val||null);onEditorInput();}
var RTE_BLOCK_TAGS={H1:1,H2:1,H3:1,H4:1,P:1,BLOCKQUOTE:1,LI:1,PRE:1,DIV:1};
function rteSelInEditor(){
  var ed=document.getElementById('rte-editor');var sel=window.getSelection();
  return sel&&sel.rangeCount&&ed.contains(sel.anchorNode);
}
function rteEnsureFocus(){
  var ed=document.getElementById('rte-editor');
  if(rteSelInEditor())return;
  ed.focus();
  if(rteLastRange){var sel=window.getSelection();sel.removeAllRanges();sel.addRange(rteLastRange);}
  else{var r=document.createRange();r.selectNodeContents(ed);r.collapse(false);var s2=window.getSelection();s2.removeAllRanges();s2.addRange(r);}
}
var rteLastRange=null;
function rteClosest(tagNames){
  var sel=window.getSelection();if(!sel.rangeCount)return null;
  var n=sel.anchorNode;var ed=document.getElementById('rte-editor');
  while(n&&n!==ed){if(n.nodeType===1&&tagNames.indexOf(n.nodeName)>-1)return n;n=n.parentNode;}
  return null;
}
function rteBlock(tag){
  rteEnsureFocus();
  var cur=rteClosest(['H1','H2','H3','H4','BLOCKQUOTE','P','PRE']);
  var want=tag.toUpperCase();
  // re-cliquer sur le style actif revient au paragraphe
  if(cur&&cur.nodeName===want&&want!=='P')tag='p';
  document.execCommand('formatBlock',false,'<'+tag+'>');
}
function wrapCode(){
  rteEnsureFocus();
  var inCode=rteClosest(['CODE']);
  if(inCode){var t=document.createTextNode(inCode.textContent);inCode.parentNode.replaceChild(t,inCode);return;}
  var sel=window.getSelection();
  if(!sel.rangeCount||sel.isCollapsed){toast('Sélectionnez du texte à mettre en code','amber');return;}
  var range=sel.getRangeAt(0);
  var code=document.createElement('code');
  code.appendChild(range.extractContents());
  range.insertNode(code);
  sel.removeAllRanges();var r=document.createRange();r.selectNodeContents(code);sel.addRange(r);
}
function rteClean(){
  rteEnsureFocus();
  document.execCommand('removeFormat',false,null);
  document.execCommand('unlink',false,null);
}
function rteRun(cmd,val){
  var ed=document.getElementById('rte-editor');
  switch(cmd){
    case 'block':rteBlock(val);break;
    case 'code':wrapCode();break;
    case 'hr':rteEnsureFocus();insertHR();break;
    case 'link':rteEnsureFocus();insertLink();return;
    case 'unlink':rteEnsureFocus();document.execCommand('unlink',false,null);break;
    case 'image':rteEnsureFocus();document.getElementById('rte-img-input').click();return;
    case 'clean':rteClean();break;
    default:rteEnsureFocus();document.execCommand(cmd,false,null);
  }
  onEditorInput();rteUpdateToolbar();
}
function rteUpdateToolbar(){
  var tb=document.getElementById('rte-toolbar');if(!tb)return;
  var on=rteSelInEditor();
  var q=function(c){try{return on&&document.queryCommandState(c);}catch(e){return false;}};
  var set=function(id,v){var b=document.getElementById(id);if(b)b.classList.toggle('on',!!v);};
  set('rte-bold',q('bold'));set('rte-italic',q('italic'));set('rte-underline',q('underline'));set('rte-strike',q('strikeThrough'));
  set('rte-ul',q('insertUnorderedList'));set('rte-ol',q('insertOrderedList'));
  set('rte-code',on&&rteClosest(['CODE']));
  set('rte-link',on&&rteClosest(['A']));
  var blk=on?rteClosest(['H1','H2','H3','H4','BLOCKQUOTE','PRE','P']):null;
  set('rte-h2',blk&&blk.nodeName==='H2');set('rte-h3',blk&&blk.nodeName==='H3');
  set('rte-quote',blk&&blk.nodeName==='BLOCKQUOTE');
  set('rte-p',blk&&blk.nodeName==='P');
}
(function initRte(){
  var tb=document.getElementById('rte-toolbar');
  // mousedown + preventDefault : le clic sur un bouton ne retire pas la sélection du texte
  tb.addEventListener('mousedown',function(e){if(e.target.closest('.rte-btn'))e.preventDefault();});
  tb.addEventListener('click',function(e){
    var b=e.target.closest('.rte-btn');if(!b||!b.dataset.cmd)return;
    e.preventDefault();rteRun(b.dataset.cmd,b.dataset.val);
  });
  document.addEventListener('selectionchange',function(){
    if(rteSelInEditor()){var sel=window.getSelection();rteLastRange=sel.getRangeAt(0).cloneRange();}
    rteUpdateToolbar();
  });
  try{document.execCommand('defaultParagraphSeparator',false,'p');document.execCommand('styleWithCSS',false,false);}catch(e){}
})();
function handleShortcuts(e){
  if(e.ctrlKey||e.metaKey){
    var k=e.key.toLowerCase();
    if(k==='b'){e.preventDefault();rteRun('bold');}
    else if(k==='i'){e.preventDefault();rteRun('italic');}
    else if(k==='u'){e.preventDefault();rteRun('underline');}
    else if(k==='k'){e.preventDefault();rteRun('link');}
    else if(k==='s'){e.preventDefault();saveDraft();}
    else if(e.altKey&&k==='2'){e.preventDefault();rteRun('block','h2');}
    else if(e.altKey&&k==='3'){e.preventDefault();rteRun('block','h3');}
  }
}
function insertHR(){
  document.execCommand('insertHTML',false,'<hr/><p><br></p>');
}

/* ═══ COLLAGE D'UN ARTICLE : nettoyage + champs SEO automatiques ═══ */
var seoDirty={excerpt:false,meta:false,kw:false};
(function(){
  var map={'ed-excerpt':'excerpt','ed-meta':'meta','ed-focus-kw':'kw'};
  Object.keys(map).forEach(function(id){
    var el=document.getElementById(id);
    if(el)el.addEventListener('input',function(ev){if(ev.isTrusted)seoDirty[map[id]]=!!el.value.trim();});
  });
})();
function skEsc(v){return String(v==null?'':v).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');}
function sanitizePastedHtml(html){
  var doc=new DOMParser().parseFromString(html,'text/html');
  var BLOCK={P:1,H1:1,H2:1,H3:1,H4:1,H5:1,H6:1,UL:1,OL:1,LI:1,BLOCKQUOTE:1,PRE:1,TABLE:1,HR:1,FIGURE:1,DIV:1,SECTION:1,ARTICLE:1};
  function hasBlock(n){return !!n.querySelector&&!!n.querySelector('p,h1,h2,h3,h4,h5,h6,ul,ol,blockquote,pre,table,hr,figure');}
  function inner(n){var o='';n.childNodes.forEach(function(c){o+=walk(c);});return o;}
  function walk(n){
    if(n.nodeType===3)return skEsc(n.nodeValue.replace(/\s+/g,' '));
    if(n.nodeType!==1)return '';
    var t=n.nodeName,st=(n.getAttribute('style')||'').toLowerCase(),c;
    if(/^(SCRIPT|STYLE|META|LINK|HEAD|TITLE|NOSCRIPT|IFRAME|OBJECT|BUTTON|INPUT|SELECT|FORM|SVG)$/.test(t))return '';
    c=inner(n);
    if(/^H[1-6]$/.test(t))c=c.replace(/<\/?(strong|em)>/g,'').replace(/<br>/g,' ');
    switch(t){
      case 'H1':return c.trim()?'<h1>'+c.trim()+'</h1>':'';
      case 'H2':return c.trim()?'<h2>'+c.trim()+'</h2>':'';
      case 'H3':case 'H4':case 'H5':case 'H6':return c.trim()?'<h3>'+c.trim()+'</h3>':'';
      case 'P':return c.replace(/<br>/g,'').trim()?'<p>'+c.trim()+'</p>':'';
      case 'UL':case 'OL':return c.trim()?'<'+t.toLowerCase()+'>'+c+'</'+t.toLowerCase()+'>':'';
      case 'LI':return '<li>'+c.replace(/^\s*<p>([\s\S]*?)<\/p>\s*$/,'$1').trim()+'</li>';
      case 'BLOCKQUOTE':return c.trim()?'<blockquote>'+c.replace(/<\/?p>/g,' ').trim()+'</blockquote>':'';
      case 'PRE':return '<pre>'+skEsc(n.textContent)+'</pre>';
      case 'HR':return '<hr/>';
      case 'BR':return '<br>';
      case 'B':case 'STRONG':
        if(/font-weight:\s*(normal|400)/.test(st))return c;
        return c.trim()?'<strong>'+c+'</strong>':c;
      case 'I':case 'EM':return c.trim()?'<em>'+c+'</em>':c;
      case 'U':return c;
      case 'CODE':return c.trim()?'<code>'+c+'</code>':c;
      case 'A':var h=n.getAttribute('href')||'';
        if(!/^(https?:|mailto:|tel:|\/|#)/i.test(h)||!c.trim())return c;
        return '<a href="'+skEsc(h)+'">'+c+'</a>';
      case 'IMG':var src=n.getAttribute('src')||'';
        if(!/^(https?:|\/|data:image\/)/i.test(src))return '';
        return '<img src="'+skEsc(src)+'" alt="'+skEsc(n.getAttribute('alt')||'')+'"/>';
      case 'TABLE':case 'THEAD':case 'TBODY':case 'TR':case 'TH':case 'TD':
        return '<'+t.toLowerCase()+'>'+c+'</'+t.toLowerCase()+'>';
      case 'SPAN':case 'FONT':
        if(/font-weight:\s*(700|bold|[6-9]00)/.test(st)&&c.trim())c='<strong>'+c+'</strong>';
        if(/font-style:\s*italic/.test(st)&&c.trim())c='<em>'+c+'</em>';
        return c;
      case 'DIV':case 'SECTION':case 'ARTICLE':case 'FIGURE':case 'MAIN':
        if(hasBlock(n))return c;
        return c.replace(/<br>/g,'').trim()?'<p>'+c.trim()+'</p>':'';
      default:return c;
    }
  }
  var out=inner(doc.body);
  // texte "nu" laissé entre deux blocs → paragraphe
  out=out.replace(/(<\/(?:p|h[1-3]|ul|ol|blockquote|pre|table|hr)>|<hr\/>)\s*([^<\s][^<]*)(?=<(?:p|h[1-3]|ul|ol|blockquote|pre|table|hr))/g,function(m,a,b){return a+'<p>'+b.trim()+'</p>';});
  if(!/<(p|h[1-3]|ul|ol|blockquote|pre|table)\b/.test(out)&&out.trim())out='<p>'+out.trim()+'</p>';
  return out.replace(/<p>\s*(?:<br>)*\s*<\/p>/g,'').replace(/\s{2,}/g,' ');
}
function markdownToHtml(txt){
  var inl=function(v){
    return skEsc(v).replace(/\*\*([^*]+)\*\*/g,'<strong>$1</strong>').replace(/(^|[^*])\*([^*\s][^*]*)\*(?!\*)/g,'$1<em>$2</em>')
      .replace(/`([^`]+)`/g,'<code>$1</code>').replace(/\[([^\]]+)\]\((https?:[^)\s]+|\/[^)\s]*)\)/g,'<a href="$2">$1</a>');
  };
  var lines=txt.replace(/\r\n?/g,'\n').split('\n'),out=[],para=[],list=null;
  var flushP=function(){if(para.length){out.push('<p>'+para.map(inl).join('<br>')+'</p>');para=[];}};
  var flushL=function(){if(list){out.push('<'+list.t+'>'+list.i.map(function(x){return '<li>'+inl(x)+'</li>';}).join('')+'</'+list.t+'>');list=null;}};
  lines.forEach(function(raw){
    var l=raw.trim(),m;
    if(!l){flushP();flushL();return;}
    if((m=l.match(/^(#{1,6})\s+(.+?)\s*#*$/))){flushP();flushL();var lv=m[1].length;out.push('<h'+(lv===1?1:lv===2?2:3)+'>'+inl(m[2])+'</h'+(lv===1?1:lv===2?2:3)+'>');return;}
    if(/^(-{3,}|\*{3,}|_{3,})$/.test(l)){flushP();flushL();out.push('<hr/>');return;}
    if((m=l.match(/^>\s?(.*)$/))){flushP();flushL();out.push('<blockquote>'+inl(m[1])+'</blockquote>');return;}
    if((m=l.match(/^[-*•–]\s+(.+)$/))){flushP();if(!list||list.t!=='ul'){flushL();list={t:'ul',i:[]};}list.i.push(m[1]);return;}
    if((m=l.match(/^\d+[.)]\s+(.+)$/))){flushP();if(!list||list.t!=='ol'){flushL();list={t:'ol',i:[]};}list.i.push(m[1]);return;}
    flushL();para.push(l);
  });
  flushP();flushL();
  return out.join('');
}
function plainToHtml(txt){
  var t=txt.replace(/\r\n?/g,'\n').trim();
  var md=/^(#{1,6}\s|[-*•]\s|\d+[.)]\s|>\s)/m.test(t)||/\*\*[^*]+\*\*/.test(t);
  if(md)return markdownToHtml(t);
  var blocks=t.split(/\n{2,}/);
  // pas de ligne vide : chaque ligne est un paragraphe
  if(blocks.length===1&&t.indexOf('\n')>-1)blocks=t.split('\n');
  return blocks.map(function(b){b=b.trim();return b?'<p>'+skEsc(b).replace(/\n/g,'<br>')+'</p>':'';}).join('');
}
function textFromHtml(html){var d=document.createElement('div');d.innerHTML=html;return (d.innerText||d.textContent||'');}

function onEditorPaste(e){
  var cd=e.clipboardData||window.clipboardData;if(!cd)return;
  var html=cd.getData('text/html'),txt=cd.getData('text/plain')||'';
  if(!html&&!txt)return;
  // image collée seule
  if(!html&&!txt&&cd.files&&cd.files.length)return;
  e.preventDefault();
  var clean;
  if(html&&/<(p|h[1-6]|ul|ol|li|blockquote|div|table|br|strong|b|em|i|a)\b/i.test(html))clean=sanitizePastedHtml(html);
  else clean=plainToHtml(txt);
  if(!clean||!clean.trim()){document.execCommand('insertText',false,txt);return;}
  var big=txt.replace(/\s+/g,' ').trim().length>=500;
  var ed=document.getElementById('rte-editor');
  var wasEmpty=!(ed.innerText||'').trim();
  // un titre H1 en tête d'un article complet = titre de l'article (pas répété dans le corps)
  if(big){
    var m=clean.match(/^\s*<h1>([\s\S]*?)<\/h1>/);
    var titleEl=document.getElementById('ed-title');
    if(m){
      var h1txt=textFromHtml(m[1]).trim();
      if(!titleEl.value.trim()){titleEl.value=h1txt;onTitle(h1txt);clean=clean.slice(m[0].length);}
      else if(titleEl.value.trim().toLowerCase()===h1txt.toLowerCase())clean=clean.slice(m[0].length);
    }
  }
  clean=clean.replace(/<h1>/g,'<h2>').replace(/<\/h1>/g,'</h2>');
  document.execCommand('insertHTML',false,clean);
  onEditorInput();
  if(big){
    toast('Article collé et nettoyé — génération de l\'extrait, de la méta description et du mot-clé…','green');
    autoFillSeo({});
  }
}

var STOP_FR=('le la les un une des de du d l au aux et ou mais donc or ni car ce cet cette ces se sa son ses leur leurs notre nos votre vos mon ma mes ton ta tes il elle ils elles on nous vous je tu qui que quoi dont où pour par sur sous dans avec sans chez entre vers selon comme plus moins très aussi encore déjà tout tous toute toutes est sont être avoir a ont fait faire peut peuvent doit doivent sera seront été en y ne pas non si the of and to in for with on at by from that this is are be as it or an your you our their can will not more also'.split(' '));
function skSentences(t){return (t.replace(/\s+/g,' ').match(/[^.!?…]+[.!?…]+(?=\s|$)|[^.!?…]+$/g)||[]).map(function(x){return x.trim();}).filter(Boolean);}
function skClip(t,max){
  t=t.replace(/\s+/g,' ').trim();if(t.length<=max)return t;
  var c=t.slice(0,max-1),i=c.lastIndexOf(' ');
  return (i>max*0.6?c.slice(0,i):c).replace(/[\s,;:.\-–]+$/,'')+'…';
}
function skFirstParas(){
  var ed=document.getElementById('rte-editor'),arr=[];
  ed.querySelectorAll('p').forEach(function(p){var t=(p.innerText||'').replace(/\s+/g,' ').trim();if(t.length>=50&&!p.closest('blockquote,li,table'))arr.push(t);});
  return arr;
}
function skGuessKeyword(){
  var ed=document.getElementById('rte-editor');
  var title=document.getElementById('ed-title').value||'';
  var heads=[].map.call(ed.querySelectorAll('h2,h3'),function(h){return h.innerText;}).join(' . ');
  var body=ed.innerText||'';
  var tok=function(t){return (t.toLowerCase().replace(/[’']/g,' ').match(/[a-zà-öø-ÿ0-9][a-zà-öø-ÿ0-9-]+/g)||[]);};
  var score={};
  var add=function(text,w){
    text.split(/[.!?;:\n,()–—|]+/).forEach(function(seg){
      var ws=tok(seg);
      for(var n=2;n<=3;n++)for(var i=0;i+n<=ws.length;i++){
        var g=ws.slice(i,i+n);
        if(STOP_FR.indexOf(g[0])>-1||STOP_FR.indexOf(g[n-1])>-1)continue;
        if(g.some(function(x){return x.length<2;}))continue;
        var k=g.join(' ');score[k]=(score[k]||0)+w;
      }
    });
  };
  add(body,1);add(heads,3);add(title,4);
  var best=null,bs=0;
  Object.keys(score).forEach(function(k){
    var n=k.split(' ').length,c=score[k];
    var occ=(body.toLowerCase().split(k).length-1);
    if(occ<2&&c<4)return;
    var v=c*(n===2?1.3:1);
    if(v>bs){bs=v;best=k;}
  });
  if(best)return best;
  var uni={};tok(title+' '+heads+' '+body).forEach(function(w){if(w.length>4&&STOP_FR.indexOf(w)<0)uni[w]=(uni[w]||0)+1;});
  var u=Object.keys(uni).sort(function(a,b){return uni[b]-uni[a];})[0];
  return u||'';
}
function skHeuristicSeo(){
  var paras=skFirstParas();
  var all=paras.join(' ');
  var sents=skSentences(all);
  var excerpt='',meta='';
  var acc='';
  for(var i=0;i<sents.length;i++){
    if((acc+' '+sents[i]).trim().length>210&&acc)break;
    acc=(acc+' '+sents[i]).trim();
    if(acc.length>=130)break;
  }
  excerpt=skClip(acc||all,210);
  var m='',j=0;
  while(j<sents.length&&(m+' '+sents[j]).trim().length<=158){m=(m+' '+sents[j]).trim();j++;}
  // trop court (<120) : on complète avec le début de la phrase suivante, coupé proprement
  if(m.length<120&&j<sents.length)m=skClip((m+' '+sents[j]).trim(),158);
  meta=skClip(m||all,158);
  return {excerpt:excerpt,metaDescription:meta,focusKeyword:skGuessKeyword()};
}
async function skAiSeo(){
  try{
    var ses=await window.__sbAdmin.auth.getSession();
    var tok=ses&&ses.data&&ses.data.session&&ses.data.session.access_token;if(!tok)return null;
    var ctrl=new AbortController();var to=setTimeout(function(){ctrl.abort();},45000);
    var r=await fetch('/.netlify/functions/admin-seo-fields',{method:'POST',signal:ctrl.signal,headers:{'Content-Type':'application/json',Authorization:'Bearer '+tok},
      body:JSON.stringify({title:document.getElementById('ed-title').value,text:(document.getElementById('rte-editor').innerText||'')})});
    clearTimeout(to);
    if(!r.ok)return null;return await r.json();
  }catch(e){return null;}
}
var seoBusy=false;
async function autoFillSeo(opts){
  opts=opts||{};
  var words=(document.getElementById('rte-editor').innerText||'').trim().split(/\s+/).filter(Boolean).length;
  if(words<25){toast('Écrivez ou collez d\'abord le texte de l\'article','amber');return;}
  if(seoBusy)return;seoBusy=true;
  var btn=document.getElementById('btn-seo-auto');if(btn){btn.disabled=true;btn.textContent='⏳ Génération…';}
  var force=!!opts.force;
  var elx=document.getElementById('ed-excerpt'),elm=document.getElementById('ed-meta'),elk=document.getElementById('ed-focus-kw');
  var can={excerpt:force||!seoDirty.excerpt||!elx.value.trim(),meta:force||!seoDirty.meta||!elm.value.trim(),kw:force||!seoDirty.kw||!elk.value.trim()};
  var apply=function(r){
    if(can.excerpt&&r.excerpt){elx.value=r.excerpt;}
    if(can.meta&&r.metaDescription){elm.value=r.metaDescription;onMeta(r.metaDescription);}
    if(can.kw&&r.focusKeyword){elk.value=r.focusKeyword;}
    updateSeo();scheduleAutosave();
  };
  try{
    var h=skHeuristicSeo();apply(h);
    var ai=await skAiSeo();
    if(ai&&(ai.excerpt||ai.metaDescription)){
      // ne pas écraser ce que l'utilisateur a retouché pendant l'appel
      ['excerpt','meta','kw'].forEach(function(k){var el={excerpt:elx,meta:elm,kw:elk}[k];if(!force&&seoDirty[k]&&el.value.trim())can[k]=false;});
      apply(ai);
      var tEl=document.getElementById('ed-title');
      if(ai.title&&!tEl.value.trim()){tEl.value=ai.title;onTitle(ai.title);}
      toast('Extrait, méta description et mot-clé générés','green');
    }else{
      toast('Champs SEO générés (mode simplifié — IA indisponible)','amber');
    }
  }finally{
    seoBusy=false;if(btn){btn.disabled=false;btn.textContent='✨ Générer auto';}
  }
}
function insertLink(){
  savedRange=null;
  var sel=window.getSelection();
  if(sel&&sel.rangeCount>0) savedRange=sel.getRangeAt(0).cloneRange();
  var selText=sel?sel.toString():'';
  document.getElementById('link-text').value=selText;
  document.getElementById('link-url').value='https://';
  document.getElementById('link-modal').classList.add('open');
  setTimeout(()=>document.getElementById('link-url').focus(),100);
}
function closeLinkModal(){document.getElementById('link-modal').classList.remove('open');}
function confirmLink(){
  var url=document.getElementById('link-url').value;
  var txt=document.getElementById('link-text').value;
  if(!url){closeLinkModal();return;}
  var ed=document.getElementById('rte-editor');
  ed.focus();
  if(savedRange){
    var sel=window.getSelection();
    sel.removeAllRanges();sel.addRange(savedRange);
  }
  var esc=function(v){return String(v).replace(/&/g,'&amp;').replace(/"/g,'&quot;').replace(/</g,'&lt;');};
  if(!/^(https?:|mailto:|tel:|\/|#)/i.test(url))url='https://'+url;
  document.execCommand('insertHTML',false,'<a href="'+esc(url)+'">'+esc(txt||url)+'</a>');
  closeLinkModal();
}

/* ── IMAGE PICKER (base d'images Sparklin) ──
   Liste assets/images/manifest.json, genere par scripts/build-static.sh a
   chaque build (cf. section "generation du manifeste d'images"). Permet de
   choisir l'image de couverture d'un article sans taper une URL a la main. */
var IMAGE_MANIFEST = null;
function onHeroInput(){
  var val = (document.getElementById('ed-hero')||{}).value || '';
  var prev = document.getElementById('ed-hero-preview');
  if(!prev) return;
  if(val.trim()){
    prev.src = val.trim();
    prev.style.display = 'block';
  } else {
    prev.style.display = 'none';
    prev.removeAttribute('src');
  }
}
function openImagePicker(){
  document.getElementById('image-picker-modal').classList.add('open');
  document.getElementById('imgpick-search').value = '';
  if(IMAGE_MANIFEST){
    renderImagePickerGrid(IMAGE_MANIFEST);
  } else {
    var s = UI_STRINGS[currentUiLang] || UI_STRINGS.fr;
    document.getElementById('imgpick-status').textContent = s.imgpickLoading;
    document.getElementById('imgpick-grid').innerHTML = '';
    fetch('/assets/images/manifest.json').then(r=>{
      if(!r.ok) throw new Error('manifest not found');
      return r.json();
    }).then(list=>{
      IMAGE_MANIFEST = list;
      document.getElementById('imgpick-status').textContent = '';
      renderImagePickerGrid(IMAGE_MANIFEST);
    }).catch(()=>{
      var s2 = UI_STRINGS[currentUiLang] || UI_STRINGS.fr;
      document.getElementById('imgpick-status').textContent = s2.imgpickError;
      document.getElementById('imgpick-grid').innerHTML = '';
    });
  }
  setTimeout(()=>document.getElementById('imgpick-search').focus(),100);
}
function closeImagePicker(){
  document.getElementById('image-picker-modal').classList.remove('open');
}

/* ── Aperçu de l'article (rendu client, l'admin ne tourne pas sur PHP) ── */
/* Traduction anglaise de l'article en cours (interface EN) : celle déjà en base si le texte
   n'a pas changé depuis, sinon traduction à la volée (brouillons, modifications non publiées). */
async function getEnglishArticle(src){
  var raw=(ARTICLES.find(x=>x.id===currentEditId)||{}).raw||null;
  var unchanged=raw&&raw.title===src.title&&(raw.body_html||'')===src.body;
  if(unchanged){
    var rows=await window.sbSelect('post_translations','select=*&lang=eq.en&post_id=eq.'+currentEditId);
    var t=rows&&rows[0];
    if(t&&t.body_html)return {title:t.title||src.title,excerpt:t.excerpt||'',body:t.body_html,heroAlt:t.hero_image_alt||'',category:t.category||''};
  }
  toast('Translating to English…','blue');
  var chunks=[],cur='';
  src.body.split(/(?<=<\/(?:p|h2|h3|ul|ol|table|blockquote|div|figure)>)/).forEach(part=>{
    if(cur&&(cur+part).length>3500){chunks.push(cur);cur='';}
    cur+=part;
  });
  if(cur)chunks.push(cur);
  var head=await window.adminCall('admin-translate','POST',{texts:[src.title,src.excerpt||'',src.heroAlt||'',src.category||'']});
  if(!head)return null;
  var body=[];
  for(var i=0;i<chunks.length;i+=4){
    var r=await window.adminCall('admin-translate','POST',{texts:chunks.slice(i,i+4),html:true});
    if(!r)return null;
    body=body.concat(r.translations);
  }
  return {title:head.translations[0],excerpt:head.translations[1],heroAlt:head.translations[2],category:head.translations[3],body:body.join('')};
}

async function openArticlePreview(){
  var title=document.getElementById('ed-title').value.trim()||'(Sans titre)';
  var hero=document.getElementById('ed-hero').value.trim();
  var heroAlt=document.getElementById('ed-hero-alt').value.trim()||title;
  var category=document.getElementById('ed-cat').options[document.getElementById('ed-cat').selectedIndex]?.text||'';
  var excerpt=document.getElementById('ed-excerpt').value.trim();
  var body=document.getElementById('rte-editor').innerHTML;
  var en=currentUiLang==='en';
  if(en){
    var tr=await getEnglishArticle({title:title,excerpt:excerpt,body:body,heroAlt:document.getElementById('ed-hero-alt').value.trim(),category:document.getElementById('ed-cat').value});
    if(tr){title=tr.title||title;excerpt=tr.excerpt||'';body=tr.body;heroAlt=tr.heroAlt||title;category=tr.category||category;}
  }
  var T=en?(s=>skAdminI18n.t(s)):(s=>s);
  var heroUrl=hero;
  var now=new Date();
  var dateLabel=now.toLocaleDateString(en?'en-GB':'fr-FR',{day:'numeric',month:'long',year:'numeric'});
  var words=(document.getElementById('rte-editor').innerText||'').trim().split(/\s+/).filter(Boolean).length;
  var mins=Math.max(1,Math.ceil(words/200));
  var slug=document.getElementById('ed-slug').value.trim();
  var metaT=document.getElementById('ed-title').value.trim();
  var metaD=document.getElementById('ed-meta').value.trim();
  var origin=location.origin;
  var attr=function(v){return String(v).replace(/&/g,'&amp;').replace(/"/g,'&quot;').replace(/</g,'&lt;');};
  var txt=function(v){return String(v).replace(/&/g,'&amp;').replace(/</g,'&lt;');};

  var heroBlock=heroUrl?`<div style="height:340px;background:#1a1a2e;display:flex;align-items:flex-end;padding:0;position:relative;overflow:hidden;">
    <img src="${attr(heroUrl)}" alt="${attr(heroAlt)}" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:.55;"/>
    <div style="position:absolute;inset:0;background:linear-gradient(180deg,rgba(26,26,46,.2) 0%,rgba(26,26,46,.85) 100%);"></div>
  </div>`:'';
  var snippet=(metaT||metaD)?`<div style="margin:0 0 28px;padding:14px 16px;border:1px solid #e5e7eb;border-radius:10px;background:#fafafa;font-family:Arial,sans-serif;">
      <div style="font-size:11px;color:#6b7280;margin-bottom:4px">${T('Aperçu Google')} · sparklin.io › blog › ${txt(slug||'…')}</div>
      <div style="font-size:18px;color:#1a0dab;line-height:1.3">${txt(metaT||title)}</div>
      <div style="font-size:13px;color:#4d5156;line-height:1.5;margin-top:3px">${txt(metaD||excerpt)}</div>
    </div>`:'';

  var doc=`<!DOCTYPE html><html lang="${en?'en':'fr'}"><head><meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1"/>
    <base href="${origin}/" target="_blank"/>
    <link rel="stylesheet" href="${origin}/assets/css/style.css"/>
    <style>
      html,body{margin:0;background:#fff}body,main{padding-top:0!important;margin-top:0!important}
      .sk-nav,.sk-footer,.cookie-banner,#cookie-banner,.sk-skip{display:none!important}
      .reveal,[data-reveal],.fade-up,.animate-on-scroll{opacity:1!important;transform:none!important}
      .blog-body img{max-width:100%;height:auto;border-radius:10px;display:block;margin:24px 0}
      .blog-body table{width:100%;border-collapse:collapse;margin:0 0 22px;font-size:15px}
      .blog-body th,.blog-body td{border:1px solid #e5e7eb;padding:8px 10px;text-align:left}
      .blog-body blockquote{border-left:3px solid var(--orange,#ff6a1f);margin:24px 0;padding:4px 0 4px 18px;color:var(--text-mid,#555)}
      .blog-body pre{background:#1a1a2e;color:#e2e8f0;padding:14px 16px;border-radius:10px;overflow-x:auto;font-size:13px}
      .blog-body code{font-size:.9em;background:#f3f4f6;padding:1px 5px;border-radius:4px}.blog-body pre code{background:none;padding:0}
      .blog-body hr{border:none;border-top:1px solid #e5e7eb;margin:36px 0}
      .pv-flag{background:#FFF3E0;color:#B45309;font-size:12px;font-weight:700;padding:6px 12px;border-radius:6px;display:inline-block;margin-bottom:16px}
    </style>
    </head><body>
    <main>
    ${heroBlock}
    <article style="padding:44px clamp(20px,5vw,80px) 60px;">
      <div class="sk-wrap sk-wrap--narrow blog-body">
        <div class="pv-flag">${T('APERÇU — non publié')}${en?' · English translation':''} · ${words.toLocaleString(en?'en-GB':'fr-FR')} ${en?'words':'mots'} · ${mins} min</div>
        ${snippet}
        ${category?`<div style="font-size:12px;font-weight:600;color:var(--text-light);letter-spacing:.08em;text-transform:uppercase;margin-bottom:16px;">${txt(category)}</div>`:''}
        <h1 style="font-family:var(--font-display);font-size:clamp(1.8rem,3vw,2.6rem);font-weight:800;color:var(--dark);line-height:1.2;margin-bottom:20px;">${txt(title)}</h1>
        <div class="blog-byline"><div class="blog-byline-avatar">S</div><span>${T('Par')} <strong>${T('Équipe Sparklin')}</strong></span><span class="blog-byline-dot"></span><span>${dateLabel}</span></div>
        ${excerpt?`<div style="margin-bottom:32px;">${txt(excerpt)}</div>`:''}
        ${body}
      </div>
    </article>
    </main>
    <script>document.addEventListener('click',function(e){var a=e.target.closest('a');if(a)e.preventDefault();});<\/script>
    </body></html>`;

  var frame=document.getElementById('article-preview-frame');
  frame.srcdoc=doc;
  document.getElementById('article-preview-modal').classList.add('open');
  setPreviewDevice(window.__pvDevice||'desktop');
}
function setPreviewDevice(d){
  window.__pvDevice=d;
  var w={desktop:'100%',tablet:'768px',mobile:'390px'}[d]||'100%';
  var f=document.getElementById('article-preview-frame');f.style.width=w;f.style.boxShadow=d==='desktop'?'none':'0 0 0 1px var(--border),0 8px 30px rgba(0,0,0,.12)';
  document.querySelectorAll('#pv-seg button').forEach(function(b){b.classList.toggle('on',b.dataset.pv===d);});
}
function closeArticlePreview(){
  document.getElementById('article-preview-modal').classList.remove('open');
}
function filterImagePicker(query){
  if(!IMAGE_MANIFEST) return;
  var q = query.trim().toLowerCase();
  var list = q ? IMAGE_MANIFEST.filter(f=>f.name.toLowerCase().includes(q)) : IMAGE_MANIFEST;
  renderImagePickerGrid(list);
}
function renderImagePickerGrid(list){
  var grid = document.getElementById('imgpick-grid');
  var s = UI_STRINGS[currentUiLang] || UI_STRINGS.fr;
  if(!list.length){
    grid.innerHTML = `<div class="imgpick-empty">${s.imgpickEmpty}</div>`;
    return;
  }
  grid.innerHTML = list.map(f=>`
    <button type="button" class="imgpick-item" onclick="selectImagePickerImage('${f.path.replace(/'/g,"\\'")}')">
      <img class="imgpick-thumb" src="${f.path}" alt="" loading="lazy"/>
      <div class="imgpick-name">${f.name}</div>
    </button>`).join('');
}
function selectImagePickerImage(path){
  var input = document.getElementById('ed-hero');
  if(input){
    input.value = path;
    onHeroInput();
  }
  closeImagePicker();
}

function insertImage(input){
  var f=input.files[0];if(!f)return;
  var r=new FileReader();
  r.onload=e=>{document.execCommand('insertImage',false,e.target.result);};
  r.readAsDataURL(f);input.value='';
}
function onTitle(v){
  var slug=v.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g,'').replace(/[^a-z0-9\s-]/g,'').replace(/\s+/g,'-').replace(/-+/g,'-').slice(0,80);
  document.getElementById('ed-slug').value=slug;
  document.getElementById('pub-slug-preview').textContent=slug||'…';
  document.getElementById('og-title').textContent=v||'Titre de votre article';
  updateSeo();scheduleAutosave();
}
function onSlug(v){
  document.getElementById('pub-slug-preview').textContent=v||'…';
}
function onMeta(v){
  var n=v.length;
  var hint=document.getElementById('meta-hint');
  hint.textContent=n+' / 160';
  hint.className='char-hint'+(n>=120&&n<=160?' ch-ok':n>160?' ch-warn':'');
  document.getElementById('og-desc').textContent=v||'La méta description apparaîtra ici…';
  updateSeo();scheduleAutosave();
}
function onEditorInput(){updateWords();updateSeo();scheduleAutosave();}

function updateWords(){
  var body=document.getElementById('rte-editor').innerText||'';
  var words=body.trim().split(/\s+/).filter(w=>w.length>0).length;
  var mins=Math.max(1,Math.ceil(words/200));
  document.getElementById('rte-words').textContent=words.toLocaleString(uiLocale())+' mot'+(words>1?'s':'')+' · '+mins+' min';
  // Reading level (rough)
  var level=words<100?'Début':words<400?'Court':words<800?'Moyen':words<1500?'Long':'Complet';
  document.getElementById('rte-level').textContent=level;
  // Goal
  updateWordGoal(wordGoal,words);
}
function updateWordGoal(goal,current){
  wordGoal=parseInt(goal)||0;
  var words=current!=null?current:(() => {
    var t=document.getElementById('rte-editor').innerText||'';
    return t.trim().split(/\s+/).filter(w=>w.length>0).length;
  })();
  if(!wordGoal){document.getElementById('word-goal-bar').style.width='0%';document.getElementById('rte-goal-text').textContent='';return;}
  var pct=Math.min(100,Math.round(words/wordGoal*100));
  var bar=document.getElementById('word-goal-bar');
  bar.style.width=pct+'%';
  bar.style.background=pct>=100?'var(--green)':pct>60?'var(--orange)':'var(--border2)';
  document.getElementById('rte-goal-text').textContent='Objectif '+pct+'%';
}

/* ── SEO ── */
function updateSeo(){
  var title=document.getElementById('ed-title').value||'';
  var meta=document.getElementById('ed-meta').value||'';
  var slug=document.getElementById('ed-slug').value||'';
  var kw=document.getElementById('ed-focus-kw').value.toLowerCase()||'';
  var body=(document.getElementById('rte-editor').innerText||'');
  var words=body.trim().split(/\s+/).filter(w=>w.length>0).length;

  var checks=[
    {ok:title.length>=50&&title.length<=70,label:'Titre 50–70 caractères ('+title.length+')'},
    {ok:meta.length>=120&&meta.length<=160,label:'Méta 120–160 caractères ('+meta.length+')'},
    {ok:slug.length>3,label:'Slug défini'},
    {ok:words>=500,label:'Contenu ≥ 500 mots ('+words+')'},
    {ok:kw&&title.toLowerCase().includes(kw),label:'Mot-clé dans le titre'},
    {ok:kw&&body.toLowerCase().includes(kw),label:'Mot-clé dans le corps'},
  ];
  var score=Math.round(checks.filter(c=>c.ok).length/checks.length*100);
  var circ=document.getElementById('seo-circle');
  var circumference=125.6;
  circ.style.strokeDashoffset=circumference-(circumference*score/100);
  circ.style.stroke=score>=80?'var(--green)':score>=50?'var(--orange)':'var(--red)';
  document.getElementById('seo-score-val').textContent=score;
  document.getElementById('seo-label').textContent=score>=80?'Excellent':score>=50?'Moyen':'À améliorer';

  var icons={true:'<svg width="12" height="12" fill="none" stroke="var(--green)" stroke-width="2.2" stroke-linecap="round" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>',false:'<svg width="12" height="12" fill="none" stroke="var(--text3)" stroke-width="1.8" stroke-linecap="round" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>'};
  document.getElementById('seo-checks').innerHTML=checks.map(c=>`
    <div class="seo-item ${c.ok?'seo-ok':'seo-fail'}">${icons[c.ok]}<span>${c.label}</span></div>`).join('');
}

/* ── AUTOSAVE ── */
function scheduleAutosave(){
  clearTimeout(autosaveTimer);
  var el=document.getElementById('editor-save-text');
  var s=UI_STRINGS[currentUiLang]||UI_STRINGS.fr;
  if(el)el.textContent=(currentUiLang==='en'?'Editing…':'Modification…');
  autosaveTimer=setTimeout(()=>{
    saveVersion();
    if(el)el.textContent=s.savedLabel;
  },2000);
}
function saveVersion(){
  var body=document.getElementById('rte-editor').innerHTML;
  var words=(document.getElementById('rte-editor').innerText||'').trim().split(/\s+/).filter(w=>w.length>0).length;
  if(!words&&!versions.length)return;
  var now=new Date();
  versions.unshift({time:now.toLocaleTimeString(uiLocale(),{hour:'2-digit',minute:'2-digit'}),words:words,html:body});
  if(versions.length>5)versions.pop();
  renderVersions();
}
function renderVersions(){
  var el=document.getElementById('versions-list');
  if(!versions.length){el.innerHTML='<div style="font-size:12px;color:var(--text3);text-align:center;padding:8px">Aucune version sauvegardée</div>';return;}
  el.innerHTML=versions.map((v,i)=>`
    <div class="version-item">
      <div><div class="ver-time">${v.time}</div><div class="ver-words">${v.words} mots</div></div>
      <button class="ver-restore" onclick="restoreVersion(${i})">Restaurer</button>
    </div>`).join('');
}
function restoreVersion(i){
  document.getElementById('rte-editor').innerHTML=versions[i].html;
  updateWords();updateSeo();
  toast('Version restaurée','green');
}
function copySlug(){
  var slug=document.getElementById('ed-slug').value;
  navigator.clipboard.writeText((window.SK_SITE_URL||window.location.origin)+'/blog/'+slug).then(()=>toast('URL copiée','green'));
}

/* ── PUBLISH ── */
function setPubTab(t,btn){
  pubTab=t;
  document.querySelectorAll('.pub-tab').forEach(el=>el.classList.remove('active'));
  if(btn)btn.classList.add('active');
  var sdt=document.getElementById('schedule-dt');
  sdt.classList.toggle('show',t==='sched');
  var mainBtn=document.getElementById('pub-main-btn');
  mainBtn.textContent=t==='sched'?'Planifier':t==='draft'?'Sauver':'Publier';
  mainBtn.onclick=t==='sched'?schedulePub:t==='draft'?saveDraft:publishNow;
}
function collectPostPayload(){
  return {
    title:document.getElementById('ed-title').value.trim(),
    slug:document.getElementById('ed-slug').value.trim(),
    category:document.getElementById('ed-cat').value,
    excerpt:document.getElementById('ed-excerpt').value,
    meta_desc:document.getElementById('ed-meta').value,
    keywords:document.getElementById('ed-focus-kw').value,
    hero_image:document.getElementById('ed-hero').value,
    hero_image_alt:document.getElementById('ed-hero-alt').value,
    body_html:document.getElementById('rte-editor').innerHTML,
    languages:getArtLangs(),
  };
}
async function savePost(status,publishedAt){
  var payload=collectPostPayload();
  if(!payload.title){toast('Titre requis','red');return null;}
  payload.status=status;
  if(publishedAt!==undefined)payload.published_at=publishedAt;
  var res;
  if(currentEditId){
    payload.id=currentEditId;
    res=await window.adminPostsCall('PATCH',payload);
  } else {
    res=await window.adminPostsCall('POST',payload);
    if(res&&res.post)currentEditId=res.post.id;
  }
  return res;
}
async function publishNow(){
  var res=await savePost('published',new Date().toISOString());
  if(!res)return;
  document.getElementById('pub-status').className='status s-published';
  document.getElementById('pub-status').textContent='Publié';
  await loadArticles();
  toast('Article publié — en ligne sur sparklin.io dans 1 à 2 min','green');
}
async function saveDraft(){
  var res=await savePost('draft');
  if(!res)return;
  document.getElementById('pub-status').className='status s-draft';
  document.getElementById('pub-status').textContent='Brouillon';
  saveVersion();
  await loadArticles();
  toast('Brouillon sauvegardé','green');
}
async function schedulePub(){
  var dt=document.getElementById('schedule-dt').value;
  if(!dt){toast('Choisissez une date de publication','amber');return;}
  var d=new Date(dt);
  var res=await savePost('scheduled',d.toISOString());
  if(!res)return;
  document.getElementById('pub-status').className='status s-scheduled';
  document.getElementById('pub-status').textContent='Planifié';
  await loadArticles();
  toast('Planifié pour le '+d.toLocaleDateString(uiLocale(),{day:'2-digit',month:'long'}),'green');
}
function onScheduleChange(v){
  if(v){var d=new Date(v);document.getElementById('pub-main-btn').textContent='Planifier';}
}

/* ── IMAGE DROP ── */
function handleDrop(e){
  e.preventDefault();
  document.getElementById('img-drop-zone').classList.remove('over');
  var f=e.dataTransfer.files[0];if(!f)return;
  handleFile(f);
}
function handleCover(input){handleFile(input.files[0]);}
function handleFile(f){
  if(!f||!f.type.startsWith('image/')){toast('Fichier image requis','red');return;}
  var r=new FileReader();
  r.onload=e=>{
    document.getElementById('img-drop-content').innerHTML=`<img src="${e.target.result}" style="width:100%;height:80px;object-fit:cover;border-radius:6px;display:block"/>
    <button style="margin-top:6px;font-size:11px;color:var(--red);background:none;border:none;cursor:pointer;font-family:var(--fb)" onclick="removeImg()">Supprimer l'image</button>`;
  };
  r.readAsDataURL(f);
}
function removeImg(){
  document.getElementById('img-drop-content').innerHTML=`<div class="img-drop-icon" style="display:flex;justify-content:center"><svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg></div><p>Cliquer ou glisser une image</p><small>JPG, PNG, WebP · Max 5 MB</small>`;
}

/* ── FOCUS MODE ── */
var focusMode=false;
function toggleFocusMode(){
  focusMode=!focusMode;
  document.body.classList.toggle('focus-mode',focusMode);
  if(focusMode)toast('Mode focus activé — Appuyez Échap pour quitter','green');
}
document.addEventListener('keydown',e=>{if(e.key==='Escape'&&focusMode){focusMode=false;document.body.classList.remove('focus-mode');}});

/* ── AI ── */
async function checkAiStatus(){
  var desc=document.getElementById('desc-ai-api');
  var btn=document.getElementById('btn-ai-connect');
  if(!desc||!btn)return;
  var result=await window.adminCall('admin-ai-ping','POST',{});
  if(result && result.configured){
    desc.textContent='Configurée — prête à générer du contenu';
    desc.style.color='var(--green)';
    btn.style.display='none';
  }else{
    desc.textContent='Non configurée — définissez ANTHROPIC_API_KEY dans les variables Netlify';
    desc.style.color='var(--text3)';
    btn.style.display='none';
  }
}
var GEN_STEPS=['Analyse du titre et des mots-clés…','Structuration du plan éditorial…','Rédaction du contenu principal…','Optimisation SEO et lisibilité…','Relecture et finalisation…'];

function setAiMode(m){
  aiMode=m;
  ['full','intro','outline','meta'].forEach(k=>document.getElementById('ai-'+k).classList.toggle('sel',k===m));
}
function setTone(btn){
  aiTone=btn.dataset.t;
  document.querySelectorAll('.ai-tone').forEach(b=>b.classList.remove('active'));
  btn.classList.add('active');
}
function rmKw(el){el.remove();}
function addKw(){
  var kw=prompt('Nouveau mot-clé :');
  if(!kw)return;
  var list=document.getElementById('ai-kw-list');
  var chip=document.createElement('span');
  chip.className='ai-chip';chip.onclick=()=>chip.remove();
  chip.innerHTML=kw+' <span style="opacity:.5">×</span>';
  list.insertBefore(chip,list.lastElementChild);
}

async function runAI(){
  if(aiRunning)return;
  var title=document.getElementById('ed-title').value;
  if(!title.trim()){toast('Ajoutez un titre pour générer','amber');return;}
  aiRunning=true;
  var btn=document.getElementById('ai-btn');
  btn.disabled=true;
  btn.innerHTML='<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" viewBox="0 0 24 24" style="animation:spin 1s linear infinite"><path d="M21 12a9 9 0 1 1-6.219-8.56"/></svg> Génération…';
  var wrap=document.getElementById('gen-wrap');
  var stepsEl=document.getElementById('gen-steps');
  wrap.style.display='block';
  stepsEl.innerHTML=GEN_STEPS.map((s,i)=>`<div class="gen-step" id="gs${i}">${s}</div>`).join('');
  var bar=document.getElementById('gen-bar');

  var stepIdx=-1;
  var stepTimer=setInterval(()=>{
    document.querySelectorAll('.gen-step').forEach(el=>el.classList.remove('on'));
    stepIdx=(stepIdx+1)%GEN_STEPS.length;
    var cur=document.getElementById('gs'+stepIdx);if(cur)cur.classList.add('on');
    bar.style.width=Math.min(90,20+stepIdx*15)+'%';
  },3500);

  var keywords=Array.from(document.querySelectorAll('#ai-kw-list .ai-chip')).filter(el=>el.id!=='btn-add-kw').map(el=>el.textContent.replace('×','').trim());
  var wordGoal=document.getElementById('ed-wordgoal').value;
  var jobId=(window.crypto&&crypto.randomUUID)?crypto.randomUUID():(Date.now()+'-'+Math.random().toString(16).slice(2));

  try{
    // admin-ai-generate tourne en arrière-plan (jusqu'à 15 min côté Netlify) :
    // cet appel démarre juste le job et revient immédiatement, le vrai
    // résultat est récupéré par sondage ci-dessous.
    await window.adminCall('admin-ai-generate','POST',{
      jobId:jobId, mode:aiMode, tone:aiTone, title:title, keywords:keywords, wordGoal:wordGoal, lang:'fr'
    });

    var result=null, errMsg=null, waited=0, interval=2500, maxWait=180000;
    while(waited<maxWait){
      await new Promise(r=>setTimeout(r,interval));
      waited+=interval;
      var status=await window.adminCall('admin-ai-generate-status?jobId='+encodeURIComponent(jobId),'GET',null);
      if(status && status.status==='done'){ result=status.result; break; }
      if(status && status.status==='error'){ errMsg=status.error||'Erreur pendant la génération'; break; }
      // sinon status 'pending' (ou appel raté) : on continue de sonder
    }

    clearInterval(stepTimer);
    GEN_STEPS.forEach((_,i)=>{var el=document.getElementById('gs'+i);if(el){el.classList.remove('on');el.classList.add('done');}});
    bar.style.width='100%';

    if(result){
      if(result.title && aiMode!=='meta') document.getElementById('ed-title').value=result.title;
      if(result.excerpt) document.getElementById('ed-excerpt').value=result.excerpt;
      if(result.metaDescription){ document.getElementById('ed-meta').value=result.metaDescription; onMeta(result.metaDescription); }
      if(result.focusKeyword) document.getElementById('ed-focus-kw').value=result.focusKeyword;
      if(result.bodyHtml && aiMode!=='meta') document.getElementById('rte-editor').innerHTML=result.bodyHtml;
      if(result.heroImage){ document.getElementById('ed-hero').value=result.heroImage; onHeroInput(); }
      if(result.heroAlt) document.getElementById('ed-hero-alt').value=result.heroAlt;
      if(Array.isArray(result.tags) && result.tags.length) document.getElementById('ed-tags').value=result.tags.join(', ');
      updateWords();updateSeo();saveVersion();
      toast('Contenu généré avec succès !','green');
    }else if(errMsg){
      toast(errMsg,'red');
    }else{
      toast('La génération prend plus de temps que prévu — réessayez dans une minute','amber');
    }
  }catch(e){
    clearInterval(stepTimer);
    toast('Erreur inattendue pendant la génération','red');
  }finally{
    setTimeout(()=>{
      wrap.style.display='none';
      bar.style.width='0%';
      GEN_STEPS.forEach((_,i)=>{var el=document.getElementById('gs'+i);if(el){el.classList.remove('on','done');}});
      aiRunning=false;btn.disabled=false;
      btn.innerHTML='<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" viewBox="0 0 24 24"><path d="m12 2-3.5 7H3l5.5 4-2 7L12 16l5.5 4-2-7L21 9h-5.5L12 2z"/></svg> Regénérer';
    },300);
  }
}

/* ═══════════════════════════════════════════════════════════
   ANALYTICS
═══════════════════════════════════════════════════════════ */
function renderAnalytics(){
  renderChart('analytics-chart',MONTH,30);
  var sorted=[...ARTICLES].filter(a=>a.views>0).sort((a,b)=>b.views-a.views);
  var max=sorted[0]?.views||1;
  document.getElementById('top-arts').innerHTML=sorted.map((a,i)=>`
    <div class="top-art">
      <div class="top-art-rank">${i+1}</div>
      <div class="top-art-info">
        <div class="top-art-title" data-tx>${a.title}</div>
        <div class="top-art-bar-wrap"><div class="top-art-bar" style="width:${Math.round(a.views/max*100)}%"></div></div>
      </div>
      <div class="top-art-views">${a.views.toLocaleString(uiLocale())}</div>
    </div>`).join('');
}

function renderChart(id,data,n){
  var el=document.getElementById(id);if(!el)return;
  var max=Math.max(...data);
  el.innerHTML='<div class="chart-bars">'+data.map((v,i)=>{
    var pct=Math.round(v/max*95)+5;
    var isLast=i===data.length-1;
    var opacity=isLast?1:0.4+(i/data.length)*0.4;
    return`<div class="chart-bar" style="height:${pct}%;background:var(--orange);opacity:${opacity};border-radius:3px 3px 0 0" title="${v} vues"></div>`;
  }).join('')+'</div>';
}

/* ═══════════════════════════════════════════════════════════
   SEARCH
═══════════════════════════════════════════════════════════ */
function liveSearch(q){
  if(!q.trim())return;
  var results=ARTICLES.filter(a=>a.title.toLowerCase().includes(q.toLowerCase()));
  if(document.getElementById('view-articles').classList.contains('active')){
    var tbody=document.getElementById('art-tbody');
    if(!tbody)return;
    tbody.innerHTML=results.map((a,i)=>`
      <tr class="art-row" onclick="openEditor(${a.id})">
        <td><input type="checkbox" class="art-check"/></td>
        <td><div class="art-title-cell">${highlight(a.title,q)}</div><div class="art-slug">/blog/${a.slug}</div></td>
        <td>${catPill(a.cat)}</td>
        <td><span class="status s-${a.status}">${statusLabel(a.status)}</span></td>
        <td style="font-size:11px;font-family:var(--fm);color:var(--text3)">${a.date}</td>
        <td style="font-size:12px;font-family:var(--fm);color:var(--text2);text-align:right">${a.views?a.views.toLocaleString(uiLocale()):'—'}</td>
        <td></td>
      </tr>`).join('');
  }
}
function highlight(text,q){
  var re=new RegExp('('+q.replace(/[.*+?^${}()|[\]\\]/g,'\\$&')+')','gi');
  return text.replace(re,'<mark style="background:var(--orange-bg2);border-radius:2px">$1</mark>');
}
document.addEventListener('keydown',e=>{
  if((e.ctrlKey||e.metaKey)&&e.key==='k'){e.preventDefault();document.getElementById('search-input').focus();}
  if(e.key==='Escape'&&document.activeElement===document.getElementById('search-input')){document.getElementById('search-input').value='';document.getElementById('search-input').blur();}
  if(e.key==='Escape'&&document.getElementById('link-modal').classList.contains('open'))closeLinkModal();
  if(e.key==='Escape'&&document.getElementById('image-picker-modal').classList.contains('open'))closeImagePicker();
  if(e.key==='Escape'&&document.getElementById('article-preview-modal').classList.contains('open'))closeArticlePreview();
});
document.getElementById('link-modal').addEventListener('click',e=>{if(e.target===document.getElementById('link-modal'))closeLinkModal();});
document.getElementById('image-picker-modal').addEventListener('click',e=>{if(e.target===document.getElementById('image-picker-modal'))closeImagePicker();});
document.getElementById('article-preview-modal').addEventListener('click',e=>{if(e.target===document.getElementById('article-preview-modal'))closeArticlePreview();});

/* ═══════════════════════════════════════════════════════════
   TOAST
═══════════════════════════════════════════════════════════ */
function toast(msg,type){
  var c=document.getElementById('toast-container');
  var colors={green:'var(--green)',red:'var(--red)',amber:'var(--amber)',blue:'var(--blue)'};
  var item=document.createElement('div');
  item.className='toast-item';
  item.innerHTML=`<div class="toast-dot2" style="background:${colors[type]||colors.green}"></div>${msg}`;
  c.appendChild(item);
  setTimeout(()=>{item.style.animation='none';item.style.opacity='0';item.style.transform='translateY(8px)';item.style.transition='all .3s';setTimeout(()=>item.remove(),300);},2800);
}

/* ═══════════════════════════════════════════════════════════
   INIT
═══════════════════════════════════════════════════════════ */
document.addEventListener('DOMContentLoaded',()=>{
  renderDash();
  updateWordGoal(wordGoal);
  updateSeo();
  renderVersions();
  if(window.loadArticles) window.loadArticles(); else setTimeout(()=>window.loadArticles&&window.loadArticles(),0);
  // Autosave loop
  setInterval(()=>{
    if(document.getElementById('view-editor').classList.contains('active')){
      var t=document.getElementById('ed-title').value;
      if(t.trim())saveVersion();
    }
  },30000);
});



/* ═══════════════════════════════════════════════════════════
   LANGUAGE SYSTEM
═══════════════════════════════════════════════════════════ */

/* ── Language metadata ── */
var LANGS = {
  fr: { flag:'🇫🇷', label:'Français',    code:'fr', geo:'France',      path:'fr',   rtl:false },
  en: { flag:'🇬🇧', label:'English',     code:'en', geo:'International', path:'en', rtl:false },
  de: { flag:'🇩🇪', label:'Deutsch',     code:'de', geo:'Allemagne',    path:'de',   rtl:false },
  es: { flag:'🇪🇸', label:'Español',     code:'es', geo:'Espagne',      path:'es',   rtl:false },
  th: { flag:'🇹🇭', label:'ภาษาไทย',    code:'th', geo:'Thaïlande',    path:'th',   rtl:false },
  ms: { flag:'🇲🇾', label:'Melayu',      code:'ms', geo:'Malaisie',     path:'ms',   rtl:false },
  id: { flag:'🇮🇩', label:'Indonesia',   code:'id', geo:'Indonésie',    path:'id',   rtl:false },
  tr: { flag:'🇹🇷', label:'Türkçe',      code:'tr', geo:'Turquie',      path:'tr',   rtl:false },
  vi: { flag:'🇻🇳', label:'Tiếng Việt',  code:'vi', geo:'Vietnam',      path:'vi',   rtl:false },
  fil:{ flag:'🇵🇭', label:'Filipino',    code:'fil',geo:'Philippines',  path:'fil',  rtl:false }
};
var ALL_LANG_CODES = Object.keys(LANGS);

/* ── UI strings (interface translations) ── */
var UI_STRINGS = {
  fr: {
    newArticle:     'Nouvel article',
    dashboard:      'Tableau de bord',
    articles:       'Articles',
    analytics:      'Statistiques',
    settings:       'Paramètres',
    publish:        'Publier',
    draft:          'Brouillon',
    schedule:       'Planifier',
    now:            'Maintenant',
    published:      'Publié',
    scheduled:      'Planifié',
    status:         'Statut',
    visibility:     'Visibilité',
    author:         'Auteur',
    public:         'Public',
    category:       'Catégorie',
    tags:           'Tags',
    coverImage:     'Image de couverture',
    wordGoal:       'Objectif de mots',
    metaDesc:       'Méta description',
    focusKw:        'Mot-clé principal',
    seoScore:       'Score SEO',
    pending:        'En attente',
    artLang:        "Langues de l'article",
    artLangAll:     'Toutes les langues',
    artLangFrOnly:  'Français seul',
    artLangsInfo:   (n,t,list) => `Publié en <strong>${n} langue${n>1?'s':''}</strong> sur ${t} · ${list}<br>Rédigez en français ; la traduction est générée à la publication.${list.includes('🇫🇷') ? '' : '<br><strong>Le texte français ne sera pas publié.</strong>'}`,
    publishedOn:    'Publié sur',
    interfaceLang:  "Langue de l'interface",
    titlePlaceholder: "Titre de l'article…",
    metaPlaceholder:  '120–160 caractères…',
    kwPlaceholder:    'Ex : recharge IRVE entreprise',
    searchPlaceholder:'Rechercher…',
    selectCat:        '— Sélectionner —',
    tagsPlaceholder:  'IRVE, LOM, load balancing…',
    savedLabel:       'Sauvegardé',
    saving:           'Sauvegarde…',
    wordStats:        (w,m) => `${w} mot${w>1?'s':''} · ${m} min`,
    langInfo:         (path, geo) => `Publié sur sparklin.io/${path}/blog/ · Zone : ${geo}`,
    views:            'Vues',
    date:             'Date',
    langue:           'Langue',
    titre:            'Titre',
    viewBlog:         'Voir le blog',
    logout:           'Déconnexion',
    focusMode:        'Mode focus (F11)',
    publication:      'Publication',
    seo:              'SEO',
    excerpt:          'Extrait (résumé public)',
    excerptPlaceholder:'Court résumé affiché dans la liste des articles…',
    artSettings:      'Paramètres article',
    pickImage:        'Choisir',
    heroAlt:          "Texte alternatif de l'image",
    heroAltPlaceholder:"Description de l'image pour le SEO/accessibilité",
    aiTitle:          'Intelligence artificielle',
    aiGenerate:       "Générer avec l'IA",
    tone:             'Ton',
    keywords:         'Mots-clés',
    addKw:            '+ Ajouter',
    history:          'Historique',
    cancel:           'Annuler',
    save:             'Enregistrer',
    add:              'Ajouter',
    insert:           'Insérer',
    loading:          'Chargement…',
    edit:             'Modifier',
    delete:           'Supprimer',
    markUpcoming:     '↩ Marquer à venir',
    markPast:         '✓ Marquer passé',
    noEvents:         'Aucun événement.',
    noPress:          'Aucun lien presse.',
    eventCount:       (n,up) => `${n} événement${n>1?'s':''} · ${up} à venir`,
    aiModes: [
      { name: 'Article complet', sub: 'Intro + corps + conclusion' },
      { name: 'Introduction',    sub: 'Accroche seule' },
      { name: 'Plan',            sub: 'H2 + structure' },
      { name: 'SEO auto',        sub: 'Titre + méta' },
    ],
    aiTones:   ['Expert','Accessible','Commercial','Pédagogique'],
    categoryOptions: {
      'Actualité':'Actualité','Réglementation':'Réglementation','Technique':'Technique',
      'Technique & finance':'Technique & finance','Finance':'Finance','RH & fiscalité':'RH & fiscalité',
      'Achat & installation':'Achat & installation','Cas client':'Cas client','Produit':'Produit',
    },
    wordGoalOptions: ["Pas d'objectif",'Court — 300 mots','Moyen — 600 mots','Long — 1 200 mots','Article complet — 2 000 mots'],
    events:           'Événements',
    newEvent:         'Nouvel événement',
    editEvent:        "Modifier l'événement",
    evFilters:        ['Tous','À venir','Passés'],
    evStatusOptions:  ['À venir','Passé'],
    evBadge:          'Badge (ex. « Juin 2026 »)',
    evBadgePlaceholder:'Juin 2026',
    evIcon:           'Icône (emoji)',
    evDesc:           'Description',
    evHighlights:     'Points clés (un par ligne)',
    evHighlightsPlaceholder:"🤝 Contacts qualifiés\n🔌 Démo live des bornes",
    evLink:           'Lien (optionnel)',
    evLinkLabel:      'Libellé du lien',
    evLinkLabelPlaceholder:'Site officiel',
    urlPlaceholder:   'https://…',
    press:            'Presse',
    addPressLink:     'Ajouter un lien',
    newPressLink:     'Nouveau lien presse',
    pressHelper:      'Les liens ci-dessous s\'affichent dans la section « Ils parlent de nous » en bas de la page ',
    pressTitle:       "Titre de l'article",
    pressTitlePlaceholder:'Titre tel qu\'affiché',
    pressSource:      'Média',
    pressSourcePlaceholder:'Automobile Propre',
    pressDate:        'Date (optionnel)',
    pressDatePlaceholder:'Décembre 2021',
    pressUrl:         "URL de l'article",
    pressImage:       'Image (optionnel — récupérée automatiquement depuis l\'article sinon)',
    pressImagePlaceholder:'https://…jpg',
    settingsGeneral:  'Général',
    blogName:         'Nom du blog',
    baseUrl:          'URL de base',
    defaultAuthor:    'Auteur par défaut',
    globalMeta:       'Méta description globale',
    settingsSeo:      'SEO & Réseaux sociaux',
    sitemapAuto:      'Sitemap automatique',
    sitemapAutoDesc:  'Régénère le sitemap.xml à chaque publication',
    linkedinAuto:     'Partage LinkedIn automatique',
    linkedinAutoDesc: 'Publie un extrait à la publication',
    settingsEditor:   'Éditeur',
    autosaveLabel:    'Sauvegarde automatique',
    autosaveDesc:     'Toutes les 30 secondes',
    livePreview:      'Aperçu temps réel',
    livePreviewDesc:  'Prévisualisation OG synchronisée',
    defaultFocus:     'Mode focus par défaut',
    defaultFocusDesc: "Masque la barre latérale en édition",
    wordCount:        'Compte de mots',
    wordCountDesc:    'Affiche les statistiques de lecture',
    settingsIntegrations:'Intégrations',
    configure:        'Configurer',
    manage:           'Gérer',
    connect:          'Connecter',
    aiApiDesc:        'Non configurée — ajoutez votre clé',
    dangerZone:       'Danger zone',
    dangerZoneSub:    'Ces actions sont irréversibles',
    deleteDrafts:     'Supprimer tous les brouillons',
    resetAnalytics:   'Réinitialiser les analytiques',
    insertLink:       'Insérer un lien',
    insertLinkSub:    "Entrez l'URL de destination",
    linkText:         'Texte du lien',
    linkTextPlaceholder:'Texte affiché',
    pickImageTitle:   'Choisir une image',
    pickImageSub:     'Images déjà disponibles dans la base Sparklin (assets/images)',
    imgpickLoading:   'Chargement des images…',
    imgpickError:     'Impossible de charger les images.',
    imgpickEmpty:     'Aucune image trouvée.',
    preview:          'Aperçu',
    previewTitle:     "Aperçu de l'article",
  },
  en: {
    newArticle:     'New article',
    dashboard:      'Dashboard',
    articles:       'Articles',
    analytics:      'Analytics',
    settings:       'Settings',
    publish:        'Publish',
    draft:          'Draft',
    schedule:       'Schedule',
    now:            'Now',
    published:      'Published',
    scheduled:      'Scheduled',
    status:         'Status',
    visibility:     'Visibility',
    author:         'Author',
    public:         'Public',
    category:       'Category',
    tags:           'Tags',
    coverImage:     'Cover image',
    wordGoal:       'Word goal',
    metaDesc:       'Meta description',
    focusKw:        'Focus keyword',
    seoScore:       'SEO Score',
    pending:        'Pending',
    artLang:        'Article languages',
    artLangAll:     'All languages',
    artLangFrOnly:  'French only',
    artLangsInfo:   (n,t,list) => `Published in <strong>${n} language${n>1?'s':''}</strong> of ${t} · ${list}<br>Write in French; translations are generated on publish.${list.includes('🇫🇷') ? '' : '<br><strong>The French text will not be published.</strong>'}`,
    publishedOn:    'Published on',
    interfaceLang:  'Interface language',
    titlePlaceholder: 'Article title…',
    metaPlaceholder:  '120–160 characters…',
    kwPlaceholder:    'e.g. EV charging enterprise',
    searchPlaceholder:'Search…',
    selectCat:        '— Select —',
    tagsPlaceholder:  'IRVE, LOM, load balancing…',
    savedLabel:       'Saved',
    saving:           'Saving…',
    wordStats:        (w,m) => `${w} word${w>1?'s':''} · ${m} min`,
    langInfo:         (path, geo) => `Published on sparklin.io/${path}/blog/ · Region: ${geo}`,
    views:            'Views',
    date:             'Date',
    langue:           'Language',
    titre:            'Title',
    viewBlog:         'View blog',
    logout:           'Log out',
    focusMode:        'Focus mode (F11)',
    publication:      'Publication',
    publication:      'Publication',
    seo:              'SEO',
    excerpt:          'Excerpt (public summary)',
    excerptPlaceholder:'Short summary shown in the articles list…',
    artSettings:      'Article settings',
    pickImage:        'Choose',
    heroAlt:          'Image alt text',
    heroAltPlaceholder:'Image description for SEO/accessibility',
    aiTitle:          'Artificial intelligence',
    aiGenerate:       'Generate with AI',
    tone:             'Tone',
    keywords:         'Keywords',
    addKw:            '+ Add',
    history:          'History',
    cancel:           'Cancel',
    save:             'Save',
    add:              'Add',
    insert:           'Insert',
    loading:          'Loading…',
    edit:             'Edit',
    delete:           'Delete',
    markUpcoming:     '↩ Mark upcoming',
    markPast:         '✓ Mark past',
    noEvents:         'No events.',
    noPress:          'No press links.',
    eventCount:       (n,up) => `${n} event${n>1?'s':''} · ${up} upcoming`,
    aiModes: [
      { name: 'Full article', sub: 'Intro + body + conclusion' },
      { name: 'Introduction', sub: 'Hook only' },
      { name: 'Outline',      sub: 'H2s + structure' },
      { name: 'Auto SEO',     sub: 'Title + meta' },
    ],
    aiTones:   ['Expert','Accessible','Commercial','Educational'],
    categoryOptions: {
      'Actualité':'News','Réglementation':'Regulation','Technique':'Technical',
      'Technique & finance':'Technical & finance','Finance':'Finance','RH & fiscalité':'HR & tax',
      'Achat & installation':'Purchase & installation','Cas client':'Case study','Produit':'Product',
    },
    wordGoalOptions: ['No goal','Short — 300 words','Medium — 600 words','Long — 1,200 words','Full article — 2,000 words'],
    events:           'Events',
    newEvent:         'New event',
    editEvent:        'Edit event',
    evFilters:        ['All','Upcoming','Past'],
    evStatusOptions:  ['Upcoming','Past'],
    evBadge:          'Badge (e.g. "June 2026")',
    evBadgePlaceholder:'June 2026',
    evIcon:           'Icon (emoji)',
    evDesc:           'Description',
    evHighlights:     'Highlights (one per line)',
    evHighlightsPlaceholder:'🤝 Qualified leads\n🔌 Live charger demo',
    evLink:           'Link (optional)',
    evLinkLabel:      'Link label',
    evLinkLabelPlaceholder:'Official site',
    urlPlaceholder:   'https://…',
    press:            'Press',
    addPressLink:     'Add a link',
    newPressLink:     'New press link',
    pressHelper:      'The links below are shown in the "They talk about us" section at the bottom of the ',
    pressTitle:       'Article title',
    pressTitlePlaceholder:'Title as displayed',
    pressSource:      'Outlet',
    pressSourcePlaceholder:'Automobile Propre',
    pressDate:        'Date (optional)',
    pressDatePlaceholder:'December 2021',
    pressUrl:         'Article URL',
    pressImage:       'Image (optional — otherwise fetched automatically from the article)',
    pressImagePlaceholder:'https://…jpg',
    settingsGeneral:  'General',
    blogName:         'Blog name',
    baseUrl:          'Base URL',
    defaultAuthor:    'Default author',
    globalMeta:       'Global meta description',
    settingsSeo:      'SEO & social networks',
    sitemapAuto:      'Automatic sitemap',
    sitemapAutoDesc:  'Regenerates sitemap.xml on every publish',
    linkedinAuto:     'Automatic LinkedIn sharing',
    linkedinAutoDesc: 'Publishes an excerpt on publication',
    settingsEditor:   'Editor',
    autosaveLabel:    'Autosave',
    autosaveDesc:     'Every 30 seconds',
    livePreview:      'Live preview',
    livePreviewDesc:  'Synced OG preview',
    defaultFocus:     'Focus mode by default',
    defaultFocusDesc: 'Hides the sidebar while editing',
    wordCount:        'Word count',
    wordCountDesc:    'Shows reading statistics',
    settingsIntegrations:'Integrations',
    configure:        'Configure',
    manage:           'Manage',
    connect:          'Connect',
    aiApiDesc:        'Not configured — add your key',
    dangerZone:       'Danger zone',
    dangerZoneSub:    'These actions are irreversible',
    deleteDrafts:     'Delete all drafts',
    resetAnalytics:   'Reset analytics',
    insertLink:       'Insert a link',
    insertLinkSub:    'Enter the destination URL',
    linkText:         'Link text',
    linkTextPlaceholder:'Displayed text',
    pickImageTitle:   'Choose an image',
    pickImageSub:     'Images already available in the Sparklin library (assets/images)',
    imgpickLoading:   'Loading images…',
    imgpickError:     'Could not load images.',
    imgpickEmpty:     'No images found.',
    preview:          'Preview',
    previewTitle:     'Article preview',
  },
};
/* L'interface admin ne propose que FR/EN (cf. tb-ui-lang) ; les autres langues
   du site (DE/ES/TH/MS/ID) restent gerees via les onglets de contenu d'article
   (LANGS ci-dessus) et retombent toujours sur l'anglais pour le chrome admin. */
['de','es','th','ms','id','tr','vi','fil'].forEach(lc => {
  UI_STRINGS[lc] = UI_STRINGS.en;
});

/* UI_STRINGS.fr → UI_STRINGS.en : donne au traducteur générique (assets/js/admin-i18n.js)
   les mêmes équivalences que le mécanisme par identifiants ci-dessous. */
(function () {
  var pairs = {};
  function walk(f, e) {
    if (typeof f === 'string' && typeof e === 'string') { if (f !== e) pairs[f] = e; }
    else if (Array.isArray(f)) f.forEach((x, i) => walk(x, e && e[i]));
    else if (f && typeof f === 'object') Object.keys(f).forEach(k => walk(f[k], e && e[k]));
  }
  Object.keys(UI_STRINGS.fr).forEach(k => walk(UI_STRINGS.fr[k], UI_STRINGS.en[k]));
  if (window.skAdminI18n) skAdminI18n.extend(pairs);
})();

/* ── State ── */
var currentUiLang = localStorage.getItem('sk_admin_ui_lang') || 'fr';
function uiLocale() { return currentUiLang === 'en' ? 'en-GB' : 'fr-FR'; }

/* ── UI (interface) language ── */
function setUiLang(lang, btn) {
  currentUiLang = lang;
  localStorage.setItem('sk_admin_ui_lang', lang);

  /* update topbar buttons */
  document.querySelectorAll('[data-ui-lang]').forEach(b => b.classList.toggle('active', b.dataset.uiLang === lang));

  applyUiLang();
  refreshLocalizedData();
  if (window.skAdminI18n) skAdminI18n.setLang(lang);
}

/* dates/nombres déjà formatés au chargement : on les recalcule dans la langue choisie */
function refreshLocalizedData() {
  if (window.ARTICLES) ARTICLES.forEach(a => { if (a.raw) a.date = fmtDateFr(a.raw.published_at || a.raw.created_at); });
  var dash = document.getElementById('view-dashboard');
  if (dash && typeof renderDash === 'function') renderDash();
  if (document.getElementById('view-articles').classList.contains('active')) renderArts(currentFilter);
}

function applyUiLang() {
  var s = UI_STRINGS[currentUiLang] || UI_STRINGS.fr;

  /* sidebar */
  var sbNew = document.querySelector('.sb-new-btn');
  if (sbNew) sbNew.childNodes[sbNew.childNodes.length-1].textContent = ' ' + s.newArticle;
  setText('nav-dashboard',   s.dashboard);
  setText('nav-articles',    s.articles);
  setText('nav-analytics',   s.analytics);
  setText('nav-settings',    s.settings);

  /* topbar */
  setLabel('btn-view-blog', s.viewBlog);
  var btnLogout = document.getElementById('btn-logout');
  if (btnLogout) btnLogout.title = s.logout;
  var btnFocus = document.getElementById('btn-focus-mode');
  if (btnFocus) btnFocus.title = s.focusMode;

  /* editor panel labels */
  setLabel('lbl-article-lang', s.artLang);
  setLabel('lbl-pub-label',    s.publication);
  setLabel('lbl-seo',          s.seo);
  setLabel('lbl-excerpt',      s.excerpt);
  setLabel('lbl-meta-desc',    s.metaDesc);
  setLabel('lbl-focus-kw',     s.focusKw);
  setLabel('lbl-seo-score',    s.seoScore);
  setLabel('lbl-article-settings', s.artSettings);
  setLabel('lbl-category',     s.category);
  setLabel('lbl-tags',         s.tags);
  setLabel('lbl-cover-image',  s.coverImage);
  setLabel('btn-pick-image-label', s.pickImage);
  setLabel('lbl-hero-alt',     s.heroAlt);
  setLabel('lbl-word-goal',    s.wordGoal);
  setLabel('lbl-ai',           s.aiTitle);
  setLabel('lbl-ai-generate',  s.aiGenerate);
  setLabel('lbl-ai-tone',      s.tone);
  setLabel('lbl-ai-keywords',  s.keywords);
  setLabel('btn-add-kw',       s.addKw);
  setLabel('lbl-history',      s.history);

  var seoLabel = document.getElementById('seo-label');
  if (seoLabel && (seoLabel.textContent === 'En attente' || seoLabel.textContent === 'Pending')) seoLabel.textContent = s.pending;

  /* excerpt / hero-alt placeholders */
  var edExcerpt = document.getElementById('ed-excerpt');
  if (edExcerpt) edExcerpt.placeholder = s.excerptPlaceholder;
  var edHeroAlt = document.getElementById('ed-hero-alt');
  if (edHeroAlt) edHeroAlt.placeholder = s.heroAltPlaceholder;

  /* category <option> text only — values stay canonical French (written to DB) */
  var edCat = document.getElementById('ed-cat');
  if (edCat) Array.from(edCat.options).forEach(o => { if (s.categoryOptions[o.value]) o.textContent = s.categoryOptions[o.value]; });

  /* word-goal <option> text only — values stay numeric */
  var edWg = document.getElementById('ed-wordgoal');
  if (edWg) Array.from(edWg.options).forEach((o,i) => { if (s.wordGoalOptions[i]) o.textContent = s.wordGoalOptions[i]; });

  /* AI panel: mode names/subs + tone buttons */
  ['ai-full','ai-intro','ai-outline','ai-meta'].forEach((id,i) => {
    var el = document.getElementById(id);
    if (!el || !s.aiModes[i]) return;
    var nameEl = el.querySelector('.ai-mode-name'), subEl = el.querySelector('.ai-mode-sub');
    if (nameEl) nameEl.textContent = s.aiModes[i].name;
    if (subEl) subEl.textContent = s.aiModes[i].sub;
  });
  document.querySelectorAll('.ai-tone').forEach((btn,i) => { if (s.aiTones[i]) btn.textContent = s.aiTones[i]; });

  /* publication panel buttons */
  var pubBtns = document.querySelectorAll('.pub-tab');
  if (pubBtns.length >= 3) {
    pubBtns[0].textContent = s.now;
    pubBtns[1].textContent = s.schedule;
    pubBtns[2].textContent = s.draft;
  }
  var pubMainBtn = document.getElementById('pub-main-btn');
  if (pubMainBtn) { pubMainBtn.childNodes[pubMainBtn.childNodes.length-1].textContent = ' ' + s.publish; }
  setText('btn-save-draft', s.draft);

  /* pub meta labels */
  var pubRows = document.querySelectorAll('.pub-row .pub-row-l');
  if (pubRows[0]) pubRows[0].textContent = s.status;
  if (pubRows[1]) pubRows[1].textContent = s.visibility;
  if (pubRows[2]) pubRows[2].textContent = s.author;
  var pubRowsR = document.querySelectorAll('.pub-row .pub-row-r');
  if (pubRowsR[0]) pubRowsR[0].textContent = s.public;

  /* editor placeholders */
  var edTitle = document.getElementById('ed-title');
  if (edTitle) edTitle.placeholder = s.titlePlaceholder;
  var edMeta = document.getElementById('ed-meta');
  if (edMeta) edMeta.placeholder = s.metaPlaceholder;
  var edKw = document.getElementById('ed-focus-kw');
  if (edKw) edKw.placeholder = s.kwPlaceholder;
  var edTags = document.getElementById('ed-tags');
  if (edTags) edTags.placeholder = s.tagsPlaceholder;
  var searchInput = document.getElementById('search-input');
  if (searchInput) searchInput.placeholder = s.searchPlaceholder;
  var imgpickSearch = document.getElementById('imgpick-search');
  if (imgpickSearch) imgpickSearch.placeholder = s.searchPlaceholder;

  /* rte placeholder */
  var rte = document.getElementById('rte-editor');
  if (rte) rte.dataset.ph = (currentUiLang === 'en' ? 'Start writing your article…' : 'Commencez à écrire votre article…');

  /* saved indicator */
  var saveText = document.querySelector('.tb-save');
  if (saveText && saveText.childNodes[1]) saveText.childNodes[1].textContent = ' ' + s.savedLabel;

  /* events view */
  setText('ev-ph-title', s.events);
  setLabel('ev-count-sub', s.loading);
  setText('ev-new-btn', s.newEvent);
  setLabel('ev-filter-all', s.evFilters[0]);
  setLabel('ev-filter-upcoming', s.evFilters[1]);
  setLabel('ev-filter-past', s.evFilters[2]);
  setLabel('lbl-ev-status', s.status);
  setLabel('ev-opt-upcoming', s.evStatusOptions[0]);
  setLabel('ev-opt-past', s.evStatusOptions[1]);
  setLabel('lbl-ev-badge', s.evBadge);
  var evFBadge = document.getElementById('ev-f-badge');
  if (evFBadge) evFBadge.placeholder = s.evBadgePlaceholder;
  setLabel('lbl-ev-title', s.titre);
  setLabel('lbl-ev-icon', s.evIcon);
  setLabel('lbl-ev-desc', s.evDesc);
  setLabel('lbl-ev-highlights', s.evHighlights);
  var evFHighlights = document.getElementById('ev-f-highlights');
  if (evFHighlights) evFHighlights.placeholder = s.evHighlightsPlaceholder;
  setLabel('lbl-ev-link', s.evLink);
  var evFLink = document.getElementById('ev-f-link');
  if (evFLink) evFLink.placeholder = s.urlPlaceholder;
  setLabel('lbl-ev-link-label', s.evLinkLabel);
  var evFLinkLabel = document.getElementById('ev-f-link-label');
  if (evFLinkLabel) evFLinkLabel.placeholder = s.evLinkLabelPlaceholder;
  setLabel('btn-ev-cancel', s.cancel);
  setLabel('btn-ev-save', s.save);
  var evFormCard = document.getElementById('ev-form-card');
  var evFormTitle = document.getElementById('ev-form-title');
  if (evFormTitle && evFormCard) evFormTitle.textContent = document.getElementById('ev-f-id').value ? s.editEvent : s.newEvent;

  /* press view */
  setText('press-ph-title', s.press);
  setLabel('press-count-sub', s.loading);
  setText('press-new-btn', s.addPressLink);
  setLabel('press-form-title', s.newPressLink);
  var pressHelper = document.getElementById('press-helper-text');
  if (pressHelper) pressHelper.innerHTML = s.pressHelper + '<a href="/blog/" target="_blank" style="color:var(--orange);">/blog/</a>.';
  setLabel('lbl-press-title', s.pressTitle);
  var pressFTitle = document.getElementById('press-f-title');
  if (pressFTitle) pressFTitle.placeholder = s.pressTitlePlaceholder;
  setLabel('lbl-press-source', s.pressSource);
  var pressFSource = document.getElementById('press-f-source');
  if (pressFSource) pressFSource.placeholder = s.pressSourcePlaceholder;
  setLabel('lbl-press-date', s.pressDate);
  var pressFDate = document.getElementById('press-f-date');
  if (pressFDate) pressFDate.placeholder = s.pressDatePlaceholder;
  setLabel('lbl-press-url', s.pressUrl);
  var pressFUrl = document.getElementById('press-f-url');
  if (pressFUrl) pressFUrl.placeholder = s.urlPlaceholder;
  setLabel('lbl-press-image', s.pressImage);
  var pressFImage = document.getElementById('press-f-image');
  if (pressFImage) pressFImage.placeholder = s.pressImagePlaceholder;
  setLabel('btn-press-cancel', s.cancel);
  setLabel('btn-press-add', s.add);

  /* settings view */
  setLabel('lbl-settings-general', s.settingsGeneral);
  setLabel('lbl-blog-name', s.blogName);
  setLabel('lbl-base-url', s.baseUrl);
  setLabel('lbl-default-author', s.defaultAuthor);
  setLabel('lbl-global-meta', s.globalMeta);
  setLabel('lbl-settings-seo', s.settingsSeo);
  setLabel('lbl-sitemap', s.sitemapAuto);
  setLabel('desc-sitemap', s.sitemapAutoDesc);
  setLabel('lbl-linkedin', s.linkedinAuto);
  setLabel('desc-linkedin', s.linkedinAutoDesc);
  setLabel('lbl-settings-editor', s.settingsEditor);
  setLabel('lbl-autosave', s.autosaveLabel);
  setLabel('desc-autosave', s.autosaveDesc);
  setLabel('lbl-live-preview', s.livePreview);
  setLabel('desc-live-preview', s.livePreviewDesc);
  setLabel('lbl-default-focus', s.defaultFocus);
  setLabel('desc-default-focus', s.defaultFocusDesc);
  setLabel('lbl-word-count', s.wordCount);
  setLabel('desc-word-count', s.wordCountDesc);
  setLabel('lbl-settings-integrations', s.settingsIntegrations);
  setLabel('btn-ga-configure', s.configure);
  setLabel('btn-netlify-manage', s.manage);
  setLabel('desc-ai-api', s.aiApiDesc);
  setLabel('btn-ai-connect', s.connect);
  setLabel('lbl-danger-zone', s.dangerZone);
  setLabel('lbl-danger-sub', s.dangerZoneSub);
  setLabel('btn-delete-drafts', s.deleteDrafts);
  setLabel('btn-reset-analytics', s.resetAnalytics);

  /* link modal */
  setLabel('lbl-link-modal-title', s.insertLink);
  setLabel('lbl-link-modal-sub', s.insertLinkSub);
  setLabel('lbl-link-text', s.linkText);
  var linkText = document.getElementById('link-text');
  if (linkText) linkText.placeholder = s.linkTextPlaceholder;
  var linkUrl = document.getElementById('link-url');
  if (linkUrl) linkUrl.placeholder = s.urlPlaceholder;
  setLabel('btn-link-cancel', s.cancel);
  setLabel('btn-link-insert', s.insert);

  /* image picker modal */
  setLabel('btn-preview-article-label', s.preview);
  setLabel('lbl-preview-title', s.previewTitle);
  setLabel('lbl-imgpick-title', s.pickImageTitle);
  setLabel('lbl-imgpick-sub', s.pickImageSub);
  setLabel('btn-imgpick-cancel', s.cancel);

  /* article lang info update */
  updateArtLangInfo();
  var edNote = document.getElementById('ed-en-note');
  if (edNote) edNote.style.display = currentUiLang === 'en' ? 'block' : 'none';

  /* re-render articles list if visible */
  if (document.getElementById('view-articles').classList.contains('active')) {
    renderArts(currentFilter);
  }
  if (document.getElementById('view-events').classList.contains('active') && window.renderEvents) {
    window.renderEvents();
  }
  if (document.getElementById('view-press').classList.contains('active') && window.renderPress) {
    window.renderPress();
  }
}

function setText(id, text) {
  var el = document.getElementById(id);
  if (!el) return;
  /* preserve child elements (icon svg, badge spans…) and whitespace-only
     text nodes — only overwrite the text node that already holds the label */
  Array.from(el.childNodes).forEach(n => {
    if (n.nodeType === 3 && n.textContent.trim().length > 0) n.textContent = ' ' + text + ' ';
  });
}
function setLabel(id, text) {
  var el = document.getElementById(id);
  if (el) el.textContent = text;
}

/* ── Article languages (multi-select) ──
   L'article se rédige en français ; les cases choisissent les langues dans
   lesquelles il est publié (français compris), au moins une. */
var currentArtLangs = new Set(ALL_LANG_CODES);

function getArtLangs() { return ALL_LANG_CODES.filter(c => currentArtLangs.has(c)); }

function renderArtLangGrid() {
  var grid = document.getElementById('art-lang-grid');
  if (!grid) return;
  grid.innerHTML = ALL_LANG_CODES.map(c => {
    var l = LANGS[c];
    return '<button type="button" class="art-lang-btn" data-art-lang="' + c + '" aria-pressed="false" onclick="toggleArtLang(\'' + c + '\')">'
      + '<span class="lang-flag">' + l.flag + '</span><span class="lang-code">' + l.code.toUpperCase() + '</span><span class="lang-label">' + l.label + '</span></button>';
  }).join('');
  refreshArtLangs();
}

function toggleArtLang(c) {
  if (currentArtLangs.has(c)) { if (currentArtLangs.size > 1) currentArtLangs.delete(c); }
  else currentArtLangs.add(c);
  refreshArtLangs();
}

function setAllArtLangs(all) {
  currentArtLangs = new Set(all ? ALL_LANG_CODES : ['fr']);
  refreshArtLangs();
}

function setArtLangs(list) {
  currentArtLangs = new Set(Array.isArray(list) && list.length ? list : ALL_LANG_CODES);
  refreshArtLangs();
}

function refreshArtLangs() {
  document.querySelectorAll('[data-art-lang]').forEach(b => {
    var on = currentArtLangs.has(b.dataset.artLang);
    b.classList.toggle('selected', on);
    b.setAttribute('aria-pressed', on ? 'true' : 'false');
  });
  updateArtLangInfo();
}

function updateArtLangInfo() {
  var info = document.getElementById('art-lang-info');
  if (!info) return;
  var s = UI_STRINGS[currentUiLang] || UI_STRINGS.fr;
  var langs = getArtLangs();
  info.innerHTML = s.artLangsInfo(langs.length, ALL_LANG_CODES.length, langs.map(c => LANGS[c].flag).join(' '));
}

/* ── Language badges for the article list ── */
function artLangsOf(a) {
  var l = a && a.raw && a.raw.languages;
  return Array.isArray(l) && l.length ? l : ALL_LANG_CODES;
}
function artHasLang(a, code) { return artLangsOf(a).indexOf(code) !== -1; }
function langBadge(a) {
  var langs = artLangsOf(a);
  var shown = langs.slice(0, 4).map(c => (LANGS[c] || LANGS.fr).flag).join('');
  var more = langs.length > 4 ? '<span class="more">+' + (langs.length - 4) + '</span>' : '';
  var title = langs.map(c => (LANGS[c] || LANGS.fr).label).join(', ');
  return '<span class="lang-badges" title="' + title + '">' + shown + more + '</span>';
}

/* ── Patch openEditor to restore the article languages ── */
var _origOpenEditor = openEditor;
openEditor = function(id) {
  _origOpenEditor(id);
  var a = id ? ARTICLES.find(x => x.id === id) : null;
  /* nouvel article : toutes les langues par défaut ; article existant : son choix */
  setArtLangs(a && a.raw ? a.raw.languages : null);
};

/* ── Patch renderArts to show language column ── */
var _origRenderArts = renderArts;
renderArts = function(filter) {
  /* add lang to ARTICLES that don't have it (default FR) */
  ARTICLES.forEach(a => { if (!a.lang) a.lang = 'fr'; });
  _origRenderArts(filter);
  /* inject lang badges into each row */
  document.querySelectorAll('#art-tbody tr.art-row').forEach(row => {
    var id = parseInt(row.dataset.id);
    var art = ARTICLES.find(x => x.id === id);
    if (!art) return;
    /* find the category cell (3rd td after checkboxes) and insert lang badge before it */
    var tds = row.querySelectorAll('td');
    if (tds.length >= 3) {
      /* insert lang td after title td */
      var langTd = row.querySelector('td.lang-col');
      if (!langTd) {
        langTd = document.createElement('td');
        langTd.className = 'lang-col';
        langTd.style.width = '60px';
        tds[1].after(langTd);
      }
      langTd.innerHTML = langBadge(art);
    }
  });
};

/* ── Patch statusLabel for i18n ── */
var _origStatusLabel = statusLabel;
statusLabel = function(s) {
  var ui = UI_STRINGS[currentUiLang] || UI_STRINGS.fr;
  return {published: ui.published, draft: ui.draft, scheduled: ui.scheduled}[s] || _origStatusLabel(s);
};

/* ── Init on load ── */
document.addEventListener('DOMContentLoaded', function() {
  /* restore UI lang from localStorage */
  var savedUiLang = localStorage.getItem('sk_admin_ui_lang') || 'fr';
  currentUiLang = savedUiLang;
  document.querySelectorAll('[data-ui-lang]').forEach(b => b.classList.toggle('active', b.dataset.uiLang === savedUiLang));
  applyUiLang();
  refreshLocalizedData();
  if (window.skAdminI18n) skAdminI18n.setLang(savedUiLang);

  /* article languages selector */
  renderArtLangGrid();
});




/* ── Language filter for articles list ── */
var currentLangFilter = null;
function setLangFilter(lang, btn) {
  /* deactivate status filter pills */
  document.querySelectorAll('.fpill[data-f^="lang-"]').forEach(b => b.classList.remove('active'));
  var statusPills = document.querySelectorAll('.fpill:not([data-f^="lang-"])');

  if (currentLangFilter === lang) {
    /* toggle off — show all */
    currentLangFilter = null;
    btn.classList.remove('active');
    statusPills.forEach(b => { if(b.dataset.f==='all') b.classList.add('active'); });
    renderArts(currentFilter);
  } else {
    currentLangFilter = lang;
    btn.classList.add('active');
    statusPills.forEach(b => b.classList.remove('active'));
    renderArtsFiltered();
  }
}

function renderArtsFiltered() {
  var s = UI_STRINGS[currentUiLang] || UI_STRINGS.fr;
  ARTICLES.forEach(a => { if (!a.lang) a.lang = 'fr'; });
  var list = currentLangFilter
    ? ARTICLES.filter(a => artHasLang(a, currentLangFilter))
    : ARTICLES;
  if (currentSort === 'views') list = [...list].sort((a,b) => b.views - a.views);

  document.getElementById('art-count-sub').textContent = list.length + ' article' + (list.length>1?'s':'');
  var tbody = document.getElementById('art-tbody');
  if (!list.length) {
    tbody.innerHTML = '<tr><td colspan="8" style="text-align:center;padding:40px 20px;color:var(--text3);font-size:13px">Aucun article dans cette langue</td></tr>';
    return;
  }
  tbody.innerHTML = list.map((a) => `
    <tr class="art-row" onclick="openEditor(${a.id})" data-id="${a.id}">
      <td><input type="checkbox" class="art-check" onclick="e=>{e.stopPropagation();toggleSel(${a.id},e.target.checked)}" ${selectedIds.has(a.id)?'checked':''}/></td>
      <td>
        <div class="art-title-cell" data-tx>${a.title}</div>
        <div class="art-slug">/blog/${a.slug}${a.words?' · '+a.words+' mots':''}</div>
      </td>
      <td>${langBadge(a)}</td>
      <td>${catPill(a.cat)}</td>
      <td><span class="status s-${a.status}">${statusLabel(a.status)}</span></td>
      <td style="font-size:11px;font-family:var(--fm);color:var(--text3)">${a.date}</td>
      <td style="font-size:12px;font-family:var(--fm);color:var(--text2);text-align:right">${a.views?a.views.toLocaleString(uiLocale()):'—'}</td>
      <td>
        <div class="art-actions">
          <button class="btn btn-ghost btn-icon btn-sm link-icon-btn" title="Modifier" onclick="event.stopPropagation();openEditor(${a.id})"><svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4L18.5 2.5z"/></svg></button>
        </div>
      </td>
    </tr>`).join('');
  
  /* re-inject lang badges (redundant here but consistent) */
  document.querySelectorAll('#art-tbody tr.art-row').forEach(row => {
    var id = parseInt(row.dataset.id);
    var art = ARTICLES.find(x => x.id === id);
    if (art) {
      var langTd = row.querySelector('td.lang-col');
      if (langTd) langTd.innerHTML = langBadge(art);
    }
  });
}
</script>

<script>
// Set base URL dynamically to avoid hardcoding the production URL
(function() {
  var base = window.location.origin + '/blog/';
  var inp = document.getElementById('base-url-input');
  if (inp) inp.value = base;
  window.SK_SITE_URL = window.location.origin;
})();
</script>

<!-- ══ ÉVÉNEMENTS & PRESSE — CRUD réel (Supabase + Netlify Functions) ══ -->
<script>
(function() {
  'use strict';

  var SB_URL  = <?= json_encode($_ENV['SUPABASE_URL'] ?? '') ?>;
  var SB_ANON = <?= json_encode($_ENV['SUPABASE_ANON_KEY'] ?? '') ?>;
  var eventsCache = [];
  var pressCache  = [];
  var eventFilter = 'all';
  window.renderEvents = function() { renderEvents(); };
  window.renderPress  = function() { renderPress(); };
  window.adminCall = function(fn, method, body) { return adminCall(fn, method, body); };

  async function accessToken() {
    try {
      var r = await window.__sbAdmin.auth.getSession();
      return r && r.data && r.data.session ? r.data.session.access_token : null;
    } catch (e) { return null; }
  }

  // Réutilise le même client Supabase que le auth-guard (évite d'en recréer un second)
  window.__sbAdmin = window.__sbAdmin || window.supabase.createClient(SB_URL, SB_ANON);

  window.sbSelect = sbSelect;
  async function sbSelect(table, query) {
    var resp = await fetch(SB_URL.replace(/\/$/, '') + '/rest/v1/' + table + '?' + query, {
      headers: { apikey: SB_ANON, Authorization: 'Bearer ' + SB_ANON }
    });
    if (!resp.ok) return [];
    return resp.json();
  }

  async function adminCall(fn, method, body) {
    var token = await accessToken();
    if (!token) { toast('Session expirée, reconnectez-vous', 'red'); return null; }
    var opts = { method: method, headers: { 'Content-Type': 'application/json', Authorization: 'Bearer ' + token } };
    if (body) opts.body = JSON.stringify(body);
    var resp;
    try {
      resp = await fetch('/.netlify/functions/' + fn, opts);
    } catch (e) {
      toast('Connexion interrompue (requête trop longue ou réseau coupé)', 'red');
      return null;
    }
    var data = null;
    try { data = await resp.json(); } catch (e) {}
    if (!resp.ok) { toast((data && data.error) || 'Erreur', 'red'); return null; }
    return data;
  }

  /* ── ÉVÉNEMENTS ── */
  window.loadEvents = async function() {
    document.getElementById('ev-list').innerHTML = '<p style="font-size:13px;color:var(--text3);padding:20px;">Chargement…</p>';
    eventsCache = await sbSelect('events', 'select=*&order=sort_order.asc,id.desc');
    renderEvents();
    document.getElementById('sb-events-count').textContent = eventsCache.length;
  };

  window.setEventFilter = function(f, btn) {
    eventFilter = f;
    document.querySelectorAll('#ev-filters .fpill').forEach(function(b){ b.classList.remove('active'); });
    btn.classList.add('active');
    renderEvents();
  };

  function renderEvents() {
    var s = UI_STRINGS[currentUiLang] || UI_STRINGS.fr;
    var list = eventFilter === 'all' ? eventsCache : eventsCache.filter(function(e){ return e.status === eventFilter; });
    document.getElementById('ev-count-sub').textContent = s.eventCount(eventsCache.length, eventsCache.filter(function(e){return e.status==='upcoming';}).length);
    if (!list.length) {
      document.getElementById('ev-list').innerHTML = '<p style="font-size:13px;color:var(--text3);padding:20px;text-align:center;">' + s.noEvents + '</p>';
      return;
    }
    document.getElementById('ev-list').innerHTML = list.map(function(e) {
      var highlights = (e.highlights || []).map(function(h){ return '<li data-tx style="font-size:12px;color:var(--text2);">' + escapeHtml(h) + '</li>'; }).join('');
      return '<div class="card"><div class="card-inner" style="display:flex;gap:16px;align-items:flex-start;">' +
        '<div style="width:44px;height:44px;border-radius:10px;flex-shrink:0;display:flex;align-items:center;justify-content:center;font-size:20px;background:' + (e.icon_gradient || '#ccc') + ';">' + escapeHtml(e.icon || '⚡') + '</div>' +
        '<div style="flex:1;min-width:0;">' +
          '<div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:4px;">' +
            '<span class="status ' + (e.status === 'past' ? 's-draft' : 's-published') + '">' + (e.status === 'past' ? s.evStatusOptions[1] : s.evStatusOptions[0]) + '</span>' +
            (e.badge ? '<span class="sb-badge" data-tx>' + escapeHtml(e.badge) + '</span>' : '') +
          '</div>' +
          '<div data-tx style="font-weight:700;font-size:14px;color:var(--text);">' + escapeHtml(e.title) + '</div>' +
          (e.description ? '<p data-tx style="font-size:12.5px;color:var(--text3);margin:4px 0 8px;line-height:1.6;">' + escapeHtml(e.description) + '</p>' : '') +
          (highlights ? '<ul style="margin:0;padding-left:16px;display:flex;flex-direction:column;gap:2px;">' + highlights + '</ul>' : '') +
        '</div>' +
        '<div style="display:flex;flex-direction:column;gap:6px;flex-shrink:0;">' +
          '<button class="btn btn-secondary btn-sm" onclick="toggleEventStatus(' + e.id + ',\'' + e.status + '\')">' + (e.status === 'past' ? s.markUpcoming : s.markPast) + '</button>' +
          '<button class="btn btn-secondary btn-sm" onclick="editEvent(' + e.id + ')">' + s.edit + '</button>' +
          '<button class="btn btn-danger btn-sm" onclick="deleteEvent(' + e.id + ')">' + s.delete + '</button>' +
        '</div>' +
      '</div></div>';
    }).join('');
  }

  window.openEventForm = function() {
    document.getElementById('ev-form-title').textContent = (UI_STRINGS[currentUiLang]||UI_STRINGS.fr).newEvent;
    ['ev-f-id','ev-f-badge','ev-f-title','ev-f-desc','ev-f-highlights','ev-f-link','ev-f-link-label'].forEach(function(id){ document.getElementById(id).value = ''; });
    document.getElementById('ev-f-status').value = 'upcoming';
    document.getElementById('ev-f-icon').value = '⚡';
    document.getElementById('ev-form-card').style.display = 'block';
    document.getElementById('ev-form-card').scrollIntoView({behavior:'smooth', block:'center'});
  };
  window.closeEventForm = function() { document.getElementById('ev-form-card').style.display = 'none'; };

  window.editEvent = function(id) {
    var e = eventsCache.find(function(x){ return x.id === id; });
    if (!e) return;
    document.getElementById('ev-form-title').textContent = (UI_STRINGS[currentUiLang]||UI_STRINGS.fr).editEvent;
    document.getElementById('ev-f-id').value = e.id;
    document.getElementById('ev-f-status').value = e.status;
    document.getElementById('ev-f-badge').value = e.badge || '';
    document.getElementById('ev-f-title').value = e.title || '';
    document.getElementById('ev-f-icon').value = e.icon || '⚡';
    document.getElementById('ev-f-desc').value = e.description || '';
    document.getElementById('ev-f-highlights').value = (e.highlights || []).join('\n');
    document.getElementById('ev-f-link').value = e.link_url || '';
    document.getElementById('ev-f-link-label').value = e.link_label || '';
    document.getElementById('ev-form-card').style.display = 'block';
    document.getElementById('ev-form-card').scrollIntoView({behavior:'smooth', block:'center'});
  };

  window.submitEventForm = async function() {
    var id = document.getElementById('ev-f-id').value;
    var title = document.getElementById('ev-f-title').value.trim();
    if (!title) { toast('Le titre est requis', 'red'); return; }
    var payload = {
      status: document.getElementById('ev-f-status').value,
      badge: document.getElementById('ev-f-badge').value.trim(),
      title: title,
      icon: document.getElementById('ev-f-icon').value.trim() || '⚡',
      description: document.getElementById('ev-f-desc').value.trim(),
      highlights: document.getElementById('ev-f-highlights').value.split('\n').map(function(s){return s.trim();}).filter(Boolean),
      link_url: document.getElementById('ev-f-link').value.trim(),
      link_label: document.getElementById('ev-f-link-label').value.trim()
    };
    var result;
    if (id) { payload.id = parseInt(id, 10); result = await adminCall('admin-events', 'PATCH', payload); }
    else { result = await adminCall('admin-events', 'POST', payload); }
    if (result) { toast(id ? 'Événement mis à jour' : 'Événement créé', 'green'); closeEventForm(); loadEvents(); }
  };

  window.toggleEventStatus = async function(id, current) {
    var next = current === 'past' ? 'upcoming' : 'past';
    var result = await adminCall('admin-events', 'PATCH', { id: id, status: next });
    if (result) { toast('Statut mis à jour', 'green'); loadEvents(); }
  };

  window.deleteEvent = async function(id) {
    if (!confirm('Supprimer cet événement ?')) return;
    var token = await accessToken();
    if (!token) { toast('Session expirée', 'red'); return; }
    var resp = await fetch('/.netlify/functions/admin-events?id=' + id, { method: 'DELETE', headers: { Authorization: 'Bearer ' + token } });
    if (resp.ok) { toast('Événement supprimé', 'green'); loadEvents(); }
    else { toast('Échec de la suppression', 'red'); }
  };

  /* ── PRESSE ── */
  window.loadPress = async function() {
    document.getElementById('press-list').innerHTML = '<p style="font-size:13px;color:var(--text3);padding:20px;grid-column:1/-1;">Chargement…</p>';
    pressCache = await sbSelect('press_mentions', 'select=*&order=sort_order.asc,id.desc');
    renderPress();
    document.getElementById('sb-press-count').textContent = pressCache.length;
    document.getElementById('press-count-sub').textContent = pressCache.length + ' lien' + (pressCache.length > 1 ? 's' : '');
  };

  function renderPress() {
    var s = UI_STRINGS[currentUiLang] || UI_STRINGS.fr;
    if (!pressCache.length) {
      document.getElementById('press-list').innerHTML = '<p style="font-size:13px;color:var(--text3);padding:20px;text-align:center;grid-column:1/-1;">' + s.noPress + '</p>';
      return;
    }
    document.getElementById('press-list').innerHTML = pressCache.map(function(p) {
      var img = p.image_url
        ? '<div style="height:110px;border-radius:10px 10px 0 0;overflow:hidden;background:var(--bg2);"><img src="' + escapeAttr(p.image_url) + '" alt="" style="width:100%;height:100%;object-fit:cover;display:block;" onerror="this.parentElement.style.display=\'none\'"/></div>'
        : '<div style="height:110px;border-radius:10px 10px 0 0;background:linear-gradient(135deg,var(--text),#2d2d48);display:flex;align-items:center;justify-content:center;font-size:26px;">📰</div>';
      return '<div class="card" style="overflow:hidden;padding:0;">' +
        img +
        '<div style="padding:12px 14px;">' +
          '<div style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--orange);margin-bottom:4px;">' + escapeHtml(p.source_name) + (p.published_label ? ' · ' + escapeHtml(p.published_label) : '') + '</div>' +
          '<a data-tx href="' + escapeAttr(p.url) + '" target="_blank" rel="noopener" style="display:block;color:var(--text);text-decoration:none;font-weight:600;font-size:13px;line-height:1.4;margin-bottom:10px;">' + escapeHtml(p.title) + '</a>' +
          '<button class="btn btn-danger btn-sm" style="width:100%;justify-content:center;" onclick="deletePress(' + p.id + ')">' + s.delete + '</button>' +
        '</div>' +
      '</div>';
    }).join('');
  }

  window.openPressForm = function() {
    ['press-f-title','press-f-source','press-f-date','press-f-url','press-f-image'].forEach(function(id){ document.getElementById(id).value = ''; });
    document.getElementById('press-form-card').style.display = 'block';
    document.getElementById('press-form-card').scrollIntoView({behavior:'smooth', block:'center'});
  };
  window.closePressForm = function() { document.getElementById('press-form-card').style.display = 'none'; };

  window.submitPressForm = async function() {
    var payload = {
      title: document.getElementById('press-f-title').value.trim(),
      source_name: document.getElementById('press-f-source').value.trim(),
      published_label: document.getElementById('press-f-date').value.trim(),
      url: document.getElementById('press-f-url').value.trim(),
      image_url: document.getElementById('press-f-image').value.trim() || null
    };
    if (!payload.title || !payload.source_name || !payload.url) { toast('Titre, média et URL sont requis', 'red'); return; }
    var btn = event.target;
    var originalLabel = btn.innerHTML;
    btn.disabled = true; btn.textContent = 'Ajout en cours…';
    var result = await adminCall('admin-press', 'POST', payload);
    btn.disabled = false; btn.innerHTML = originalLabel;
    if (result) { toast('Lien ajouté', 'green'); closePressForm(); loadPress(); }
  };

  window.deletePress = async function(id) {
    if (!confirm('Supprimer ce lien presse ?')) return;
    var token = await accessToken();
    if (!token) { toast('Session expirée', 'red'); return; }
    var resp = await fetch('/.netlify/functions/admin-press?id=' + id, { method: 'DELETE', headers: { Authorization: 'Bearer ' + token } });
    if (resp.ok) { toast('Lien supprimé', 'green'); loadPress(); }
    else { toast('Échec de la suppression', 'red'); }
  };

  function escapeHtml(s) {
    return String(s == null ? '' : s).replace(/[&<>"']/g, function(c) {
      return { '&':'&amp;', '<':'&lt;', '>':'&gt;', '"':'&quot;', "'":'&#39;' }[c];
    });
  }
  function escapeAttr(s) { return escapeHtml(s); }

  /* ── ARTICLES (posts) ── */
  window.loadArticles = async function() {
    var rows = await sbSelect('posts', 'select=*&order=sort_order.asc,published_at.desc,id.desc');
    window.ARTICLES = rows.map(postToArticleRow);
    articlesLoaded = true;
    /* traductions anglaises déjà en base : titres affichés tels quels en interface EN (sans appel IA) */
    var enTitles = sbSelect('post_translations', 'select=post_id,title&lang=eq.en').then(function(tr) {
      var fr = {}; window.ARTICLES.forEach(function(a){ fr[a.id] = a.title; });
      var pairs = {}; (tr || []).forEach(function(r){ if (fr[r.post_id] && r.title) pairs[fr[r.post_id]] = r.title; });
      if (window.skAdminI18n) skAdminI18n.preload(pairs);
    }).catch(function(){});
    if (window.skAdminI18n) skAdminI18n.hold(enTitles);
    if (document.getElementById('view-dashboard').classList.contains('active')) renderDash();
    if (document.getElementById('view-articles').classList.contains('active')) renderArts(currentFilter);
    updateMetrics();
    document.getElementById('sb-count').textContent = window.ARTICLES.length;
  };

  // POST/PATCH/DELETE sur admin-posts — DELETE passe l'id en query string, pas en body
  window.adminPostsCall = async function(method, body, deleteId) {
    if (method === 'DELETE') {
      var token = await accessToken();
      if (!token) { toast('Session expirée, reconnectez-vous', 'red'); return null; }
      var resp = await fetch('/.netlify/functions/admin-posts?id=' + deleteId, { method: 'DELETE', headers: { Authorization: 'Bearer ' + token } });
      var data = null;
      try { data = await resp.json(); } catch (e) {}
      if (!resp.ok) { toast((data && data.error) || 'Erreur', 'red'); return null; }
      return data;
    }
    return adminCall('admin-posts', method, body);
  };

  // Fallback si toast() n'existe pas déjà ailleurs dans le dashboard
  if (typeof window.toast !== 'function') {
    window.toast = function(msg) { console.log('[toast]', msg); };
  }

  // Compte les badges sidebar dès le chargement de la session (best-effort, silencieux si erreur)
  document.addEventListener('DOMContentLoaded', function() {
    sbSelect('events', 'select=id').then(function(r){ document.getElementById('sb-events-count').textContent = r.length; }).catch(function(){});
    sbSelect('press_mentions', 'select=id').then(function(r){ document.getElementById('sb-press-count').textContent = r.length; }).catch(function(){});
  });
})();
</script>
</body>
</html>
