<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Privacy Policy | The Koru Ville</title>
<meta name="description" content="Privacy Policy of Sumiram Sai Realtors for The Koru Ville — how we collect, use, and protect your personal information.">
<link rel="canonical" href="https://thekoruville.com/privacy-policy" />
<meta name="robots" content="index, follow">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">

<link rel="icon" type="image/png" href="assets/favicon-96x96.png" sizes="96x96" /> 
<link rel="icon" type="image/svg+xml" href="assets/favicon.svg" />
<link rel="shortcut icon" href="assets/favicon.ico" />
<link rel="apple-touch-icon" sizes="180x180" href="assets/apple-touch-icon.png" />
<link rel="manifest" href="assets/site.webmanifest" />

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

/* ============ POLICY PAGE ============ */
.policy-hero{
  padding:170px 0 60px;
  background:linear-gradient(160deg, #1c2013 0%, #313922 100%);
  position:relative;
}
.policy-hero .eyebrow{color:var(--gold-light);}
.policy-hero h1{
  font-family:var(--font-display);
  font-size:clamp(34px,5.5vw,58px);
  color:var(--ivory);
  font-weight:600;
  margin-top:10px;
  line-height:1.1;
}
.policy-hero .updated{
  margin-top:14px;
  font-size:13px;
  letter-spacing:.06em;
  color:var(--gold-light);
  text-transform:uppercase;
}
.policy-section{padding:80px 0 120px;background:var(--ivory);}
.policy-content{max-width:820px;margin:0 auto;}
.policy-content p{
  font-size:15.5px;
  line-height:1.8;
  color:#4a4a37;
  font-weight:300;
  margin-bottom:18px;
}
.policy-content h2{
  font-family:var(--font-display);
  font-size:26px;
  font-weight:600;
  color:var(--maroon-deep);
  margin:44px 0 14px;
  padding-bottom:10px;
  border-bottom:1px solid rgba(49,57,34,.14);
}
.policy-content h2:first-child{margin-top:0;}
.policy-content ul{
  margin:0 0 18px 0;
  display:flex;
  flex-direction:column;
  gap:10px;
}
.policy-content ul li{
  font-size:15.5px;
  line-height:1.7;
  color:#4a4a37;
  font-weight:300;
  padding-left:22px;
  position:relative;
}
.policy-content ul li::before{
  content:"";
  position:absolute;left:0;top:9px;
  width:6px;height:6px;border-radius:50%;
  background:var(--gold);
}
.policy-content a{color:var(--gold);text-decoration:underline;text-underline-offset:2px;}
.policy-content a:hover{color:var(--maroon-deep);}
.policy-contact-card{
  margin-top:14px;
  background:var(--white);
  border:1px solid rgba(49,57,34,.14);
  border-radius:3px;
  padding:26px 28px;
  display:flex;
  flex-direction:column;
  gap:14px;
}
.policy-contact-card div{display:flex;gap:12px;align-items:flex-start;}
.policy-contact-card svg{stroke:var(--gold);flex-shrink:0;margin-top:2px;}
.policy-contact-card b{display:block;font-size:13px;letter-spacing:.06em;text-transform:uppercase;color:var(--maroon-deep);margin-bottom:2px;}
.policy-contact-card span{font-size:14.5px;color:#5a5a45;}
@media(max-width:720px){
  .policy-hero{padding:150px 0 50px;}
  .policy-section{padding:60px 0 90px;}
  .policy-content h2{font-size:22px;}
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
  <a href="https://thekoruville.com#home" class="logo">
   <img src="assets/img/Logo.webp" alt="The Koru Ville Logo" width="85">
  </a>
  <nav class="main-nav" id="mainNav">
    <a href="https://thekoruville.com/#home" onclick="closeNav()">Home</a>
    <a href="https://thekoruville.com/#about" onclick="closeNav()">About</a>
    <a href="https://thekoruville.com/#plots" onclick="closeNav()">The Plots</a>
    <a href="https://thekoruville.com/#amenities" onclick="closeNav()">Amenities</a>
    <a href="https://thekoruville.com/#layout-price" onclick="closeNav()">Layout &amp; Price</a>
    <a href="https://thekoruville.com/#faq" onclick="closeNav()">FAQ</a>
    <a href="https://thekoruville.com/#contact" onclick="closeNav()">Contact</a>
  </nav>
  <div class="header-cta">
    <button class="gold-btn" onclick="openModal('offer')">Enquire Now</button>
    <button class="hamburger" id="hamburgerBtn" onclick="toggleNav()"><span></span><span></span><span></span></button>
  </div>
</header>

<!-- ============ PRIVACY POLICY CONTENT ============ -->
<section class="policy-hero">
  <div class="container">
    <span class="eyebrow">Legal</span>
    <h1>Privacy Policy</h1>
    <div class="updated">Last Updated: 23-03-2025</div>
  </div>
</section>

<section class="policy-section">
  <div class="container">
    <div class="policy-content">
      <p>Sumiram Sai Realtors ("we," "our," or "us") is committed to protecting the privacy and security of our clients and website visitors. This Privacy Policy outlines how we collect, use, disclose, and safeguard your personal information when you visit our website or engage with our services.</p>

      <h2>1. Information We Collect</h2>
      <p>We may collect the following types of information:</p>
      <ul>
        <li><strong>Personal Information:</strong> Name, contact details (email, phone number, address), and other identifiers.</li>
        <li><strong>Property Preferences:</strong> Details related to your property requirements and interests.</li>
        <li><strong>Transaction Information:</strong> Records of inquiries, purchases, and communications.</li>
        <li><strong>Technical Information:</strong> IP address, browser type, device information, and cookies.</li>
        <li><strong>Other Voluntarily Provided Information:</strong> Feedback, reviews, or other details provided by you.</li>
      </ul>

      <h2>2. How We Use Your Information</h2>
      <p>We use the information collected for the following purposes:</p>
      <ul>
        <li>To provide, improve, and personalize our real estate services.</li>
        <li>To respond to inquiries and offer relevant property listings.</li>
        <li>To process transactions and send updates regarding properties.</li>
        <li>To enhance user experience through website analytics and improvements.</li>
        <li>To comply with legal obligations and protect against fraud.</li>
      </ul>

      <h2>3. Information Sharing and Disclosure</h2>
      <p>We do not sell, rent, or trade your personal information. However, we may share information in the following cases:</p>
      <ul>
        <li>With authorized partners, agents, or service providers assisting in real estate transactions.</li>
        <li>To comply with legal obligations, enforce policies, or protect rights and safety.</li>
        <li>In case of business transfers, such as mergers or acquisitions.</li>
      </ul>

      <h2>4. Data Security</h2>
      <p>We implement industry-standard security measures to protect your personal information from unauthorized access, alteration, or disclosure. However, no online data transmission is completely secure, and we cannot guarantee absolute security.</p>

      <h2>5. Cookies and Tracking Technologies</h2>
      <p>Our website may use cookies and similar tracking technologies to enhance user experience, analyze website performance, and deliver targeted advertisements. You can modify your browser settings to control or disable cookies.</p>

      <h2>6. Your Rights and Choices</h2>
      <p>You have the right to access, update, or delete your personal information, opt-out of receiving marketing communications, or restrict data processing under specific contexts. For any privacy-related requests, you can contact us directly via email at <a href="mailto:media@sumiramsairealtors.com">media@sumiramsairealtors.com</a>.</p>

      <h2>7. Third-Party Links</h2>
      <p>Our website may contain links to third-party sites. We are not responsible for their privacy policies or content, and we encourage you to review their policies before engaging.</p>

      <h2>8. Updates to This Privacy Policy</h2>
      <p>We may update this Privacy Policy from time to time. Any changes will be posted on this page with the updated date. We encourage you to review this policy periodically.</p>

      <h2>9. Contact Us</h2>
      <p>For any questions or concerns regarding this Privacy Policy, please contact us:</p>
      <div class="policy-contact-card">
        <div>
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke-width="1.6"><path d="M12 22s7-6.4 7-12a7 7 0 10-14 0c0 5.6 7 12 7 12z"/><circle cx="12" cy="10" r="2.5"/></svg>
          <div><b>Address</b><span>G 192, G Block, Sector 63, Noida, Uttar Pradesh 201301</span></div>
        </div>
        <div>
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke-width="1.6"><path d="M4 4h16v16H4z"/><path d="M4 6l8 7 8-7"/></svg>
          <div><b>Email</b><span><a href="mailto:media@sumiramsairealtors.com">media@sumiramsairealtors.com</a></span></div>
        </div>
        <div>
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke-width="1.6"><path d="M22 16.9v3a2 2 0 01-2.2 2 19.8 19.8 0 01-8.6-3 19.5 19.5 0 01-6-6 19.8 19.8 0 01-3-8.7A2 2 0 014.1 2h3a2 2 0 012 1.7c.1.9.3 1.8.6 2.7a2 2 0 01-.5 2.1L8 9.8a16 16 0 006 6l1.3-1.3a2 2 0 012.1-.5c.9.3 1.8.5 2.7.6a2 2 0 011.9 2.3z"/></svg>
          <div><b>Phone</b><span><a href="tel:+918377000300">+91 8377 000300</a></span></div>
        </div>
      </div>

      <p style="margin-top:32px;">By using our website and services, you consent to the terms outlined in this Privacy Policy.</p>
    </div>
  </div>
</section>

<!-- ============ FOOTER ============ -->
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

<!-- ============ STICKY SIDEBAR CTA ============ -->
<button class="sidebar-cta" onclick="openModal('offer')">Enquiry Now</button>

<!-- ============ MODAL: OFFER ============ -->
<div class="modal-overlay" id="modal-offer">
  <div class="modal-box modal-box-split">
    <div class="modal-split-media">
      <img src="assets/img/koru_villa_1.webp" alt="The Koru Ville — resort-themed residence at Kilawali">
      <span class="modal-split-tag">The Koru Ville &middot; Kilawali</span>
    </div>
    <div class="modal-split-content">
      <div class="modal-head">
        <button class="modal-close" onclick="closeModal('offer')">&times;</button>
        <span class="eyebrow">Limited Time</span>
        <h3>Get in Touch</h3>
      </div>
      <div class="modal-body">
        <form id="form-offer" class="lp-form" data-prefix="of" onsubmit="submitGenericForm(event,'offer')" novalidate>
          <div class="field"><label>Full Name</label><input type="text" id="ofFirst"><span class="err-msg" id="ofFirstErr">Please enter your full name</span></div>
          <div class="field"><label>Email</label><input type="email" id="ofEmail"><span class="err-msg" id="ofEmailErr">Please enter a valid email</span></div>
          <div class="field"><label>Phone</label><input type="tel" id="ofPhone"><span class="err-msg" id="ofPhoneErr">Please enter a valid phone number</span></div>
          <button type="submit" class="modal-submit">Claim My Offer</button>
          <p class="modal-disclaimer">By submitting, you agree to be contacted about The Koru Ville. No spam, ever.</p>
        </form>
        <div class="progress-step" id="progress-offer">
          <svg class="koru-spin" viewBox="0 0 60 60" fill="none"><path class="koru" stroke-width="1.6" d="M30 52 C30 32 18 27 18 37 C18 45 27 46 27 39 C27 33 21 30 21 30"/></svg>
          <div class="progress-status" id="status-offer">Verifying your details&hellip;</div>
          <div class="progress-bar-track"><div class="progress-bar-fill" id="bar-offer"></div></div>
          <div class="progress-pct" id="pct-offer">0%</div>
        </div>
        <div class="success-step" id="success-offer">
          <div class="check-circle"><svg viewBox="0 0 24 24" fill="none" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg></div>
          <h3>Offer Unlocked</h3>
          <p>A member of our team will call you shortly with your exclusive pricing.</p>
          <div class="success-actions"><button class="outline-btn" style="color:var(--maroon);border-color:var(--maroon);" onclick="closeModal('offer')">Close</button></div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ============ MODAL: BROCHURE ============ -->
<div class="modal-overlay" id="modal-brochure">
  <div class="modal-box">
    <div class="modal-head">
      <button class="modal-close" onclick="closeModal('brochure')">&times;</button>
      <span class="eyebrow">Download</span>
      <h3>Get the Koru Ville Brochure</h3>
    </div>
    <div class="modal-body">
      <form id="form-brochure" class="lp-form" onsubmit="submitGenericForm(event,'brochure')" novalidate>
        <div class="field"><label>Full Name</label><input type="text" id="brFirst"><span class="err-msg" id="brFirstErr">Please enter your full name</span></div>
        <div class="field"><label>Email</label><input type="email" id="brEmail"><span class="err-msg" id="brEmailErr">Please enter a valid email</span></div>
        <div class="field"><label>Phone</label><input type="tel" id="brPhone"><span class="err-msg" id="brPhoneErr">Please enter a valid phone number</span></div>
        <button type="submit" class="modal-submit">Download Brochure</button>
        <p class="modal-disclaimer">By submitting, you agree to be contacted about The Koru Ville. No spam, ever.</p>
      </form>
      <div class="progress-step" id="progress-brochure">
        <svg class="koru-spin" viewBox="0 0 60 60" fill="none"><path class="koru" stroke-width="1.6" d="M30 52 C30 32 18 27 18 37 C18 45 27 46 27 39 C27 33 21 30 21 30"/></svg>
        <div class="progress-status" id="status-brochure">Verifying your details&hellip;</div>
        <div class="progress-bar-track"><div class="progress-bar-fill" id="bar-brochure"></div></div>
        <div class="progress-pct" id="pct-brochure">0%</div>
      </div>
      <div class="success-step" id="success-brochure">
        <div class="check-circle"><svg viewBox="0 0 24 24" fill="none" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg></div>
        <h3>Brochure Ready</h3>
        <p>Your brochure has been generated. View it below or check your inbox.</p>
        <div class="success-actions">
          <button class="gold-btn" onclick="openPdfViewer('brochure')">View Brochure</button>
          <button class="outline-btn" style="color:var(--maroon);border-color:var(--maroon);" onclick="closeModal('brochure')">Close</button>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ============ DOCUMENT / PDF VIEWER MODAL ============ -->
<div class="viewer-overlay" id="pdfViewer">
  <div class="viewer-box">
    <div class="viewer-head">
      <h3 id="pdfViewerTitle">Document</h3>
      <button onclick="closePdfViewer()">&times;</button>
    </div>
    <div class="viewer-content" id="pdfViewerContent"></div>
  </div>
</div>

<script>
/* ============================================================
   THE KORU VILLE — shared submission logic (same as homepage)
   ============================================================ */
const CRM_ENDPOINT = "https://sumiramsairealtors.in/public/c/the-koruville-0b3hk/submit"; // TODO: replace with real endpoint

function isValidEmail(v){ return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test((v||'').trim()); }
function isValidPhone(v){ return /^[0-9+\-\s()]{7,15}$/.test((v||'').trim()); }
function setError(input, errEl, hasError){
  if(!input) return;
  input.classList.toggle('error', !!hasError);
  if(errEl) errEl.classList.toggle('show', !!hasError);
}

const header = document.getElementById('siteHeader');
window.addEventListener('scroll', () => {
  header.classList.toggle('scrolled', window.scrollY > 40);
});
function toggleNav(){ document.getElementById('mainNav').classList.toggle('open'); }
function closeNav(){ document.getElementById('mainNav').classList.remove('open'); }

function openModal(key){
  resetModalForm(key);
  document.getElementById('modal-' + key).classList.add('show');
  document.body.style.overflow = 'hidden';
}
function closeModal(key){
  document.getElementById('modal-' + key).classList.remove('show');
  document.body.style.overflow = '';
}
function resetModalForm(key){
  const form = document.getElementById('form-' + key);
  if(form){
    form.reset();
    form.querySelectorAll('input').forEach(i => i.classList.remove('error'));
    form.querySelectorAll('.err-msg').forEach(e => e.classList.remove('show'));
    form.style.display = 'block';
  }
  const progress = document.getElementById('progress-' + key);
  const success = document.getElementById('success-' + key);
  if(progress) progress.style.display = 'none';
  if(success) success.style.display = 'none';
}

const FIELD_PREFIX = { offer: 'of', brochure: 'br' };

function submitGenericForm(e, key){
  e.preventDefault();
  const p = FIELD_PREFIX[key];
  const first = document.getElementById(p + 'First');
  const email = document.getElementById(p + 'Email');
  const phone = document.getElementById(p + 'Phone');

  let valid = true;
  setError(first, document.getElementById(p + 'FirstErr'), !first.value.trim());
  if(!first.value.trim()) valid = false;

  setError(email, document.getElementById(p + 'EmailErr'), !isValidEmail(email.value));
  if(!isValidEmail(email.value)) valid = false;

  setError(phone, document.getElementById(p + 'PhoneErr'), !isValidPhone(phone.value));
  if(!isValidPhone(phone.value)) valid = false;

  if(!valid) return;

  const formData = new FormData();
  formData.append('name', first.value.trim());
  formData.append('email', email.value.trim());
  formData.append('mobile', phone.value.trim());
  formData.append('source', 'The Koru Ville Website — Privacy Policy Page');
  formData.append('message', key === 'brochure' ? 'Requested Brochure via website download form.' : 'Requested exclusive offer via popup form.');

  runProgressAndSubmit(key, formData);
}

function runProgressAndSubmit(key, formData){
  document.getElementById('form-' + key).style.display = 'none';
  document.getElementById('progress-' + key).style.display = 'block';
  animateProgress(key, formData, () => {
    document.getElementById('progress-' + key).style.display = 'none';
    document.getElementById('success-' + key).style.display = 'block';
  });
}

function animateProgress(key, formData, onDone){
  const bar = document.getElementById('bar-' + key);
  const pct = document.getElementById('pct-' + key);
  const status = document.getElementById('status-' + key);

  const statuses = [
    { at: 0,  msg: 'Verifying your details…' },
    { at: 25, msg: 'Submitting your request…' },
    { at: 55, msg: 'Preparing document…' },
    { at: 80, msg: 'Almost ready…' },
    { at: 95, msg: 'Finalising…' },
  ];
  function updateStatus(v){
    const matched = statuses.filter(s => v >= s.at).pop();
    if(matched && status) status.textContent = matched.msg;
  }

  let progress = 0;
  const interval = setInterval(() => {
    if(progress < 90){
      progress += (90 - progress) * 0.045;
      if(bar) bar.style.width = progress + '%';
      if(pct) pct.textContent = Math.floor(progress) + '%';
      updateStatus(Math.floor(progress));
    }
  }, 60);

  fetch(CRM_ENDPOINT, { method: 'POST', body: formData, headers: { 'Accept': 'application/json' } })
    .catch(() => {})
    .finally(() => {
      clearInterval(interval);
      if(bar){ bar.style.width = '100%'; bar.style.background = 'var(--success)'; }
      if(pct) pct.textContent = '100%';
      if(status) status.textContent = 'Done!';
      setTimeout(() => {
        if(bar){ bar.style.width = '0%'; bar.style.background = ''; }
        if(pct) pct.textContent = '0%';
        onDone();
      }, 650);
    });
}

function openPdfViewer(type){
  const title = document.getElementById('pdfViewerTitle');
  const content = document.getElementById('pdfViewerContent');
  if(type === 'brochure'){
    title.textContent = 'The Koru Ville Brochure';
    content.innerHTML = '<img src="https://images.unsplash.com/photo-1602491453631-e2a5ad90a131?auto=format&fit=crop&w=1000&q=80" alt="The Koru Ville brochure cover">' +
      '<p style="margin-top:16px;font-size:13px;color:#8a8a68;">Replace this preview with your real brochure PDF — e.g. swap this block for an &lt;iframe src="brochure.pdf"&gt;.</p>';
  }
  document.getElementById('pdfViewer').classList.add('show');
}
function closePdfViewer(){ document.getElementById('pdfViewer').classList.remove('show'); }

document.querySelectorAll('.modal-overlay').forEach(ov => {
  ov.addEventListener('click', (e) => {
    if(e.target === ov) ov.classList.remove('show');
  });
});
document.getElementById('pdfViewer').addEventListener('click', (e) => {
  if(e.target.id === 'pdfViewer') closePdfViewer();
});

let _autoPopupShown = false;
window.addEventListener('load', () => {
  setTimeout(() => {
    if(!_autoPopupShown && !document.querySelector('.modal-overlay.show')){
      _autoPopupShown = true;
      openModal('offer');
    }
  }, 8000);
});

(function(){
  const marquee = document.getElementById('topMarquee');
  if(!marquee) return;

  function syncMarqueeHeight(){
    const h = marquee.classList.contains('hide') ? 0 : marquee.offsetHeight;
    document.documentElement.style.setProperty('--marquee-h', h + 'px');
  }

  let ticking = false;
  function onScroll(){
    marquee.classList.toggle('hide', window.scrollY > 20);
    syncMarqueeHeight();
    ticking = false;
  }
  window.addEventListener('scroll', () => {
    if(!ticking){ requestAnimationFrame(onScroll); ticking = true; }
  }, { passive: true });

  window.addEventListener('load', syncMarqueeHeight);
  window.addEventListener('resize', syncMarqueeHeight);
  syncMarqueeHeight();
})();
</script>
</body>
</html>