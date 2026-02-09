<h2>Thank you for your order, {{ $orderDetails['user_name'] }}!</h2>
<p>Here are your order details:</p>
<ul>
    @foreach($orderDetails['items'] as $item)
        <li>{{ $item['name'] }} (x{{ $item['quantity'] }}) - ${{ $item['price'] * $item['quantity'] }}</li>
    @endforeach
</ul>
<p><strong>Total: ${{ $orderDetails['total'] }}</strong></p>
<p>Date: {{ $orderDetails['date'] }}</p>
<p>We’ll notify you once your order is shipped.</p>
