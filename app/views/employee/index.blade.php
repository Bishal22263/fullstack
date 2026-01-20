@extends('layout')

@section('title','Employee Database')

@section('content')
<h2>Employee List</h2>
<a href="index.php?action=create"><button class="add-btn">Add Employee</button></a>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Job Title</th>
        <th>Skills</th>
        <th>Actions</th>
    </tr>
    @foreach ($employees as $e)
    <tr>
        <td>{{ $e['id'] }}</td>
        <td>{{ $e['name'] }}</td>
        <td>{{ $e['title'] }}</td>
        <td>
            <ul class="skills-list">
                @foreach (explode(',', $e['skills']) as $skill)
                    <li>{{ trim($skill) }}</li>
                @endforeach
            </ul>
        </td>
        <td>
            <a href="index.php?action=edit&id={{ $e['id'] }}">
                <button class="edit-btn">Edit</button>
            </a>
            <a href="index.php?action=delete&id={{ $e['id'] }}" 
               onclick="return confirm('Are you sure you want to delete this employee?')">
                <button class="delete-btn">Delete</button>
            </a>
        </td>
    </tr>
    @endforeach
</table>
@endsection