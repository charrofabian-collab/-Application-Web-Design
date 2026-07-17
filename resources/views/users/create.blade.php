@extends('layouts.app') @section('title','Crear usuario') @section('content')<form method="POST" action="{{ route('users.store') }}">@csrf @include('users._form')</form>@endsection
