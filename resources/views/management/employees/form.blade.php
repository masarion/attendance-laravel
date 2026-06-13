@extends('layouts.app')
@section('title', isset($employee) ? 'スタッフ編集' : 'スタッフ登録')
@section('nav_employees', 'active')

@section('content')
<div class="page-header d-flex align-items-center gap-3">
  <a href="{{ route('management.employees.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
  <h2>{{ isset($employee) ? 'スタッフ編集' : 'スタッフ登録' }}</h2>
</div>

<div class="card" style="max-width:520px;">
  <div class="card-body p-4">
    <form method="POST" action="{{ isset($employee) ? route('management.employees.update', $employee) : route('management.employees.store') }}">
      @csrf
      @isset($employee) @method('PUT') @endisset

      <div class="mb-3">
        <label class="form-label fw-semibold small">氏名 <span class="text-danger">*</span></label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
          value="{{ old('name', $employee->name ?? '') }}" required>
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      <div class="mb-3">
        <label class="form-label fw-semibold small">スタッフ番号 <span class="text-danger">*</span></label>
        <input type="text" name="employee_number" class="form-control @error('employee_number') is-invalid @enderror"
          value="{{ old('employee_number', $employee->employee_number ?? '') }}" required>
        @error('employee_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      <div class="mb-3">
        <label class="form-label fw-semibold small">所属場所</label>
        <select name="workplace_id" class="form-select">
          <option value="">未設定</option>
          @foreach($workplaces as $wp)
            <option value="{{ $wp->id }}" @selected(old('workplace_id', $employee->workplace_id ?? '') == $wp->id)>{{ $wp->name }}</option>
          @endforeach
        </select>
      </div>

      <div class="mb-4">
        <div class="form-check form-switch">
          <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive"
            @checked(old('is_active', $employee->is_active ?? true))>
          <label class="form-check-label small" for="isActive">有効</label>
        </div>
      </div>

      <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i>保存する</button>
        <a href="{{ route('management.employees.index') }}" class="btn btn-outline-secondary">キャンセル</a>
      </div>
    </form>
  </div>
</div>
@endsection
