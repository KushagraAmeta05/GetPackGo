<?php
    include './menu.php';
    include './template.html';

    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;

    require '../phpmailer/src/Exception.php';
    require '../phpmailer/src/PHPMailer.php';
    require '../phpmailer/src/SMTP.php';

    if(isset($_POST["Submit"])) {
        $_SESSION["email"] = $_POST["email"];

        // require 'vendor/autoload.php';

        $mail = new PHPMailer(true);
        $email = $_POST["email"];
        
            try {
                    $mail->isSMTP();                                           
                    $mail->Host       = 'smtp.gmail.com';                   
                    $mail->SMTPAuth   = true;                               
                    $mail->Username   = 'dashinga828180@gmail.com';                  
                    $mail->Password   = 'keiihotcocshyhje';                               
                    $mail->SMTPSecure = 'ssl';            
                    $mail->Port       = 465;
                    $mail->setFrom('dashinga828180@gmail.com', 'GetPackGo');
                    $mail->addAddress("$email");   
                    $mail->isHTML(true);   
                    $mail->Subject = 'We have received your message at GetPackGo';
                    $mail->Body    = '<body style="font-family: Arial, sans-serif;">

                        <div style="max-width: 600px; margin: 0 auto; padding: 20px; background-color: #EFECEC; border: 1px solid #ddd;">
                            <h2 style="color: #333;">We have received your message</h2>
                            <p style="text-align: center; margin-top: 30px;">
                                Thank you for reaching out to GetPackGo. We will reach out to you soon.
                                Your message to us: '.$_POST['msg'].'
                            </p>
                            <p style="color: #555;">If you did not contacted us, you can ignore this email.</p>
                            <p style="color: #555;">Thank you,<br>GetPackGo</p>
                        </div>

                    </body>';
                    $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

                    $mail->send();
                    echo "<script>alert('Message has been sent')</script>";

                } catch (Exception $e) {
                    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
                }
            }
        // }
?>

<html>
<head>
    <title>GetPackGo | Contact Us</title>
    <style>
        body {
            background: #007bff;
            background: linear-gradient(to right, #0062E6, #33AEFF);
        }

        .bg-image {
            background-image: url('https://source.unsplash.com/kKvQJ6rK6S4/660x1000');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
    </style>
</head>
<body>
<div class="container-fluid px-5 my-5">
  <div class="row justify-content-center">
    <div class="col-xl-10">
      <div class="card border-0 rounded-3 shadow-lg overflow-hidden">
        <div class="card-body p-0">
          <div class="row g-0">
            <div class="col-sm-6 d-none d-sm-block bg-image"></div>
            <div class="col-sm-6 p-4">
              <div class="text-center">
                <div class="h3 fw-light">Contact Form</div>
                <p class="mb-4 text-muted">Split layout contact form</p>
              </div>

              <form id="contactForm" action="" method="POST" data-sb-form-api-token="API_TOKEN">

                <!-- Name Input -->
                <div class="form-floating mb-3">
                  <input class="form-control" id="name" type="text" name="name" placeholder="Name" data-sb-validations="required" />
                  <label for="name">Name</label>
                  <div class="invalid-feedback" data-sb-feedback="name:required">Name is required.</div>
                </div>

                <!-- Email Input -->
                <div class="form-floating mb-3">
                  <input class="form-control" id="emailAddress" type="email" placeholder="Email Address" name="email" data-sb-validations="required,email" />
                  <label for="emailAddress">Email Address</label>
                  <div class="invalid-feedback" data-sb-feedback="emailAddress:required">Email Address is required.</div>
                  <div class="invalid-feedback" data-sb-feedback="emailAddress:email">Email Address Email is not valid.</div>
                </div>

                <!-- Message Input -->
                <div class="form-floating mb-3">
                  <textarea class="form-control" id="message" type="text" placeholder="Message" name="msg" style="height: 10rem;" data-sb-validations="required"></textarea>
                  <label for="message">Message</label>
                  <div class="invalid-feedback" data-sb-feedback="message:required">Message is required.</div>
                </div>

                <!-- Submit success message -->
                <div class="d-none" id="submitSuccessMessage">
                  <div class="text-center mb-3">
                    <div class="fw-bolder">Form submission successful!</div>
                    <p>To activate this form, sign up at</p>
                    <a href="https://startbootstrap.com/solution/contact-forms">https://startbootstrap.com/solution/contact-forms</a>
                  </div>
                </div>

                <!-- Submit error message -->
                <div class="d-none" id="submitErrorMessage">
                  <div class="text-center text-danger mb-3">Error sending message!</div>
                </div>

                <!-- Submit button -->
                <div class="d-grid">
                  <button class="btn btn-primary btn-lg" id="submitButton" type="submit" name="Submit" value="Submit">Submit</button>
                </div>
              </form>
              <!-- End of contact form -->

            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
</div>
<?php
    include './footer.php';
?>
</body>
</html>
