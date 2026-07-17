@extends('layouts.app') @section('title','Crear pedido') @section('content')<form method="POST" action="{{ route('orders.store') }}">@csrf @include('orders._form')</form>@endsection
