<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Electricity Bill Form</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <!-- Modal (always visible) -->
    <div id="billModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h2>Electricity Bill Computation</h2>

            <form action="{{ route('bill.compute') }}" method="POST">
                @csrf
                <label>Customer Name</label>
                <input type="text" name="name" required>

                <label>Customer Type</label>
                <select name="type" required>
                    <option value="Lifeline">Lifeline</option>
                    <option value="Regular">Regular</option>
                    <option value="Commercial">Commercial</option>
                </select>

                <label>Consumption (kWh)</label>
                <input type="number" name="consumption" required>

                <button type="submit">Compute Bill</button>
            </form>
        </div>
    </div>

    <script>
        function closeModal() {
            document.getElementById('billModal').style.display = 'none';
        }
        // Optional: click outside modal to close
        window.onclick = function(event) {
            let modal = document.getElementById('billModal');
            if (event.target === modal) {
                closeModal();
            }
        }
    </script>
</body>
</html>
