<?php if ( ! defined( 'ABSPATH' ) ) { exit; } $sd_cfg = sd_config(); ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600&family=Manrope:wght@400;500;700&display=swap" rel="stylesheet">
<style>
/* VOICE occasion: a private, exclusive land brokerage; calm, confident, expert
   IDEA a surveyor's town-planning map of the Dholera SIR, the way land is really bought here
   PICTURE a large live schematic map: gulf, SIR boundary, zones, expressway, airport, fab, plots pinned
   COLOUR white / deep night ground, deep gulf teal bands, sea blue, survey magenta accent
   TYPE Fraunces display + Manrope text
   LAYOUT title across the top, map full width beneath with a listing card; phone: title, map, list */
:root{color-scheme:light dark;--bg:light-dark(#ffffff,#0b1417);--ink:light-dark(#10191d,#eef3f2);--mute:light-dark(#4d5c61,#a9b8bb);--teal:light-dark(#0b4f57,#0e5a63);--teal2:light-dark(#e3f0ef,#12262a);--sea:light-dark(#bfe3ee,#123947);--land:light-dark(#f7f5ec,#15211f);--line:light-dark(#d9e2e1,#26393c);--mag:light-dark(#c40f72,#ff4fa8);--card:light-dark(#ffffff,#111d20);--zr:light-dark(#f6e7b8,#3b3620);--zi:light-dark(#e5d6ee,#2f2639);--zc:light-dark(#f8cfc4,#41282a);--zk:light-dark(#d3ebd7,#1d3426)}
:root[data-theme=light]{color-scheme:light}
:root[data-theme=dark]{color-scheme:dark}
*{box-sizing:border-box;min-width:0}
html{scroll-behavior:smooth;scroll-padding-top:72px}
body{margin:0;background:var(--bg);color:var(--ink);font:16px/1.6 Manrope,system-ui,sans-serif;overflow-x:clip}
h1,h2,h3{font-family:Fraunces,Georgia,serif;font-weight:600;line-height:1.05;letter-spacing:-.02em;text-wrap:balance;margin:0}
h1{font-size:clamp(34px,5vw,56px)}
h2{font-size:clamp(28px,3.6vw,42px)}
h3{font-size:20px;letter-spacing:-.01em}
p{margin:0 0 12px}
a{color:inherit}
.wrap{max-width:1240px;margin:0 auto}
.band{padding-block:clamp(32px,5vw,72px);padding-inline:max(5vw,16px)}
.lead{font-size:18px;color:var(--mute);max-width:60ch}
.small{font-size:13px;color:var(--mute)}
.btn{display:inline-flex;align-items:center;justify-content:center;min-height:46px;padding:0 22px;border-radius:999px;border:1.5px solid currentColor;background:none;color:inherit;font:600 15px Manrope,sans-serif;text-decoration:none;cursor:pointer;white-space:nowrap}
.btn.pri{background:var(--mag);border-color:var(--mag);color:#fff}
.btn:hover{filter:brightness(1.08)}
:focus-visible{outline:3px solid var(--mag);outline-offset:2px}
.admin-bar nav{top:32px}
@media(max-width:782px){.admin-bar nav{top:46px}}
nav{position:sticky;top:0;z-index:20;background:color-mix(in srgb,var(--bg) 92%,transparent);backdrop-filter:blur(10px);border-bottom:1px solid var(--line)}
nav .wrap{display:flex;flex-wrap:wrap;align-items:center;gap:8px 24px;padding:12px max(5vw,16px)}
.logo{display:flex;align-items:center;gap:10px;font:600 21px Fraunces,serif;text-decoration:none;margin-right:auto}
.logo svg{width:30px;height:30px}
.links{display:flex;flex-wrap:wrap;gap:4px 18px;font-size:15px;font-weight:500}
.links a{text-decoration:none;padding:6px 0}
.links a:hover{color:var(--mag)}
.hero{padding-bottom:0}
.htop{display:grid;grid-template-columns:minmax(0,1.3fr) minmax(0,1fr);gap:24px 48px;align-items:end;margin-bottom:28px}
.htop .cta{display:flex;flex-wrap:wrap;gap:12px;margin-top:20px}
.figs{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px 24px;border-left:2px solid var(--mag);padding-left:24px}
.figs b{display:block;font:600 clamp(26px,3vw,34px) Fraunces,serif;white-space:nowrap}
.figs span{font-size:14px;color:var(--mute)}
.mapbox{display:grid;grid-template-columns:minmax(0,1fr) 340px;border:1px solid var(--line);border-radius:18px;overflow:hidden;background:var(--land)}
.fig{position:relative;min-height:560px}
.fig>svg{position:absolute;inset:0;width:100%;height:100%}
svg text{font:600 13px Manrope,sans-serif;fill:var(--ink);paint-order:stroke;stroke:var(--land);stroke-width:4px}
.pin{cursor:pointer}
.pin:focus{outline:none}
.pin:focus circle.o,.pin:hover circle.o{stroke-width:4}
.side{border-left:1px solid var(--line);background:var(--card);display:flex;flex-direction:column}
.side .hd{padding:16px 18px;border-bottom:1px solid var(--line)}
.chips{display:flex;flex-wrap:wrap;gap:6px;margin-top:10px}
.chip{min-height:36px;padding:0 12px;border-radius:999px;border:1px solid var(--line);background:none;color:var(--ink);font:500 13px Manrope,sans-serif;cursor:pointer}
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
.gnav button{width:44px;height:44px;border-radius:50%;border:0;background:var(--card);color:var(--ink);font:700 18px Manrope,sans-serif;cursor:pointer;box-shadow:0 1px 4px #0003}
.item b{font-weight:700;font-size:15px}
.item .p{font-weight:700;white-space:nowrap;text-align:right}
.item .m{font-size:13px;color:var(--mute);grid-column:2/4}
.legend{display:flex;flex-wrap:wrap;gap:6px 16px;padding:12px max(5vw,16px) 0;font-size:13px;color:var(--mute);max-width:1240px;margin:0 auto}
.legend i{display:inline-block;width:14px;height:14px;border-radius:3px;vertical-align:-2px;margin-right:6px;border:1px solid var(--line)}
.teal{background:var(--teal);color:#eef6f5}
.teal .lead,.teal .small{color:#bcd6d4}
.grid3{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:20px;margin-top:32px}
.proj{border-top:1px solid #ffffff40;padding-top:16px}
.proj h3{margin-bottom:6px}
.proj .st{display:inline-block;font-size:13px;font-weight:700;color:#ffc2e0;margin-bottom:6px}
.proj p{font-size:15px;color:#d5e6e4;margin:0}
.two{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:48px;align-items:start}
.steps{list-style:none;padding:0;margin:20px 0 0;counter-reset:s}
.steps li{position:relative;padding:0 0 18px 48px;counter-increment:s}
.steps li::before{content:counter(s);position:absolute;left:0;top:0;width:32px;height:32px;border-radius:50%;border:2px solid var(--mag);color:var(--mag);display:grid;place-items:center;font-weight:700;font-size:14px}
.steps li::after{content:"";position:absolute;left:15px;top:36px;bottom:4px;width:2px;background:var(--line)}
.steps li:last-child::after{display:none}
.steps b{display:block}
.steps span{color:var(--mute);font-size:15px}
.calc{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.1fr);gap:32px;background:var(--teal2);border-radius:18px;padding:clamp(20px,3vw,36px);margin-top:28px}
label{display:block;font-weight:600;font-size:14px;margin:0 0 6px}
.fld{margin-bottom:18px}
.row{display:flex;justify-content:space-between;gap:12px;align-items:baseline}
.row output{font-weight:700;white-space:nowrap}
input,select,textarea{width:100%;font:16px Manrope,sans-serif;color:var(--ink);background:var(--card);border:1.5px solid var(--line);border-radius:10px;padding:11px 12px;min-height:46px}
textarea{min-height:96px;resize:vertical}
input[type=range]{padding:0;border:0;background:none;accent-color:var(--mag);min-height:32px}
.res{display:grid;gap:14px;align-content:start}
.big{font:600 clamp(36px,5vw,52px) Fraunces,serif;line-height:1;white-space:nowrap}
.bars{display:grid;gap:10px;margin-top:6px}
.bar{display:grid;grid-template-columns:7.5em minmax(0,1fr) 6.5em;gap:10px;align-items:center;font-size:14px}
.bar div{height:26px;border-radius:6px;background:var(--teal);transition:width .4s}
.bar div.g{background:var(--mag)}
.bar span:last-child{text-align:right;font-weight:700;white-space:nowrap}
table{border-collapse:collapse;width:100%;font-size:15px}
td{padding:9px 0;border-bottom:1px solid var(--line);vertical-align:top}
td:last-child{text-align:right;font-weight:700;white-space:nowrap;padding-left:12px}
details{border-bottom:1px solid var(--line);padding:14px 0}
summary{cursor:pointer;font-weight:700;font-size:17px;list-style-position:outside}
details p{margin:10px 0 0;color:var(--mute)}
.form{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:0 18px;background:var(--card);border:1px solid var(--line);border-radius:18px;padding:clamp(20px,3vw,32px)}
.form .full{grid-column:1/-1}
.seg{display:flex;gap:6px;flex-wrap:wrap}
.seg label{margin:0;flex:1}
.seg input{position:absolute;opacity:0;width:1px;height:1px}
.seg span{display:flex;align-items:center;justify-content:center;min-height:46px;border:1.5px solid var(--line);border-radius:10px;font-weight:600;cursor:pointer}
.seg input:checked+span{background:var(--teal);border-color:var(--teal);color:#fff}
.seg input:focus-visible+span{outline:3px solid var(--mag);outline-offset:2px}
.done{display:none;grid-column:1/-1;background:var(--teal2);border-radius:12px;padding:16px;margin-top:14px}
.done.on{display:block}
footer{background:#071f23;color:#c9dbd9}
footer .wrap{display:grid;grid-template-columns:minmax(0,1.4fr) repeat(2,minmax(0,1fr));gap:32px}
footer h3{color:#fff;margin-bottom:10px}
footer a{color:#fff}
footer .small{color:#8fa9a7}
@media(max-width:980px){.mapbox{grid-template-columns:minmax(0,1fr)}.side{border-left:0;border-top:1px solid var(--line)}.list{max-height:none}.grid3{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:760px){.htop,.two,.calc{grid-template-columns:minmax(0,1fr)}.fig{min-height:440px}footer .wrap{grid-template-columns:minmax(0,1fr)}}
@media(max-width:600px){.grid3,.form{grid-template-columns:minmax(0,1fr)}.links{width:100%;overflow-x:auto;flex-wrap:nowrap}.links a{flex:none}.fig{min-height:400px}.bar{grid-template-columns:6em minmax(0,1fr) 5.6em}}
@media(prefers-reduced-motion:reduce){html{scroll-behavior:auto}.bar div{transition:none}.pulse{display:none}}
</style>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<nav><div class="wrap">
  <a class="logo" href="#top"><svg viewBox="0 0 32 32" aria-hidden="true"><rect width="32" height="32" rx="8" fill="#0b4f57"/><path d="M6 22h20M9 17h14M12 12h8" stroke="#bfe3ee" stroke-width="2.4" stroke-linecap="round"/><circle cx="16" cy="8" r="2.6" fill="#ff4fa8"/></svg><span class="bn">Saltline Estates</span></a>
  <div class="links"><a href="#map">Map</a><a href="#why">Why Dholera</a><a href="#buy">Buy</a><a href="#sell">Sell</a><a href="#costs">Costs</a><a href="#faq">FAQ</a><a href="#contact">Contact</a></div>
</div></nav>

<header class="band hero" id="top"><div class="wrap">
  <div class="htop">
    <div>
      <h1>Land in Dholera, bought and sold with a surveyor's eye</h1>
      <p class="lead" style="margin-top:16px">A private brokerage for plots inside India's first greenfield smart city. We check every title, town-planning scheme and zone before a plot reaches you, and we place sellers' land with serious buyers only.</p>
      <div class="cta"><a class="btn pri" href="#contact">Book a private site visit</a><a class="btn" href="#sell">Sell your plot</a></div>
    </div>
    <div class="figs">
      <div><b>~920 km²</b><span>Dholera Special Investment Region</span></div>
      <div><b>~100 km</b><span>from Ahmedabad by expressway</span></div>
      <div><b>~22.5 km²</b><span>Activation Area with trunk roads, water and power</span></div>
      <div><b>6</b><span>town-planning schemes, TP1 to TP6</span></div>
    </div>
  </div>
</div></header>

<section id="map" class="band" style="padding-top:0"><div class="wrap">
  <div class="mapbox">
    <div class="fig" id="fig"><svg id="svg" role="img" aria-label="Schematic map of the Dholera Special Investment Region with plots for sale"></svg></div>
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
  <p class="lead" style="margin-top:14px">Dholera SIR is a planned node of the Delhi–Mumbai Industrial Corridor, laid out before it was built: roads, utilities and land use are fixed by town-planning schemes, so a plot's future neighbourhood is known on the day you buy it.</p>
  <div class="grid3" id="proj"></div>
  <p class="small" style="margin-top:24px">Status as publicly reported; timelines move, so we confirm the current position with you before any purchase.</p>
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

<section id="costs" class="band" style="padding-top:0"><div class="wrap">
  <h2>What a plot really costs</h2>
  <p class="lead" style="margin-top:12px">Price per square yard is only the start. Use the estimator to see the full cheque, including Gujarat stamp duty and registration.</p>
  <div class="calc">
    <div>
      <div class="fld"><div class="row"><label for="sz">Plot size</label><output id="szo"></output></div><input type="range" id="sz" min="100" max="2000" step="50" value="300"></div>
      <div class="fld"><div class="row"><label for="rt">Rate per sq yd</label><output id="rto"></output></div><input type="range" id="rt" min="2000" max="25000" step="250" value="8500"></div>
      <div class="fld"><div class="row"><label for="yr">Holding period</label><output id="yro"></output></div><input type="range" id="yr" min="1" max="15" step="1" value="7"></div>
      <div class="fld"><div class="row"><label for="gr">Assumed growth per year</label><output id="gro"></output></div><input type="range" id="gr" min="0" max="20" step="1" value="8"></div>
      <p class="small">Growth is your own assumption, not a forecast. Stamp duty about 4.9% and registration about 1% in Gujarat; confirm current rates at purchase.</p>
    </div>
    <div class="res">
      <div><span class="small">Total outlay today</span><div class="big" id="tot"></div></div>
      <table><tbody id="brk"></tbody></table>
      <div class="bars" id="bars"></div>
    </div>
  </div>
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
    <p class="lead" style="margin-top:14px">Tell us whether you are buying, selling or both. Your enquiry opens as a ready-written WhatsApp message to our desk, so nothing is stored on this site.</p>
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
    <div class="fld full"><label for="fm">Message</label><textarea id="fm" name="msg" placeholder="Plot number, TP scheme, preferred visit date"></textarea></div>
    <div class="full"><button class="btn pri" type="submit" style="width:100%">Prepare my enquiry</button></div>
    <div class="done" id="done"><p><b>Your message is ready.</b> Open it in WhatsApp to send, or copy it.</p><div style="display:flex;flex-wrap:wrap;gap:10px"><a class="btn pri" id="wa" href="#">Open in WhatsApp</a><button class="btn" type="button" id="cp">Copy message</button></div></div>
  </form>
</div></section>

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

const s=$('#svg');
const draw=()=>{
 const W=s.clientWidth,H=s.clientHeight,X=v=>v*W,Y=v=>v*H,P=a=>a.map((p,i)=>(i?'L':'M')+X(p[0]).toFixed(1)+' '+Y(p[1]).toFixed(1)).join(' ')+'Z';
 const nar=W<520;
 const sea=`M${X(.66)} ${H} C${X(.66)} ${Y(.8)} ${X(.70)} ${Y(.62)} ${X(.74)} ${Y(.55)} C${X(.80)} ${Y(.45)} ${X(.90)} ${Y(.42)} ${W} ${Y(.40)} L${W} ${H}Z`;
 const sir=P([[.30,.26],[.50,.22],[.66,.30],[.70,.48],[.66,.64],[.62,.86],[.44,.86],[.30,.76],[.26,.52]]);
 const zones=[
  ['--zr',[[.31,.40],[.47,.38],[.49,.56],[.33,.68],[.28,.52]]],
  ['--zc',[[.47,.46],[.58,.44],[.60,.56],[.49,.58]]],
  ['--zr',[[.47,.58],[.58,.57],[.56,.66],[.46,.66]]],
  ['--zi',[[.46,.66],[.64,.62],[.61,.84],[.45,.84]]],
  ['--zk',[[.33,.68],[.46,.66],[.45,.84],[.32,.76]]],
  ['--zc',[[.50,.27],[.64,.32],[.67,.45],[.58,.44],[.50,.40]]],
  ['--zk',[[.31,.28],[.50,.25],[.50,.38],[.31,.39]]]
 ];
 let g=`<defs><pattern id="hat" width="8" height="8" patternUnits="userSpaceOnUse" patternTransform="rotate(45)"><line x1="0" y1="0" x2="0" y2="8" stroke="var(--teal)" stroke-width="2" opacity=".35"/></pattern></defs>`;
 g+=`<rect width="${W}" height="${H}" fill="var(--land)"/>`;
 for(let i=1;i<6;i++)g+=`<path d="M0 ${Y(.12*i+.05)} Q${X(.3)} ${Y(.12*i)} ${X(.6)} ${Y(.12*i+.06)} T${W} ${Y(.12*i+.02)}" fill="none" stroke="var(--line)" stroke-width="1"/>`;
 g+=`<path d="${sea}" fill="var(--sea)"/><path d="${sea}" fill="none" stroke="var(--teal)" stroke-width="1.5" opacity=".5"/>`;
 g+=zones.map(z=>`<path d="${P(z[1])}" fill="var(${z[0]})" stroke="var(--bg)" stroke-width="2"/>`).join('');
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
 g+=lab(X(.30),Y(.92),nar?'Rail ↓':'Freight & rail corridor ↓','middle');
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
 gal();draw();
};
const gal=()=>{const l=L.find(x=>x.id===sel&&vis().includes(x));$('#gal').hidden=!l;if(!l)return;
 const sl=l.ph.length?l.ph.map((u,i)=>`<figure class="sl"><img src="${esc(u)}" alt="${esc(l.t)}, photo ${i+1}"><figcaption>${esc(l.t)} · ${i+1} of ${l.ph.length}</figcaption></figure>`):[`<figure class="sl">${sketch(l)}<figcaption>Plot sketch · site photos shared on request</figcaption></figure>`];
 $('#track').innerHTML=sl.join('');$('#track').scrollLeft=0;document.querySelector('.gnav').hidden=sl.length<2};
const step=d=>{const t=$('#track');t.scrollTo({left:t.scrollLeft+d*t.clientWidth,behavior:'smooth'})};
$('#gp').addEventListener('click',()=>step(-1));$('#gn').addEventListener('click',()=>step(1));
$('#track').addEventListener('keydown',e=>{if(e.key==='ArrowLeft')step(-1);if(e.key==='ArrowRight')step(1)});
const pick=id=>{sel=sel===id?null:id;list();const el=document.querySelector(`.item[data-id="${id}"]`);if(el&&sel)el.scrollIntoView({block:'nearest'})};
$('#chips').addEventListener('click',e=>{const b=e.target.closest('.chip');if(!b)return;kind=b.dataset.k;document.querySelectorAll('.chip').forEach(c=>c.setAttribute('aria-pressed',c===b));list()});
$('#bud').addEventListener('input',e=>{bud=+e.target.value;list()});
$('#list').addEventListener('click',e=>{const b=e.target.closest('.item');if(b)pick(+b.dataset.id)});
s.addEventListener('click',e=>{const p=e.target.closest('.pin');if(p)pick(+p.dataset.id)});
s.addEventListener('keydown',e=>{const p=e.target.closest('.pin');if(p&&(e.key==='Enter'||e.key===' ')){e.preventDefault();pick(+p.dataset.id)}});
sel=L.length>1?2:(L.length?1:null);list();

const PJ=[
 ['Ahmedabad–Dholera Expressway','Opening in phases','About 109 km access-controlled link that brings Dholera within roughly an hour of Ahmedabad.'],
 ['Dholera International Airport','Under development','Greenfield airport at Navagam on the SIR\'s northern edge, planned for passengers and cargo.'],
 ['Semiconductor fab','Announced 2024','A Tata Electronics fab with PSMC as technology partner, the anchor of an electronics cluster.'],
 ['Activation Area','Trunk infrastructure built','About 22.5 km² with wide roads, water treatment, power and underground utility ducts.'],
 ['Solar park','Planned','A large solar park in the region, part of Gujarat\'s renewable capacity build-out.'],
 ['Rail and freight links','Proposed and planned','Links towards the western dedicated freight corridor and a proposed metro-rail to Ahmedabad.']
];
$('#proj').innerHTML=PJ.map(p=>`<div class="proj"><span class="st">${p[1]}</span><h3>${p[0]}</h3><p>${p[2]}</p></div>`).join('');

const FQ=[
 ['What is a TP scheme and why does it matter?','A town-planning scheme redraws original survey plots into final plots with roads and amenities. Part of the original land is taken for roads and services, so always buy by the final-plot number and area, not the original survey number.'],
 ['Which documents should I see before paying a token?','At minimum the 7/12 and 8A extracts, the title search report, the NA order if the land is converted, the TP scheme final-plot details and the seller\'s identity and power of attorney if anyone signs on their behalf.'],
 ['Is land outside the SIR boundary a good buy?','It can be cheaper, but it falls outside the planned development and often lacks NA conversion. We treat it as long-horizon land and say so plainly.'],
 ['Can NRIs buy plots in Dholera?','NRIs can buy residential and commercial plots in India but not agricultural land. Payment must come through normal banking channels.'],
 ['What are the costs beyond the price?','In Gujarat, stamp duty is about 4.9% and registration about 1% of the deed value, plus legal fees and brokerage. The estimator above shows the full figure.'],
 ['How do you charge?','A disclosed brokerage agreed in writing before any site visit. We never take an undisclosed margin on the plot price.']
];
$('#faqs').innerHTML=FQ.map((f,i)=>`<details${i?'':' open'}><summary>${f[0]}</summary><p>${f[1]}</p></details>`).join('');

const calc=()=>{
 const sz=+$('#sz').value,rt=+$('#rt').value,yr=+$('#yr').value,gr=+$('#gr').value;
 const base=sz*rt,sd=base*.049,rg=base*.01,tot=base+sd+rg,fut=base*Math.pow(1+gr/100,yr);
 $('#szo').textContent=sz.toLocaleString('en-IN')+' sq yd';$('#rto').textContent='₹'+rt.toLocaleString('en-IN');$('#yro').textContent=yr+(yr>1?' years':' year');$('#gro').textContent=gr+'%';
 $('#tot').textContent=inr(tot);
 $('#brk').innerHTML=[['Plot price',base],['Stamp duty (about 4.9%)',sd],['Registration (about 1%)',rg]].map(r=>`<tr><td>${r[0]}</td><td>${inr(r[1])}</td></tr>`).join('');
 const m=Math.max(tot,fut);
 $('#bars').innerHTML=`<div class="bar"><span>Outlay today</span><div style="width:${tot/m*100}%"></div><span>${inr(tot)}</span></div><div class="bar"><span>Value in ${yr} yr</span><div class="g" style="width:${fut/m*100}%"></div><span>${inr(fut)}</span></div><p class="small" style="margin:0">Illustrative only, at your assumed growth rate.</p>`;
};
['#sz','#rt','#yr','#gr'].forEach(id=>$(id).addEventListener('input',calc));calc();

document.querySelectorAll('[data-intent]').forEach(a=>a.addEventListener('click',()=>{const r=document.querySelector(`input[name=intent][value="${a.dataset.intent}"]`);if(r)r.checked=true}));
let msg='';
$('#frm').addEventListener('submit',e=>{
 e.preventDefault();const f=new FormData(e.target);
 msg=`Hello ${CFG.brand}, I want to ${f.get('intent').toLowerCase()} in Dholera.\nName: ${f.get('name')}\nPhone: ${f.get('phone')}\nPlot type: ${f.get('type')}\nBudget: ${f.get('budget')}`+(sel?`\nInterested in plot ${sel}: ${L[sel-1].t}`:'')+(f.get('msg')?`\nNote: ${f.get('msg')}`:'');
 $('#wa').href='https://wa.me/'+CFG.wa+'?text='+encodeURIComponent(msg);
 $('#done').classList.add('on');
});
$('#cp').addEventListener('click',async()=>{try{await navigator.clipboard.writeText(msg);$('#cp').textContent='Copied'}catch(_){$('#cp').textContent='Copy not allowed here'}});
}
</script>
<?php wp_footer(); ?>
</body>
</html>
