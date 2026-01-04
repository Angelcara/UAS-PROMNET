@extends('layouts.layout')
@section('konten')
        <!--begin::App Main-->
      <main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6">
                <h3 class="mb-3">BOOM STORE</h3>
                <a href="{{ route('add') }}">
                  <button class="btn-sm btn btn-dark mb-3">Tambah Data</button>
                </a>
              </div>
              <div class="col-sm-6 d-flex flex-column align-items-end">
              </div>
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content Header-->
        <!-- =============== ISI TABEL ADA DI SINI =============== -->
                <table class="table table-striped table-hover">
                  <tr>
                    <th>No.</th>
                    <th>Image</th>
                    <th>Album</th>
                    <th>Deskripsi</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>kategori</th>
                    <th>create</th>
                    <th>update</th>
                    <th>Action</th>
                  </tr>

                @forelse ($products as $index => $item)
                                <tr>
                                <td>{{ $index + 1 }}</td>
                                    <td class="text-center">
                                        <img src="{{ asset('/storage/public/products/'.$item->image) }}" class="rounded" style="width: 150px">
                                    </td>
                                    <td>{{ $item->title }}</td>
                                    <td>{{ $item->description }}</td>
                                    <td>{{ "Rp " . number_format($item->price,2,',','.') }}</td>
                                    <td>{{ $item->stock }}</td>
                                    <td>{{ $item->kategori->kategori ?? 'Tanpa Kategori' }}</td>
                                    <td>{{ $item->created_at->format('d-m-Y') }}</td>
                                    <td>{{ $item->updated_at->diffForHumans() }}</td>
                                    <td class="text-center">
                                        <form onsubmit="return confirm('Apakah Anda Yakin ?');" action="{{ route('products.destroy', $item->id) }}" method="POST">
                                            <a href="{{ route('products.edit', $item->id) }}" class="btn btn-sm btn-primary">EDIT</a>
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">HAPUS</button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <div class="alert alert-danger">
                                    Data Album belum ada.
                                </div>
                                @endforelse
                </table>
@endsection