@extends('layouts.main')

@section('title')
  <h1 class="ml-2"> Total : <span style="color: red"> Rp {{ number_format($total, '0', '.', '.')  }}</span> </h1>
@endsection

@section('body')
<div class="container-fluid">
    <form action="/transaksi-detail/create" method="post">
        @csrf

        <input type="hidden" name="id_transaksi" value="{{ $transaksi->id }}">

        <div class="row mb-3 ml-2" style="margin-left: 1px">
            <div class="col-4">
                <select name="id_jenis" id="id_jenis" class="form-control" required autofocus>
                  <option value="">Jenis</option>
                  @foreach ($jenis as $jenis)
                    <option value="{{ $jenis->id }}">{{ $jenis->jenis }}</option>                      
                  @endforeach
                </select>
            </div>  

          <div class="col-5">
              <div class="input-group">
                  <input type="number" min="0" class="form-control" name="jumlah" placeholder="Jumlah" required>
                  <span class="input-group-append">
                    <button type="submit" name="submit" class="btn btn-secondary btn-flat"><i class="fas fa-plus"></i></button>
                  </span>
    </form>
    <form action="/transaksi-detail/simpan" method="post">
        @csrf
                <input type="hidden" name="id_transaksi" value="{{ $transaksi->id }}">
                <input type="hidden" name="total" id="total" value="{{ $total }}">

                  <span class="input-group-append ml-3">
                    <button type="submit" class="btn btn-info btn-flat">Simpan</button>
                  </span>
              </div>
          </div>
        </div>
    </form>

    <div class="card mx-3">
     
        <div class="col-6 ml-2 mt-2">
            <table class="table-sm table-borderless">
                <tr>
                    <td>Pelanggan</td>
                    <td>:</td>
                    <td>{{ $pelanggan->nama_pelanggan }}</td>
                </tr>
                <tr>
                    <td>No HP</td>
                    <td>:</td>
                    <td>{{ $pelanggan->nohp }}</td>
                </tr> 
            </table>
        </div>
        
        <div class="card-body">
                <table class="table table-sm table-striped">
                    <thead>
                        <tr>
                        <th>No</th>
                        <th>Jenis</th>
                        <th>Jumlah</th>
                        <th>Subtotal (Rp)</th>
                        <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>

                        @foreach ($detail as $detail)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $detail->jenis->jenis }}</td>
                            <td>{{ $detail->jumlah }}</td>
                            <td>{{ number_format($detail->subtotal, '0', '.', '.')  }}</td>
                            <td>
                                <a href="/transaksi-detail/{{ $detail->id_transaksi }}/{{ $detail->id }}/hapus" class="btn btn-danger btn-xs rounded-0">Hapus</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    </table>
                </div>
        </div>
    </div>
</div>
<!-- /.container-fluid -->

@endsection
