@php($reraProjectUrl = 'https://uttarakhandrera.uk.gov.in/viewProjectDetailPage?nzXq%2B3U4JpgDH2Hfj%2FEtsg%3D%3D')

<div class="kv-footer__rera-info">
  <p>
    <strong>RERA No.:</strong>
    <a class="kv-footer__rera-no" href="{{ $reraProjectUrl }}" target="_blank" rel="noopener noreferrer">
      UKREP10260000768
    </a>
  </p>
  <a class="kv-footer__rera-portal" href="{{ $reraProjectUrl }}" target="_blank" rel="noopener noreferrer">
    uttarakhandrera.uk.gov.in
  </a>
  <h4>Collection Account Details</h4>
  <p><strong>Name:</strong> Parvatiputra Industries Pvt. Ltd.<br>Project Collection Account</p>
</div>

<a class="kv-footer__rera-qr" href="{{ $reraProjectUrl }}" target="_blank" rel="noopener noreferrer">
  <img src="{{ asset('assets/img/rera-qr.png') }}"
       alt=""
       width="96" height="96" loading="{{ $qrLoading ?? 'lazy' }}">
  <span class="kv-visually-hidden">Open the Uttarakhand RERA project record</span>
</a>

<dl class="kv-footer__rera-account">
  <div><dt>Project Collection Account No.:</dt> <dd>242602003112022</dd></div>
  <div><dt>Bank Name:</dt> <dd>Indian Overseas Bank</dd></div>
  <div><dt>IFSC Code:</dt> <dd>IOBA0002426</dd></div>
  <div><dt>Branch:</dt> <dd>Jaipur Branch</dd></div>
</dl>
