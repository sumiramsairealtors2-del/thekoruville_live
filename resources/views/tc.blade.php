<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Terms & Conditions | The Koruvilla</title>
<meta name="description" content="Terms and Conditions for thehanudharaa.com — please read carefully before using or interacting with our digital platform.">
<meta name="robots" content="index, follow">
<link rel="canonical" href="https://thekoruville.com/terms-and-conditions" />

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
:root{
  --c-main:#EBE4CC;
  --c-soft-cream:#E3DCC2;
  --c-light-beige:#DAD4B7;
  --c-warm-sand:#D0CAAD;
  --c-muted-khaki:#C6C2A3;
  --c-olive-beige:#BCB998;
  --c-sage-olive:#B1B08D;
  --c-sage-green:#A6A681;
  --c-muted-olive:#999B75;
  --c-olive-green:#8A8F69;
  --c-moss-green:#7B825D;
  --c-deep-olive:#6B7451;
  --c-forest-olive:#5C6644;
  --c-dark-moss:#485335;
  --c-deep-forest:#313922;

  --maroon:var(--c-deep-forest);
  --maroon-deep:var(--c-deep-forest);
  --maroon-soft:var(--c-forest-olive);
  --gold:var(--c-olive-green);
  --gold-light:var(--c-muted-khaki);
  --ink:var(--c-deep-forest);
  --ivory:var(--c-main);
  --sand:var(--c-light-beige);
  --white:var(--c-soft-cream);
  --success:var(--c-moss-green);
  --error:var(--c-dark-moss);
  --font-display:'Cormorant Garamond', serif;
  --font-body:'Jost', sans-serif;
  --container:1240px;
}
*{box-sizing:border-box;margin:0;padding:0;}
html{scroll-behavior:smooth;}
body{
  font-family:var(--font-body);
  color:var(--ink);
  background:var(--ivory);
  -webkit-font-smoothing:antialiased;
  line-height:1.7;
}
a{color:var(--gold);text-decoration:underline;text-underline-offset:2px;}
a:hover{color:var(--maroon);}
.container{max-width:var(--container);margin:0 auto;padding:0 24px;}

/* ---------- header ---------- */
header{
  background:var(--maroon);
  padding:20px 0;
}
header .container{display:flex;align-items:center;justify-content:space-between;}
.logo{
  font-family:var(--font-display);
  font-size:22px;
  font-weight:700;
  color:var(--ivory);
  letter-spacing:.01em;
}
.logo em{color:var(--gold-light);font-style:normal;}
header a.back{
  font-size:13px;
  letter-spacing:.08em;
  text-transform:uppercase;
  color:var(--gold-light);
  text-decoration:none;
  border:1px solid rgba(198,194,163,.4);
  padding:9px 18px;
  border-radius:2px;
  transition:.25s;
}
header a.back:hover{border-color:var(--gold-light);background:rgba(198,194,163,.1);}

/* ---------- hero ---------- */
.page-hero{
  background:linear-gradient(160deg,#1c2013 0%, var(--maroon) 100%);
  padding:140px 0 46px;
}
.page-hero .eyebrow{
  font-size:12px;
  letter-spacing:.28em;
  text-transform:uppercase;
  color:var(--gold-light);
  font-weight:500;
}
.page-hero h1{
  font-family:var(--font-display);
  font-size:clamp(32px,5vw,50px);
  color:var(--ivory);
  font-weight:600;
  margin-top:10px;
  line-height:1.1;
}
.page-hero .updated{
  margin-top:14px;
  font-size:13px;
  letter-spacing:.05em;
  text-transform:uppercase;
  color:var(--gold-light);
}

/* ---------- content ---------- */
.content{padding:64px 0 100px;}
.content p{
  font-size:15.5px;
  color:var(--muted);
  font-weight:300;
  margin-bottom:18px;
}
.content .intro{
  font-size:16px;
  color:var(--ink);
  font-weight:400;
  margin-bottom:36px;
  padding-bottom:28px;
  border-bottom:1px solid var(--line);
}
.content .intro a{font-weight:500;}
.content h2{
  font-family:var(--font-display);
  font-size:25px;
  font-weight:600;
  color:var(--maroon);
  margin:40px 0 12px;
}
.content h2:first-of-type{margin-top:0;}
.content .clause-note{
  margin-top:18px;
  background:var(--white);
  border-left:3px solid var(--gold);
  padding:18px 22px;
  border-radius:2px;
  font-size:14.5px;
  color:var(--muted);
}
.content .dnd-card{
  margin-top:14px;
  background:var(--white);
  border:1px solid var(--line);
  border-radius:3px;
  padding:24px 26px;
}
.content .dnd-card b{
  display:block;
  font-family:var(--font-display);
  font-size:18px;
  color:var(--maroon);
  margin-bottom:8px;
}
.content .dnd-card p{margin-bottom:0;}


/* ============ FOOTER ============ */
footer{background:var(--maroon-deep);color:#c6c2a3;padding:70px 0 30px;}
.footer-grid{display:grid;grid-template-columns:1.4fr 1fr 1fr 1fr;gap:44px;}
.footer-logo{display:flex;align-items:center;gap:10px;margin-bottom:16px;}
.footer-logo .logo-word{color:var(--ivory);}
footer p{font-size:14px;line-height:1.7;font-weight:300;max-width:280px;}
footer h5{font-size:12px;letter-spacing:.12em;text-transform:uppercase;color:var(--gold-light);margin-bottom:16px;}
footer ul li{margin-bottom:10px;font-size:14px;}
footer ul li a:hover{color:var(--gold);}
.footer-bottom{
  margin-top:60px;padding-top:24px;border-top:1px solid rgba(198,194,163,.12);
  display:flex;justify-content:space-between;flex-wrap:wrap;gap:12px;font-size:12px;color:#a6a681;
}

/* ============ SIDEBAR STICKY CTA ============ */
.sidebar-cta{
  position:fixed;right:0;top:50%;transform:translateY(-50%) rotate(0);
  z-index:450;
  background:var(--gold);color:var(--c-main);
  padding:16px 20px;
  writing-mode:vertical-rl;text-orientation:mixed;
  font-size:13px;letter-spacing:.14em;text-transform:uppercase;font-weight:600;
  border-radius:6px 0 0 6px;
  box-shadow:-6px 0 20px rgba(49,57,34,.25);
  display:flex;align-items:center;gap:8px;
  transition:.3s;
}
.sidebar-cta:hover{padding-right:26px;background:var(--gold-light);color:var(--maroon-deep);}

/* ============ MODALS ============ */
.modal-overlay{
  position:fixed;inset:0;background:rgba(49,57,34,.72);
  display:none;align-items:center;justify-content:center;z-index:900;padding:20px;
  backdrop-filter:blur(3px);
}
.modal-overlay.show{display:flex;}
.modal-box{
  background:var(--white);width:100%;max-width:440px;border-radius:3px;
  position:relative;overflow:hidden;box-shadow:0 30px 80px rgba(20,20,10,.4);
  animation:modal-in .35s ease;
  max-height:92vh;overflow-y:auto;
}
@keyframes modal-in{from{opacity:0;transform:translateY(18px) scale(.98);}to{opacity:1;transform:translateY(0) scale(1);}}
.modal-head{
  background:var(--maroon);color:var(--ivory);padding:26px 28px;position:relative;
}
.modal-head .eyebrow{color:var(--gold-light);}
.modal-head h3{font-family:var(--font-display);font-size:24px;margin-top:6px;}
.modal-close{position:absolute;top:18px;right:20px;color:var(--ivory);font-size:20px;line-height:1;opacity:.7;z-index:5;}
.modal-close:hover{opacity:1;color:var(--gold);}

/* ---- split modal: portrait image (left) + form (right) ---- */
.modal-box.modal-box-split{
  max-width:800px;
  grid-template-columns:42% 58%;
  padding:0;
}
.modal-split-media{
  position:relative;
  min-height:100%;
  background:var(--c-deep-forest);
}
.modal-split-media img{
  width:100%;height:100%;
  min-height:460px;
  object-fit:cover;
  object-position:center;
  display:block;
}
.modal-split-media .modal-split-tag{
  position:absolute;left:18px;bottom:18px;
  color:var(--gold-light);
  font-size:11px;letter-spacing:.16em;text-transform:uppercase;
  background:rgba(49,57,34,.55);
  padding:8px 14px;border-radius:20px;
  border:1px solid rgba(198,194,163,.3);
}
.modal-split-content{display:flex;flex-direction:column;min-width:0;}
.modal-box.modal-box-split .modal-head{position:relative;}
.modal-box.modal-box-split .modal-body{flex:1;}

@media(max-width:640px){
  .modal-box.modal-box-split{
    grid-template-columns:1fr;
    max-width:440px;
  }
  .modal-split-media{min-height:0;}
  .modal-split-media img{min-height:170px;height:170px;}
}

.modal-body{padding:28px;}
.modal-body .field:last-of-type{margin-bottom:22px;}
.modal-submit{width:100%;padding:15px;background:var(--maroon);color:var(--ivory);letter-spacing:.1em;text-transform:uppercase;font-size:13px;font-weight:600;border-radius:2px;transition:.3s;}
.modal-submit:hover{background:var(--gold);color:var(--maroon-deep);}
.modal-disclaimer{font-size:11px;color:#a6a681;text-align:center;margin-top:14px;line-height:1.5;}

.progress-step{padding:44px 28px;text-align:center;display:none;}
.progress-step .koru-spin{width:52px;height:52px;margin:0 auto 22px;animation:spin 2.6s linear infinite;}
@keyframes spin{to{transform:rotate(360deg);}}
.progress-bar-track{width:100%;height:6px;background:var(--c-muted-khaki);border-radius:6px;overflow:hidden;margin-top:20px;}
.progress-bar-fill{height:100%;width:0%;background:var(--maroon);border-radius:6px;transition:width .1s linear,background .3s;}
.progress-pct{font-size:12px;color:#8a8a68;margin-top:8px;letter-spacing:.05em;}
.progress-status{font-size:14px;color:var(--maroon-deep);margin-top:14px;font-weight:500;min-height:20px;}

.success-step{padding:44px 28px;text-align:center;display:none;}
.success-step .check-circle{
  width:60px;height:60px;border-radius:50%;background:var(--success);
  display:flex;align-items:center;justify-content:center;margin:0 auto 18px;
}
.success-step .check-circle svg{stroke:#fff;width:28px;height:28px;}
.success-step h4{font-family:var(--font-display);font-size:22px;color:var(--maroon);margin-bottom:8px;}
.success-step p{font-size:14px;color:#5a5a45;line-height:1.6;}
.success-actions{display:flex;gap:12px;justify-content:center;margin-top:22px;flex-wrap:wrap;}

.viewer-overlay{
  position:fixed;inset:0;background:rgba(20,20,10,.9);z-index:950;
  display:none;align-items:center;justify-content:center;padding:24px;
}
.viewer-overlay.show{display:flex;}
.viewer-box{
  background:var(--white);width:100%;max-width:780px;max-height:88vh;border-radius:3px;
  display:flex;flex-direction:column;overflow:hidden;
}
.viewer-head{
  display:flex;justify-content:space-between;align-items:center;
  padding:16px 22px;background:var(--maroon);color:var(--ivory);
}
.viewer-head h4{font-family:var(--font-display);font-size:19px;}
.viewer-head button{color:var(--ivory);font-size:20px;opacity:.8;}
.viewer-head button:hover{opacity:1;color:var(--gold);}
.viewer-content{overflow:auto;padding:20px;background:var(--ivory);}
.viewer-content img{width:100%;border-radius:2px;}

/* ============ SCROLL REVEAL ============ */
.reveal{opacity:0;transform:translateY(26px);transition:opacity .8s ease,transform .8s ease;}
.reveal.in{opacity:1;transform:translateY(0);}

/* ============ RESPONSIVE ============ */
@media(max-width:1080px){
  nav.main-nav{gap:18px;}
  nav.main-nav a{font-size:12px;}
  .why-grid,.who-grid{grid-template-columns:repeat(2,1fr);}
}
@media(max-width:980px){
  .about-grid,.locked-grid,.contact-grid,.loc-grid{grid-template-columns:1fr;}
  .about-media{margin-bottom:60px;}
  .amen-grid{grid-template-columns:repeat(2,1fr);}
  .gallery-strip{grid-template-columns:repeat(2,1fr);}
  .footer-grid{grid-template-columns:1fr 1fr;}
  .why-grid,.who-grid{grid-template-columns:repeat(2,1fr);}
}
@media(max-width:720px){
  nav.main-nav{
    position:fixed;top:0;right:-100%;height:100vh;width:80%;max-width:320px;
    background:var(--maroon-deep);flex-direction:column;padding:100px 34px;gap:26px;
    transition:.4s;z-index:600;overflow-y:auto;
  }
  nav.main-nav.open{right:0;}
  nav.main-nav a{font-size:14px;}
  .hamburger{display:flex;}
  .header-cta .gold-btn{display:none;}
  .about-media .img-float{position:static;width:100%;margin-top:16px;border:none;box-shadow:none;}
  .amen-grid{grid-template-columns:1fr;}
  .gallery-strip{grid-template-columns:1fr 1fr;}
  .field-row{grid-template-columns:1fr;}
  .footer-grid{grid-template-columns:1fr;}
  .hero-stats{gap:26px;}
  .sidebar-cta{padding:12px 14px;font-size:11px;}
  .contact-form-card{padding:28px 22px;}
  .why-grid,.who-grid{grid-template-columns:1fr;}
  .locked-grid{grid-template-columns:1fr !important;}
  .loc-table td{padding:12px 16px;font-size:13px;}
  .loc-card-head{padding:16px 18px;}
  section{padding-left:0;padding-right:0;}
  .about,.why-corbett,.amenities,.location-intel,.who-invests,.locked-section,.tour,.faq,.contact{padding:80px 0;}
  .h2{font-size:clamp(26px,7vw,38px);}
}
@media(max-width:480px){
  .gallery-strip{grid-template-columns:1fr;}
  .tour-frame{height:320px;}
  .hero{min-height:auto;padding:130px 0 90px;}
}
/* ============ SIDE VINE DECOR (per-section, clipped/bleeding) ============ */
/* every section gets its own window onto the vine art; the art itself
   is bigger than the window on every side, so it's cropped by the
   section's own overflow:hidden clip layer — "some part overhidden" */
.section-vine-clip{
  position:absolute;
  inset:0;
  overflow:hidden;
  pointer-events:none;
  z-index:1;
}
.section-vine{
  position:absolute;
  top:-18%;
  height:136%;
  width:30%;
  max-width:380px;
}
.section-vine-left{left:-7%;}
.section-vine-right{right:-7%;}
.section-vine svg{width:100%;height:100%;display:block;}
.section-vine svg path{
  fill:var(--c-forest-olive);
  fill-opacity:0;
  stroke:var(--c-forest-olive);
  stroke-width:1;
  vector-effect:non-scaling-stroke;
  transition:fill-opacity .4s ease;
}
.container,.amen-grid,.tour-frame,.tour-badges,.gallery-strip{position:relative;z-index:2;}
@media(max-width:980px){
  .section-vine{width:42%;}
  .section-vine svg path{fill-opacity:.18;}
}
@media(max-width:720px){
  .section-vine{width:56%;}
}

@media(max-width:600px){
  .page-hero{padding:52px 0 38px;}
  .content{padding:48px 0 70px;}
  .content h2{font-size:21px;}
  header a.back{padding:8px 14px;font-size:11.5px;}
}


</style>
<style>
/* ============ TOKENS — OLIVE / KHAKI PALETTE ============ */
:root{
  --c-main:#EBE4CC;
  --c-soft-cream:#E3DCC2;
  --c-light-beige:#DAD4B7;
  --c-warm-sand:#D0CAAD;
  --c-muted-khaki:#C6C2A3;
  --c-olive-beige:#BCB998;
  --c-sage-olive:#B1B08D;
  --c-sage-green:#A6A681;
  --c-muted-olive:#999B75;
  --c-olive-green:#8A8F69;
  --c-moss-green:#7B825D;
  --c-deep-olive:#6B7451;
  --c-forest-olive:#5C6644;
  --c-dark-moss:#485335;
  --c-deep-forest:#313922;

  --maroon:var(--c-deep-forest);
  --maroon-deep:var(--c-deep-forest);
  --maroon-soft:var(--c-forest-olive);
  --gold:var(--c-olive-green);
  --gold-light:var(--c-muted-khaki);
  --ink:var(--c-deep-forest);
  --ivory:var(--c-main);
  --sand:var(--c-light-beige);
  --white:var(--c-soft-cream);
  --success:var(--c-moss-green);
  --error:var(--c-dark-moss);
  --font-display:'Cormorant Garamond', serif;
  --font-body:'Jost', sans-serif;
  --container:1240px;
}
*{box-sizing:border-box;margin:0;padding:0;}
html{scroll-behavior:smooth;}
body{
  font-family:var(--font-body);
  color:var(--ink);
  background:var(--ivory);
  overflow-x:hidden;
  -webkit-font-smoothing:antialiased;
}
img{max-width:100%;display:block;}
a{text-decoration:none;color:inherit;}
ul{list-style:none;}
button{font-family:inherit;cursor:pointer;border:none;background:none;}
input,textarea{font-family:inherit;}
.container{max-width:var(--container);margin:0 auto;padding:0 28px;}
.eyebrow{
  font-family:var(--font-body);
  text-transform:uppercase;
  letter-spacing:.28em;
  font-size:12px;
  color:var(--gold);
  font-weight:500;
}
.h2{
  font-family:var(--font-display);
  font-size:clamp(30px,4.5vw,50px);
  font-weight:600;
  line-height:1.1;
  color:var(--maroon);
  margin-top:10px;
}
.section-intro{max-width:660px;margin-bottom:52px;}
.section-intro.center{margin-left:auto;margin-right:auto;text-align:center;}
.lede{
  font-size:16px;
  line-height:1.7;
  color:#5a5a45;
  margin-top:18px;
  font-weight:300;
}
.gold-btn{
  display:inline-flex;
  align-items:center;
  gap:10px;
  padding:15px 32px;
  background:var(--gold);
  color:var(--c-main);
  font-size:13px;
  letter-spacing:.14em;
  text-transform:uppercase;
  font-weight:600;
  border-radius:2px;
  transition:.3s;
}
.gold-btn:hover{background:var(--gold-light);color:var(--maroon-deep);transform:translateY(-2px);}
.outline-btn{
  display:inline-flex;
  align-items:center;
  gap:10px;
  padding:14px 30px;
  border:1px solid rgba(235,228,204,.5);
  color:var(--ivory);
  font-size:13px;
  letter-spacing:.14em;
  text-transform:uppercase;
  font-weight:500;
  border-radius:2px;
  transition:.3s;
}
.outline-btn:hover{border-color:var(--gold);color:var(--gold);}

.koru{stroke:var(--gold);fill:none;stroke-width:1.4;}

/* ============ TEXTURE PATTERNS ============ */
.texture-mountain{position:relative;}
.texture-mountain::before{
  content:"";
  position:absolute;inset:0;
  background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='400' height='90' viewBox='0 0 400 90'%3E%3Cpath d='M0 80 L40 30 L70 60 L110 15 L150 55 L190 25 L230 65 L270 20 L310 58 L350 35 L400 70' fill='none' stroke='%238A8F69' stroke-opacity='0.18' stroke-width='1'/%3E%3C/svg%3E");
  background-repeat:repeat-x;
  background-position:bottom;
  opacity:.7;
  pointer-events:none;
}
.texture-leaf{
  background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='180' height='180' viewBox='0 0 180 180'%3E%3Cg fill='none' stroke='%23313922' stroke-opacity='0.05' stroke-width='1.1'%3E%3Cpath d='M90 10 C130 40 150 90 90 170 C30 90 50 40 90 10 Z'/%3E%3Cpath d='M90 15 L90 165 M90 60 L60 45 M90 60 L120 45 M90 100 L55 90 M90 100 L125 90 M90 135 L65 128 M90 135 L115 128'/%3E%3C/g%3E%3C/svg%3E");
  background-size:180px 180px;
}

/* ============ HEADER ============ */
header{
  position:fixed;top:0;left:0;right:0;
  z-index:500;
  display:flex;align-items:center;justify-content:space-between;
  padding:18px 32px;
  transition:.35s;
  background:linear-gradient(180deg,rgba(49,57,34,.55),rgba(49,57,34,0));
}
header.scrolled{
  background:var(--maroon-deep);
  padding:12px 32px;
  box-shadow:0 6px 24px rgba(49,57,34,.25);
}
.logo{display:flex;align-items:center;gap:10px;}
.logo-mark{width:34px;height:34px;flex-shrink:0;}
.logo-word{
  font-family:var(--font-display);
  font-size:22px;
  font-weight:700;
  letter-spacing:.02em;
  color:var(--ivory);
}
nav.main-nav{display:flex;gap:28px;}
nav.main-nav a{
  color:var(--ivory);
  font-size:13px;
  letter-spacing:.1em;
  text-transform:uppercase;
  font-weight:400;
  position:relative;
  padding-bottom:4px;
  white-space:nowrap;
}
nav.main-nav a::after{
  content:"";position:absolute;left:0;bottom:0;width:0;height:1px;background:var(--gold);transition:.3s;
}
nav.main-nav a:hover::after{width:100%;}
.header-cta{display:flex;align-items:center;gap:18px;}
.hamburger{display:none;flex-direction:column;gap:5px;background:none;}
.hamburger span{width:24px;height:2px;background:var(--ivory);display:block;}

/* ============ MARQUEE ============ */
.marquee-wrap{
  background:var(--gold);
  overflow:hidden;
  white-space:nowrap;
  padding:11px 0;
  position:relative;
  z-index:400;
}
.marquee-track{
  display:inline-block;
  animation:scroll-left 26s linear infinite;
}
.marquee-track span{
  display:inline-block;
  padding:0 26px;
  font-family:var(--font-body);
  font-size:13px;
  letter-spacing:.18em;
  text-transform:uppercase;
  font-weight:600;
  color:var(--maroon-deep);
}
.marquee-track span::after{content:"◆";margin-left:26px;color:var(--maroon-deep);opacity:.5;}
@keyframes scroll-left{
  0%{transform:translateX(0);}
  100%{transform:translateX(-50%);}
}

/* ============ HERO ============ */
.hero{
  position:relative;
  min-height:100vh;
  display:flex;align-items:center;
  background:linear-gradient(160deg, #1c2013 0%, #313922 100%);
  overflow:hidden;
}
.hero::before{
  content:"";position:absolute;inset:0;
  background:url('/assets/img/thekoruville.jpg') center/cover;
  opacity:.32;
}
.hero::after{
  content:"";position:absolute;inset:0;
  background:radial-gradient(ellipse at 70% 30%,rgba(138,143,105,.14),transparent 60%);
}
.hero-inner{position:relative;z-index:2;padding-top:70px;}
.hero-inner .eyebrow{color:var(--gold-light);}
.hero h1{
  font-family:var(--font-display);
  font-size:clamp(38px,7vw,86px);
  color:var(--ivory);
  line-height:1.03;
  font-weight:600;
  margin-top:14px;
  letter-spacing:.01em;
}
.hero h1 em{color:var(--gold);font-style:normal;}
.hero .hero-sub{
  font-family:var(--font-display);
  font-size:clamp(18px,2.4vw,26px);
  color:var(--gold-light);
  margin-top:16px;
  font-weight:500;
}
.hero p.lede{color:#dcd6c0;max-width:580px;font-size:17px;}
.hero-actions{display:flex;gap:16px;margin-top:36px;flex-wrap:wrap;}
.hero-stats{
  display:flex;gap:44px;margin-top:70px;flex-wrap:wrap;
}
.hero-stats div{border-left:1px solid rgba(198,194,163,.3);padding-left:16px;}
.hero-stats b{font-family:var(--font-display);font-size:28px;color:var(--gold);display:block;}
.hero-stats span{font-size:12px;letter-spacing:.1em;text-transform:uppercase;color:#c6c2a3;}
.scroll-cue{
  position:absolute;bottom:32px;left:50%;transform:translateX(-50%);
  color:var(--gold-light);font-size:11px;letter-spacing:.2em;text-transform:uppercase;
  display:flex;flex-direction:column;align-items:center;gap:8px;
}
.scroll-cue .line{width:1px;height:34px;background:linear-gradient(var(--gold),transparent);animation:pulse-line 1.8s ease-in-out infinite;}
@keyframes pulse-line{0%,100%{opacity:.3;}50%{opacity:1;}}

/* ============ ABOUT ============ */
.about{padding:120px 0;background:var(--ivory);position:relative;}
.about-grid{display:grid;grid-template-columns:1fr 1fr;gap:64px;align-items:center;}
.about-media{position:relative;}
.about-media img{border-radius:2px;}
.about-media .img-main{width:100%;height:460px;object-fit:cover;}
.about-media .img-float{
  position:absolute;bottom:-40px;left:-40px;width:56%;
  border:8px solid var(--ivory);box-shadow:0 20px 50px rgba(49,57,34,.25);
}
.about-media .img-float img{height:220px;object-fit:cover;}
.about-copy .lede{font-size:17px;}
.about-list{margin-top:28px;display:flex;flex-direction:column;gap:14px;}
.about-list li{display:flex;gap:12px;align-items:flex-start;font-size:15px;color:#4a4a37;}
.about-list svg{flex-shrink:0;margin-top:3px;}

/* ============ PLOTS / STAT BAND ============ */
.why-corbett{padding:120px 0;background:var(--maroon);color:var(--ivory);position:relative;}
.why-corbett .eyebrow{color:var(--gold-light);}
.why-corbett .h2{color:var(--ivory);}
.why-corbett .lede{color:#d5d2ba;}
.why-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:1px;margin-top:20px;background:rgba(198,194,163,.14);border:1px solid rgba(198,194,163,.14);}
.why-card{background:var(--maroon);padding:34px 28px;transition:.3s;}
.why-card:hover{background:var(--maroon-soft);}
.why-card h4{font-family:var(--font-display);font-size:20px;font-weight:600;margin-bottom:10px;color:var(--gold-light);}
.why-card p{font-size:14px;color:#d5d2ba;line-height:1.7;font-weight:300;}

/* ============ AMENITIES ============ */
.amenities{padding:120px 0;background:var(--ivory);position:relative;}
.amen-grid{
  display:grid;grid-template-columns:repeat(4,1fr);gap:1px;
  background:rgba(49,57,34,.1);
  border:1px solid rgba(49,57,34,.1);
}
.amen-card{
  background:var(--white);
  padding:38px 26px;
  transition:.3s;
}
.amen-card:hover{background:var(--sand);}
.amen-card svg{width:34px;height:34px;stroke:var(--maroon);margin-bottom:18px;}
.amen-card h4{font-family:var(--font-display);font-size:20px;font-weight:600;margin-bottom:8px;color:var(--maroon-deep);}
.amen-card p{font-size:13px;color:#6b6b52;line-height:1.6;font-weight:300;}

/* ============ LOCATION INTELLIGENCE TABLES ============ */
.location-intel{padding:120px 0;background:var(--sand);position:relative;}
.loc-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:28px;margin-top:20px;}
.loc-card{background:var(--white);border-radius:2px;box-shadow:0 14px 40px rgba(49,57,34,.08);overflow:hidden;}
.loc-card-head{display:flex;align-items:center;gap:10px;padding:20px 24px;background:var(--maroon);color:var(--ivory);}
.loc-card-head svg{stroke:var(--gold);width:22px;height:22px;flex-shrink:0;}
.loc-card-head h4{font-family:var(--font-display);font-size:19px;font-weight:600;}
.loc-table{width:100%;border-collapse:collapse;}
.loc-table td{padding:13px 24px;font-size:14px;color:#4a4a37;border-bottom:1px solid rgba(49,57,34,.08);}
.loc-table tr:last-child td{border-bottom:none;}
.loc-table td:last-child{text-align:right;color:var(--maroon-deep);font-weight:500;white-space:nowrap;padding-left:12px;}

/* ============ WHO INVESTS ============ */
.who-invests{padding:120px 0;background:var(--ivory);position:relative;}
.who-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:24px;margin-top:20px;}
.who-card{padding:30px 26px;border:1px solid rgba(49,57,34,.14);border-radius:2px;transition:.3s;}
.who-card:hover{border-color:var(--gold);box-shadow:0 14px 34px rgba(49,57,34,.08);}
.who-card h4{font-family:var(--font-display);font-size:19px;color:var(--maroon-deep);margin-bottom:8px;}
.who-card p{font-size:14px;color:#6b6b52;line-height:1.65;font-weight:300;}

/* ============ LAYOUT + PRICE (merged, unlock-only) ============ */
.locked-section{padding:120px 0;background:var(--ivory);position:relative;}
.locked-section.alt{background:var(--sand);}
.locked-grid{display:grid;grid-template-columns:1fr 1fr;gap:60px;align-items:start;}
.unlock-card{
  border:1px solid rgba(49,57,34,.16);
  border-radius:3px;
  padding:40px 34px;
  background:var(--white);
  box-shadow:0 20px 50px rgba(49,57,34,.1);
  position:relative;
  overflow:hidden;
}
.unlock-card .lock-icon-wrap{
  width:54px;height:54px;border-radius:50%;
  background:var(--c-muted-khaki);
  display:flex;align-items:center;justify-content:center;
  margin-bottom:20px;
}
.unlock-card .lock-icon-wrap svg{stroke:var(--maroon-deep);width:24px;height:24px;}
.unlock-card h3{font-family:var(--font-display);font-size:24px;color:var(--maroon-deep);margin-bottom:10px;}
.unlock-card p{font-size:14px;color:#6b6b52;line-height:1.65;margin-bottom:22px;}
.locked-copy .amenity-mini{display:flex;gap:12px;margin-top:26px;flex-wrap:wrap;}
.locked-copy .amenity-mini span{
  font-size:12px;letter-spacing:.08em;text-transform:uppercase;color:var(--maroon-deep);
  border:1px solid rgba(49,57,34,.25);padding:7px 14px;border-radius:20px;
}
.price-note{font-size:12px;color:#8a8a68;margin-top:14px;font-style:italic;}

/* ============ VIRTUAL TOUR ============ */
.tour{padding:120px 0;background:var(--maroon-deep);position:relative;}
.tour .eyebrow{color:var(--gold-light);}
.tour .h2{color:var(--ivory);}
.tour-frame{
  margin-top:40px;border-radius:2px;overflow:hidden;height:460px;
  border:1px solid rgba(198,194,163,.25);position:relative;
}
.tour-frame iframe{width:100%;height:100%;border:0;filter:grayscale(.15) sepia(.08);}
.tour-badges{display:flex;gap:16px;margin-top:26px;flex-wrap:wrap;}
.tour-badges span{
  font-size:12px;color:var(--gold-light);letter-spacing:.08em;text-transform:uppercase;
  border:1px solid rgba(198,194,163,.25);padding:8px 16px;border-radius:20px;
}

/* ============ GALLERY ============ */
.gallery{padding:0;position:relative;}
.gallery-strip{display:grid;grid-template-columns:repeat(5,1fr);}
.gallery-strip a{position:relative;height:280px;overflow:hidden;}
.gallery-strip img{width:100%;height:100%;object-fit:cover;transition:.5s;}
.gallery-strip a:hover img{transform:scale(1.08);}
.gallery-strip a::after{
  content:"";position:absolute;inset:0;background:linear-gradient(180deg,transparent 50%,rgba(49,57,34,.55));
}


/* ============ TOP RERA MARQUEE ============ */
.top-marquee{
  position:fixed;top:0;left:0;right:0;z-index:600;
  background:var(--maroon-deep);
  overflow:hidden;white-space:nowrap;
  padding:8px 0;
  transition:transform .35s ease, opacity .3s ease;
}
.top-marquee.hide{
  transform:translateY(-100%);
  opacity:0;
  pointer-events:none;
}
.top-marquee-track{
  display:inline-flex;
  animation:top-marquee-scroll 22s linear infinite;
}
.top-marquee-track span{
  display:inline-block;
  padding:0 22px;
  font-size:12px;
  letter-spacing:.14em;
  text-transform:uppercase;
  font-weight:500;
  color:var(--gold-light);
}
@keyframes top-marquee-scroll{
  0%{transform:translateX(0);}
  100%{transform:translateX(-50%);}
}
/* push the sticky header down to sit under the marquee, and let it slide
   back up flush with the top once the marquee hides on scroll */
header#siteHeader{
  top:var(--marquee-h, 34px);
  transition:top .35s ease, background .35s ease, padding .35s ease;
}

@media(max-width:720px){
  .top-marquee{padding:6px 0;}
  .top-marquee-track span{font-size:10.5px;padding:0 14px;}
}
/* ============ FAQ ============ */
.faq{padding:120px 0;background:var(--ivory);position:relative;}
.faq-list{margin-top:20px;max-width:840px;}
.faq-item{border-bottom:1px solid rgba(49,57,34,.15);}
.faq-q{
  width:100%;display:flex;justify-content:space-between;align-items:center;gap:20px;
  padding:22px 4px;text-align:left;font-family:var(--font-display);font-size:19px;color:var(--maroon-deep);font-weight:600;
}
.faq-q .plus{font-size:22px;color:var(--gold);transition:.3s;flex-shrink:0;}
.faq-item.open .faq-q .plus{transform:rotate(45deg);}
.faq-a{max-height:0;overflow:hidden;transition:max-height .35s ease;}
.faq-item.open .faq-a{max-height:280px;}
.faq-a p{padding:0 4px 22px;font-size:14.5px;color:#5a5a45;line-height:1.7;font-weight:300;max-width:720px;}

/* ============ CONTACT ============ */
.contact{padding:120px 0;background:var(--ivory);position:relative;}
.contact-grid{display:grid;grid-template-columns:.9fr 1.1fr;gap:64px;}
.contact-info h3{font-family:var(--font-display);font-size:26px;color:var(--maroon);margin-bottom:16px;}
.contact-info .lede{margin-top:0;}
.contact-rows{margin-top:30px;display:flex;flex-direction:column;gap:20px;}
.contact-rows div{display:flex;gap:14px;align-items:flex-start;}
.contact-rows svg{stroke:var(--gold);flex-shrink:0;margin-top:2px;}
.contact-rows b{display:block;font-size:14px;color:var(--maroon-deep);}
.contact-rows span{font-size:14px;color:#5a5a45;}
.contact-form-card{
  background:var(--white);padding:44px;border-radius:2px;box-shadow:0 20px 50px rgba(49,57,34,.1);
}
.field{margin-bottom:18px;}
.field label{font-size:12px;letter-spacing:.08em;text-transform:uppercase;color:#8a8a68;display:block;margin-bottom:7px;}
.field input,.field textarea{
  width:100%;padding:13px 14px;border:1px solid #ded8bd;border-radius:2px;font-size:14px;background:var(--ivory);
  transition:.25s;
}
.field input:focus,.field textarea:focus{outline:none;border-color:var(--gold);background:var(--white);}
.field input.error,.field textarea.error{border-color:var(--error);}
.field .err-msg{display:none;color:var(--error);font-size:11px;margin-top:5px;}
.field .err-msg.show{display:block;}
.field-row{display:grid;grid-template-columns:1fr 1fr;gap:16px;}

/* ============ FOOTER ============ */
footer{background:var(--maroon-deep);color:#c6c2a3;padding:70px 0 30px;}
.footer-grid{display:grid;grid-template-columns:1.4fr 1fr 1fr 1fr;gap:44px;}
.footer-logo{display:flex;align-items:center;gap:10px;margin-bottom:16px;}
.footer-logo .logo-word{color:var(--ivory);}
footer p{font-size:14px;line-height:1.7;font-weight:300;max-width:280px;}
footer h5{font-size:12px;letter-spacing:.12em;text-transform:uppercase;color:var(--gold-light);margin-bottom:16px;}
footer ul li{margin-bottom:10px;font-size:14px;}
footer ul li a:hover{color:var(--gold);}
.footer-bottom{
  margin-top:60px;padding-top:24px;border-top:1px solid rgba(198,194,163,.12);
  display:flex;justify-content:space-between;flex-wrap:wrap;gap:12px;font-size:12px;color:#a6a681;
}

/* ============ SIDEBAR STICKY CTA ============ */
.sidebar-cta{
  position:fixed;right:0;top:50%;transform:translateY(-50%) rotate(0);
  z-index:450;
  background:var(--gold);color:var(--c-main);
  padding:16px 20px;
  writing-mode:vertical-rl;text-orientation:mixed;
  font-size:13px;letter-spacing:.14em;text-transform:uppercase;font-weight:600;
  border-radius:6px 0 0 6px;
  box-shadow:-6px 0 20px rgba(49,57,34,.25);
  display:flex;align-items:center;gap:8px;
  transition:.3s;
}
.sidebar-cta:hover{padding-right:26px;background:var(--gold-light);color:var(--maroon-deep);}

/* ============ MODALS ============ */
.modal-overlay{
  position:fixed;inset:0;background:rgba(49,57,34,.72);
  display:none;align-items:center;justify-content:center;z-index:900;padding:20px;
  backdrop-filter:blur(3px);
}
.modal-overlay.show{display:flex;}
.modal-box{
  background:var(--white);width:100%;max-width:440px;border-radius:3px;
  position:relative;overflow:hidden;box-shadow:0 30px 80px rgba(20,20,10,.4);
  animation:modal-in .35s ease;
  max-height:92vh;overflow-y:auto;
}
@keyframes modal-in{from{opacity:0;transform:translateY(18px) scale(.98);}to{opacity:1;transform:translateY(0) scale(1);}}
.modal-head{
  background:var(--maroon);color:var(--ivory);padding:26px 28px;position:relative;
}
.modal-head .eyebrow{color:var(--gold-light);}
.modal-head h3{font-family:var(--font-display);font-size:24px;margin-top:6px;}
.modal-close{position:absolute;top:18px;right:20px;color:var(--ivory);font-size:20px;line-height:1;opacity:.7;z-index:5;}
.modal-close:hover{opacity:1;color:var(--gold);}

/* ---- split modal: portrait image (left) + form (right) ---- */
.modal-box.modal-box-split{
  max-width:800px;
  display:grid;
  grid-template-columns:42% 58%;
  padding:0;
}
.modal-split-media{
  position:relative;
  min-height:100%;
  background:var(--c-deep-forest);
}
.modal-split-media img{
  width:100%;height:100%;
  min-height:460px;
  object-fit:cover;
  object-position:center;
  display:block;
}
.modal-split-media .modal-split-tag{
  position:absolute;left:18px;bottom:18px;
  color:var(--gold-light);
  font-size:11px;letter-spacing:.16em;text-transform:uppercase;
  background:rgba(49,57,34,.55);
  padding:8px 14px;border-radius:20px;
  border:1px solid rgba(198,194,163,.3);
}
.modal-split-content{display:flex;flex-direction:column;min-width:0;}
.modal-box.modal-box-split .modal-head{position:relative;}
.modal-box.modal-box-split .modal-body{flex:1;}

@media(max-width:640px){
  .modal-box.modal-box-split{
    grid-template-columns:1fr;
    max-width:440px;
  }
  .modal-split-media{min-height:0;}
  .modal-split-media img{min-height:170px;height:170px;}
}

.modal-body{padding:28px;}
.modal-body .field:last-of-type{margin-bottom:22px;}
.modal-submit{width:100%;padding:15px;background:var(--maroon);color:var(--ivory);letter-spacing:.1em;text-transform:uppercase;font-size:13px;font-weight:600;border-radius:2px;transition:.3s;}
.modal-submit:hover{background:var(--gold);color:var(--maroon-deep);}
.modal-disclaimer{font-size:11px;color:#a6a681;text-align:center;margin-top:14px;line-height:1.5;}

.progress-step{padding:44px 28px;text-align:center;display:none;}
.progress-step .koru-spin{width:52px;height:52px;margin:0 auto 22px;animation:spin 2.6s linear infinite;}
@keyframes spin{to{transform:rotate(360deg);}}
.progress-bar-track{width:100%;height:6px;background:var(--c-muted-khaki);border-radius:6px;overflow:hidden;margin-top:20px;}
.progress-bar-fill{height:100%;width:0%;background:var(--maroon);border-radius:6px;transition:width .1s linear,background .3s;}
.progress-pct{font-size:12px;color:#8a8a68;margin-top:8px;letter-spacing:.05em;}
.progress-status{font-size:14px;color:var(--maroon-deep);margin-top:14px;font-weight:500;min-height:20px;}

.success-step{padding:44px 28px;text-align:center;display:none;}
.success-step .check-circle{
  width:60px;height:60px;border-radius:50%;background:var(--success);
  display:flex;align-items:center;justify-content:center;margin:0 auto 18px;
}
.success-step .check-circle svg{stroke:#fff;width:28px;height:28px;}
.success-step h4{font-family:var(--font-display);font-size:22px;color:var(--maroon);margin-bottom:8px;}
.success-step p{font-size:14px;color:#5a5a45;line-height:1.6;}
.success-actions{display:flex;gap:12px;justify-content:center;margin-top:22px;flex-wrap:wrap;}

.viewer-overlay{
  position:fixed;inset:0;background:rgba(20,20,10,.9);z-index:950;
  display:none;align-items:center;justify-content:center;padding:24px;
}
.viewer-overlay.show{display:flex;}
.viewer-box{
  background:var(--white);width:100%;max-width:780px;max-height:88vh;border-radius:3px;
  display:flex;flex-direction:column;overflow:hidden;
}
.viewer-head{
  display:flex;justify-content:space-between;align-items:center;
  padding:16px 22px;background:var(--maroon);color:var(--ivory);
}
.viewer-head h4{font-family:var(--font-display);font-size:19px;}
.viewer-head button{color:var(--ivory);font-size:20px;opacity:.8;}
.viewer-head button:hover{opacity:1;color:var(--gold);}
.viewer-content{overflow:auto;padding:20px;background:var(--ivory);}
.viewer-content img{width:100%;border-radius:2px;}

/* ============ SCROLL REVEAL ============ */
.reveal{opacity:0;transform:translateY(26px);transition:opacity .8s ease,transform .8s ease;}
.reveal.in{opacity:1;transform:translateY(0);}

/* ============ RESPONSIVE ============ */
@media(max-width:1080px){
  nav.main-nav{gap:18px;}
  nav.main-nav a{font-size:12px;}
  .why-grid,.who-grid{grid-template-columns:repeat(2,1fr);}
}
@media(max-width:980px){
  .about-grid,.locked-grid,.contact-grid,.loc-grid{grid-template-columns:1fr;}
  .about-media{margin-bottom:60px;}
  .amen-grid{grid-template-columns:repeat(2,1fr);}
  .gallery-strip{grid-template-columns:repeat(2,1fr);}
  .footer-grid{grid-template-columns:1fr 1fr;}
  .why-grid,.who-grid{grid-template-columns:repeat(2,1fr);}
}
@media(max-width:720px){
  nav.main-nav{
    position:fixed;top:0;right:-100%;height:100vh;width:80%;max-width:320px;
    background:var(--maroon-deep);flex-direction:column;padding:100px 34px;gap:26px;
    transition:.4s;z-index:600;overflow-y:auto;
  }
  nav.main-nav.open{right:0;}
  nav.main-nav a{font-size:14px;}
  .hamburger{display:flex;}
  .header-cta .gold-btn{display:none;}
  .about-media .img-float{position:static;width:100%;margin-top:16px;border:none;box-shadow:none;}
  .amen-grid{grid-template-columns:1fr;}
  .gallery-strip{grid-template-columns:1fr 1fr;}
  .field-row{grid-template-columns:1fr;}
  .footer-grid{grid-template-columns:1fr;}
  .hero-stats{gap:26px;}
  .sidebar-cta{padding:12px 14px;font-size:11px;}
  .contact-form-card{padding:28px 22px;}
  .why-grid,.who-grid{grid-template-columns:1fr;}
  .locked-grid{grid-template-columns:1fr !important;}
  .loc-table td{padding:12px 16px;font-size:13px;}
  .loc-card-head{padding:16px 18px;}
  section{padding-left:0;padding-right:0;}
  .about,.why-corbett,.amenities,.location-intel,.who-invests,.locked-section,.tour,.faq,.contact{padding:80px 0;}
  .h2{font-size:clamp(26px,7vw,38px);}
}
@media(max-width:480px){
  .gallery-strip{grid-template-columns:1fr;}
  .tour-frame{height:320px;}
  .hero{min-height:auto;padding:130px 0 90px;}
}
/* ============ SIDE VINE DECOR (per-section, clipped/bleeding) ============ */
/* every section gets its own window onto the vine art; the art itself
   is bigger than the window on every side, so it's cropped by the
   section's own overflow:hidden clip layer — "some part overhidden" */
.section-vine-clip{
  position:absolute;
  inset:0;
  overflow:hidden;
  pointer-events:none;
  z-index:1;
}
.section-vine{
  position:absolute;
  top:-18%;
  height:136%;
  width:30%;
  max-width:380px;
}
.section-vine-left{left:-7%;}
.section-vine-right{right:-7%;}
.section-vine svg{width:100%;height:100%;display:block;}
.section-vine svg path{
  fill:var(--c-forest-olive);
  fill-opacity:0;
  stroke:var(--c-forest-olive);
  stroke-width:1;
  vector-effect:non-scaling-stroke;
  transition:fill-opacity .4s ease;
}
.container,.amen-grid,.tour-frame,.tour-badges,.gallery-strip{position:relative;z-index:2;}
@media(max-width:980px){
  .section-vine{width:42%;}
  .section-vine svg path{fill-opacity:.18;}
}
@media(max-width:720px){
  .section-vine{width:56%;}
}
</style>

</head>
<body>


<!-- ============ TOP RERA MARQUEE ============ -->
<div class="top-marquee" id="topMarquee">
  <div class="top-marquee-track">
    <span>&#127807; COMING SOON</span><span>&#9670;</span>
    <span>&#127968; The Koru Ville &ndash; Resort-Themed Residential Township</span><span>&#9670;</span>
    <span>&#128205; Kilawali, Uttarakhand</span><span>&#9670;</span>
    <span>&#128005; Just 15 Minutes from Phato Gate, Jim Corbett</span><span>&#9670;</span>
    <span>&#128167; Near Tumaria Dam</span><span>&#9670;</span>
    <span>&#128226; RERA Registration: Upcoming</span><span>&#9670;</span>
    <span>&#128640; Grand Launch Coming Soon</span><span>&#9670;</span>

    <!-- Duplicate for seamless infinite scrolling -->
    <span>&#127807; COMING SOON</span><span>&#9670;</span>
    <span>&#127968; The Koru Ville &ndash; Resort-Themed Residential Township</span><span>&#9670;</span>
    <span>&#128205; Kilawali, Uttarakhand</span><span>&#9670;</span>
    <span>&#128005; Just 15 Minutes from Phato Gate, Jim Corbett</span><span>&#9670;</span>
    <span>&#128167; Near Tumaria Dam</span><span>&#9670;</span>
    <span>&#128226; RERA Registration: Upcoming</span><span>&#9670;</span>
    <span>&#128640; Grand Launch Coming Soon</span><span>&#9670;</span>
  </div>
</div>

<!-- ============ HEADER ============ -->
<header id="siteHeader">
  <a href="#home" class="logo">
   <img src="assets/img/Logo.webp" alt="The Koru Ville Logo" width="85">
  </a>
  <nav class="main-nav" id="mainNav">
    <a href="https://thekoruville.com/#home" onclick="closeNav()">Home</a>
    <a href="https://thekoruville.com/#about" onclick="closeNav()">About</a>
    <a href="https://thekoruville.com/#plots" onclick="closeNav()">The Plots</a>
    <a href="https://thekoruville.com/#amenities" onclick="closeNav()">Amenities</a>
    <!-- <a href="#why-this-location" onclick="closeNav()">why-this-location</a> -->
    <a href="https://thekoruville.com/#layout-price" onclick="closeNav()">Layout &amp; Price</a>
    <a href="https://thekoruville.com/#faq" onclick="closeNav()">FAQ</a>
    <a href="https://thekoruville.com/#contact" onclick="closeNav()">Contact</a>
  </nav>
  <div class="header-cta">
    <button class="gold-btn" onclick="openModal('offer')">Enquire Now</button>
    <button class="hamburger" id="hamburgerBtn" onclick="toggleNav()"><span></span><span></span><span></span></button>
  </div>
</header>


<section class="page-hero">
  <div class="container">
    <span class="eyebrow">Legal</span>
    <h1>Terms &amp; Conditions</h1>
    <div class="updated">Last Updated: June 2026</div>
  </div>
</section>

<section class="content">
  <div class="container">
    <p class="intro">Thank you for visiting <a href="https://thehanudharaa.com" target="_blank" rel="noopener">https://thekoruvilla.com</a>. Please read the following legal frameworks, disclaimers, and terms carefully before using or interacting with our digital platform.</p>

    <h2>1. Informational Purpose Only</h2>
    <p>The content including brochures, floor plans, layouts, pricing, and marketing collateral displayed on this website are solely for informational purposes and do not constitute an offer or solicitation of sales. Any disclosure, copying, distribution, or reliance on this material without explicit written approval is strictly prohibited.</p>

    <h2>2. Artistic Impressions &amp; Imagery</h2>
    <p>All visuals, 3D renderings, walkthrough videos, and illustrations are artistic impressions or schematic representations meant only for reference and may not reflect the precise architectural metrics of the actual product. Furniture, interior decor, fittings, and landscape accessories shown are mockups and are not included with the standard asset unit.</p>

    <h2>3. Regulatory &amp; Contractual Framework</h2>
    <p>This material does not constitute any component of a formal contractual agreement. All property details, development timelines, and bookings are subject to final contracts and are dynamically governed by the mandates of the Real Estate (Regulation and Development) Act, 2016 (RERA).</p>

    <h2>4. Limitation of Liability</h2>
    <p>Nothing on this website should be construed as advertising or an active offer for sale. The company, its directors, developers, and field representatives shall not be held liable for any direct or consequential transactional action taken by users based completely on the information compiled here.</p>
    <div class="clause-note">Users are strongly advised not to rely on any pricing or layout calculations until official infrastructure updates and physical property audits are formally completed.</div>

    <h2>5. Communication Consent (DND Override)</h2>
    <div class="dnd-card">
      <b>Consent to Contact</b>
      <p>By submitting your personal details through our inquiry forms or email links, you provide express consent to being contacted by our sales and customer care teams via Call, SMS, Email, or WhatsApp, even if your contact number is registered under national DND (Do Not Disturb) or NDNC registries.</p>
    </div>
  </div>
</section>

<footer>
  <div class="container footer-grid">
    <div>
      <div class="footer-logo">
         <img src="assets/img/Logo.webp" alt="The Koru Ville Logo" width="100">
      </div>
      <p>An upcoming resort-themed residential plotted township in Kilawali, Uttarakhand &mdash; built at the gateway to Jim Corbett National Park.</p>
    </div>
    <div>
      <h5>Explore</h5>
      <ul>
        <li><a href="#about">About</a></li>
        <li><a href="#plots">The Plots</a></li>
        <li><a href="#amenities">Amenities</a></li>
        <li><a href="#why-this-location">Why This Location</a></li>
        <li><a href="#layout-price">Layout &amp; Price</a></li>
      </ul>
    </div>
    <div>
      <h5>Connect</h5>
      <ul>
        <li><a href="#map">Map</a></li>
        <li><a href="#faq">FAQ</a></li>
        <li><a href="#contact">Contact Us</a></li>
        <li><a href="#" onclick="openModal('brochure');return false;">Download Brochure</a></li>
      </ul>
    </div>
    <div>
      <h5>Legal</h5>
      <ul>
        <!--<li><a href="#">RERA Details</a></li>-->
        <li><a href="privacy-policy">Privacy Policy</a></li>
        <li><a href="terms-and-conditions">Terms & Conditions</a></li>
      </ul>
    </div>
  </div>
  <div class="container footer-bottom">
    <span>&copy; 2026 The Koru Ville. All rights reserved. &mdash; Land of New Beginnings.</span>
    <span>RERA Reg. No. &mdash; Upcoming</span>
  </div>
</footer>


</body>
</html>