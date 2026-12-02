@extends('layouts.app')

@section('content')
  <h4>Daftar User</h4>
  <table>
    <thead>
      <tr>
        <th>no</th>
        <th>nama</th>
        <th>email</th>
        <th>role</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($users as $index => $user)
        <tr>
          <td>{{ $index + 1 }}</td>
          <td>{{ $user->name }}</td>
          <td>{{ $user->email }}</td>
          <td>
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

  @push('scripts')
    <script>
      console.log('halaman user dimuat');
    </script>
  @endpush
@endsection