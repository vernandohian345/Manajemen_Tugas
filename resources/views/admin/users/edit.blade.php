@extends('layouts.app')

@section('content')

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-edit mr-3"></i>{{ $title }}
    </div>

    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-xl-between bg-warning">
            <div class="mb-1 mr-1">
                <a href="{{ route('users') }}" class="btn btn-primary btn-sm ">
                    <i class="fa fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
        <div class="card-body">
        <form action="{{ route('usersUpdate', $user->id) }}" method="post">
            @csrf
           <div class="row mb-2">
                <div class="col-xl-6">
                    <label class="form-label">Nama :</label>
                    <input type="text" name="nama" class="form-control" placeholder="masukkan nama anda" @error('nama') is-invalid @enderror value="{{ $user->nama }}">
                    @error('nama')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="col-xl-6">
                    <label class="form-label">Email :</label>
                    <input type="email" name="email" class="form-control" @error('email') is-invalid @enderror placeholder="masukkan email anda" value="{{ $user->email }}">
                    @error('email')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
           </div>   

           <div class="row mb-2">
                <div class="col-12">
                    <label class="form-label">Jabatan :</label>
                    <select name="jabatan" class="form-control" value="{{$user->jabatan}}">
                        <option selected disabled>Pilih Jabatan</option>
                        <option value="Admin" @if($user->jabatan == 'Admin') selected @endif>Admin</option>
                        <option value="Karyawan" @if($user->jabatan == 'Karyawan') selected @endif>Karyawan</option>
                    </select>
                    @error('jabatan')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
           </div> 
           
           <div class="row mb-3">
                <div class="col-xl-6">
                    <label class="form-label">Password :</label>
                    <input type="password" name="password" class="form-control" placeholder="masukkan password anda">
                    @error('password')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="col-xl-6">
                    <label class="form-label">Password Konfirmasi :</label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="masukkan password anda">
                </div>
           </div>

            <div>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save mr-1"></i>Simpan
                </button>
            </div>
        </form>
        </div>
    </div>
@endsection