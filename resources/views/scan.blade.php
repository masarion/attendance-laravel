<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>打刻 - {{ $employee->name }}</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    body { font-family:'Inter',sans-serif; background:linear-gradient(135deg,#1e40af,#2563eb); min-height:100vh; display:flex; align-items:center; justify-content:center; }
    .card { border-radius:20px; box-shadow:0 20px 60px rgba(0,0,0,.25); padding:2rem; width:100%; max-width:360px; border:none; }
    .btn-punch { border-radius:12px; font-size:1.05rem; font-weight:600; padding:.8rem; }
  </style>
</head>
<body>
  <div class="card text-center">
    <div class="mb-3">
      <div style="width:56px;height:56px;background:linear-gradient(135deg,#1e40af,#2563eb);border-radius:16px;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;">
        <i class="bi bi-clock text-white" style="font-size:1.5rem;"></i>
      </div>
      <h1 class="fw-bold mb-0" style="font-size:1.4rem;">{{ $employee->name }}</h1>
      @if($employee->workplace)
        <span class="badge bg-primary bg-opacity-10 text-primary mt-1">{{ $employee->workplace->name }}</span>
      @endif
      <p class="text-muted small mt-2 mb-0">{{ now()->isoFormat('YYYY年M月D日（ddd）') }}</p>
      <p class="fw-semibold mt-0" id="clock"></p>
    </div>

    @if(session('message'))
      <div class="alert alert-success py-2 small mb-3">{{ session('message') }}</div>
    @endif

    <div class="mb-4 text-start bg-light rounded-3 p-3">
      <div class="d-flex justify-content-between small mb-1">
        <span class="text-muted">出勤</span>
        <span class="fw-semibold">{{ $record->check_in ? substr($record->check_in, 0, 5) : '--:--' }}</span>
      </div>
      <div class="d-flex justify-content-between small">
        <span class="text-muted">退勤</span>
        <span class="fw-semibold">{{ $record->check_out ? substr($record->check_out, 0, 5) : '--:--' }}</span>
      </div>
    </div>

    @if($record->check_in && $record->check_out)
      <div class="text-success fw-semibold"><i class="bi bi-check-circle me-1"></i>本日の打刻は完了しています</div>
    @else
      <form method="POST" action="{{ route('scan.store', $employee->qr_token) }}">
        @csrf
        @if(!$record->check_in)
          <button class="btn btn-primary btn-punch w-100"><i class="bi bi-box-arrow-in-right me-2"></i>出勤打刻</button>
        @else
          <button class="btn btn-warning btn-punch w-100 text-white"><i class="bi bi-box-arrow-right me-2"></i>退勤打刻</button>
        @endif
      </form>
    @endif
  </div>
  <script>
    function tick() {
      const now = new Date();
      document.getElementById('clock').textContent =
        String(now.getHours()).padStart(2,'0') + ':' +
        String(now.getMinutes()).padStart(2,'0') + ':' +
        String(now.getSeconds()).padStart(2,'0');
    }
    tick(); setInterval(tick, 1000);
  </script>
</body>
</html>
