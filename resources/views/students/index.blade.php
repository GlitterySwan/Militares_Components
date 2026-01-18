@extends('layout')

@section('title', 'Student List')

@section('content')

<a href="/students/create">
    <button>Add New Student</button>
</a>

<table>
    <tr>
        <th>Name</th>
        <th>Course</th>
        <th>Year Level</th>
        <th>Actions</th>
    </tr>

    @foreach($students as $student)
    <tr>
        <td>{{ $student['name'] }}</td>
        <td>{{ $student['course'] }}</td>
        <td>{{ $student['year'] }}</td>
        <td>
            <x-view-button href="/students/{{ $student['id'] }}" />
            |
            <x-edit-button href="/students/{{ $student['id'] }}/edit" />
        </td>
    </tr>
    @endforeach

</table>
@endsection
