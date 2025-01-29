@extends('layouts.header')

@section('title', '{{ $student->fName }}')

@section('content')
<livewire:performance :studentId="$student->id" />
@endsection

@section('footer', "Thanks for support us!")
