<!DOCTYPE html>
<html>
<head>
<title>Contact Form</title>

<style>

body{
    font-family: Arial, sans-serif;
    background:#f4f6f9;
}

.container{
    width:400px;
    margin:60px auto;
    background:white;
    padding:25px;
    border-radius:8px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}

h2{
    text-align:center;
    margin-bottom:20px;
}

label{
    font-weight:bold;
}

input, textarea{
    width:100%;
    padding:10px;
    margin-top:5px;
    margin-bottom:15px;
    border:1px solid #ccc;
    border-radius:5px;
}

textarea{
    resize:none;
    height:100px;
}

button{
    width:100%;
    padding:10px;
    background:#007BFF;
    color:white;
    border:none;
    border-radius:5px;
    font-size:16px;
    cursor:pointer;
}

button:hover{
    background:#0056b3;
}

</style>

</head>
<body>

<div class="container">

<h2>Contact Us</h2>

<form action="/contact" method="POST">
@csrf

<label>Name</label>
<input type="text" name="name" placeholder="Enter your name">

<label>Email</label>
<input type="email" name="email" placeholder="Enter your email">

<label>Subject</label>
<input type="text" name="subject" placeholder="Enter subject">

<label>Message</label>
<textarea name="message" placeholder="Write your message"></textarea>

<button type="submit">Send Message</button>

</form>

</div>

</body>
</html>