@extends('layouts.app')
@section('title', 'スタッフ管理')
@section('nav_employees', 'active')

@section('content')
<div class="page-header d-flex align-items-center justify-content-between">
  <h2><i class="bi bi-people me-2 text-primary"></i>スタッフ管理</h2>
  <div class="d-flex gap-2">
    <button class="btn btn-sm btn-outline-secondary" onclick="document.getElementById('csvPanel').classList.toggle('d-none')">
      <i class="bi bi-upload me-1"></i>一括登録
    </button>
    <a href="{{ route('management.employees.create') }}" class="btn btn-sm btn-primary">
      <i class="bi bi-plus me-1"></i>新規登録
    </a>
  </div>
</div>

<div id="csvPanel" class="card mb-3 d-none">
  <div class="card-header">一括登録（CSV / Excelから貼り付け）</div>
  <div class="card-body">
    <form method="POST" action="{{ route('management.employees.import') }}">
      @csrf
      <p class="small text-muted mb-2">スタッフ番号,氏名 の形式で1行ずつ貼り付けてください（タブ区切りも対応）</p>
      <textarea name="csv_text" class="form-control form-control-sm mb-2" rows="6" placeholder="001&#9;山田 太郎&#10;002&#9;鈴木 花子"></textarea>
      <button type="submit" class="btn btn-sm btn-primary">インポート</button>
    </form>
  </div>
</div>

<div class="card mb-3">
  <div class="card-body py-2">
    <form method="GET" class="d-flex flex-wrap gap-2">
      <input type="text" name="search" class="form-control form-control-sm" style="width:180px;" placeholder="氏名・スタッフ番号" value="{{ request('search') }}">
      <select name="workplace_id" class="form-select form-select-sm" style="width:160px;">
        <option value="">全ての所属</option>
        @foreach($workplaces as $wp)
          <option value="{{ $wp->id }}" @selected(request('workplace_id') == $wp->id)>{{ $wp->name }}</option>
        @endforeach
      </select>
      <select name="is_active" class="form-select form-select-sm" style="width:130px;">
        <option value="">全て</option>
        <option value="1" @selected(request('is_active') === '1')>有効</option>
        <option value="0" @selected(request('is_active') === '0')>無効</option>
      </select>
      <button type="submit" class="btn btn-sm btn-outline-primary">絞り込み</button>
      <a href="{{ route('management.employees.index') }}" class="btn btn-sm btn-outline-secondary">リセット</a>
    </form>
  </div>
</div>

<div class="card">
  <div class="table-responsive">
    <table class="table table-hover mb-0">
      <thead>
        <tr>
          <th class="ps-4">スタッフ番号</th>
          <th>氏名</th>
          <th>所属</th>
          <th class="text-center">状態</th>
          <th class="pe-4 text-end">操作</th>
        </tr>
      </thead>
      <tbody>
        @forelse($employees as $emp)
        <tr>
          <td class="ps-4 text-muted small">{{ $emp->employee_number }}</td>
          <td>{{ $emp->name }}</td>
          <td>
            @if($emp->workplace)
              <span class="badge bg-primary bg-opacity-10 text-primary badge-workplace">{{ $emp->workplace->name }}</span>
            @else
              <span class="text-muted small">-</span>
            @endif
          </td>
          <td class="text-center">
            @if($emp->is_active)
              <span class="badge bg-success bg-opacity-10 text-success small">有効</span>
            @else
              <span class="badge bg-secondary bg-opacity-10 text-secondary small">無効</span>
            @endif
          </td>
          <td class="pe-4 text-end">
            <a href="{{ route('management.employees.qr', $emp) }}" class="btn btn-sm btn-outline-secondary me-1"><i class="bi bi-qr-code"></i></a>
            <a href="{{ route('management.employees.edit', $emp) }}" class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-pencil"></i></a>
            <form method="POST" action="{{ route('management.employees.destroy', $emp) }}" class="d-inline" onsubmit="return confirm('削除しますか？')">
              @csrf @method('DELETE')
              <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
            </form>
          </td>
        </tr>
        @empty
        <tr><td colspan="5" class="text-center text-muted py-4">スタッフが登録されていません</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($employees->hasPages())
  <div class="card-footer py-2">{{ $employees->links() }}</div>
  @endif
</div>
@endsection
