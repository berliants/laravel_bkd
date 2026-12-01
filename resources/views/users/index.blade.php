@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>Daftar User</h4>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $index => $user)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            {{-- Directive Blade untuk Badge --}}
                            @if ($user->role == 'admin')
                                <span class="badge bg-danger">Admin</span>
                            @elseif ($user->role == 'operator')
                                <span class="badge bg-primary">Operator</span>
                            @else
                                <span class="badge bg-secondary">User</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">Belum ada data user.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Contoh penggunaan @push untuk script tambahan --}}
@push('scripts')
    <script>
        console.log('Halaman Daftar User dimuat.');
    </script>
@endpush
@endsection