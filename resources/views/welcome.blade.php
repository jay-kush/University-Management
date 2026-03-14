@extends('layouts.backend.app')

@section('meta')
    <title>Dashboard | Admin</title>
@endsection


@section('content')
    <div class="container">
        <h1>Students</h1>

        <!-- Search Form -->
        <form action="{{ route('student.filter') }}" method="GET">
            <div class="form-group">
                <label for="student_name">Student Name</label>
                <input type="text" name="student_name" id="student_name" class="form-control"
                    value="{{ request('student_name') }}">
            </div>

            <div class="form-group">
                <label for="agent_name">Agent Name</label>
                <input type="text" name="agent_name" id="agent_name" class="form-control" 
                    value="{{ request('agent_name') }}">
            </div>

            <div class="form-group">
                <label for="country_name">Country Name</label>
                <input type="text" name="country_name" id="country_name" class="form-control"
                    value="{{ request('country_name') }}">
            </div>

            <div class="form-group">
                <label for="university_name">University Name</label>
                <input type="text" name="university_name" id="university_name" class="form-control"
                    value="{{ request('university_name') }}">
            </div>

            <button type="submit" class="btn btn-primary">Search</button>
        </form>

        <!-- Display the list of students -->
        <table class="table mt-4">
            <thead>
                <tr>
                    <th>Student Name</th>
                    <th>Agent Name</th>
                    <th>Country Name</th>
                    <th>University Name</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($students as $student)
                    <tr>
                        <td>{{ $student->student_name }}</td>
                        <td>{{ $student->agent_name }}</td>
                        <td>{{ $student->country_name }}</td>
                        <td>{{ $student->university_name }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Pagination Links -->
        {{ $students->appends(request()->query())->links() }}
    </div>
@endsection

@section('script')
@endsection
