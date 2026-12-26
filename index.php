<?php
/* Served through PHP so SiteGround's static-file cache never holds an old copy of the page. */
header('Cache-Control: no-cache, must-revalidate');
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="description" content="Bakossi Cultural and Development Association of Calgary (BACDA): culture, community and support for Bakossi families and friends in Calgary since 2013.">
<link rel="icon" href="logo.jpg">
<title>BACDA Calgary</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Zilla+Slab:ital,wght@0,500;0,600;0,700;1,500&family=Figtree:wght@400;500;600;700&display=swap">
<style>
body{margin:0}img{max-width:100%}
/* Layout: hash-routed one-page site. Brown header band with a thin gold rule,
   cream content pages on a 1120px column, woven-pattern dividers, clay-red accents. */
:root{
  --forest:#4a2c13;      /* deep ribbon brown */
  --forest-2:#7e4f25;    /* logo ribbon brown */
  --moss:#9a7a5c;        /* thatch tan */
  --clay:#7e4f25;        /* logo brown accent */
  --gold:#d8b26a;        /* thatch straw */
  --bg:#faf7f2;
  --surface:#ffffff;
  --fg:#1c140d;          /* logo black */
  --muted:#64574b;
  --line:#e4d9cb;
  --on-band:#fbf6ee;
  --on-band-muted:#e0cdb4;
  --f-display:"Zilla Slab", Rockwell, "Roboto Slab", Georgia, serif;
  --f-body:"Figtree", "Segoe UI", system-ui, -apple-system, sans-serif;
  --wrap:1120px;
  --gut-l:max(16px, env(safe-area-inset-left, 0px));
  --gut-r:max(16px, env(safe-area-inset-right, 0px));
}
@media (prefers-color-scheme: dark){
  :root:not([data-theme="light"]){
    --forest:#2a190b; --forest-2:#4a2e16; --moss:#d1b08a; --clay:#d9a066; --gold:#e3bd74;
    --bg:#17110b; --surface:#211810; --fg:#f2ebe1; --muted:#b9a993; --line:#3b2c1e;
    --on-band:#f6efe4; --on-band-muted:#cdb999;
    color-scheme:dark;
  }
}
:root[data-theme="dark"]{
  --forest:#2a190b; --forest-2:#4a2e16; --moss:#d1b08a; --clay:#d9a066; --gold:#e3bd74;
  --bg:#17110b; --surface:#211810; --fg:#f2ebe1; --muted:#b9a993; --line:#3b2c1e;
  --on-band:#f6efe4; --on-band-muted:#cdb999;
  color-scheme:dark;
}
*{box-sizing:border-box}
html{scroll-behavior:smooth}
@media (prefers-reduced-motion:reduce){html{scroll-behavior:auto}*{transition:none!important;animation:none!important}}
body{background:var(--bg);color:var(--fg);font-family:var(--f-body);font-size:17px;line-height:1.65}
body::before{content:"";position:fixed;inset:0 0 auto;height:env(safe-area-inset-top,0px);z-index:10;background:var(--forest)}
a{color:var(--clay);text-underline-offset:3px}
a:focus-visible,button:focus-visible{outline:3px solid var(--gold);outline-offset:2px;border-radius:4px}
h1,h2,h3{font-family:var(--f-display);text-wrap:balance;line-height:1.15;margin:0}
h1{font-size:clamp(2.2rem,5.5vw,3.6rem);font-weight:700}
h2{font-size:clamp(1.6rem,3.4vw,2.2rem);font-weight:600}
h3{font-size:1.25rem;font-weight:600}
p{margin:0}
.wrap{max-width:var(--wrap);margin:0 auto;padding-left:var(--gut-l);padding-right:var(--gut-r)}
.prose{max-width:66ch;display:grid;gap:1rem}
.eyebrow{font-size:.78rem;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:var(--clay)}
.lede{font-size:1.15rem;color:var(--muted)}
.motto{font-family:var(--f-display);font-style:italic;font-weight:500;font-size:1.25rem;color:var(--forest-2)}
:root[data-theme="dark"] .motto{color:var(--moss)}
@media (prefers-color-scheme:dark){:root:not([data-theme="light"]) .motto{color:var(--moss)}}

.weave{height:3px;background:var(--gold)}

/* header */
header.site{position:sticky;top:env(safe-area-inset-top,0px);z-index:20;background:var(--forest);color:var(--on-band)}
.bar{display:flex;align-items:center;justify-content:space-between;gap:1rem;padding-block:.8rem}
.brand{display:flex;align-items:center;gap:.7rem;color:var(--on-band);text-decoration:none}
.brand img{flex:none;height:54px;width:auto;background:#fff;border-radius:8px;padding:3px 5px}
.hero-grid{display:grid;grid-template-columns:1.35fr 1fr;gap:2rem;align-items:center}
.hero-grid > *{min-width:0;display:grid;gap:1.2rem}
.hero-logo{margin:0;background:#fff;border-radius:14px;padding:1rem;box-shadow:0 10px 30px rgb(0 0 0 / .25);max-width:420px;justify-self:end}
.hero-logo img{display:block;width:100%;height:auto}
@media (max-width:820px){.hero-grid{grid-template-columns:1fr}.hero-logo{justify-self:start;max-width:320px}}
.brand b{font-family:var(--f-display);font-size:1.35rem;font-weight:700;letter-spacing:.02em;display:block;line-height:1}
.brand small{display:block;font-size:.72rem;letter-spacing:.12em;text-transform:uppercase;color:var(--on-band-muted)}
nav.main ul{list-style:none;margin:0;padding:0;display:flex;flex-wrap:wrap;gap:.2rem}
nav.main a{display:block;padding:.45rem .7rem;border-radius:6px;color:var(--on-band);text-decoration:none;font-size:.95rem;font-weight:500}
nav.main a:hover{background:var(--forest-2)}
nav.main a[aria-current="page"]{background:var(--gold);color:#1d2420}
#menuBtn{display:none;background:none;border:1px solid var(--on-band-muted);color:var(--on-band);border-radius:6px;padding:.4rem .75rem;font:inherit;font-weight:600;cursor:pointer}
@media (max-width:960px){
  #menuBtn{display:block}
  nav.main{display:none;width:100%;padding-bottom:.8rem}
  nav.main.open{display:block}
  nav.main ul{flex-direction:column}
  .bar{flex-wrap:wrap}
}

/* hero */
.hero{background:var(--forest);color:var(--on-band);position:relative;overflow:hidden}
.hero .wrap{padding-block:clamp(2.5rem,7vw,5rem);display:grid;gap:1.2rem;position:relative;z-index:1}
.hero h1 span{color:var(--gold)}
.hero p{color:var(--on-band-muted);max-width:58ch;font-size:1.12rem}
.hero .eyebrow{color:var(--gold)}
.pagehead{background:var(--forest);color:var(--on-band)}
.pagehead .wrap{padding-block:2.6rem 2.2rem;display:grid;gap:.6rem}
.pagehead .eyebrow{color:var(--gold)}
.pagehead p{color:var(--on-band-muted);max-width:60ch;font-size:1.1rem}

.btns{display:flex;flex-wrap:wrap;gap:.7rem}
.btn{display:inline-block;padding:.75rem 1.2rem;border-radius:8px;font-weight:600;text-decoration:none;border:2px solid transparent;cursor:pointer;font:inherit;font-weight:600}
.btn.primary{background:var(--gold);color:#1d2420}
.btn.primary:hover{filter:brightness(1.07)}
.btn.ghost{border-color:var(--on-band-muted);color:var(--on-band)}
.btn.ghost:hover{background:var(--forest-2)}
.btn.clay{background:var(--clay);color:#fff}

section.block{padding-block:clamp(2.5rem,6vw,4.5rem)}
section.block + section.block{border-top:1px solid var(--line)}
.split{display:grid;grid-template-columns:1fr 1fr;gap:clamp(1.5rem,4vw,3.5rem);align-items:start}
.split > *{min-width:0}
@media (max-width:820px){.split{grid-template-columns:1fr}}
.stack{display:grid;gap:1.2rem}

/* facts strip */
.facts{display:grid;grid-template-columns:repeat(4,1fr);gap:1px;background:var(--line);border:1px solid var(--line);border-radius:10px;overflow:hidden}
.facts div{background:var(--surface);padding:1.1rem 1.2rem;display:grid;gap:.15rem}
.facts b{font-family:var(--f-display);font-size:1.5rem;font-weight:700;color:var(--forest-2)}
.facts span{font-size:.88rem;color:var(--muted)}
@media (max-width:820px){.facts{grid-template-columns:repeat(2,1fr)}}
:root[data-theme="dark"] .facts b{color:var(--gold)}
@media (prefers-color-scheme:dark){:root:not([data-theme="light"]) .facts b{color:var(--gold)}}

/* lists */
.tick{list-style:none;padding:0;margin:0;display:grid;gap:.55rem}
.tick li{padding-left:1.6rem;position:relative}
.tick li::before{content:"";position:absolute;left:0;top:.62em;width:.62rem;height:.62rem;background:var(--clay);transform:rotate(45deg)}

/* program grid */
.grid3{display:grid;grid-template-columns:repeat(3,1fr);gap:1.2rem}
.grid2{display:grid;grid-template-columns:repeat(2,1fr);gap:1.2rem}
@media (max-width:900px){.grid3{grid-template-columns:repeat(2,1fr)}}
@media (max-width:620px){.grid3,.grid2{grid-template-columns:1fr}}
.card{background:var(--surface);border:1px solid var(--line);border-radius:10px;padding:1.4rem;display:grid;gap:.7rem;align-content:start;min-width:0}
.card .num{font-family:var(--f-display);font-weight:700;color:var(--clay);font-size:.95rem;letter-spacing:.05em}
.card p{color:var(--muted)}
.card .tick{font-size:.95rem}

/* values */
.values{display:flex;flex-wrap:wrap;gap:.6rem;list-style:none;padding:0;margin:0}
.values li{border:1.5px solid var(--forest-2);color:var(--fg);padding:.4rem .9rem;border-radius:999px;font-weight:500;font-size:.95rem}
.mvv{display:grid;grid-template-columns:1fr 1fr;gap:1.2rem}
@media (max-width:820px){.mvv{grid-template-columns:1fr}}
.mvv .card h3{color:var(--clay)}

/* leadership */
.people{display:grid;grid-template-columns:repeat(auto-fill,minmax(230px,1fr));gap:1.2rem}
.person{background:var(--surface);border:1px solid var(--line);border-radius:10px;padding:1.3rem;display:grid;gap:.75rem;align-content:start;justify-items:start}
.avatar{width:84px;height:84px;border-radius:50%;display:grid;place-items:center;background:var(--forest);color:var(--gold);font-family:var(--f-display);font-weight:700;font-size:1.6rem;border:3px solid var(--gold)}
.person .role{font-size:.76rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:var(--clay)}
.person h3{font-size:1.15rem}
.person p{color:var(--muted);font-size:.95rem}
.group{display:grid;gap:1rem}
.group-names{display:flex;flex-wrap:wrap;gap:1rem}
.mini{display:flex;align-items:center;gap:.7rem;background:var(--surface);border:1px solid var(--line);border-radius:10px;padding:.7rem 1rem .7rem .7rem;min-width:0}
.mini .avatar{width:52px;height:52px;font-size:1.05rem;border-width:2px}
.mini b{font-weight:600}

/* membership fees */
.fee{background:var(--forest);color:var(--on-band);border-radius:12px;padding:1.6rem;display:grid;gap:1rem}
.fee table{width:100%;border-collapse:collapse;font-variant-numeric:tabular-nums}
.fee td{padding:.6rem 0;border-bottom:1px solid var(--forest-2)}
.fee td:last-child{text-align:right;font-family:var(--f-display);font-size:1.3rem;font-weight:700}
.fee tr.total td{border-bottom:none;color:var(--gold)}
.fee p{color:var(--on-band-muted);font-size:.95rem}
.fee .eyebrow{color:var(--gold)}

/* meeting callout */
.meet{display:flex;flex-wrap:wrap;gap:1.2rem;align-items:center;background:var(--surface);border:1px solid var(--line);border-left:6px solid var(--gold);border-radius:10px;padding:1.2rem 1.4rem}
.cal{flex:none;width:76px;text-align:center;border-radius:8px;overflow:hidden;border:1px solid var(--line);background:var(--bg)}
.cal .m{background:var(--clay);color:#fff;font-size:.72rem;font-weight:700;letter-spacing:.12em;padding:.2rem 0}
.cal .d{font-family:var(--f-display);font-size:2rem;font-weight:700;line-height:1.3}
.meet .txt{display:grid;gap:.15rem;min-width:0;flex:1 1 240px}
.meet .txt b{font-family:var(--f-display);font-size:1.25rem}
.meet .txt span{color:var(--muted)}
.meet.xmas{border-left-color:var(--clay)}
.meet.xmas .cal .m{background:var(--forest-2)}

/* gallery placeholders */
.gallery{display:grid;grid-template-columns:repeat(4,1fr);gap:.8rem}
@media (max-width:820px){.gallery{grid-template-columns:repeat(2,1fr)}}
.ph{aspect-ratio:4/3;max-width:100%;border-radius:8px;border:1.5px dashed var(--line);display:grid;place-items:center;text-align:center;color:var(--muted);font-size:.85rem;padding:.5rem;background:
  repeating-linear-gradient(45deg,transparent 0 10px,color-mix(in srgb,var(--moss) 10%,transparent) 10px 20px)}
.ph.wide{grid-column:span 2;aspect-ratio:8/3}
.gallery button{all:unset;cursor:pointer;display:block;border-radius:8px;overflow:hidden;aspect-ratio:3/4;max-width:100%;background:var(--line);position:relative}
.gallery button.wide{grid-column:span 2;aspect-ratio:3/2}
.gallery button:focus-visible{outline:3px solid var(--gold);outline-offset:2px}
.gallery img{width:100%;height:100%;object-fit:cover;display:block;transition:transform .3s}
.gallery button:hover img{transform:scale(1.04)}
.filters{display:flex;flex-wrap:wrap;gap:.5rem}
.chip{font:inherit;font-size:.9rem;font-weight:600;padding:.45rem .9rem;border-radius:999px;border:1.5px solid var(--line);background:var(--surface);color:var(--fg);cursor:pointer}
.chip[aria-pressed="true"]{background:var(--forest-2);border-color:var(--forest-2);color:var(--on-band)}
.feature{margin:0;display:grid;gap:.5rem}
.feature img{width:100%;height:auto;border-radius:12px;display:block}
.feature figcaption,.video figcaption{color:var(--muted);font-size:.9rem}
button.feature{all:unset;cursor:pointer;display:block;max-width:420px;justify-self:center}
button.feature img{max-height:640px;object-fit:cover}
.video{margin:0;display:grid;gap:.5rem}
.video video{width:100%;height:auto;border-radius:10px;background:#000;display:block}
/* albums */
.albums{display:grid;grid-template-columns:repeat(3,1fr);gap:1.2rem}
@media (max-width:900px){.albums{grid-template-columns:repeat(2,1fr)}}
@media (max-width:560px){.albums{grid-template-columns:1fr}}
.album{display:grid;grid-template-rows:auto 1fr;background:var(--surface);border:1px solid var(--line);border-radius:12px;overflow:hidden;color:inherit;text-decoration:none;min-width:0}
.album:hover .cover img{transform:scale(1.04)}
.album:focus-visible{outline:3px solid var(--gold);outline-offset:2px}
.cover{aspect-ratio:4/3;max-width:100%;overflow:hidden;background:var(--forest);position:relative}
.cover img{width:100%;height:100%;object-fit:cover;display:block;transition:transform .3s}
.cover.empty{display:grid;place-items:center;text-align:center;color:var(--on-band-muted);font-size:.9rem;padding:1rem}
.cover.empty b{display:block;font-family:var(--f-display);color:var(--gold);font-size:1.6rem;margin-bottom:.2rem}
.cover .count{position:absolute;right:.6rem;bottom:.6rem;background:rgb(20 12 6 / .75);color:#fbf6ee;font-size:.78rem;font-weight:600;padding:.25rem .55rem;border-radius:999px}
.album .info{padding:1rem 1.1rem 1.2rem;display:grid;gap:.25rem;align-content:start}
.album .info small{font-size:.76rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--clay)}
.album .info h3{font-size:1.15rem}
.album .info span{color:var(--muted);font-size:.92rem}
.yearhead{display:flex;align-items:baseline;gap:1rem;border-bottom:1px solid var(--line);padding-bottom:.5rem}
.yearhead h2{font-size:1.8rem}
.yearhead span{color:var(--muted);font-size:.9rem}
.back{font-weight:600;justify-self:start}
#avGrid{display:block;columns:3 260px;column-gap:.8rem}
#avGrid button{aspect-ratio:auto;margin-bottom:.8rem;break-inside:avoid;width:100%}
#avGrid img{height:auto}
.videos{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:1rem;align-items:start}
.videos video{max-height:420px;object-fit:contain}
.soon{display:grid;gap:.3rem;padding:2rem;border:1.5px dashed var(--line);border-radius:12px;text-align:center;color:var(--muted)}
.soon b{font-family:var(--f-display);font-size:1.3rem;color:var(--fg)}
.empty-note{color:var(--muted)}
.strip{display:grid;grid-template-columns:1.4fr 1.2fr .8fr .8fr;gap:.8rem;height:clamp(180px,26vw,300px)}
.strip a{border-radius:10px;overflow:hidden;display:block;min-width:0}
.strip img{width:100%;height:100%;object-fit:cover;display:block}
@media (max-width:720px){.strip{grid-template-columns:1fr 1fr;height:auto}.strip a{aspect-ratio:4/3}}
.lightbox{position:fixed;inset:0;z-index:50;background:rgb(12 8 4 / .92);display:grid;grid-template-columns:auto 1fr auto;align-items:center;gap:.5rem;padding:calc(3.5rem + env(safe-area-inset-top,0px)) max(12px,env(safe-area-inset-right,0px)) calc(1rem + env(safe-area-inset-bottom,0px)) max(12px,env(safe-area-inset-left,0px))}
.lightbox[hidden]{display:none!important}
.lightbox figure{margin:0;display:grid;gap:.6rem;justify-items:center;min-width:0;height:100%;align-content:center}
.lightbox img{max-width:100%;max-height:calc(100vh - 8rem);border-radius:8px;object-fit:contain}
.lightbox figcaption{color:#efe4d3;font-size:.95rem;text-align:center}
.lb-close{position:absolute;top:calc(.8rem + env(safe-area-inset-top,0px));right:max(12px,env(safe-area-inset-right,0px));background:#d8b26a;color:#1c140d;border:none;border-radius:6px;padding:.5rem .9rem;font:inherit;font-weight:600;cursor:pointer}
.lb-nav{background:rgb(255 255 255 / .12);color:#fff;border:none;border-radius:50%;width:48px;height:48px;font-size:2rem;line-height:1;cursor:pointer}
.lb-nav:hover{background:rgb(255 255 255 / .25)}

/* news */
.news{display:grid;gap:1rem}
.item{display:grid;grid-template-columns:180px 1fr;gap:1.2rem;background:var(--surface);border:1px solid var(--line);border-radius:10px;padding:1.3rem 1.4rem}
.item > *{min-width:0}
@media (max-width:620px){.item{grid-template-columns:1fr;gap:.4rem}}
.tag{align-self:start;justify-self:start;font-size:.75rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;padding:.3rem .65rem;border-radius:999px;background:var(--forest);color:var(--gold)}
.tag.quiet{background:transparent;border:1.5px solid var(--line);color:var(--muted)}
.item h3{margin-bottom:.3rem}
.item p{color:var(--muted)}

/* contact */
.channels{display:grid;grid-template-columns:repeat(2,1fr);gap:1.2rem}
@media (max-width:620px){.channels{grid-template-columns:1fr}}
.mailbox{background:var(--forest);color:var(--on-band);border-radius:12px;padding:1.6rem;display:grid;gap:1rem}
.mailbox .eyebrow{color:var(--gold)}
.addr{display:flex;flex-wrap:wrap;gap:.6rem;align-items:center}
.addr code{font-family:var(--f-body);font-size:1.2rem;font-weight:600;background:var(--forest-2);padding:.5rem .8rem;border-radius:6px;user-select:all;word-break:break-all;color:var(--on-band)}
.copy{background:var(--gold);color:#1d2420;border:none;border-radius:6px;padding:.55rem .9rem;font:inherit;font-weight:600;cursor:pointer}
.kv{display:grid;grid-template-columns:auto 1fr;gap:.4rem 1rem;color:var(--on-band-muted)}
.kv b{color:var(--on-band);font-weight:600}

/* CTA band */
.cta{background:var(--clay);color:#fff}
.cta .wrap{padding-block:2.6rem;display:flex;flex-wrap:wrap;gap:1.2rem;align-items:center;justify-content:space-between}
.cta h2{color:#fff;max-width:28ch}
.cta .btn{background:#fff;color:#4a2c13}

footer.site{background:var(--forest);color:var(--on-band-muted);font-size:.92rem}
footer.site .wrap{padding-block:2.4rem;display:grid;grid-template-columns:2fr 1fr 1fr;gap:2rem}
footer.site .wrap > *{min-width:0}
footer.site h4{margin:0 0 .6rem;color:var(--on-band);font-family:var(--f-display);font-size:1.05rem}
footer.site ul{list-style:none;margin:0;padding:0;display:grid;gap:.35rem}
footer.site a{color:var(--on-band-muted);text-decoration:none}
footer.site a:hover{color:var(--gold)}
footer.site .sig{font-family:var(--f-display);font-style:italic;color:var(--gold);font-size:1.05rem}
footer.site .wrap.base{display:block;border-top:1px solid var(--forest-2);padding-block:1rem;font-size:.82rem}
@media (max-width:720px){footer.site .wrap{grid-template-columns:1fr}}

.page{display:block}
[hidden]{display:none!important}
</style>
</head>
<body>

<header class="site">
  <div class="wrap bar">
    <a class="brand" href="#home" aria-label="BACDA Calgary home">
      <img src="logo.jpg" alt="" width="99" height="54">
      <span><b>BACDA</b><small>Calgary · Est. 2013</small></span>
    </a>
    <button id="menuBtn" aria-expanded="false" aria-controls="mainNav">Menu</button>
    <nav class="main" id="mainNav" aria-label="Main">
      <ul>
        <li><a href="#home">Home</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#leadership">Leadership</a></li>
        <li><a href="#programs">Programs</a></li>
        <li><a href="#events">Events</a></li>
        <li><a href="#gallery">Gallery</a></li>
        <li><a href="#membership">Membership</a></li>
        <li><a href="#news">News</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </nav>
  </div>
  <div class="weave" aria-hidden="true"></div>
</header>

<main>

<!-- HOME -->
<div class="page" data-page="home">
  <section class="hero">
    <div class="wrap hero-grid"><div>
      <span class="eyebrow">Bakossi Cultural and Development Association · Calgary, Alberta</span>
      <h1>Welcome to BACDA Calgary. <span>One heritage, one community.</span></h1>
      <p>A community built on shared heritage, cultural pride, unity and a commitment to making a positive difference, for Bakossi families and friends across Calgary and the surrounding area.</p>
      <div class="btns">
        <a class="btn primary" href="#membership">Become a member</a>
        <a class="btn ghost" href="#events">See our events</a>
      </div>
    </div>
    <figure class="hero-logo"><img src="logo.jpg" alt="BACDA Calgary logo: a traditional Bakossi thatched hut between a straw broom and a double bell, under a brown ribbon reading BACDA Calgary" width="618" height="338"></figure>
    </div>
  </section>

  <section class="block">
    <div class="wrap split">
      <div class="stack">
        <span class="eyebrow">Who we are</span>
        <h2>A home for Bakossi culture in Calgary</h2>
      </div>
      <div class="prose">
        <p>BACDA Calgary provides a platform for individuals and families to connect, celebrate their cultural identity, preserve our traditions and strengthen relationships within our community. We believe that our diversity, shared experiences and collective strengths are the foundation for building a vibrant and supportive community.</p>
        <p>Through cultural celebrations, community engagement, social activities and collaborative initiatives, we strive to create opportunities for members to connect, support one another and contribute meaningfully to the wider Calgary community.</p>
        <p>Whether you are a long-standing member, a newcomer or someone interested in learning more about our heritage and activities, you are welcome here.</p>
        <p class="motto">Together, we celebrate our roots, embrace our present and build a stronger future for generations to come.</p>
      </div>
    </div>
  </section>

  <section class="block">
    <div class="wrap stack" style="gap:1.6rem">
      <div class="facts">
        <div><b>2013</b><span>Year BACDA Calgary was founded</span></div>
        <div><b>2nd Sat.</b><span>Monthly members' meeting</span></div>
        <div><b>$70</b><span>Yearly dues, January to December</span></div>
        <div><b>6</b><span>Community program areas</span></div>
      </div>
      <div class="meet" id="nextMeetHome"></div>
      <div class="meet xmas" id="nextXmasHome" hidden></div>
    </div>
  </section>

  <section class="block">
    <div class="wrap stack" style="gap:1.4rem">
      <div class="stack" style="gap:.5rem">
        <span class="eyebrow">Our community</span>
        <h2>Moments from our gatherings</h2>
      </div>
      <div class="strip">
        <a href="#album-2022-04-gathering"><img src="photos/albums/2022-04-gathering/02.jpg" alt="BACDA men in traditional wrappers holding straw brooms" loading="lazy"></a>
        <a href="#album-2019-09-cultural-celebration"><img src="photos/albums/2019-09-cultural-celebration/01.jpg" alt="Members performing a traditional dance in matching print outfits" loading="lazy"></a>
        <a href="#album-2023-christmas-party"><img src="photos/albums/2023-christmas-party/08.jpg" alt="A child receiving a gift card at the children's Christmas party" loading="lazy"></a>
        <a href="#album-2018-09-fundraiser"><img src="photos/albums/2018-09-fundraiser/02.jpg" alt="Two members in matching traditional print dresses" loading="lazy"></a>
      </div>
      <a href="#gallery" style="font-weight:600">Browse all photo albums →</a>
    </div>
  </section>

  <section class="block">
    <div class="wrap stack" style="gap:1.6rem">
      <div class="stack" style="gap:.5rem">
        <span class="eyebrow">What we do</span>
        <h2>Five ways we serve our community</h2>
      </div>
      <div class="grid3">
        <a class="card" href="#programs" style="text-decoration:none;color:inherit"><span class="num">Culture</span><h3>Cultural preservation and promotion</h3><p>Festivals, traditional dance, language workshops and gatherings that celebrate Bakossi identity.</p></a>
        <a class="card" href="#programs" style="text-decoration:none;color:inherit"><span class="num">Newcomers</span><h3>Newcomer integration and family support</h3><p>Mentorship, networking and community connections so new families feel welcomed and supported.</p></a>
        <a class="card" href="#programs" style="text-decoration:none;color:inherit"><span class="num">Youth</span><h3>Youth empowerment and development</h3><p>Leadership, mentorship and learning that help young people embrace their heritage and their potential.</p></a>
        <a class="card" href="#programs" style="text-decoration:none;color:inherit"><span class="num">Education</span><h3>Education and community awareness</h3><p>Knowledge sharing that builds understanding of our heritage and respect across cultures.</p></a>
        <a class="card" href="#programs" style="text-decoration:none;color:inherit"><span class="num">Outreach</span><h3>Community outreach and social engagement</h3><p>Volunteer projects and social initiatives that give back to the wider Calgary community.</p></a>
        <a class="card" href="#events" style="text-decoration:none;color:inherit;background:var(--forest);border-color:var(--forest)"><span class="num" style="color:var(--gold)">Join in</span><h3 style="color:var(--on-band)">Come to our next gathering</h3><p style="color:var(--on-band-muted)">Members, families, friends and guests are all welcome at our events.</p></a>
      </div>
    </div>
  </section>
</div>

<!-- ABOUT -->
<div class="page" data-page="about" hidden>
  <section class="pagehead"><div class="wrap">
    <span class="eyebrow">About us</span>
    <h1>Bakossi Cultural and Development Association of Calgary</h1>
    <p>A non-profit bringing together people of Bakossi origin, their families and friends across Calgary and surrounding communities in Alberta.</p>
  </div></section>

  <section class="block"><div class="wrap">
    <figure class="feature"><img src="photos/albums/2022-04-gathering/01.jpg" alt="BACDA Calgary members and families outdoors in traditional Bakossi attire, some holding straw brooms" width="1024" height="774" loading="lazy"><figcaption>Members and families of BACDA Calgary in traditional attire.</figcaption></figure>
  </div></section>

  <section class="block"><div class="wrap split">
    <div class="stack"><span class="eyebrow">Who we are</span><h2>Preserving a legacy, building connection</h2></div>
    <div class="prose">
      <p>The Bakossi Cultural and Development Association of Calgary, Canada (BACDA) is a non-profit organization dedicated to bringing together people of Bakossi origin, their families, and friends across the city of Calgary and surrounding communities in the province of Alberta, Canada.</p>
      <p>BACDA provides a platform for cultural preservation, community development, mutual support and social engagement. The organization is committed to preserving Bakossi traditions, promoting cultural awareness among younger generations and strengthening relationships within the Bakossi community and the wider Canadian society.</p>
      <p>BACDA Calgary is the Calgary chapter of the association, serving as a local platform for members and friends to connect, celebrate their heritage, support one another and contribute positively to the Calgary community.</p>
      <p>We believe that our cultural identity is a valuable legacy that should be preserved, celebrated and passed on to future generations.</p>
    </div>
  </div></section>

  <section class="block"><div class="wrap split">
    <div class="stack"><span class="eyebrow">Our history</span><h2>Since 2013</h2></div>
    <div class="prose">
      <p>BACDA Calgary was established in 2013 with a shared vision of uniting people of Bakossi origin from Cameroon and their friends across Canada through cultural identity, community solidarity and collective development.</p>
      <p>Recognizing the importance of preserving our heritage while building meaningful connections in Canadian society, the association provides a common platform for members to celebrate their roots, support one another and work towards shared community goals.</p>
      <p>Through volunteer participation, cultural activities, community projects and social initiatives, BACDA continues to encourage unity and strengthen the bonds connecting Bakossi families and friends.</p>
      <p>BACDA Calgary represents this shared vision locally, creating opportunities for cultural expression, newcomer support, youth engagement and community participation within Calgary and surrounding areas.</p>
      <p class="motto">Our history is a continuing story of identity, belonging, service and togetherness.</p>
    </div>
  </div></section>

  <section class="block"><div class="wrap stack" style="gap:1.6rem">
    <div class="stack" style="gap:.5rem"><span class="eyebrow">Mission, vision and values</span><h2>What guides us</h2></div>
    <div class="mvv">
      <div class="card"><h3>Our mission</h3><p style="color:var(--fg)">To preserve and promote Bakossi cultural heritage, strengthen community bonds, support development initiatives and encourage mutual support, cultural awareness and integration within Canadian society.</p></div>
      <div class="card"><h3>Our vision</h3><p style="color:var(--fg)">To build a united, vibrant and empowered Bakossi community across Canada that proudly preserves its cultural identity, supports its members and contributes meaningfully to Canadian society.</p></div>
    </div>
    <div class="stack" style="gap:.8rem">
      <h3>Our core values</h3>
      <ul class="values">
        <li>Unity and solidarity</li><li>Cultural preservation and pride</li><li>Mutual respect and inclusion</li>
        <li>Volunteerism and service</li><li>Education and empowerment</li><li>Community development</li>
      </ul>
    </div>
  </div></section>

  <section class="block"><div class="wrap split">
    <div class="stack"><span class="eyebrow">Our commitment to Calgary</span><h2>Heritage and integration go hand in hand</h2></div>
    <div class="prose">
      <p>BACDA Calgary is committed to being an active and positive contributor to Calgary's multicultural community.</p>
      <p>Through cultural festivals, educational workshops, newcomer mentorship, youth empowerment, family support and community outreach, we seek to create an environment where people feel welcomed, connected and empowered.</p>
      <p>We recognize that preserving our heritage and integrating into Canadian society go hand in hand. Our goal is to celebrate our identity while building meaningful relationships with the wider community.</p>
      <p>Through all our activities, we strive to foster unity, cultural pride, mutual support and active community participation, strengthening ties within the Cameroonian diaspora and with Calgary's wider multicultural community.</p>
      <p class="motto">Our goal is simple: to build a connected, empowered and culturally vibrant community where everyone has an opportunity to belong, contribute and thrive.</p>
    </div>
  </div></section>
</div>

<!-- LEADERSHIP -->
<div class="page" data-page="leadership" hidden>
  <section class="pagehead"><div class="wrap">
    <span class="eyebrow">Our leadership</span>
    <h1>Volunteers who serve the community</h1>
    <p>BACDA Calgary is guided by dedicated individuals who volunteer their time, experience and leadership to advance the association's mission and objectives.</p>
  </div></section>

  <section class="block"><div class="wrap split">
    <div class="prose">
      <p>Our leadership team is committed to promoting transparency, accountability, inclusiveness and active participation among members.</p>
      <p>Working collaboratively with members, volunteers and community partners, the leadership team coordinates cultural programs, community initiatives, social activities and organizational development.</p>
    </div>
    <div class="prose">
      <p>We believe that effective leadership is built on service, collaboration and a shared commitment to the well-being of our community.</p>
      <p class="motto">Leadership is service, and our collective progress is our shared responsibility.</p>
    </div>
  </div></section>

  <section class="block"><div class="wrap stack" style="gap:2.4rem">
    <div class="stack" style="gap:1rem">
      <h2>Executive</h2>
      <div class="people" id="execGrid"></div>
    </div>
    <div class="group">
      <h2>Social and cultural coordinators</h2>
      <p style="color:var(--muted)">Coordinate cultural celebrations, social programs and events.</p>
      <div class="group-names" id="coordGrid"></div>
    </div>
    <div class="group">
      <h2>Advisers</h2>
      <p style="color:var(--muted)">Provide guidance and mentorship to the association.</p>
      <div class="group-names" id="advGrid"></div>
    </div>
    <div class="group">
      <h2>Emeritus presidents</h2>
      <p style="color:var(--muted)">Past presidents who led BACDA Calgary.</p>
      <div class="group-names" id="emGrid"></div>
    </div>
  </div></section>
</div>

<!-- PROGRAMS -->
<div class="page" data-page="programs" hidden>
  <section class="pagehead"><div class="wrap">
    <span class="eyebrow">Programs and services</span>
    <h1>Preserving heritage, creating opportunity</h1>
    <p>Our programs are designed to preserve Bakossi cultural heritage, strengthen community relationships and create opportunities for personal and collective growth.</p>
  </div></section>

  <section class="block"><div class="wrap stack" style="gap:1.6rem">
    <div class="prose"><p>Through volunteer involvement, cultural activities, educational initiatives and community support, we bring Bakossi families and friends together while encouraging meaningful participation in Canadian society.</p></div>
    <div class="grid2">
      <div class="card"><span class="num">Program 1</span><h3>Cultural preservation and promotion</h3><p>We celebrate and promote Bakossi traditions, values and cultural identity through:</p>
        <ul class="tick"><li>Cultural festivals and traditional celebrations</li><li>Traditional music, dance and cultural performances</li><li>Bakossi language preservation and learning initiatives</li><li>Cultural education and knowledge sharing between generations</li><li>Activities that encourage younger generations to appreciate their heritage</li></ul></div>
      <div class="card"><span class="num">Program 2</span><h3>Newcomer integration and family support</h3><p>We encourage a welcoming and supportive environment for Bakossi newcomers and families settling in Calgary and surrounding communities.</p>
        <ul class="tick"><li>Connecting newcomers with established community members</li><li>Mentorship, networking and information sharing</li><li>Guidance and informal support during settlement</li><li>Encouraging family connections and community participation</li><li>Sharing useful information about available community resources</li></ul></div>
      <div class="card"><span class="num">Program 3</span><h3>Youth empowerment and development</h3><p>Young people are essential to the future of our community. We encourage youth participation, leadership and personal development through:</p>
        <ul class="tick"><li>Youth engagement and mentorship opportunities</li><li>Leadership development and volunteer participation</li><li>Cultural education and intergenerational learning</li><li>Encouraging academic achievement and personal growth</li><li>Opportunities for young people to contribute their ideas and talents</li></ul></div>
      <div class="card"><span class="num">Program 4</span><h3>Education and community awareness</h3><p>We promote learning, cultural understanding and awareness within our community and the wider Canadian society through:</p>
        <ul class="tick"><li>Educational and cultural awareness activities</li><li>Knowledge sharing and community discussions</li><li>Promoting understanding of Bakossi history and traditions</li><li>Encouraging respect for cultural diversity and inclusion</li><li>Supporting opportunities for intergenerational learning</li></ul></div>
      <div class="card"><span class="num">Program 5</span><h3>Community outreach and social engagement</h3><p>We encourage members to contribute positively to Calgary and the communities in which we live through:</p>
        <ul class="tick"><li>Volunteer-driven community initiatives</li><li>Social gatherings and networking activities</li><li>Community outreach and charitable participation</li><li>Collaboration with other cultural and community organizations</li><li>Initiatives that promote unity, cooperation and mutual support</li></ul></div>
      <div class="card"><span class="num">Program 6</span><h3>Community events and networking</h3><p>We provide opportunities for members, families and friends to connect, celebrate and build lasting relationships through:</p>
        <ul class="tick"><li>Monthly general meetings and community gatherings</li><li>Cultural celebrations and special events</li><li>Family and social activities</li><li>Community networking and partnership opportunities</li><li>Activities that strengthen ties within the Bakossi and wider Cameroonian communities</li></ul></div>
    </div>
  </div></section>

  <section class="block"><div class="wrap split">
    <div class="stack"><span class="eyebrow">Get involved</span><h2>There is a place for your skills</h2></div>
    <div class="prose">
      <p>Our programs depend on the commitment, ideas and participation of our members and volunteers. Whether you are interested in cultural preservation, youth development, newcomer support or community service, there is an opportunity to contribute.</p>
      <p class="motto">Together, we can preserve our heritage, support one another and build a stronger community for future generations.</p>
      <div class="btns"><a class="btn clay" href="#contact">Volunteer with us</a></div>
    </div>
  </div></section>
</div>

<!-- EVENTS -->
<div class="page" data-page="events" hidden>
  <section class="pagehead"><div class="wrap">
    <span class="eyebrow">Events</span>
    <h1>Celebrating our heritage and connecting our community</h1>
    <p>Throughout the year we organize and take part in cultural celebrations, social gatherings, community activities and special events. Members, family friends and guests are all welcome.</p>
  </div></section>

  <section class="block"><div class="wrap stack" style="gap:1.4rem">
    <div class="stack" style="gap:.5rem"><span class="eyebrow">Upcoming</span><h2>Upcoming events</h2></div>
    <div class="meet" id="nextMeetEvents"></div>
    <div class="meet xmas" id="nextXmasEvents"></div>
    <p style="color:var(--muted);max-width:66ch">Stay connected with BACDA Calgary for announcements about upcoming cultural celebrations, meetings, social gatherings and community initiatives. New events are posted on the <a href="#news">News</a> page.</p>
  </div></section>

  <section class="block"><div class="wrap split">
    <div class="stack" style="gap:1rem">
      <span class="eyebrow">Annual tradition · December 25</span>
      <h2>Our yearly Christmas party</h2>
      <p style="color:var(--muted)">Every year on December 25, BACDA Calgary members and families come together to celebrate Christmas. The party is financed by our members, who contribute the food and a Christmas gift for every one of our children.</p>
      <ul class="tick">
        <li>Held every year on December 25</li>
        <li>Food provided through member contributions</li>
        <li>A Christmas gift for all our kids</li>
        <li>Members, families and children all welcome</li>
      </ul>
      <p style="color:var(--muted);font-size:.95rem">Contact the leadership for this year's venue and how to contribute.</p>
      <div class="btns"><a class="btn clay" href="#gallery">See photos from past parties</a></div>
    </div>
    <a class="feature" href="#album-2025-christmas-party" style="max-width:420px;justify-self:center"><img src="photos/albums/2025-christmas-party/14.jpg" alt="A child with Santa at the 2025 BACDA Christmas party" loading="lazy" style="max-height:560px;object-fit:cover"></a>
  </div></section>

  <section class="block"><div class="wrap stack" style="gap:1.6rem">
    <div class="stack" style="gap:.5rem"><span class="eyebrow">Through the year</span><h2>Our community events</h2></div>
    <div class="grid3">
      <div class="card"><h3>Monthly general meetings</h3><p>Held on the second Saturday of each month. Members receive updates on association activities, discuss community priorities, take part in decision-making and help set the direction of BACDA Calgary.</p></div>
      <div class="card"><h3>Cultural celebrations and festivals</h3><p>Events that celebrate Bakossi traditions, history and identity through traditional music, dance, attire, food and cultural performances.</p></div>
      <div class="card"><h3>Family and social gatherings</h3><p>Opportunities for members, families and friends to connect, socialize and strengthen relationships in a welcoming community environment.</p></div>
      <div class="card"><h3>Youth and community engagement</h3><p>Young people and families take part in community activities, cultural learning, mentorship and initiatives that promote leadership and belonging.</p></div>
      <div class="card"><h3>Special occasions and celebrations</h3><p>We come together to recognize milestones, celebrate achievements and support one another during significant occasions in the lives of our members.</p></div>
      <div class="card"><h3>Community outreach and fundraising</h3><p>Initiatives that encourage volunteerism, community service and collective contributions towards meaningful projects and development priorities.</p></div>
    </div>
  </div></section>

  <section class="block"><div class="wrap stack" style="gap:1.4rem">
    <div class="stack" style="gap:.5rem"><span class="eyebrow">Gallery</span><h2>Recent photo albums</h2></div>
    <p style="color:var(--muted);max-width:66ch">Every gathering gets its own album, from our Christmas parties to summer outings and monthly meetings.</p>
    <div class="albums" id="albumsTeaser"></div>
    <a class="btn clay" href="#gallery" style="justify-self:start">Browse all albums</a>
  </div></section>

  <section class="block"><div class="wrap split">
    <div class="stack" style="gap:1rem">
      <span class="eyebrow">From the archive · September 22, 2018</span>
      <h2>Fundraiser for sanitary towel banks in Kupe-Muanenguba</h2>
      <p style="color:var(--muted)">BACDA Calgary hosted a fall fundraiser in Chestermere to set up sanitary towel banks for underprivileged girls in Kupe-Muanenguba division, Cameroon. Members came out in traditional attire for an evening of music, dance and giving.</p>
      <figure class="video"><video controls preload="metadata" playsinline poster="photos/albums/2018-09-fundraiser/video-poster.jpg" width="848" height="480"><source src="photos/albums/2018-09-fundraiser/video.mp4" type="video/mp4">Your browser can't play this video.</video><figcaption>Video from the 2018 fundraiser. If it doesn't play, <a href="photos/albums/2018-09-fundraiser/video.mp4" target="_blank" rel="noopener">open the video directly</a>.</figcaption></figure>
    </div>
    <button type="button" class="feature tall" data-open="2018-09-fundraiser" aria-label="View larger: fundraiser banner"><img src="photos/albums/2018-09-fundraiser/01.jpg" alt="A BACDA member in traditional attire with a straw broom, standing beside the BACDA Calgary fundraiser banner" width="787" height="1400" loading="lazy"></button>
  </div></section>

</div>

<!-- GALLERY -->
<div class="page" data-page="gallery" hidden>
  <section class="pagehead"><div class="wrap">
    <span class="eyebrow">Photo gallery</span>
    <h1>Our gatherings, album by album</h1>
    <p>Christmas parties, summer outings, cultural celebrations and monthly meetings. Pick an album to see its photos.</p>
  </div></section>

  <section class="block" id="albumIndex"><div class="wrap stack" style="gap:1.6rem">
    <div class="filters" id="albumFilters" role="group" aria-label="Filter albums"></div>
    <div id="albumYears" class="stack" style="gap:2.4rem"></div>
  </div></section>

  <section class="block" id="albumView" hidden><div class="wrap stack" style="gap:1.4rem">
    <a href="#gallery" class="back">← All albums</a>
    <div class="stack" style="gap:.4rem">
      <span class="eyebrow" id="avMeta"></span>
      <h2 id="avTitle"></h2>
      <p id="avDesc" style="color:var(--muted);max-width:66ch"></p>
    </div>
    <div id="avVideo"></div>
    <div class="gallery" id="avGrid"></div>
    <div class="soon" id="avEmpty" hidden><b>Photos coming soon</b><span>We're gathering pictures from this event. Check back shortly.</span></div>
  </div></section>
</div>

  <div class="lightbox" id="lightbox" hidden role="dialog" aria-modal="true" aria-label="Photo viewer">
    <button type="button" class="lb-close" id="lbClose" aria-label="Close">Close ✕</button>
    <button type="button" class="lb-nav prev" id="lbPrev" aria-label="Previous photo">‹</button>
    <figure><img id="lbImg" alt=""><figcaption id="lbCap"></figcaption></figure>
    <button type="button" class="lb-nav next" id="lbNext" aria-label="Next photo">›</button>
  </div>

<!-- MEMBERSHIP -->
<div class="page" data-page="membership" hidden>
  <section class="pagehead"><div class="wrap">
    <span class="eyebrow">Membership</span>
    <h1>Be part of our community, preserve our heritage, build our future</h1>
    <p>BACDA Calgary welcomes individuals and families who share our commitment to preserving Bakossi cultural heritage, promoting unity and strengthening our community.</p>
  </div></section>

  <section class="block"><div class="wrap split">
    <div class="prose">
      <p>Membership is an opportunity to connect with fellow Bakossi people, celebrate our cultural identity, take part in community activities and contribute to initiatives that support our collective growth.</p>
      <p>Whether you are a long-standing member of the community, a newcomer to Calgary or a friend who appreciates Bakossi culture, there is a place for you here.</p>
      <h3 style="margin-top:.6rem">Who can become a member?</h3>
      <ul class="tick">
        <li>Individuals of Bakossi origin and their descendants</li>
        <li>Spouses and family members of Bakossi people</li>
        <li>Friends and supporters who share the association's vision and values</li>
        <li>Anyone interested in promoting Bakossi culture, unity and community development</li>
      </ul>
    </div>
    <div class="fee">
      <span class="eyebrow">Membership fees</span>
      <table>
        <tr><td>Yearly registration fee</td><td>$20</td></tr>
        <tr><td>Trouble fund</td><td>$50</td></tr>
        <tr class="total"><td>Total per year</td><td>$70</td></tr>
      </table>
      <p>Registration is valid from January 1 to December 31 each year. Registration for 2027 is now open; contact the Financial Secretary to renew or register.</p>
      <div class="btns"><a class="btn primary" href="#contact">Register for 2027</a></div>
    </div>
  </div></section>

  <section class="block"><div class="wrap stack" style="gap:1.6rem">
    <div class="stack" style="gap:.5rem"><span class="eyebrow">Benefits</span><h2>What membership offers</h2></div>
    <div class="grid3">
      <div class="card"><h3>Cultural connection</h3><p>Take part in cultural celebrations, traditional activities and initiatives that preserve Bakossi heritage for future generations.</p></div>
      <div class="card"><h3>Community networking</h3><p>Build meaningful relationships with individuals and families within the Bakossi and wider Cameroonian diaspora.</p></div>
      <div class="card"><h3>Social support and belonging</h3><p>Connect with a supportive community, share experiences and contribute to an environment of mutual assistance.</p></div>
      <div class="card"><h3>Community participation</h3><p>Join meetings, social gatherings, volunteer activities and community development initiatives.</p></div>
      <div class="card"><h3>Youth and family engagement</h3><p>Help younger generations learn about their heritage, develop leadership skills and take part in community life.</p></div>
      <div class="card"><h3>Leadership and volunteering</h3><p>Contribute your skills, ideas and experience through volunteer service and eligible leadership roles.</p></div>
    </div>
    <div class="card" style="background:var(--forest);border-color:var(--forest)">
      <span class="num" style="color:var(--gold)">Group insurance benefit</span>
      <p style="color:var(--on-band)">All registered members are eligible to sign up for the insurance program provided through <a href="https://app.notrerpn.org/" target="_blank" rel="noopener" style="color:var(--gold)">Retour au Pays Natal (RPN)</a>.</p>
    </div>
  </div></section>

  <section class="block"><div class="wrap split">
    <div class="stack" style="gap:1rem">
      <span class="eyebrow">Member responsibilities</span>
      <h2>A shared responsibility</h2>
      <p style="color:var(--muted)">Membership comes with a shared responsibility to uphold the values and objectives of BACDA Calgary. Members are encouraged to:</p>
      <ul class="tick">
        <li>Respect the association's bylaws, policies and guidelines</li>
        <li>Promote unity, respect and cooperation among members</li>
        <li>Take an active part in our monthly meetings and community activities</li>
        <li>Support cultural preservation and community development initiatives</li>
        <li>Treat fellow members with dignity and respect</li>
        <li>Fulfil membership obligations, including approved dues and contributions</li>
      </ul>
    </div>
    <div class="stack" style="gap:1rem">
      <span class="eyebrow">How to join</span>
      <h2>Three steps to membership</h2>
      <div class="card"><span class="num">Step 1</span><h3>Get in touch</h3><p>Email the leadership at <strong style="color:var(--fg)">bacdacalgary@gmail.com</strong> to express your interest.</p></div>
      <div class="card"><span class="num">Step 2</span><h3>Learn the details</h3><p>The leadership team will share the registration process, membership requirements and applicable fees.</p></div>
      <div class="card"><span class="num">Step 3</span><h3>Register and pay dues</h3><p>Complete registration with the Financial Secretary and join us at the next monthly meeting.</p></div>
    </div>
  </div></section>
</div>

<!-- NEWS -->
<div class="page" data-page="news" hidden>
  <section class="pagehead"><div class="wrap">
    <span class="eyebrow">News and updates</span>
    <h1>Stay informed, stay connected, stay involved</h1>
    <p>The latest announcements, community news, important notices and developments within our association.</p>
  </div></section>

  <section class="block"><div class="wrap stack" style="gap:1.4rem">
    <div class="news">
      <article class="item"><span class="tag">Announcement</span><div><h3>Membership renewal and registration for 2027 is open</h3><p>Please contact the Financial Secretary to renew or register. Dues are $20 registration plus $50 trouble fund, valid January 1 to December 31.</p></div></article>
      <article class="item"><span class="tag">Christmas</span><div><h3>Annual Christmas party: December 25</h3><p id="newsXmas">Our Christmas party is held every year on December 25. Members contribute the food and a Christmas gift for all our kids.</p></div></article>
      <article class="item"><span class="tag">Meetings</span><div><h3>Monthly meetings: second Saturday of each month</h3><p id="newsMeet">Our monthly members' meeting takes place on the second Saturday of every month.</p></div></article>
      <article class="item"><span class="tag quiet">Activities</span><div><h3>Upcoming activities and events</h3><p>No new activities have been announced yet. Check back here for cultural celebrations, social gatherings and community initiatives.</p></div></article>
    </div>
    <p style="color:var(--muted);max-width:66ch">We believe communication is essential to building a strong and united community. This page keeps members, families, friends and supporters informed about our activities, initiatives and opportunities to get involved.</p>
  </div></section>
</div>

<!-- CONTACT -->
<div class="page" data-page="contact" hidden>
  <section class="pagehead"><div class="wrap">
    <span class="eyebrow">Contact us</span>
    <h1>We'd love to hear from you</h1>
    <p>Our leadership team welcomes enquiries, suggestions, partnership opportunities and feedback from members and the wider community.</p>
  </div></section>

  <section class="block"><div class="wrap split">
    <div class="mailbox">
      <span class="eyebrow">Get in touch</span>
      <h2 style="color:var(--on-band)">Email the leadership team</h2>
      <div class="addr"><code id="email">bacdacalgary@gmail.com</code><button class="copy" id="copyBtn" type="button">Copy address</button></div>
      <p id="copyMsg" role="status" style="color:var(--on-band-muted);min-height:1.5em"></p>
      <div class="kv">
        <b>Location</b><span>Calgary, Alberta, Canada</span>
        <b>Social</b><span>Facebook: BACDA Calgary</span>
        <b>Meetings</b><span>Second Saturday of each month</span>
      </div>
    </div>
    <div class="channels">
      <div class="card"><h3>General enquiries</h3><p>Information about BACDA Calgary, our programs, activities and community initiatives.</p></div>
      <div class="card"><h3>Membership enquiries</h3><p>Eligibility, registration, annual fees and membership benefits.</p></div>
      <div class="card"><h3>Events and activities</h3><p>Upcoming events, cultural celebrations, meetings and community activities.</p></div>
      <div class="card"><h3>Partnerships and volunteering</h3><p>Individuals and organizations who want to support our mission through collaboration and volunteerism.</p></div>
    </div>
  </div></section>

  <section class="block"><div class="wrap prose">
    <span class="eyebrow">Visit or connect with our community</span>
    <p>BACDA Calgary serves the Bakossi community and friends in Calgary and surrounding areas. We encourage you to reach out, take part in our activities and become part of our growing community.</p>
    <p class="motto">We look forward to hearing from you!</p>
  </div></section>
</div>

</main>

<section class="cta" id="cta"><div class="wrap">
  <h2>Join BACDA Calgary. Connect with your roots. Grow with your community.</h2>
  <a class="btn" href="#membership">Become a member</a>
</div></section>

<footer class="site">
  <div class="weave" aria-hidden="true"></div>
  <div class="wrap">
    <div style="display:grid;gap:.6rem">
      <h4>Bakossi Cultural and Development Association of Calgary</h4>
      <p>A non-profit serving the Bakossi community and friends in Calgary and surrounding areas since 2013.</p>
      <p class="sig">One Heritage. One Community. One Shared Future.</p>
    </div>
    <div>
      <h4>Explore</h4>
      <ul><li><a href="#about">About us</a></li><li><a href="#leadership">Leadership</a></li><li><a href="#programs">Programs</a></li><li><a href="#events">Events</a></li><li><a href="#gallery">Gallery</a></li></ul>
    </div>
    <div>
      <h4>Connect</h4>
      <ul><li><a href="#membership">Membership</a></li><li><a href="#news">News</a></li><li><a href="#contact">Contact</a></li><li>bacdacalgary@gmail.com</li></ul>
    </div>
  </div>
  <div class="wrap base">© <span id="yr">2026</span> BACDA Calgary · Calgary, Alberta, Canada</div>
</footer>

<script>
(function(){
  /* ---------- leadership data ---------- */
  const exec = [
    ["President","Shellybrown Ekane","Provides overall leadership and strategic direction."],
    ["Vice President","Heritter Asongfack Epse Ngoleson","Supports the President and coordinates organizational activities."],
    ["Secretary General","Charles Ngite","Oversees administration, records and official communications."],
    ["Financial Secretary","Eldad Ebong","Manages financial records, reporting and accountability."]
  ];
  const coord = ["Alobwede Masango","Dione EdieNjume","Belinda Asahchop Epse Atabe"];
  const adv = ["Emile Enongene","Dione Mesue","Ivo Muabe","Clifford EdieNjume"];
  const em = ["Joe Atabe","Clifford EdieNjume"];
  const initials = n => { const p = n.replace(/Epse /,'').split(/\s+/); return (p[0][0] + (p[p.length-1][0]||'')).toUpperCase(); };
  const esc = s => s.replace(/[&<>"]/g,c=>({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;"}[c]));
  document.getElementById('execGrid').innerHTML = exec.map(([r,n,d]) =>
    `<div class="person"><div class="avatar" aria-hidden="true">${initials(n)}</div><span class="role">${esc(r)}</span><h3>${esc(n)}</h3><p>${esc(d)}</p></div>`).join('');
  const mini = list => list.map(n => `<div class="mini"><div class="avatar" aria-hidden="true">${initials(n)}</div><b>${esc(n)}</b></div>`).join('');
  document.getElementById('coordGrid').innerHTML = mini(coord);
  document.getElementById('advGrid').innerHTML = mini(adv);
  document.getElementById('emGrid').innerHTML = mini(em);

  /* ---------- next meeting: second Saturday of the month ---------- */
  function secondSat(y,m){ const d = new Date(y,m,1); const off = (6 - d.getDay() + 7) % 7; return new Date(y,m,1+off+7); }
  const now = new Date(); const today = new Date(now.getFullYear(),now.getMonth(),now.getDate());
  let next = secondSat(today.getFullYear(), today.getMonth());
  if (next < today) next = secondSat(today.getFullYear(), today.getMonth()+1);
  const mon = next.toLocaleDateString('en-CA',{month:'short'}).toUpperCase().replace('.','');
  const full = next.toLocaleDateString('en-CA',{weekday:'long',month:'long',day:'numeric',year:'numeric'});
  const days = Math.round((next - today)/86400000);
  const when = days===0 ? 'Today' : days===1 ? 'Tomorrow' : `In ${days} days`;
  const meetHTML = `<div class="cal" aria-hidden="true"><div class="m">${mon}</div><div class="d">${next.getDate()}</div></div>
    <div class="txt"><span class="eyebrow">Next monthly meeting · ${when}</span><b>${full}</b><span>Members' general meeting, held the second Saturday of every month. Contact the leadership for venue details.</span></div>`;
  document.getElementById('nextMeetHome').innerHTML = meetHTML;
  document.getElementById('nextMeetEvents').innerHTML = meetHTML;
  document.getElementById('newsMeet').textContent = `Our monthly members' meeting takes place on the second Saturday of every month. The next one is ${full}.`;
  document.getElementById('yr').textContent = now.getFullYear();

  /* ---------- annual Christmas party: every December 25 ---------- */
  let xmas = new Date(today.getFullYear(), 11, 25);
  if (xmas < today) xmas = new Date(today.getFullYear()+1, 11, 25);
  const xDays = Math.round((xmas - today)/86400000);
  const xWhen = xDays===0 ? 'Today' : xDays===1 ? 'Tomorrow' : `In ${xDays} days`;
  const xFull = xmas.toLocaleDateString('en-CA',{weekday:'long',month:'long',day:'numeric',year:'numeric'});
  const xmasHTML = `<div class="cal" aria-hidden="true"><div class="m">DEC</div><div class="d">25</div></div>
    <div class="txt"><span class="eyebrow">Annual Christmas party · ${xWhen}</span><b>${xFull}</b><span>Members contribute the food and a Christmas gift for all our kids. Contact the leadership for the venue.</span></div>`;
  document.getElementById('nextXmasEvents').innerHTML = xmasHTML;
  const xh = document.getElementById('nextXmasHome');
  xh.innerHTML = xmasHTML; xh.hidden = !(today.getMonth() >= 10);   /* shown on the home page in November and December */
  document.getElementById('newsXmas').textContent = `Our Christmas party is held every year on December 25. This year's is ${xFull}. Members contribute the food and a Christmas gift for all our kids.`;

  /* ---------- photo albums ----------
     To add an album: put its photos in photos/albums/<id>/ (01.jpg, 02.jpg, ...),
     then add an entry below. Newest albums show first. An album with no photos
     shows "Photos coming soon".
     category: christmas | meeting | social | culture | fundraiser            */
  const ALBUMS = [
    { id:"2026-christmas-party", title:"2026 Christmas Party", date:"2026-12-25", category:"christmas",
      location:"Calgary, Alberta", description:"Our annual December 25 Christmas party, with food from our members and a gift for every child.", photos:Array.from({length:20}, (_,i) => [String(i+1).padStart(2,'0')+".jpg", [0,1].includes(i) ? "A gift from Santa at the 2026 Christmas party" : "With Santa at the 2026 Christmas party"]) },
    { id:"2026-07-summer-bbq-sylvan-lake", title:"Summer BBQ at Sylvan Lake", date:"2026-07-25", category:"social",
      location:"Sylvan Lake, Alberta", description:"A summer day on the beach at Sylvan Lake with food, skipping rope, tug of war, dancing and plenty of fun for the kids.",
      videos:[ { src:"video-1.mp4", poster:"video-1-poster.jpg" }, { src:"video-2.mp4", poster:"video-2-poster.jpg" }, { src:"video-3.mp4", poster:"video-3-poster.jpg" } ],
      photos:[["01.jpg","Members and families at Sylvan Lake"],["02.jpg","BACDA members in their association shirts"],
        ["03.jpg","Skipping rope on the beach"],["04.jpg","Skipping rope"],["05.jpg","Taking a turn at skipping rope"],
        ["06.jpg","Cheering on the skippers"],["07.jpg","Lining up for tug of war"],["08.jpg","Tug of war"],
        ["09.jpg","Tug of war"],["10.jpg","Tug of war"],["11.jpg","Tug of war"],
        ["12.jpg","The kids at Sylvan Lake"],["13.jpg","Dancing on the beach"],["14.jpg","Dancing on the beach"]] },
    { id:"2025-christmas-party", title:"2025 Christmas Party", date:"2025-12-25", category:"christmas",
      location:"Calgary, Alberta", description:"Santa handed out a Christmas gift to every child, with food and music from our members.",
      photos:Array.from({length:17}, (_,i) => [String(i+1).padStart(2,'0')+".jpg", i===15 ? "With Santa at the Christmas party" : "A gift from Santa at the 2025 Christmas party"]) },
    { id:"2023-christmas-party", title:"2023 Christmas Party", date:"2023-12-25", category:"christmas",
      location:"Calgary, Alberta", description:"Santa visited the children's Christmas party with gifts for every child.",
      photos:["01","02","03","04","05","06","07","08","09"].map(n => [n+".jpg","Children's Christmas party"]) },
    { id:"2022-04-gathering", title:"April 2022 Gathering", date:"2022-04", category:"culture",
      location:"Calgary, Alberta", description:"Members and families came together in traditional Bakossi attire.",
      photos:[["01.jpg","Members and families in traditional attire"],["02.jpg","BACDA men in traditional wrappers with straw brooms"]] },
    { id:"2021-03-traditional-attire", title:"Traditional Attire, 2021", date:"2021-03", category:"culture",
      location:"Calgary, Alberta", description:"Wearing the Bakossi print with pride.",
      photos:[["01.jpg","A member in traditional Bakossi attire"]] },
    { id:"2019-09-cultural-celebration", title:"2019 Cultural Celebration", date:"2019-09", category:"culture",
      location:"Calgary, Alberta", description:"Traditional dance in matching print outfits.",
      photos:[["01.jpg","Traditional dance performance"],["02.jpg","Dancers in matching traditional print outfits"]] },
    { id:"2018-09-fundraiser", title:"2018 Fundraiser", date:"2018-09-22", category:"fundraiser",
      location:"Chestermere, Alberta", description:"A fall fundraiser to set up sanitary towel banks for underprivileged girls in Kupe-Muanenguba division, Cameroon.",
      video:{ src:"video.mp4", poster:"video-poster.jpg" },
      photos:[["01.jpg","A member in traditional attire beside the fundraiser banner"],["02.jpg","Members in matching traditional print dresses"]] }
  ];
  const CATS = { all:"All albums", christmas:"Christmas parties", meeting:"Monthly meetings", social:"Social outings", culture:"Cultural celebrations", fundraiser:"Fundraisers" };
  const MONTHS = ["January","February","March","April","May","June","July","August","September","October","November","December"];
  ALBUMS.forEach(a => { a.videos = a.videos || (a.video ? [a.video] : []); });
  ALBUMS.sort((x,y) => y.date.localeCompare(x.date));
  const dir = a => `photos/albums/${a.id}/`;
  const fmtDate = d => { const [y,m,day] = d.split('-').map(Number); return (day ? `${MONTHS[m-1]} ${day}, ` : m ? `${MONTHS[m-1]} ` : '') + y; };
  const card = a => {
    const n = a.photos.length;
    const cover = n ? `<div class="cover"><img src="${dir(a)}${a.cover||a.photos[0][0]}" alt="" loading="lazy"><span class="count">${n} photo${n>1?'s':''}${a.videos.length ? ' · ' + a.videos.length + ' video' + (a.videos.length>1?'s':'') : ''}</span></div>`
                    : `<div class="cover empty"><div><b>${a.date.slice(0,4)}</b>Photos coming soon</div></div>`;
    return `<a class="album" href="#album-${a.id}">${cover}<div class="info"><small>${esc(fmtDate(a.date))}</small><h3>${esc(a.title)}</h3><span>${esc(a.location||'')}</span></div></a>`;
  };
  let cat = 'all';
  function renderIndex(){
    const fl = document.getElementById('albumFilters');
    fl.innerHTML = Object.entries(CATS).map(([k,v]) => `<button type="button" class="chip" data-c="${k}" aria-pressed="${k===cat}">${v}</button>`).join('');
    const list = ALBUMS.filter(a => cat==='all' || a.category===cat);
    const years = [...new Set(list.map(a => a.date.slice(0,4)))];
    document.getElementById('albumYears').innerHTML = list.length ? years.map(y => {
      const ys = list.filter(a => a.date.startsWith(y));
      return `<div class="stack" style="gap:1rem"><div class="yearhead"><h2>${y}</h2><span>${ys.length} album${ys.length>1?'s':''}</span></div><div class="albums">${ys.map(card).join('')}</div></div>`;
    }).join('') : `<p class="empty-note">No ${CATS[cat].toLowerCase()} albums yet. Photos will appear here after the next event.</p>`;
  }
  document.getElementById('albumFilters').addEventListener('click', e => { const b = e.target.closest('[data-c]'); if (b){ cat = b.dataset.c; renderIndex(); } });
  renderIndex();
  document.getElementById('albumsTeaser').innerHTML = ALBUMS.filter(a => a.photos.length).slice(0,3).map(card).join('');

  /* album view + lightbox */
  const lb = document.getElementById('lightbox'), lbImg = document.getElementById('lbImg'), lbCap = document.getElementById('lbCap');
  let shown = [], shownAlbum = null, idx = 0, lastFocus = null;
  function renderAlbum(a){
    document.getElementById('avTitle').textContent = a.title;
    document.getElementById('avMeta').textContent = [fmtDate(a.date), a.location].filter(Boolean).join(' · ');
    document.getElementById('avDesc').textContent = a.description || '';
    document.getElementById('avVideo').innerHTML = a.videos.length ? `<div class="videos">${a.videos.map(v => `<figure class="video"><video controls preload="metadata" playsinline poster="${dir(a)}${v.poster}"><source src="${dir(a)}${v.src}" type="video/mp4"></video><figcaption><a href="${dir(a)}${v.src}" target="_blank" rel="noopener">Open video</a> if it doesn't play here.</figcaption></figure>`).join('')}</div>` : '';
    document.getElementById('avGrid').innerHTML = a.photos.map((p,i) => `<button type="button" data-i="${i}" aria-label="View larger: ${esc(p[1])}"><img src="${dir(a)}${p[0]}" alt="${esc(p[1])}" loading="lazy"></button>`).join('');
    document.getElementById('avEmpty').hidden = a.photos.length > 0;
    shownAlbum = a; shown = a.photos;
  }
  function openAt(i){ idx = (i + shown.length) % shown.length; const p = shown[idx];
    lbImg.src = dir(shownAlbum) + p[0]; lbImg.alt = p[1]; lbCap.textContent = `${p[1]} · ${idx+1} of ${shown.length}`;
    if (lb.hidden){ lastFocus = document.activeElement; lb.hidden = false; document.getElementById('lbClose').focus(); } }
  function closeLb(){ lb.hidden = true; lastFocus && lastFocus.focus(); }
  document.getElementById('avGrid').addEventListener('click', e => { const b = e.target.closest('button[data-i]'); if (b) openAt(+b.dataset.i); });
  document.querySelectorAll('[data-open]').forEach(el => el.addEventListener('click', () => {
    const a = ALBUMS.find(x => x.id === el.dataset.open); if (!a || !a.photos.length) return;
    shownAlbum = a; shown = a.photos; openAt(0); }));
  document.getElementById('lbClose').onclick = closeLb;
  document.getElementById('lbPrev').onclick = () => openAt(idx-1);
  document.getElementById('lbNext').onclick = () => openAt(idx+1);
  lb.addEventListener('click', e => { if (e.target === lb) closeLb(); });
  document.addEventListener('keydown', e => { if (lb.hidden) return;
    if (e.key==='Escape') closeLb(); else if (e.key==='ArrowRight') openAt(idx+1); else if (e.key==='ArrowLeft') openAt(idx-1); });

  /* ---------- hash routing ---------- */
  const pages = [...document.querySelectorAll('.page')];
  const names = pages.map(p => p.dataset.page);
  const links = [...document.querySelectorAll('nav.main a')];
  const nav = document.getElementById('mainNav'), btn = document.getElementById('menuBtn');
  function show(){
    let h = location.hash.slice(1);
    const album = h.startsWith('album-') ? ALBUMS.find(a => 'album-'+a.id === h) : null;
    if (album){ renderAlbum(album); h = 'gallery'; }
    else if (!names.includes(h)) h = 'home';
    document.getElementById('albumIndex').hidden = !!album;
    document.getElementById('albumView').hidden = !album;
    if (!lb.hidden) closeLb();
    pages.forEach(p => p.hidden = p.dataset.page !== h);
    links.forEach(a => a.getAttribute('href') === '#'+h ? a.setAttribute('aria-current','page') : a.removeAttribute('aria-current'));
    document.getElementById('cta').hidden = (h === 'membership');
    nav.classList.remove('open'); btn.setAttribute('aria-expanded','false');
    window.scrollTo(0,0);
  }
  window.addEventListener('hashchange', show); show();
  btn.addEventListener('click', () => { const o = nav.classList.toggle('open'); btn.setAttribute('aria-expanded', String(o)); });

  /* ---------- copy email ---------- */
  const msg = document.getElementById('copyMsg');
  document.getElementById('copyBtn').addEventListener('click', () => {
    const t = document.getElementById('email').textContent;
    const fallback = () => { const r = document.createRange(); r.selectNodeContents(document.getElementById('email')); const s = getSelection(); s.removeAllRanges(); s.addRange(r); msg.textContent = 'Address selected. Press Ctrl+C or ⌘C to copy.'; };
    try { navigator.clipboard.writeText(t).then(() => msg.textContent = 'Copied to clipboard.', fallback); } catch(e){ fallback(); }
  });
})();
</script>

</body>
</html>
