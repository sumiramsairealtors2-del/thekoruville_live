@extends('layouts.public')

@section('title', 'Disclaimer | The Koru Ville')
@section('description', 'Website disclaimer for The Koru Ville covering project information, RERA disclosures, imagery, and investment considerations.')

@push('page-styles')
<link rel="stylesheet" href="{{ asset('assets/css/legal.css') }}">
@endpush

@section('content')
@php
  $sections = [
    'no-offer' => 'No Offer or Solicitation',
    'project-details' => 'Project Details Subject to Change',
    'accuracy' => 'Accuracy of Information',
    'rera' => 'RERA Registration and Regulatory Compliance',
    'investment' => 'Investment and Financial Disclaimer',
    'location' => 'Location and Connectivity Disclaimer',
    'amenities-disclaimer' => 'Amenities, Facilities and Construction',
    'external-links' => 'Third-Party Information and External Links',
    'liability' => 'Limitation of Liability',
    'acceptance' => 'Acknowledgment and Acceptance',
  ];
@endphp

<x-legal-page
  title="Disclaimer"
  publisher="The Koru Ville"
  :sections="$sections"
  :related-url="url('/terms-and-conditions')"
  related-title="Terms & Conditions"
>
  <p>The information provided on the official website of The Koru Ville is intended solely for general informational and promotional purposes. It should not be considered an offer, invitation, commitment, or guarantee to sell, purchase, or invest in any property. The website aims to provide visitors with an overview of the project, its proposed features, facilities, location, and associated offerings. All prospective buyers are advised to independently verify relevant information and review the applicable legal documents before making any booking or investment decision.</p>

  <h2 id="no-offer" tabindex="-1">1. {{ $sections['no-offer'] }}</h2>
  <p>Nothing contained on this website shall constitute a legally binding offer, invitation, or commitment to sell or allot any residential plot, villa, or other property. Information displayed on the website is intended to provide a general understanding of The Koru Ville project and does not form the basis of any contractual agreement. Any sale, booking, allotment, or transaction shall be governed by the applicable booking documents, allotment letter, agreement, and other relevant legal documentation.</p>

  <h2 id="project-details" tabindex="-1">2. {{ $sections['project-details'] }}</h2>
  <p>All project-related information, including plot sizes, pricing, availability, layout plans, villa designs (Mayoora, Mriga, and Simha), specifications, amenities, facilities, construction details, and development timelines, may be revised or updated from time to time, subject to applicable approvals and contractual obligations.</p>
  <p>Images, architectural renderings, illustrations, videos, maps, and other visual representations displayed on this website may include artistic impressions or conceptual representations and are intended for illustrative purposes only. Actual site conditions, construction, landscaping, amenities, and final specifications may vary.</p>

  <h2 id="accuracy" tabindex="-1">3. {{ $sections['accuracy'] }}</h2>
  <p>While reasonable efforts are made to ensure that the information published on this website is accurate and up to date, The Koru Ville does not warrant or guarantee the completeness, accuracy, reliability, or suitability of all information presented.</p>
  <p>Certain information may be obtained from third-party sources, including developers, contractors, consultants, government authorities, and other service providers. Visitors are encouraged to independently verify all relevant details, including property ownership, land title, approvals, project specifications, availability, and legal documentation before proceeding with any transaction.</p>

  <h2 id="rera" tabindex="-1">4. {{ $sections['rera'] }}</h2>
  <p>The Koru Ville displays RERA registration number UKREP10260000768 under the Uttarakhand Real Estate Regulatory Authority.</p>
  <p>Visitors and prospective buyers are advised to verify the project's registration details, approved plans, applicable disclosures, and other statutory information through the official Uttarakhand RERA website.</p>
  <p>The information provided on this website is supplementary in nature and should not be treated as a substitute for official RERA records, statutory approvals, or legally required disclosures.</p>
  <p>Official website: <a href="https://ukrera.uk.gov.in/">https://ukrera.uk.gov.in/</a></p>

  <h2 id="investment" tabindex="-1">5. {{ $sections['investment'] }}</h2>
  <p>Any information relating to investment potential, expected property appreciation, rental income, capital growth, tourism opportunities, or future development prospects is provided for general informational purposes only.</p>
  <p>Real estate investments are subject to market conditions, economic factors, regulatory changes, and other uncertainties. No assurance or guarantee is made regarding future property appreciation, resale value, rental demand, occupancy levels, or investment returns.</p>
  <p>Any rental payout, owner stay entitlement, property management service, or revenue-sharing arrangement shall be governed exclusively by the specific terms and conditions documented in the applicable agreement. Prospective buyers are advised to carefully review these arrangements before making a decision.</p>

  <h2 id="location" tabindex="-1">6. {{ $sections['location'] }}</h2>
  <p>Distances, travel times, connectivity information, and references to nearby destinations, including Jim Corbett National Park, Phato Gate, Tumaria Dam, Kashipur, and other surrounding locations, are approximate and provided for general reference.</p>
  <p>Actual travel distances and journey times may vary depending on road conditions, traffic, weather, accessibility, and other circumstances. References to nearby tourism destinations, infrastructure developments, proposed projects, or government initiatives do not imply any guarantee of future development, accessibility, or commercial benefit.</p>

  <h2 id="amenities-disclaimer" tabindex="-1">7. {{ $sections['amenities-disclaimer'] }}</h2>
  <p>All amenities, facilities, infrastructure, landscaping, clubhouse features, recreational areas, and other common facilities mentioned on this website are subject to the project's approved plans, applicable permissions, development progress, and relevant contractual documents.</p>
  <p>Villa construction, specifications, handover timelines, maintenance services, and other project-related commitments shall be governed by the applicable agreements and documented terms. Website descriptions and promotional material should not be considered independent guarantees of delivery.</p>

  <h2 id="external-links" tabindex="-1">8. {{ $sections['external-links'] }}</h2>
  <p>This website may contain information, references, or links to third-party websites, service providers, government portals, and external resources for visitor convenience.</p>
  <p>The Koru Ville does not control or guarantee the accuracy, availability, security, or content of external websites. Visitors accessing third-party links do so at their own discretion and are advised to review the respective website's terms, policies, and information.</p>

  <h2 id="liability" tabindex="-1">9. {{ $sections['liability'] }}</h2>
  <p>To the extent permitted under applicable law, The Koru Ville shall not be responsible for losses or damages arising solely from reliance on general website information, outdated content, third-party information, technical interruptions, or illustrative representations.</p>
  <p>Nothing in this disclaimer shall exclude or restrict any liability, statutory obligation, or consumer right that cannot legally be excluded or restricted under applicable Indian laws.</p>

  <h2 id="acceptance" tabindex="-1">10. {{ $sections['acceptance'] }}</h2>
  <p>By accessing and using this website, visitors acknowledge that they have read and understood the terms of this disclaimer.</p>
  <p>Prospective buyers are encouraged to conduct independent due diligence, seek appropriate professional advice, verify all project-related information, and carefully review the relevant legal documents before making any booking, purchase, or investment decision.</p>
  <p>The Koru Ville reserves the right to update, modify, or revise the information and contents of this website from time to time, subject to applicable laws and regulations.</p>
</x-legal-page>
@endsection
