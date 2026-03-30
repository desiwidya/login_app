<!DOCTYPE html>
<html>
<head>
<title>QC Monitoring Login</title>
<style>
body{
    margin:0;
    font-family: Arial;
    background:url("LOGIN.jpg") no-repeat center center fixed;
    background-size:cover;
}

.overlay{
    width:100%;
    height:100vh;
    background:rgba(255,255,255,0.6);
    display:flex;
    align-items:center;
    justify-content:center;
}

.box{
    background:white;
    padding:30px;
    width:350px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.3);
}

.box h2{
    text-align:center;
    margin-bottom:5px;
}

.box p{
    text-align:center;
    font-size:13px;
}

input{
    width:100%;
    padding:10px;
    margin-top:10px;
}

button{
    width:100%;
    margin-top:15px;
    padding:10px;
    background:#6b7280; /* gray */
    color:white;
    border:none;
}
</style>
</head>
<body>

<div class="overlay">
<div class="box">
<h1>QC Monitoring TIF</h1>


<form action="proses_login.php" method="post">
<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<button>Login</button>
</form>

</div>
</div>

</body>
</html>
