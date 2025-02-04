@extends('layouts.header')

@section('title', $student->fName . ' ' . $student->lName . ' - Performance Report - ' . config('app.name'))

@section('content')
    <livewire:performance :studentId="$student->id" />
@endsection

@section('footer', 'Thanks for supporting us!')
