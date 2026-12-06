<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
require_once "vendor/autoload.php";

$errors = [];
$data = [];
 
if (empty($_POST['name'])) {
    $errors['name'] = 'Name is required.';
}


if (empty($_POST['phone'])) {
    $errors['phone'] = 'Phone is required.';
}elseif(!preg_match("/^[0-9]{10}+$/", $_POST['phone'])) {
   $errors['phone'] = 'Enter Valid Phone No';
}



if (!empty($errors)) {
    $data['success'] = false;
    $data['errors'] = $errors;
} else {
    
    $mail = new PHPMailer(true);
    $mail->SMTPDebug = 2;                               
    
    $mail->isSMTP();      
    $mail->SMTPAuth = true;
    $mail->Host = "mail.m3mgolf-hills.in";
    $mail->Username = "sendmail@m3mgolf-hills.in";              
    $mail->Password = "naseem@2024";
    $mail->Port = 587;                     
    
    $mail->From = "sendmail@m3mgolf-hills.in";
    $mail->FromName = "M3M GOLF HILLS GURGAON NEW INQUIRY";
    $mail->addAddress("shalinigugnani22@gmail.com", "M3M GOLF HILLS GURGAON NEW INQUIRY"); 
    $mail->AddCC('rajanraheja09@gmail.com', 'M3M GOLF HILLS GURGAON NEW INQUIRY');
    $mail->isHTML(true);
    $mail->Subject = "M3M Golf Hills Sector 79 New Inquiry";
    $message = '<html><body>';
    $message .= '<table rules="all" style="border-color: #666;" cellpadding="10">';
    $message .= "<tr style='background: #eee;'><td colspan='2'><strong>".$site['title']."</strong> </td></tr>";
    $message .= "<tr><td><strong>Name:</strong> </td><td>" . $_POST['name']. "</td></tr>";
    $message .= "<tr><td><strong>Email:</strong> </td><td>" . $_POST['email'] . "</td></tr>";
    $message .= "<tr><td><strong>Phone:</strong> </td><td>" . $_POST['phone'] . "</td></tr>";
    if(!empty( $_POST['message'])){
        $message .= "<tr><td><strong>Message:</strong> </td><td>" . $_POST['message'] . "</td></tr>";
    }
    $message .= "</table>";
    $message .= "</body></html>";
    $mail->Body = $message;
    $mail->send();
    //echo "Mailer Error: " . $mail->ErrorInfo;
    $data['success'] = true;
    $data['message'] = 'Enquery Submited Successfully!';
}

//die;
header("Location: thank-you.html");
?>