@extends('layout')

@section('content')
<h1>Edit Student</h1>

<form>
    <label>Name:</label><br>
    <input type="text" value="{{ $student['name'] }}"><br><br>

    <label>Email:</label><br>
    <input type="email" value="{{ $student['email'] }}"><br><br>

    <label>Course:</label><br>
    <input type="text" value="{{ $student['course'] }}"><br><br>

    <label>Year Level:</label><br>
    <input type="text" value="{{ $student['year'] }}"><br><br>

    <button>Update</button>
    <a href="/students"><button type="button">Cancel</button></a>
</form>
@endsection
