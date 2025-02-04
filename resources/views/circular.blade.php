@extends('layouts.header')

@section('title', 'Circular - ' . config('app.name'))

@section('content')
    {{-- <livewire:circular-listing /> --}}
    @livewire('circular-listing', ['studentId' => $student->id])

@endsection

@section('footer', 'Thanks for supporting us!')
