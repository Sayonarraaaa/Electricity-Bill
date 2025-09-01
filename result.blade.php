<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bill Result</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div id="billResult" class="modal">
        <div class="modal-content">
            <!-- Close button (back to form) -->
            <a href="{{ url('/') }}" class="close">&times;</a>


            <h2>Electricity Bill Result</h2>

            <div class="result-box">
                <p><strong>Customer Name:</strong> {{ $customerName }}</p>
                <p><strong>Customer Type:</strong> {{ $customerType }}</p>
                <p><strong>Consumption:</strong> {{ $consumption }} kWh</p>
                <p><strong>Base Bill:</strong> ₱{{ number_format($baseBill, 2) }}</p>
                <hr>
                <p><strong>Total Bill:</strong> ₱{{ number_format($totalBill, 2) }}</p>
            </div>

            <!-- Compute Again button (redirects to bill form) -->
            <a href="{{ url('/') }}">
                 <button type="button">Compute Again</button>
            </a>
        </div>
    </div>
</body>
</html>
