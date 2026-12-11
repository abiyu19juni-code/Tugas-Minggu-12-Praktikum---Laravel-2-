@extends('layout')

@section('title', 'Daftar tugas')
@section('content')
    <div class="page-heading">
        <h1>Daftar tugas</h1>
        <p>{{ $tasks->count() }} tugas <span aria-hidden="true">·</span> {{ $tasks->where('status', 'completed')->count() }} selesai</p>
    </div>

    <div class="row g-4 align-items-start">
        <section class="col-12 lg:col-4" aria-labelledby="add-title">
            <div class="panel">
                <h2 id="add-title">Tambah tugas</h2>
                <form method="POST" action="{{ route('tasks.store') }}">
                    @csrf
                    @include('task-fields')
                    <button class="action action-primary" type="submit">Tambah tugas</button>
                </form>
            </div>
        </section>

        <section class="col-12 lg:col-8" aria-labelledby="list-title">
            <div class="panel task-panel">
                <h2 id="list-title">Tugas saya</h2>
                @if ($tasks->isEmpty())
                    <div class="empty-state">
                        <p class="empty-title">Belum ada tugas</p>
                        <p>Isi formulir untuk menambahkan tugas pertama.</p>
                    </div>
                @else
                    <ul class="task-list list-unstyled mb-0">
                        @foreach ($tasks as $task)
                            <li class="task-row">
                                <div class="task-content">
                                    <h3>{{ $task->name }}</h3>
                                    <p>{{ $task->description }}</p>
                                </div>
                                <span class="task-status status-{{ $task->status }}">{{ $task->status }}</span>
                                <div class="task-actions d-flex gap-2">
                                    <a class="action action-outline" href="{{ route('tasks.edit', $task->id) }}"
                                       aria-label="Edit {{ $task->name }}">Edit</a>
                                    <form method="POST" action="{{ route('tasks.delete', $task->id) }}" data-confirm-delete>
                                        @csrf
                                        @method('DELETE')
                                        <button class="action action-danger" type="submit" aria-label="Hapus {{ $task->name }}">Hapus</button>
                                    </form>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </section>
    </div>
@endsection
