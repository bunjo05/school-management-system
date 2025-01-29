@extends('layouts.header')

@section('title', '{{ $student->fName }}')

@section('content')
<livewire:student-collect-fees :studentId="$student->id" />
@endsection

@section('footer', 'Thank you for your payment!')
