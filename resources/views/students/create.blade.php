@extends('layout')

@section('content')
<h1>Add Student</h1>

<form>
    <label>Name:</label><br>
    <input type="text"><br><br>

    <label>Email:</label><br>
    <input type="email"><br><br>

    <label>Course:</label><br>
    <input type="text"><br><br>

    <label>Year Level:</label><br>
    <input type="text"><br><br>

    <button>Add Student</button>
    <a href="/students"><button type="button">Cancel</button></a>
</form>
@endsection
