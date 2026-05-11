<!DOCTYPE html>
<html>
<head>
    <title>Product Listing</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="container">

    <h1>Products</h1>

    <form method="GET" class="filters">

        <input type="text" name="search" placeholder="Search product...">

        <select name="category">
            <option value="">All Categories</option>

            @foreach($categories as $cat)
                <option value="{{ $cat }}">{{ $cat }}</option>
            @endforeach

        </select>

        <select name="sort">
            <option value="">Sort Price</option>
            <option value="asc">Low to High</option>
            <option value="desc">High to Low</option>
        </select>

        <button type="submit">Apply</button>

    </form>

    <div class="grid">

        @foreach($products as $product)

        <div class="card">

            <img src="{{ $product['image'] }}">

            <h3>{{ $product['title'] }}</h3>

            <p class="price">${{ $product['price'] }}</p>

            <p class="category">{{ $product['category'] }}</p>

        </div>

        @endforeach

    </div>

</div>

</body>
</html>