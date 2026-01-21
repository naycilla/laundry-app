@extends('layouts.main')

@section('title')
    Data Transaksi
@endsection

@section('body')

<div class="container-fluid">

    <form action="/transaksi" method="post">
        @csrf
        <div class="row mb-2 ml-1" style="margin-left: 1px">
    
          <div class="col-4">
              <input type="text" class="form-control" name="nama_pelanggan" placeholder="Nama" autofocus required>
          </div>
          <div class="col-3">
              <input type="number" min="0" class="form-control" name="nohp" placeholder="No Hp" required>
          </div>
          <div class="col-4">
              <select name="jenkel" id="jenkel" class="form-control" required>
                <option value="">Jenis Kelamin</option>
                <option value="L">Laki-Laki</option>
                <option value="P">Perempuan</option>
              </select>
          </div>
        </div>
          <div class="col-11 ml-1 mb-3">
              <div class="input-group">
                <input type="text" class="form-control" name="alamat" placeholder="Alamat" required>
                <span class="input-group-append">
                  <button type="submit" name="submit" class="btn btn-info btn-flat"><i class="fas fa-plus"></i></button>
                </span>
              </div>
            </div>
          </div>
    
    </form>
  <div class="card mx-3">

    <!-- /.card-header -->
    <div class="card-body p-3">
        <table  id="table" class="table table-sm table-striped table-bordered">
          <thead>
            <tr>
              <th>Pelanggan</th>
              <th>Jenis Kelamin</th>
              <th>Alamat</th>
              <th>No HP</th>
              <th>Tanggal</th>
              <th>Status</th>
              <th>Aksi</th>
        </tr>
          </thead>
          <tbody>
            @foreach ($transaksi as $transaksi)
            <tr>
              <td>{{ $transaksi->pelanggan->nama_pelanggan }}</td>
              <td>
                @if ($transaksi->pelanggan->jenkel == 'P')
                    Perempuan
                @else
                    Laki-laki
                @endif
              </td>
              <td>{{ $transaksi->pelanggan->alamat }}</td>
              <td>{{ $transaksi->pelanggan->nohp }}</td>
              <td>{{ $transaksi->created_at->format('d-M-Y') }}</td>
              <td>{{ ucfirst($transaksi->status) }}</td>
              <td>
                  <div class="btn-group">
                    @if ($transaksi->status == 'baru')
                      <a href="/status-transaksi/{{ $transaksi->id }}" class="btn btn-info btn-xs rounded-0">Proses</a>
                      @elseif($transaksi->status == 'proses')
                      <a href="/status-transaksi/{{ $transaksi->id }}" class="btn btn-warning btn-xs rounded-0">Selesai</a>
                      @elseif($transaksi->status == 'selesai')
                      <a href="/status-transaksi/{{ $transaksi->id }}" class="btn btn-success btn-xs rounded-0">Diambil</a>
                    @endif
                  </div>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      <!-- /.card-body -->
    </div>
    <!-- /.col -->
  </div>
    <!-- /.row -->

</div> <!-- /.container-fluid -->

@endsection

@push('js')
<script>
  $(function () {
    $('#table').DataTable({
      "paging": true,
      "lengthChange": true,
      "searching": true,
      "ordering": true,
      "order" : [[5, 'asc']],
      "info": true,
      "autoWidth": false,
      "responsive": true,
    });
  });
</script>
@endpush