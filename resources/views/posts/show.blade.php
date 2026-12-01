@extends('layouts.public')

@section('title', $post->meta_title ?? $post->title)
@section('description', $post->meta_description ?? Str::limit(strip_tags($post->content), 160))

{{--
    IMPORTANT: layouts/public.blade.php has NO @stack('meta') / @stack('styles')
    anywhere — it only exposes a single @yield('head') slot in <head>, plus
    its own separate $pageSchema mechanism. @push('meta')/@push('styles')
    were rendering into stacks nothing ever outputs, so none of this content
    (OG tags, twitter card, schema) was ever reaching the page.

    Fixed to use @section('head') instead, which the layout actually reads.
    Description and canonical are intentionally NOT repeated here — the
    layout already prints those itself via @yield('description') /
    its own <link rel="canonical">, so adding them again here would create
    duplicate tags.
--}}
@section('head')
    {{-- Open Graph / Twitter --}}
    <meta property="og:type" content="article">
    <meta property="og:title" content="{{ $post->meta_title ?? $post->title }}">
    <meta property="og:description" content="{{ $post->meta_description ?? Str::limit(strip_tags($post->content), 160) }}">
    <meta property="og:url" content="{{ $post->canonical_url ?? url()->current() }}">
    @if($post->image)
        <meta property="og:image" content="{{ asset('storage/' . $post->image) }}">
    @endif
    <meta name="twitter:card" content="summary_large_image">
    <style>/* =========================================================
   THE KORU VILLE - BLOG / POST PAGE
   Responsive editor-content styling
   Font: Fraunces
   ========================================================= */

:root {
    --pd-font: 'Fraunces', serif;
    --pd-text: #2d342f;
    --pd-heading: #163c32;
    --pd-muted: #737a75;
    --pd-border: #e5e9e5;
    --pd-bg: #f7f8f5;
    --pd-white: #ffffff;
    --pd-accent: #0c4137;
}


/* =========================================================
   GLOBAL
   ========================================================= */

.pd-hero,
.pd-body-section,
.pd-sidebar,
.pd-article,
.pd-article-content,
.pd-form-card,
.pd-recent-card,
.pd-prevnext {
    font-family: var(--pd-font);
}

.pd-container {
    width: min(1180px, calc(100% - 40px));
    margin-inline: auto;
}


/* =========================================================
   HERO
   ========================================================= */

.pd-hero {
    padding: 110px 0 70px;
    background: var(--pd-bg);
}

.pd-eyebrow,
.eyebrow {
    display: inline-block;
    margin-bottom: 12px;
    font-size: 14px;
    font-weight: 600;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: var(--pd-accent);
}

.pd-h1 {
    max-width: 950px;
    margin: 0;
    font-family: var(--pd-font);
    font-size: clamp(38px, 5vw, 68px);
    /*line-height: 1.08;*/
    font-weight: 600;
    letter-spacing: -0.025em;
    color: var(--pd-heading);
    overflow-wrap: anywhere;
}

.pd-meta-row {
    margin: 18px 0 0;
    font-size: 16px;
    line-height: 1.6;
    color: var(--pd-muted);
}


/* =========================================================
   MAIN LAYOUT
   ========================================================= */

.pd-body-section {
    padding: 70px 0 100px;
}

.pd-layout-grid {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 330px;
    gap: 55px;
    align-items: start;
}

.pd-main {
    min-width: 0;
}


/* =========================================================
   ARTICLE
   ========================================================= */

.pd-article {
    min-width: 0;
    width: 100%;
}

.pd-article-image {
    display: block;
    width: 100%;
    max-width: 100%;
    height: auto;
    max-height: 650px;
    object-fit: cover;
    margin: 0 0 45px;
    border-radius: 4px;
}


/* =========================================================
   EDITOR CONTENT
   IMPORTANT:
   Everything inside this wrapper is DB/editor content.
   ========================================================= */

.pd-article-content {
    width: 100%;
    max-width: 100%;
    min-width: 0;

    font-family: var(--pd-font);
    font-size: 18px;
    line-height: 1.85;
    font-weight: 400;
    color: var(--pd-text);

    overflow-wrap: break-word;
    word-wrap: break-word;
}

/* Prevent editor inline styles from creating overflow */
.pd-article-content * {
    max-width: 100%;
    box-sizing: border-box;
}

/* Long words / URLs */
.pd-article-content a,
.pd-article-content span,
.pd-article-content p,
.pd-article-content li {
    overflow-wrap: anywhere;
    word-break: normal;
}


/* =========================================================
   PARAGRAPHS
   ========================================================= */

.pd-article-content p {
    margin: 0 0 22px;
    font-size: 18px;
    line-height: 1.85;
    font-weight: 400;
}

/*
   Editor frequently adds:
   style="text-align: justify;"
   We allow it, but make the spacing responsive.
*/

.pd-article-content p:last-child {
    margin-bottom: 0;
}


/* =========================================================
   HEADINGS
   ========================================================= */

.pd-article-content h1,
.pd-article-content h2,
.pd-article-content h3,
.pd-article-content h4,
.pd-article-content h5,
.pd-article-content h6 {
    max-width: 100%;

    margin-top: 48px;
    margin-bottom: 18px;

    font-family: var(--pd-font);
    font-weight: 600;
    line-height: 1.2;
    letter-spacing: -0.015em;

    color: var(--pd-heading);

    overflow-wrap: anywhere;
}

.pd-article-content h1 {
    font-size: clamp(34px, 4vw, 48px);
}

.pd-article-content h2 {
    font-size: clamp(28px, 3vw, 38px);
}

.pd-article-content h3 {
    font-size: clamp(23px, 2.5vw, 30px);
}

.pd-article-content h4 {
    font-size: 25px;
}

.pd-article-content h5 {
    font-size: 21px;
}

.pd-article-content h6 {
    font-size: 18px;
}

.pd-article-content h1:first-child,
.pd-article-content h2:first-child,
.pd-article-content h3:first-child {
    margin-top: 0;
}


/* =========================================================
   LINKS
   ========================================================= */

.pd-article-content a {
    color: var(--pd-accent);
    font-weight: 600;
    text-decoration: underline;
    text-decoration-thickness: 1px;
    text-underline-offset: 3px;
    transition: opacity 0.2s ease;
}

.pd-article-content a:hover {
    opacity: 0.7;
}


/* =========================================================
   STRONG / EMPHASIS
   ========================================================= */

.pd-article-content strong,
.pd-article-content b {
    font-weight: 600;
}

.pd-article-content em,
.pd-article-content i {
    font-style: italic;
}


/* =========================================================
   LISTS
   Editor generated UL / OL
   ========================================================= */

.pd-article-content ul,
.pd-article-content ol {
    width: 100%;
    max-width: 100%;

    /*margin: 20px 0 28px;*/
    /*padding-left: 28px;*/

    /*line-height: 1.75;*/
}

.pd-article-content ul {
    list-style-type: disc;
}

.pd-article-content ol {
    list-style-type: decimal;
}

.pd-article-content li {
    /*margin: 8px 0;*/
    padding-left: 5px;
    font-size: 18px;
    /*line-height: 1.75;*/
}

.pd-article-content ul ul,
.pd-article-content ol ol,
.pd-article-content ul ol,
.pd-article-content ol ul {
    margin-top: 8px;
    margin-bottom: 8px;
}


/* =========================================================
   BLOCKQUOTE
   ========================================================= */

.pd-article-content blockquote {
    width: 100%;
    max-width: 100%;

    margin: 35px 0;
    padding: 25px 30px;

    border-left: 4px solid var(--pd-accent);
    background: var(--pd-bg);

    font-size: 21px;
    line-height: 1.65;
    font-style: italic;
    color: var(--pd-heading);

    overflow-wrap: anywhere;
}


/* =========================================================
   IMAGES FROM EDITOR
   ========================================================= */

.pd-article-content img {
    display: block;

    width: auto;
    max-width: 100%;
    height: auto;

    margin: 30px auto;

    object-fit: contain;
}

/*
   If editor inserts an image with fixed width/height,
   don't allow it to break mobile layout.
*/

.pd-article-content img[width],
.pd-article-content img[height] {
    max-width: 100% !important;
    height: auto !important;
}


/* =========================================================
   IMAGE FIGURE / CAPTION
   ========================================================= */

.pd-article-content figure {
    display: block;
    width: 100%;
    max-width: 100%;
    margin: 35px 0;
}

.pd-article-content figure img {
    margin: 0 auto;
}

.pd-article-content figcaption {
    margin-top: 10px;
    text-align: center;

    font-size: 14px;
    line-height: 1.5;
    color: var(--pd-muted);
}


/* =========================================================
   TABLES
   IMPORTANT FOR EDITOR CONTENT
   ========================================================= */

.pd-article-content table {
    width: 100%;
    max-width: 100%;

    margin: 30px 0;

    border-collapse: collapse;
    border-spacing: 0;

    font-family: var(--pd-font);
    font-size: 16px;

    overflow: hidden;
}

/*
   Tables can become wider than mobile screens.
   Wrap them using this approach.
*/

.pd-article-content table {
    /*display: block;*/
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

.pd-article-content thead,
.pd-article-content tbody {
    width: 100%;
}

.pd-article-content th,
.pd-article-content td {
    padding: 12px 15px !important;

    border: 1px solid var(--pd-border);

    text-align: left;
    vertical-align: top;

    min-width: 120px;

    line-height: 1.5;
    border: 1px solid;
}

.pd-article-content th {
    font-weight: 600;
    background: var(--pd-bg);
    color: var(--pd-heading);
}


/* =========================================================
   HR
   ========================================================= */

.pd-article-content hr {
    margin: 45px 0;
    border: 0;
    border-top: 1px solid var(--pd-border);
}


/* =========================================================
   CODE / PRE
   ========================================================= */

.pd-article-content code {
    padding: 3px 7px;
    border-radius: 3px;
    background: #f1f3f1;

    font-family: monospace;
    font-size: 0.9em;

    overflow-wrap: anywhere;
}

.pd-article-content pre {
    max-width: 100%;
    margin: 30px 0;
    padding: 20px;

    overflow-x: auto;

    background: #f1f3f1;
    border-radius: 4px;

    font-family: monospace;
    font-size: 14px;
    line-height: 1.6;

    white-space: pre;
}


/* =========================================================
   VIDEOS / IFRAMES / EMBEDS
   ========================================================= */

.pd-article-content iframe,
.pd-article-content video,
.pd-article-content embed,
.pd-article-content object {
    display: block;

    width: 100%;
    max-width: 100%;

    margin: 30px 0;

    border: 0;
}

/*
   Prevent fixed editor iframe heights from becoming
   unusable on mobile.
*/

.pd-article-content iframe {
    min-height: 350px;
}


/* =========================================================
   YOUTUBE / VIDEO WRAPPERS
   ========================================================= */

.pd-article-content .video-container,
.pd-article-content .video-wrapper,
.pd-article-content .embed-responsive {
    position: relative;

    width: 100%;
    max-width: 100%;

    margin: 30px 0;

    aspect-ratio: 16 / 9;
}

.pd-article-content .video-container iframe,
.pd-article-content .video-wrapper iframe,
.pd-article-content .embed-responsive iframe {
    position: absolute;
    inset: 0;

    width: 100%;
    height: 100%;

    min-height: 0;
    margin: 0;
}


/* =========================================================
   TEXT ALIGNMENT
   Editor often outputs inline text-align
   ========================================================= */

.pd-article-content [style*="text-align: center"] {
    text-align: center !important;
}

.pd-article-content [style*="text-align:center"] {
    text-align: center !important;
}

.pd-article-content [style*="text-align: left"] {
    text-align: left !important;
}

.pd-article-content [style*="text-align:left"] {
    text-align: left !important;
}

.pd-article-content [style*="text-align: right"] {
    text-align: right !important;
}

.pd-article-content [style*="text-align:right"] {
    text-align: right !important;
}

.pd-article-content [style*="text-align: justify"] {
    text-align: justify !important;
}

.pd-article-content [style*="text-align:justify"] {
    text-align: justify !important;
}


/* =========================================================
   EMPTY PARAGRAPHS FROM EDITOR
   ========================================================= */

.pd-article-content p:empty {
    display: none;
}

.pd-article-content p:has(br:only-child) {
    min-height: 10px;
}


/* =========================================================
   WORDPRESS / TINYMCE / CKEDITOR STYLE CLASSES
   ========================================================= */

.pd-article-content .aligncenter {
    display: block;
    margin-inline: auto;
}

.pd-article-content .alignleft {
    float: left;
    margin: 0 25px 20px 0;
}

.pd-article-content .alignright {
    float: right;
    margin: 0 0 20px 25px;
}


/* Clear editor floats */

.pd-article-content::after {
    content: "";
    display: table;
    clear: both;
}


/* =========================================================
   SIDEBAR
   ========================================================= */

.pd-sidebar {
    width: 100%;
    min-width: 0;
}

.pd-form-card,
.pd-recent-card {
    width: 100%;
    padding: 28px;
    margin-bottom: 25px;

    background: var(--pd-white);
    border: 1px solid var(--pd-border);
}


/* =========================================================
   FORM
   ========================================================= */

.pd-enquiry-form {
    width: 100%;
}

.pd-field {
    margin-bottom: 17px;
}

.pd-field label {
    display: block;
    margin-bottom: 7px;

    font-size: 15px;
    font-weight: 600;
    color: var(--pd-heading);
}

.pd-field input,
.pd-field textarea {
    display: block;

    width: 100%;
    max-width: 100%;

    padding: 12px 13px;

    border: 1px solid var(--pd-border);
    border-radius: 2px;

    background: #fff;

    font-family: var(--pd-font);
    font-size: 16px;
    color: var(--pd-text);

    outline: none;

    transition:
        border-color 0.2s ease,
        box-shadow 0.2s ease;
}

.pd-field textarea {
    min-height: 90px;
    resize: vertical;
}

.pd-field input:focus,
.pd-field textarea:focus {
    border-color: var(--pd-accent);
    box-shadow: 0 0 0 3px rgba(12, 65, 55, 0.08);
}

.pd-form-submit {
    width: 100%;
    min-height: 48px;

    border: 0;
    border-radius: 2px;

    background: var(--pd-accent);
    color: #fff;

    font-family: var(--pd-font);
    font-size: 16px;
    font-weight: 600;

    cursor: pointer;

    transition:
        transform 0.2s ease,
        opacity 0.2s ease;
}

.pd-form-submit:hover {
    opacity: 0.9;
    transform: translateY(-1px);
}

.pd-form-disclaimer {
    margin: 14px 0 0;

    font-size: 12px;
    line-height: 1.5;
    color: var(--pd-muted);
}


/* =========================================================
   RECENT POSTS
   ========================================================= */

.pd-recent-title {
    margin: 0 0 20px;

    font-family: var(--pd-font);
    font-size: 25px;
    font-weight: 600;

    color: var(--pd-heading);
}

.pd-recent-list {
    margin: 0;
    padding: 0;
    list-style: none;
}

.pd-recent-item {
    padding: 13px 0;
    border-bottom: 1px solid var(--pd-border);
}

.pd-recent-item:first-child {
    padding-top: 0;
}

.pd-recent-item:last-child {
    padding-bottom: 0;
    border-bottom: 0;
}

.pd-recent-link {
    display: flex;
    gap: 13px;
    align-items: flex-start;

    text-decoration: none;
}

.pd-recent-thumb {
    flex: 0 0 75px;

    width: 75px;
    height: 60px;

    overflow: hidden;

    background: var(--pd-bg);
}

.pd-recent-thumb img {
    width: 100%;
    height: 100%;

    object-fit: cover;
}

.pd-recent-thumb svg {
    width: 30px;
    height: 30px;

    margin: 15px 22px;

    color: var(--pd-muted);
}

.pd-recent-meta {
    min-width: 0;
}

.pd-recent-post-title {
    display: block;

    font-size: 16px;
    line-height: 1.35;
    font-weight: 600;

    color: var(--pd-heading);

    overflow-wrap: anywhere;
}

.pd-recent-date {
    display: block;

    margin-top: 5px;

    font-size: 12px;
    color: var(--pd-muted);
}


/* =========================================================
   PREVIOUS / NEXT
   ========================================================= */

.pd-prevnext {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;

    margin-top: 60px;
    padding-top: 30px;

    border-top: 1px solid var(--pd-border);
}

.pd-nav-card {
    display: block;

    min-width: 0;
    padding: 22px;

    border: 1px solid var(--pd-border);

    text-decoration: none;

    transition:
        border-color 0.2s ease,
        transform 0.2s ease;
}

.pd-nav-card:hover {
    border-color: var(--pd-accent);
    transform: translateY(-2px);
}

.pd-nav-dir {
    display: flex;
    align-items: center;
    gap: 7px;

    font-size: 13px;
    font-weight: 600;

    color: var(--pd-accent);
}

.pd-nav-dir svg {
    width: 17px;
    height: 17px;
    flex: 0 0 auto;
}

.pd-nav-title {
    display: block;

    margin-top: 10px;

    font-size: 18px;
    line-height: 1.35;
    font-weight: 600;

    color: var(--pd-heading);

    overflow-wrap: anywhere;
}

.pd-nav-next .pd-nav-dir {
    justify-content: flex-end;
}

.pd-nav-next .pd-nav-title {
    text-align: right;
}

.pd-nav-empty {
    visibility: hidden;
}


/* =========================================================
   FORM STATES
   ========================================================= */

.pd-form-progress,
.pd-form-success {
    display: none;
}

.pd-err-msg {
    display: none;

    margin-top: 5px;

    font-size: 12px;
    line-height: 1.4;

    color: #b42318;
}


/* =========================================================
   LARGE TABLET
   ========================================================= */

@media (max-width: 1050px) {

    .pd-layout-grid {
        grid-template-columns: minmax(0, 1fr) 290px;
        gap: 35px;
    }

    .pd-body-section {
        padding-top: 55px;
    }

    .pd-article-content {
        font-size: 17px;
    }

    .pd-article-content p,
    .pd-article-content li {
        font-size: 17px;
    }

}


/* =========================================================
   TABLET
   ========================================================= */

@media (max-width: 850px) {

    .pd-container {
        width: min(100% - 32px, 720px);
    }

    .pd-hero {
        padding: 80px 0 50px;
    }

    .pd-layout-grid {
        grid-template-columns: 1fr;
        gap: 45px;
    }

    .pd-sidebar {
        width: 100%;
    }

    .pd-form-card {
        max-width: 600px;
    }

    .pd-recent-card {
        max-width: 600px;
    }

    .pd-article-image {
        margin-bottom: 35px;
    }

    .pd-article-content h1,
    .pd-article-content h2,
    .pd-article-content h3 {
        margin-top: 40px;
    }

}


/* =========================================================
   MOBILE
   ========================================================= */

@media (max-width: 600px) {

    .pd-container {
        width: calc(100% - 28px);
    }

    .pd-hero {
        padding: 65px 0 40px;
    }

    .pd-h1 {
        font-size: 36px;
        line-height: 1.1;
    }

    .pd-meta-row {
        margin-top: 14px;
        font-size: 14px;
    }

    .pd-body-section {
        padding: 40px 0 65px;
    }

    .pd-layout-grid {
        gap: 35px;
    }

    .pd-article-image {
        width: 100%;
        margin-bottom: 30px;
        border-radius: 3px;
    }


    /* Editor content */

    .pd-article-content {
        font-size: 16px;
        line-height: 1.75;
    }

    .pd-article-content p {
        margin-bottom: 18px;

        font-size: 16px;
        line-height: 1.75;
    }

    .pd-article-content h1 {
        font-size: 30px;
        line-height: 1.15;
    }

    .pd-article-content h2 {
        font-size: 26px;
        line-height: 1.2;
    }

    .pd-article-content h3 {
        font-size: 22px;
        line-height: 1.25;
    }

    .pd-article-content h4 {
        font-size: 20px;
    }

    .pd-article-content h5 {
        font-size: 18px;
    }

    .pd-article-content h6 {
        font-size: 17px;
    }

    .pd-article-content h1,
    .pd-article-content h2,
    .pd-article-content h3,
    .pd-article-content h4,
    .pd-article-content h5,
    .pd-article-content h6 {
        margin-top: 34px;
        margin-bottom: 14px;
    }


    /* Lists */

    .pd-article-content ul,
    .pd-article-content ol {
        /*margin: 18px 0 24px;*/
        /*padding-left: 24px;*/
    }

    .pd-article-content li {
        /*margin: 6px 0;*/

        font-size: 16px;
        /*line-height: 1.7;*/
    }


    /* Images */

    .pd-article-content img {
        width: auto;
        max-width: 100%;
        height: auto;

        margin: 25px auto;
    }


    /* Blockquote */

    .pd-article-content blockquote {
        margin: 25px 0;
        padding: 18px 20px;

        font-size: 18px;
        line-height: 1.6;
    }


    /* Tables */

    .pd-article-content table {
        display: block;
        width: 100%;
        max-width: 100%;

        margin: 25px 0;

        overflow-x: auto;

        font-size: 14px;
    }

    .pd-article-content th,
    .pd-article-content td {
        padding: 9px 10px;
        min-width: 110px;
    }


    /* iframe */

    .pd-article-content iframe {
        width: 100% !important;
        max-width: 100% !important;
        min-height: 220px !important;
        height: auto !important;
    }

    .pd-article-content .video-container,
    .pd-article-content .video-wrapper,
    .pd-article-content .embed-responsive {
        aspect-ratio: 16 / 9;
    }


    /* Floated editor images */

    .pd-article-content .alignleft,
    .pd-article-content .alignright {
        float: none;

        display: block;

        margin: 25px auto;

        width: auto;
        max-width: 100%;
    }


    /* Sidebar */

    .pd-form-card,
    .pd-recent-card {
        padding: 22px 18px;
    }


    /* Previous / next */

    .pd-prevnext {
        grid-template-columns: 1fr;
        gap: 12px;

        margin-top: 45px;
    }

    .pd-nav-card {
        padding: 18px;
    }

    .pd-nav-next .pd-nav-dir {
        justify-content: flex-start;
    }

    .pd-nav-next .pd-nav-title {
        text-align: left;
    }

    .pd-nav-empty {
        display: none;
    }

}


/* =========================================================
   SMALL MOBILE
   ========================================================= */

@media (max-width: 380px) {

    .pd-container {
        width: calc(100% - 22px);
    }

    .pd-h1 {
        font-size: 32px;
    }

    .pd-article-content {
        font-size: 15.5px;
    }

    .pd-article-content p,
    .pd-article-content li {
        font-size: 15.5px;
    }

    .pd-article-content h2 {
        font-size: 24px;
    }

    .pd-article-content h3 {
        font-size: 21px;
    }

}


/* =========================================================
   ACCESSIBILITY
   ========================================================= */

.pd-article-content a:focus-visible,
.pd-form-submit:focus-visible,
.pd-nav-card:focus-visible {
    outline: 2px solid var(--pd-accent);
    outline-offset: 3px;
}


/* =========================================================
   REDUCED MOTION
   ========================================================= */

@media (prefers-reduced-motion: reduce) {

    .pd-form-submit,
    .pd-nav-card,
    .pd-article-content a {
        transition: none;
    }

}
 /* =========================================================
    BLOG CONTENT - GAP / SPACING CONTROL
    Add this AFTER the existing blog CSS
    ========================================================= */

/* Remove default spacing caused by editor elements */
.pd-article-content {
    margin: 0;
    padding: 0;
}

/* ---------------------------------------------------------
   PARAGRAPHS
   --------------------------------------------------------- */

.pd-article-content p {
    margin-top: 0;
    margin-bottom: 14px;
    padding: 0;
}

/* Consecutive paragraphs should stay compact */
.pd-article-content p + p {
    margin-top: 0;
    margin-bottom: 14px;
}

/* Last paragraph should not create unnecessary bottom gap */
.pd-article-content > p:last-child {
    margin-bottom: 0;
}


/* ---------------------------------------------------------
   HEADINGS
   --------------------------------------------------------- */

.pd-article-content h1,
.pd-article-content h2,
.pd-article-content h3,
.pd-article-content h4,
.pd-article-content h5,
.pd-article-content h6 {
    margin-left: 0;
    margin-right: 0;
    padding: 0;
}

/* Heading after paragraph */
.pd-article-content p + h2,
.pd-article-content p + h3,
.pd-article-content p + h4 {
    margin-top: 32px;
}

/* Heading followed by paragraph */
.pd-article-content h2 + p,
.pd-article-content h3 + p,
.pd-article-content h4 + p {
    margin-top: 0;
}

/* Reduce heading-to-heading gap */
.pd-article-content h2 + h2,
.pd-article-content h2 + h3,
.pd-article-content h3 + h2,
.pd-article-content h3 + h3 {
    margin-top: 24px;
}


/* ---------------------------------------------------------
   EMPTY ELEMENTS FROM CKEDITOR / TINYMCE
   --------------------------------------------------------- */

/* Completely remove empty paragraphs */
.pd-article-content p:empty {
    display: none !important;
}

/* Remove paragraphs containing only spaces */
.pd-article-content p:has(> br:only-child) {
    display: none !important;
}

/* Remove common editor spacer paragraphs */
.pd-article-content p:has(> span:empty) {
    display: none;
}


/* ---------------------------------------------------------
   &nbsp; / BR SPACING
   --------------------------------------------------------- */

/*
   Editors sometimes generate:

   <p>&nbsp;</p>
   <p><br></p>

   which creates large blank areas.
*/

.pd-article-content p:has(> br),
.pd-article-content p:has(> span > br) {
    min-height: 0;
}

/* Don't let BR create huge vertical spaces */
.pd-article-content br {
    line-height: 1;
}


/* ---------------------------------------------------------
   LIST SPACING
   --------------------------------------------------------- */

.pd-article-content ul,
.pd-article-content ol {
    /*margin-top: 8px;*/
    /*margin-bottom: 18px;*/
}

.pd-article-content li {
    /*margin-top: 3px;*/
    /*margin-bottom: 3px;*/
}

/* Paragraph immediately before a list */
.pd-article-content p + ul,
.pd-article-content p + ol {
    /*margin-top: 5px;*/
}

/* List immediately followed by paragraph */
.pd-article-content ul + p,
.pd-article-content ol + p {
    /*margin-top: 10px;*/
}

/* Heading followed by list */
.pd-article-content h2 + ul,
.pd-article-content h2 + ol,
.pd-article-content h3 + ul,
.pd-article-content h3 + ol {
    /*margin-top: 5px;*/
}


/* ---------------------------------------------------------
   NESTED LISTS
   --------------------------------------------------------- */

.pd-article-content ul ul,
.pd-article-content ul ol,
.pd-article-content ol ul,
.pd-article-content ol ol {
    /*margin-top: 3px;*/
    /*margin-bottom: 3px;*/
}


/* ---------------------------------------------------------
   IMAGES
   --------------------------------------------------------- */

.pd-article-content img {
    margin-top: 20px;
    margin-bottom: 20px;
}

/* Image followed by paragraph */
.pd-article-content img + p {
    margin-top: 0;
}

/* Paragraph followed by image */
.pd-article-content p + img {
    margin-top: 20px;
}


/* ---------------------------------------------------------
   FIGURE
   --------------------------------------------------------- */

.pd-article-content figure {
    margin-top: 25px;
    margin-bottom: 25px;
}

.pd-article-content figure + p {
    margin-top: 0;
}


/* ---------------------------------------------------------
   BLOCKQUOTE
   --------------------------------------------------------- */

.pd-article-content blockquote {
    margin-top: 25px;
    margin-bottom: 25px;
}


/* ---------------------------------------------------------
   TABLE
   --------------------------------------------------------- */

.pd-article-content table {
    margin-top: 20px;
    margin-bottom: 25px;
}


/* ---------------------------------------------------------
   HORIZONTAL LINE
   --------------------------------------------------------- */

.pd-article-content hr {
    margin-top: 30px;
    margin-bottom: 30px;
}


/* ---------------------------------------------------------
   VIDEO / IFRAME
   --------------------------------------------------------- */

.pd-article-content iframe,
.pd-article-content video {
    margin-top: 20px;
    margin-bottom: 25px;
}


/* ---------------------------------------------------------
   INLINE EDITOR ELEMENTS
   --------------------------------------------------------- */

.pd-article-content span {
    line-height: inherit;
}

/*
   Some editors insert spans with their own font sizes.
   Keep them from creating strange vertical alignment.
*/
.pd-article-content p span {
    line-height: inherit;
}


/* ---------------------------------------------------------
   FIRST / LAST ELEMENT
   --------------------------------------------------------- */

/* No unnecessary gap at beginning */
.pd-article-content > :first-child {
    margin-top: 0 !important;
}

/* No unnecessary gap at bottom */
.pd-article-content > :last-child {
    margin-bottom: 0 !important;
}


/* =========================================================
   MOBILE - EXTRA GAP REDUCTION
   ========================================================= */

@media (max-width: 600px) {

    .pd-article-content p {
        margin-bottom: 12px;
        line-height: 1.7;
    }

    .pd-article-content h2 {
        margin-top: 27px;
        margin-bottom: 10px;
    }

    .pd-article-content h3 {
        margin-top: 23px;
        margin-bottom: 9px;
    }

    .pd-article-content h4 {
        margin-top: 20px;
        margin-bottom: 8px;
    }

    .pd-article-content ul,
    .pd-article-content ol {
        margin-top: 5px;
        margin-bottom: 15px;
        padding-left: 23px;
    }

    .pd-article-content li {
        /*margin-top: 2px;*/
        /*margin-bottom: 2px;*/
        /*line-height: 1.65;*/
    }

    .pd-article-content img {
        margin-top: 16px;
        margin-bottom: 16px;
    }

    .pd-article-content blockquote {
        margin-top: 20px;
        margin-bottom: 20px;
        padding: 15px 18px;
    }

    .pd-article-content hr {
        margin-top: 22px;
        margin-bottom: 22px;
    }
}
</style>

    {{-- structured data: $post->schema already includes its own
         <script type="application/ld+json">...</script> wrapper from the
         backend, so print it as-is — wrapping it again nests <script>
         inside <script>, which is invalid HTML and breaks the JSON-LD. --}}
    @if($post->schema)
        {!! $post->schema !!}
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
@endsection

@section('content')
<section class="pd-hero">
    <div class="pd-container">

        <span class="eyebrow">Blog</span>
        <h1 class="pd-h1" style="font-fmaily:'Fraunces', serif;">{{ $post->title }}</h1>
        <p class="pd-meta-row">Published on {{ $post->created_at->format('F d, Y') }}</p>
    </div>
</section>

<section class="pd-body-section">
    <div class="pd-container">
        <div class="pd-layout-grid">

            {{-- ===== main article column ===== --}}
            <div class="pd-main">
                <article class="pd-article">
                    @if($post->image)
                        <img src="{{ asset('storage/app/public/' . $post->image) }}" alt="{{ $post->title }}" class="pd-article-image">
                    @endif

                    <!-- Unescaped tag renders TinyMCE/CKEditor HTML cleanly -->
                    <div class="pd-article-content">
                        {!! $post->content !!}
                    </div>
                </article>

                {{-- ===== prev / next navigation ===== --}}
                @if(($prevPost ?? null) || ($nextPost ?? null))
                    <nav class="pd-prevnext" aria-label="Post navigation">
                        @if($prevPost ?? null)
                            <a href="{{ route('posts.show', $prevPost) }}" class="pd-nav-card pd-nav-prev">
                                <span class="pd-nav-dir">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                                    Previous
                                </span>
                                <span class="pd-nav-title">{{ $prevPost->title }}</span>
                            </a>
                        @else
                            <span class="pd-nav-card pd-nav-empty"></span>
                        @endif

                        @if($nextPost ?? null)
                            <a href="{{ route('posts.show', $nextPost) }}" class="pd-nav-card pd-nav-next">
                                <span class="pd-nav-dir">
                                    Next
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                                </span>
                                <span class="pd-nav-title">{{ $nextPost->title }}</span>
                            </a>
                        @else
                            <span class="pd-nav-card pd-nav-empty"></span>
                        @endif
                    </nav>
                @endif
            </div>

            {{-- ===== sidebar: fixed enquiry form + recent posts ===== --}}
            <aside class="pd-sidebar">

                <div class="pd-form-card">
                    <span class="eyebrow">Get In Touch</span>

                    <form id="pdEnquiryForm" class="pd-enquiry-form" novalidate>
                        <div class="pd-field">
                            <label for="pdName">Full Name</label>
                            <input type="text" id="pdName" name="name">
                            <span class="pd-err-msg" id="pdNameErr">Please enter your full name</span>
                        </div>
                        <div class="pd-field">
                            <label for="pdEmail">Email</label>
                            <input type="email" id="pdEmail" name="email">
                            <span class="pd-err-msg" id="pdEmailErr">Please enter a valid email</span>
                        </div>
                        <div class="pd-field">
                            <label for="pdPhone">Phone</label>
                            <input type="tel" id="pdPhone" name="phone">
                            <span class="pd-err-msg" id="pdPhoneErr">Please enter a valid phone number</span>
                        </div>
                        <div class="pd-field">
                            <label for="pdMessage">Message</label>
                            <textarea id="pdMessage" name="message" rows="3" placeholder="Optional"></textarea>
                        </div>
                        <button type="submit" class="pd-form-submit">Send Enquiry</button>
                        <p class="pd-form-disclaimer">By submitting, you agree to be contacted about Sumiram Sai Realtors. No spam, ever.</p>
                    </form>

                    <div class="pd-form-progress" id="pdFormProgress">
                        <svg class="pd-spin" viewBox="0 0 60 60" fill="none">
                            <path stroke="currentColor" stroke-width="1.6" d="M30 52 C30 32 18 27 18 37 C18 45 27 46 27 39 C27 33 21 30 21 30"/>
                        </svg>
                        <div class="pd-progress-status" id="pdProgressStatus">Submitting&hellip;</div>
                        <div class="pd-progress-track"><div class="pd-progress-fill" id="pdProgressFill"></div></div>
                    </div>

                    <div class="pd-form-success" id="pdFormSuccess">
                        <div class="pd-check-circle">
                            <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.4">
                                <path d="M20 6L9 17l-5-5"/>
                            </svg>
                        </div>
                        <h4>Thank You!</h4>
                        <p>We&rsquo;ve received your enquiry and will reach out shortly.</p>
                    </div>
                </div>

                @if(($recentPosts ?? collect())->count())
                    <div class="pd-recent-card">
                        <h3 class="pd-recent-title">Recent Posts</h3>
                        <ul class="pd-recent-list">
                            @foreach($recentPosts as $recent)
                                <li class="pd-recent-item">
                                    <a href="{{ route('posts.show', $recent) }}" class="pd-recent-link">
                                        <span class="pd-recent-thumb">
                                            @if($recent->image)
                                                <img src="{{ asset('storage/app/public/' . $recent->image) }}" alt="{{ $recent->title }}" loading="lazy">
                                            @else
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4"><rect x="3" y="5" width="18" height="14" rx="1"/><circle cx="8.5" cy="10" r="1.6"/><path d="M21 15l-5-5-9 9"/></svg>
                                            @endif
                                        </span>
                                        <span class="pd-recent-meta">
                                            <span class="pd-recent-post-title">{{ $recent->title }}</span>
                                            <span class="pd-recent-date">{{ $recent->created_at->format('M d, Y') }}</span>
                                        </span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

            </aside>

        </div>
    </div>
</section>
@endsection

{{-- No @push('scripts') block for reveal-on-scroll anymore — removed entirely. --}}