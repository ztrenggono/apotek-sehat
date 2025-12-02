@extends('layouts.template')

@section('content')

    @if(Session::get('success'))
        <div class="alert alert-success rounded-3 mt-3"> {{ Session::get('success') }} </div>
    @endif

    @if(Session::get('deleted'))
        <div class="alert alert-warning rounded-3 mt-3"> {{ Session::get('deleted') }} </div>
    @endif
    
    <div class="card rounded-4 shadow-sm mb-4">
        <div class="card-header bg-primary text-white rounded-0 rounded-top-4">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h4 class="card-title mb-0"><ion-icon name="people-outline" class="me-2"></ion-icon> Daftar Pengguna</h4>
                    <p class="card-text mb-0 mt-1">Kelola pengguna sistem apotek</p>
                </div>
                <div class="col-md-4 text-end">
                    <a href="{{ route('user.create') }}" class="btn btn-light rounded-3">
                        <ion-icon name="add-circle-outline" class="me-1"></ion-icon> Tambah Pengguna
                    </a>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover rounded-3">
                    <thead class="table-light">
                        <tr>
                            <th class="rounded-start-3">No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th class="text-center rounded-end-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $no = 1; @endphp
                        @foreach ($users as $item)
                            <tr class="align-middle">
                                <td class="rounded-start-3">{{ $no++ }}</td>
                                <td>{{ ucwords($item['name']) }}</td>
                                <td>{{ $item['email'] }}</td>
                                <td>
                                    <span class="badge 
                                        @if($item['role'] == 'admin') bg-primary 
                                        @else bg-secondary 
                                        @endif
                                    rounded-3" style="font-size: 0.85em;">
                                        {{ ucwords($item['role']) }}
                                    </span>
                                </td>
                                <td class="text-center rounded-end-3">
                                    <a href="{{ route('user.edit', $item['id']) }}" class="btn btn-outline-primary btn-sm rounded-3 me-1" title="Edit">
                                        <ion-icon name="create-outline"></ion-icon>
                                    </a>
                                    <button type="button" class="btn btn-outline-danger btn-sm rounded-3" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal-{{ $item['id']}}" title="Hapus">
                                        <ion-icon name="trash-outline"></ion-icon>
                                    </button>
                                </td>
                            </tr>

                            <div class="modal fade" id="confirmDeleteModal-{{ $item['id']}}" tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content rounded-4">
                                        <div class="modal-header bg-danger text-white rounded-0 rounded-top-4">
                                            <h5 class="modal-title" id="confirmDeleteModalLabel">Konfirmasi Hapus</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p class="mb-0">Yakin ingin menghapus pengguna <strong>{{ $item['name'] }}</strong>?</p>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-outline-secondary rounded-3" data-bs-dismiss="modal">Batal</button>
                                            <form action="{{ route('user.delete', $item['id']) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger rounded-3">Hapus</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            @if($users->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $users->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection