@extends('layouts.app')

@section('content')

<div class="container">

    <div class="row justify-content-center">

        <div class="col-md-10">

            <div class="form-group mb-2">

                <a href="{{ url('category-items') }}" class="btn btn-secondary">

                    Kembali
                </a>

                <a href="{{ url('category-items/pdf/' . $data->kode) }}" class="btn btn-danger">

                    Cetak PDF
                </a>

            </div>

            <div class="card">

                <div class="card-header">
                    Category Item
                </div>

                <div class="card-body">

                    <table class="table table-borderless">

                        <tr>
                            <th width="150">Nama</th>
                            <td width="20">:</td>
                            <td>{{ $data->nama }}</td>
                        </tr>

                        <tr>
                            <th>Kode</th>
                            <td>:</td>
                            <td>{{ $data->kode }}</td>
                        </tr>

                    </table>

                    <hr>

                    <h5>Daftar Master Item</h5>

                    <table class="table table-bordered">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode</th>
                                <th>Nama</th>
                                <th>Jenis</th>
                                <th>Harga Beli</th>
                                <th>Supplier</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($data->masterItems as $index => $item)

                            <tr>

                                <td>{{ $index + 1 }}</td>

                                <td>{{ $item->kode }}</td>

                                <td>{{ $item->nama }}</td>

                                <td>{{ $item->jenis }}</td>

                                <td>
                                    Rp {{ number_format($item->harga_beli, 0, ',', '.') }}
                                </td>

                                <td>{{ $item->supplier }}</td>

                            </tr>

                            @empty

                            <tr>
                                <td colspan="6" class="text-center">
                                    Tidak ada master item
                                </td>
                            </tr>

                            @endforelse

                        </tbody>

                    </table>

                    <a class="btn btn-info" href="{{ url('category-items/form/edit/' . $data->id) }}">

                        Edit
                    </a>

                    {{-- Form Delete --}}
                    <form action="{{ url('category-items/' . $data->id) }}" method="POST" style="display:inline-block;"
                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus category item ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection