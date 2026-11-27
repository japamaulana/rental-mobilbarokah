@extends('layouts.admin')

@section('title', 'Tambah mobil')
@section('page-title', 'Tambah mobil')

@section('content')
    @include('admin.cars._form', ['action' => route('admin.cars.store')])
@endsection
