<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>New Gadget Notification</title>
</head>
<body>
    <h2>Hello!</h2>
    <p>We just added a new gadget to our shop:</p>

    <ul>
        <li><strong>Model Name:</strong> {{ $gadget->name }}</li>
        <li><strong>Type:</strong> {{ $gadget->type }}</li>
        <li><strong>Brand:</strong> {{ $gadget->brand }}</li>
        <li><strong>Price:</strong> ${{ number_format($gadget->price, 2) }}</li>
        <li><strong>Available:</strong> {{ $gadget->available ? 'Yes' : 'No' }}</li>
    </ul>

    <p>Check it out in our shop now!</p>
</body>
</html>
