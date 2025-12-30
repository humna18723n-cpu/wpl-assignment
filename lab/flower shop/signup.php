<!DOCTYPE html>
<html>
<head>
    <title>Signup</title>
    <link rel="stylesheet" href="style.css">
    <?php include "nav.php"; ?>
</head>
<body>



<h1 class="heading">Create Account</h1>

<form class="form" onsubmit="signup(event)">
    <input type="text" placeholder="Full Name" required>
    <input type="email" placeholder="Email Address" required>
    <input type="password" placeholder="Password" required>
    <input type="password" placeholder="Confirm Password" required>

    <button class="btn">Sign Up</button>

    <p class="switch">
        Already have an account?
        <a href="login.php">Login</a>
    </p>
</form>

<script>
function signup(event){
    event.preventDefault();
    alert("Signup Successful! (Frontend Only)");
    window.location.href = "login.php";
}
</script>

</body>
</html>
