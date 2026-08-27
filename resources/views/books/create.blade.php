@extends('layouts.app') 
@section('content') 
<div class="row mb-3"> 
<div class="col-lg-12"> 
<h2>Tambah Buku</h2> 
<a class="btn btn-primary" href="{{ route('books.index') }}">Kembali</a> 
</div> 
</div> 
<form action="{{ route('books.store') }}" method="POST"> 
@csrf 
@if ($errors->any()) 
<div class="alert alert-danger"> 
<strong>Ups!</strong> Ada beberapa masalah dengan input anda.<br><br> 
<ul> 
@foreach ($errors->all() as $error) 
<li>{{ $error }}</li> 
@endforeach 
</ul> 
</div> 
@endif
  <div class="form-group"> 
      <strong>Judul:</strong> 
      <input type="text" name="title" class="form-control" placeholder="Judul Buku"> 
    </div> 
    <div class="form-group"> 
      <strong>Penulis:</strong> 
      <input type="text" name="author" class="form-control" placeholder="Nama 
Penulis"> 
    </div> 
    <div class="form-group"> 
      <strong>Tahun:</strong> 
      <input type="number" name="year" class="form-control" placeholder="Tahun 
Terbit"> 
    </div> 
    <div class="form-group"> 
      <strong>Deskripsi:</strong> 
      <textarea class="form-control" style="height:150px" name="description" 
placeholder="Deskripsi Buku"></textarea> 
    </div> 
    <button type="submit" class="btn btn-primary">Simpan</button> 
  </form> 
@endsection