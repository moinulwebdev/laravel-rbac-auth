@extends('backend.layouts.app')

@section('title','Dashboard')

@section('content')

    <div class="d-flex align-items-center justify-content-between mb-4">

        <div class="d-flex align-items-center gap-2">
            <i class="bx bx-home fs-4"></i>
            <h5 class="mb-0">Dashboard</h5>
        </div>

    </div>

    <div class="d-flex justify-content-center align-items-center" style="height: 70vh;">
        <div class="text-center">
            <h2>Welcome to Dashboard</h2>
            <h4 class="mt-2">
                {{ auth()->user()->name }}
            </h4>
        </div>
    </div>

@endsection