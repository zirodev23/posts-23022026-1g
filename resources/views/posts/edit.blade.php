<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Edit post with {{ $singlePost->id }}</h1>

    <form action="/posts/{{ $singlePost->id }}/update" method="post">
        @csrf
        @method('PUT')

        <div>
            <label for="title">Virsraksts</label>
            <input type="text" name="title" id="title" value="{{ $singlePost->title }}" />
        </div>
        <div>
            <label for="content">Saturs</label>
            <textarea name="content" id="content">{{ $singlePost->content }}</textarea>
        </div>
        <div>
            <input type="submit" value="Atjaunot" />
        </div>
    </form>
</body>
</html>