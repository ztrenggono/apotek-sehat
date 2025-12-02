@extends('layouts.template')

@section('content')
    <div id="msg-success"></div>

    <div class="card rounded-4 shadow-sm">
        <div class="card-header bg-primary text-white rounded-0 rounded-top-4">
            <h4 class="mb-0"><ion-icon name="cube-outline" class="me-2"></ion-icon> Data Stok Obat</h4>
            <p class="card-text mb-0 mt-1">Kelola stok obat yang tersedia di apotek</p>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover rounded-3">
                    <thead class="table-light">
                        <tr>
                            <th class="rounded-start-3">No</th>
                            <th>Nama</th>
                            <th>Stok</th>
                            <th class="text-center rounded-end-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $no = 1; @endphp
                        @foreach ($medicines as $item)
                            <tr class="align-middle">
                                <td class="rounded-start-3">{{ $no++ }}</td>
                                <td>{{ $item['name'] }}</td>
                                <td>
                                    <span class="badge 
                                        @if($item['stock'] > 10) bg-success 
                                        @elseif($item['stock'] > 5) bg-warning 
                                        @else bg-danger 
                                        @endif 
                                    rounded-3" 
                                    style="font-size: 0.9em;">
                                        {{ $item['stock'] }}
                                    </span>
                                </td>
                                <td class="text-center rounded-end-3">
                                    <div onclick="edit({{$item['id']}})" class="btn btn-outline-primary rounded-3" style="cursor: pointer">
                                        <ion-icon name="add-circle-outline" class="me-1"></ion-icon> Tambah Stok
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($medicines->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $medicines->links() }}
                </div>
            @endif
        </div>
    </div>

    <div class="modal" tabindex="-1" id="edit-stock">
        <div class="modal-dialog">
            <div class="modal-content rounded-4">
                <div class="modal-header bg-primary text-white rounded-0 rounded-top-4">
                    <h5 class="modal-title"><ion-icon name="add-circle-outline" class="me-2"></ion-icon>Ubah Data Stok</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" id="form-stock">
                    <div class="modal-body">
                        <div id="msg"></div>

                        <input type="hidden" name="id" id="id">
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Obat :</label>
                            <input type="text" class="form-control rounded-3" id="name" name="name" disabled>
                        </div>
                        <div class="mb-3">
                            <label for="stock" class="form-label">Stok Obat Baru :</label>
                            <input type="number" class="form-control rounded-3" id="stock" name="stock" min="0">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary rounded-3" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary rounded-3">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script type="text/javascript">

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        function edit(id){
            var url = "{{ route('medicine.stock.edit', ":id") }}";
            url = url.replace(':id', id);
            $.ajax({
                type:"GET",
                url: url,
                dataType: 'json',
                success: function(res){
                    $('#edit-stock').modal('show');
                    $('#id').val(res.id);
                    $('#name').val(res.name);
                    $('#stock').val(res.stock);
                }
            });
        }

        $('#form-stock').submit(function(e){
            e.preventDefault();

            var id = $('#id').val();
            var urlForm = "{{ route('medicine.stock.update', ":id") }}";
            urlForm = urlForm.replace(':id', id);

            var data = {
                stock: $('#stock').val(),
            }

            $.ajax({
                type: 'PATCH',
                url: urlForm,
                data: data,
                cache: false,
                success: (data) => {
                    $("#edit-stock").modal('hide');
                    sessionStorage.reloadAfterPageLoad = true;
                    window.location.reload();
                },
                error: function(data){
                    $('#msg').attr("class", "alert alert-danger rounded-3");
                    $('#msg').text(data.responseJSON.message);
                }
            });
        });

        $(function(){
            if (sessionStorage.reloadAfterPageLoad) {
                $('#msg-success').attr("class", "alert alert-success rounded-3");
                $('#msg-success').text("Berhasil menambahkan data stock!");
                sessionStorage.clear();
            }
        })
    </script>
@endpush