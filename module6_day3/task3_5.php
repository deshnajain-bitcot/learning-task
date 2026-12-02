<?php
        $name = "";
        $email = "";
        $message = "";

        $nameError = "";
        $emailError = "";
        $messageError = "";

        $success = "";

        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            $name = trim($_POST["name"] ?? "");
            $email = trim($_POST["email"] ?? "");
            $message = trim($_POST["message"] ?? "");

            if ($name == "")
           {
                $nameError = "Name is required";
            }

            if ($email == "") 
            {
                $emailError = "Email is required";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $emailError = "Invalid email address";
            }

            if ($message == "")
            {
                $messageError = "Message is required";
            }

            if ($nameError == "" && $emailError == "" && $messageError == "") 
            {
                $success = "Thank you! Your enquiry has been submitted.";
            }
        }
        ?>

        <h2>Enquiry Form</h2>

        <?php if ($success != "") : ?>
            <p><?php echo htmlspecialchars($success); ?></p>
        <?php endif; ?>

        <form method="POST">

            <label>Name:</label><br>
            <input type="text" name="name"
                value="<?php echo htmlspecialchars($name); ?>">
            <p><?php echo $nameError; ?></p>

            <label>Email:</label><br>
            <input type="text" name="email"
                value="<?php echo htmlspecialchars($email); ?>">
            <p><?php echo $emailError; ?></p>

            <label>Message:</label><br>
            <textarea name="message"><?php echo htmlspecialchars($message); ?></textarea>
            <p><?php echo $messageError; ?></p>

            <button type="submit">Submit</button>

        </form>