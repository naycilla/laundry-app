@extends('layouts.main')

@section('title')
  Data Jenis
@endsection

@section('body')
<div class="container-fluid">
    {{-- input form --}}
    <form action="/jenis" method="post">
      @csrf
      <div class="row mb-3" style="margin-left: 1px">

        <div class="col-3">
          <input type="text" name="jenis" class="form-control @error('jenis') is-invalid @enderror" placeholder="Jenis" value="{{ old('jenis') }}" autofocus>
          @error('jenis')
              <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
        <div class="col-4">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Rp</span>
            </div>
            <input type="text" class="form-control @error('harga') is-invalid @enderror" placeholder="Harga" value="{{ old('harga') }}" name="harga">
            <span class="input-group-append">
                <button type="submit" class="btn btn-secondary btn-flat"><i class="fa fa-plus"></i></button>
              </span>
              @error('harga')
                  <div class="invalid-feedback">{{ $message }}</div>
              @enderror
          </div>
        </div>
      </div>
    </div>
    </form>

    {{-- datatables --}}
    <div class="row">
    <div class="col-12">
        <div class="card mx-2 ">
        <div class="card-body">
          <table class="table table-sm table-striped">
            <thead>
              <tr>
                <th>No</th>
                <th>Jenis</th>
                <th>Harga</th>
                <th>Aksi</th>
          </tr>
            </thead>
            <tbody>
              @foreach ($jenis as $jenis)
              <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $jenis->jenis }}</td>
                <td>Rp {{ number_format( $jenis->harga , 0, ".", ".") }}</td>
                <td>
                    <div class="btn-group">
                      <a href="/jenis/{{ $jenis->id }}/edit" class="btn btn-warning btn-xs rounded-0">Ubah</a>
                      <a href=" /jenis/{{ $jenis->id  }}/hapus" onclick="confirm('Yakin ingin menghapus?')" class="btn rounded-0 btn-danger btn-xs">Hapus</a>
                    </div>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
            </div>
        <!-- /.card-body -->
        </div>
        <!-- /.card -->
    </div>
    <!-- /.col -->
    </div>
    <!-- /.row -->
</div>
<!-- /.container-fluid -->

@endsection