@extends('layouts.main')

@section('title')
  Ubah Jenis
@endsection

@section('body')
<div class="container-fluid">
    <div class="card mx-2">
        <div class="card-body">
            <form action="/jenis/{{ $jenis[0]->id }}" method="post">
                @csrf
                @method('put')
                <div class="row mb-3 mt-1">
                  <div class="col-3">
                    <label for="jenis">Jenis</label>
                    <input type="text" name="jenis" class="form-control @error('jenis') is-invalid @enderror" placeholder="Jenis" value="{{ ucfirst(old('jenis',$jenis[0]->jenis)) }}" autofocus>
                    @error('jenis')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="col-4">
                    <label for="jenis">Harga</label>
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Rp</span>
                      </div>
                      <input type="text" class="form-control @error('harga') is-invalid @enderror" placeholder="Harga" value="{{ old('harga',$jenis[0]->harga) }}" name="harga">
                      @error('harga')
                          <div class="invalid-feedback">{{ $message }}</div>
                      @enderror
                    </div>
                  </div>
                </div>
                                  
                  <button type="submit" class="btn btn-sm btn-primary mt-2">Simpan</button>
            </form>
        </div>
    </div>
</div>
<!-- /.container-fluid -->

@endsection
