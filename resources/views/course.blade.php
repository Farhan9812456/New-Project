<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
     <a href="{{route('display_home')}}"> ADD STUDENT</a>
    <br><br>
    <a href="{{route('display_data')}}"> Show Students </a>
    <br><br>
     <a href="{{route('display_courses')}}"> Show Courses </a>
     <br><br>

    <form action="{{route('course')}}" method="post">
        @csrf
        <label for="">Enter Course Name</label>
        <input type="text" name="course_name" id="">
        <br>
        <br>
        <input type="submit" value="Submit Now">
    </form>
</body>
</html>