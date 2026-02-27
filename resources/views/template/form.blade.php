{{-- ./template/form.blade.php --}}

@extends('template.layout')

@section('content')
<div class="container">
    <h2>@yield('title')</h2>
    <form action="@yield('action')" method="post">
        @csrf
        @yield('fields')
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</div>
@endsection