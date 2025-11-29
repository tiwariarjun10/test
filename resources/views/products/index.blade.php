<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <form action="{{ route('products.index') }}" method="GET">
        <input type="text" name="search" placeholder="search products here.."
        value="{{ request('search') }}" >
        <button type="submit">Search</button>
        {{ $products->links() }}
    </form>
</body>
</html>