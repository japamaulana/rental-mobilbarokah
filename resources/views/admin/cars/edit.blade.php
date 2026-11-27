@extends('layouts.admin')

@section('title', "Edit {$car->name}")
@section('page-title', "Edit {$car->name} ({$car->year})")

@section('content')
    @include('admin.cars._form', ['action' => route('admin.cars.update', $car->id), 'car' => $car])
@endsection
