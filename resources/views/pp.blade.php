@extends('layouts.public')

@section('title', 'Privacy Policy | The Koru Ville')
@section('description', 'How Sumiram Sai Realtors collects, uses and protects personal information shared through The Koru Ville website and enquiry forms.')

@push('page-styles')
<link rel="stylesheet" href="{{ asset('assets/css/legal.css') }}">
@endpush

@section('content')
@php
  $sections = [
    'information-we-collect' => 'Information We Collect',
    'how-we-use-information' => 'How We Use Your Information',
    'information-sharing' => 'Information Sharing and Disclosure',
    'data-security' => 'Data Security',
    'cookies' => 'Cookies and Tracking Technologies',
    'your-rights' => 'Your Rights and Choices',
    'third-party-links' => 'Third-Party Links',
    'policy-updates' => 'Updates to This Privacy Policy',
    'contact' => 'Contact Us',
  ];
@endphp

<x-legal-page
  title="Privacy Policy"
  date="23 March 2025"
  datetime="2025-03-23"
  publisher="Sumiram Sai Realtors"
  :sections="$sections"
  :related-url="url('/terms-and-conditions')"
  related-title="Terms & Conditions"
>
  <p>Sumiram Sai Realtors ("we," "our," or "us") is committed to protecting the privacy and security of our clients and website visitors. This Privacy Policy outlines how we collect, use, disclose, and safeguard your personal information when you visit our website or engage with our services.</p>

  <h2 id="information-we-collect" tabindex="-1">{{ $sections['information-we-collect'] }}</h2>
  <p>We may collect the following types of information:</p>
  <ul>
    <li><strong>Personal Information:</strong> Name, contact details (email, phone number, address), and other identifiers.</li>
    <li><strong>Property Preferences:</strong> Details related to your property requirements and interests.</li>
    <li><strong>Transaction Information:</strong> Records of inquiries, purchases, and communications.</li>
    <li><strong>Technical Information:</strong> IP address, browser type, device information, and cookies.</li>
    <li><strong>Other Voluntarily Provided Information:</strong> Feedback, reviews, or other details provided by you.</li>
  </ul>

  <h2 id="how-we-use-information" tabindex="-1">{{ $sections['how-we-use-information'] }}</h2>
  <p>We use the information collected for the following purposes:</p>
  <ul>
    <li>To provide, improve, and personalize our real estate services.</li>
    <li>To respond to inquiries and offer relevant property listings.</li>
    <li>To process transactions and send updates regarding properties.</li>
    <li>To enhance user experience through website analytics and improvements.</li>
    <li>To comply with legal obligations and protect against fraud.</li>
  </ul>

  <h2 id="information-sharing" tabindex="-1">{{ $sections['information-sharing'] }}</h2>
  <p>We do not sell, rent, or trade your personal information. However, we may share information in the following cases:</p>
  <ul>
    <li>With authorized partners, agents, or service providers assisting in real estate transactions.</li>
    <li>To comply with legal obligations, enforce policies, or protect rights and safety.</li>
    <li>In case of business transfers, such as mergers or acquisitions.</li>
  </ul>

  <h2 id="data-security" tabindex="-1">{{ $sections['data-security'] }}</h2>
  <p>We implement industry-standard security measures to protect your personal information from unauthorized access, alteration, or disclosure. However, no online data transmission is completely secure, and we cannot guarantee absolute security.</p>

  <h2 id="cookies" tabindex="-1">{{ $sections['cookies'] }}</h2>
  <p>Our website may use cookies and similar tracking technologies to enhance user experience, analyze website performance, and deliver targeted advertisements. You can modify your browser settings to control or disable cookies.</p>

  <h2 id="your-rights" tabindex="-1">{{ $sections['your-rights'] }}</h2>
  <p>You have the right to access, update, or delete your personal information, opt-out of receiving marketing communications, or restrict data processing under specific contexts. For any privacy-related requests, you can contact us directly via email at <a href="mailto:media@sumiramsairealtors.com">media@sumiramsairealtors.com</a>.</p>

  <h2 id="third-party-links" tabindex="-1">{{ $sections['third-party-links'] }}</h2>
  <p>Our website may contain links to third-party sites. We are not responsible for their privacy policies or content, and we encourage you to review their policies before engaging.</p>

  <h2 id="policy-updates" tabindex="-1">{{ $sections['policy-updates'] }}</h2>
  <p>We may update this Privacy Policy from time to time. Any changes will be posted on this page with the updated date. We encourage you to review this policy periodically.</p>

  <h2 id="contact" tabindex="-1">{{ $sections['contact'] }}</h2>
  <p>For any questions or concerns regarding this Privacy Policy, please contact us:</p>
  <dl class="kv-legal-card">
    <div><dt>Address</dt><dd>G 192, G Block, Sector 63, Noida, Uttar Pradesh 201301</dd></div>
    <div><dt>Email</dt><dd><a href="mailto:media@sumiramsairealtors.com">media@sumiramsairealtors.com</a></dd></div>
    <div><dt>Phone</dt><dd><a href="tel:+918377000300">+91 8377 000300</a></dd></div>
  </dl>

  <p>By using our website and services, you consent to the terms outlined in this Privacy Policy.</p>
</x-legal-page>
@endsection
