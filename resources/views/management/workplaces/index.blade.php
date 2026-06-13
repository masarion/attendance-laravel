@extends('layouts.app')
@section('title', '所属場所')
@section('nav_workplaces', 'active')

@section('content')
<div class="page-header d-flex align-items-center justify-content-between">
  <h2><i class="bi bi-building me-2 text-primary"></i>所属場所</h2>
  <a href="{{ route('management.workplaces.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus me-1"></i>新規登録</a>
</div>

<div class="card">
  <div class="table-responsive">
    <table class="table table-hover mb-0">
      <thead>
        <tr>
          <th class="ps-4">所属場所名</th>
          <th class="text-center">表示順</th>
          <th class="text-center">スタッフ数</th>
          <th class="pe-4 text-end">操作</th>
        </tr>
      </thead>
      <tbody>
        @forelse($workplaces as $wp)
        <tr>
          <td class="ps-4">{{ $wp->name }}</td>
          <td class="text-center text-muted small">{{ $wp->order }}</td>
          <td class="text-center">{{ $wp->employees_count }}</td>
          <td class="pe-4 text-end">
            <a href="{{ route('management.workplaces.edit', $wp) }}" class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-pencil"></i></a>
            <form method="POST" action="{{ route('management.workplaces.destroy', $wp) }}" class="d-inline" onsubmit="return confirm('削除しますか？')">
              @csrf @method('DELETE')
              <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
            </form>
          </td>
        </tr>
        @empty
        <tr><td colspan="4" class="text-center text-muted py-4">所属場所が登録されていません</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
