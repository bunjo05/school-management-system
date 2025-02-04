@extends('layouts.header')

@section('title', $student->fName . ' ' . $student->lName . ' - Fees Receipt - ' . config('app.name'))

@section('content')
<livewire:student-collect-fees :studentId="$student->id" />
@endsection

@section('footer', 'Thank you for your payment!')
