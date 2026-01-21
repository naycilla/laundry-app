@extends('layouts.main')

@section('title')
    Riwayat Transaksi
@endsection

@section('body')

<div class="container-fluid">
  <div class="card mx-3">
    <!-- /.card-header -->
    <div class="card-body p-3">
        <table  id="table" class="table table-sm table-striped table-bordered">
          <thead>
            <tr>
                <th>Petugas</th>
                <th>Pelanggan</th>
                <th>No HP</th>
                <th>Total (Rp)</th>
                <th>Tanggal</th>
        </tr>
          </thead>
          <tbody>
            @foreach ($history as $history)
            <tr>
              <td>{{ $history->user->nama }}</td>
              <td>{{ $history->pelanggan->nama_pelanggan }}</td>
              <td>{{ $history->pelanggan->nohp }}</td>
              <td>{{ number_format($history->total, 0, '.', '.') }}</td>
              <td>{{ $history->created_at->format('d-M-Y') }}</td>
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
      "order" : [[4, 'asc']],
      "info": true,
      "autoWidth": false,
      "responsive": true,
    });
  });
</script>
@endpush