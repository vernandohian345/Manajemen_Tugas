@extends('layouts.app')

@section('content')

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-users mr-3"></i>{{ $title }}
    </div>

    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-xl-between bg-primary">
            <div class="mb-1 mr-1">
                <a href="{{ route('usersCreate') }}" class="btn btn-info btn-sm ">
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
                                            <th>Email</th>
                                            <th>Jabatan</th>
                                            <th>Status</th>
                                            <th class="text-center">
                                                <i class="fa fa-cog"></i>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($users as $user)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $user->nama }}</td>
                                                <td>{{ $user->email }}</td>
                                                <td class="text-center">
                                                    @if ($user->jabatan == 'Admin')
                                                        <span class="badge badge-success">{{ $user->jabatan }}</span>
                                                        @else
                                                        <span class="badge badge-secondary">{{ $user->jabatan }}</span>
                                                    @endif
                                                    
                                                </td>
                                                <td class="text-center">
                                                    @if ($user->is_tugas == False)
                                                        <span class="badge badge-danger">Belum Ada Tugas</span>
                                                        @else
                                                        <span class="badge badge-success">Sudah Ditugaskan</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    <a href="{{ route('usersEdit', $user->id) }}" class="btn btn-warning btn-sm">
                                                        <i class="fa fa-edit"></i>
                                                    </a>
                                                    <button href="{{ route('usersDestroy', $user->id) }}" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#exampleModal{{ $user->id }}">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                    @include('admin.users.modal')
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
        </div>
    </div>
@endsection