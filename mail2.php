<?php
  
    // Only process POST reqeusts.
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Get the form fields and remove whitespace.
         $enquiry = trim($_POST["floating_enquiry_type"]);
        $name = strip_tags(trim($_POST["floating_first_name"]));
		$name = str_replace(array("\r","\n"),array(" "," "),$name);
         $last_name = trim($_POST["floating_last_name"]);
    $phone = trim($_POST["floating_phone"]);
        $email = filter_var(trim($_POST["floating_email"]), FILTER_SANITIZE_EMAIL);
       $message = trim($_POST["floating_brief"]);

        // Check that data was sent to the mailer.
        if ( empty($name) OR empty($email) OR !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            // Set a 400 (bad request) response code and exit.
            http_response_code(400);
            echo "Please complete the form and try again.";
            exit;
        }

        // Set the recipient email address.
        // FIXME: Update this to your desired email address.
        $recipient = "info@thegables.co.sz";

        // Set the email subject.
        $subject = "Enquiry Email From $name";

        // Build the email content.
        $email_content = "Name: $name\n";
        $email_content .= "Email: $email\n\n";
        $email_content .= "Subject: $enquiry\n\n";
        $email_content .= "Message:\n$message\n";

        // Build the email headers.
        $email_headers = "From: $name <$email>";

        // Send the email.
        if (mail($recipient, $subject, $email_content, $email_headers)) {
            // Set a 200 (okay) response code.
            http_response_code(200);
            // echo "Thank You! Your message has been sent.";
            // header("Location: index.html");
            // exit();
            echo json_encode(["status" => "success", "message" => "Thank you! Your message has been sent Successfully.."]);
      
        
            
        } else {
            // Set a 500 (internal server error) response code.
            http_response_code(500);
            // echo "Oops! Something went wrong and we couldn't send your message.";
            echo json_encode(["status" => "error", "message" => "Oops! Something went wrong and we couldn't send your message."]);
        }

    } else {
        // Not a POST request, set a 403 (forbidden) response code.
        http_response_code(403);
        // echo "There was a problem with your submission, please try again.";
        echo json_encode(["status" => "error", "message" => "There was a problem with your submission, please try again."]);
    }

?>
