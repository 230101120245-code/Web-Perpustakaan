<?php
session_start();
include 'koneksi.php';

if(isset($_SESSION['login'])){

    if($_SESSION['role']=='admin'){
        header("Location: admin/dashboard.php");
    }else{
        header("Location: anggota/dashboard.php");
    }

    exit;
}

$error = "";

/* FLASH MESSAGE */
$flash = "";
if(isset($_SESSION['flash'])){
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
}

/* =======================
   LOGIN USER / ANGGOTA
======================= */
if(isset($_POST['login'])){

    $username = mysqli_real_escape_string($conn, trim($_POST['username'] ?? ''));
    $password = mysqli_real_escape_string($conn, trim($_POST['password'] ?? ''));

    /* LOGIN ADMIN */
    if($username === "rina" && $password === "rina28"){

        $_SESSION['admin'] = $username;
        $_SESSION['login'] = true;
        $_SESSION['role']  = 'admin';
        $_SESSION['nama']  = 'Rina';
        $_SESSION['last_login'] = date('d-m-Y H:i:s');

        header("Location: admin/dashboard.php");
        exit;
    }

    /* LOGIN USER */
    $cek = mysqli_query($conn,"SELECT * FROM users WHERE username='$username'");

    if($cek && mysqli_num_rows($cek) > 0){

        $data = mysqli_fetch_assoc($cek);

        if(trim($data['password']) == trim($password)){

            $_SESSION['user'] = $data['username'];
            $_SESSION['login'] = true;
            $_SESSION['role']  = 'anggota';
            $_SESSION['nama']  = $data['username'];
            $_SESSION['last_login'] = date('d-m-Y H:i:s');

            header("Location: anggota/dashboard.php");
            exit;

        }else{
            $error = "❌ Password salah!";
        }

    }else{
        $error = "❌ Username tidak ditemukan!";
    }
}

/* =======================
   LOGIN ADMIN
======================= */
if(isset($_POST['admin_login'])){

    $username = trim($_POST['admin_user'] ?? '');
    $password = trim($_POST['admin_pass'] ?? '');

    if($username === "rina" && $password === "rina28"){

        $_SESSION['admin'] = $username;
        $_SESSION['login'] = true;
        $_SESSION['role']  = 'admin';
        $_SESSION['nama']  = 'Rina';
        $_SESSION['last_login'] = date('d-m-Y H:i:s');

        header("Location: admin/dashboard.php");
        exit;

    }else{
        $error = "❌ Username / Password Admin salah!";
    }
}

/* =======================
   SIGN UP (FIX TOTAL)
======================= */
if(isset($_POST['signup'])){

    $username = mysqli_real_escape_string($conn, trim($_POST['new_username'] ?? ''));
    $password = mysqli_real_escape_string($conn, trim($_POST['new_password'] ?? ''));
    $confirm  = mysqli_real_escape_string($conn, trim($_POST['confirm_password'] ?? ''));

    if($password != $confirm){

        $error = "❌ Konfirmasi password tidak cocok!";

    }elseif($username=="" || $password==""){

        $error = "❌ Username & Password wajib diisi!";

    }else{

        $cekuser = mysqli_query($conn,"SELECT * FROM users WHERE username='$username'");

        if(mysqli_num_rows($cekuser) > 0){

            $error = "❌ Username sudah digunakan!";

        }else{

            $insert = mysqli_query($conn,"
            INSERT INTO users(username,password)
            VALUES('$username','$password')
            ");

            if($insert){
                $_SESSION['flash'] = "✅ Akun berhasil dibuat, silakan login.";
                header("Location:index.php");
                exit;
            }else{
                $error = "❌ Gagal menyimpan: " . mysqli_error($conn);
            }
        }
    }
}

/* =======================
   RESET PASSWORD
======================= */
if(isset($_POST['reset'])){

    $username = mysqli_real_escape_string($conn, trim($_POST['reset_username'] ?? ''));
    $password = mysqli_real_escape_string($conn, trim($_POST['reset_password'] ?? ''));

    $cekuser = mysqli_query($conn,"SELECT * FROM users WHERE username='$username'");

    if(mysqli_num_rows($cekuser) > 0){

        mysqli_query($conn,"UPDATE users SET password='$password' WHERE username='$username'");

        $_SESSION['flash'] = "✅ Password berhasil diperbarui.";
        header("Location:index.php");
        exit;

    }else{
        $error = "❌ Username tidak ditemukan!";
    }
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Perpustakaan Digital</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    min-height:100vh;
    background:linear-gradient(45deg,#ec4899,#f97316);
}

.container{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:20px;
}

.box{
    width:100%;
    max-width:1100px;
    min-height:650px;
    display:flex;
    overflow:hidden;
    border-radius:28px;
    box-shadow:0 15px 40px rgba(0,0,0,.30);
}

/* KIRI */
.left{
    flex:1;
    background:
    linear-gradient(rgba(0,0,0,.45),rgba(0,0,0,.45)),
    url('UIN_Antasari.jpeg') no-repeat center center;
    background-size:cover;
    display:flex;
    justify-content:center;
    align-items:center;
    color:#fff;
    text-align:center;
    padding:30px;
}

.left h1{
    font-size:58px;
    margin-bottom:10px;
}

.left p{
    font-size:22px;
}

/* KANAN */
.right{
    width:430px;
    padding:40px;
    color:#fff;
    position:relative;
    background:rgba(255,255,255,.15);
    backdrop-filter:blur(18px);
}

.top-link{
    position:absolute;
    top:20px;
    right:25px;
}

.top-link a,.link{
    color:#fff;
    text-decoration:none;
}

.top-link a:hover,.link:hover{
    text-decoration:underline;
}

h2{
    margin-top:25px;
    margin-bottom:25px;
    font-size:36px;
}

input{
    width:100%;
    padding:12px;
    margin:8px 0 15px;
    border:none;
    border-radius:10px;
    outline:none;
    font-size:15px;
}

.pass-wrap{
    position:relative;
}

.show{
    position:absolute;
    top:18px;
    right:12px;
    cursor:pointer;
    color:#333;
}

/* ======================
   BUTTON PREMIUM
====================== */
.btn{
    width:100%;
    padding:12px;
    border:none;
    border-radius:12px;
    cursor:pointer;
    font-weight:bold;
    margin-top:10px;
    position:relative;
    overflow:hidden;
    transition:0.35s ease;
    letter-spacing:.5px;
    box-shadow:0 8px 18px rgba(0,0,0,.15);
}

.btn:hover{
    transform:translateY(-4px) scale(1.02);
    box-shadow:0 14px 25px rgba(0,0,0,.25);
}

.btn:active{
    transform:scale(.96);
}

.btn::before{
    content:'';
    position:absolute;
    top:0;
    left:-80%;
    width:50%;
    height:100%;
    background:linear-gradient(
        120deg,
        transparent,
        rgba(255,255,255,.55),
        transparent
    );
    transform:skewX(-20deg);
    transition:.6s;
}

.btn:hover::before{
    left:130%;
}

.login-btn{
    background:linear-gradient(135deg,#ffffff,#f1f5f9);
    color:#111;
}

.admin-btn{
    background:linear-gradient(135deg,#111,#2d2d2d);
    color:#fff;
}

@keyframes pulseGlow{
    0%{box-shadow:0 0 0 rgba(255,255,255,0);}
    50%{box-shadow:0 0 20px rgba(255,255,255,.18);}
    100%{box-shadow:0 0 0 rgba(255,255,255,0);}
}

.login-btn{ animation:pulseGlow 2.5s infinite; }
.admin-btn{ animation:pulseGlow 3s infinite; }

.signup{
    text-align:center;
    margin-top:15px;
}

.error{
    background:rgba(255,0,0,.15);
    padding:10px;
    border-radius:10px;
    margin-bottom:12px;
}

.flash{
    background:rgba(0,255,120,.18);
    padding:10px;
    border-radius:10px;
    margin-bottom:12px;
}

.hidden{
    display:none;
}

.copyright{
    position:fixed;
    bottom:12px;
    width:100%;
    text-align:center;
    color:#fff;
    font-size:14px;
}

@media(max-width:900px){

    .box{
        flex-direction:column;
    }

    .left{
        min-height:250px;
    }

    .left h1{
        font-size:40px;
    }

    .right{
        width:100%;
    }
}
</style>
</head>
<body>

<div class="container">
<div class="box">

<!-- KIRI -->
<div class="left">
    <div>
        <h1>📚 Perpustakaan Digital</h1>
        <p>UIN Antasari Banjarmasin</p>
    </div>
</div>

<!-- KANAN -->
<div class="right">

<div class="top-link">
<a href="#" onclick="showLogin()">Log In / Sign Up</a>
</div>

<h2>Log In</h2>

<?php if($flash!=""){ ?>
<div class="flash"><?= $flash; ?></div>
<?php } ?>

<?php if($error!=""){ ?>
<div class="error"><?= $error; ?></div>
<?php } ?>

<!-- LOGIN USER -->
<form method="post" id="loginForm" autocomplete="off">

<input type="text" name="username" placeholder="Username" required>

<div class="pass-wrap">
<input type="password" name="password" id="pass" placeholder="Password" required>
<span class="show" onclick="togglePass('pass')">👁</span>
</div>

<button type="submit" name="login" class="btn login-btn">Log In</button>
<button type="button" class="btn admin-btn" onclick="showAdmin()">Admin Access</button>

<div class="signup">
<a href="#" class="link" onclick="showReset(event)">Forgot Password?</a>
</div>

<div class="signup">
Don't have account?
<a href="#" class="link" onclick="showSignup(event)">Sign Up</a>
</div>

</form>

<!-- LOGIN ADMIN -->
<form method="post" id="adminForm" class="hidden" autocomplete="off">

<input type="text" name="admin_user" placeholder="Username Admin">

<div class="pass-wrap">
<input type="password" name="admin_pass" id="adminpass" placeholder="Password Admin">
<span class="show" onclick="togglePass('adminpass')">👁</span>
</div>

<button type="submit" name="admin_login" class="btn admin-btn">Masuk Admin</button>

<div class="signup">
<a href="#" class="link" onclick="showLogin()">Kembali</a>
</div>

</form>

<!-- SIGNUP -->
<form method="post" id="signupForm" class="hidden">

<input type="text" name="new_username" placeholder="Buat Username" required>
<input type="password" name="new_password" placeholder="Buat Password" required>
<input type="password" name="confirm_password" placeholder="Konfirmasi Password" required>

<button type="submit" name="signup" class="btn login-btn">Buat Akun</button>

<div class="signup">
<a href="#" class="link" onclick="showLogin()">Kembali</a>
</div>

</form>


<!-- RESET -->
<form method="post" id="resetForm" class="hidden">

<input type="text" name="reset_username" placeholder="Username">
<input type="password" name="reset_password" placeholder="Password Baru">

<button type="submit" name="reset" class="btn login-btn">Update Password</button>

<div class="signup">
<a href="#" class="link" onclick="showLogin()">Kembali</a>
</div>

</form>

</div>
</div>
</div>

<div class="copyright">
© Rina_IPIIB - 2026 Sistem Perpustakaan ✨
</div>

<script>
function togglePass(id){
    let x = document.getElementById(id);
    x.type = x.type === "password" ? "text" : "password";
}

function hideAll(){
    document.getElementById("loginForm").classList.add("hidden");
    document.getElementById("adminForm").classList.add("hidden");
    document.getElementById("signupForm").classList.add("hidden");
    document.getElementById("resetForm").classList.add("hidden");
}

function showLogin(){
    hideAll();
    document.getElementById("loginForm").classList.remove("hidden");
}

function showAdmin(){
    hideAll();
    document.getElementById("adminForm").classList.remove("hidden");
}

function showSignup(e){
    e.preventDefault();
    hideAll();
    document.getElementById("signupForm").classList.remove("hidden");
}

function showReset(e){
    e.preventDefault();
    hideAll();
    document.getElementById("resetForm").classList.remove("hidden");
}

window.onload = function(){
    document.querySelectorAll("form").forEach(form=>form.reset());
}
</script>

</body>
</html>