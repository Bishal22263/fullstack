@extends('layout')

@section('title','Edit Employee')

@section('content')
<div class="form-container">
    <h2>Edit Employee</h2>
    <form method="post" action="index.php?action=update">
        <input type="hidden" name="id" value="{{ $employee['id'] }}">

        <input type="text" name="name" value="{{ $employee['name'] }}" required><br><br>
        <input type="text" name="title" value="{{ $employee['title'] }}" required><br><br>
        <input type="text" name="skills" value="{{ $employee['skills'] }}" required><br><br>

        <button type="submit" class="add-btn">Update Employee</button>
    </form>
</div>
@endsection