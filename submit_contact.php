<?php
ob_start();
session_start();
$name=$_POST["name"]." ".$_POST["surname"];
$email=$_POST["email"];
$phone=$_POST["phone"];
$message=$_POST["message"];
function isValidEmail($email){ 
     $pattern = "^[_a-z0-9-]+(\.[_a-z0-9-]+)*@[a-z0-9-]+(\.[a-z0-9-]+)*(\.[a-z]{2,3})$"; 

     if (eregi($pattern, $email)){ 
        return true; 
     } 
     else { 
        return false; 
     }    
} 
//echo $_SESSION['image_value']."<br />".$_POST["captcha"];
//exit;

//$_SESSION["security_code"]=$_POST["captcha"];

if(isset($_POST['name']) && !empty($_POST['email']))
{
	
	
	if(isset($_POST['g-recaptcha-response']) && !empty($_POST['g-recaptcha-response']))
	{
		//your site secret key
      $secretKey = "6LcWUHUsAAAAABZExu-tFnq2lDsEIBovfTZvUumW";
        //get verify response data
        $verifyResponse = file_get_contents('https://www.google.com/recaptcha/api/siteverify?secret='.$secret.'&response='.$_POST['g-recaptcha-response']);
        $responseData = json_decode($verifyResponse);
        //if($responseData->success)
		if($responseData==true)
		{
			
	//echo $fullname=$fname." ".$name;
	
	
	$adminemailid="tessielim@women-rising.com";
	$to=$adminemailid;

	 $toEmail   = $to;           // ✅ TO (receiver)
        $fromEmail = "tessielim@women-rising.com";        // ✅ FROM (must exist on your domain)
 $email   = filter_var(trim($_POST["email"] ?? ''), FILTER_VALIDATE_EMAIL);
        $subject = "Women Rising : New Inquiry Received ";

			$body = 'Hello Admin,
					
First Name: '.$name.'
Last Name: '.$surname.'
Contact No.: '.$phone.'
Email Id:' .$email.'							
Message: '.$message.'					

Thank You
Team Tessie Lim
	';

        $toEmail="tessielim@women-rising.com";
		$toEmail="tarkeshwari.12@gmail.com";
		$fromEmail="info@women-rising.com";

        $headers = [
            "From: Website Contact <$fromEmail>",
			"bcc: info@women-rising.com",
            "Reply-To: $email",
            "MIME-Version: 1.0",
            "Content-Type: text/plain; charset=UTF-8"
        ];

        $headersString = implode("\r\n", $headers);

        if (mail($toEmail, $subject, $body, $headersString)) {
            $statusMessage = "Email sent successfully!";
        } else {
            $statusMessage = "Email sending failed.";
        }

		$body=" <table cellpadding='0' cellspacing='0' width='100%' border='0'>
    <tr>
        <td align='center'>
            <table cellpadding='0' cellspacing='0' width='600' align='center' border='0' style='max-width: 600px; margin: auto;'>
                <tr>
                    <td align='left' style='background-color:#1b1a1a;'>                        
                        <img src='https://women-rising.com/img/header1.jpg' alt='' style='width:100%; max-width: 600px; margin: auto; display:block'>     
                    </td>
                    </tr>
<tr>
<td style='padding-left:25px; padding-right:25px; padding-top:25px; padding-bottom:25px; color:#fff; background-color:#1b1a1a; font-size:15px'>
Dear ".$name." ".$surname.",<br><br>
We are absolutely delighted to welcome you into The Women Rising Movement where our principles are founded on building human potential. Your involvement and participation in our monthly Circle is imperative so that you pick up the tools to rewrite the narrative, lead from clarity, and find the courage to challenge the status quo ~ to achieve your highest and best.<br><br>

Members report greater confidence because when women learn to trust their voice, courage, creativity, and the freedom to be more of their authentic selves happens naturally. It’s not just about developing human potential. It’s also about leadership transformation.<br><br>

We look forward to co-creating many meaningful moments with you in the weeks and months ahead.<br><br>

<strong>Warm Wishes<br>
Tessie Lim<br>
Founder The Women Rising Movement</strong><br><br>
<a href='https://www.facebook.com/WRMbyTessieLim'><img src='https://women-rising.com/img/fb.png' alt='' height='26' width='26'></a> <a href='https://www.instagram.com/tessie.lim/'><img src='https://women-rising.com/img/insta.png' alt='' height='26' width='26'></a> <a href='https://www.linkedin.com/in/tessielim/'><img src='https://women-rising.com/img/in.png' alt='' height='26' width='26'></a>
                    </td>
                </tr>
            </table> 
        </td>
    </tr>
</table>";

 $toEmail = $email;
$fromEmail = "info@women-rising.com";
$subject = "Women-Rising : Thanks for contacting!";

$headers = [
    "From: Women Rising <$fromEmail>",
    "Reply-To: $fromEmail",
    "MIME-Version: 1.0",
    "Content-Type: text/html; charset=UTF-8"
];

$headersString = implode("\r\n", $headers);

mail($toEmail, $subject, $body, $headersString);
        
	header("location:thank-you.php?msg=success");
	exit;
 } }
else
{ ?>
	 <html>
		<body onload="javascript:document.frmmem.submit();">
			<form name="frmmem" action="contact-us.php?msg=fail#contact" method="post">
				<p>Please wait while your forms is being processed.......</p>
				<input type="hidden" name="name" value="<?php echo trim($_POST["name"]); ?>">
				<input type="hidden" name="surname" value="<?php echo trim($_POST["surname"]); ?>">
				<input type="hidden" name="email" value="<?php echo trim($_POST["email"]); ?>">
				<input type="hidden" name="phone" value="<?php echo trim($_POST["phone"]); ?>">
				
				<input type="hidden" name="message" value="<?php echo trim($_POST['message']); ?>">
			</form>
		</body>
	</html> 
<?php } 
				} ?>