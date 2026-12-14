@extends('admin.layout')

@section('title', 'Edit Paket - ' . $jenisService->name)

@section('content')
    @include('admin.jenis_service._form_tabs')
@endsection
