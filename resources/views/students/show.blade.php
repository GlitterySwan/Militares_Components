@extends('layout')

@section('content')
<h1>Student Profile</h1>

<p><strong>Name:</strong> {{ $student['name'] }}</p>
<p><strong>Email:</strong> {{ $student['email'] }}</p>
<p><strong>Course:</strong> {{ $student['course'] }}</p>
<p><strong>Year Level:</strong> {{ $student['year'] }}</p>

<a href="/students">
    <button>Back to Student List</button>
</a>
@endsection
