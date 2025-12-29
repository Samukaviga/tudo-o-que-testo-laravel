<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produtos</title>
</head>

<body>



    <ul>
        <li>Produto A</li>
        <li>Produto B</li>
          @foreach ($products as $product)
            <li>{{ $product->title }}</li>
        @endforeach
    </ul>






</body>

</html>