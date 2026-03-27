<?php
if(isset($_POST['email'])) {
 
    // EDIT THE 2 LINES BELOW AS REQUIRED
    $email_to = "hanslacej@hotmail.com";
    $email_subject = "E-Mail i derguar nga faqja Fizio-Mobil";
 
    function died($error) {
        // your error code can go here
        echo "Na vjen keq, por ka problem me dergimin. ";
        echo "Keto probleme jane si me poshte.<br /><br />";
        echo $error."<br /><br />";
        echo "Ju lutem kthehuni dhe kontrolloni perseri !<br /><br />";
        die();
    }
 
 
    // validation expected data exists
    if(!isset($_POST['first_name']) ||
        !isset($_POST['last_name']) ||
        !isset($_POST['email']) ||
        !isset($_POST['telephone']) ||
        !isset($_POST['comments'])) {
        died('Na vjen keq, por ka problem me dergimin.');       
    }
 
     
 
    $first_name = $_POST['first_name']; // required
    $last_name = $_POST['last_name']; // required
    $email_from = $_POST['email']; // required
    $telephone = $_POST['telephone']; // not required
    $comments = $_POST['comments']; // required
 
    $error_message = "";
    $email_exp = '/^[A-Za-z0-9._%-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,4}$/';
 
  if(!preg_match($email_exp,$email_from)) {
    $error_message .= 'Adresa e E-Mailit qe derguat nuk eshte e vlefshme!<br />';
  }
 
    $string_exp = "/^[A-Za-z .'-]+$/";
 
  if(!preg_match($string_exp,$first_name)) {
    $error_message .= 'Emri nuk eshte i vlefshem!<br />';
  }
 
  if(!preg_match($string_exp,$last_name)) {
    $error_message .= 'Mbiemri nuk eshte i vlefshem!<br />';
  }
 
  if(strlen($comments) < 2) {
    $error_message .= 'Mesazhi nuk eshte i vlefshem!<br />';
  }
 
  if(strlen($error_message) > 0) {
    died($error_message);
  }
 
    $email_message = "Mesazhi.\n\n";
 
     
    function clean_string($string) {
      $bad = array("content-type","bcc:","to:","cc:","href");
      return str_replace($bad,"",$string);
    }
 
     
 
    $email_message .= "Emri: ".clean_string($first_name)."\n";
    $email_message .= "Mbiemri: ".clean_string($last_name)."\n";
    $email_message .= "Email: ".clean_string($email_from)."\n";
    $email_message .= "Telefon: ".clean_string($telephone)."\n";
    $email_message .= "Mesazhi: ".clean_string($comments)."\n";
 
// create email headers
$headers = 'From: '.$email_from."\r\n".
'Reply-To: '.$email_from."\r\n" .
'X-Mailer: PHP/' . phpversion();
@mail($email_to, $email_subject, $email_message, $headers);  
?>
 
<!-- include your own success html here -->
 
Faleminderit për mesazhin. Do te mundohemi te ju kontaktojme sa me shpejt.
<a href="http://fiziomobil.al/index.php">Vazhdo</a>
 
<?php
 
}
?>