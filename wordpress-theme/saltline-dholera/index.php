<?php if ( ! defined( 'ABSPATH' ) ) { exit; } $sd_cfg = sd_config(); ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Jost:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
/* VOICE a private land house for Dholera: assured, exclusive, by appointment
   COLOUR ivory ground, emerald bands, champagne gold accent; no blue, no black; one light theme
   TYPE Cormorant Garamond display + Jost text
   LAYOUT emerald hero with a 3D model of plotted land, gold-edged raised cards, map beneath */
:root{color-scheme:light;--bg:#fbf8f1;--ink:#17352b;--mute:#5c6a61;--teal:#0e4b39;--teal2:#eef2e6;--sea:#bfe3d6;--land:#f4efe3;--line:#e3dcc9;--mag:#9a6a14;--gold:#c9a24b;--gold2:#f2e0ad;--card:#ffffff;--zr:#f6e3a8;--zi:#ddd3ea;--zc:#f3c9b5;--zk:#cfe6c8;--sh:0 1px 0 #fff inset,0 26px 50px -30px #17352b66}
*{box-sizing:border-box;min-width:0}
html{scroll-behavior:smooth;scroll-padding-top:72px}
body{margin:0;background:var(--bg);color:var(--ink);font:17px/1.6 Jost,system-ui,sans-serif;overflow-x:clip}
h1,h2,h3{font-family:"Cormorant Garamond",Georgia,serif;font-weight:600;line-height:1.05;letter-spacing:-.01em;text-wrap:balance;margin:0;font-variant-numeric:lining-nums}
h2::before{content:"";display:block;width:48px;height:3px;border-radius:2px;background:linear-gradient(90deg,var(--gold),var(--gold2));margin-bottom:16px}
h1{font-size:clamp(40px,5.6vw,72px)}
h2{font-size:clamp(32px,3.9vw,50px)}
h3{font-size:24px;font-weight:700;letter-spacing:0}
p{margin:0 0 12px}
a{color:inherit}
.wrap{max-width:1240px;margin:0 auto}
.band{padding-block:clamp(32px,5vw,72px);padding-inline:max(5vw,16px)}
.lead{font-size:18px;color:var(--mute);max-width:60ch}
.small{font-size:13px;color:var(--mute)}
.btn{display:inline-flex;align-items:center;justify-content:center;min-height:46px;padding:0 22px;border-radius:999px;border:1.5px solid currentColor;background:none;color:inherit;font:600 15px Jost,system-ui,sans-serif;text-decoration:none;cursor:pointer;white-space:nowrap}
.btn.pri{background:linear-gradient(180deg,#f0d892,#c79c3e);border-color:#b88a2e;color:#17352b;box-shadow:0 3px 0 #8f6a1c,0 16px 28px -14px #8f6a1c}
.btn.pri:active{transform:translateY(2px);box-shadow:0 1px 0 #8f6a1c}
.btn:hover{filter:brightness(1.08)}
:focus-visible{outline:3px solid var(--mag);outline-offset:2px}
.admin-bar nav{top:32px}
@media(max-width:782px){.admin-bar nav{top:46px}}
nav{position:sticky;top:0;z-index:20;background:color-mix(in srgb,var(--bg) 92%,transparent);backdrop-filter:blur(10px);border-bottom:1px solid var(--line)}
nav .wrap{display:flex;flex-wrap:wrap;align-items:center;gap:8px 24px;padding:12px max(5vw,16px)}
.logo{display:flex;align-items:center;gap:10px;font:700 27px "Cormorant Garamond",Georgia,serif;text-decoration:none;margin-right:auto}
.logo svg{width:38px;height:38px}
.links{display:flex;flex-wrap:wrap;gap:4px 18px;font-size:16px;font-weight:500}
.links a{text-decoration:none;padding:6px 0}
.links a:hover{color:var(--mag)}
.hero{background:radial-gradient(900px 520px at 82% 18%,#1f8262 0%,#1f826200 62%),linear-gradient(160deg,#0a3a2c,#0e4b39 55%,#136249);color:#fbf8f1;overflow:hidden;border-bottom:3px solid var(--gold)}
.hero h1{color:#fbf8f1}
.hero h1 em{font-style:italic;color:var(--gold2)}
.hero .lead{color:#d5e4d8}
.hero .btn:not(.pri){color:#fbf8f1;border-color:#f2e0ad99}
.tag{display:inline-flex;align-items:center;gap:10px;font-size:14px;font-weight:600;letter-spacing:.14em;text-transform:uppercase;color:var(--gold2);margin:0 0 18px}
.tag::before{content:"";width:34px;height:1px;background:var(--gold)}
.stage{position:relative;height:clamp(300px,36vw,460px);perspective:1500px}
.iso{position:absolute;left:42%;top:42%;width:min(430px,84%);aspect-ratio:5/4;display:grid;grid-template-columns:repeat(5,minmax(0,1fr));grid-template-rows:repeat(4,minmax(0,1fr));gap:9px;padding:13px;background:#0a3327;border:1.5px solid var(--gold);border-radius:8px;box-shadow:34px 46px 70px -6px #041f17b0;transform:translate(-50%,-50%) rotateX(58deg) rotateZ(38deg);transform-style:preserve-3d;animation:sway 10s ease-in-out infinite alternate}
@keyframes sway{to{transform:translate(-50%,-50%) rotateX(54deg) rotateZ(30deg)}}
.iso i{position:relative;display:block;background:#1b7557;border:1px solid #d9b76580;border-radius:2px;transform-style:preserve-3d}
.iso i.b{background:linear-gradient(135deg,#f7e7b4,#cfa448);border:0;border-radius:0;transform:translateZ(var(--h))}
.iso i.b::before{content:"";position:absolute;left:0;top:100%;width:100%;height:var(--h);background:#b08630;transform-origin:top;transform:rotateX(-90deg)}
.iso i.b::after{content:"";position:absolute;left:100%;top:0;width:var(--h);height:100%;background:#8c681d;transform-origin:left;transform:rotateY(90deg)}
.iso i.pk{background:#2a9c75;border:2px solid var(--gold2);animation:glow 2.4s ease-in-out infinite alternate}
@keyframes glow{to{background:#e2c26e;box-shadow:0 0 26px #f2e0ad}}
.fcard{position:absolute;right:0;bottom:0;width:min(280px,70%);background:#fffdf7;color:var(--ink);border:1px solid var(--gold);border-radius:14px;padding:16px 18px;box-shadow:0 30px 50px -22px #041f17}
.fcard b{display:block;font:700 21px "Cormorant Garamond",Georgia,serif;margin-bottom:6px}
.fcard ul{list-style:none;margin:0;padding:0;font-size:14.5px;display:grid;gap:5px}
.fcard li{display:flex;gap:8px;align-items:baseline}
.fcard li::before{content:"";flex:none;width:8px;height:8px;border-radius:50%;background:var(--gold)}
.tl{position:relative;margin-top:28px}
.tl svg{display:block;width:100%;height:250px}
.tl svg text{fill:#fff;stroke:none;font:600 13px Jost,system-ui,sans-serif}
.tl svg text.d{fill:#f2e0ad;font-weight:700}
.tl ol{list-style:none;margin:0;padding:0 0 0 20px;border-left:2px solid #ffffff55}
.tl li{position:relative;padding:0 0 14px 6px;font-size:16px;color:#d5e4d8}
.tl li::before{content:"";position:absolute;left:-28px;top:6px;width:12px;height:12px;border-radius:50%;background:#e2c26e;border:2px solid #0e4b39}
.tl li.pl::before{background:#0e4b39;border-color:#e2c26e}
.tl li b{color:#fff;margin-right:6px}
.wafab{position:fixed;right:max(16px,env(safe-area-inset-right));bottom:max(16px,env(safe-area-inset-bottom));z-index:30;display:flex;align-items:center;gap:8px;min-height:52px;padding:0 20px 0 16px;border-radius:999px;background:#128c4a;color:#fff;font:700 15px Jost,system-ui,sans-serif;text-decoration:none;box-shadow:0 12px 30px -10px #0008}
.wafab svg{width:24px;height:24px}
.wafab:hover{filter:brightness(1.1)}
@media(max-width:600px){.wafab span{display:none}.wafab{padding:0;width:56px;justify-content:center}}
.htop{display:grid;grid-template-columns:minmax(0,1.15fr) minmax(0,1fr);gap:24px 40px;align-items:center}
.htop .cta{display:flex;flex-wrap:wrap;gap:12px;margin-top:20px}
.figs{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;margin-top:28px}
.figs div{background:#ffffff14;border:1px solid #f2e0ad55;border-radius:14px;padding:16px 18px;box-shadow:0 1px 0 #ffffff30 inset,0 18px 30px -20px #041f17}
.figs b{display:block;font:700 clamp(28px,3vw,38px) "Cormorant Garamond",Georgia,serif;font-variant-numeric:lining-nums;color:var(--gold2);white-space:nowrap;line-height:1.1}
.figs span{font-size:14.5px;color:#d5e4d8}
.mapbox{display:grid;grid-template-columns:minmax(0,1fr) 340px;border:1px solid var(--gold);border-radius:20px;overflow:hidden;background:var(--land);box-shadow:var(--sh)}
.fig{position:relative;min-height:560px}
.fig>svg{position:absolute;inset:0;width:100%;height:100%}
svg text{font:600 13px Jost,system-ui,sans-serif;fill:var(--ink);paint-order:stroke;stroke:var(--land);stroke-width:4px}
.vt{position:absolute;left:12px;top:12px;z-index:3;display:flex;gap:4px;background:var(--card);padding:4px;border-radius:999px;border:1px solid var(--line);box-shadow:0 1px 6px #0002}
.vt .chip{border:0;min-height:38px}
#v3{position:absolute;inset:0;background:var(--land);overflow:hidden}
#v3[hidden]{display:none}
#c3{display:block;width:100%;height:100%;touch-action:none;cursor:grab}
#c3:active{cursor:grabbing}
.lbl3 span{position:absolute;left:0;top:0;font:600 12px Jost,system-ui,sans-serif;color:var(--ink);background:color-mix(in srgb,var(--card) 86%,transparent);padding:2px 7px;border-radius:6px;white-space:nowrap;pointer-events:none}
.lbl3 span.pn{background:var(--mag);color:#fff;border-radius:999px;padding:1px 7px}
.hint{position:absolute;left:12px;right:12px;bottom:10px;margin:0;font-size:13px;color:var(--mute);pointer-events:none}
.pin{cursor:pointer}
.pin:focus{outline:none}
.pin:focus circle.o,.pin:hover circle.o{stroke-width:4}
.side{border-left:1px solid var(--line);background:var(--card);display:flex;flex-direction:column}
.side .hd{padding:16px 18px;border-bottom:1px solid var(--line)}
.chips{display:flex;flex-wrap:wrap;gap:6px;margin-top:10px}
.chip{min-height:36px;padding:0 12px;border-radius:999px;border:1px solid var(--line);background:none;color:var(--ink);font:500 13px Jost,system-ui,sans-serif;cursor:pointer}
.chip[aria-pressed=true]{background:var(--teal);border-color:var(--teal);color:#fff}
.list{overflow-y:auto;max-height:470px;flex:1}
.item{display:grid;grid-template-columns:auto minmax(0,1fr) auto;gap:4px 12px;padding:14px 18px;border-bottom:1px solid var(--line);cursor:pointer;background:none;border-left:0;border-right:0;border-top:0;width:100%;text-align:left;color:inherit;font:inherit}
.item:hover,.item.on{background:var(--teal2)}
.item .th{grid-row:span 2;position:relative;width:72px;height:72px;border-radius:10px;overflow:hidden;background:var(--land);border:1px solid var(--line)}
.th img,.th svg,.sl img,.sl svg{display:block;width:100%;height:100%;object-fit:cover}
.item .n{position:absolute;left:4px;top:4px;width:24px;height:24px;border-radius:50%;background:var(--mag);color:#fff;display:grid;place-items:center;font-weight:700;font-size:12px}
.gal{position:relative;border-bottom:1px solid var(--line)}
.gal[hidden]{display:none}
.track{display:flex;overflow-x:auto;scroll-snap-type:x mandatory;scrollbar-width:none;aspect-ratio:16/10;background:var(--land)}
.track::-webkit-scrollbar{display:none}
.sl{flex:0 0 100%;scroll-snap-align:start;position:relative;margin:0}
.sl figcaption{position:absolute;left:10px;bottom:10px;right:10px;font-size:13px;font-weight:600;background:color-mix(in srgb,var(--card) 88%,transparent);padding:4px 8px;border-radius:6px}
.gnav[hidden]{display:none}
.gnav{position:absolute;top:10px;right:10px;display:flex;gap:6px}
.gnav button{width:44px;height:44px;border-radius:50%;border:0;background:var(--card);color:var(--ink);font:700 18px Jost,system-ui,sans-serif;cursor:pointer;box-shadow:0 1px 4px #0003}
.item b{font-weight:700;font-size:15px}
.item .p{font-weight:700;white-space:nowrap;text-align:right}
.item .m{font-size:13px;color:var(--mute);grid-column:2/4}
.legend{display:flex;flex-wrap:wrap;gap:6px 16px;padding:12px max(5vw,16px) 0;font-size:13px;color:var(--mute);max-width:1240px;margin:0 auto}
.legend i{display:inline-block;width:14px;height:14px;border-radius:3px;vertical-align:-2px;margin-right:6px;border:1px solid var(--line)}
.teal{background:linear-gradient(160deg,#0a3a2c,#0e4b39 60%,#136249);color:#fbf8f1}
.teal .lead,.teal .small{color:#d5e4d8}
.grid3{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:20px;margin-top:32px}
.proj{border:1px solid #f2e0ad55;border-radius:16px;padding:20px;background:#ffffff12;box-shadow:0 1px 0 #ffffff30 inset}
.tilt{transform:perspective(900px) rotateX(var(--rx,0deg)) rotateY(var(--ry,0deg)) translateZ(0);transition:transform .3s ease,box-shadow .3s ease}
.tilt.on{transition:transform .08s linear,box-shadow .3s ease;box-shadow:0 18px 40px -18px #0006}
.src{margin-top:14px;border:0;padding:0}
.src summary{font-size:15px;color:#fbf8f1}
.src ul{margin:10px 0 0;padding-left:20px;font-size:14px;color:#d5e4d8}
.src li{margin-bottom:6px}
.pt th{text-align:left;font-size:14px;color:var(--mute);font-weight:600;padding:0 0 8px;border-bottom:1px solid var(--line)}
.pt th:last-child{text-align:right}
.risk{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:18px;margin-top:28px}
.risk div{border:1px solid var(--line);border-top:3px solid var(--gold);border-radius:16px;padding:22px;background:var(--card);box-shadow:var(--sh)}
.risk h3{margin-bottom:8px}
.risk p{font-size:15px;color:var(--mute);margin:0}
.chk{display:flex;align-items:center;gap:10px;font-weight:600;font-size:14px;margin:0 0 14px;cursor:pointer}
.chk input{width:22px;height:22px;min-height:0;accent-color:var(--mag);margin:0}
@media(max-width:980px){.risk{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:600px){.risk{grid-template-columns:minmax(0,1fr)}}
.proj h3{margin-bottom:6px}
.proj .st{display:inline-block;font-size:13px;font-weight:700;color:#f2e0ad;margin-bottom:6px}
.proj p{font-size:15.5px;color:#d5e4d8;margin:0}
.two{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:48px;align-items:start}
.steps{list-style:none;padding:0;margin:20px 0 0;counter-reset:s}
.steps li{position:relative;padding:0 0 18px 48px;counter-increment:s}
.steps li::before{content:counter(s);position:absolute;left:0;top:0;width:32px;height:32px;border-radius:50%;border:0;background:linear-gradient(180deg,#f0d892,#c79c3e);color:#17352b;box-shadow:0 2px 0 #8f6a1c;display:grid;place-items:center;font-weight:700;font-size:14px}
.steps li::after{content:"";position:absolute;left:15px;top:36px;bottom:4px;width:2px;background:var(--line)}
.steps li:last-child::after{display:none}
.steps b{display:block}
.steps span{color:var(--mute);font-size:15px}
.calc{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.1fr);gap:32px;background:var(--card);border:1px solid var(--gold);box-shadow:var(--sh);border-radius:20px;padding:clamp(20px,3vw,36px);margin-top:28px}
label{display:block;font-weight:600;font-size:14px;margin:0 0 6px}
.fld{margin-bottom:18px}
.row{display:flex;justify-content:space-between;gap:12px;align-items:baseline}
.row output{font-weight:700;white-space:nowrap}
input,select,textarea{width:100%;font:16px Jost,system-ui,sans-serif;color:var(--ink);background:var(--card);border:1.5px solid var(--line);border-radius:10px;padding:11px 12px;min-height:46px}
textarea{min-height:96px;resize:vertical}
input[type=range]{padding:0;border:0;background:none;accent-color:var(--mag);min-height:32px}
.res{display:grid;gap:14px;align-content:start}
.big{font-variant-numeric:lining-nums;color:var(--teal);font:700 clamp(42px,5.4vw,60px) "Cormorant Garamond",Georgia,serif;line-height:1;white-space:nowrap}
.bars{display:grid;gap:10px;margin-top:6px}
.bar{display:grid;grid-template-columns:7.5em minmax(0,1fr) 6.5em;gap:10px;align-items:center;font-size:14px}
.bar div{position:relative;height:24px;margin-top:8px;background:var(--teal);transition:width .4s}
.bar div::before{content:"";position:absolute;left:0;right:0;top:-8px;height:8px;background:inherit;filter:brightness(1.35);transform:skewX(-45deg);transform-origin:0 100%}
.bar div::after{content:"";position:absolute;left:100%;top:0;width:8px;height:100%;background:inherit;filter:brightness(.7);transform:skewY(-45deg);transform-origin:0 0}
.bar div.g{background:var(--gold)}
.bar span:last-child{text-align:right;font-weight:700;white-space:nowrap}
table{border-collapse:collapse;width:100%;font-size:15px}
td{padding:9px 0;border-bottom:1px solid var(--line);vertical-align:top}
td:last-child{text-align:right;font-weight:700;white-space:nowrap;padding-left:12px}
details{border-bottom:1px solid var(--line);padding:14px 0}
summary{cursor:pointer;font-weight:700;font-size:17px;list-style-position:outside}
details p{margin:10px 0 0;color:var(--mute)}
.form{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:0 18px;background:#fffdf7;border:1px solid var(--gold);border-radius:20px;box-shadow:0 34px 60px -30px #041f17;padding:clamp(20px,3vw,32px)}
.form .full{grid-column:1/-1}
.seg{display:flex;gap:6px;flex-wrap:wrap}
.seg label{margin:0;flex:1}
.seg input{position:absolute;opacity:0;width:1px;height:1px}
.seg span{display:flex;align-items:center;justify-content:center;min-height:46px;border:1.5px solid var(--line);border-radius:10px;font-weight:600;cursor:pointer}
.seg input:checked+span{background:var(--teal);border-color:var(--teal);color:#fff}
.seg input:focus-visible+span{outline:3px solid var(--mag);outline-offset:2px}
.done{display:none;grid-column:1/-1;background:var(--teal2);border-radius:12px;padding:16px;margin-top:14px}
.done.on{display:block}
footer{background:#11503d;color:#c9d8cd;border-top:3px solid var(--gold)}
footer .wrap{display:grid;grid-template-columns:minmax(0,1.4fr) repeat(2,minmax(0,1fr));gap:32px}
footer h3{color:#f2e0ad;margin-bottom:10px}
footer a{color:#fff}
footer .small{color:#9db3a5}
@media(max-width:980px){.mapbox{grid-template-columns:minmax(0,1fr)}.side{border-left:0;border-top:1px solid var(--line)}.list{max-height:none}.grid3{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:980px){.figs{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:760px){.htop,.two,.calc{grid-template-columns:minmax(0,1fr)}.stage{height:320px}.fig{min-height:440px}footer .wrap{grid-template-columns:minmax(0,1fr)}}
@media(max-width:600px){.grid3,.form{grid-template-columns:minmax(0,1fr)}.links{width:100%;overflow-x:auto;flex-wrap:nowrap}.links a{flex:none}.fig{min-height:400px}.bar{grid-template-columns:6em minmax(0,1fr) 5.6em}}
@media(prefers-reduced-motion:reduce){html{scroll-behavior:auto}  .iso,.iso i.pk{animation:none}.bar div,.tilt{transition:none}.pulse{display:none}}
</style>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<nav><div class="wrap">
  <a class="logo" href="#top"><svg viewBox="0 0 40 40" aria-hidden="true"><circle cx="20" cy="20" r="19" fill="#0e4b39" stroke="#c9a24b" stroke-width="2"/><path d="M20 9l10 6-10 6-10-6z" fill="#f2e0ad"/><path d="M10 15v8l10 6v-8z" fill="#c9a24b"/><path d="M30 15v8l-10 6v-8z" fill="#9a6a14"/></svg><span class="bn">Saltline Estates</span></a>
  <div class="links"><a href="#map">Map</a><a href="#why">Why Dholera</a><a href="#buy">Buy</a><a href="#sell">Sell</a><a href="#prices">Prices</a><a href="#costs">Costs</a><a href="#risks">Risks</a><a href="#faq">FAQ</a><a href="#contact">Contact</a></div>
</div></nav>

<header class="hero" id="top"><div class="band"><div class="wrap">
  <div class="htop">
    <div>
      <p class="tag">Dholera Special Investment Region, Gujarat</p>
      <h1>Verified land in Dholera, <em>bought and sold privately</em></h1>
      <p class="lead" style="margin-top:18px">A private land house for plots in Dholera, the greenfield smart city on the Delhi–Mumbai Industrial Corridor. We check every title, town-planning scheme and zone before a plot reaches you, and we place sellers' land with serious buyers only.</p>
      <div class="cta"><a class="btn pri" href="#contact">Book a private site visit</a><a class="btn" href="#map">See plots in 3D</a></div>
    </div>
    <div class="stage" aria-hidden="true"><div class="iso" id="iso"></div>
      <div class="fcard"><b>Checked before you see it</b><ul><li>30-year title search</li><li>Final plot in the TP scheme</li><li>Zone and road width</li></ul></div>
    </div>
  </div>
  <div class="figs">
    <div><b>~920 km²</b><span>Dholera SIR, across 22 villages</span></div>
    <div><b>~100 km</b><span>from Ahmedabad by expressway</span></div>
    <div><b>22.5 km²</b><span>Activation Area, trunk infrastructure largely complete</span></div>
    <div><b>~422 km²</b><span>developable, in schemes TP1 to TP6</span></div>
  </div>
</div></div>
</header>

<section id="map" class="band"><div class="wrap">
  <div class="mapbox">
    <div class="fig" id="fig"><svg id="svg" role="img" aria-label="Schematic map of the Dholera Special Investment Region with plots for sale"></svg>
      <div id="v3" hidden><canvas id="c3" tabindex="0" aria-label="3D view of the Dholera region. Drag or use arrow keys to rotate, plus and minus to zoom."></canvas><div class="lbl3" id="lbl3"></div><p class="hint" id="hint3">Drag to rotate · scroll or pinch to zoom · tap a pillar</p></div>
      <div class="vt" role="group" aria-label="Map view"><button type="button" class="chip" data-v="2d" aria-pressed="true">2D map</button><button type="button" class="chip" data-v="3d" aria-pressed="false">3D view</button></div></div>
    <aside class="side">
      <div class="hd">
        <div class="row"><h3>Plots on the map</h3><span class="small" id="cnt"></span></div>
        <div class="chips" id="chips"></div>
        <div class="fld" style="margin:12px 0 0">
          <div class="row"><label for="bud">Budget up to</label><output id="budo"></output></div>
          <input type="range" id="bud" min="10" max="200" step="5" value="200">
        </div>
      </div>
      <div class="gal" id="gal" hidden><div class="track" id="track" tabindex="0" aria-label="Plot photos"></div><div class="gnav"><button type="button" id="gp" aria-label="Previous photo">‹</button><button type="button" id="gn" aria-label="Next photo">›</button></div></div>
      <div class="list" id="list"></div>
    </aside>
  </div>
</div>
<div class="legend">
  <span><i style="background:var(--zr)"></i>Residential</span><span><i style="background:var(--zc)"></i>City centre &amp; commercial</span><span><i style="background:var(--zi)"></i>Industrial</span><span><i style="background:var(--zk)"></i>Knowledge, recreation &amp; green</span><span><i style="background:var(--sea)"></i>Gulf of Khambhat</span><span><i style="background:var(--mag)"></i>Expressway &amp; listed plots</span>
</div>
<p class="legend" style="padding-top:6px">Schematic, not to scale.<?php if ( sd_has_samples() ) : ?> Listings marked sample are placeholders.<?php endif; ?> <a href="https://www.google.com/maps/place/Dholera,+Gujarat">Open Dholera in Google Maps</a></p>
</section>

<section id="why" class="band teal"><div class="wrap">
  <h2>Why Dholera is on every serious investor's map</h2>
  <p class="lead" style="margin-top:14px">Dholera SIR is a planned node of the Delhi–Mumbai Industrial Corridor, laid out before it was built: roads, utilities and land use are fixed by town-planning schemes, so a plot's future neighbourhood is known on the day you buy it. It is governed by DSIRDA under the Gujarat Special Investment Region Act, 2009, and developed by DICDL, a company owned 51% by Gujarat and 49% by the Centre through NICDIT. The plan provides for about 2 million residents and 8 lakh jobs at full build-out, decades away.</p>
  <div class="tl" id="tl" aria-label="Dholera milestones from 2009 to 2031"></div>
  <div class="grid3" id="proj"></div>
  <p class="small" style="margin-top:24px">Status as reported up to December 2026. Several timelines have slipped before, so we confirm the current position with you before any purchase.</p>
  <details class="src"><summary>Sources</summary><ul>
   <li><a href="https://dholera.gujarat.gov.in/faqs">Dholera SIR official portal, FAQ</a>: area, villages, developable area</li>
   <li><a href="https://nicdc.in/projects/national-industrial-corridor-development-programme/dholera-special-investment-region-gujarat">NICDC, Dholera SIR project page</a>: DMIC node, Activation Area</li>
   <li><a href="https://www.pib.gov.in/PressReleasePage.aspx?PRID=2246772&amp;reg=3&amp;lang=1">PIB, March 2026</a> and <a href="https://swarajyamag.com/news-brief/pm-modi-inaugurates-ahmedabaddholera-expressway-lays-foundation-for-key-highway-and-flyover-projects-across-gujarat">Swarajya, 31 March 2026</a>: expressway inauguration</li>
   <li><a href="https://www.devdiscourse.com/article/law-order/3876374-government-notifies-first-semiconductor-fabrication-sez-by-tata-in-dholera">Devdiscourse, April 2026</a>: semiconductor fab SEZ notified</li>
   <li><a href="https://www.trendforce.com/news/2026/07/20/news-tatas-india-fab-reportedly-to-launch-at-90nm-instead-of-28nm-commercial-production-delayed-to-mid-2028/">TrendForce, 20 July 2026</a>: fab operations expected mid-2028</li>
   <li><a href="https://english.gujaratsamachar.com/news/gujarat/first-aircraft-lands-successfully-at-under-construction-dholera-international-airport-29656371474.html">Gujarat Samachar, June 2026</a>: airport trial landing</li>
   <li><a href="https://www.constructionworld.in/transport-infrastructure/metro-rail-and-railways-infrastructure/indias-first-220-kmph-ahmedabad-dholera-rail-corridor-approved/91965">Construction World, May 2026</a>: semi-high-speed rail approved</li>
   <li><a href="https://cea.nic.in/wp-content/uploads/rpm_division/2025/02/Quarterly_Status_Report_on_Development_of_Solar_Parks__UMREPPs_in_the_Country_as_on_December2024..pdf">Central Electricity Authority, solar parks status</a>: Dholera solar park capacity</li>
   <li><a href="https://aecom.com/projects/dholera-special-investment-region/">AECOM, Dholera SIR plan</a>: population and jobs at build-out</li>
  </ul></details>
</div></section>

<section id="buy" class="band"><div class="wrap two">
  <div>
    <h2>Buying: five steps, every document checked</h2>
    <ol class="steps">
      <li><b>Brief and shortlist</b><span>Tell us your budget, horizon and purpose. We shortlist plots by zone, TP scheme, road width and distance to the Activation Area.</span></li>
      <li><b>Private site visit</b><span>Chauffeured from Ahmedabad along the expressway, with plot boundaries walked on the ground.</span></li>
      <li><b>Title and planning due diligence</b><span>7/12 and 8A extracts, 30-year title search, NA order, final-plot allotment under the TP scheme and zoning use.</span></li>
      <li><b>Agreement and registration</b><span>Draft sale deed reviewed by an independent advocate, stamp duty paid online, registration at the sub-registrar office.</span></li>
      <li><b>Mutation and handover</b><span>Name entered in revenue records, boundary demarcated, documents delivered to you in one file.</span></li>
    </ol>
  </div>
  <div id="sell">
    <h2>Selling: discreet, priced on evidence</h2>
    <ol class="steps">
      <li><b>Valuation</b><span>A written price range from recent registered deals in the same TP scheme and zone.</span></li>
      <li><b>Paper readiness</b><span>We spot gaps in title, mutation or NA status before a buyer does, and help close them.</span></li>
      <li><b>Private placement</b><span>Your plot goes to vetted buyers first, with no public listing unless you want one.</span></li>
      <li><b>Negotiation and token</b><span>We handle offers and the token agreement, with funds through banking channels only.</span></li>
      <li><b>Registration</b><span>We coordinate the deed and registration date with you and the buyer.</span></li>
    </ol>
    <a class="btn pri" href="#contact" data-intent="Sell">Get a valuation</a>
  </div>
</div></section>

<section id="prices" class="band" style="padding-top:0"><div class="wrap two">
  <div>
    <h2>What plots are asking, area by area</h2>
    <p class="lead" style="margin-top:12px">These are asking prices from brokers and property portals in 2025–26. Dholera has no public series of registered sale prices, so treat any claimed appreciation, including "10x in a decade", as a seller's claim until deeds confirm it.</p>
    <p class="small">DICDL's published rate of ₹2,750 per sq m applies to large government parcels on 99-year lease, not to private retail plots. Some listings add development charges of about ₹2,000 per sq yd on top of the quoted price.</p>
  </div>
  <div>
    <div class="scroll"><table class="pt"><thead><tr><th>Area</th><th>Asking, ₹ per sq yd</th></tr></thead><tbody>
      <tr><td>Activation Area, TP1 and TP2</td><td>11,000–15,000+</td></tr>
      <tr><td>Typical private plots in TP schemes</td><td>6,000–10,000</td></tr>
      <tr><td>Outer schemes, TP5 and TP6</td><td>3,000–5,000</td></tr>
      <tr><td>Outside the SIR boundary, nearby</td><td>4,500–9,000</td></tr>
    </tbody></table></div>
    <p class="small" style="margin-top:10px">Sources: <a href="https://www.businesstoday.in/real-estate/story/semiconductor-chip-push-airport-milestone-rising-land-prices-is-dholera-the-next-real-estate-hotspot-540558-2026-07-03">Business Today, July 2026</a>, <a href="https://housing.com/price-trends/property-rates-for-buy-in-dholera_ahmedabad-P3a87ml54qjfg5mts">Housing.com price trends</a>, <a href="https://www.constructionworld.in/urban-infrastructure/smart-cities-projects/dholera---s-land-prices-rise-tenfold-in-a-decade/74282">Construction World / PTI, May 2025</a>. Ranges vary by road frontage and final-plot status.</p>
  </div>
</div></section>

<section id="costs" class="band" style="padding-top:0"><div class="wrap">
  <h2>What a plot really costs</h2>
  <p class="lead" style="margin-top:12px">Price per square yard is only the start. Use the estimator to see the full cheque, including Gujarat stamp duty and registration.</p>
  <div class="calc">
    <div>
      <div class="fld"><div class="row"><label for="sz">Plot size</label><output id="szo"></output></div><input type="range" id="sz" min="100" max="2000" step="50" value="300"></div>
      <div class="fld"><div class="row"><label for="rt">Rate per sq yd</label><output id="rto"></output></div><input type="range" id="rt" min="2000" max="25000" step="250" value="8500"></div>
      <div class="fld"><div class="row"><label for="yr">Holding period</label><output id="yro"></output></div><input type="range" id="yr" min="1" max="15" step="1" value="7"></div>
      <div class="fld"><div class="row"><label for="gr">Assumed growth per year</label><output id="gro"></output></div><input type="range" id="gr" min="0" max="20" step="1" value="8"></div>
      <label class="chk"><input type="checkbox" id="fem"> Sole woman buyer (registration fee waived)</label>
      <p class="small">Growth is your own assumption, not a forecast. Gujarat stamp duty 4.9% and registration 1%, on the higher of deed value and jantri value; confirm at purchase.</p>
    </div>
    <div class="res">
      <div><span class="small">Total outlay today</span><div class="big" id="tot"></div></div>
      <table><tbody id="brk"></tbody></table>
      <div class="bars" id="bars"></div>
    </div>
  </div>
</div></section>

<section id="risks" class="band" style="padding-top:0"><div class="wrap">
  <h2>The risks we tell every buyer about</h2>
  <p class="lead" style="margin-top:12px">Dholera's main projects are now being built, so the risk has moved to the individual plot. These are the points we check with you before any token is paid.</p>
  <div class="risk">
    <div><h3>Flooding</h3><p>The region is low-lying land near the Gulf of Khambhat. In July 2026 heavy rain cut off a village in Dholera taluka and closed the Bagodara–Dhandhuka highway. Officials say the raised core roads stay dry; we check each plot's level and drainage.</p></div>
    <div><h3>Land lost to the TP scheme</h3><p>When an original survey plot becomes a final plot, part of it goes to roads and amenities. Policy statements have cited up to 40–50%, and it varies plot by plot. Buy the final-plot number and area, never the original.</p></div>
    <div><h3>"Inside the SIR" claims</h3><p>The authority warns that land next to the boundary is being sold as if it were inside, and that it is not party to private deals. We confirm the plot's location against the official TP scheme map.</p></div>
    <div><h3>Scams and forged papers</h3><p>Enforcement Directorate raids in October 2025 targeted a Dholera plot scheme that took about ₹2,676 crore from around 70,000 people, and police have booked forged-document plot sales. Avoid "guaranteed returns", buy-backs and unregistered projects.</p></div>
    <div><h3>Resale takes time</h3><p>Plots are not easy to sell quickly, and even brokers suggest holding for 7–10 years. Asking prices are not achieved prices. Buy what you can hold through a slow market.</p></div>
    <div><h3>Who may buy</h3><p>In Gujarat only farmers may buy agricultural land, and NRIs and OCI holders cannot buy agricultural land at all. Check NA conversion, the 7/12 extract and GujRERA registration for plotted projects.</p></div>
  </div>
  <p class="small" style="margin-top:16px">Sources: <a href="https://deshgujarat.com/2026/07/27/dholera-village-cut-off-after-bhogavo-river-swells-ndrf-leads-rescue-operation/">DeshGujarat, 27 July 2026</a>, <a href="https://deshgujarat.com/2026/07/28/bagodara-dhandhuka-highway-remains-closed-as-rainwater-inundates-stretch/">DeshGujarat, 28 July 2026</a>, <a href="https://dholera.gujarat.gov.in/">Dholera SIR official portal</a>, <a href="https://www.newsgram.com/gujarat/2025/10/16/dholera-smart-city-scam-ed-raids-nexa-evergreen">Newsgram, 16 October 2025</a>.</p>
</div></section>

<section id="faq" class="band" style="padding-top:0"><div class="wrap two">
  <div>
    <h2>Questions buyers ask first</h2>
    <p class="lead" style="margin-top:12px">Straight answers. If yours isn't here, ask us; we would rather lose a sale than sell the wrong plot.</p>
  </div>
  <div id="faqs"></div>
</div></section>

<section id="contact" class="band teal"><div class="wrap two">
  <div>
    <h2>Speak to a Dholera specialist</h2>
    <p class="lead" style="margin-top:14px">Tell us whether you are buying, selling or both. Your enquiry is saved with our desk and opens as a ready-written WhatsApp message, so you can reach us at once.</p>
    <p style="margin-top:20px"><b>Phone / WhatsApp:</b> <span class="ph"></span><br><b>Email:</b> <span class="em"></span><br><b>Office:</b> <span class="ad"></span></p>
    <?php if ( 'desk@example.com' === $sd_cfg['email'] ) : ?><p class="small">Phone, email and address shown are placeholders. Edit them in Appearance, Customize, Business details.</p><?php endif; ?>
  </div>
  <form class="form" id="frm" style="color:var(--ink)">
    <div class="fld full"><label>I want to</label><div class="seg" role="radiogroup">
      <label><input type="radio" name="intent" value="Buy" checked><span>Buy</span></label>
      <label><input type="radio" name="intent" value="Sell"><span>Sell</span></label>
      <label><input type="radio" name="intent" value="Buy and sell"><span>Both</span></label>
    </div></div>
    <div class="fld"><label for="fn">Name</label><input id="fn" name="name" required autocomplete="name"></div>
    <div class="fld"><label for="fp">Phone</label><input id="fp" name="phone" type="tel" required autocomplete="tel" placeholder="+91"></div>
    <div class="fld"><label for="ft">Plot type</label><select id="ft" name="type"><option>Residential plot</option><option>Commercial plot</option><option>Industrial plot</option><option>Agricultural land</option><option>Not sure yet</option></select></div>
    <div class="fld"><label for="fb">Budget or asking price</label><select id="fb" name="budget"><option>Under ₹25 lakh</option><option>₹25–50 lakh</option><option>₹50 lakh–1 crore</option><option>₹1–2 crore</option><option>Above ₹2 crore</option></select></div>
    <input type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-9999px;width:1px;height:1px;min-height:0;opacity:0">
    <div class="fld full"><label for="fm">Message</label><textarea id="fm" name="msg" placeholder="Plot number, TP scheme, preferred visit date"></textarea></div>
    <div class="full"><button class="btn pri" type="submit" style="width:100%">Prepare my enquiry</button></div>
    <div class="done" id="done"><p><b>Your message is ready.</b> Open it in WhatsApp to send, or copy it.<span id="ref"></span></p><div style="display:flex;flex-wrap:wrap;gap:10px"><a class="btn pri" id="wa" href="#">Open in WhatsApp</a><button class="btn" type="button" id="cp">Copy message</button></div></div>
  </form>
</div></section>

<a class="wafab" id="wafab" href="#contact" aria-label="Chat with us on WhatsApp"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3a9 9 0 0 0-7.8 13.5L3 21l4.6-1.2A9 9 0 1 0 12 3z" fill="none" stroke="#fff" stroke-width="2" stroke-linejoin="round"/><path d="M8.6 8.4c.3-.6.6-.6.9-.6h.6c.2 0 .4.1.5.4l.8 1.8c.1.2 0 .5-.1.6l-.5.6c-.1.2-.2.4 0 .6.6 1.1 1.5 2 2.6 2.6.2.1.4.1.6-.1l.6-.6c.2-.2.4-.2.6-.1l1.8.8c.3.1.4.3.4.5v.6c0 .3-.1.7-.6 1-.5.3-1.3.6-2.4.3-2.6-.7-4.9-3-5.6-5.6-.3-1.1-.1-1.9.2-2.4z" fill="#fff"/></svg><span>WhatsApp us</span></a>

<footer class="band"><div class="wrap">
  <div><h3 class="bn">Saltline Estates</h3><p>Sale and purchase of verified land in Dholera Smart City, Gujarat.</p><p class="small">Information on this site is general and not legal or investment advice. Plot availability, prices and project timelines change; verify before you buy. <?php if ( sd_has_samples() ) : ?>Plots marked sample are placeholders.<?php endif; ?></p></div>
  <div><h3>Explore</h3><p><a href="#map">Map of plots</a><br><a href="#why">Projects</a><br><a href="#costs">Cost estimator</a><br><a href="#faq">FAQ</a></p></div>
  <div><h3>Contact</h3><p><span class="ph"></span><br><span class="em"></span><br><span class="ad"></span></p></div>
</div></footer>

<script>
{
const CFG=<?php echo wp_json_encode( $sd_cfg ); ?>;
const $=s=>document.querySelector(s);
const esc=v=>String(v).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
document.querySelectorAll('.bn').forEach(e=>e.textContent=CFG.brand);
document.querySelectorAll('.ph').forEach(e=>e.textContent=CFG.phone);
document.querySelectorAll('.em').forEach(e=>e.textContent=CFG.email);
document.querySelectorAll('.ad').forEach(e=>e.textContent=CFG.addr);

const L=<?php echo wp_json_encode( sd_plots() ); ?>;
L.forEach((l,i)=>{l.id=i+1;l.v=l.sz*l.r;l.ph=l.ph||[]});
const ZC={Residential:'--zr',Commercial:'--zc',Industrial:'--zi',Agricultural:'--zk'};
const sketch=l=>{const w=Math.min(70,28+Math.sqrt(l.sz)*1.1),h=w*.62,x=50-w/2,y=34-h/2;return `<svg viewBox="0 0 100 62" preserveAspectRatio="xMidYMid slice" aria-hidden="true"><rect width="100" height="62" fill="var(--land)"/><rect x="0" y="50" width="100" height="12" fill="var(--line)"/><line x1="0" y1="56" x2="100" y2="56" stroke="var(--card)" stroke-dasharray="4 4"/><rect x="${x}" y="${y}" width="${w}" height="${h}" fill="var(${ZC[l.k]})" stroke="var(--mag)" stroke-width="1.2" stroke-dasharray="3 2"/>${[0,1].map(j=>`<rect x="${j?x+w+2:x-14}" y="${y}" width="12" height="${h}" fill="var(--line)" opacity=".6"/>`).join('')}</svg>`};
const thumb=l=>l.ph[0]?`<img src="${esc(l.ph[0])}" alt="" loading="lazy">`:sketch(l);
const inr=v=>v>=1e7?'₹'+(v/1e7).toFixed(2)+' Cr':v>=1e5?'₹'+(v/1e5).toFixed(1)+' L':'₹'+Math.round(v).toLocaleString('en-IN');
const kinds=['All','Residential','Commercial','Industrial','Agricultural'];
let kind='All',sel=null,bud=200;
$('#chips').innerHTML=kinds.map(k=>`<button class="chip" type="button" aria-pressed="${k==='All'}" data-k="${k}">${k}</button>`).join('');
const vis=()=>L.filter(l=>(kind==='All'||l.k===kind)&&l.v<=bud*1e5);

const ZN=[
 ['--zr',[[.31,.40],[.47,.38],[.49,.56],[.33,.68],[.28,.52]]],
 ['--zc',[[.47,.46],[.58,.44],[.60,.56],[.49,.58]]],
 ['--zr',[[.47,.58],[.58,.57],[.56,.66],[.46,.66]]],
 ['--zi',[[.46,.66],[.64,.62],[.61,.84],[.45,.84]]],
 ['--zk',[[.33,.68],[.46,.66],[.45,.84],[.32,.76]]],
 ['--zc',[[.50,.27],[.64,.32],[.67,.45],[.58,.44],[.50,.40]]],
 ['--zk',[[.31,.28],[.50,.25],[.50,.38],[.31,.39]]]
];
const s=$('#svg');
const draw=()=>{
 const W=s.clientWidth,H=s.clientHeight,X=v=>v*W,Y=v=>v*H,P=a=>a.map((p,i)=>(i?'L':'M')+X(p[0]).toFixed(1)+' '+Y(p[1]).toFixed(1)).join(' ')+'Z';
 const nar=W<520;
 const sea=`M${X(.66)} ${H} C${X(.66)} ${Y(.8)} ${X(.70)} ${Y(.62)} ${X(.74)} ${Y(.55)} C${X(.80)} ${Y(.45)} ${X(.90)} ${Y(.42)} ${W} ${Y(.40)} L${W} ${H}Z`;
 const sir=P([[.30,.26],[.50,.22],[.66,.30],[.70,.48],[.66,.64],[.62,.86],[.44,.86],[.30,.76],[.26,.52]]);
 let g=`<defs><pattern id="hat" width="8" height="8" patternUnits="userSpaceOnUse" patternTransform="rotate(45)"><line x1="0" y1="0" x2="0" y2="8" stroke="var(--teal)" stroke-width="2" opacity=".35"/></pattern></defs>`;
 g+=`<rect width="${W}" height="${H}" fill="var(--land)"/>`;
 for(let i=1;i<6;i++)g+=`<path d="M0 ${Y(.12*i+.05)} Q${X(.3)} ${Y(.12*i)} ${X(.6)} ${Y(.12*i+.06)} T${W} ${Y(.12*i+.02)}" fill="none" stroke="var(--line)" stroke-width="1"/>`;
 g+=`<path d="${sea}" fill="var(--sea)"/><path d="${sea}" fill="none" stroke="var(--teal)" stroke-width="1.5" opacity=".5"/>`;
 g+=ZN.map(z=>`<path d="${P(z[1])}" fill="var(${z[0]})" stroke="var(--bg)" stroke-width="2"/>`).join('');
 g+=`<path d="${P([[.47,.46],[.60,.44],[.62,.60],[.56,.68],[.46,.66]])}" fill="none" stroke="var(--teal)" stroke-width="2.5"/>`;
 g+=`<path d="${sir}" fill="none" stroke="var(--ink)" stroke-width="2" stroke-dasharray="8 6"/>`;
 g+=`<rect x="${X(.12)}" y="${Y(.62)}" width="${X(.14)}" height="${Y(.18)}" rx="8" fill="url(#hat)" stroke="var(--teal)" stroke-width="1.5"/>`;
 g+=`<path d="M${X(.24)} ${Y(.0)} L${X(.30)} ${Y(.5)} L${X(.36)} ${H}" fill="none" stroke="var(--ink)" stroke-width="2" stroke-dasharray="2 6" stroke-linecap="round"/>`;
 g+=`<path d="M${X(.92)} 0 C${X(.84)} ${Y(.18)} ${X(.70)} ${Y(.24)} ${X(.62)} ${Y(.34)} L${X(.56)} ${Y(.46)}" fill="none" stroke="var(--mag)" stroke-width="6" stroke-linecap="round"/>`;
 g+=`<path d="M${X(.92)} 0 C${X(.84)} ${Y(.18)} ${X(.70)} ${Y(.24)} ${X(.62)} ${Y(.34)} L${X(.56)} ${Y(.46)}" fill="none" stroke="#fff" stroke-width="1.5" stroke-dasharray="6 8" opacity=".8"/>`;
 const ax=X(.40),ay=Y(.17);
 g+=`<g transform="translate(${ax} ${ay}) rotate(-20)"><rect x="-46" y="-7" width="92" height="14" rx="3" fill="var(--ink)" opacity=".85"/><line x1="-38" y1="0" x2="38" y2="0" stroke="var(--land)" stroke-width="2" stroke-dasharray="8 6"/></g>`;
 const fx=X(.53),fy=Y(.76);
 g+=`<g><rect x="${fx-16}" y="${fy-14}" width="32" height="24" rx="3" fill="var(--teal)"/><rect x="${fx-10}" y="${fy-8}" width="8" height="8" fill="var(--land)"/><rect x="${fx+2}" y="${fy-8}" width="8" height="8" fill="var(--land)"/></g>`;
 const lab=(x,y,t,a='start',sz=13)=>`<text x="${x}" y="${y}" text-anchor="${a}" style="font-size:${sz}px">${esc(t)}</text>`;
 g+=lab(X(.90),Y(.05),nar?'Ahmedabad ↑':'To Ahmedabad (~100 km) ↑','end');
 g+=lab(X(.75),Y(.22),nar?'Expressway':'Ahmedabad–Dholera Expressway','middle');
 g+=lab(ax,ay-16,nar?'Airport':'Dholera International Airport','middle');
 g+=lab(fx+22,fy+4,nar?'Fab':'Semiconductor fab site');
 g+=lab(X(.19),Y(.85),'Solar park','middle');
 g+=lab(X(.85),Y(.78),'Gulf of Khambhat','middle',nar?13:15);
 g+=lab(X(.53),Y(.42),nar?'Activation Area':'Activation Area (TP2)','middle');
 g+=lab(X(.30),Y(.92),nar?'Rail ↓':'Rail corridor (planned) ↓','middle');
 g+=lab(X(.30),Y(.235),'Dholera SIR boundary','start');
 g+=vis().map(l=>{const x=X(l.x),y=Y(l.y),on=sel===l.id;return `<g class="pin" tabindex="0" role="button" aria-label="${esc(l.t)}" data-id="${l.id}">${on?`<circle class="pulse" cx="${x}" cy="${y}" r="22" fill="var(--mag)" opacity=".2"/>`:''}<circle class="o" cx="${x}" cy="${y}" r="${on?15:12}" fill="var(--mag)" stroke="var(--bg)" stroke-width="2.5"/><text x="${x}" y="${y+4.5}" text-anchor="middle" style="fill:#fff;stroke:none;font-size:12px;font-weight:700">${l.id}</text></g>`}).join('');
 const c=L.find(l=>l.id===sel&&vis().includes(l));
 if(c){const w=Math.min(250,W-24),x=Math.min(Math.max(X(c.x)-w/2,12),W-w-12),up=c.y>.5,y=up?Y(c.y)-110:Y(c.y)+24;
  g+=`<g><rect x="${x}" y="${y}" width="${w}" height="86" rx="10" fill="var(--card)" stroke="var(--line)"/><text x="${x+12}" y="${y+24}" style="stroke:none;font-size:14px">${esc(c.t.length>30?c.t.slice(0,29)+'…':c.t)}</text><text x="${x+12}" y="${y+46}" style="stroke:none;font-weight:500;fill:var(--mute)">${esc(c.z)}</text><text x="${x+12}" y="${y+70}" style="stroke:none;fill:var(--mag);font-size:15px">${esc(inr(c.v))} · ${c.sz.toLocaleString('en-IN')} sq yd</text></g>`}
 s.innerHTML=g;
};
const ro=new ResizeObserver(draw);ro.observe(s);

const list=()=>{
 const v=vis();
 $('#cnt').textContent=v.length+' of '+L.length;
 $('#budo').textContent=bud>=200?'Any':inr(bud*1e5);
 $('#list').innerHTML=v.length?v.map(l=>`<button type="button" class="item${sel===l.id?' on':''}" data-id="${l.id}"><span class="th">${thumb(l)}<span class="n">${l.id}</span></span><b>${esc(l.t)}</b><span class="p">${inr(l.v)}</span><span class="m">${esc(l.z)} · ${l.sz.toLocaleString('en-IN')} sq yd at ₹${l.r.toLocaleString('en-IN')}/sq yd<br>${esc(l.n)}</span></button>`).join(''):'<p style="padding:18px" class="small">No plots match. Raise the budget or choose another type, or ask us: most of our inventory is never listed publicly.</p>';
 gal();draw();pins3();
};
const gal=()=>{const l=L.find(x=>x.id===sel&&vis().includes(x));$('#gal').hidden=!l;if(!l)return;
 const sl=l.ph.length?l.ph.map((u,i)=>`<figure class="sl"><img src="${esc(u)}" alt="${esc(l.t)}, photo ${i+1}"><figcaption>${esc(l.t)} · ${i+1} of ${l.ph.length}</figcaption></figure>`):[`<figure class="sl">${sketch(l)}<figcaption>Plot sketch · site photos shared on request</figcaption></figure>`];
 $('#track').innerHTML=sl.join('');$('#track').scrollLeft=0;document.querySelector('.gnav').hidden=sl.length<2};
const step=d=>{const t=$('#track');t.scrollTo({left:t.scrollLeft+d*t.clientWidth,behavior:'smooth'})};
$('#gp').addEventListener('click',()=>step(-1));$('#gn').addEventListener('click',()=>step(1));
$('#track').addEventListener('keydown',e=>{if(e.key==='ArrowLeft')step(-1);if(e.key==='ArrowRight')step(1)});
const pick=id=>{sel=sel===id?null:id;fly3=true;list();const el=document.querySelector(`.item[data-id="${id}"]`);if(el&&sel)el.scrollIntoView({block:'nearest'})};
$('#chips').addEventListener('click',e=>{const b=e.target.closest('.chip');if(!b)return;kind=b.dataset.k;document.querySelectorAll('.chip').forEach(c=>c.setAttribute('aria-pressed',c===b));list()});
$('#bud').addEventListener('input',e=>{bud=+e.target.value;list()});
$('#list').addEventListener('click',e=>{const b=e.target.closest('.item');if(b)pick(+b.dataset.id)});
s.addEventListener('click',e=>{const p=e.target.closest('.pin');if(p)pick(+p.dataset.id)});
s.addEventListener('keydown',e=>{const p=e.target.closest('.pin');if(p&&(e.key==='Enter'||e.key===' ')){e.preventDefault();pick(+p.dataset.id)}});
// 3D view: zones raised with small buildings, landmarks, plots as clickable pillars.
let T3=null,on3=false,raf3=0;
let vis3=true,fly3=false;
const st3={az:.55,po:.92,d:16,gd:16,tx:0,tz:.6,gx:0,gz:.6,auto:!matchMedia('(prefers-reduced-motion: reduce)').matches};
const W3=16,H3=11,P3=(x,y)=>[(x-.5)*W3,(y-.5)*H3];
const col=v=>{const e=document.createElement('i');e.style.color=`var(${v})`;document.body.appendChild(e);const c=getComputedStyle(e).color;e.remove();return c};
const load3=()=>new Promise((ok,no)=>{if(window.THREE)return ok(window.THREE);const sc=document.createElement('script');sc.src='https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js';sc.onload=()=>window.THREE?ok(window.THREE):no();sc.onerror=no;document.head.appendChild(sc)});
const inPoly=(x,y,p)=>{let c=false;for(let i=0,j=p.length-1;i<p.length;j=i++){const [xi,yi]=p[i],[xj,yj]=p[j];if((yi>y)!==(yj>y)&&x<(xj-xi)*(y-yi)/(yj-yi)+xi)c=!c}return c};
const build3=THREE=>{
 const cv=$('#c3'),ren=new THREE.WebGLRenderer({canvas:cv,antialias:true,alpha:true});
 ren.setPixelRatio(Math.min(devicePixelRatio||1,2));
 const sc=new THREE.Scene(),cam=new THREE.PerspectiveCamera(38,1,.1,200);
 sc.add(new THREE.HemisphereLight(0xffffff,0x8a8a7a,.78));
 const sun=new THREE.DirectionalLight(0xffffff,.55);sun.position.set(-6,12,-4);sc.add(sun);
 const M=c=>new THREE.MeshLambertMaterial({color:new THREE.Color(c)});
 const C={land:col('--land'),sea:col('--sea'),teal:col('--teal'),mag:col('--mag'),ink:col('--ink'),line:col('--line'),zr:col('--zr'),zc:col('--zc'),zi:col('--zi'),zk:col('--zk')};
 const B=c=>new THREE.MeshBasicMaterial({color:new THREE.Color(c)});
 const ground=new THREE.Mesh(new THREE.PlaneGeometry(W3*1.5,H3*1.5),B(C.land));ground.rotation.x=-Math.PI/2;sc.add(ground);
 const shape=(pts,h,mat,y0=0)=>{const s=new THREE.Shape();pts.forEach(([x,y],i)=>{const [X,Z]=P3(x,y);i?s.lineTo(X,-Z):s.moveTo(X,-Z)});const g=new THREE.ExtrudeGeometry(s,{depth:h,bevelEnabled:false});g.rotateX(-Math.PI/2);const m=new THREE.Mesh(g,mat);m.position.y=y0;sc.add(m);return m};
 shape([[.66,1.25],[.66,.8],[.70,.62],[.74,.55],[.80,.45],[.90,.42],[1.25,.40],[1.25,1.25]],.02,B(new THREE.Color(C.sea).lerp(new THREE.Color(C.teal),.18)),.005);
 // zones and buildings
 let seed=7;const rnd=()=>(seed=seed*16807%2147483647)/2147483647;
 const box=new THREE.BoxGeometry(1,1,1),HT={'--zr':[.18,.5,.16],'--zc':[.45,1.9,.2],'--zi':[.22,.55,.36],'--zk':[.12,.3,.12]};
 ZN.forEach(([v,p])=>{
  const c=C[v.slice(2)];shape(p,.05,B(c));
  const xs=p.map(q=>q[0]),ys=p.map(q=>q[1]),x0=Math.min(...xs),x1=Math.max(...xs),y0=Math.min(...ys),y1=Math.max(...ys);
  const n=Math.round((x1-x0)*(y1-y0)*(v==='--zk'?900:1500)),[hmin,hmax,w]=HT[v];
  const mat=v==='--zk'?M(C.teal):M(new THREE.Color(c).multiplyScalar(.86));
  const geo=v==='--zk'?new THREE.ConeGeometry(.5,1,6):box;
  const im=new THREE.InstancedMesh(geo,mat,n),o=new THREE.Object3D();let k=0;
  for(let t=0;t<n*4&&k<n;t++){const x=x0+rnd()*(x1-x0),y=y0+rnd()*(y1-y0);if(!inPoly(x,y,p))continue;
   const [X,Z]=P3(x,y),h=hmin+rnd()**2*(hmax-hmin);o.position.set(X,.05+h/2,Z);o.scale.set(w*(.7+rnd()*.6),h,w*(.7+rnd()*.6));o.rotation.y=v==='--zi'?0:rnd()*.3;o.updateMatrix();im.setMatrixAt(k++,o.matrix)}
  im.count=k;sc.add(im)});
 // SIR boundary
 const bp=[[.30,.26],[.50,.22],[.66,.30],[.70,.48],[.66,.64],[.62,.86],[.44,.86],[.30,.76],[.26,.52],[.30,.26]].map(([x,y])=>{const [X,Z]=P3(x,y);return new THREE.Vector3(X,.09,Z)});
 const bl=new THREE.Line(new THREE.BufferGeometry().setFromPoints(bp),new THREE.LineDashedMaterial({color:new THREE.Color(C.ink),dashSize:.25,gapSize:.18}));bl.computeLineDistances();sc.add(bl);
 // expressway
 const ep=[[.92,-.05],[.86,.12],[.76,.22],[.66,.30],[.62,.36],[.56,.46]].map(([x,y])=>{const [X,Z]=P3(x,y);return new THREE.Vector3(X,.14,Z)});
 sc.add(new THREE.Mesh(new THREE.TubeGeometry(new THREE.CatmullRomCurve3(ep),80,.08,8,false),M(C.mag)));
 // rail corridor as sleepers
 const rl=new THREE.InstancedMesh(box,M(C.ink),40),ro3=new THREE.Object3D();
 for(let i=0;i<40;i++){const t=i/39,x=t<.5?.24+t*.12:.30+(t-.5)*.12,[X,Z]=P3(x,t);ro3.position.set(X,.05,Z);ro3.scale.set(.06,.05,.12);ro3.updateMatrix();rl.setMatrixAt(i,ro3.matrix)}sc.add(rl);
 // airport
 const [ax,az]=P3(.40,.17),air=new THREE.Group();
 const rw=new THREE.Mesh(box,M(C.ink));rw.scale.set(2.6,.04,.28);air.add(rw);
 const tm=new THREE.Mesh(box,M(C.line));tm.scale.set(.9,.3,.35);tm.position.set(.2,.15,.45);air.add(tm);
 const tw=new THREE.Mesh(new THREE.CylinderGeometry(.06,.08,.8,10),M(C.teal));tw.position.set(-.5,.4,.5);air.add(tw);
 air.position.set(ax,.03,az);air.rotation.y=.35;sc.add(air);
 // fab
 const [fx,fz]=P3(.53,.76),fab=new THREE.Group();
 const f1=new THREE.Mesh(box,M(C.teal));f1.scale.set(1.3,.55,.8);f1.position.y=.27;fab.add(f1);
 const f2=new THREE.Mesh(box,M(C.line));f2.scale.set(.5,.25,.5);f2.position.set(.3,.67,0);fab.add(f2);
 fab.position.set(fx,.05,fz);sc.add(fab);
 // solar park panels
 const sp=new THREE.InstancedMesh(box,M(new THREE.Color(C.teal).multiplyScalar(.55)),48),so=new THREE.Object3D();let si=0;
 for(let i=0;i<8;i++)for(let j=0;j<6;j++){const [X,Z]=P3(.13+i*.0175,.64+j*.03);so.position.set(X,.12,Z);so.rotation.set(-.5,0,0);so.scale.set(.22,.02,.24);so.updateMatrix();sp.setMatrixAt(si++,so.matrix)}sc.add(sp);
 const grp=new THREE.Group();sc.add(grp);
 T3={THREE,ren,sc,cam,grp,mPin:M(C.mag),mOn:M(C.ink),ray:new THREE.Raycaster(),lm:[
  ['To Ahmedabad ↑',.88,.04,.5],['Expressway',.74,.22,.5],['Airport',.40,.17,.9],['Semiconductor fab',.53,.76,1.1],['Solar park',.19,.71,.6],['Gulf of Khambhat',.86,.74,.3],['Activation Area',.53,.50,2.3]]};
};
const lbl3=()=>{if(!T3)return;const L3=$('#lbl3');L3.innerHTML=T3.lm.map(l=>`<span>${esc(l[0])}</span>`).join('')+vis().map(l=>`<span class="pn">${l.id}${sel===l.id?' · '+esc(inr(l.v)):''}</span>`).join('');T3.tags=[...L3.children]};
const pins3=()=>{if(!T3)return;const {THREE,grp}=T3;while(grp.children.length){const c=grp.children.pop();c.geometry.dispose()}
 vis().forEach(l=>{const on=sel===l.id,[x,z]=P3(l.x,l.y),h=on?2.6:1.5;
  const m=new THREE.Mesh(new THREE.CylinderGeometry(.06,.06,h,10),on?T3.mOn:T3.mPin);m.position.set(x,h/2,z);
  const b=new THREE.Mesh(new THREE.SphereGeometry(on?.3:.2,20,14),T3.mPin);b.position.set(x,h,z);
  m.userData.id=b.userData.id=l.id;b.userData.top=h;grp.add(m,b)});
 const c=L.find(l=>l.id===sel&&vis().includes(l));if(c&&fly3){const [x,z]=P3(c.x,c.y);st3.gx=x;st3.gz=z;st3.gd=Math.min(st3.gd,12.5)}else if(!c){st3.gx=0;st3.gz=.6;st3.gd=Math.max(st3.gd,16)}
 lbl3();if(on3&&!raf3)frame3()};
const frame3=()=>{raf3=0;if(!T3||!on3)return;const {ren,sc,cam,THREE}=T3,cv=ren.domElement,W=cv.clientWidth,H=cv.clientHeight;
 if(cv.width!==Math.round(W*ren.getPixelRatio())||cv.height!==Math.round(H*ren.getPixelRatio())){ren.setSize(W,H,false);cam.aspect=W/H;cam.updateProjectionMatrix()}
 if(st3.auto)st3.az+=.0016;
 const k=.1,mv=Math.abs(st3.gx-st3.tx)+Math.abs(st3.gz-st3.tz)+Math.abs(st3.gd-st3.d)>.01;st3.tx+=(st3.gx-st3.tx)*k;st3.tz+=(st3.gz-st3.tz)*k;st3.d+=(st3.gd-st3.d)*k;
 const d=st3.d*(W<520?1.2:1);cam.position.set(st3.tx+d*Math.sin(st3.po)*Math.sin(st3.az),d*Math.cos(st3.po),st3.tz+d*Math.sin(st3.po)*Math.cos(st3.az));cam.lookAt(st3.tx,0,st3.tz);
 ren.render(sc,cam);
 const v=new THREE.Vector3(),put=(el,x,y,z)=>{v.set(x,y,z).project(cam);const hid=v.z>1;el.style.transform=`translate(-50%,-120%) translate(${(v.x+1)/2*W}px,${(1-v.y)/2*H}px)`;el.style.opacity=hid?0:1};
 const tags=T3.tags||[],lm=T3.lm;lm.forEach((l,i)=>{const [X,Z]=P3(l[1],l[2]);put(tags[i],X,l[3],Z)});
 const pins=T3.grp.children.filter(c=>c.userData.top);pins.forEach((p,i)=>{const t=tags[lm.length+i];if(t)put(t,p.position.x,p.userData.top+.25,p.position.z)});
 if((st3.auto||mv)&&vis3)raf3=requestAnimationFrame(frame3)};
const kick3=()=>{if(!raf3)raf3=requestAnimationFrame(frame3)};
const view=async v=>{
 document.querySelectorAll('.vt .chip').forEach(b=>b.setAttribute('aria-pressed',b.dataset.v===v));
 on3=v==='3d';$('#v3').hidden=!on3;s.style.visibility=on3?'hidden':'';
 if(!on3)return;
 if(!T3){$('#hint3').textContent='Loading 3D view…';
  try{build3(await load3());$('#hint3').textContent='Drag to rotate · scroll or pinch to zoom · tap a pillar';pins3()}
  catch(e){$('#hint3').textContent='3D view is not available on this device. Showing the 2D map.';setTimeout(()=>view('2d'),2200);return}}
 kick3()};
document.querySelector('.vt').addEventListener('click',e=>{const b=e.target.closest('.chip');if(b)view(b.dataset.v)});
{
 const cv=$('#c3'),pts=new Map();let moved=0,pd=0;
 cv.addEventListener('pointerdown',e=>{cv.setPointerCapture(e.pointerId);pts.set(e.pointerId,[e.clientX,e.clientY]);moved=0;st3.auto=false});
 cv.addEventListener('pointermove',e=>{if(!pts.has(e.pointerId))return;const [px,py]=pts.get(e.pointerId),dx=e.clientX-px,dy=e.clientY-py;pts.set(e.pointerId,[e.clientX,e.clientY]);moved+=Math.abs(dx)+Math.abs(dy);
  if(pts.size===1){st3.az-=dx*.008;st3.po=Math.min(1.3,Math.max(.25,st3.po-dy*.006))}
  else{const [a,b]=[...pts.values()],dd=Math.hypot(a[0]-b[0],a[1]-b[1]);if(pd)st3.gd=Math.min(30,Math.max(7,st3.gd*pd/dd));pd=dd}
  kick3()});
 const up=e=>{pts.delete(e.pointerId);pd=0;
  if(moved<6&&T3){const r=cv.getBoundingClientRect(),m=new T3.THREE.Vector2((e.clientX-r.left)/r.width*2-1,-(e.clientY-r.top)/r.height*2+1);T3.ray.setFromCamera(m,T3.cam);const h=T3.ray.intersectObjects(T3.grp.children)[0];if(h)pick(h.object.userData.id)}};
 cv.addEventListener('pointerup',up);cv.addEventListener('pointercancel',e=>{pts.delete(e.pointerId);pd=0});
 cv.addEventListener('wheel',e=>{e.preventDefault();st3.auto=false;st3.gd=Math.min(30,Math.max(7,st3.gd*(1+e.deltaY*.001)));kick3()},{passive:false});
 cv.addEventListener('keydown',e=>{const k={ArrowLeft:()=>st3.az+=.12,ArrowRight:()=>st3.az-=.12,ArrowUp:()=>st3.po=Math.max(.25,st3.po-.08),ArrowDown:()=>st3.po=Math.min(1.3,st3.po+.08),'+':()=>st3.gd=Math.max(7,st3.gd*.9),'=':()=>st3.gd=Math.max(7,st3.gd*.9),'-':()=>st3.gd=Math.min(30,st3.gd*1.1)}[e.key];if(k){e.preventDefault();st3.auto=false;k();kick3()}});
 const ro3w=new ResizeObserver(()=>{if(on3)kick3()});ro3w.observe(cv);
 const io3=new IntersectionObserver(es=>{vis3=es[0].isIntersecting;if(vis3&&on3)kick3()});io3.observe(cv);
}

sel=L.length>1?2:(L.length?1:null);list();
view('3d');

{
 const sk=$('#sky'),iso=$('#iso');iso.innerHTML=[0,0,30,0,0,0,58,0,16,0,0,0,0,92,0,24,0,0,0,42].map((h,i)=>`<i class="${h?'b':i===7?'pk':''}" style="--h:${h}px"></i>`).join('');let sd=11;const R=()=>(sd=sd*16807%2147483647)/2147483647;
 let g='<defs><radialGradient id="sunG"><stop offset="0" stop-color="#ffe7b8" stop-opacity=".95"/><stop offset=".35" stop-color="#ffc98a" stop-opacity=".4"/><stop offset="1" stop-color="#ffc98a" stop-opacity="0"/></radialGradient><linearGradient id="seaG" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#5b7cff"/><stop offset="1" stop-color="#1a35d8"/></linearGradient><linearGradient id="twG" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#1c2fa0"/><stop offset=".55" stop-color="#14237e"/><stop offset="1" stop-color="#0d1960"/></linearGradient></defs>';
 g+='<circle cx="1215" cy="176" r="160" fill="url(#sunG)"/><circle cx="1215" cy="180" r="34" fill="#ffe2ad"/>';
 g+='<path d="M0 206 C220 194 420 200 620 192 C820 186 930 196 1040 198 V240 H0Z" fill="#0c1a6b"/>';
 g+='<path d="M1000 198 C1110 191 1300 190 1440 192 V240 H1000Z" fill="url(#seaG)"/>';
 for(let i=0;i<9;i++)g+=`<line x1="${1060+R()*330}" x2="${1080+R()*330}" y1="${200+i*4}" y2="${200+i*4}" stroke="#ffe2ad" stroke-width="1.5" opacity="${(.25+R()*.4).toFixed(2)}"/>`;
 for(let j=0;j<3;j++)for(let i=0;i<10;i++){const x=30+i*27+j*9,y=196+j*10;g+=`<polygon points="${x},${y} ${x+21},${y} ${x+25},${y+7} ${x+4},${y+7}" fill="#1f37b5" stroke="#8fa6ff" stroke-width=".6"/>`}
 g+='<g fill="#0f1c6e"><rect x="356" y="118" width="9" height="82"/><polygon points="346,118 375,118 371,104 350,104"/><rect x="350" y="98" width="21" height="6" fill="#ffd99a" opacity=".8"/><rect x="380" y="176" width="80" height="24"/></g>';
 g+='<g transform="translate(250 70) rotate(-9)" fill="#e3e8ff"><ellipse cx="0" cy="0" rx="26" ry="3.6"/><polygon points="-4,0 8,0 -6,13 -11,13"/><polygon points="-4,0 8,0 -6,-11 -11,-11"/><polygon points="-22,0 -16,0 -24,-7 -27,-7"/></g>';
 let x=470;const lit=[];
 while(x<770){const w=14+R()*20,c=1-Math.abs((x-615)/170),h=36+c*c*120*(.55+R()*.45);
  g+=`<rect x="${x.toFixed(1)}" y="${(200-h).toFixed(1)}" width="${w.toFixed(1)}" height="${h.toFixed(1)}" fill="url(#twG)"/>`;
  for(let yy=200-h+6;yy<194;yy+=8)for(let xx=x+3;xx<x+w-4;xx+=6)if(R()<.28)lit.push(`<rect x="${xx.toFixed(1)}" y="${yy.toFixed(1)}" width="2.6" height="3.4"/>`);
  x+=w+2+R()*4}
 g+=`<g fill="#ffd99a" opacity=".85">${lit.join('')}</g>`;
 g+='<g><rect x="588" y="92" width="48" height="108" fill="#2038bd"/><rect x="584" y="86" width="56" height="8" fill="#3552e6"/>'+[0,1,2,3,4,5,6,7,8,9,10,11].map(i=>`<line x1="588" x2="636" y1="${100+i*8}" y2="${100+i*8}" stroke="#9db0ff" stroke-width=".6" opacity=".6"/>`).join('')+'</g>';
 g+='<g fill="#0e1a66"><rect x="805" y="164" width="160" height="36"/><rect x="832" y="152" width="90" height="12" fill="#1a2c96"/><rect x="935" y="122" width="8" height="42"/><rect x="949" y="132" width="7" height="32"/></g><rect x="812" y="176" width="146" height="3" fill="#a9b9ff" opacity=".7"/>';
 g+='<path d="M0 240 V226 C240 214 520 230 760 222 C960 216 1200 230 1440 224 V240Z" fill="#070c2e"/>';
 g+='<path d="M-10 236 C300 216 640 238 1000 222 C1180 214 1320 222 1450 218" fill="none" stroke="#e03a12" stroke-width="6"/><path class="cars" d="M-10 236 C300 216 640 238 1000 222 C1180 214 1320 222 1450 218" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round"/>';
 if(sk)sk.innerHTML=g;
 const TL=[[2009.5,'2009','Gujarat SIR Act passed',0],[2016.1,'2016','DICDL formed',0],[2024.2,'Mar 2024','Chip fab ground-breaking',0],[2026.4,'2026','Expressway opens, fab SEZ notified, rail approved, airport trial landing',0],[2028.5,'~2028','Fab operations expected',1],[2030.7,'~2031','Ahmedabad rail target',1]];
 const tl=$('#tl');
 const dtl=()=>{const W=tl.clientWidth;
  if(W<900){tl.innerHTML='<ol>'+TL.map(t=>`<li class="${t[3]?'pl':''}"><b>${t[1]}</b>${t[2]}</li>`).join('')+'</ol>';return}
  const x0=2008,x1=2032,X=v=>16+(v-x0)/(x1-x0)*(W-32),Y=125,dn=new Date(),now=Math.min(x1,dn.getFullYear()+dn.getMonth()/12);
  let h=`<line x1="${X(x0)}" x2="${X(now)}" y1="${Y}" y2="${Y}" stroke="#e2c26e" stroke-width="3"/><line x1="${X(now)}" x2="${X(x1)}" y1="${Y}" y2="${Y}" stroke="#ffffff66" stroke-width="3" stroke-dasharray="6 6"/>`;
  for(let y=2010;y<=2032;y+=2)h+=`<line x1="${X(y)}" x2="${X(y)}" y1="${Y-4}" y2="${Y+4}" stroke="#ffffff88"/><text x="${X(y)}" y="${Y+22}" text-anchor="middle" style="font-weight:500;fill:#bcd3c3">${y}</text>`;
  h+=`<line x1="${X(now)}" x2="${X(now)}" y1="${Y-14}" y2="${Y+14}" stroke="#ffe2ad" stroke-width="2"/><text x="${X(now)}" y="${Y-20}" text-anchor="middle" style="fill:#ffe2ad">Today</text>`;
  TL.forEach((t,i)=>{const x=X(t[0]),up=i%2===0,ly=up?32:182,end=i===2||i===3||x+175>W,a=end?'end':'start',tx=end?x+4:x-4;
   const words=t[2].split(' '),lines=[];let cur='';words.forEach(w=>{if((cur+' '+w).trim().length>(i===3?34:26)){lines.push(cur.trim());cur=w}else cur+=' '+w});lines.push(cur.trim());
   h+=`<line x1="${x}" x2="${x}" y1="${up?ly+4+lines.length*16:Y+8}" y2="${up?Y-8:ly-14}" stroke="#ffffff55"/>`;
   h+=`<circle cx="${x}" cy="${Y}" r="7" fill="${t[3]?'#0e4b39':'#e2c26e'}" stroke="${t[3]?'#e2c26e':'#0e4b39'}" stroke-width="2.5"/>`;
   h+=`<text class="d" x="${tx}" y="${ly}" text-anchor="${a}">${t[1]}</text>`+lines.map((l,k)=>`<text x="${tx}" y="${ly+16+k*16}" text-anchor="${a}">${l}</text>`).join('')});
  tl.innerHTML=`<svg role="img" aria-label="Timeline of Dholera milestones">${h}</svg>`};
 const rot=new ResizeObserver(dtl);rot.observe(tl);
 $('#wafab').href='https://wa.me/'+CFG.wa+'?text='+encodeURIComponent('Hello '+CFG.brand+', I am interested in land in Dholera.');
}
const PJ=[
 ['Ahmedabad–Dholera Expressway','Open since 31 March 2026','A 109 km access-controlled road from Ahmedabad to Dholera, built at over ₹5,100 crore.'],
 ['Dholera International Airport','Under construction','A trial aircraft landed in June 2026. Commercial flights have not started, and no opening date has been announced.'],
 ['Semiconductor fab','Under construction','The ₹91,000 crore Tata Electronics–PSMC fab. India\'s first chip-fab SEZ was notified here in April 2026; commercial operations are expected around mid-2028.'],
 ['Activation Area','Largely complete','The 22.54 km² first phase, with trunk roads, the ABCD building and city operations centre, a 50 MLD water treatment plant, sewage treatment and a 400/220 kV substation.'],
 ['Solar park and clean energy','About 300 MW running','The Dholera solar park is planned at 1,000 MW, with about 300 MW commissioned. ReNew also runs a solar cell and module factory here.'],
 ['Ahmedabad–Dholera rail','Approved May 2026','A semi-high-speed line approved by the Union Cabinet, at tender stage, with completion targeted around 2030–31.']
];
$('#proj').innerHTML=PJ.map(p=>`<div class="proj"><span class="st">${p[1]}</span><h3>${p[0]}</h3><p>${p[2]}</p></div>`).join('');

const FQ=[
 ['What is a TP scheme and why does it matter?','A town-planning scheme redraws original survey plots into final plots with roads and amenities. Part of the original land is taken for roads and services, often cited at up to 40–50% and varying by plot, so always buy by the final-plot number and area, not the original survey number.'],
 ['Is the airport open, and when will the chip fab start?','Not yet, as of December 2026. A trial aircraft landed at Dholera airport in June 2026, but commercial flights have not begun. The Tata–PSMC fab is under construction, with commercial operations now expected around mid-2028.'],
 ['Which documents should I see before paying a token?','At minimum the 7/12 and 8A extracts, the title search report, the NA order if the land is converted, the TP scheme final-plot details and the seller\'s identity and power of attorney if anyone signs on their behalf.'],
 ['Is land outside the SIR boundary a good buy?','It can be cheaper, but it falls outside the planned development and often lacks NA conversion. We treat it as long-horizon land and say so plainly.'],
 ['Can NRIs buy plots in Dholera?','NRIs and OCI holders can buy residential and commercial plots but not agricultural land. Payment must come through normal banking channels. In Gujarat, agricultural land can be bought only by farmers.'],
 ['What are the costs beyond the price?','In Gujarat, stamp duty is 4.9% and the registration fee 1%, charged on the higher of the deed value and the government jantri value. The registration fee is waived when a woman is the sole owner. Add legal fees and brokerage. The estimator above shows the full figure.'],
 ['How do you charge?','A disclosed brokerage agreed in writing before any site visit. We never take an undisclosed margin on the plot price.']
];
$('#faqs').innerHTML=FQ.map((f,i)=>`<details${i?'':' open'}><summary>${f[0]}</summary><p>${f[1]}</p></details>`).join('');

const calc=()=>{
 const sz=+$('#sz').value,rt=+$('#rt').value,yr=+$('#yr').value,gr=+$('#gr').value;
 const fem=$('#fem').checked,base=sz*rt,sd=base*.049,rg=fem?0:base*.01,tot=base+sd+rg,fut=base*Math.pow(1+gr/100,yr);
 $('#szo').textContent=sz.toLocaleString('en-IN')+' sq yd';$('#rto').textContent='₹'+rt.toLocaleString('en-IN');$('#yro').textContent=yr+(yr>1?' years':' year');$('#gro').textContent=gr+'%';
 $('#tot').textContent=inr(tot);
 $('#brk').innerHTML=[['Plot price',base],['Stamp duty (4.9%)',sd],[fem?'Registration (waived)':'Registration (1%)',rg]].map(r=>`<tr><td>${r[0]}</td><td>${inr(r[1])}</td></tr>`).join('');
 const m=Math.max(tot,fut);
 $('#bars').innerHTML=`<div class="bar"><span>Outlay today</span><div style="width:${tot/m*100}%"></div><span>${inr(tot)}</span></div><div class="bar"><span>Value in ${yr} yr</span><div class="g" style="width:${fut/m*100}%"></div><span>${inr(fut)}</span></div><p class="small" style="margin:0">Illustrative only, at your assumed growth rate.</p>`;
};
['#sz','#rt','#yr','#gr','#fem'].forEach(id=>$(id).addEventListener('input',calc));calc();

if(matchMedia('(hover:hover) and (pointer:fine)').matches&&!matchMedia('(prefers-reduced-motion: reduce)').matches){
 document.querySelectorAll('.proj,.risk>div,.figs>div,.steps li').forEach(el=>{el.classList.add('tilt');
  el.addEventListener('pointermove',e=>{const r=el.getBoundingClientRect(),x=(e.clientX-r.left)/r.width-.5,y=(e.clientY-r.top)/r.height-.5;el.classList.add('on');el.style.setProperty('--ry',(x*6).toFixed(2)+'deg');el.style.setProperty('--rx',(-y*6).toFixed(2)+'deg')});
  el.addEventListener('pointerleave',()=>{el.classList.remove('on');el.style.setProperty('--ry','0deg');el.style.setProperty('--rx','0deg')})});
}
document.querySelectorAll('[data-intent]').forEach(a=>a.addEventListener('click',()=>{const r=document.querySelector(`input[name=intent][value="${a.dataset.intent}"]`);if(r)r.checked=true}));
let msg='';
$('#frm').addEventListener('submit',e=>{
 e.preventDefault();const f=new FormData(e.target);
 msg=`Hello ${CFG.brand}, I want to ${f.get('intent').toLowerCase()} in Dholera.\nName: ${f.get('name')}\nPhone: ${f.get('phone')}\nPlot type: ${f.get('type')}\nBudget: ${f.get('budget')}`+(sel?`\nInterested in plot ${sel}: ${L[sel-1].t}`:'')+(f.get('msg')?`\nNote: ${f.get('msg')}`:'');
 $('#wa').href='https://wa.me/'+CFG.wa+'?text='+encodeURIComponent(msg);
 $('#done').classList.add('on');
 if(CFG.ajax){const d=new URLSearchParams();d.set('action','sd_lead');for(const k of ['intent','name','phone','type','budget','msg','website'])d.set(k,f.get(k)||'');d.set('plot',sel?L[sel-1].t:'');
  fetch(CFG.ajax,{method:'POST',body:d}).then(x=>x.json()).then(j=>{if(j&&j.success){$('#ref').textContent=' Your reference is #'+j.data.ref+'.';msg+='\nRef: #'+j.data.ref;$('#wa').href='https://wa.me/'+CFG.wa+'?text='+encodeURIComponent(msg)}}).catch(()=>{})}
});
$('#cp').addEventListener('click',async()=>{try{await navigator.clipboard.writeText(msg);$('#cp').textContent='Copied'}catch(_){$('#cp').textContent='Copy not allowed here'}});
}
</script>
<?php wp_footer(); ?>
</body>
</html>
