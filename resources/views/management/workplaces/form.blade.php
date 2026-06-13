@extends('layouts.app')
@section('title', isset($workplace) ? '所属場所を編集' : '所属場所を登録')
@section('nav_workplaces', 'active')

@section('content')
<div class="page-header d-flex align-items-center gap-3">
  <a href="{{ route('management.workplaces.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
  <h2>{{ isset($workplace) ? '所属場所を編集' : '所属場所を登録' }}</h2>
</div>

<div class="card" style="max-width:400px;">
  <div class="card-body p-4">
    <form method="POST" action="{{ isset($workplace) ? route('management.workplaces.update', $workplace) : route('management.workplaces.store') }}">
      @csrf
      @isset($workplace) @method('PUT') @endisset

      <div class="mb-3">
        <label class="form-label fw-semibold small">所属場所名 <span class="text-danger">*</span></label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
          value="{{ old('name', $workplace->name ?? '') }}" required>
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      <div class="mb-4">
        <label class="form-label fw-semibold small">表示順</label>
        <input type="number" name="order" class="form-control" min="0"
          value="{{ old('order', $workplace->order ?? 0) }}">
      </div>

      <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i>保存する</button>
        <a href="{{ route('management.workplaces.index') }}" class="btn btn-outline-secondary">キャンセル</a>
      </div>
    </form>
  </div>
</div>
@endsection
