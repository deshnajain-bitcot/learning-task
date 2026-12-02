
<?php

        // Initialize Variables
        $name = "";
        $email = "";
        $message = "";

        $nameError = "";
        $emailError = "";
        $messageError = "";

        $success = "";


        // Handle Form Submission
        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            $name = trim($_POST["name"] ?? "");
            $email = trim($_POST["email"] ?? "");
            $message = trim($_POST["message"] ?? "");


            // Validate Name
            if ($name == "") {
                $nameError = "Name is required";
            }


            // Validate Email
            if ($email == "") 
            {
                $emailError = "Email is required";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) 
            {
                $emailError = "Invalid email address";
            }


            // Validate Message
            if ($message == "") 
                {
                $messageError = "Message is required";
            }


            // Check All Errors
            if ($nameError == "" && $emailError == "" && $messageError == "") 
                {
                $success = "Thank you! Your enquiry has been submitted.";
            }
        }

        require_once __DIR__ . '/header.php';

        ?>

        <h2>Enquiry Form</h2>

        <?php if ($success != "") : ?>
            <p><?php echo htmlspecialchars($success); ?></p>
        <?php endif; ?>

        <form method="POST">

            <!-- Name -->
            <label>Name:</label><br>

            <input type="text" name="name"
                value="<?php echo htmlspecialchars($name); ?>">

            <p><?php echo htmlspecialchars($nameError); ?></p>


            <!-- Email -->
            <label>Email:</label><br>

            <input type="text" name="email"
                value="<?php echo htmlspecialchars($email); ?>">

            <p><?php echo htmlspecialchars($emailError); ?></p>


            <!-- Message -->
            <label>Message:</label><br>

            <textarea name="message"><?php echo htmlspecialchars($message); ?></textarea>

            <p><?php echo htmlspecialchars($messageError); ?></p>


            <button type="submit">Submit</button>

        </form>

        <?php

        require_once __DIR__ . '/footer.php';

?>
