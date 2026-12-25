@extends('layouts.app')

@section('title','Profil Akun')

@section('content')

@php
    $user = auth()->user();
@endphp

<div class="card border-0 shadow-sm">

    <div class="card-header bg-success text-white">

        <i class="fa-solid fa-user"></i>

        Profil Akun

    </div>

    <div class="card-body">

        <table class="table">

            <tr>

                <th width="200">

                    Nama

                </th>

                <td>

                    {{ $user?->nama ?? '-' }}

                </td>

            </tr>

            <tr>

                <th>

                    Username

                </th>

                <td>

                    {{ $user?->username ?? '-' }}

                </td>

            </tr>

            <tr>

                <th>

                    Role

                </th>

                <td>

                    {{ $user?->role ? ucfirst(str_replace('_',' ',$user->role)) : '-' }}

                </td>

            </tr>

            @if($user?->siswa)

            <tr>

                <th>

                    Kelas

                </th>

                <td>

                    {{ $user->siswa?->kelas?->nama_lengkap ?? '-' }}

                </td>

            </tr>

            @endif

        </table>

        @if($user?->isAdmin())

        <a href="{{ route('password.edit') }}"
            class="btn btn-success">

            <i class="fa-solid fa-key"></i>

            Ubah Password

        </a>

        @endif

    </div>

</div>

@endsection