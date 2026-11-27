@extends('layouts.app')

@section('title', $business['name'] . ': Sewa Mobil Harian di Karawang')
@section('mobile_bar_reveal_after', 'hero-cta')

@section('content')
    @include('sections.hero')
    @include('sections.cars')
    @include('sections.steps')
    @include('sections.terms')
    @include('sections.location')
    @include('sections.cta')
@endsection
