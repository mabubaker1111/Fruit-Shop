<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Order Confirmation</title>
</head>
<body>
    <h2>Thank You for Your Order!</h2>

    <p>Hello {{ $orderDetails['user_name'] }},</p>

    <p>We’ve received your order successfully. Here are the details:</p>

    <table border="1" cellpadding="8" cellspacing="0" style="border-collapse: collapse;">
        <tr>
            <th>Product</th>
            <td>{{ $orderDetails['product_name'] }}</td>
        </tr>
        <tr>
            <th>Price</th>
            <td>${{ $orderDetails['price'] }}</td>
        </tr>
        <tr>
            <th>Quantity</th>
            <td>{{ $orderDetails['quantity'] }}</td>
        </tr>
        <tr>
            <th>Total</th>
            <td>${{ $orderDetails['total'] }}</td>
        </tr>
        <tr>
            <th>Order Date</th>
            <td>{{ $orderDetails['created_at'] }}</td>
        </tr>
    </table>

    <p style="margin-top: 20px;">We’ll notify you once your order is shipped!</p>

    <p>Regards,  
    <strong>FruitStore Team</strong></p>
</body>
</html>
