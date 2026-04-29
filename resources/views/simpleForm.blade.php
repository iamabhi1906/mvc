<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Form</title>
</head>

<body>
    <form method="POST" action="/submit-form">
        @csrf
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" value={{ old('name') }}>
        <br><br>
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" value={{ old('email') }}>
        <br><br>
        <button type="submit">Submit</button>
    </form>
</body>

</html>