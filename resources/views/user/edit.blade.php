@extends('layouts.main')

@section('title')
  Tambah User
@endsection

@section('body')
<div class="container-fluid">
    <div class="card mx-3">
          
          
        <div class="card-body">

            <form action="/user/{{ $user->id }}" method="post">
                @csrf
                @method('put')                
                
                <div class="row mx-1 mt-2">            
                  <div class="form-group col-5">
                        <input type="text" class="form-control @error('nama') is-invalid @enderror" placeholder="Nama" name="nama" value="{{ old('nama', $user->nama) }}" autofocus>
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group col-4">
                        <input type="text" class="form-control @error('nohp') is-invalid @enderror" placeholder="Nomor HP" name="nohp" value="{{ old('nohp', $user->nohp) }}">
                        @error('nohp')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group col-3">
                        <select class="custom-select" name="level">
                        @if (old('level', $user->level) == 'kasir')
                            <option value="kasir">Kasir</option>
                            <option value="admin">Admin</option>
                            @else
                            <option value="kasir">Kasir</option>
                            <option value="admin" selected>Admin</option>
                            @endif
                        </select>
                    </div>
                    <div class="form-group col-12">
                        <textarea name="alamat" cols="80" rows="2" class="form-control" placeholder="Alamat">{{ old('alamat', $user->alamat) }}</textarea>
                    </div>
                  </div>
                  <div class="row mx-1 mb-1">
                    <div class="form-group col-12">
                        <input type="text" class="form-control @error('username') is-invalid @enderror" placeholder="Username" name="username" value="{{ old('username', $user->username) }}" autofocus>
                        @error('username')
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
