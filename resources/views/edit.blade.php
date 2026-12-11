@extends('layout')

@section('title', 'Edit tugas')
@section('page_class', 'page-narrow')
@section('content')
    <div class="page-heading">
        <h1>Edit tugas</h1>
    </div>
    <div class="panel">
        <form method="POST" action="{{ route('tasks.update', $task->id) }}">
            @csrf
            @method('PUT')
            @include('task-fields')
            <div class="mb-4">
                <label class="form-label" for="status">Status</label>
                <select class="form-control @error('status') is-invalid @enderror" id="status" name="status"
                        required @error('status') aria-invalid="true" aria-describedby="status-error" @enderror>
                    <option value="pending" @selected(old('status', $task->status) === 'pending')>pending</option>
                    <option value="completed" @selected(old('status', $task->status) === 'completed')>completed</option>
                </select>
                @error('status') <div class="invalid-feedback" id="status-error">{{ $message }}</div> @enderror
            </div>
            <div class="d-flex flex-wrap gap-2">
                <button class="action action-primary" type="submit">Simpan perubahan</button>
                <a class="action action-outline" href="{{ route('tasks.index') }}">Batal</a>
            </div>
        </form>
    </div>
@endsection
