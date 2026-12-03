@extends('layouts.public')

@section('title', 'Terms & Conditions | The Koru Ville')
@section('description', 'Terms and conditions for The Koru Ville website, covering property information, project imagery, bookings and consent to contact.')

@push('page-styles')
<link rel="stylesheet" href="{{ asset('assets/css/legal.css') }}">
@endpush

@section('content')
@php
  $sections = [
    'informational-purpose' => 'Informational Purpose Only',
    'artistic-impressions' => 'Artistic Impressions & Imagery',
    'regulatory-framework' => 'Regulatory & Contractual Framework',
    'limitation-of-liability' => 'Limitation of Liability',
    'communication-consent' => 'Communication Consent (DND Override)',
  ];
@endphp

<x-legal-page
  title="Terms & Conditions"
  date="June 2026"
  datetime="2026-06"
  publisher="The Koru Ville"
  :sections="$sections"
  :related-url="url('/privacy-policy')"
  related-title="Privacy Policy"
>
  <p>Thank you for visiting <a href="{{ url('/') }}">thekoruville.com</a>. Please read the following legal frameworks, disclaimers, and terms carefully before using or interacting with our digital platform.</p>

  <h2 id="informational-purpose" tabindex="-1">{{ $sections['informational-purpose'] }}</h2>
  <p>The content including brochures, floor plans, layouts, pricing, and marketing collateral displayed on this website are solely for informational purposes and do not constitute an offer or solicitation of sales. Any disclosure, copying, distribution, or reliance on this material without explicit written approval is strictly prohibited.</p>

  <h2 id="artistic-impressions" tabindex="-1">{{ $sections['artistic-impressions'] }}</h2>
  <p>All visuals, 3D renderings, walkthrough videos, and illustrations are artistic impressions or schematic representations meant only for reference and may not reflect the precise architectural metrics of the actual product. Furniture, interior decor, fittings, and landscape accessories shown are mockups and are not included with the standard asset unit.</p>

  <h2 id="regulatory-framework" tabindex="-1">{{ $sections['regulatory-framework'] }}</h2>
  <p>This material does not constitute any component of a formal contractual agreement. All property details, development timelines, and bookings are subject to final contracts and are dynamically governed by the mandates of the Real Estate (Regulation and Development) Act, 2016 (RERA).</p>

  <h2 id="limitation-of-liability" tabindex="-1">{{ $sections['limitation-of-liability'] }}</h2>
  <p>Nothing on this website should be construed as advertising or an active offer for sale. The company, its directors, developers, and field representatives shall not be held liable for any direct or consequential transactional action taken by users based completely on the information compiled here.</p>
  <div class="kv-legal-note">Users are strongly advised not to rely on any pricing or layout calculations until official infrastructure updates and physical property audits are formally completed.</div>

  <h2 id="communication-consent" tabindex="-1">{{ $sections['communication-consent'] }}</h2>
  <div class="kv-legal-card">
    <b>Consent to Contact</b>
    <p>By submitting your personal details through our inquiry forms or email links, you provide express consent to being contacted by our sales and customer care teams via Call, SMS, Email, or WhatsApp, even if your contact number is registered under national DND (Do Not Disturb) or NDNC registries.</p>
  </div>
</x-legal-page>
@endsection
