@extends('layouts.app')
@section('title', 'ダッシュボード')
@section('nav_dashboard', 'active')

@section('content')
<div class="page-header d-flex align-items-center justify-content-between">
  <h2><i class="bi bi-speedometer2 me-2 text-primary"></i>ダッシュボード</h2>
  <span class="text-muted small">{{ \Carbon\Carbon::parse($today)->isoFormat('YYYY年M月D日（ddd）') }}</span>
</div>

<div class="row g-3 mb-4">
  <div class="col-6 col-lg-3">
    <div class="stat-card">
      <div class="text-muted small mb-1">総スタッフ</div>
      <div class="stat-num">{{ $total }}</div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="stat-card">
      <div class="text-muted small mb-1">出勤中</div>
      <div class="stat-num text-warning">{{ $checkedIn }}</div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="stat-card">
      <div class="text-muted small mb-1">退勤済</div>
      <div class="stat-num text-success">{{ $completed }}</div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="stat-card">
      <div class="text-muted small mb-1">未出勤</div>
      <div class="stat-num text-secondary">{{ $notYet }}</div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-header">本日の打刻履歴（直近20件）</div>
  <div class="table-responsive">
    <table class="table table-hover mb-0">
      <thead>
        <tr>
          <th class="ps-4">氏名</th>
          <th>所属</th>
          <th>出勤</th>
          <th>退勤</th>
          <th class="pe-4 text-center">状態</th>
        </tr>
      </thead>
      <tbody>
        @forelse($recentRecords as $r)
        <tr>
          <td class="ps-4">{{ $r->employee->name }}</td>
          <td class="text-muted small">{{ $r->employee->workplace?->name ?? '-' }}</td>
          <td>{{ $r->check_in ? substr($r->check_in, 0, 5) : '-' }}</td>
          <td>{{ $r->check_out ? substr($r->check_out, 0, 5) : '-' }}</td>
          <td class="pe-4 text-center small fw-semibold">
            @if($r->check_in && $r->check_out)
              <span class="text-success">完了</span>
            @elseif($r->check_in)
              <span class="text-warning">出勤中</span>
            @else
              <span class="text-secondary">未出勤</span>
            @endif
          </td>
        </tr>
        @empty
        <tr><td colspan="5" class="text-center text-muted py-4">本日の打刻記録はありません</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
