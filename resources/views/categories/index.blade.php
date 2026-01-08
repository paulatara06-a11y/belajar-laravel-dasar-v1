@extends('layouts.app')

@section('title', 'Categories')

<!-- [section content start] Awal dari isi utama halaman. Akan dimasukkan ke @yield('content') di layout. -->
@section('content')
<!-- get component page-header -->
<x-page-header :title="'c'">
<a href="{{ route('welcome') }}" class="btn btn-primary btn-sm">add</a>
</x-page-header>
    @if($categories->isEmpty())
        <div class="alert alert-info">No categories found.</div>
    @else
        <div class="table-responsive">
            <table class="table table-striped align-middle">-b
                <thead>
                    <tr>
                        <th style="width: 180px;">ID</th>
                        <th>Name</th>
                        <th style="width: 40%;">Description</th>
                        <th style="width: 180px;">Created At</th>
                    </tr> 
                </thead>
                <tbody>
                @foreach($categories as $c)
                    <tr>
                        <td><code>{{ $c->id }}</code></td>
                        <td>{{ $c->name }}</td>
                        <td>{{ $c->description }}</td>
                        <td>{{ $c->created_at }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection 