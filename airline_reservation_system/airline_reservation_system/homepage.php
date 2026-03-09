<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Airline Reservation</title>
    <style>
        body {
            background-image: url("C:\Users\user\Downloads\pexels-pixabay-46148.jpg");
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        header {
            background-color: #1e90ff;
            color: white;
            text-align: center;
            padding: 20px;
            font-size: 24px;
        }
        .container {
            margin: 50px auto;
            width: 90%;
            max-width: 800px;
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        .form-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input, select {
            padding: 5px;
            font-size: 14px;
            border: 1px solid #ccc;
            border-radius: 5px;
            width: auto;
        }
        button {
            padding: 5px 10px;
            font-size: 14px;
            background-color: #1e90ff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background-color: #0073e6;
        }
        .flight-details table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .flight-details th, .flight-details td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .flight-details th {
            background-color: #1e90ff;
            color: white;
        }
        .enquiry-section {
            text-align: center;
            margin-top: 20px;
        }
        .form-row .search-button {
            align-self: flex-end;
            margin-left: auto;
        }
    </style>
</head>
<body>
    <header>
        Airline Reservation System
    </header>
    <div class="container">
        <form method="POST">
            <div class="form-row">
                <div>
                    <label for="from">From:</label>
                    <select id="from" name="from">
                        <option value="select">Select Departure</option>
                        <option value="Hyderabad">Hyderabad</option>
                        <option value="Delhi">Delhi</option>
                        <option value="Bangalore">Bangalore</option>
                        <option value="Vizag">Vizag</option>
                        <option value="Goa">Goa</option>
                        <option value="Mumbai">Mumbai</option>
                    </select>
                </div>
                <div>
                    <label for="to">To:</label>
                    <select id="to" name="to">
                        <option value="select">Select Destination</option>
                        <option value="Hyderabad">Hyderabad</option>
                        <option value="Delhi">Delhi</option>
                        <option value="Bangalore">Bangalore</option>
                        <option value="Vizag">Vizag</option>
                        <option value="Goa">Goa</option>
                        <option value="Mumbai">Mumbai</option>
                    </select>
                </div>
                <div>
                    <label for="date">Date:</label>
                    <input type="date" id="date" name="date">
                </div>
                <div>
                    <label for="ticket-type">Ticket Type:</label>
                    <select id="ticket-type" name="ticket-type">
                        <option value="select">Select</option>
                        <option value="normal">Normal</option>
                        <option value="emergency">Emergency</option>
                    </select>
                </div>
                <div class="search-button">
                    <button type="submit" name="search">Search Flights</button>
                </div>
            </div>
        </form>

        <?php
        if (isset($_POST['search'])) {
            $from = $_POST['from'];
            $to = $_POST['to'];
            $date = $_POST['date'];
            $ticketType = $_POST['ticket-type'];

            if ($from === "select" || $to === "select" || $from === $to) {
                echo "<p>Please select valid and different locations for 'From' and 'To'!</p>";
            } elseif (empty($date)) {
                echo "<p>Please select a date!</p>";
            } elseif ($ticketType === "select") {
                echo "<p>Please select a valid ticket type!</p>";
            } else {
                // Database connection
                // Database connection
                $conn = pg_connect("host=localhost dbname=airline user=postgres password=team11");

// Check connection
if (!$conn) {
    die("Connection failed: " . pg_last_error());
}

$sql = "SELECT * FROM flight_detials WHERE departure = '$from' AND destination = '$to' AND date = '$date' AND ticket_type = '$ticketType'";
$result = pg_query($conn, $sql);

if ($result && pg_num_rows($result) > 0) {
    echo "<div id='flight-results' class='flight-details'>
            <h3>Available Flights</h3>
            <table>
                <thead>
                    <tr>
                        <th>Flight Name</th>
                        <th>Flight ID</th>
                        <th>Arrival Time</th>
                        <th>Destination Time</th>
                        <th>Price</th>
                    </tr>
                </thead>
                <tbody>";
    while ($row = pg_fetch_assoc($result)) {
        echo "<tr>
                <td>{$row['flight_name']}</td>
                <td>{$row['flight_id']}</td>
                <td>{$row['arrival_time']}</td>
                <td>{$row['destination_time']}</td>
                <td>{$row['price']}</td>
              </tr>";
    }
    echo "</tbody></table></div>";
} else {
    echo "<p>No flights available for the selected criteria.</p>";
}

pg_close($conn);

            }
        }
        ?>
    </div>
</body>
</html>
