@extends('layouts.app')
@section('title', 'My Profile')

@section('content')
<div class="row">
    <div class="col-12">
        @livewire('student.profile-manager')
    </div>
</div>
@endsection
