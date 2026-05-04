@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Reports</h1>
        <h2>Students per Course</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>Course</th>
                    <th>Number of Students</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($studentsPerCourse as $row)
                    <tr>
                        <td>{{ $row->name }}</td>
                        <td>{{ $row->students_count }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
