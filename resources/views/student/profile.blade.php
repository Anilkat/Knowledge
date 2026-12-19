@extends('layouts.app')
@section('title', 'Student Profile')

@section('content')
<div class="row">
    <div class="col-12">
        @livewire('student.profile-manager', ['studentId' => request('student_id'), 'userId' => request('user_id')])
    </div>
</div>
@endsection
