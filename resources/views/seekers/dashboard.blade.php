@extends('layouts.dashboard')
@section('content')
{{ session('success') }}
{{-- {{ auth()->user()->all() }} --}}
@endsection
