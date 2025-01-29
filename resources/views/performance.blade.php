{{-- @livewire('student-performance', ['studentId' => $studentId]) --}}
@extends('layouts.header')

@section('title', '{{ $student->fName }}')

@section('content')
{{-- <livewire:student-performance :studentId="$student->id" /> --}}
    <livewire:performance :studentId="$student->id" />
@endsection

@section('footer', 'Thank support our School!')
