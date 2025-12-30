<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
    <?php include "nav.php"; ?>
</head>
<body>

<h1 class="heading">User Login</h1>

<form class="form" onsubmit="login(event)">
    <input type="email" placeholder="Enter Email" required>
    <input type="password" placeholder="Enter Password" required>
    <button class="btn">Login</button>
</form>

<script>
function login(event){
    event.preventDefault();
    alert("Login Successful! (Frontend Only)");
    window.location.href = "index.php";
}
</script>

</body>
</html>
