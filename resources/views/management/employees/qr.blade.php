@extends('layouts.app')
@section('title', 'QRコード')
@section('nav_employees', 'active')

@section('content')
<div class="page-header d-flex align-items-center gap-3">
  <a href="{{ route('management.employees.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
  <h2>QRコード — {{ $employee->name }}</h2>
</div>

<div class="card" style="max-width:380px;">
  <div class="card-body p-4 text-center">
    <p class="text-muted small mb-3">このQRコードを読み取ると打刻画面が開きます</p>
    <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={{ urlencode($scanUrl) }}"
         alt="QR" class="mb-3" style="border-radius:8px;border:1px solid #e2e8f0;">
    <div class="mb-3">
      <code class="small bg-light px-2 py-1 rounded d-block" style="word-break:break-all;">{{ $scanUrl }}</code>
    </div>
    <div class="d-flex gap-2 justify-content-center">
      <button class="btn btn-sm btn-outline-secondary"
        onclick="navigator.clipboard.writeText('{{ $scanUrl }}');this.innerHTML='<i class=\'bi bi-check\'></i> コピー済'">
        <i class="bi bi-copy"></i> URLコピー
      </button>
      <button class="btn btn-sm btn-outline-primary" onclick="window.print()">
        <i class="bi bi-printer me-1"></i>印刷
      </button>
    </div>
  </div>
</div>
@endsection
