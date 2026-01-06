<?php
// Start the session
session_start();

include 'db-connection.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'vendor/autoload.php';

//ensure user is logged in
/*if (!isset($_SESSION['user_matric'])) {
    header('Location: login.php');
    exit();
}*/
$_SESSION['user_id'] = 18; //TEST
$userId = $_SESSION['user_id'];

// Debugging: Check the user ID
if (!isset($userId)) {
    die("User  ID is not set in the session.");
}
// Fetch user information from the database
$stmt = $conn->prepare("SELECT name, email FROM users WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

// Check if the query returned any results
if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
} else {
    die("User  not found.");
}
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta charset="utf-8">
        <link rel="stylesheet" href="style.css">

        <title>
            Profile
        </title>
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
            <h2>User Profile</h2>
            <h3>Name:</h3><br>
            <p class="display"><strong><?php echo htmlspecialchars($user['name']); ?></strong>
                <img src="/Image/pencil.png" alt="edit name" class="edit-icon" data-field="name"></p>
            <h3>Email:</h3><br>
            <p class="display"><?php echo htmlspecialchars($user['email']); ?>
                <img src="/Image/pencil.png" alt="edit email" class="edit-icon" data-field="email"></p>
            <p class="display">Password&nbsp;<img src="/Image/pencil.png" alt="edit password" class="edit-icon" data-field="password"></p>
            <div class="logout-container">
                <a href="login.php" class="logout-btn">Log Out</a>
            </div>
        </div>
<!--EDIT FORM-->
<!-- EDIT FORM -->
        <div id="edit-modal" class="modal">
            <div class="modal-content">
                <span class="close" id="close-modal">&times;</span>
                <h2 id="modal-title">Edit Information</h2>
                <form id="edit-form">
                    <label id="field-label" for="edit-field"></label>
                    <input type="text" id="edit-field" name="value">
                    <input type="hidden" id="field-name" name="field"> <!-- Hidden field to store field name -->
                    <button type="submit" id="save-btn">Save</button>
                </form>
            </div>
        </div>

        <!--START OF UPDATE-->
        <script>
            const editIcons = document.querySelectorAll('.edit-icon');
            const modal = document.getElementById('edit-modal');
            const overlay = document.createElement('div'); // Create overlay element
            overlay.classList.add('modal-overlay');
            document.body.appendChild(overlay);

            const closeModal = document.getElementById('close-modal');
            const modalTitle = document.getElementById('modal-title');
            const fieldLabel = document.getElementById('field-label');
            const editField = document.getElementById('edit-field');
            const fieldName = document.getElementById('field-name');
            const editForm = document.getElementById('edit-form');
           
            function validateName(name) {
                // Name should contain only letters, spaces, or hyphens, and be 2-50 characters long
                const nameRegex = /^[a-zA-Z\s-]{2,50}$/;
                return nameRegex.test(name);
            }
            function validateEmail(email) {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                return emailRegex.test(email);
            }
            function validatePassword(password) {
                const passRegex = /^(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[a-zA-Z]).{8,}$/;
                return passRegex.test(password);
            }
            // Open modal for specific field
            editIcons.forEach(icon => {
                icon.addEventListener('click', (event) => {
                    const field = event.target.getAttribute('data-field'); // Get the field name
                    modal.style.display = 'block';
                    overlay.style.display = 'block';

                    // Configure modal based on the field clicked
                    if (field === 'name') {
                        modalTitle.innerText = 'Edit Name';
                        fieldLabel.innerText = 'Name:';
                        editField.type = 'text';
                        editField.value = document.querySelector('.inner-container strong').innerText;
                    } else if (field === 'email') {
                        modalTitle.innerText = 'Edit Email';
                        fieldLabel.innerText = 'Email:';
                        editField.type = 'email';
                        editField.value = document.querySelector('.inner-container .display').innerText.trim();
                    } else if (field === 'password') {
                        modalTitle.innerText = 'Edit Password';
                        fieldLabel.innerText = 'Password:';
                        editField.type = 'password';
                        editField.value = ''; // Leave blank for password
                    }

                    // Set the hidden input field value
                    fieldName.value = field;
                });
            });

            // Close modal
            closeModal.addEventListener('click', () => {
                modal.style.display = 'none';
                overlay.style.display = 'none';
            });

            // Submit the form
            editForm.addEventListener('submit', (event) => {
                event.preventDefault(); // Prevent form from reloading the page
                const field = fieldName.value; // Field being edited (e.g., name or email)
                const value = editField.value.trim(); // Trimmed input value
                
                if (field === 'name' && !validateName(value)) {
                    alert('Invalid name. Please enter a valid name (letters, spaces, or hyphens, 2-50 characters).');
                    return;
                }
                if (field === 'email' && !validateEmail(value)){
                    alert('Invalid email. Please enter a valid email address (e.g., user@example.com).');
                    return;
                }
                if (field === 'password' && !validatePassword(value)){
                    alert('Invalid password. Please enter a valid password (at least 8 characters, including uppercase and special character)');
                    return ;
                }
                //if valid send data
                const formData = new FormData(editForm);
                // Send data to the server
                fetch('update-user.php', {
                    method: 'POST',
                    body: formData
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('Information updated successfully!');
                            modal.style.display = 'none';
                            overlay.style.display = 'none';
                            const updatedValue = editField.value;
                            if (fieldName.value === 'name') {
                                document.querySelector('.inner-container strong').innerText = updatedValue;
                            } else if (fieldName.value === 'email') {
                                document.querySelector('.inner-container .display').innerText = updatedValue;
                            }
                            modal.style.display = 'none';
                            overlay.style.display = 'none';
                        } else {
                            alert('Error: ' + data.message);
                        }
                    })
                    .catch(error => console.error('Error:', error));
            });
        </script> 
        <!--END OF UPDATE-->

    </body>
</html>
