@extends('layouts.app')

@section('content')

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-tasks mr-3"></i>{{ $title }}
        </h1>
    </div>

    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-xl-between bg-primary">
            <div class="mb-1 mr-1">
                <a href="" class="btn btn-info btn-sm ">
                    <i class="fa fa-plus"></i> Tambah User
                </a>
            </div>

            <div>
                <a href="" class="btn btn-success btn-sm">
                    <i class="fa fa-file-excel ml-1"></i> excel
                </a>
                <a href="" class="btn btn-danger btn-sm">
                    <i class="fa fa-file-pdf m-1"></i> Pdf
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead class="bg-primary text-white">
                                        <tr class="text-center">
                                            <th>No</th>
                                            <th>Nama</th>
                                            <th>Tugas</th>
                                            <th>Tanggal Mulai</th>
                                            <th>Tanggal Selesai</th>
                                            <th class="text-center">
                                                <i class="fa fa-cog"></i>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="text-center">
                                            <td>1</td>
                                            <td>Tiger Nixon</td>
                                            <td>System Architect</td>
                                            <td>
                                                <span class="badge badge-info badge-pill">20-21-2025</span>
                                            </td>
                                            <td>
                                                <span class="badge badge-danger badge-pill">20-21-2025</span>
                                            </td>
                                            <td class="text-center">
                                                <a href="#" class="btn btn-warning btn-sm">
                                                    <i class="fa fa-edit"></i>
                                                </a>
                                                <a href="#" class="btn btn-danger btn-sm">
                                                    <i class="fa fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
        </div>
    </div>
@endsection