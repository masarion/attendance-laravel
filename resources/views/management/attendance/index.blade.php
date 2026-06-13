@extends('layouts.app')
@section('title', '勤怠一覧')
@section('nav_attendance', 'active')

@section('content')
<div class="page-header d-flex align-items-center justify-content-between">
  <h2><i class="bi bi-calendar3 me-2 text-primary"></i>勤怠一覧</h2>
  <a href="{{ route('management.attendance.export', request()->query()) }}" class="btn btn-sm btn-outline-success">
    <i class="bi bi-file-earmark-excel me-1"></i>Excel出力
  </a>
</div>

<div class="card mb-3">
  <div class="card-body py-2">
    <form method="GET" class="d-flex flex-wrap gap-2 align-items-center">
      <input type="date" name="date_from" class="form-control form-control-sm" style="width:150px;" value="{{ request('date_from') }}">
      <span class="text-muted small">〜</span>
      <input type="date" name="date_to" class="form-control form-control-sm" style="width:150px;" value="{{ request('date_to') }}">
      <select name="workplace_id" class="form-select form-select-sm" style="width:160px;">
        <option value="">全ての所属</option>
        @foreach($workplaces as $wp)
          <option value="{{ $wp->id }}" @selected(request('workplace_id') == $wp->id)>{{ $wp->name }}</option>
        @endforeach
      </select>
      <select name="status" class="form-select form-select-sm" style="width:130px;">
        <option value="">全て</option>
        <option value="completed" @selected(request('status') === 'completed')>完了</option>
        <option value="working"   @selected(request('status') === 'working')>出勤中</option>
        <option value="absent"    @selected(request('status') === 'absent')>未出勤</option>
      </select>
      <button type="submit" class="btn btn-sm btn-outline-primary">絞り込み</button>
      <a href="{{ route('management.attendance.index') }}" class="btn btn-sm btn-outline-secondary">リセット</a>
    </form>
  </div>
</div>

<div class="card">
  <div class="table-responsive">
    <table class="table table-hover mb-0">
      <thead>
        <tr>
          <th class="ps-4">日付</th>
          <th>氏名</th>
          <th>所属</th>
          <th>出勤</th>
          <th>退勤</th>
          <th>勤務時間</th>
          <th class="pe-4 text-center">状態</th>
        </tr>
      </thead>
      <tbody>
        @forelse($records as $r)
        <tr>
          <td class="ps-4 text-muted small">{{ \Carbon\Carbon::parse($r->date)->isoFormat('M/D（ddd）') }}</td>
          <td>{{ $r->employee->name }}</td>
          <td class="text-muted small">{{ $r->employee->workplace?->name ?? '-' }}</td>
          <td>{{ $r->check_in  ? substr($r->check_in,  0, 5) : '-' }}</td>
          <td>{{ $r->check_out ? substr($r->check_out, 0, 5) : '-' }}</td>
          <td class="text-muted small">{{ $r->work_duration }}</td>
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
        <tr><td colspan="7" class="text-center text-muted py-4">該当する記録がありません</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($records->hasPages())
  <div class="card-footer py-2">{{ $records->links() }}</div>
  @endif
</div>
@endsection
