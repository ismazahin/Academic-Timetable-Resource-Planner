<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <style>
        body { font-family: Arial; background:#f2f2f2; }
        .box { width:300px; margin:100px auto; padding:20px;
        background:white; border-radius:8px; box-shadow:0 0 10px #ccc; }
        input { width:100%; padding:8px; margin:5px 0; }
        button { width:100%; padding:8px; background:#3490dc; color:white; border:none; }
    </style>
</head>
<body>

<div class="box">
<h2>Register</h2>

<form method="POST" action="/register">
    @csrf

    <input type="text" name="name" placeholder="Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="text" name="phone_number" placeholder="Phone Number">
    <input type="text" name="address" placeholder="Address">

    <input type="password" name="password" placeholder="Password" required>
    <input type="password" name="password_confirmation" placeholder="Confirm Password" required>

    <button type="submit">Register</button>
</form>

<div style="text-align:center; margin-top:10px;">
    <a href="/">Already have account? Login</a>
</div>

</div>

</body>
</html>