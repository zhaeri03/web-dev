<?php
include 'db-connection.php';

//fetch trip data
$sql = "SELECT id,boarding_code, departure_date, departure_location, arrival_location FROM trips";
$result = $conn->query($sql);
?>
?>


<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>My Trip</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
    <div class="topnav">
        <div class="logo">
            <a href="dashboard.php"><img src="/Image/ktmlogo.png" alt="KMTB Logo"></a>
        </div>
        <span class="icon" id="menuIcon">☰</span>
    </div>
    <div class="dropdown" id="dropdownMenu">
        <h3>My Account</h3>
        <a href="profile-user.php">User Profile</a>
        <a href="profile-ticket.php">My bookings</a>
        <h3>Menu</h3>
        <a href="dashboard.php">Home</a>
        <a href="#">Book Ticket</a>
    </div>
    <script>
        const menuIcon = document.getElementById('menuIcon');
        const dropdownMenu = document.getElementById('dropdownMenu');

        menuIcon.addEventListener('click', () => {
            menuIcon.classList.toggle('active');
            dropdownMenu.style.display = menuIcon.classList.contains('active') ? 'block' : 'none';
        });

        // Close the dropdown if clicked outside
        window.addEventListener('click', (event) => {
            if (!menuIcon.contains(event.target) && !dropdownMenu.contains(event.target)) {
                menuIcon.classList.remove('active');
                dropdownMenu.style.display = 'none';
            }
        });
    </script>
    <div class="inner-container">
        <h2 class="container">My Booking</h2>
        <p>Please check-in to obtain a digital pass & qualify for default for free</p>

        <form action="checkin.php" method="POST">
            <label for="boarding_code" id="text">Enter Boarding Code:</label>
            <input type="text" id="boarding_code" name="boarding_code" placeholder="A1XXXXX, A2XXXXX" required>
            <br>
            <label for="departure_date" id="text">Departure Date:</label>
            <input type="date" id="departure_date" name="departure_date" required>
            <br>
            <div class="checkin-container">
                <button type="submit" class="checkin-btn">Check-in</button>

            </div>
        </form>
            <h2 style="background-color:yellow">Your Trips</h2>
        <table>
    <tbody>
        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                //convert the date to the desired format (for easy look)
                $formatted_date = date("d M Y, h:i A", strtotime($row['departure_date']));
                echo "
                <tr>
                    <th>Boarding Code</th>
                    <td>{$row['boarding_code']}</td>
                </tr>
                <tr>
                    <th><img src='/Image/date.png' alt='calendar'></th>
                    <td>{$formatted_date}</td>
                </tr>
                <tr>
                    <th><img src='/Image/depart.png' alt='Departure Icon'></th>
                    <td>{$row['departure_location']}</td>
                </tr>
                <tr>
                    <th><img src='/Image/arrival.png' alt='Arrival icon'></th>
                    <td>{$row['arrival_location']}</td>
                    <td><button class='view-details' data-id='{$row['id']}'>View</button></td>
                </tr>
                <tr>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='2'>No trips found</td></tr>";
        }
        $conn->close();
        ?>
    </tbody>
</table>

        </div>  
    
    </div>
<!------------MODAL FOR VIEW--------------->
    <div id="view-modal" class="modal">
         <div class="modal-content">
            <span class="close" id="close-modal">&times;</span>
                <h2 id="modal-title">Trip Information</h2>
                    <div id="trip-details"></div>
        </div>
    </div>
    <script>
        const viewButtons = document.querySelectorAll('.view-details');
        const modal = document.getElementById('view-modal');
        const overlay = document.createElement('div'); // Create overlay element
        overlay.classList.add('modal-overlay');
        document.body.appendChild(overlay);
        const closeModal = document.getElementById('close-modal');
        const tripDetails = document.getElementById('trip-details');

        // Event listener to show the modal when "View" button is clicked
        viewButtons.forEach(button => {
            button.addEventListener('click', (event) => {
                const tripId = event.target.getAttribute('data-id'); // Get the trip ID
                // Fetch trip details from the database
                fetch(`get-trip-details.php?id=${tripId}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            //display trip details in the modal
                            //convert the date to the desired format
                            const departureDate = new Date(data.trip.departure_date);
                            const formattedDate = departureDate.toLocaleString('en-GB', {
                                day: '2-digit',
                                month: 'short',
                                year: 'numeric',
                                hour: '2-digit',
                                minute: '2-digit',
                                hour12: true,
                            });
                            tripDetails.innerHTML = `
                                <p><strong>Boarding Code:</strong> ${data.trip.boarding_code}</p>
                                <p><strong>Departure Date:</strong> ${formattedDate}</p>
                                <p><strong>Departure Location:</strong> ${data.trip.departure_location}</p>
                                <p><strong>Arrival Location:</strong> ${data.trip.arrival_location}</p>
                                <p><strong>Platform:</strong> ${data.trip.platform}</p>
                                <p><strong>Seat No:</strong> ${data.trip.seat_no}</p>
                            `;
                            // Open the modal
                            modal.style.display = 'block';
                            overlay.style.display = 'block';
                        } else {
                            alert('Error fetching trip details.');
                        }
                    })
                    .catch(error => console.error('Error:', error));
            });
        });

        // Close the modal
        closeModal.addEventListener('click', () => {
            modal.style.display = 'none';
            overlay.style.display = 'none';
        });
    </script>
        

    </body>

</html>