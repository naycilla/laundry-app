@extends('layouts.main')

@section('header')
    Dashboard
@endsection
@section('title')
  Selamat Datang, {{ auth()->user()->nama }}
@endsection

@section('body')
    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12 col-sm-8 col-md-3">
            <div class="info-box">
              <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-soap"></i></span>
              <div class="info-box-content">
                  <span class="info-box-text">Baru</span>

                <span class="info-box-number">
                  {{ $baru }} 
                </span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
            <!-- /.col -->
            <!-- /.col -->
  
            <!-- fix for small devices only -->
            <div class="clearfix hidden-md-up"></div>
            <!-- /.col -->
            <div class="col-12 col-sm-8 col-md-3">
              <div class="info-box mb-3">
                <span class="info-box-icon bg-info elevation-1"><i class="fas fa-hands-wash"></i></span>
  
                <div class="info-box-content">
                  <span class="info-box-text">Proses</span>
                  <span class="info-box-number">{{ $proses }}</span>
                </div>
                <!-- /.info-box-content -->
              </div>
              <!-- /.info-box -->
            </div>
  
            <div class="clearfix hidden-md-up"></div>
            <!-- /.col -->
            <div class="col-12 col-sm-8 col-md-3">
              <div class="info-box mb-3">
                <span class="info-box-icon bg-success elevation-1"><i class="fas fa-check-square"></i></span>
  
                <div class="info-box-content">
                  <span class="info-box-text">Selesai</span>
                  <span class="info-box-number">{{ $selesai }}</span>
                </div>
                <!-- /.info-box-content -->
              </div>
              <!-- /.
            <!-- /.col -->
            
          </div>

          <!-- info-box -->
          </div>

        <!-- Small boxes (Stat box) -->
      </div> <!-- /.row -->      
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->

 @endsection
