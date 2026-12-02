<!DOCTYPE html>
<html>
<head>
    <title>Inventory</title>
</head>
<body>
    <h1>Inventory Items</h1>

    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Quantity</th>
            <th>Price</th>
        </tr>
        @foreach ($items as $item)
            <tr>
                <td>{{ $item['id'] }}</td>
                <td><a href="/items/{{ $item['id'] }}">{{ $item['name'] }}</a></td>
                <td>{{ $item['quantity'] }}</td>
                <td>₱{{ number_format($item['price']) }}</td>
            </tr>
        @endforeach
    </table>
</body>
</html>