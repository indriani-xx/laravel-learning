@extends('layouts.app') 
 
@section('content') 
  <div class="row mb-3"> 
    <div class="col-lg-12"> 
      <h2>Daftar Buku</h2> 
      <a class="btn btn-success" href="{{ route('books.create') }}">Tambah Buku</a> 
    </div> 
  </div>
    <table class="table table-bordered"> 
    <tr> 
      <th>No</th> 
      <th>Judul</th> 
      <th>Penulis</th> 
      <th>Tahun</th> 
      <th>Deskripsi</th> 
      <th width="180px">Aksi</th> 
    </tr> 
    @foreach ($books as $book) 
      <tr> 
        <td>{{ $loop->iteration }}</td> 
        <td>{{ $book->title }}</td> 
        <td>{{ $book->author }}</td> 
        <td>{{ $book->year }}</td> 
        <td>{{ $book->description }}</td> 
        <td> 
          <form action="{{ route('books.destroy', $book->id) }}" method="POST"> 
            <a class="btn btn-primary" href="{{ route('books.edit', $book->id) }}">Edit</a> 
            @csrf 
            @method('DELETE') 
            <button type="submit" class="btn btn-danger" onclick="return 
confirm('Apakah anda yakin ingin menghapus buku ini?')">Delete</button> 
          </form> 
        </td> 
      </tr> 
    @endforeach 
  </table> 
@endsection