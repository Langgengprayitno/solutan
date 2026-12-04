@extends('layouts.solutan')

@section('judul', 'Solutan: Sahabat Petani Indonesia')

@section('konten')
    @include('beranda.partials.banner')
    @include('beranda.partials.deteksi')
    @include('beranda.partials.mantri')
    @include('beranda.partials.toko')
    @include('beranda.partials.kalkulator-pupuk')
    @include('beranda.partials.harga')
    @include('beranda.partials.footer')
@endsection