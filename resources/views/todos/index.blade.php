@extends('layouts.app')

@section('content')
<div class="row">
    {{-- FORM TAMBAH TODO --}}
    <div class="col-md-5">
        <div class="card mb-4">
            <div class="card-header">
                <strong>Tambah To-Do Baru</strong>
            </div>
            <div class="card-body">

                {{-- flash success --}}
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- error validasi --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('todos.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Title *</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Priority *</label>
                        <select name="priority" class="form-select" required>
                            <option value="">-- pilih --</option>
                            <option value="low">Low</option>
                            <option value="medium">Medium</option>
                            <option value="high">High</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Simpan
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- TABEL TODO --}}
    <div class="col-md-7">
        <div class="card">
            <div class="card-header">
                <strong>Daftar To-Do List</strong>
            </div>
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Priority</th>
                            <th>Created At</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse ($todos as $todo)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            {{-- FORM UPDATE --}}
                            <td>
                                <form action="{{ route('todos.update', $todo) }}" method="POST" class="d-flex gap-2">
                                    @csrf
                                    @method('PUT')
                                    <input type="text" name="title" class="form-control form-control-sm"
                                           value="{{ $todo->title }}">
                            </td>
                            <td>
                                    <select name="priority" class="form-select form-select-sm">
                                        <option value="low" {{ $todo->priority == 'low' ? 'selected' : '' }}>Low</option>
                                        <option value="medium" {{ $todo->priority == 'medium' ? 'selected' : '' }}>Medium</option>
                                        <option value="high" {{ $todo->priority == 'high' ? 'selected' : '' }}>High</option>
                                    </select>
                            </td>
                            <td>{{ $todo->created_at->format('d-m-Y H:i') }}</td>
                            <td class="d-flex gap-1">
                                    <button type="submit" class="btn btn-sm btn-warning">
                                        Update
                                    </button>
                                </form>

                                {{-- FORM DELETE --}}
                                <form action="{{ route('todos.destroy', $todo) }}" method="POST"
                                      onsubmit="return confirm('Yakin mau hapus?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center p-3">
                                Belum ada to-do.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
