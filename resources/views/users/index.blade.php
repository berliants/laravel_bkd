@extends('layouts.app')

@section('content')
<div>
    <div>
        <h4>Daftar User</h4>
    </div>
    <div>
        <table>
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
                                <span>Admin</span>
                            @elseif ($user->role == 'operator')
                                <span>Operator</span>
                            @else
                                <span>User</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td>Belum ada data user.</td>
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