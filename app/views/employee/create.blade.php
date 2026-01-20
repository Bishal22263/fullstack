@extends('layout')

@section('title','Create Employee')

@section('content')
<div class="form-container">
    <h2>Add New Employee</h2>
    <form method="post" action="index.php?action=store">
        <input type="text" name="name" placeholder="Name" required><br><br>
        <input type="text" name="title" placeholder="Job Title" required><br><br>
        <input type="text" name="skills" placeholder="Skills (comma separated)" required><br><br>
        <button type="submit" class="add-btn">Add Employee</button>
    </form>
</div>
@endsection