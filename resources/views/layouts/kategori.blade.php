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
                <a href="{{ route('ad') }}">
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
                    <th>kategori</th>
                    <th>create</th>
                    <th>update</th>
                    <th>Aksi</th>
                  </tr>
                  @forelse ($kategoris as $index => $item)
                                <tr>
                                <td>{{ $index + 1 }}</td>
                                    <td>{{ $item->kategori }}</td>
                                    <td>{{ $item->created_at->format('d-m-Y') }}</td>
                                    <td>{{ $item->updated_at->diffForHumans() }}</td>
                                    <td class="text-center">
                                        <form onsubmit="return confirm('Apakah Anda Yakin ?');" action="{{ route('kategoris.destroy', $item->id) }}" method="POST">                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">HAPUS</button>
                                        </form>
                                  </td>
                                </tr>
                                @empty
                                <div class="alert alert-danger">
                                    Data kategori belum ada.
                                </div>
                                @endforelse
                    
                </table>
@endsection