<?php
include 'config.php';
include 'header.php';
?>
<style>
.section{padding:60px 20px;text-align:center;animation:fadeIn 1.2s ease-in-out;}
form input, form textarea{width:80%;padding:12px;margin:10px 0;border:2px solid #004aad;border-radius:10px;font-size:1rem;transition:all 0.3s ease;}
form input:focus, form textarea:focus{border-color:#ffc107;box-shadow:0 0 10px rgba(255,193,7,0.5);outline:none;}
.btn{background:#004aad;color:white;padding:12px 30px;border-radius:10px;border:none;cursor:pointer;font-weight:bold;transition:all 0.3s ease;box-shadow:0 4px 15px rgba(0,0,0,0.2);}
.btn:hover{background:#ffc107;color:#002b5c;transform:translateY(-3px);box-shadow:0 6px 20px rgba(0,0,0,0.3);}
@keyframes fadeIn{from{opacity:0;transform:translateY(20px);}to{opacity:1;transform:translateY(0);}}
</style>

<?php
$message_status="";
if(isset($_POST['submit'])){
    $name=mysqli_real_escape_string($conn,$_POST['name']);
    $email=mysqli_real_escape_string($conn,$_POST['email']);
    $subject=mysqli_real_escape_string($conn,$_POST['subject']);
    $message=mysqli_real_escape_string($conn,$_POST['message']);
    if($name && $email && $subject && $message){
        $insert="INSERT INTO messages(name,email,subject,message) VALUES('$name','$email','$subject','$message')";
        $message_status=mysqli_query($conn,$insert)?"Message sent successfully!":"Database error!";
    }else{$message_status="All fields are required!";}
}
?>

<div class="section">
<h1>Contact Us</h1>
<p style="color:green;"><?php echo $message_status;?></p>
<form method="POST">
<input type="text" name="name" placeholder="Your Name" required><br>
<input type="email" name="email" placeholder="Your Email" required><br>
<input type="text" name="subject" placeholder="Subject" required><br>
<textarea name="message" placeholder="Your Message" required></textarea><br>
<input type="submit" name="submit" class="btn" value="Send Message">
</form>
</div>

<?php include 'footer.php'; ?>
