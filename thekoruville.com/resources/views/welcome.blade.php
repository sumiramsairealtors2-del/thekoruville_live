@extends('layouts.public')



@section('title', 'Residential Plots Near Jim Corbett | The Koru Ville')

@section('description', 'Looking for plots near Jim Corbett? The Koru Ville offers resort-style residential plots in Kilawali, Kashipur. 15 mins from Phato Gate. Enquire now!')



@section('head')

@verbatim

<style>

/* =========================================================

   WHY INVEST - DESKTOP + MOBILE RESPONSIVE

   Desktop: Text Left | Image Right

   Mobile: Image Top | Text Bottom

   ========================================================= */



.koru-why-invest {

    width: 100%;

}



.koru-why-invest-layout {

    display: flex;

    flex-direction: row;

    align-items: center;

    justify-content: space-between;

    gap: 50px;

    width: 100%;

}



/* TEXT COLUMN */

.koru-why-invest-content {

    flex: 1 1 50%;

    width: 50%;

    min-width: 0;

}



/* IMAGE COLUMN */

.koru-why-invest-image {

    flex: 1 1 50%;

    width: 50%;

    min-width: 0;

    display: block;

}



.koru-why-invest-image img {

    width: 100%;

    height: auto;

    display: block;

    object-fit: cover;

    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.10);

}





/* =========================================================

   TABLET

   ========================================================= */



@media (max-width: 991px) {



    .koru-why-invest-layout {

        flex-direction: column;

        gap: 35px;

    }



    /*

     * Image comes FIRST on tablet/mobile

     */

    .koru-why-invest-image {

        order: 1;

        width: 100%;

        flex: 1 1 100%;

    }



    /*

     * Text comes SECOND

     */

    .koru-why-invest-content {

        order: 2;

        width: 100%;

        flex: 1 1 100%;

    }



    .koru-why-invest-image img {

        width: 100%;

        height: auto;

        object-fit: cover;

    }



}





/* =========================================================

   MOBILE

   ========================================================= */



@media (max-width: 600px) {



    .koru-why-invest-layout {

        gap: 28px;

    }



    .koru-why-invest-image {

        width: 100%;

        margin: 0;

    }



    .koru-why-invest-image img {

        width: 100%;

        height: auto;

        display: block;

        object-fit: cover;

        box-shadow: 0 8px 22px rgba(0, 0, 0, 0.10);

    }



    .koru-why-invest-content {

        width: 100%;

    }



    .koru-why-invest-content .section-intro {

        width: 100%;

    }



    .koru-why-invest-content .h2 {

        line-height: 1.25;

    }



    .koru-why-invest-content .lede {

        text-align: justify !important;

        hyphens: auto;

    }



}





/* =========================================================

   SMALL MOBILE

   ========================================================= */



@media (max-width: 380px) {



    .koru-why-invest-layout {

        gap: 24px;

    }



    .koru-why-invest-content .h2 {

        line-height: 1.22;

    }



}





/* =========================================================

    WHATSAPP FLOATING BUTTON

    ========================================================= */



.pd-whatsapp {

    position: fixed;

    right: 24px;

    bottom: 24px;

    width: 58px;

    height: 58px;

    display: flex;

    align-items: center;

    justify-content: center;

    border-radius: 50%;

    background: #25D366;

    color: #fff;

    text-decoration: none;

    z-index: 9999;

    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.18), 0 3px 8px rgba(0, 0, 0, 0.12);

    transition: transform 0.25s ease, box-shadow 0.25s ease;

}



.pd-whatsapp svg { width: 31px; height: 31px; fill: #fff; display: block; }



.pd-whatsapp:hover {

    transform: translateY(-4px) scale(1.04);

    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.22), 0 4px 10px rgba(0, 0, 0, 0.12);

    color: #fff;

}



.pd-whatsapp-tooltip {

    position: absolute;

    right: 70px;

    top: 50%;

    transform: translateY(-50%);

    white-space: nowrap;

    padding: 9px 13px;

    border-radius: 4px;

    background: #163c32;

    color: #fff;

    font-family: 'Fraunces', serif;

    font-size: 14px;

    font-weight: 500;

    opacity: 0;

    visibility: hidden;

    pointer-events: none;

    transition: opacity 0.2s ease, transform 0.2s ease;

}



.pd-whatsapp-tooltip::after {

    content: "";

    position: absolute;

    right: -6px;

    top: 50%;

    width: 12px;

    height: 12px;

    transform: translateY(-50%) rotate(45deg);

    background: #163c32;

}



.pd-whatsapp:hover .pd-whatsapp-tooltip { opacity: 1; visibility: visible; transform: translateY(-50%); }



.pd-whatsapp::before {

    content: "";

    position: absolute;

    inset: 0;

    border-radius: 50%;

    border: 2px solid #25D366;

    animation: pdWhatsappPulse 2.2s infinite;

    pointer-events: none;

}



@keyframes pdWhatsappPulse {

    0% { transform: scale(1); opacity: 0.7; }

    70% { transform: scale(1.35); opacity: 0; }

    100% { transform: scale(1.35); opacity: 0; }

}



@media (max-width: 600px) {

    .pd-whatsapp { right: 16px; bottom: 18px; width: 54px; height: 54px; }

    .pd-whatsapp svg { width: 28px; height: 28px; }

    .pd-whatsapp-tooltip { display: none; }

}



@media (max-width: 380px) {

    .pd-whatsapp { right: 13px; bottom: 14px; width: 50px; height: 50px; }

    .pd-whatsapp svg { width: 26px; height: 26px; }

}



@media (prefers-reduced-motion: reduce) {

    .pd-whatsapp { transition: none; }

    .pd-whatsapp::before { animation: none; }

}



/* =========================================================

   FLOATING VIDEO

========================================================= */



.pd-floating-video {

    position: fixed;

    right: 24px;

    bottom: 94px;

    width: 250px;

    background: #163c32;

    border-radius: 14px;

    overflow: hidden;

    z-index: 9998;

    cursor: pointer;

    box-shadow: 0 15px 45px rgba(0,0,0,.28), 0 5px 15px rgba(0,0,0,.15);

    transition: transform .3s ease, box-shadow .3s ease;

}



.pd-floating-video:hover {

    transform: translateY(-5px);

    box-shadow: 0 20px 55px rgba(0,0,0,.35), 0 8px 20px rgba(0,0,0,.18);

}



.pd-floating-video-header {

    height: 38px;

    padding: 0 10px 0 14px;

    display: flex;

    align-items: center;

    justify-content: space-between;

    background: #163c32;

    color: #fff;

    font-family: 'Fraunces', serif;

    font-size: 13px;

    font-weight: 600;

    letter-spacing: .3px;

}



.pd-floating-video-close {

    width: 25px;

    height: 25px;

    border: 0;

    border-radius: 50%;

    background: rgba(255,255,255,.12);

    color: #fff;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 19px;

    line-height: 1;

    cursor: pointer;

    transition: background .2s ease;

}



.pd-floating-video-close:hover { background: rgba(255,255,255,.25); }



.pd-floating-video-player {

    position: relative;

    width: 100%;

    aspect-ratio: 16 / 9;

    background: #000;

    overflow: hidden;

}



.pd-floating-video-player iframe {

    position: absolute;

    inset: 0;

    width: 100%;

    height: 100%;

    border: 0;

    pointer-events: none;

}



.pd-floating-video-play {

    position: absolute;

    inset: 0;

    display: flex;

    align-items: center;

    justify-content: center;

    pointer-events: none;

}



.pd-floating-video-play span {

    width: 52px;

    height: 52px;

    display: flex;

    align-items: center;

    justify-content: center;

    padding-left: 3px;

    border-radius: 50%;

    background: rgba(255,255,255,.92);

    color: #163c32;

    font-size: 20px;

    box-shadow: 0 5px 20px rgba(0,0,0,.25);

    animation: pdVideoPlayPulse 2s infinite;

}



@keyframes pdVideoPlayPulse {

    0% { transform: scale(1); }

    50% { transform: scale(1.08); }

    100% { transform: scale(1); }

}



.pd-floating-video-label {

    padding: 9px 12px;

    text-align: center;

    background: #fff;

    color: #163c32;

    font-family: 'Fraunces', serif;

    font-size: 12px;

    font-weight: 600;

}



/* =========================================================

   FULL SCREEN VIDEO POPUP

========================================================= */



.pd-video-modal {

    position: fixed;

    inset: 0;

    display: flex;

    align-items: center;

    justify-content: center;

    padding: 25px;

    background: rgba(0,0,0,.88);

    z-index: 100000;

    opacity: 0;

    visibility: hidden;

    transition: opacity .3s ease, visibility .3s ease;

    backdrop-filter: blur(8px);

}



.pd-video-modal.active { opacity: 1; visibility: visible; }



.pd-video-modal-box {

    position: relative;

    width: min(1100px, 95vw);

    background: #000;

    border-radius: 12px;

    overflow: visible;

    transform: scale(.92);

    transition: transform .3s ease;

    box-shadow: 0 30px 100px rgba(0,0,0,.55);

}



.pd-video-modal.active .pd-video-modal-box { transform: scale(1); }



.pd-video-modal-title {

    position: absolute;

    top: -42px;

    left: 0;

    color: #fff;

    font-family: 'Fraunces', serif;

    font-size: 17px;

    font-weight: 600;

}



.pd-video-close {

    position: absolute;

    top: -48px;

    right: 0;

    width: 38px;

    height: 38px;

    border: 1px solid rgba(255,255,255,.3);

    border-radius: 50%;

    background: rgba(255,255,255,.1);

    color: #fff;

    font-size: 28px;

    font-weight: 300;

    line-height: 1;

    display: flex;

    align-items: center;

    justify-content: center;

    cursor: pointer;

    z-index: 5;

    transition: background .2s ease, transform .2s ease;

}



.pd-video-close:hover { background: rgba(255,255,255,.2); transform: rotate(90deg); }



.pd-video-wrapper {

    position: relative;

    width: 100%;

    aspect-ratio: 16 / 9;

    background: #000;

    border-radius: 12px;

    overflow: hidden;

}



.pd-video-wrapper iframe {

    position: absolute;

    inset: 0;

    width: 100%;

    height: 100%;

    border: 0;

}



@media (max-width: 600px) {

    .pd-floating-video { right: 16px; bottom: 84px; width: 190px; border-radius: 11px; }

    .pd-floating-video-header { height: 32px; padding-left: 10px; font-size: 11px; }

    .pd-floating-video-close { width: 22px; height: 22px; font-size: 17px; }

    .pd-floating-video-play span { width: 42px; height: 42px; font-size: 16px; }

    .pd-floating-video-label { padding: 7px 8px; font-size: 10px; }

    .pd-video-modal { padding: 15px; }

    .pd-video-modal-box { width: 100%; }

    .pd-video-modal-title { top: -34px; font-size: 14px; }

    .pd-video-close { top: -42px; width: 32px; height: 32px; font-size: 23px; }

}



@media (max-width: 380px) {

    .pd-floating-video { right: 13px; bottom: 75px; width: 165px; }

}



@media (prefers-reduced-motion: reduce) {

    .pd-floating-video, .pd-video-modal, .pd-video-modal-box { transition: none; }

    .pd-floating-video-play span { animation: none; }

}



/* =========================================================

   MOBILE RESPONSIVE FOR INLINE SPLIT LAYOUTS

   ========================================================= */

@media (max-width: 991px) {

    section#why-invest .container > div {

        flex-direction: column !important;

    }

    section#why-invest .container > div > div {

        flex: 1 1 100% !important;

        width: 100% !important;

    }

    section#strategic-location .container {

        display: block !important;

    }

    section#strategic-location .container > div {

        max-width: 100% !important;

        width: 100% !important;

        margin: 0 auto !important;

        padding: 0 15px !important;

    }

}



/* =========================================================

   EXACT CARD DESIGN FOR "WHAT SETS US APART"

   ========================================================= */



.koru-cards-section {

    padding: 70px 0 90px;

    background: #f5f0e1;

}



.koru-cards-grid {

    display: grid;

    grid-template-columns: 1fr 1.15fr 1fr;

    gap: 28px;

    max-width: 1200px;

    margin: 50px auto 0;

    padding: 0 20px;

    align-items: center;

}



.koru-card {

    position: relative;

    background: #313922;

    border-radius: 18px;

    overflow: hidden;

    box-shadow: 0 8px 25px rgba(0,0,0,0.12);

    transition: transform 0.4s ease, box-shadow 0.4s ease;

    display: flex;

    flex-direction: column;

}



.koru-card:hover {

    transform: translateY(-10px);

    box-shadow: 0 25px 50px rgba(0,0,0,0.25);

}



.koru-card-featured {

    transform: scale(1.05);

    z-index: 2;

    box-shadow: 0 20px 50px rgba(0,0,0,0.22);

}



.koru-card-featured:hover {

    transform: scale(1.05) translateY(-10px);

    box-shadow: 0 35px 70px rgba(0,0,0,0.3);

}



.koru-card-image-wrap {

    position: relative;

    width: 100%;

    height: 340px;

    overflow: hidden;

}



.koru-card-image-wrap img {

    width: 100%;

    height: 100%;

    object-fit: cover;

    display: block;

    transition: transform 0.6s ease;

}



.koru-card:hover .koru-card-image-wrap img {

    transform: scale(1.08);

}



.koru-card-image-wrap::after {

    content: "";

    position: absolute;

    inset: 0;

    background: linear-gradient(to top, rgba(26,53,40,0.3), transparent 40%);

    pointer-events: none;

}



.koru-villa-number {

    position: absolute;

    bottom: 55px;

    left: 22px;

    color: #fff;

    font-family: 'Fraunces', serif;

    font-size: 11px;

    letter-spacing: 2px;

    text-transform: uppercase;

    z-index: 2;

    line-height: 1;

}



.koru-villa-number strong {

    display: block;

    font-size: 34px;

    color: #fff;

    line-height: 1;

    font-weight: 400;

    font-family: 'Fraunces', serif;

    margin-top: 2px;

}



.koru-card-curve {

    position: absolute;

    top: 300px;

    left: 0;

    width: 100%;

    height: 45px;

    z-index: 3;

    pointer-events: none;

}



.koru-card-curve svg {

    width: 100%;

    height: 100%;

    display: block;

}



.koru-card-content {

    position: relative;

    flex: 1;

    display: flex;

    flex-direction: column;

    align-items: center;

    padding: 0 22px 22px;

    text-align: center;

    z-index: 4;

    margin-top: -1px;

}



.koru-card-logo {

    width: 60px;

    height: 60px;

    border-radius: 50%;

    background: #fff;

    display: flex;

    align-items: center;

    justify-content: center;

    margin-bottom: 12px;

    box-shadow: 0 4px 12px rgba(0,0,0,0.15);

    position: relative;

    z-index: 5;

    overflow: hidden;

}



.koru-card-logo svg {

    width: 60%;

    height: 60%;

    display: block;

}



.koru-card-title {

    font-family: 'Fraunces', serif;

    font-size: 20px;

    color: #fff;

    letter-spacing: 4px;

    text-transform: uppercase;

    margin: 0 0 4px;

    font-weight: 500;

}



.koru-card-subtitle {

    font-size: 10px;

    color: rgba(255,255,255,0.5);

    letter-spacing: 0.5px;

    margin: 0 0 16px;

    font-family: 'Fraunces', serif;

    font-style: italic;

    font-weight: 300;

}



.koru-card-features {

    display: flex;

    justify-content: space-between;

    align-items: center;

    width: 100%;

    margin-bottom: 18px;

    padding: 12px 0;

    border-top: 1px solid rgba(255,255,255,0.12);

    border-bottom: 1px solid rgba(255,255,255,0.12);

}



.koru-feature {

    display: flex;

    flex-direction: column;

    align-items: center;

    gap: 8px;

    flex: 1;

}



.koru-feature-icon {

    width: 24px;

    height: 24px;

    stroke: rgba(255,255,255,0.9);

    fill: none;

    stroke-width: 1.4;

    stroke-linecap: round;

    stroke-linejoin: round;

}



.koru-feature-text {

    font-size: 11px;

    color: rgba(255,255,255,0.85);

    letter-spacing: 0.3px;

    line-height: 1.2;

    font-family: 'Fraunces', serif;

    font-weight: 400;

}



.koru-feature-divider {

    width: 1px;

    height: 36px;

    background: rgba(255,255,255,0.12);

}



.koru-card-btn {

    display: inline-block;

    padding: 9px 28px;

    background: transparent;

    color: #fff;

    border: 1px solid rgba(255,255,255,0.35);

    border-radius: 50px;

    font-size: 10px;

    letter-spacing: 3px;

    text-transform: uppercase;

    text-decoration: none;

    font-family: 'Fraunces', serif;

    font-weight: 500;

    transition: all 0.35s ease;

    margin-top: auto;

    cursor: pointer;

}



.koru-card:hover .koru-card-btn {

    background: #fff;

    color: #1a3528;

    border-color: #fff;

    letter-spacing: 4px;

}



.koru-section-heading {

    text-align: center;

    max-width: 850px;

    margin: 0 auto;

}



.koru-section-heading .eyebrow {

    display: inline-block;

    font-size: 11px;

    letter-spacing: 4px;

    text-transform: uppercase;

    color: #8A8F69;

    margin-bottom: 14px;

    font-family: 'Fraunces', serif;

}



.koru-section-heading h2 {

    font-family: 'Fraunces', serif;

    font-size: 38px;

    color: #1a3528;

    letter-spacing: 1px;

    margin: 0 0 16px;

    font-weight: 500;

    line-height: 1.2;

}



.koru-section-heading p {

    color: #555;

    letter-spacing: 0.5px;

    line-height: 1.7;

    margin: 0 auto;

}



@media (max-width: 992px) {

    .koru-cards-grid {

        grid-template-columns: repeat(2, 1fr);

        gap: 24px;

    }

    .koru-card-featured {

        transform: none;

    }

    .koru-card-featured:hover {

        transform: translateY(-10px);

    }

    .koru-section-heading h2 {

        font-size: 32px;

    }

}



@media (max-width: 640px) {

    .koru-cards-section {

        padding: 50px 0 60px;

    }

    .koru-cards-grid {

        grid-template-columns: 1fr;

        max-width: 360px;

        gap: 28px;

        margin-top: 35px;

    }

    .koru-section-heading h2 {

        font-size: 26px;

    }

    .koru-section-heading p {

        font-size: 12px;

    }

    .koru-card-image-wrap {

        height: 280px;

    }

    .koru-card-curve {

        top: 240px;

    }

}



/* =========================================================

   KORU VILLA COMPARISON TABLE

   ========================================================= */



.koru-table-wrap {

    width: 100%;

    max-width: 1200px;

    margin: 40px auto;

    padding: 0 20px;

    overflow-x: auto;

}



.koru-table {

    width: 100%;

    border-collapse: collapse;

    font-family: 'Fraunces', serif;

    background: #ffffff;

    border-radius: 12px;

    overflow: hidden;

    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);

}



.koru-table thead {

    background: #1a3528;

}



.koru-table thead th {

    padding: 18px 20px;

    text-align: left;

    font-size: 12px;

    color: #ffffff;

    letter-spacing: 2px;

    text-transform: uppercase;

    font-weight: 500;

    border-bottom: 2px solid #8A8F69;

}



.koru-table tbody tr {

    border-bottom: 1px solid #ebe4cc;

    transition: background 0.25s ease;

}



.koru-table tbody tr:last-child {

    border-bottom: none;

}



.koru-table tbody tr:hover {

    background: #f9f6ee;

}



.koru-table tbody td {

    padding: 20px;

    font-size: 13px;

    color: #333;

    line-height: 1.6;

    vertical-align: top;

    text-align: justify;

}



.koru-table tbody td strong {

    color: #1a3528;

    font-size: 15px;

    font-weight: 600;

    letter-spacing: 1.5px;

    text-transform: uppercase;

    display: block;

    margin-bottom: 4px;

}



.koru-table tbody td span {

    display: block;

    font-size: 11px;

    color: #888;

    font-style: italic;

    margin-top: 2px;

}



@media (max-width: 768px) {

    .koru-table thead {

        display: none;

    }



    .koru-table,

    .koru-table tbody,

    .koru-table tr,

    .koru-table td {

        display: block;

        width: 100%;

    }



    .koru-table tbody tr {

        margin-bottom: 20px;

        border: 1px solid #ebe4cc;

        border-radius: 10px;

        padding: 10px;

        background: #fdfcf7;

    }



    .koru-table tbody td {

        padding: 10px 14px;

        border-bottom: 1px solid #f0ebd9;

        text-align: left;

        position: relative;

        padding-left: 130px;

    }



    .koru-table tbody td:last-child {

        border-bottom: none;

    }



    .koru-table tbody td::before {

        content: attr(data-label);

        position: absolute;

        left: 14px;

        top: 10px;

        font-size: 10px;

        letter-spacing: 1.5px;

        text-transform: uppercase;

        color: #8A8F69;

        font-weight: 600;

    }

}

.location-intel2 {

    padding: 120px 0;

    background: #f5f0e1;

    position: relative;

}



/* =========================================================

   KORU VILLA DESCRIPTIONS - FULL WIDTH FIXED

   ========================================================= */



.koru-villa-descriptions {

    width: 100%;

    max-width: 1200px;

    margin: 50px auto;

    padding: 0 20px;

    box-sizing: border-box;

}



.villa-desc-item {

    margin-bottom: 40px;

}



.villa-desc-item:last-child {

    margin-bottom: 0;

}



.villa-desc-name {

    font-family: 'Fraunces', Georgia, serif;

    font-size: 22px;

    color: #1a3528;

    letter-spacing: 1px;

    margin: 0 0 6px;

    font-weight: 600;

    line-height: 1.3;

}



.villa-desc-meta {

    font-family: 'Fraunces', Georgia, serif;

    font-size: 14px;

    color: #8A8F69;

    margin: 0 0 14px;

    font-style: italic;

    letter-spacing: 0.3px;

}



.villa-desc-text {

    font-family: 'Fraunces', Georgia, serif;

    font-size: 15px;

    line-height: 1.75;

    color: #3a3a3a;

    text-align: justify;

    hyphens: auto;

    margin: 0;

    width: 100%;

}



@media (max-width: 992px) {

    .koru-villa-descriptions {

        max-width: 100%;

        padding: 0 40px;

    }

}



@media (max-width: 640px) {

    .koru-villa-descriptions {

        padding: 0 20px;

        margin: 35px auto;

    }



    .villa-desc-item {

        margin-bottom: 30px;

    }



    .villa-desc-name {

        font-size: 19px;

    }



    .villa-desc-meta {

        font-size: 13px;

    }



    .villa-desc-text {

        font-size: 14px;

        text-align: left;

    }

}



/* =========================================================

   PREMIUM ANIMATIONS — The Koru Ville

   ========================================================= */



@keyframes heroFadeUp {

    from { opacity: 0; transform: translateY(30px); }

    to   { opacity: 1; transform: translateY(0); }

}



.hero-inner .eyebrow,

.hero-inner h1,

.hero-inner .hero-sub,

.hero-inner .lede,

.hero-inner .hero-actions,

.hero-inner .hero-stats {

    opacity: 0;

    animation: heroFadeUp 0.9s cubic-bezier(0.22, 1, 0.36, 1) forwards;

}

.hero-inner .eyebrow       { animation-delay: 0.1s; }

.hero-inner h1             { animation-delay: 0.25s; }

.hero-inner .hero-sub      { animation-delay: 0.45s; }

.hero-inner .lede          { animation-delay: 0.6s; }

.hero-inner .hero-actions  { animation-delay: 0.75s; }

.hero-inner .hero-stats    { animation-delay: 0.9s; }



.hero-inner .hero-stats > div {

    opacity: 0;

    animation: heroFadeUp 0.7s cubic-bezier(0.22, 1, 0.36, 1) forwards;

}

.hero-inner .hero-stats > div:nth-child(1) { animation-delay: 0.95s; }

.hero-inner .hero-stats > div:nth-child(2) { animation-delay: 1.05s; }

.hero-inner .hero-stats > div:nth-child(3) { animation-delay: 1.15s; }

.hero-inner .hero-stats > div:nth-child(4) { animation-delay: 1.25s; }



.gold-btn,

.outline-btn {

    position: relative;

    overflow: hidden;

    transition: all 0.35s cubic-bezier(0.22, 1, 0.36, 1);

}

.gold-btn:hover,

.outline-btn:hover {

    transform: translateY(-3px);

    box-shadow: 0 12px 28px rgba(49, 57, 34, 0.22);

}

.gold-btn::after,

.outline-btn::after {

    content: "";

    position: absolute;

    top: 0;

    left: -100%;

    width: 100%;

    height: 100%;

    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.25), transparent);

    transition: left 0.6s ease;

    pointer-events: none;

}

.gold-btn:hover::after,

.outline-btn:hover::after {

    left: 100%;

}



.koru-card,

.who-card,

.why-card,

.loc-card,

.amen-card,

.unlock-card {

    transform-style: preserve-3d;

    transition: transform 0.4s cubic-bezier(0.22, 1, 0.36, 1),

                box-shadow 0.4s ease;

    will-change: transform;

}

.koru-card:hover,

.who-card:hover,

.why-card:hover,

.loc-card:hover,

.amen-card:hover,

.unlock-card:hover {

    transform: translateY(-6px) scale(1.02);

    box-shadow: 0 20px 45px rgba(49, 57, 34, 0.15);

}



.section-vine svg path {

    fill: var(--c-forest-olive);

    fill-opacity: 0;

    stroke: var(--c-forest-olive);

    stroke-width: 1;

    vector-effect: non-scaling-stroke;

    transition: fill-opacity 1s ease-out;

}



.marquee-wrap:hover .marquee-track,

.top-marquee:hover .top-marquee-track {

    animation-play-state: paused;

}



.reveal {

    opacity: 0;

    transform: translateY(28px);

    transition: opacity 0.8s cubic-bezier(0.22, 1, 0.36, 1),

                transform 0.8s cubic-bezier(0.22, 1, 0.36, 1);

}

.reveal.is-visible {

    opacity: 1;

    transform: translateY(0);

}



@media (prefers-reduced-motion: reduce) {

    .hero-inner .eyebrow,

    .hero-inner h1,

    .hero-inner .hero-sub,

    .hero-inner .lede,

    .hero-inner .hero-actions,

    .hero-inner .hero-stats,

    .hero-inner .hero-stats > div {

        opacity: 1 !important;

        animation: none !important;

    }

    .gold-btn, .outline-btn,

    .koru-card, .who-card, .why-card, .loc-card, .amen-card, .unlock-card {

        transition: none !important;

    }

    .gold-btn::after, .outline-btn::after {

        display: none !important;

    }

    .reveal {

        opacity: 1 !important;

        transform: none !important;

    }

}



/* =========================================================

   FAQ READ MORE / SHOW LESS  — NEW ADDITION

   ========================================================= */

.faq-hidden {

    max-height: 0;

    overflow: hidden;

    opacity: 0;

    transition: max-height 0.55s cubic-bezier(0.4, 0, 0.2, 1),

                opacity 0.4s ease;

}



.faq-hidden.faq-open {

    max-height: 8000px;

    opacity: 1;

}



.faq-readmore-wrap {

    text-align: center;

    margin-top: 34px;

}



.faq-readmore-btn {

    display: inline-flex;

    align-items: center;

    gap: 10px;

    padding: 14px 36px;

    background: transparent;

    border: 1px solid #313922;

    color: #313922;

    font-family: 'Jost', sans-serif;

    font-size: 13px;

    letter-spacing: .14em;

    text-transform: uppercase;

    font-weight: 600;

    border-radius: 2px;

    cursor: pointer;

    transition: all 0.35s ease;

}



.faq-readmore-btn:hover {

    background: #313922;

    color: #EBE4CC;

    transform: translateY(-2px);

    box-shadow: 0 12px 28px rgba(49, 57, 34, 0.18);

}



.faq-readmore-icon {

    transition: transform 0.4s ease;

    stroke: currentColor;

    flex-shrink: 0;

}



.faq-readmore-btn.faq-expanded .faq-readmore-icon {

    transform: rotate(180deg);

}

</style>

<script type="application/ld+json">

{

  "@context": "https://schema.org",

  "@type": "Organization",

  "name": "The Koru Ville",

  "url": "https://thekoruville.com/",

  "logo": "https://thekoruville.com/assets/img/Logo.webp",

  "sameAs": [

    "https://www.facebook.com/TheKoruVille",

    "https://x.com/TheKoruVille",

    "https://www.youtube.com/@TheKoruVilleOfficial",

    "https://www.linkedin.com/company/the-koru-ville",

    "https://www.instagram.com/thekoruville/",

    "https://in.pinterest.com/thekoruville/"

  ]

}

</script>

<script type="application/ld+json">

{

  "@context": "https://schema.org",

  "@type": "RealEstateAgent",

  "name": "The Koru Ville",

  "image": "https://thekoruville.com/assets/img/Logo.webp",

  "@id": "",

  "url": "https://thekoruville.com/",

  "telephone": "+91 8377000300",

  "address": {

    "@type": "PostalAddress",

    "streetAddress": "The Koru Ville, Kilawali,Kashipur",

    "addressLocality": "Uttarakhand",

    "postalCode": "244712",

    "addressCountry": "IN"

  },

  "geo": {

    "@type": "GeoCoordinates",

    "latitude": 29.314020180157865,

    "longitude": 78.95526974788109

  },

  "openingHoursSpecification": [{

    "@type": "OpeningHoursSpecification", "dayOfWeek": "Monday", "opens": "10:00", "closes": "19:00"

  },{

    "@type": "OpeningHoursSpecification", "dayOfWeek": "Tuesday", "opens": "10:00", "closes": "19:00"

  },{

    "@type": "OpeningHoursSpecification", "dayOfWeek": "Wednesday", "opens": "10:00", "closes": "19:00"

  },{

    "@type": "OpeningHoursSpecification", "dayOfWeek": "Thursday", "opens": "10:00", "closes": "19:00"

  },{

    "@type": "OpeningHoursSpecification", "dayOfWeek": "Friday", "opens": "10:00", "closes": "19:00"

  },{

    "@type": "OpeningHoursSpecification", "dayOfWeek": "Saturday", "opens": "10:00", "closes": "19:00"

  },{

    "@type": "OpeningHoursSpecification", "dayOfWeek": "Sunday", "opens": "10:00", "closes": "19:00"

  }] 

}

</script>



<script type="application/ld+json">

{

  "@context": "https://schema.org",

  "@type": "FAQPage",

  "mainEntity": [{

    "@type": "Question",

    "name": "What is The Koru Ville?",

    "acceptedAnswer": {

      "@type": "Answer",

      "text": "The Koru Ville is an upcoming resort style community of plots and villas in Kilawali, Kashipur, Uttarakhand, spread across 3.5 acres. Buyers choose one of three plot categories, Mayoora, Mriga or Simha, which the project team builds to a fixed design. The township also includes a clubhouse, a common pool and a restaurant-themed plot cluster."

    }

  },{

    "@type": "Question",

    "name": "Where are The Koru Ville plots in Kashipur Uttarakhand located?",

    "acceptedAnswer": {

      "@type": "Answer",

      "text": "The Koru Ville plots are in Kilawali, Kashipur, Uttarakhand – 244712, along the Kashipur–Ramnagar highway corridor in Udham Singh Nagar district. The project sits just outside the notified boundary of Jim Corbett National Park, at the park's gateway."

    }

  },{

    "@type": "Question",

    "name": "How far is the project from Jim Corbett National Park?",

    "acceptedAnswer": {

      "@type": "Answer",

      "text": "The Koru Ville is just 15 minutes by drive from Phato Gate, one of the few Jim Corbett safari gates open all year round, including through the monsoon season."

    }

  },{

    "@type": "Question",

    "name": "What plot sizes are available?",

    "acceptedAnswer": {

      "@type": "Answer",

      "text": "The Koru Ville plots are available starting from 111 sq. yd, with additional sizes at 125 sq. yd and 139 sq. yd."

    }

  },{

    "@type": "Question",

    "name": "Is Kilawali located inside Jim Corbett National Park?",

    "acceptedAnswer": {

      "@type": "Answer",

      "text": "No. The Koru Ville is located just outside the notified boundary of Jim Corbett National Park, along the highway corridor that serves as the gateway to the park — not inside the reserve itself."

    }

  },{

    "@type": "Question",

    "name": "Is the project suitable for full-time living or only weekend stays?",

    "acceptedAnswer": {

      "@type": "Answer",

      "text": "Both. With a school roughly 15 minutes away and a hospital around 34 minutes out, along with nearby rail and highway access, The Koru Ville Kilawali is designed to support full-time residents as well as weekend and holiday owners."

    }

  },{

    "@type": "Question",

    "name": "How large is the township?",

    "acceptedAnswer": {

      "@type": "Answer",

      "text": "The township spans 3.5 acres of thoughtfully planned, resort-themed residential plots."

    }

  },{

    "@type": "Question",

    "name": "When will the project officially launch?",

    "acceptedAnswer": {

      "@type": "Answer",

      "text": "Launch details, including final pricing, allotment process, and site visit scheduling, will be announced as they're confirmed."

    }

  },{

    "@type": "Question",

    "name": "What makes residential plots in Jim Corbett different from plots elsewhere in Uttarakhand?",

    "acceptedAnswer": {

      "@type": "Answer",

      "text": "Plots in the Jim Corbett belt sit in the Terai region, where sal forests, seasonal rivers, and proximity to India's oldest national park create a cooler climate and a different pace of life compared to plains-based townships elsewhere in the state. The draw here isn't just land — it's direct access to a wildlife corridor that has attracted visitors for close to a century, along with the highway and market infrastructure that has grown up around it."

    }

  },{

    "@type": "Question",

    "name": "What should buyers verify before purchasing residential plots in Jim Corbett?",

    "acceptedAnswer": {

      "@type": "Answer",

      "text": "As with any land purchase near an eco-sensitive zone, buyers should confirm clear land title, check zoning status with a local advocate, and verify that the project has the necessary regulatory approvals before booking. It's also worth visiting the site in person to confirm access roads and terrain match what's shown in marketing material, rather than relying on photos alone."

    }

  },{

    "@type": "Question",

    "name": "What can owners of residential plots in Jim Corbett actually do in the area?",

    "acceptedAnswer": {

      "@type": "Answer",

      "text": "Beyond the safari itself, the region around Jim Corbett is suited to birdwatching, riverside walks near the dam, and short treks through the surrounding forest belt. For owners who visit periodically rather than living full-time, this gives the plot a purpose even outside of construction — a base for repeat visits tied to the park's activities and seasons."

    }

  },{

    "@type": "Question",

    "name": "What is the official website for The Koru Ville?",

    "acceptedAnswer": {

      "@type": "Answer",

      "text": "The official website for The Koru Ville is www.thekoruville.com. The Koru Ville is a resort-themed residential plotted township located in Kilawali, Uttarakhand, at the gateway to Jim Corbett National Park. Any other website, landing page, or listing claiming to represent The Koru Ville is not authorized."

    }

  },{

    "@type": "Question",

    "name": "What is the RERA status of The Koru Ville?",

    "acceptedAnswer": {

      "@type": "Answer",

      "text": "RERA registration for The Koru Ville is currently upcoming. A registration number has not yet been issued."

    }

  },{

    "@type": "Question",

    "name": "Can The Koru Ville be used as a weekend home near Jim Corbett?",

    "acceptedAnswer": {

      "@type": "Answer",

      "text": "Yes. The Koru Ville is planned as a second home or holiday retreat, with villas that have private pools and a project team that looks after the community between visits. Delhi NCR is roughly 5–6 hours by road. Owner stay days and rental terms are shared in full at the time of booking."

    }

  },{

    "@type": "Question",

    "name": "What are the Jim Corbett safari zones?",

    "acceptedAnswer": {

      "@type": "Answer",

      "text": "Jim Corbett's safari zones include Dhikala, Bijrani, Jhirna, Dhela, Durga Devi, Garjia and Phato, and some operators also list Sitabani, Pakhro and Sonanadi. Opening dates differ by zone and season, so check the Uttarakhand Forest Department's official booking portal before planning. Phato Gate, the nearest gate to The Koru Ville, is about 15 minutes by drive."

    }

  },{

    "@type": "Question",

    "name": "Which is the best gate for a Jim Corbett safari?",

    "acceptedAnswer": {

      "@type": "Answer",

      "text": "No single gate is best for everyone; it depends on the season and what you want to see. Sources list Jhirna and Dhela as open through the year, while Dhikala and Bijrani run in the cooler months. Phato Gate is the most convenient from The Koru Ville, about 15 minutes by drive."

    }

  },{

    "@type": "Question",

    "name": "Which hill stations are near Kashipur?",

    "acceptedAnswer": {

      "@type": "Answer",

      "text": "Kumaon hill stations such as Nainital, Bhimtal, Sattal, Mukteshwar and Ranikhet are popular trips from the Kashipur–Ramnagar belt. Travel times depend on the route and season, so check them on a map before planning a visit."

    }

  },{

    "@type": "Question",

    "name": "What is the Ramnagar Dehradun Express?",

    "acceptedAnswer": {

      "@type": "Answer",

      "text": "The Ramnagar–Dehradun Express is the first direct express train between Ramnagar and Dehradun, flagged off on 18 July 2026. It runs on Wednesdays and Fridays (trains 15310 and 15309) and halts at Kashipur, Roshanpur, Pipalsana, Moradabad, Najibabad and Haridwar. Please check the current timetable on IRCTC or National Train Enquiry System before travelling."

    }

  },{

    "@type": "Question",

    "name": "Does The Koru Ville offer properties in Jim Corbett?",

    "acceptedAnswer": {

      "@type": "Answer",

      "text": "offers residential plots with fixed villa designs at the gateway to Jim Corbett, in Kilawali, Kashipur, just outside the notified boundary of Jim Corbett National Park. As with any land purchase, buyers should confirm the title, zoning and approvals before booking."

    }

  },{

    "@type": "Question",

    "name": "Looking for plots near me in the Kashipur–Ramnagar area?",

    "acceptedAnswer": {

      "@type": "Answer",

      "text": "The Koru Ville's plots are in Kilawali on the Kashipur–Ramnagar corridor. You can find the site on the map in the contact section and book a private site visit through the enquiry form or by phone."

    }

  }]

}

</script>



<!-- Google tag (gtag.js) -->

<script async src="https://www.googletagmanager.com/gtag/js?id=G-MSV6W3KVFF"></script>

<script>

  window.dataLayer = window.dataLayer || [];

  function gtag(){dataLayer.push(arguments);}

  gtag('js', new Date());

  gtag('config', 'G-MSV6W3KVFF');

</script>

@endverbatim

@endsection



@section('content')



<!-- ============ HERO ============ -->

<section class="hero" id="home">

  <div class="section-vine-clip" aria-hidden="true">

    <div class="section-vine section-vine-left"><svg viewBox="0 0.0 734.23 460" preserveAspectRatio="xMidYMid slice"><use href="#vine-left" xlink:href="#vine-left"/></svg></div>

    <div class="section-vine section-vine-right"><svg viewBox="0 0.0 734.24 460" preserveAspectRatio="xMidYMid slice"><use href="#vine-right" xlink:href="#vine-right"/></svg></div>

  </div>

  <div class="container hero-inner">

    <span class="eyebrow">The Koru Ville &middot; Kilawali, Uttarakhand</span>

    <h1>The Koru Ville</h1>

    <div class="hero-sub">Resort-Themed Plots at the Gateway to Jim Corbett</div>

    <p class="lede">Welcome to The Koru Ville Kilawali &mdash; an upcoming resort style community of plots and villas in Kashipur, Uttarakhand, just 15 minutes by drive from Phato Gate, one of the Jim Corbett safari gates.</p>

    <div class="hero-actions">

      <button class="gold-btn" onclick="openModal('offer')">Enquire About Plots</button>

      <button class="gold-btn" onclick="openModal('brochure')">Download Brochure</button>

      <button class="gold-btn" onclick="openModal('offer')">Book a Site Visit</button>

    </div>

    <div class="hero-stats">

      <div><b>3.5 Acres</b><span>Resort-Themed Township</span></div>

      <div><b>15 Min</b><span>Drive to Phato Gate</span></div>

      <div><b>111 sq.yd</b><span>Plots Onwards</span></div>

      <div><b>Walking Distance</b><span>Tumaria Dam</span></div>

    </div>

  </div>

</section>



<!-- ============ ABOUT ============ -->

<section class="about texture-leaf" id="about">

  <div class="section-vine-clip" aria-hidden="true">

    <div class="section-vine section-vine-left"><svg viewBox="0 96.1 734.23 460" preserveAspectRatio="xMidYMid slice"><use href="#vine-left" xlink:href="#vine-left"/></svg></div>

    <div class="section-vine section-vine-right"><svg viewBox="0 96.1 734.24 460" preserveAspectRatio="xMidYMid slice"><use href="#vine-right" xlink:href="#vine-right"/></svg></div>

  </div>

  <div class="container about-grid">

    <div class="about-media reveal">

      <img class="img-main" src="assets/img/tigerzindahai.webp" alt="Forest landscape near Jim Corbett National Park">

      <div class="img-float"><img src="/assets/img/thekoruville.webp" alt="The Koru Ville site in Kilawali, Uttarakhand"></div>

    </div>

    <div class="about-copy reveal">

      <span class="eyebrow">About The Koru Ville</span>

      <h2 class="h2">A Resort Style Community at the Gateway to Jim Corbett</h2>

      <p class="lede">The Koru Ville is a gated, resort-style plotted township in Kilawali, Udham Singh Nagar, on the Kashipur–Ramnagar road. It is about 15 minutes from Phato Gate, one of the Jim Corbett safari gates, and within walking distance of Tumaria Dam.</p>

      <p class="lede">Choose one of three plot categories, 111, 125 or 139 sq. yd, and the Koru Ville team builds a duplex villa to that category’s fixed design within two years of purchase. Every villa design includes a private pool, and residents share a clubhouse and a common pool across the 3.5-acre township. Planned as a second home near Jim Corbett for families in Delhi NCR and other cities, it comes with owner stay days and a managed rental model, while the project team handles upkeep.</p>

      <p class="lede">Koru is a Māori word for the unfurling fern frond, a symbol of new beginnings.</p>

     

     <!-- <ul class="about-list">

        <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#8A8F69" stroke-width="1.6"><path d="M20 6L9 17l-5-5"/></svg> Gated township across 3.5 acres</li>

        <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#8A8F69" stroke-width="1.6"><path d="M20 6L9 17l-5-5"/></svg> three plot categories on 111, 125 and 139 sq. yd plots</li>

        <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#8A8F69" stroke-width="1.6"><path d="M20 6L9 17l-5-5"/></svg> A resort style community with one design theme throughout</li>

        <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#8A8F69" stroke-width="1.6"><path d="M20 6L9 17l-5-5"/></svg> A private pool in every villa, plus a clubhouse and a common pool</li>

        <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#8A8F69" stroke-width="1.6"><path d="M20 6L9 17l-5-5"/></svg> A managed second home with owner stay days and a managed rental model</li>

      </ul> -->

    </div>

  </div>

</section>



<!-- ============ WHY INVEST ============ -->

<section class="location-intel koru-why-invest" id="connectivity">



    <div class="section-vine-clip" aria-hidden="true">

        <div class="section-vine section-vine-left">

            <svg viewBox="0 192.2 734.23 460" preserveAspectRatio="xMidYMid slice">

                <use href="#vine-left" xlink:href="#vine-left"></use>

            </svg>

        </div>



        <div class="section-vine section-vine-right">

            <svg viewBox="0 192.2 734.24 460" preserveAspectRatio="xMidYMid slice">

                <use href="#vine-right" xlink:href="#vine-right"></use>

            </svg>

        </div>

    </div>



    <div class="container">



        <div class="koru-why-invest-layout">



            <!-- TEXT -->

            <div class="koru-why-invest-content">



                <div class="section-intro reveal">



                    <span class="eyebrow">Why Invest Here</span>



                    <h2 class="h2">

                        Why Invest in Residential Plots Near Jim Corbett & Kashipur?

                    </h2>



                    <p class="lede">

                        Kilawali already sits on a working road network. National highways link it to Delhi-NCR, Moradabad, Kashipur and Ramnagar, Ramnagar’s railway station gives it a direct rail connection to the capital, and Pantnagar Airport is a short drive away for domestic flights.

                    </p>



                    <p class="lede">

                        Rail connectivity has also improved. The Ramnagar–Dehradun Express, the first direct express between Ramnagar and Dehradun, was flagged off in July 2026 and halts at Kashipur, Roshanpur, Pipalsana, Moradabad, Najibabad and Haridwar, linking the Kumaon and Garhwal regions by rail. A road connectivity project through Moradabad, Kashipur and Ramnagar, and tourism infrastructure upgrades around Ramnagar, have also been proposed, and their timelines rest with the authorities concerned.

                    </p>



                </div>



            </div>





            <!-- IMAGE -->

            <div class="koru-why-invest-image">



                <img

                    src="https://thekoruville.com/assets/img/villaview.webp"

                    alt="Why Invest in The Koru Ville"

                    loading="lazy"

                >



            </div>



        </div>



    </div>



</section>



<!-- ============ THE PLOTS: WHAT'S COMING ============ -->

<section class="why-corbett texture-mountain" id="plots">

  <div class="section-vine-clip" aria-hidden="true">

    <div class="section-vine section-vine-left"><svg viewBox="0 288.3 734.23 460" preserveAspectRatio="xMidYMid slice"><use href="#vine-left" xlink:href="#vine-left"/></svg></div>

    <div class="section-vine section-vine-right"><svg viewBox="0 288.3 734.24 460" preserveAspectRatio="xMidYMid slice"><use href="#vine-right" xlink:href="#vine-right"/></svg></div>

  </div>

  <div class="container">

    <div class="section-intro reveal">

      <h2 class="h2">Resort-Themed Residential Plots in Kashipur, Uttarakhand</h2>

      <p class="lede">A resort-themed plotted community designed for the way you want to live, gather and build.</p>

    </div>

    <div class="why-grid">

      <div class="why-card reveal"><h3>Resort-Themed Residential Plots in Kashipur</h3><p>Choose from plots starting at 111 sq. yd., with 125 and 139 sq. yd. options, all planned within a resort-inspired layout rather than a conventional residential grid.</p></div>

      <div class="why-card reveal"><h3>Restaurant-Themed Plot Cluster</h3><p>A dedicated cluster of restaurant-themed plots is planned around open dining areas and shared gathering spots for owners who think of their home as somewhere to host as much as somewhere to live.</p></div>

      <div class="why-card reveal"><h3>Gated, Resort-Style Infrastructure</h3><p>Wide internal roads, a secured boundary wall, clearly marked plot divisions, and shared resort-style common areas define the layout — built around green, open surroundings.</p></div>

      <div class="why-card reveal"><h3>Build It Around Your Life</h3><p>Give a shape to your plot into a luxury villa through three resort-themed designs: Simha, Mrigha, and Mayoora.</p></div>

      <div class="why-card reveal"><h3>A Destination That Pauses Fast-Paced Life</h3><p>Jim Corbett has been a central attraction for wildlife enthusiasts and travellers for generations. Its forests, open landscapes, and slower pace offer a natural escape from the constant rush of city life.</p></div>

      <div class="why-card reveal"><h3>A Destination in Its Early Chapter</h3><p>Compared to established hill stations like Nainital or Mussoorie, the Kashipur–Ramnagar corridor is still developing, with rail connectivity such as the new Ramnagar–Dehradun Express taking shape around it.</p></div>

    </div>

  </div>

</section>



<!-- ============ WHAT SETS US APART (SHORTER GREEN SECTION) ============ -->

<section class="koru-cards-section" id="stand-out">

  <div class="section-vine-clip" aria-hidden="true">

    <div class="section-vine section-vine-left"><svg viewBox="0 384.4 734.23 460" preserveAspectRatio="xMidYMid slice"><use href="#vine-left" xlink:href="#vine-left"/></svg></div>

    <div class="section-vine section-vine-right"><svg viewBox="0 384.4 734.24 460" preserveAspectRatio="xMidYMid slice"><use href="#vine-right" xlink:href="#vine-right"/></svg></div>

  </div>



  <div class="container">

    <div class="koru-section-heading">

      <span class="eyebrow">Plot Categories & Villa Designs</span>

      <h2>Residential Plots Near Jim Corbett: Mayoora, Mriga & Simha</h2>

      <p>Every villa at The Koru Ville is a ground-floor + first-floor duplex with its own private pool. You choose the category that fits your plot size and the number of people who will stay. The Koru Ville team then builds it to that category’s fixed design, so all three sit in the same resort-style layout. To learn about residential plot prices near Jim Corbett, don’t hesitate to connect with our dedicated team. </p>

    </div>



    <div class="koru-cards-grid">

      

      <!-- CARD 1 -->

      <div class="koru-card">

        <div class="koru-card-image-wrap">

          <img src="assets/img/mayura.webp" alt="Mayoora 2BHK villa design with plunge pool at The Koru Ville">

        </div>

        

        <div class="koru-card-curve">

          <svg viewBox="0 0 400 50" preserveAspectRatio="none">

            <path d="M0,50 Q200,-15 400,50 L400,50 L0,50 Z" fill="#313922"/>

          </svg>

        </div>



        <div class="koru-card-content">

          <div class="koru-card-logo">

            <svg xmlns="http://www.w3.org/2000/svg" version="1.1" viewBox="0 0 1920 1920" fill="#1a3528" stroke="#1a3528" stroke-width="0.5" stroke-miterlimit="10">

  <path d="M1264.39,706.58c-10.5,22.37-21.23,41.03-26.81,63.67-13.85,56.26-.26,112.77,40.62,154.28,20.76,21.08,44.15,38.3,68.68,55.37l111.23,77.36c44.48,35.94,79.91,79.97,108.98,128.87,34.03,57.25,50.8,120.38,46.59,186.47-3.37,52.94-22.68,97.65-53.81,139.91-52.72,71.56-120.39,127.45-197.74,171.59-44.02,25.11-87.83,45.86-139.27,58.72,77.62-61.92,137.86-106.5,194.55-188.45,47.18-68.21,83.44-169.79,49.53-247.66-7.57,54.31-21.2,105.75-60.73,142.64,9.53-73.3-7.36-139.02-47.17-197.44-27.84-40.85-65.01-71.33-103.22-102.57l-74.32-60.76c-59.07-55.02-89.03-128.95-85.58-210.51,4.98-117.88,73.36-240.58,188.19-267.21,112.03-25.98,242.27,50.22,240.75,170.11,44.22,35.52,85.91,81.81,79.39,141.45-57.23-59.09-149.63-95.24-221.82-57.23-22.95,12.08-33.99,32.79-32.54,61.74-72.62-36.7-107.63-122.98-72.06-197.08,18.68,38.67,51.11,63.51,92.26,70.33l104.29,17.29c-15.96-18-40.47-25.75-65.02-27.32-45.42-2.9-81.44-31.09-88.32-76.52l-18.75-30.08c46.32,2.31,90.82,14.73,120.17,50.33,14.82,17.98,20.32,41.84,43.68,54.82-11.9-64.42-54.45-114.97-123.54-120.81l-60.48.92-17.72,37.78ZM1381.55,749.15c1.72-14.6,1.58-20.88-2.3-23.14-3.47-2.02-14.84-4.51-17.32-1.59-3.12,3.67-.62,15.66,2.61,19.26,3.76,4.19,14.19,7.85,17.01,5.46Z"/>

  <path d="M1214.51,1211.45c32.58,199.05-31.94,379.43-177.82,512.96-31.67,28.99-63.03,50.75-102.08,70.32-96.68,2.46-196.06-11.49-280.09-61.97-50.46-54.19-14.96-143.3,35.59-198.43,43.86-47.83,80.29-97.51,111.73-154.68,24.05-43.72,52.07-83.5,88.19-117.81,24-22.8,51.94-37.97,79.45-56.95-122.78,18.01-178.83,130.95-230.38,232.61-22.48,38.2-44.24,75.09-85.47,98.99,33.73-54.03,42.17-110.69,31.36-171.08-14.58-81.46,27.27-137.41,95.75-177.97,87.93-52.08,191.62-70.03,292.4-51.95,45.81,8.22,88.43,22.58,125.5,52.48-123.17,4.25-221.41,77.52-265.23,188.49-11.7,29.62-28.89,50.37-53.03,71.46l-68.16,59.56c-22.53,19.69-36.27,49.58-46.11,77.53-15.37,43.67-11.44,89.12,10.97,127.63,32.82,56.41,103.18,71.92,154.64,31.23,48.37-38.25,69.26-99.18,56.23-160.55l-24.24-81.27c-19.59-57.96-11.53-115.85,20.99-167.08,49.65-78.22,135.21-123.93,229.8-123.54ZM1069.04,1440.77c18.16-51.42,49.57-92.96,89.19-132.4-62.4,11.92-94.13,69.88-89.19,132.4Z"/>

  <path d="M474.8,1491.71c6.06,28.14,20.21,54.15,42.52,68.75,34.96,22.87,73.35,13.82,113.49-5.25-31.47,50.03-47.77,99.92-30.5,155.78-85.52-41.28-193.06-121.3-234.72-201.06-32.82-62.81,3.98-155.76,53.8-210.53,46.3-50.91,77.1-107.92,90.41-176,6.7-34.27,20.76-65.8,42.77-92.35,100.02-95.11,306.43-76.8,419.52,3.85-128.72-8.82-247.16,16.1-353.63,79.39-48.63,33.42-91.4,69.8-119.7,124.81l69.27-54.57c106.55-90.47,242.91-137.22,383.23-122.84,47.94,4.91,93.01,19.09,133.51,49.67-44.76-2.75-87.46-7.24-132.16-3.39-104.37,8.98-197.34,53.69-273.04,124.46-24.48,22.88-112.42,37.49-166.92,110.18-32.1,42.82-49.58,94.64-37.84,149.09Z"/>

  <path d="M507.3,813.14c21.11-33.33,49.23-60.39,85.71-72.36,28.55-9.37,57.32-9.34,88.63-13.18-68.52-19.64-137.9-33.33-210.29-36.63-46.89-2.14-93.41,5.6-131.35,30.84-45.74,30.43-75.31,77.28-79.88,131.05-1.42,34.78,11.62,64.19,42,81.55-54.97,24.89-96.74,59.89-129.59,112.38-17.87-100.76-13.75-244.05,34.77-335.94,41.86-79.28,123.73-125.34,214.19-118.15,103.49,8.22,250.78,56.42,338.44,110.35,71.23,43.82,134.58,95.45,179.35,169.85l-56.82-25.5c-89.15-40.01-188.31-38.12-278.04,1.18l-106.12,46.49c-25.23,11.05-52.75,13.6-81.96,15.84,37.52-26.81,65.71-57.9,90.96-97.77Z"/>

  <path d="M1660.61,1323.45c-4.15-52.45-13.88-102.17-37.51-151.83,43.8-108.86,58.08-228.96,29.65-344.73-28.04-114.18-89.16-215.42-180.18-288.44l-78.08-51.32c31.03-60.51,38.65-124.89,11.39-190.46,62.69,28.16,115.33,68.04,161.48,118.73,105.57,115.94,171.37,263.85,185.66,420.81,10.79,118.54-4.25,233.72-33.42,347.87-15.53,48.23-31.06,92.24-58.98,139.38Z"/>

  <path d="M377.59,1297.73c-38.58,45.05-57.34,95.61-61.81,158.03-63.72-80.07-111.03-182.54-126.6-285.54-15.96-105.55,67.67-196.27,168.27-220.78l56.78-10.93c59.27-7.17,114.23-23.14,167.74-49.15,34.38-16.71,68.42-31.49,106.07-39.69,120.21-26.17,256.35,56.28,318.43,166.16-116.77-75.68-235.14-84.58-366.24-56.83-99.28,20.26-214.27,36.88-289.11,104.7-51.38,46.56-75.8,114.96-59.07,180.84,12.84,36.91,39.33,57.97,85.55,53.19Z"/>

  <path d="M647.29,430.36c-38.95-21.43-82.61-31.27-124.55-22.61-68.95,14.24-121.63,69.11-125.86,140.97-69.33,11.02-125.8,41.76-180.39,90.53,30.67-86.19,78.8-159.06,133.78-225.62,59.11-58.69,112.59-115.37,199.08-113.01,141.6,3.87,239.08,107.61,298.68,229.49,19.4,44.95,36.5,89.31,45.43,141.52-46.94-56.64-94.11-107.68-145.94-158.37-31.39-30.69-60.09-60.82-100.22-82.9Z"/>

  <path d="M989.98,350.62c-54.42,63.74-81.99,139.24-92.19,224.22-22.6-43.76-38-89.2-46.06-137.43-23.08-138.26,77.85-247.54,201.73-296.96,98.83,8.64,190.67,37.65,276.36,93.08-128.77-8.05-253.83,11.76-339.84,117.09Z"/>

  <path d="M1167.2,1732.74c-52.45,34.4-108.13,58.23-172.51,62.56,86.22-58.09,159.58-126.94,205.65-219.62,57.1-114.87,68.91-243.76,45.52-371.85,130.79,103.13,142.03,284.06,43.65,414.33-34.5,45.67-72.02,84.22-122.31,114.58Z"/>

  <path d="M794.66,329.32c-93.3-57.6-179.78-64.01-290.38-59.08,137.15-111.84,302.33-164.62,480.94-138.23-47.6,24.41-91.32,51.9-127.16,91.63-26.84,30.85-48.14,62.21-63.41,105.68Z"/>

  <path d="M923.46,798.9c-54.44-54.37-110.17-97.01-175.66-133.69-61.09-31.8-124.6-53.21-193.09-76.32,28.55-5.79,57.19-12.97,85.63-24.57,27.03-11.02,55.13-14.38,83.35-6.45,43.37,15.77,77.16,43.31,107.22,78.15,42,46.04,73.17,99.82,92.54,162.87Z"/>

  <path d="M901.22,1527.42c37.39,47.2,52.77,107.89,15.16,155.3-14.74,18.58-37.29,29.69-61.04,22.5-19.68-5.96-37.21-22.97-41.55-47.15-10.59-59.02,27.91-116.53,87.43-130.64Z"/>

  <path d="M457.91,757.46c1.18,66.3-48.45,134.83-111.54,129.52-12.96-1.09-27.84-8.31-34.08-15.79-10-11.99-12.3-27.43-9.81-43.07,6.57-41.32,39.73-72.77,80.97-79.84,25.25-4.33,50.11-.69,74.46,9.19Z"/>

  <path d="M624.66,1477.77c-12.71,22.78-36.6,36.53-61.2,33.97-28.88-3.01-46.63-28.72-47.04-58.19-.83-58.96,48.13-105.36,107.05-110.04,18.81,43.58,25.07,91.48,1.2,134.27Z"/>

  <path d="M634.97,492.35c1.31,33.54-81.57,89.72-146.64,52.82-21.29-12.07-30.34-36.71-17.18-58.2,22.82-37.27,66.01-52.56,109.39-41.38,21.31,5.49,53.4,20.67,54.42,46.75Z"/>

  <path d="M1329.68,590.1c-15.33-24.41-23.3-48.79-35.06-73.25-25.55-53.15-61.27-102.02-113.98-131.08l-46.9-20.87c-9.14-4.07-17.87-15.15-19.6-22.65-2-8.69,1.5-25.33,8.43-31.59,29.2-26.4,75.85-23.11,100.28,8.11,7.7,9.84,4.34,28.87,4.49,40.5l49.22,72.36c27.44,47.96,52.92,99.18,53.13,158.49Z"/>

  <path d="M1359.75,531.3c1.2,22.54,5.55,45.46-10.07,62.83-6.19-81.43-21.71-157.73-72.03-220.22l-35.32-38.92c-11.42-12.59-7.57-37.58,8.18-45.93,31.2-16.55,70.66-8.37,95.78,16.22,10.55,10.32,12.79,27.63,8.22,42.33-3.11,9.99-14.86,20.73-26.76,29.58,14.3,50.57,29.12,99.77,32,154.1Z"/>

  <path d="M1270.89,550.88c-34.7-42.58-76-78.31-129.67-93.43-16.77-4.73-69.94,8.52-89.11-21.2-15.65-24.26,1.18-57.41,27.88-64.95,26.53-7.49,53.17,2.58,72.08,21.51l55.16,55.21,65.13,73.18c16.54,18.59,26.49,40.76,31.84,67.31-14.6-12.1-22.44-24.28-33.31-37.62Z"/>

  <path d="M450.83,1090.46c16.08,58.71-14.72,131.41-72.54,140.09-14.03,2.11-30.17-4.3-38.46-13.3-9.17-9.96-14.13-25.6-13.01-40.58,4.62-62.09,64.25-100.48,124.01-86.21Z"/>

  <path d="M1183.71,542.59c-23.92-6.66-54.88-14.31-77.01-1.81l-40.64,22.96c-13.34,7.54-33.35,6.67-44.98-4.57-21.78-21.05-19.23-60.21,5.61-77.4,25.72-17.8,56.81-13.12,83.97-1.81,39.25,16.34,75.9,33.14,111.44,55.67,18.59,16.51,41.39,27.62,50.41,54.3-31.1-18.86-55.58-38.08-88.82-47.34Z"/>

</svg>

          </div>

          <h3 class="koru-card-title">Mayoora</h3>

          <p class="koru-card-subtitle">Cosy duplex, plunge pool</p>

          

          <div class="koru-card-features">

            <div class="koru-feature">

              <svg class="koru-feature-icon" viewBox="0 0 24 24"><path d="M3 18h18M5 18V9a2 2 0 012-2h10a2 2 0 012 2v9M7 7V5a2 2 0 012-2h6a2 2 0 012 2v2"/></svg>

              <span class="koru-feature-text">2BHK</span>

            </div>

            <div class="koru-feature-divider"></div>

            <div class="koru-feature">

              <svg class="koru-feature-icon" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="1"/><path d="M3 9h18M3 15h18M9 3v18M15 3v18"/></svg>

              <span class="koru-feature-text">1,000 sq.ft</span>

            </div>

            <div class="koru-feature-divider"></div>

            <div class="koru-feature">

              <svg class="koru-feature-icon" viewBox="0 0 24 24"><path d="M7 8V4a2 2 0 0 1 4 0v12"/><path d="M2 18c1.5 1 2.5 1 4 0s2.5-1 4 0 2.5 1 4 0 2.5-1 4 0"/><path d="M2 21c1.5 1 2.5 1 4 0s2.5-1 4 0 2.5 1 4 0 2.5-1 4 0"/></svg>

              <span class="koru-feature-text">Private Pool</span>

            </div>

          </div>



          <a href="#contact" class="koru-card-btn">Enquiry Now</a>

        </div>

      </div>



      <!-- CARD 2 - FEATURED (BIGGER MIDDLE CARD) -->

      <div class="koru-card koru-card-featured">

        <div class="koru-card-image-wrap">

          <img src="assets/img/mriga.webp" alt="Mriga 2BHK villa design with balcony and hill views">

        </div>

        

        <div class="koru-card-curve">

          <svg viewBox="0 0 400 50" preserveAspectRatio="none">

            <path d="M0,50 Q200,-15 400,50 L400,50 L0,50 Z" fill="#313922"/>

          </svg>

        </div>



        <div class="koru-card-content">

          <div class="koru-card-logo">

            <svg xmlns="http://www.w3.org/2000/svg" version="1.1" viewBox="0 0 1920 1920" width="100%" height="100%">

              <path fill="#1a3528" stroke="#313922" stroke-width="0.5" stroke-miterlimit="10" d="M1255.14,1631.16c75.19,64.05,154.54,40.87,244.76,12.12-80.01,83.16-233.16,161.32-342.6,172.71-46.74,4.86-148.06-72.16-190.59-114.44l-103.22-106.46-108.78-96.18c5.87,57.87,32,106.97,67.88,154.36-162.77-49.31-270.25-149.11-292.41-323.24-10,26.67-12.82,52.1-18.23,84.15-54.9-90.09-63.89-224.74-50.84-328.44,6.7-53.22,24.95-99.07,48.97-148.18-118.92,103.12-142.33,254.66-93.28,399,19.64,57.78,51.89,106.91,89.3,154.44,36.94,44.04,64.99,91.05,90.02,142.69,30.7,63.36,70.23,116.72,121.52,167.74-147.1-37.33-320.04-133.58-373.9-273.76-43.23-112.49-62.66-227.7-56.32-350.39-45.92,88.27-51.71,189.16-32.93,289.23-39.34-52.59-69.68-107.3-95.45-166.42-13.6-42.51-28.48-82.79-33.22-127.04-6.04-56.36,2.15-112.08,21.45-164.62l34.97-95.2c13.92-37.88,28.55-72.97,40.34-112.6-39.88,54.75-72.93,111.27-101.92,172.48l-29.88,74.92c-32.72-168.7,15.23-323.16,135.03-438.57,41.42-39.91,84.42-72.94,131.24-105.6-95.9,15.01-175.74,63.26-240.93,136.25,20.92-79.38,59.5-146.32,109.84-205.8,125.45-123.66,313.58-113.57,465.45-37.78-98.82,14.06-179.54,54.89-247.63,122.68-101.34,100.9-165.83,233.69-182.51,378.97,50.04-117.81,114.11-225.48,203.78-316.06,44.87-45.33,91.97-83.48,149.8-109.73,65.36-29.68,136.39-37.57,205.86-16.41l190.72,58.08-78.31,17.55-52.88,14.03c-30.92-10.64-57.66-17.69-89.3-21.72-72.1-1.43-121.4,54.46-137.66,125.72-96.91,22.12-182.84,70.94-253.77,140.88-29.23,28.82-55.2,57.21-75.97,92.22l-36.98,62.34c-32.92,65.66-53.6,135.8-53.94,207.99,67.77-180.45,184.98-285.73,327.07-404l96.68-68.16c3.75,53.24,22.77,96.99,66.76,132.65-64.15,42.07-107.34,98.53-132.92,168.44-43.58,119.13-32.95,252.1,33.65,360.42l40.57,59.26c-3.91-72.79,7.27-149.16,50.01-205.52.11,48.52-.75,92.14,11.25,136.41,14.85,54.82,40.15,105.48,83.45,142.13-5.94-24.57-12.1-44.08-5.53-69.92,47.81,84.37,142.73,117.9,236.46,123.13,14.66.82,31.19,4.28,43.45,10.39l7.05,63.05c7.05,63.02,52.38,140.19,117.24,149.97-39.27-30.2-67.96-71.77-71.21-125.24,38.51,8.48,75.91,10.69,118.51,5.1ZM1292.47,852.83c-4.18,29.6,17.08,55.11,43,61.72,1.91-29.61,11.86-52.74,36.61-63.69,38.67,55.87-11.14,102.18,29.88,131.81,21.89-23.31,24.79-50.7,26.7-84.26,19.49,25.72,22.88,59.33,13.78,89.1-8.3,27.18-11.73,51.33-11.79,82.68l-30.54-34.58c-13.7-15.51-25.17-30.9-34.2-50.09-22.19-47.15-117.6-61.98-176.78-52.26,3.33,26.21,26.31,37.13,48.64,43.77,11.56,44.8,52,66.15,96.62,63.48,34.42,30.59,53.22,74.69,62.46,120.79,33.27-15,46.43-47.72,42.2-82.46,34.17,36.3,38.53,81.83,37.51,126.58l128.17,22.29c16.13,2.8,39.41.98,48.04-15.9-2.26-14.57-12.42-34.84-21.65-48.39l-86.72-127.35c-34.41-50.53,23.91-66.8-21.23-138.68-31.27-49.8-74.69-85.67-133.47-99.76-13.91-3.33-28.35-11.38-38.68-21.11,39.88-6.89,73.12,5.08,109.91,21.12-32.11-64.01-97.61-99.84-165.89-114.93-15.28-3.38-29.05-10.33-42.02-20.21l39.41-2.89c-99.6-79.46-239.89-140.88-357.15-80.93l69.12,43.46,73.27-5.91c21.91-1.77,43.13,3.46,64.22,12.77-32.56,6.76-57.1,11.44-80.89,30.19l19.31,29.85c41.15-17.22,102.43-35.26,129.35-8.33-53.79,9.78-108.11,33.2-128.68,85.33-17.17,43.49-37.91,79.21-69.89,113.75-30,32.4-47.2,81.82-33.22,83.99l16.53,2.57c-63.72,81.16-61.83,223.53,20.84,278.47,22.74,15.11,49.95,24,77.29,15.41-73.85-92.63-88.03-217.08-12.52-304.36l15.47,22.97c-16.21,28.77-23.55,62.35-17.57,96.4,9.24,52.56,53.36,87.8,106.25,89.22,22.44.6,44.82-2.31,59.69-18.85-20.87-8.5-38.84-14.29-53.89-25.17-30.85-22.3-43.92-61.81-26.05-95.88,16.19,31.31,32.47,57.55,62.35,70.26,31.44,13.37,67.52,15.88,90.69-15.91l-37.88-17.84c-39.51-13.31-69-42.66-80.93-82.37-43.96-17.86-72.96-53.71-79.11-101.47,3.39-67.51,46.68-132.73,118.1-149.55-22.18,36.36-62.01,87.34-38.95,114.19,6,6.99,23.92,15.97,32.22,11.16l31.89-38.9c21.2-25.87,75.02-38.43,74.63-25.83-.5,16.31-39.09,26.82-44.41,64.5ZM1305.91,1011.22c-20.23,4.31-36.72-10.31-40.04-32.71l22.47.96c6.43,14.54,10.15,21.38,17.56,31.75ZM1278.16,1469.5l-57.06-60.2c-28.94-30.54-60.01-48.67-104.4-58.31l71.24-20.98c10.8-40.99,34.89-72.84,71.19-95.64,41.37-25.98,83.44-48.38,73.37-102.39-29.61,5.6-53.57,19.99-78.12,37.01-43.32,30.04-94.35,24.61-135.16,51.02l14.83,32.24c17.21,37.42-27.85,80.92-64.14,97.69-24.34,11.25-46.64,23.61-63.27,40.8-25.33-26.86-22.44-62.92-16.42-94.23-29.57-27.66-63.05-53.62-76.82-94.48-24.05-71.37-24.63-147.02-.71-218.92,33.15-99.65,112.93-137.02,128.01-228.45l-40.55,30.38c-119.34,89.43-197.16,189.19-219.57,338.1l44.45-32.08c-39.07,77.93-57.31,158.12-27.85,238.24l30.73-63.03c6.92,45.93,18.79,91.17,48.53,128.63,44.5,56.06,123.17,90.78,183.32,63.82,18-8.07,35.74-18.93,55.99-18.4,30.37.79,60.08,16.89,78.84,41.07l53.99,69.61c19.6-14.12,36.92-26.71,58.09-31.54,25.11-5.73,48.41,5.6,56.98,29.55,6.99,19.55,3.43,40.51-4.1,60.98,48.79-1.84,98.02-19.62,129.87-57.32,28.03-33.18,30.94-79.39,22.43-123.31l-147.35,18.43c-30.97,3.87-56.54,11.43-86.35,21.69ZM1360.8,490.36c-99.7-75.73-147.59-152.04-192.42-263.89-26.39-65.85-77.24-165.11-145.47-175.75-46.84-7.3-92.27-7.89-140.24-4.26l18.65,30.51-40.82-29.48c-82.87,11.02-162.01,27.06-235.35,68.14,93.73-.95,177.18,19.32,256.79,61.21,101.31,53.31,152.36,120.82,204.3,219.13l22.45,42.5,176.25,69.91,75.86-18.03ZM1041.6,441.62l-130.82-144.61c-30.7-33.94-63.75-64.62-104-86.84-66.31-36.61-142.15-48.95-217.28-43.55-108.49,7.8-194.92,72.15-264.37,154.63l75.52-25.7c147.42-30.41,266.61,4.29,386.07,96.95,79.74,55.89,157.38,65.31,254.89,49.12ZM1819.07,866.15c-4.95-69.69-17.09-135.52-41.13-203.51-23.29,44.22-52.44,82.06-86.87,120.56,28.35,128.5,31.31,257.22,10.67,389.79,41.66-14.2,78.16-33.16,107.33-65.05,14.03-83.2,16.49-160.81,9.99-241.8ZM944.58,771.67c42.95-20.65,94.11-58.73,67.25-84.17-56.87-53.86-143.96-123.39-219.91-125.59-34.23-.99-59.76,20.52-70.89,51.18-19.07,52.5-9.44,109.87,23.72,154.7,19.17,20.12,41.41,36.87,72.6,39.12-27.37-52.59-45.81-105.51-28.49-163.08l32.95,51.16c16.6,25.77,35.44,51,58.97,71.55,21.16,18.48,42.12,15.55,63.81,5.13ZM1629.66,378.5c-76.18-98.54-171.02-180.48-283.02-232.85,33.79,56.55,47.56,110.8,48.98,172.81,69.58,53.83,127.2,116.17,179.46,190.89,30.89-37.03,51.2-81.44,54.58-130.85ZM1617.75,1528.22c93.59-90.45,162.15-230.82,181.84-361.15l-97.81,40.8c-21.88,99.58-69.09,186.31-137.31,261.39-.78,42.93-14.82,78.66-32.98,118.89,36.61-14.28,60.55-36.53,86.26-59.93ZM778.76,941.02c27.53-50.99,66.96-88.75,113.61-125.16-113.02,15.53-193.26,58.05-235.58,164.37-26.44,85.93-34.91,176.88-14.81,268.39,24.79-54.35,45.95-101.91,83.25-145.78,7.5-59.67,27.19-110.82,53.53-161.82ZM957.64,1771.55c-54.27-29.46-107.17-55.15-166.3-73.96-56.74-18.05-105.49-45.24-156.82-78.37,27.13,57.7,64.29,104.55,108.36,145.85,83.87,79.48,214.76,89.24,326.54,67.16l-111.78-60.68ZM1760.5,611.77c-24.51-72.64-60.58-138.69-107.56-201.34-16.84,43.16-37.74,80.85-62.47,121.43,39.73,68.58,68.72,140.1,93.29,218.16,43.3-38.7,66.52-85.94,76.74-138.25ZM1293.87,120.21c-61.49-28.74-122.61-47.96-191.2-59.4,39.8,47.59,69.97,95.54,96.71,149.79,63.76,21.23,118.96,53.81,177.37,92.46-6.4-69.93-40.53-130.58-82.88-182.85ZM1473.48,1341.12l-106.5-28.16c-17.81-4.71-33.38-12.36-45.95-26.69,9.24-1.89,19-3.14,26.39-2.43l99.21,9.48c-26.34-22.83-51.41-40.07-80.91-55.41-41.27-21.47-121.44,32.27-123.74,90.43-1.8,45.32,38.9,81.49,83.77,82.16,39.45.59,74.51-5.61,114.42-18.08l-72.18-16c-23.2-5.14-43.46-13.31-62.52-29.4l75.3,1.05c32.32.45,59.6,3.37,92.71-6.95ZM1412.33,525.47c-62.74-4.12-126.05,34.7-180.47,68.35l105.92,61.56,66.31,40.23c38.91-45.68,39.19-119.01,8.24-170.14ZM1608.66,1332.62c20.05-28.19,45.98-52.72,49.71-90.9-18.92,6.36-39.7,17.19-57.32,12.72-40.3-10.23-77.54-17.43-116.76-21.48,8.46,32.12,27.6,50.16,53.16,62.33,41.47,19.74,20.03,73.02-12.76,113.5-6.24,7.71-6.88,19.85,3.99,22.51,31.39-31.78,55.82-64.72,79.97-98.68Z"/>

            </svg>

          </div>

          <h3 class="koru-card-title">Simha</h3>

          <p class="koru-card-subtitle">Most space, private pool.</p>

          

          <div class="koru-card-features">

            <div class="koru-feature">

              <svg class="koru-feature-icon" viewBox="0 0 24 24"><path d="M3 18h18M5 18V9a2 2 0 012-2h10a2 2 0 012 2v9M7 7V5a2 2 0 012-2h6a2 2 0 012 2v2"/></svg>

              <span class="koru-feature-text">3BHK</span>

            </div>

            <div class="koru-feature-divider"></div>

            <div class="koru-feature">

              <svg class="koru-feature-icon" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="1"/><path d="M3 9h18M3 15h18M9 3v18M15 3v18"/></svg>

              <span class="koru-feature-text">1,250 sq.ft</span>

            </div>

            <div class="koru-feature-divider"></div>

            <div class="koru-feature">

              <svg class="koru-feature-icon" viewBox="0 0 24 24"><path d="M7 8V4a2 2 0 0 1 4 0v12"/><path d="M2 18c1.5 1 2.5 1 4 0s2.5-1 4 0 2.5 1 4 0 2.5-1 4 0"/><path d="M2 21c1.5 1 2.5 1 4 0s2.5-1 4 0 2.5 1 4 0 2.5-1 4 0"/></svg>

              <span class="koru-feature-text">Private Pool</span>

            </div>

          </div>



          <a href="#contact" class="koru-card-btn">Enquiry Now</a>

        </div>

      </div>



      <!-- CARD 3 -->

      <div class="koru-card">

        <div class="koru-card-image-wrap">

          <img src="assets/img/simha.webp" alt="Simha 3BHK villa design with private swimming pool">

        </div>

        

        <div class="koru-card-curve">

          <svg viewBox="0 0 400 50" preserveAspectRatio="none">

            <path d="M0,50 Q200,-15 400,50 L400,50 L0,50 Z" fill="#313922"/>

          </svg>

        </div>



        <div class="koru-card-content">

          <div class="koru-card-logo">

           <svg xmlns="http://www.w3.org/2000/svg" version="1.1" viewBox="0 0 1920 1920" width="100%" height="100%">

              <path fill="#1a3528" stroke="#313922" stroke-width="0.5" stroke-miterlimit="10" d="M1170.19,517.3c4.72,90.95-48.84,128.15-17.75,219.62,9.32,27.41,18.19,58.84,15.89,87.96-2.55,32.33-32.3,53.44-60.78,60.66-16.65-91.11-71.2-167.32-154.05-206.95l-112.68-41.71c-122.63-36.07-276.78-109.37-341.87-219.39-81.97-138.57,5.54-297.88,142.14-371.17l-43.6,100.01c-31.18,71.53-31.46,186.3,26.6,246.22-12.4-85.97,2.81-166.71,50.99-235.16,48.67-69.15,125.61-133.99,210.01-131.48l73.02,2.18c-109.11,65.51-215.31,165.37-234.78,294.81-13.46,89.47,34.81,169.09,120.42,197.2-44.76-122.27-.8-246.79,114.39-304.09-55.75,110.59-65.65,233.47,2.6,336.41,22.41,26.14,48.02,46.03,77.56,63.24l22.89-21.04c30.83-39.05,45.43-86.49,44.15-136.73l-10.73-93.73c44.8,40.28,72.48,93.56,75.57,153.12ZM824.12,1705.77c25.15,35.96,55.57,64.33,88.99,92.83-126.32-42.19-199.66-179.71-224.02-305.1-17.33-89.22-8.06-178.03,29.75-259.95l51.97-96.57c-88.7,48.73-161.13,117.85-205.72,207.24-31.39,62.91-39.04,129.3-24.23,197.86,21.75,100.64,75.9,186.76,150.59,256.89,103.06,96.76,250.76,122.81,388.01,100.5,34.46-31.15,45.29-77.07,26.65-120.05-20.66-47.63-58.25-83.82-103.94-109.29-76-42.37-162.15-49.21-235.74-110.54,10,55.18,30.33,101.29,57.7,146.19ZM580.84,1731c-79.18-144.19-108.06-310.63-79.06-473.08,15.31-85.74,51.25-159.45,108.05-227.48-74.18,11.8-140.5,41.27-196.44,86.99-114.14,93.28-135.59,266.95-100.17,406.67,18.03,71.11,57.06,132.69,111.48,181.73,67.99,61.25,146.9,106.93,234.46,133.81l-78.32-108.64ZM1468.73,713.34c94.83-18.21,171.69-56.35,199.46-159.75-62.95,52.98-143.82,81.58-229.02,81.95,107.84-97.62,151.87-224.96,106.18-365.99-17.11-65.91-78.9-101.44-145.12-130.28,37.3,64.02,65.18,124.21,64.39,196.16-1.12,101.71-57.81,219.82-139.33,280.42-11.36-33.04-25.15-61.75-52.17-85.06,5.81,73.58-17.86,133.14-59.1,188.43-19.57,26.24-27.26,65.41-10.68,93.02,14.63,24.37,47.11,27.25,73.26,26.2,17.89-54.51,58.09-93.15,114.08-110.11l78.05-14.98ZM1066.44,1578.25l-86.39-115.29c-28.93-38.61-56.09-75.55-72.84-121.3-37.9-132.73,9.98-235.73,84.98-346.13-57.79,6.72-110.5,33.24-147.73,79.2-64.71,79.91-101.26,178.23-111.14,280.63-2.89,104.15,37.89,177.46,136.34,209.82l83.74,27.52c60.3,19.83,111.31,51.82,157.45,96.26-6.39-44.4-27.12-75.19-44.42-110.71ZM1777.75,1361.88c124.65-283.75,115.12-616.37-40.07-887.71l-35.9,119.68c-22.66,47.31-51.09,89.25-94.45,120.98,37.9,39.13,69.08,77.95,96.84,122.5,110.99,178.13,101.85,401.45-24.45,570.52,40.7-6.56,68.87-24.86,98.05-45.97ZM256.53,1403.46c.47-97.48,22.95-188.36,56.28-279.45,42.28-115.55,107.93-216.17,194.81-306.62-100.33,24.33-187.64,70.51-262.34,135.66-93.03,87.48-158.04,183.09-125.17,313.6,21.96,87.19,60.07,169.11,115.25,240.28l40.61,52.36c-8.81-54.32-19.7-102.26-19.44-155.83ZM500.1,699.2l-95.87,1.55c-109.17-2.08-202.29-34.78-251.18-138.56-49.94,117.53-74.29,237.78-79.5,362.37-2.49,59.53,1.13,115.92,15.65,174.91,34.18-86.84,74.24-163.61,135.84-229.31l52.51-50.39c38.51-31.46,79.35-60.7,126.47-80.4l96.09-40.17ZM592.08,633.63c-137.12-59.82-231.77-182.74-200.84-329.52l36.35-109.33c-102.87,78.69-192.47,189.68-242.08,306.36,48.51,98.49,174.45,128.24,281.71,134.88l124.86-2.39ZM1418.96,1671.69c13.26-119.07-31.09-224.53-143.34-277.43,35.76,198.16-25.43,348.27-147.51,499.73,82.56-13.68,158.53-37.14,228.57-79.22,37.84-42.17,56.3-89.35,62.28-143.07ZM1427.35,1781.36c141.11-83.92,256.42-216.74,325.93-366.51l-129.75,58.44-164.2,66.71c20.28,56.78,18.48,111.37,1.13,167.7l-33.12,73.65ZM1311.54,110.33c-34.6-18.77-70.08-31.24-108.2-42.54-48.12-9.68-93.96-16.07-147.3-17.49l168.91,146.9,91.49,66.85,52.84,42.34c25.64,20.55,42.13,49.26,63.88,77.83,6.54-101.52-36.24-212.28-121.62-273.89ZM1687.34,399.51c-19.44-49.91-60.25-87.78-98.5-126.24,31.45,99.39,26.67,193.65-12.7,283.04,34.82-12.05,60.08-24.29,82.59-52.41,20.18-25.21,41.3-71.79,28.61-104.38ZM1658.5,1253.23l-92.94,5.35-84.5,3.83c29.78,24.28,60.64,39.35,98.09,42.39,37.96,3.08,70.92-17.15,79.35-51.58ZM1711.3,1180.93c-7.29,28.89-16.39,56.67-48.94,70.42l-32.09-59.45c-7.87-14.58-12.05-29.04-12.38-45.37l-143.86-70.48c-88.3-43.26-79.93-127.32-166.35-138.47-37.73-4.87-77.33,2.04-109.24,26.51,61.12,28.98,132.77-.99,159.36,47.73l25.34,46.41-35.07-9.45c-15.92,5.81-33.93,7.72-50.38.14-13.05-6.01-21.81-21.75-27.31-38.27l-37.85-.49c17.15,69.66,66.4,84.96,137.9,74.67,20.25-2.91,36.02.68,54.1,8.81l135.49,60.98-61.22,69.79-163.33,16c-37.31,3.66-73.63,6.36-109.39-2.86-44.16-11.38-79.52-36.96-104.08-74.98l-38.17-76.97c-30.08,85.03,19.44,172.91,108.52,193.22,41.99,9.58,79.46,7.53,127.5,4.54l-49.86,33.85c-48.74,33.09-65.08,87.34-58.39,144.79,8.21,70.51,4.55,139.39-20.95,204.67-14.53-113.32-67.35-179.88-144.04-254.17-135.02-131.37-82.41-295.23,23.52-437.61l-138.35-4.6c-165.66-5.51-240.39-159.66-263.23-309.14l148.9,18.4c63.26,7.82,121.36,31.49,169.34,71.79,36.23,35.2,65.36,74.41,71.12,123.82l-82.5-72.02c-54.86-40.18-119.73-63.17-186.71-54.3,37.04,18.21,70.42,33.34,101.1,56.67,25.63,19.49,44.1,45.28,63.68,70.49,26.9,34.63,65.05,58.03,109.76,53.48,78.48-7.99,110.72-73.17,174.04-66.45,61.15,6.49,166.03,24.25,187.5,71.79,17.65,39.08,41.39,69.04,77.5,93.63,57.11,38.89,118.77,69.19,182.03,97.47,24.33,10.88,33.46,29.36,26.98,55.03ZM1308.48,1036.29c7.08,2.37,14.26,0,16.03-5.29,1.77-5.29-2.54-11.5-9.63-13.86-7.08-2.37-14.26,0-16.03,5.29-1.77,5.29,2.54,11.5,9.63,13.86Z"/>

            </svg>

          </div>

          <h3 class="koru-card-title">Mriga</h3>

          <p class="koru-card-subtitle">Room to relax, hill views.</p>

          

          <div class="koru-card-features">

            <div class="koru-feature">

              <svg class="koru-feature-icon" viewBox="0 0 24 24"><path d="M3 18h18M5 18V9a2 2 0 012-2h10a2 2 0 012 2v9M7 7V5a2 2 0 012-2h6a2 2 0 012 2v2"/></svg>

              <span class="koru-feature-text">2BHK</span>

            </div>

            <div class="koru-feature-divider"></div>

            <div class="koru-feature">

              <svg class="koru-feature-icon" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="1"/><path d="M3 9h18M3 15h18M9 3v18M15 3v18"/></svg>

              <span class="koru-feature-text">1,125 sq.ft</span>

            </div>

            <div class="koru-feature-divider"></div>

            <div class="koru-feature">

              <svg class="koru-feature-icon" viewBox="0 0 24 24"><path d="M7 8V4a2 2 0 0 1 4 0v12"/><path d="M2 18c1.5 1 2.5 1 4 0s2.5-1 4 0 2.5 1 4 0 2.5-1 4 0"/><path d="M2 21c1.5 1 2.5 1 4 0s2.5-1 4 0 2.5 1 4 0 2.5-1 4 0"/></svg>

              <span class="koru-feature-text">Private Pool</span>

            </div>

          </div>



          <a href="#contact" class="koru-card-btn">Enquiry Now</a>

        </div>

      </div>



    </div>

    

    

    

    <div class="koru-villa-descriptions">

  

  <!-- MAYOORA -->

  <div class="villa-desc-item">

    <h3 class="villa-desc-name">Mayoora: 111 sq. yd</h3>

    <p class="villa-desc-meta">Plot area: 1,000 sq. ft | Built-up area: 1,390.3 sq. ft</p>

    <p class="villa-desc-text">Mayoora is the most compact size of these three designs. It has a green lawn and a front porch, and each floor has a living area, a bedroom, a dresser and a washroom. The balcony on the first floor looks down onto the private plunge pool (8' x 8').</p>

  </div>



  <!-- MRIGA -->

  <div class="villa-desc-item">

    <h3 class="villa-desc-name">Mriga: 125 sq. yd</h3>

    <p class="villa-desc-meta">Plot area: 1,125 sq. ft | Built-up area: 1,426.8 sq. ft</p>

    <p class="villa-desc-text">Mriga keeps the same duplex plan with a little more space, giving you a bigger living area and bedroom on both floors. It has a green lawn and a private plunge pool (9’ x 7’). The first-floor balcony is framed by greenery and faces the surrounding hills and forest. </p>

  </div>



  <!-- SIMHA -->

  <div class="villa-desc-item">

    <h3 class="villa-desc-name">Simha: 139 sq. yd</h3>

    <p class="villa-desc-meta">Plot area: 1,250 sq. ft | Built-up area: 1,589.5 sq. ft</p>

    <p class="villa-desc-text">Simha is the largest category. The ground floor has two bedrooms and two washrooms. Upstairs there is a third bedroom, another washroom and a large open terrace (13'-2" x 20'-7"). Simha is also the only category with a full private swimming pool (10' x 7') instead of a plunge pool.</p>

  </div>



</div>

    

  

</section>







<!-- ============ HOW TO BOOK ============ -->

<section class="why-corbett texture-mountain" id="how-to-book">

  <div class="section-vine-clip" aria-hidden="true">

    <div class="section-vine section-vine-left"><svg viewBox="0 480.5 734.23 460" preserveAspectRatio="xMidYMid slice"><use href="#vine-left" xlink:href="#vine-left"/></svg></div>

    <div class="section-vine section-vine-right"><svg viewBox="0 480.5 734.24 460" preserveAspectRatio="xMidYMid slice"><use href="#vine-right" xlink:href="#vine-right"/></svg></div>

  </div>

  <div class="container">

    <div class="section-intro reveal">

      <span class="eyebrow">A Managed Second Home</span>

      <h2 class="h2">A Weekend Home Near Jim Corbett, Looked After While You Are Away</h2>

      <p class="lede">A weekend home near Jim Corbett works best when it stays well maintained between visits. The Koru Ville is a planned community, so every villa is looked after by the project team while you are away. Terms for stay days and rental are shared in full at the time of booking.</p>

    </div>

    <div class="why-grid">

      <div class="why-card reveal"><h3>Dedicated Stay Privileges</h3><p>Enjoy ownership when you stay at your villa each year, which gives you the freedom to unwind and reconnect with nature at your own retreat. </p></div>

      <div class="why-card reveal"><h3>Year-around Maintenance</h3><p>The Koru Ville team handles maintenance, security, and management of community villas. </p></div>

      <div class="why-card reveal"><h3>Guest Bookings When You Are Away</h3><p>The villa can be offered for holidays, weekend getaways, events and leisure stays.</p></div>

      <div class="why-card reveal"><h3>Rental Payout Per Agreed Terms</h3><p>The team pays a fixed rental payout as per the agreement. Rental income and occupancy are not guaranteed beyond what the agreement states.</p></div>

      <div class="why-card reveal"><h3>Share Your Retreat In Your Absence</h3><p>The villa can be booked for special occasions, weekend holidays, corporate events, and leisure stays.</p></div>

      <div class="why-card reveal"><h3>Clear Ownership Details</h3><p>Everything you find clearly in the agreement, including stay days, rental payout, and management responsibilities.</p></div>

    </div>

  </div>

</section>



<!-- ============ AMENITIES ============ -->

<!-- ============ LOCATION INTELLIGENCE ============ -->

<section class="location-intel" id="why-this-location">

  <div class="section-vine-clip" aria-hidden="true">

    <div class="section-vine section-vine-left"><svg viewBox="0 672.7 734.23 460" preserveAspectRatio="xMidYMid slice"><use href="#vine-left" xlink:href="#vine-left"/></svg></div>

    <div class="section-vine section-vine-right"><svg viewBox="0 672.7 734.24 460" preserveAspectRatio="xMidYMid slice"><use href="#vine-right" xlink:href="#vine-right"/></svg></div>

  </div>

  <div class="container">

    

    <!-- SINGLE CENTERED TEXT BLOCK -->

    <div class="section-intro reveal expandable-block" style="max-width: 850px; margin: 0 auto; text-align: center;">

      <span class="eyebrow">Why This Location</span>

      <h2 class="h2">Kilawali: Close to the Forest, Connected to What Matters</h2>

      <p class="lede" style="hyphens: auto; max-width: 100%; margin: 0 auto;">Kilawali offers a perfect balance of being close to the forest without feeling disconnected from everyday convenience. Existing at a prime location along the highway corridor, the beautiful village connects directly to the Phato Gate of Jim Corbett and allows access to Kashipur markets, hospitals, and the railway station. Unlike deeper forest belt locations where connectivity can become a compromise, or more established areas near Ramnagar where land is increasingly limited, Kilawali sits comfortably between nature, accessibility, and opportunity. Nainital, Bhimtal, Sattal and Mukteshwar are among the Kumaon hill stations near Kashipur that families can pair with a Corbett getaway.</p>

    </div>



    <!-- LOCATION CARDS -->

    <div class="loc-grid" style="margin-top: 60px;">

      <div class="loc-card reveal">

        <div class="loc-card-head"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.6"><path d="M12 2C8 6 5 9 5 13a7 7 0 0014 0c0-4-3-7-7-11z"/></svg><h3>Nature and wildlife</h3></div>

        <table class="loc-table">

          <tr><td>Phato Gate (Phato safari zone, Jim Corbett)</td><td>about 15 minutes by drive</td></tr>

          <tr><td>Tumaria Dam</td><td>Walking distance</td></tr>

          <tr><td>Garjia Devi Temple</td><td>Short drive</td></tr>

        </table>

      </div>

      <div class="loc-card reveal">

        <div class="loc-card-head"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.6"><rect x="4" y="3" width="16" height="18" rx="1"/><path d="M9 8h6M9 12h6M9 16h3"/></svg><h3>Everyday Essentials</h3></div>

        <table class="loc-table">

          <tr><td>Nearest School</td><td>about 15 minutes</td></tr>

          <tr><td>AIIMS Hospital</td><td>about 34 minutes</td></tr>

          <tr><td>Kashipur Town</td><td>about 22 km</td></tr>

        </table>

      </div>

      <div class="loc-card reveal">

        <div class="loc-card-head"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.6"><path d="M4 19h16M6 19V9l6-5 6 5v10"/></svg><h3>Rail and Air</h3></div>

        <table class="loc-table">

          <tr><td>Gaushala Railway Station</td><td>about 11 km</td></tr>

          <tr><td>Kashipur Junction</td><td>about 20 km</td></tr>

          <tr><td>Ramnagar Railway Station</td><td>about 23 km</td></tr>

          <tr><td>Pantnagar Airport</td><td>about 66 km</td></tr>

        </table>

      </div>

      <div class="loc-card reveal">

        <div class="loc-card-head"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.6"><path d="M3 20l6-10 4 6 3-5 5 9z"/></svg><h3>Delhi NCR and Hill Stations Near Kashipur</h3></div>

        <table class="loc-table">

          <tr><td>Delhi NCR</td><td>roughly 5&ndash;6 hrs by road</td></tr>

          <tr><td>Kashipur&ndash;Ramnagar Highway</td><td>Direct corridor</td></tr>

          <tr><td>Nainital</td><td>about 56 km</td></tr>

        </table>

      </div>

    </div>



  </div>

</section>



<!-- ============ STRATEGIC LOCATION (FULLY CENTERED) ============ -->

<section class="location-intel2" id="strategic-location">

  <div class="section-vine-clip" aria-hidden="true">

    <div class="section-vine section-vine-left"><svg viewBox="0 768.8 734.23 460" preserveAspectRatio="xMidYMid slice"><use href="#vine-left" xlink:href="#vine-left"/></svg></div>

    <div class="section-vine section-vine-right"><svg viewBox="0 768.8 734.24 460" preserveAspectRatio="xMidYMid slice"><use href="#vine-right" xlink:href="#vine-right"/></svg></div>

  </div>



  <div class="container" style="display: block; width: 100%;">



    <!-- CENTERED TEXT BLOCK - WIDER PARAGRAPH -->

    <div style="max-width: 950px; margin: 0 auto; text-align: center; padding: 0 20px;">



      <div class="reveal expandable-block">

        <span class="eyebrow" style="display: block; text-align: center;">Strategic Location</span>

        <h2 class="h2" style="text-align: center;">The Koru Ville's Strategic Location in Uttarakhand</h2>

        <p class="lede" style="text-align: center !important; max-width: 900px; margin: 0 auto;">A location matters for any real estate purchase, and The Koru Ville sits on the Kashipur&ndash;Ramnagar corridor at the gateway to Jim Corbett, in Kilawali, Udham Singh Nagar district. Key places around the project include Phato Gate, a Jim Corbett safari entry point in the Phato safari zone that is listed as open through the year (please check current dates on the official booking portal); Tumaria Dam, within walking distance; and Kashipur town, about 20 km away, which gives residents access to daily necessities, healthcare facilities such as AIIMS, and other major amenities.</p>

      </div>



    </div>

    <!-- END CENTERED TEXT BLOCK -->



    <!-- LOCATION CARDS -->

    <div class="loc-grid" style="margin-top: 60px;">

      <div class="loc-card reveal">

        <div class="loc-card-head"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.6"><path d="M12 2C8 6 5 9 5 13a7 7 0 0014 0c0-4-3-7-7-11z"/></svg><h3>Photo Safari Gate</h3></div>

        <table class="loc-table">

          <tr><td>Safari zone</td><td>Phato zone, listed as open through the year</td></tr> <tr><td>Dates</td><td>Check the official booking portal</td></tr>

        </table>

      </div>

      <div class="loc-card reveal">

        <div class="loc-card-head"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.6"><path d="M4 19h16M6 19V9l6-5 6 5v10"/></svg><h3>Tumaria Dam</h3></div>

        <table class="loc-table">

          <tr><td>Position</td><td>Adjacent to the project</td></tr>

        </table>

      </div>

      <div class="loc-card reveal">

        <div class="loc-card-head"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.6"><rect x="4" y="3" width="16" height="18" rx="1"/><path d="M9 8h6M9 12h6M9 16h3"/></svg><h3>Kashipur Town</h3></div>

        <table class="loc-table">

          <tr><td>Distance</td><td>~20 km</td></tr>

          <tr><td>Access to</td><td>Markets, AIIMS &amp; healthcare</td></tr>

        </table>

      </div>

      <div class="loc-card reveal">

        <div class="loc-card-head"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.6"><rect x="4" y="3" width="16" height="18" rx="1"/><path d="M9 8h6M9 12h6M9 16h3"/></svg><h3>Sitabani Reserve Forest</h3></div>

        <table class="loc-table">

          <tr><td>Distance</td><td>about 10 km from Ramnagar</td></tr>

          <tr><td>Access to</td><td>Corbett Tiger Reserve, for walks and birdwatching</td></tr>

        </table>

      </div>

    </div>



  </div>

</section>



<!-- ============ FUTURE INFRASTRUCTURE ============ -->

<section class="location-intel" id="why-invest">

  <div class="section-vine-clip" aria-hidden="true">

    <div class="section-vine section-vine-left"><svg viewBox="0 192.2 734.23 460" preserveAspectRatio="xMidYMid slice"><use href="#vine-left" xlink:href="#vine-left"/></svg></div>

    <div class="section-vine section-vine-right"><svg viewBox="0 192.2 734.24 460" preserveAspectRatio="xMidYMid slice"><use href="#vine-right" xlink:href="#vine-right"/></svg></div>

  </div>

  <div class="container">

    

    <div style="display:flex; flex-direction:row; align-items:center; justify-content:space-between; gap:50px; width:100%; flex-wrap:nowrap;">

      

      <div style="flex:1 1 50%; width:50%;">

        <div class="section-intro reveal">

          <span class="eyebrow">What's Ahead</span>

          <h2 class="h2">The Ramnagar Dehradun Express and Connectivity Around Ramnagar</h2>

          



<p class="lede" style="text-align:justify !important; hyphens:auto;">Kilawali already sits on a working road network &mdash; national highways link it to Delhi-NCR, Moradabad, Kashipur and Ramnagar, Ramnagar's railway station gives it a direct rail connection to the capital, and Pantnagar Airport is a short drive away for domestic flights.</p>

          



<p class="lede" style="text-align:justify !important; hyphens:auto;">Rail connectivity has also improved. The Ramnagar&ndash;Dehradun Express, the first direct express train between Ramnagar and Dehradun, was flagged off in July 2026 and halts at Kashipur, Moradabad, Najibabad and Haridwar, linking the Kumaon and Garhwal regions by rail. Kashipur Junction and Ramnagar are among the Uttarakhand stations being redeveloped. A road connectivity project to improve access from Delhi-NCR and western Uttar Pradesh through Moradabad, Kashipur and Ramnagar, and tourism infrastructure upgrades around Ramnagar, have also been proposed, and their timelines rest with the authorities concerned.</p> 



<p class="lede" style="text-align:justify !important; hyphens:auto;">A planned expressway linking Ramnagar and Dehradun would open direct connectivity to the Kumaon and Garhwal regions, an upcoming road connectivity project aims to improve access from Delhi-NCR and western Uttar Pradesh through Moradabad, Kashipur and Ramnagar, and tourism infrastructure upgrades are proposed in and around Ramnagar to expand hospitality and convention facilities in the belt.</p>

       



 </div>

      </div>



      <div style="flex:1 1 50%; width:50%; display:block;">

        <img src="assets/img/FutureInfrastructureAroundRamnagar.webp" alt="Connectivity around Ramnagar near The Koru Ville" style="width:100%; height:auto; display:block; object-fit:cover; box-shadow:0 10px 30px rgba(0,0,0,0.1);">

      </div>



    </div>



  </div>

</section>



<!-- ============ WHO IT'S FOR (FULL WIDTH, LEFT ALIGNED) ============ -->

<section class="who-invests" id="who-invests">

  <div class="section-vine-clip" aria-hidden="true">

    <div class="section-vine section-vine-left"><svg viewBox="0 961.0 734.23 460" preserveAspectRatio="xMidYMid slice"><use href="#vine-left" xlink:href="#vine-left"/></svg></div>

    <div class="section-vine section-vine-right"><svg viewBox="0 961.0 734.24 460" preserveAspectRatio="xMidYMid slice"><use href="#vine-right" xlink:href="#vine-right"/></svg></div>

  </div>



  <div class="container">



    <!-- TEXT BLOCK — OVERRIDE 660px LIMIT -->

    <div class="section-intro reveal" style="max-width: 100% !important; width: 100% !important; margin-bottom: 52px !important; text-align: left !important;">

      

      <span class="eyebrow" style="display: block !important; text-align: left !important;">Who It Suits</span>

      

      <h2 class="h2" style="text-align: left !important;">What Kind of Second Home Are You Looking For?</h2>

      

      <p class="lede" style="text-align: justify !important; hyphens: auto !important; max-width: 100% !important; width: 100% !important;">A second home investment earns its value based on how you use your real estate asset on leisure days. Some families often visit to feel like guests in their holiday homes, while others prefer them for kids’ summer holidays, festivals, and long weekends. They do not need to worry about making packing lists and advance bookings. This resort-themed plotting project is one of the good places to invest in Uttarakhand real estate that is solely dedicated to villa owners.</p>

      

      <p class="lede" style="text-align: justify !important; hyphens: auto !important; max-width: 100% !important; width: 100% !important;">From confirmation on the villa design to sharing common amenities with other residents, it creates a harmonious community in the heart of Uttarakhand. Once you agree to the terms and conditions, our sales team will describe to you the second home investment project that reflects your lifestyle and budget. </p>



    </div>



    <!-- WHO CARDS -->

    <div class="who-grid">

      <div class="who-card reveal"><h3>Weekend Home Seekers from Any City</h3><p>Whether you live in Delhi-NCR, Mumbai, Bengaluru, Jaipur, Lucknow, or any other major city, The Koru Ville offers a weekend home near Jim Corbett in Uttarakhand.</p></div>

      <div class="who-card reveal"><h3>Wildlife and nature enthusiasts</h3><p>If you like wildlife adventures, a weekend home near Jim Corbett offers an opportunity for a jungle safari close to Phato Gate.</p></div>

      <div class="who-card reveal"><h3>Retirees</h3><p>Make your retirement plan memorable by booking a quiet, lush green villa with access to all daily essentials.</p></div>

      <div class="who-card reveal"><h3>NRIs and outstation buyers</h3><p>Diversify your real estate portfolio with a second home investment that is managed well, even if you’re settled abroad.</p></div>

      <div class="who-card reveal"><h3>Multi-generation families</h3><p>Book a property for sale in Uttarakhand for family gatherings that suits all generations. It is equipped with a play area, a jogging track, and a common pool on the site.</p></div>

      <div class="who-card reveal"><h3>Patient, long-term buyers</h3><p>If you are comfortable holding property with documented paperwork for years and plan to use it yourself, this project is perfectly suitable for you.</p></div>

    </div>



  </div>

</section>



<!-- ============ ADVANTAGES OF A SECOND HOME ============ -->

<section class="why-corbett texture-mountain" id="second-home-advantages">

  <div class="section-vine-clip" aria-hidden="true">

    <div class="section-vine section-vine-left"><svg viewBox="0 1057.1 734.23 460" preserveAspectRatio="xMidYMid slice"><use href="#vine-left" xlink:href="#vine-left"/></svg></div>

    <div class="section-vine section-vine-right"><svg viewBox="0 1057.1 734.24 460" preserveAspectRatio="xMidYMid slice"><use href="#vine-right" xlink:href="#vine-right"/></svg></div>

  </div>

  <div class="container">

    <div class="section-intro reveal">

      <span class="eyebrow">Second Homes in Kilawali</span>

      <h2 class="h2">Advantages of a Second Home and Weekend Home in Kilawali</h2>

      <p class="lede">Kilawali is a serene, small village near Jim Corbett National Park. Here's what a holiday home here gives a family that a city home can't.</p>

    </div>

    <div class="why-grid">

      <div class="why-card reveal"><h3>Access to Nature</h3><p>Trees, gardens and fresh air to enjoy every single day.</p></div>

      <div class="why-card reveal"><h3>Near Jim Corbett National Park</h3><p>Spend family time visiting the park and seeing its wildlife, birds and forests up close.</p></div>

      <div class="why-card reveal"><h3>A Serene Environment</h3><p>A hushed, peaceful place to relax and unwind.</p></div>

      <div class="why-card reveal"><h3>An Ideal Holiday Destination</h3><p>A ready base to return to for holidays and weekends.</p></div>

      <div class="why-card reveal"><h3>Fresh, Clean Air</h3><p>Far less pollution than the city, for a genuinely healthy environment.</p></div>

      <div class="why-card reveal"><h3>Plenty to Explore Nearby</h3><p>Jim Corbett National Park, Garjiya Devi Temple, Corbett Falls, the Kosi River and Tumaria Dam are all within easy reach for quality family time.</p></div>

      <div class="why-card reveal"><h3>Easy Access</h3><p>Well-connected roads to Ramnagar and Kashipur keep the peaceful setting within easy driving distance.</p></div>

    </div>

  </div>

</section>



<!-- ============ LAYOUT PLAN + PRICE LIST ============ -->

<section class="locked-section" id="layout-price">

  <div class="section-vine-clip" aria-hidden="true">

    <div class="section-vine section-vine-left"><svg viewBox="0 1153.2 734.23 460" preserveAspectRatio="xMidYMid slice"><use href="#vine-left" xlink:href="#vine-left"/></svg></div>

    <div class="section-vine section-vine-right"><svg viewBox="0 1153.2 734.24 460" preserveAspectRatio="xMidYMid slice"><use href="#vine-right" xlink:href="#vine-right"/></svg></div>

  </div>

  <div class="container">

    <div class="section-intro center reveal">

      <span class="eyebrow">Site Layout &amp; Investment</span>

      <h2 class="h2">Layout Plan &amp; Pricing</h2>

      <p class="lede">The Koru Ville's layout sets out defined residential plots, including a restaurant-themed cluster, within one gated boundary connected by wide internal roads. Rates vary by plot size and position within the resort-themed layout.</p>

    </div>

    <div class="locked-grid">

      <div class="unlock-card reveal">

        <div class="lock-icon-wrap"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.4"><rect x="5" y="11" width="14" height="9" rx="1"/><path d="M8 11V7a4 4 0 018 0v4"/></svg></div>

        <h3>Layout Plan</h3>

        <p>Share a few details to unlock the full site layout and plot numbering for The Koru Ville.</p>

        <div class="amenity-mini">

          <span>Kilawali, Kashipur</span><span>111 / 125 / 139 sq.yd</span><span>Gated Boundary</span>

        </div>

        <div style="margin-top:26px;"><button class="gold-btn" onclick="_lpTarget='layout';openModal('unlock')">Unlock Layout Plan</button></div>

      </div>

      <div class="unlock-card reveal">

        <div class="lock-icon-wrap"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.4"><rect x="5" y="11" width="14" height="9" rx="1"/><path d="M8 11V7a4 4 0 018 0v4"/></svg></div>

        <h3>Price List</h3>

        <p>Get the current, plot-wise price breakup for residential and restaurant-themed plots.</p>

        <div class="amenity-mini">

          <span>Residential Plots</span><span>Restaurant-Themed Cluster</span>

        </div>

        <p class="price-note">*Pricing shared only after unlock &mdash; illustrative rates are not published.</p>

        <div style="margin-top:14px;"><button class="gold-btn" onclick="_lpTarget='price';openModal('unlock')">Unlock Price List</button></div>

      </div>

    </div>

  </div>

</section>



<!-- ============ VIRTUAL TOUR ============ -->

<section class="tour" id="map">

  <div class="section-vine-clip" aria-hidden="true">

    <div class="section-vine section-vine-left"><svg viewBox="0 1249.3 734.23 460" preserveAspectRatio="xMidYMid slice"><use href="#vine-left" xlink:href="#vine-left"/></svg></div>

    <div class="section-vine section-vine-right"><svg viewBox="0 1249.3 734.24 460" preserveAspectRatio="xMidYMid slice"><use href="#vine-right" xlink:href="#vine-right"/></svg></div>

  </div>

  <div class="container">

    <div class="section-intro reveal">

      <span class="eyebrow">Virtual Tour</span>

      <h2 class="h2">Walk the Site Before You Visit</h2>

      <p class="lede" style="color:#d5d2ba;">Explore the project's prime location in Kilawali on the map below, or book a private site visit for a guided tour.</p>

    </div>

    <div class="tour-frame reveal">

      <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3179.9305532452545!2d78.9545938!3d29.314656299999996!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6bbfe6b542d9f67f%3A0x79cc09e76313c64a!2sThe%20KoruVille!5e1!3m2!1sen!2sin!4v1783059642503!5m2!1sen!2sin" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="The Koru Ville location map"></iframe>

    </div>

    <div class="tour-badges reveal">

      <span>15 Min Drive to Phato Gate</span>

      <span>Walking Distance to Tumaria Dam</span>

      <span>Guided Site Visits Daily</span>

    </div>

  </div>

</section>



<!-- ============ GALLERY ============ -->

<section class="gallery">

  <div class="gallery-strip">

    <a href="#" onclick="return false;"><img src="assets/img/villa_koruvilla.webp" alt="Wildlife in Jim Corbett National Park"></a>

    <a href="#" onclick="return false;"><img src="assets/img/tigerzindahai.webp" alt="Sal forest landscape near Kilawali"></a>

    <a href="#" onclick="return false;"><img src="assets/img/koru_villa_1.webp" alt="River near Jim Corbett"></a>

    <a href="#" onclick="return false;"><img src="assets/img/thekoruville.webp" alt="The Koru Ville site, Kilawali"></a>

    <a href="#" onclick="return false;"><img src="assets/img/karu_v_i_l_l_A.webp" alt="Elephant in the wild near Corbett"></a>

  </div>

</section>



<!-- ============ FAQ ============ -->

<section class="faq" id="faq">

  <div class="section-vine-clip" aria-hidden="true">

    <div class="section-vine section-vine-left"><svg viewBox="0 1345.4 734.23 460" preserveAspectRatio="xMidYMid slice"><use href="#vine-left" xlink:href="#vine-left"/></svg></div>

    <div class="section-vine section-vine-right"><svg viewBox="0 1345.4 734.24 460" preserveAspectRatio="xMidYMid slice"><use href="#vine-right" xlink:href="#vine-right"/></svg></div>

  </div>

  <div class="container">

    <div class="section-intro reveal">

      <span class="eyebrow">Common Questions</span>

      <h2 class="h2">Frequently Asked Questions</h2>

    </div>

    <div class="faq-list">



      <!-- FIRST 5 FAQs — ALWAYS VISIBLE -->

      <div class="faq-item reveal">

        <button class="faq-q" onclick="toggleFaq(this)">What is The Koru Ville? <span class="plus">+</span></button>

        <div class="faq-a"><p>The Koru Ville is an upcoming resort style community of plots and villas in Kilawali, Kashipur, Uttarakhand, spread across 3.5 acres. Buyers choose one of three plot categories, Mayoora, Mriga or Simha, which the project team builds to a fixed design. The township also includes a clubhouse, a common pool and a restaurant-themed plot cluster.</p></div>

      </div>

      <div class="faq-item reveal">

        <button class="faq-q" onclick="toggleFaq(this)">Where are The Koru Ville plots in Kashipur Uttarakhand located?<span class="plus">+</span></button>

        <div class="faq-a"><p>The Koru Ville plots are in Kilawali, Kashipur, Uttarakhand – 244712, along the Kashipur–Ramnagar highway corridor in Udham Singh Nagar district. The project sits just outside the notified boundary of Jim Corbett National Park, at the park's gateway.</p></div>

      </div>

      <div class="faq-item reveal">

        <button class="faq-q" onclick="toggleFaq(this)">How far is the project from Jim Corbett National Park? <span class="plus">+</span></button>

        <div class="faq-a"><p>The Koru Ville is just 15 minutes by drive from Phato Gate, one of the few Jim Corbett safari gates open all year round, including through the monsoon season.</p></div>

      </div>

      <div class="faq-item reveal">

        <button class="faq-q" onclick="toggleFaq(this)">What plot sizes are available? <span class="plus">+</span></button>

        <div class="faq-a"><p>The Koru Ville plots are available starting from 111 sq. yd, with additional sizes at 125 sq. yd and 139 sq. yd.</p></div>

      </div>

      <div class="faq-item reveal">

        <button class="faq-q" onclick="toggleFaq(this)">Is Kilawali located inside Jim Corbett National Park? <span class="plus">+</span></button>

        <div class="faq-a"><p>No. The Koru Ville is located just outside the notified boundary of Jim Corbett National Park, along the highway corridor that serves as the gateway to the park — not inside the reserve itself.</p></div>

      </div>



      <!-- FAQ 6 ONWARDS — HIDDEN UNTIL "READ MORE" IS CLICKED -->

      <div class="faq-hidden" id="faqHidden">



        <div class="faq-item reveal">

          <button class="faq-q" onclick="toggleFaq(this)">Is the project suitable for full-time living or only weekend stays? <span class="plus">+</span></button>

          <div class="faq-a"><p>Both. With a school roughly 15 minutes away and a hospital around 34 minutes out, along with nearby rail and highway access, The Koru Ville Kilawali is designed to support full-time residents as well as weekend and holiday owners.</p></div>

        </div>

        <div class="faq-item reveal">

          <button class="faq-q" onclick="toggleFaq(this)">How large is the township? <span class="plus">+</span></button>

          <div class="faq-a"><p>The township spans 3.5 acres of thoughtfully planned, resort-themed residential plots.</p></div>

        </div>

        <div class="faq-item reveal">

          <button class="faq-q" onclick="toggleFaq(this)">When will the project officially launch? <span class="plus">+</span></button>

          <div class="faq-a"><p>Launch details, including final pricing, allotment process, and site visit scheduling, will be announced as they're confirmed.</p></div>

        </div>

        <div class="faq-item reveal">

          <button class="faq-q" onclick="toggleFaq(this)">What makes residential plots in Jim Corbett different from plots elsewhere in Uttarakhand? <span class="plus">+</span></button>

          <div class="faq-a"><p>Plots in the Jim Corbett belt sit in the Terai region, where sal forests, seasonal rivers, and proximity to India's oldest national park create a cooler climate and a different pace of life compared to plains-based townships elsewhere in the state. The draw here isn't just land — it's direct access to a wildlife corridor that has attracted visitors for close to a century, along with the highway and market infrastructure that has grown up around it.</p></div>

        </div>

        <div class="faq-item reveal">

          <button class="faq-q" onclick="toggleFaq(this)">What should buyers verify before purchasing residential plots in Jim Corbett? <span class="plus">+</span></button>

          <div class="faq-a"><p>As with any land purchase near an eco-sensitive zone, buyers should confirm clear land title, check zoning status with a local advocate, and verify that the project has the necessary regulatory approvals before booking. It's also worth visiting the site in person to confirm access roads and terrain match what's shown in marketing material, rather than relying on photos alone.</p></div>

        </div>

        <div class="faq-item reveal">

          <button class="faq-q" onclick="toggleFaq(this)">What can owners of residential plots in Jim Corbett actually do in the area? <span class="plus">+</span></button>

          <div class="faq-a"><p>Beyond the safari itself, the region around Jim Corbett is suited to birdwatching, riverside walks near the dam, and short treks through the surrounding forest belt. For owners who visit periodically rather than living full-time, this gives the plot a purpose even outside of construction — a base for repeat visits tied to the park's activities and seasons.</p></div>

        </div>

        <div class="faq-item reveal">

          <button class="faq-q" onclick="toggleFaq(this)">What is the official website for The Koru Ville?<span class="plus">+</span></button>

          <div class="faq-a"><p>The official website for The Koru Ville is www.thekoruville.com. The Koru Ville is a resort-themed residential plotted township located in Kilawali, Uttarakhand, at the gateway to Jim Corbett National Park. Any other website, landing page, or listing claiming to represent The Koru Ville is not authorized.</p></div>

        </div>

        <div class="faq-item reveal">

          <button class="faq-q" onclick="toggleFaq(this)">What is the RERA status of The Koru Ville?<span class="plus">+</span></button>

          <div class="faq-a"><p>RERA registration for The Koru Ville is currently upcoming. A registration number has not yet been issued.</p></div>

        </div>

        <div class="faq-item reveal">

          <button class="faq-q" onclick="toggleFaq(this)">Can The Koru Ville be used as a weekend home near Jim Corbett? <span class="plus">+</span></button>

          <div class="faq-a"><p>Yes. The Koru Ville is planned as a second home or holiday retreat, with villas that have private pools and a project team that looks after the community between visits. Delhi NCR is roughly 5–6 hours by road. Owner stay days and rental terms are shared in full at the time of booking.</p></div>

        </div>

        <div class="faq-item reveal">

          <button class="faq-q" onclick="toggleFaq(this)">What are the Jim Corbett safari zones? <span class="plus">+</span></button>

          <div class="faq-a"><p>Jim Corbett's safari zones include Dhikala, Bijrani, Jhirna, Dhela, Durga Devi, Garjia and Phato, and some operators also list Sitabani, Pakhro and Sonanadi. Opening dates differ by zone and season, so check the Uttarakhand Forest Department's official booking portal before planning. Phato Gate, the nearest gate to The Koru Ville, is about 15 minutes by drive.</p></div>

        </div>

        <div class="faq-item reveal">

          <button class="faq-q" onclick="toggleFaq(this)">Which is the best gate for a Jim Corbett safari? <span class="plus">+</span></button>

          <div class="faq-a"><p>No single gate is best for everyone; it depends on the season and what you want to see. Sources list Jhirna and Dhela as open through the year, while Dhikala and Bijrani run in the cooler months. Phato Gate is the most convenient from The Koru Ville, about 15 minutes by drive.</p></div>

        </div>

        <div class="faq-item reveal">

          <button class="faq-q" onclick="toggleFaq(this)">Which hill stations are near Kashipur? <span class="plus">+</span></button>

          <div class="faq-a"><p>Kumaon hill stations such as Nainital, Bhimtal, Sattal, Mukteshwar and Ranikhet are popular trips from the Kashipur–Ramnagar belt. Travel times depend on the route and season, so check them on a map before planning a visit.</p></div>

        </div>

        <div class="faq-item reveal">

          <button class="faq-q" onclick="toggleFaq(this)">What is the Ramnagar Dehradun Express? <span class="plus">+</span></button>

          <div class="faq-a"><p>The Ramnagar–Dehradun Express is the first direct express train between Ramnagar and Dehradun, flagged off on 18 July 2026. It runs on Wednesdays and Fridays (trains 15310 and 15309) and halts at Kashipur, Roshanpur, Pipalsana, Moradabad, Najibabad and Haridwar. Please check the current timetable on IRCTC or National Train Enquiry System before travelling.</p></div>

        </div>

        <div class="faq-item reveal">

          <button class="faq-q" onclick="toggleFaq(this)">Does The Koru Ville offer properties in Jim Corbett? <span class="plus">+</span></button>

          <div class="faq-a"><p>offers residential plots with fixed villa designs at the gateway to Jim Corbett, in Kilawali, Kashipur, just outside the notified boundary of Jim Corbett National Park. As with any land purchase, buyers should confirm the title, zoning and approvals before booking.</p></div>

        </div>

        <div class="faq-item reveal">

          <button class="faq-q" onclick="toggleFaq(this)">Looking for plots near me in the Kashipur–Ramnagar area? <span class="plus">+</span></button>

          <div class="faq-a"><p>The Koru Ville's plots are in Kilawali on the Kashipur–Ramnagar corridor. You can find the site on the map in the contact section and book a private site visit through the enquiry form or by phone.</p></div>

        </div>



      </div>



      <!-- READ MORE / SHOW LESS BUTTON -->

      <div class="faq-readmore-wrap">

        <button class="faq-readmore-btn" id="faqReadMoreBtn" onclick="toggleFaqMore()" type="button">

          <span id="faqReadMoreText">Read More FAQs</span>

          <svg class="faq-readmore-icon" viewBox="0 0 24 24" fill="none" stroke-width="1.6" width="16" height="16">

            <path d="M6 9l6 6 6-6"/>

          </svg>

        </button>

      </div>



    </div>

  </div>

</section>



<!-- ============ CONTACT ============ -->

<section class="contact" id="contact">

  <div class="section-vine-clip" aria-hidden="true">

    <div class="section-vine section-vine-left"><svg viewBox="0 1441.5 734.23 460" preserveAspectRatio="xMidYMid slice"><use href="#vine-left" xlink:href="#vine-left"/></svg></div>

    <div class="section-vine section-vine-right"><svg viewBox="0 1441.5 734.24 460" preserveAspectRatio="xMidYMid slice"><use href="#vine-right" xlink:href="#vine-right"/></svg></div>

  </div>

  <div class="container contact-grid">

    <div class="contact-info reveal">

      <span class="eyebrow">Get In Touch</span>

      <h3 class="h2" style="font-size:34px;">Plan a Private Visit</h3>

      <p class="lede">Plots near Jim Corbett National Park are more than just an investment — Buyers and investors have a chance to build a luxury villa that reflects their lifestyle. The Koru Ville is a thoughtfully designed thematic township for those seeking a closer connection to nature and a welcome escape from the city’s hustle. Our team will help you explore suitable plots, experience the site personally, and understand the pricing clearly.</p>

      <div class="contact-rows">

        <div><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke-width="1.6"><path d="M22 16.9v3a2 2 0 01-2.2 2 19.8 19.8 0 01-8.6-3 19.5 19.5 0 01-6-6 19.8 19.8 0 01-3-8.7A2 2 0 014.1 2h3a2 2 0 012 1.7c.1.9.3 1.8.6 2.7a2 2 0 01-.5 2.1L8 9.8a16 16 0 006 6l1.3-1.3a2 2 0 012.1-.5c.9.3 1.8.5 2.7.6a2 2 0 011.9 2.3z"/></svg><div><b>Office</b><span>+91 8377 000300</span></div></div>

        <div><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke-width="1.6"><path d="M4 4h16v16H4z"/><path d="M4 6l8 7 8-7"/></svg><div><b>Email</b><span>info@thekoruville.com</span></div></div>

       <div><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke-width="1.6"><path d="M12 22s7-6.4 7-12a7 7 0 10-14 0c0 5.6 7 12 7 12z"/><circle cx="12" cy="10" r="2.5"/></svg><div><b>Corporate Office</b><span>G-192, Sector 63, Noida, Uttar Pradesh &ndash; 201301</span></div></div>

        <div><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke-width="1.6"><path d="M12 22s7-6.4 7-12a7 7 0 10-14 0c0 5.6 7 12 7 12z"/><circle cx="12" cy="10" r="2.5"/></svg><div><b>Site Address</b><a href="https://maps.app.goo.gl/JKDBpER1bCGxZoM29"><span>The Koru Ville, Kilawali, Kashipur, Uttarakhand &ndash; 244712</span></a></div></div>

      </div>

    </div>

    <div class="contact-form-card reveal">

      <form id="contactForm" onsubmit="submitContactForm(event)" novalidate>

          <div class="field">

            <label for="cFirst">Full Name</label>

            <input type="text" id="cFirst">

            <span class="err-msg" id="cFirstErr">Please enter your full name</span>

          </div>

        <div class="field">

          <label for="cEmail">Email</label>

          <input type="email" id="cEmail">

          <span class="err-msg" id="cEmailErr">Please enter a valid email</span>

        </div>

        <div class="field">

          <label for="cPhone">Phone</label>

          <input type="tel" id="cPhone">

          <span class="err-msg" id="cPhoneErr">Please enter a valid phone number</span>

        </div>

        <div class="field">

          <label for="cMessage">Message</label>

          <textarea id="cMessage" rows="4" placeholder="Tell us what you're looking for..."></textarea>

        </div>

        <button type="submit" class="modal-submit">Send Enquiry</button>

      </form>

      <div class="progress-step" id="contactProgress">

        <svg class="koru-spin" viewBox="0 0 60 60" fill="none"><path class="koru" stroke-width="1.6" d="M30 52 C30 32 18 27 18 37 C18 45 27 46 27 39 C27 33 21 30 21 30"/></svg>

        <div class="progress-status" id="contactProgressStatus">Sending your enquiry&hellip;</div>

        <div class="progress-bar-track"><div class="progress-bar-fill" id="contactProgressBar"></div></div>

        <div class="progress-pct" id="contactProgressText">0%</div>

      </div>

      <div class="success-step" id="contactSuccess">

        <div class="check-circle"><svg viewBox="0 0 24 24" fill="none" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg></div>

        <h3>Thank You</h3>

        <p>We've received your enquiry. Our team will call you within 24 hours.</p>

      </div>

    </div>

  </div>

</section>



<!-- ============ RECENT POSTS / NEWS & ARTICLES ============ -->

<section class="blog-listing" id="recent-posts" style="padding: 0 0 80px 0; background: var(--ivory); position: relative; margin-top: -50px;">

  <div class="container">

    

    <!-- Section Heading -->

    <div class="section-intro center reveal" style="max-width: 800px; margin: 0 auto 50px auto; text-align: center;">

      <span class="eyebrow">News & Articles</span>

      <h2 class="h2">Latest Insights from The Koru Ville</h2>

      <p class="lede" style="margin-top: 15px;">Discover more about living near Jim Corbett, investment opportunities, and local developments in Kilawali.</p>

    </div>



    <!-- 3 Blog Cards Grid -->

    <div class="recent-posts-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">

      

      @php

          $latestPosts = \App\Models\Post::latest()->take(3)->get();

      @endphp



      @if($latestPosts->count() > 0)

          @foreach($latestPosts as $post)

              <article class="blog-card reveal" style="background: var(--white); border: 1px solid rgba(49,57,34,.1); border-radius: 4px; overflow: hidden; display: flex; flex-direction: column; transition: transform .3s ease, box-shadow .3s ease;">

                

                {{-- Thumbnail Image --}}

                <a href="{{ route('posts.show', $post->slug ?? $post->id) }}" class="blog-card-media" style="display: block; height: 220px; overflow: hidden; position: relative;">

                  @if($post->image)

                      <img src="{{ asset('storage/app/public/' . $post->image) }}" alt="{{ $post->title }}" class="recent-post-img">

                  @else

                      <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: #ebe4cc; color: #8A8F69;">

                          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" style="width: 50px; height: 50px;">

                              <rect x="3" y="5" width="18" height="14" rx="1"/>

                              <circle cx="8.5" cy="10" r="1.6"/>

                              <path d="M21 15l-5-5-9 9"/>

                          </svg>

                      </div>

                  @endif

                  

                  @if($post->category ?? false)

                      <span class="blog-card-tag" style="position: absolute; top: 15px; left: 15px; background: var(--maroon-deep); color: var(--gold-light); font-size: 11px; padding: 5px 12px; border-radius: 20px; text-transform: uppercase; letter-spacing: 0.1em;">{{ $post->category }}</span>

                  @endif

                </a>



                {{-- Content --}}

                <div class="blog-card-body" style="padding: 24px; flex: 1; display: flex; flex-direction: column;">

                  <span class="blog-card-date" style="font-size: 11px; color: var(--gold); text-transform: uppercase; letter-spacing: 0.1em; font-weight: 600;">

                      {{ $post->created_at->format('M d, Y') }}

                  </span>

                  <h3 class="blog-card-title" style="font-family: var(--font-display); font-size: 22px; margin: 10px 0; line-height: 1.3;">

                    <a href="{{ route('posts.show', $post->slug ?? $post->id) }}" style="color: var(--maroon-deep); text-decoration: none;">{{ $post->title }}</a>

                  </h3>

                  <p class="blog-card-excerpt" style="font-size: 14px; color: #666; line-height: 1.6; margin-bottom: 20px;">

                      {{ $post->meta_description ?? Str::limit(strip_tags($post->content), 100) }}

                  </p>

                  <a href="{{ route('posts.show', $post->slug ?? $post->id) }}" class="blog-read-more" style="margin-top: auto; font-size: 13px; font-weight: 600; color: var(--maroon-deep); text-decoration: none; display: inline-flex; align-items: center; gap: 5px;">

                      Read More <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>

                  </a>

                </div>

              </article>

          @endforeach

      @else

          <div style="grid-column: 1 / -1; text-align: center; padding: 40px; color: var(--maroon-deep);">

              <p>No recent articles found. Please publish a blog post in your admin panel.</p>

          </div>

      @endif



    </div>



    <!-- ============ VIEW ALL BLOGS BUTTON ============ -->

    <div style="text-align: center; margin-top: 50px;">

        <a href="{{ url('/blog') }}" class="gold-btn" style="display: inline-flex; align-items: center; gap: 10px; text-decoration: none;">

            View All Articles

            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2">

                <path d="M5 12h14M12 5l7 7-7 7"/>

            </svg>

        </a>

    </div>

    <!-- ============ END VIEW ALL BLOGS BUTTON ============ -->



  </div>

</section>



<style>

  /* Default Image Styling (Desktop) */

  .recent-post-img {

    width: 100%;

    height: 100%;

    object-fit: cover; /* Crops to fill nicely on desktop */

    transition: transform .5s ease;

  }



  /* Hover effects */

  .blog-card:hover {

    transform: translateY(-5px);

    box-shadow: 0 15px 30px rgba(49, 57, 34, 0.1) !important;

  }

  .blog-card:hover .recent-post-img {

    transform: scale(1.05);

  }

  .blog-card-title a:hover {

    color: var(--gold) !important;

  }

  .blog-read-more:hover {

    color: var(--gold) !important;

  }

  .blog-read-more:hover svg {

    transform: translateX(4px);

    transition: transform 0.3s ease;

  }



  /* =========================================

     MOBILE FIX FOR THUMBNAILS (No Cropping)

     ========================================= */

  @media (max-width: 768px) {

    .recent-posts-grid {

        grid-template-columns: 1fr !important; /* Force single column on mobile */

    }

    .blog-card-media {

        height: auto !important; /* Remove fixed height */

        aspect-ratio: 16 / 9; /* Optional: Keeps a nice wide box shape */

    }

    .recent-post-img {

        height: auto !important; 

        object-fit: contain !important; /* Shows the ENTIRE image without cutting text */

        background-color: #f8f8f8; /* Light background for empty spaces */

    }

  }

</style>

<!-- ============ END RECENT POSTS ============ -->

    <!-- ============ END VIEW ALL BLOGS BUTTON ============ -->



  </div>

</section>



<style>

  /* Hover effects for the blog cards */

  .blog-card:hover {

    transform: translateY(-5px);

    box-shadow: 0 15px 30px rgba(49, 57, 34, 0.1) !important;

  }

  .blog-card:hover .blog-card-media img {

    transform: scale(1.05);

  }

  .blog-card-title a:hover {

    color: var(--gold) !important;

  }

  .blog-read-more:hover {

    color: var(--gold) !important;

  }

  .blog-read-more:hover svg {

    transform: translateX(4px);

    transition: transform 0.3s ease;

  }

</style>

<!-- ============ END RECENT POSTS ============ -->







<!-- WhatsApp Floating Button -->

<a

    href="https://wa.me/918377000300?text=Hello%20The%20Koru%20Ville,%20I%20would%20like%20to%20know%20more%20about%20your%20property."

    class="pd-whatsapp"

    target="_blank"

    rel="noopener noreferrer"

    aria-label="Chat with us on WhatsApp"

>

    <svg viewBox="0 0 32 32" aria-hidden="true">

        <path d="M16.02 3.2c-7.07 0-12.8 5.72-12.8 12.78 0 2.25.59 4.44 1.71 6.36L3.2 28.8l6.61-1.69a12.8 12.8 0 0 0 6.2 1.59h.01c7.06 0 12.78-5.73 12.78-12.79S23.08 3.2 16.02 3.2zm0 23.28h-.01c-1.94 0-3.85-.52-5.5-1.5l-.4-.24-3.92 1 1.05-3.82-.26-.41a10.55 10.55 0 1 1 9.04 4.97zm5.79-7.91c-.32-.16-1.9-.94-2.2-1.04-.3-.11-.52-.16-.74.16-.22.32-.84 1.04-1.03 1.26-.19.22-.38.24-.7.08-.32-.16-1.35-.5-2.57-1.59-.95-.85-1.59-1.9-1.77-2.22-.19-.32-.02-.49.14-.65.14-.14.32-.38.48-.57.16-.19.21-.32.32-.54.11-.22.05-.41-.03-.57-.08-.16-.74-1.78-1.01-2.44-.27-.64-.54-.55-.74-.56h-.63c-.22 0-.57.08-.87.41-.3.32-1.14 1.11-1.14 2.7 0 1.59 1.17 3.13 1.33 3.35.16.22 2.3 3.51 5.58 4.92.78.34 1.39.55 1.87.7.79.25 1.51.21 2.08.13.64-.1 1.9-.78 2.17-1.54.27-.76.27-1.41.19-1.54-.08-.13-.3-.21-.62-.37z"/>

    </svg>

    <span class="pd-whatsapp-tooltip">Chat on WhatsApp</span>

</a>



<!-- ============ MARQUEE ============ -->

<div class="marquee-wrap">

  <div class="marquee-track" id="marqueeTrack">

    <span>Coming Soon to Kilawali</span>

    <span>Resort-Themed Plots From 111 sq.yd</span>

    <span>15 Min From Phato Gate, Jim Corbett</span>

    <span>Book Your Private Site Visit</span>

    <span>Coming Soon to Kilawali</span>

    <span>Resort-Themed Plots From 111 sq.yd</span>

    <span>15 Min From Phato Gate, Jim Corbett</span>

    <span>Book Your Private Site Visit</span>

  </div>

</div>



<!-- ============ READ MORE TOGGLE ============ -->

<script>

function toggleReadMore(btn) {

  var wrap = btn.closest('.expandable-block');

  if (!wrap) return;

  var hidden = wrap.querySelector('.read-more-content');

  if (!hidden) return;

  var isHidden = hidden.style.display === 'none';

  hidden.style.display = isHidden ? 'inline' : 'none';

  btn.textContent = isHidden ? 'Read Less' : 'Read More';

}

</script>



<!-- Full Video Popup -->

<div class="pd-video-modal" id="pdVideoModal" aria-hidden="true" onclick="closeVideoPopup(event)">

    <div class="pd-video-modal-box">

        <button type="button" class="pd-video-close" onclick="closeVideoPopup()" aria-label="Close video">&times;</button>

        <div class="pd-video-modal-title">The Koru Ville</div>

        <div class="pd-video-wrapper">

            <iframe id="pdVideoFrame" src="" title="The Koru Ville Video" allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen></iframe>

        </div>

    </div>

</div>



<script>

function openVideoPopup() {

    const modal = document.getElementById('pdVideoModal');

    const video = document.getElementById('pdVideoFrame');

    if (!modal || !video) return;

    video.src = 'public/video/koruville.mp4';

    video.currentTime = 0;

    modal.classList.add('active');

    modal.setAttribute('aria-hidden', 'false');

    document.body.style.overflow = 'hidden';

    video.play().catch(function(error) {

        console.log('Video autoplay was prevented:', error);

    });

}



function closeVideoPopup(event) {

    const modal = document.getElementById('pdVideoModal');

    const frame = document.getElementById('pdVideoFrame');

    if (!modal || !frame) return;

    if (event && event.target !== modal) return;

    modal.classList.remove('active');

    modal.setAttribute('aria-hidden', 'true');

    frame.src = '';

    document.body.style.overflow = '';

}



document.addEventListener('keydown', function(event) {

    if (event.key === 'Escape') closeVideoPopup();

});



function closeFloatingVideo(event) {

    event.stopPropagation();

    const video = document.getElementById('pdFloatingVideo');

    if (video) video.style.display = 'none';

}

</script>



<!-- ============ HERO STATS NUMBER COUNTER ============ -->

<script>

(function() {

    'use strict';



    function animateCounter(el) {

        const text = el.textContent.trim();

        const match = text.match(/^([\d.,]+)/);

        if (!match) return;



        const numberStr = match[1].replace(/,/g, '');

        const endValue = parseFloat(numberStr);

        if (isNaN(endValue)) return;



        const suffix = text.slice(match[1].length);

        const decimalPlaces = numberStr.includes('.')

            ? numberStr.split('.')[1].length

            : 0;



        let startTime = null;

        const duration = 1800;



        function step(timestamp) {

            if (!startTime) startTime = timestamp;

            const progress = Math.min((timestamp - startTime) / duration, 1);

            const eased = 1 - Math.pow(1 - progress, 3);

            const currentValue = endValue * eased;

            el.textContent = currentValue.toFixed(decimalPlaces) + suffix;

            if (progress < 1) {

                requestAnimationFrame(step);

            } else {

                el.textContent = endValue.toFixed(decimalPlaces) + suffix;

            }

        }

        requestAnimationFrame(step);

    }



    function initCounters() {

        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;



        const stats = document.querySelectorAll('.hero-stats b');

        if (!stats.length) return;



        const observer = new IntersectionObserver((entries) => {

            entries.forEach(entry => {

                if (entry.isIntersecting) {

                    animateCounter(entry.target);

                    observer.unobserve(entry.target);

                }

            });

        }, { threshold: 0.5 });



        stats.forEach(el => observer.observe(el));

    }



    if (document.readyState === 'loading') {

        document.addEventListener('DOMContentLoaded', initCounters);

    } else {

        initCounters();

    }

})();

</script>



<!-- ============ STICKY SIDEBAR CTA ============ -->

<button class="sidebar-cta" onclick="openModal('offer')">Enquiry Now</button>



<!-- ============ MODAL: OFFER / UNLOCK / BROCHURE ============ -->

<div class="modal-overlay" id="modal-offer">

  <div class="modal-box modal-box-split">

    <div class="modal-split-media">

      <img src="https://thekoruville.com/assets/img/popup.webp" alt="The Koru Ville — resort-themed residence at Kilawali">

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



<div class="modal-overlay" id="modal-unlock">

  <div class="modal-box">

    <div class="modal-head">

      <button class="modal-close" onclick="closeModal('unlock')">&times;</button>

      <span class="eyebrow">Unlock Content</span>

      <h3 id="unlockTitle">Unlock Layout Plan</h3>

    </div>

    <div class="modal-body">

      <form id="form-unlock" class="lp-form" onsubmit="submitGenericForm(event,'unlock')" novalidate>

        <div class="field"><label>Full Name</label><input type="text" id="lpFirst"><span class="err-msg" id="lpFirstErr">Please enter your Full name</span></div>

        <div class="field"><label>Email</label><input type="email" id="lpEmail"><span class="err-msg" id="lpEmailErr">Please enter a valid email</span></div>

        <div class="field"><label>Phone</label><input type="tel" id="lpPhone"><span class="err-msg" id="lpPhoneErr">Please enter a valid phone number</span></div>

        <button type="submit" class="modal-submit">Unlock Now</button>

        <p class="modal-disclaimer">By submitting, you agree to be contacted about The Koru Ville. No spam, ever.</p>

      </form>

      <div class="progress-step" id="progress-unlock">

        <svg class="koru-spin" viewBox="0 0 60 60" fill="none"><path class="koru" stroke-width="1.6" d="M30 52 C30 32 18 27 18 37 C18 45 27 46 27 39 C27 33 21 30 21 30"/></svg>

        <div class="progress-status" id="status-unlock">Verifying your details&hellip;</div>

        <div class="progress-bar-track"><div class="progress-bar-fill" id="bar-unlock"></div></div>

        <div class="progress-pct" id="pct-unlock">0%</div>

      </div>

      <div class="success-step" id="success-unlock">

        <div class="check-circle"><svg viewBox="0 0 24 24" fill="none" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg></div>

        <h3 id="unlockSuccessTitle">Unlocked</h3>

        <p>Our team has received your request and will share the document shortly. You can also preview it below.</p>

        <div class="success-actions">

          <button class="gold-btn" onclick="viewUnlockedDoc()">View Full Screen</button>

          <button class="outline-btn" style="color:var(--maroon);border-color:var(--maroon);" onclick="closeModal('unlock')">Close</button>

        </div>

      </div>

    </div>

  </div>

</div>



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

   THE KORU VILLE — shared submission logic

   ============================================================ */

const CRM_ENDPOINT = "https://sumiramsairealtors.in/public/c/the-koruville-0b3hk/submit";



let _lpTarget = 'layout';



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



function toggleFaq(btn){

  const item = btn.closest('.faq-item');

  const wasOpen = item.classList.contains('open');

  document.querySelectorAll('.faq-item.open').forEach(i => i.classList.remove('open'));

  if(!wasOpen) item.classList.add('open');

}



/* ---------- FAQ READ MORE / SHOW LESS ---------- */

function toggleFaqMore(){

  const hiddenBlock = document.getElementById('faqHidden');

  const btn = document.getElementById('faqReadMoreBtn');

  const text = document.getElementById('faqReadMoreText');

  if(!hiddenBlock || !btn || !text) return;



  const isOpen = hiddenBlock.classList.contains('faq-open');



  if(isOpen){

    hiddenBlock.classList.remove('faq-open');

    btn.classList.remove('faq-expanded');

    text.textContent = 'Read More FAQs';

    btn.scrollIntoView({ behavior: 'smooth', block: 'center' });

  } else {

    hiddenBlock.classList.add('faq-open');

    btn.classList.add('faq-expanded');

    text.textContent = 'Show Less';

  }

}



function openModal(key){

  resetModalForm(key);

  if(key === 'unlock'){

    document.getElementById('unlockTitle').textContent =

      _lpTarget === 'price' ? 'Unlock Price List' : 'Unlock Layout Plan';

  }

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



const FIELD_PREFIX = { offer: 'of', unlock: 'lp', brochure: 'br' };



function submitGenericForm(e, key){

  e.preventDefault();

  const p = FIELD_PREFIX[key];

  const first = document.getElementById(p + 'First');

  const last  = document.getElementById(p + 'Last');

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

  formData.append('name', (first.value.trim() + ' ' + (last ? last.value.trim() : '')).trim());

  formData.append('email', email.value.trim());

  formData.append('mobile', phone.value.trim());

  formData.append('source', 'The Koru Ville Website');

  formData.append('message',

    key === 'unlock'

      ? (_lpTarget === 'price' ? 'Requested Price List via website unlock form.' : 'Requested Layout Plan via website unlock form.')

      : key === 'brochure'

        ? 'Requested Brochure via website download form.'

        : 'Requested exclusive offer via popup form.'

  );



  runProgressAndSubmit(key, formData);

}



function submitContactForm(e){

  e.preventDefault();

  const first = document.getElementById('cFirst');

  const email = document.getElementById('cEmail');

  const phone = document.getElementById('cPhone');

  const message = document.getElementById('cMessage');



  let valid = true;

  setError(first, document.getElementById('cFirstErr'), !first.value.trim());

  if(!first.value.trim()) valid = false;

  setError(email, document.getElementById('cEmailErr'), !isValidEmail(email.value));

  if(!isValidEmail(email.value)) valid = false;

  setError(phone, document.getElementById('cPhoneErr'), !isValidPhone(phone.value));

  if(!isValidPhone(phone.value)) valid = false;

  if(!valid) return;



  const formData = new FormData();

  formData.append('name', first.value.trim());

  formData.append('email', email.value.trim());

  formData.append('mobile', phone.value.trim());

  formData.append('message', message.value.trim() || 'General enquiry via contact form.');

  formData.append('source', 'The Koru Ville Website — Contact Section');



  document.getElementById('contactForm').style.display = 'none';

  document.getElementById('contactProgress').style.display = 'block';

  animateProgress('contact', formData, () => {

    document.getElementById('contactProgress').style.display = 'none';

    document.getElementById('contactSuccess').style.display = 'block';

  });

}



function runProgressAndSubmit(key, formData){

  document.getElementById('form-' + key).style.display = 'none';

  document.getElementById('progress-' + key).style.display = 'block';

  animateProgress(key, formData, () => {

    document.getElementById('progress-' + key).style.display = 'none';

    document.getElementById('success-' + key).style.display = 'block';



    if(key === 'unlock'){

      document.getElementById('unlockSuccessTitle').textContent =

        _lpTarget === 'price' ? 'Price List Unlocked' : 'Layout Plan Unlocked';

    }

  });

}



function animateProgress(key, formData, onDone){

  const bar = document.getElementById('bar-' + key) || document.getElementById(key + 'ProgressBar');

  const pct = document.getElementById('pct-' + key) || document.getElementById(key + 'ProgressText');

  const status = document.getElementById('status-' + key) || document.getElementById(key + 'ProgressStatus');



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

function viewUnlockedDoc(){

  const title = document.getElementById('pdfViewerTitle');

  const content = document.getElementById('pdfViewerContent');

  if(_lpTarget === 'price'){

    title.textContent = 'Price List';

    content.innerHTML = '<p style="font-size:14px;color:#4a4a37;line-height:1.7;">Thank you — your plot-wise price list request has been received. Our team will share the current rate card with you shortly by email and phone.</p>';

  } else {

    title.textContent = 'Layout Plan';

    content.innerHTML = '<p style="font-size:14px;color:#4a4a37;line-height:1.7;">Thank you — your layout plan request has been received. Our team will share the full site layout and plot numbering with you shortly by email and phone.</p>';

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



(function(){

  const clips = Array.from(document.querySelectorAll('.section-vine-clip'));

  if(!clips.length) return;



  const items = clips.map(clip=>{

    const section = clip.closest('section');

    const paths = Array.from(clip.querySelectorAll('svg path')).map(p=>{

      const len = p.getTotalLength();

      p.style.strokeDasharray = len;

      p.style.strokeDashoffset = len;

      return { el:p, len };

    });

    return { section, paths };

  });



  function clamp(v, min, max){ return Math.max(min, Math.min(max, v)); }



  function updateSectionVines(){

    const vh = window.innerHeight;

    items.forEach(({ section, paths })=>{

      if(!section) return;

      const rect = section.getBoundingClientRect();

      const raw = (vh - rect.top) / (vh + rect.height);

      const progress = clamp(raw, 0, 1);

      const drawProgress = clamp(progress / 0.7, 0, 1);



      paths.forEach(({ el, len }, i)=>{

        const stagger = (i / paths.length) * 0.5;

        const localProgress = clamp((drawProgress - stagger) / (1 - stagger), 0, 1);

        el.style.strokeDashoffset = len * (1 - localProgress);



        const fillProgress = clamp((drawProgress - 0.85) / 0.15, 0, 1);

        el.style.fillOpacity = fillProgress * 0.32;

      });

    });

  }



  let ticking = false;

  window.addEventListener('scroll', () => {

    if(!ticking){ requestAnimationFrame(() => { updateSectionVines(); ticking = false; }); ticking = true; }

  }, { passive: true });

  window.addEventListener('resize', updateSectionVines);

  window.addEventListener('load', updateSectionVines);

  updateSectionVines();

})();





var BLOG_FORM_ENDPOINT = 'https://sumiramsairealtors.in/public/c/the-koruville-0b3hk/submit';



(function () {

  document.addEventListener('DOMContentLoaded', function () {

    initScrollReveal();

    initEnquiryForm();

  });



  function initScrollReveal() {

    var revealEls = document.querySelectorAll('.reveal');

    if (!revealEls.length) return;



    var cards = document.querySelectorAll('.blog-card.reveal');

    cards.forEach(function (card, i) {

      card.style.transitionDelay = Math.min(i * 60, 360) + 'ms';

    });



    if (!('IntersectionObserver' in window)) {

      revealEls.forEach(function (el) { el.classList.add('in'); });

      return;

    }



    var io = new IntersectionObserver(

      function (entries) {

        entries.forEach(function (entry) {

          if (entry.isIntersecting) {

            entry.target.classList.add('in');

            io.unobserve(entry.target);

          }

        });

      },

      { threshold: 0.12 }

    );



    revealEls.forEach(function (el) { io.observe(el); });

  }



  function isValidEmail(v) { return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test((v || '').trim()); }

  function isValidPhone(v) { return /^\d{10}$/.test((v || '').replace(/\D/g, '')); }



  function setError(input, errEl, hasError) {

    if (!input) return;

    input.classList.toggle('error', !!hasError);

    if (errEl) errEl.classList.toggle('show', !!hasError);

  }



  function initEnquiryForm() {

    var form = document.getElementById('blogEnquiryForm');

    if (!form) return;



    var progress = document.getElementById('blogFormProgress');

    var success = document.getElementById('blogFormSuccess');

    var fill = document.getElementById('blogProgressFill');

    var status = document.getElementById('blogProgressStatus');



    var name = document.getElementById('bgName');

    var email = document.getElementById('bgEmail');

    var phone = document.getElementById('bgPhone');

    var message = document.getElementById('bgMessage');



    if (phone) {

      phone.setAttribute('maxlength', '10');

      phone.addEventListener('input', function () {

        this.value = this.value.replace(/\D/g, '').slice(0, 10);

        setError(phone, document.getElementById('bgPhoneErr'), false);

      });

    }



    if (name) name.addEventListener('input', function () { setError(name, document.getElementById('bgNameErr'), false); });

    if (email) email.addEventListener('input', function () { setError(email, document.getElementById('bgEmailErr'), false); });



    form.addEventListener('submit', function (e) {

      e.preventDefault();



      var valid = true;



      setError(name, document.getElementById('bgNameErr'), !name.value.trim());

      if (!name.value.trim()) valid = false;



      setError(email, document.getElementById('bgEmailErr'), !isValidEmail(email.value));

      if (!isValidEmail(email.value)) valid = false;



      setError(phone, document.getElementById('bgPhoneErr'), !isValidPhone(phone.value));

      if (!isValidPhone(phone.value)) valid = false;



      if (!valid) return;



      var formData = new FormData();

      formData.append('name', name.value.trim());

      formData.append('email', email.value.trim());

      formData.append('mobile', phone.value.trim());

      formData.append('message', message.value.trim() || 'General enquiry via blog sidebar form.');

      formData.append('source', 'Blog Page — Sidebar Form');



      var csrfMeta = document.querySelector('meta[name="csrf-token"]');

      if (csrfMeta) formData.append('_token', csrfMeta.getAttribute('content'));



      form.style.display = 'none';

      progress.style.display = 'block';



      var statuses = [

        { at: 0, msg: 'Verifying your details…' },

        { at: 30, msg: 'Submitting your enquiry…' },

        { at: 70, msg: 'Almost there…' },

      ];

      function updateStatus(v) {

        var matched = statuses.filter(function (s) { return v >= s.at; }).pop();

        if (matched && status) status.textContent = matched.msg;

      }



      var pct = 0;

      var interval = setInterval(function () {

        if (pct < 90) {

          pct += (90 - pct) * 0.06;

          if (fill) fill.style.width = pct + '%';

          updateStatus(Math.floor(pct));

        }

      }, 60);



      fetch(BLOG_FORM_ENDPOINT, {

        method: 'POST',

        body: formData,

        headers: { 'Accept': 'application/json' }

      })

        .catch(function () {})

        .finally(function () {

          clearInterval(interval);

          if (fill) { fill.style.width = '100%'; fill.style.background = 'var(--c-moss-green)'; }

          if (status) status.textContent = 'Done!';

          setTimeout(function () {

            progress.style.display = 'none';

            success.style.display = 'block';

          }, 500);

        });

    });

  }

})();





var PD_FORM_ENDPOINT = 'https://sumiramsairealtors.in/public/c/the-koruville-0b3hk/submit';



(function () {

  document.addEventListener('DOMContentLoaded', function () {

    initScrollReveal();

    initEnquiryForm();

  });



  function initScrollReveal() {

    var revealEls = document.querySelectorAll('.reveal');

    if (!revealEls.length) return;



    if (!('IntersectionObserver' in window)) {

      revealEls.forEach(function (el) { el.classList.add('in'); });

      return;

    }



    var io = new IntersectionObserver(

      function (entries) {

        entries.forEach(function (entry) {

          if (entry.isIntersecting) {

            entry.target.classList.add('in');

            io.unobserve(entry.target);

          }

        });

      },

      { threshold: 0.12 }

    );



    revealEls.forEach(function (el) { io.observe(el); });

  }



  function isValidEmail(v) { return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test((v || '').trim()); }

  function isValidPhone(v) { return /^\d{10}$/.test((v || '').replace(/\D/g, '')); }



  function setError(input, errEl, hasError) {

    if (!input) return;

    input.classList.toggle('error', !!hasError);

    if (errEl) errEl.classList.toggle('show', !!hasError);

  }



  function initEnquiryForm() {

    var form = document.getElementById('pdEnquiryForm');

    if (!form) return;



    var progress = document.getElementById('pdFormProgress');

    var success = document.getElementById('pdFormSuccess');

    var fill = document.getElementById('pdProgressFill');

    var status = document.getElementById('pdProgressStatus');



    var name = document.getElementById('pdName');

    var email = document.getElementById('pdEmail');

    var phone = document.getElementById('pdPhone');

    var message = document.getElementById('pdMessage');



    if (phone) {

      phone.setAttribute('maxlength', '10');

      phone.addEventListener('input', function () {

        this.value = this.value.replace(/\D/g, '').slice(0, 10);

        setError(phone, document.getElementById('pdPhoneErr'), false);

      });

    }



    if (name) name.addEventListener('input', function () { setError(name, document.getElementById('pdNameErr'), false); });

    if (email) email.addEventListener('input', function () { setError(email, document.getElementById('pdEmailErr'), false); });



    form.addEventListener('submit', function (e) {

      e.preventDefault();



      var valid = true;



      setError(name, document.getElementById('pdNameErr'), !name.value.trim());

      if (!name.value.trim()) valid = false;



      setError(email, document.getElementById('pdEmailErr'), !isValidEmail(email.value));

      if (!isValidEmail(email.value)) valid = false;



      setError(phone, document.getElementById('pdPhoneErr'), !isValidPhone(phone.value));

      if (!isValidPhone(phone.value)) valid = false;



      if (!valid) return;



      var formData = new FormData();

      formData.append('name', name.value.trim());

      formData.append('email', email.value.trim());

      formData.append('mobile', phone.value.trim());

      formData.append('message', message.value.trim() || 'General enquiry via post detail sidebar form.');

      formData.append('source', 'Post Detail Page — Sidebar Form');

      formData.append('page_url', window.location.href);



      var csrfMeta = document.querySelector('meta[name="csrf-token"]');

      if (csrfMeta) formData.append('_token', csrfMeta.getAttribute('content'));



      form.style.display = 'none';

      progress.style.display = 'block';



      var statuses = [

        { at: 0, msg: 'Verifying your details…' },

        { at: 30, msg: 'Submitting your enquiry…' },

        { at: 70, msg: 'Almost there…' },

      ];

      function updateStatus(v) {

        var matched = statuses.filter(function (s) { return v >= s.at; }).pop();

        if (matched && status) status.textContent = matched.msg;

      }



      var pct = 0;

      var interval = setInterval(function () {

        if (pct < 90) {

          pct += (90 - pct) * 0.06;

          if (fill) fill.style.width = pct + '%';

          updateStatus(Math.floor(pct));

        }

      }, 60);



      fetch(PD_FORM_ENDPOINT, {

        method: 'POST',

        body: formData,

        headers: { 'Accept': 'application/json' }

      })

        .catch(function () {})

        .finally(function () {

          clearInterval(interval);

          if (fill) { fill.style.width = '100%'; fill.style.background = 'var(--c-moss-green)'; }

          if (status) status.textContent = 'Done!';

          setTimeout(function () {

            progress.style.display = 'none';

            success.style.display = 'block';

          }, 500);

        });

    });

  }

})();



document.addEventListener('DOMContentLoaded', function () {

    const revealEls = document.querySelectorAll('.reveal');



    if (!revealEls.length) return;



    const observer = new IntersectionObserver((entries) => {

        entries.forEach((entry) => {

            if (entry.isIntersecting) {

                entry.target.classList.add('is-visible');

                observer.unobserve(entry.target);

            }

        });

    }, {

        threshold: 0.1,

        rootMargin: '0px 0px -50px 0px'

    });



    revealEls.forEach((el) => observer.observe(el));

});

</script>



@endsection