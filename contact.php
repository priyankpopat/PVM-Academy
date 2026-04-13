<?php
if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];
    $success = "Thank you! We will contact you soon.";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Contact - PVM Cricket Academy</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:#0f172a;
    color:white;
}

.header{
    text-align:center;
    padding:40px;
    font-size:28px;
    color:gold;
}

.container{
    display:flex;
    flex-wrap:wrap;
    justify-content:center;
    padding:40px;
    gap:40px;
}

.contact-form{
    background:#1e293b;
    padding:30px;
    border-radius:10px;
    width:350px;
}

.contact-form input,
.contact-form textarea{
    width:100%;
    padding:10px;
    margin:10px 0;
    border:none;
    border-radius:5px;
}

.contact-form button{
    background:gold;
    border:none;
    padding:10px 20px;
    border-radius:5px;
    font-weight:bold;
    cursor:pointer;
}

.contact-info{
    max-width:350px;
}

.contact-info h3{
    color:gold;
}

.whatsapp-btn{
    display:inline-block;
    margin-top:15px;
    background:#25D366;
    color:white;
    padding:10px 15px;
    text-decoration:none;
    border-radius:5px;
}

.map{
    margin-top:40px;
    text-align:center;
}

iframe{
    width:90%;
    height:300px;
    border:none;
    border-radius:10px;
}
.success{
    color:lightgreen;
}
</style>
</head>

<body>

<div class="header">🏏 Contact PVM Cricket Academy</div>

<div class="container">

    <div class="contact-form">
        <h3>Send Message</h3>

        <?php if(isset($success)) echo "<p class='success'>$success</p>"; ?>

        <form method="POST">
            <input type="text" name="name" placeholder="Your Name" required>
            <input type="email" name="email" placeholder="Your Email" required>
            <textarea name="message" rows="4" placeholder="Your Message" required></textarea>
            <button type="submit" name="submit">Send Message</button>
        </form>
    </div>

    <div class="contact-info">
        <h3>Academy Details</h3>
        <p><strong>Address:</strong><br>
        PVM Cricket Academy,<br>
        Veraval Highway,<br>
        Keshod</p>

        <p><strong>Phone:</strong>6351442800// 8140990699</p>
        <p><strong>Email:</strong> pvmacademy22@gmail.com</p>

        <a class="whatsapp-btn" href="https://wa.me/918140990699" target="_blank">
            Chat on WhatsApp
        </a>
    </div>

</div>

<div class="map">
    <h3>Our Location</h3>
    <iframe 
        src="https://www.google.com/maps?q=Keshod&output=embed">
    </iframe>
</div>

</body>
</html>
