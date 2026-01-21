@extends('layouts.main')

@section('title')
  Tambah User
@endsection

@section('body')
<div class="container-fluid">
    <div class="card mx-3">
          
          
        <div class="card-body">

            <form action="/user" method="post">
                @csrf
                
                <div class="row mx-1 mt-2">            
                  <div class="form-group col-5">
                        <input type="text" class="form-control @error('nama') is-invalid @enderror" placeholder="Nama" name="nama" value="{{ old('nama') }}" autofocus>
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group col-4">
                        <input type="text" class="form-control @error('nohp') is-invalid @enderror" placeholder="Nomor HP" name="nohp" value="{{ old('nohp') }}">
                        @error('nohp')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group col-3">
                        <select class="custom-select" name="level">
                            <option value="kasir">Kasir</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div class="form-group col-12">
                        <textarea name="alamat" cols="80" rows="2" class="form-control @error('alamat') is-invalid @enderror" placeholder="Alamat">{{ old('alamat') }}</textarea>
                    </div>
                </div>
                  <div class="row mx-1 mb-1">
                    <div class="form-group col-12">
                        <input type="text" class="form-control @error('username') is-invalid @enderror" placeholder="Username" name="username" value="{{ old('username') }}" autofocus>
                        @error('username')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group col-12">
                        <input type="text" class="form-control @error('password') is-invalid @enderror" placeholder="Password" name="password">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-1 mt-2">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                    
            
                  </div>
            </form>
        </div>
    </div>
</div>
<!-- /.container-fluid -->

@endsection
