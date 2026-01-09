<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>student portal</title>
</head>
<body>
    <h1>student list</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Email</th>
                <th>Course</th>
                <th>Year</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
                <tr>
                    <td>{{ $user['id'] }}</td>
                    <td>{{ $user['user'] }}</td>
                    <td>{{ $user['email'] }}</td>
                    <td>{{ $user['course'] }}</td>
                    <td>{{ $user['year'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    </ul>


</body>
</html>