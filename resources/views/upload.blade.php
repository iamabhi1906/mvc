<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload File</title>
</head>

<body>
    <form method="POST" action="/upload-file" enctype="multipart/form-data">
        @csrf
        <label for="file">Select file:</label>
        <input type="file" id="file" name="file" accept="image/jpeg">
        <br><br>
        <button type="submit">Upload</button>
    </form>
</body>

</html>