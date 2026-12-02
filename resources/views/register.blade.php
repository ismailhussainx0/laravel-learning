<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
</head>
<body>

    <h2>Student Registration</h2>

    <form action="/student/register" method="POST">

    @csrf

        <label>Student Name:</label>

        <input type="text" name="student_name">

        @error('student_name')
            <p>{{ $message }}</p>
        @enderror
        
        <input type="email" name="student_email">

        @error('student_email')
            <p>{{$message}}</p>
        @enderror
        
        <input type="number" name="student_age">

        @error('student_age')
            <p>{{$message}}</p>
        @enderror

        <button type="submit">Register</button>

    </form>

</body>
</html>