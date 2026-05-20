<!DOCTYPE html>
<html>
<head>
<title>Online Voting System</title>

<style>

/* RESET */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

/* BODY */
body{
    font-family: Arial, sans-serif;
    background: url('vote.png') no-repeat center center fixed;
    background-size: cover;
    min-height: 100vh;

    display: flex;
    justify-content: center;
    align-items: center;
}

/* NAVBAR */
.navbar{
    position: fixed;
    top: 10px;
    width: 100%;
    display: flex;
    left: 10px;
    /* justify-content: center; */
    gap: 10px;
    z-index: 10;
}

.navbar button{
    padding: 8px 14px;
    background: #2563eb;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}

/* GLASS CONTAINER */
.container{
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);

    padding: 30px;
    border-radius: 20px;
    text-align: center;
    width: 350px;

    margin-top: 80px;

    border: 1px solid rgba(255,255,255,0.3);
    box-shadow: 0 8px 32px rgba(0,0,0,0.2);

    color: #3d2306;
}

/* IMAGE */
.container img{
    width: 120px;
    margin: 10px 0;
}

/* MAIN BUTTONS */
.container button{
    display: block;
    width: 100%;
    margin: 10px 0;
    padding: 12px;
    background: #2563eb;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}

/* SERVICES BAR */
.services{
    position: fixed;
    bottom: 0;
    width: 100%;
    display: flex;
    justify-content: center;
    gap: 20px;
    padding: 10px;
    background: rgba(255,255,255,0.7);
}

/* SERVICE BUTTONS */
.services button{
    background: transparent;
    border: none;
    cursor: pointer;
    color: black;
    font-size: 14px;
}

.services button:hover{
    color: #2563eb;
}

/* POPUP BOX */
.box{
    display: none;
    position: fixed;
    bottom: 60px;
    left: 50%;
    transform: translateX(-50%);
    background: white;
    color: black;
    border: 1px solid #ccc;
    padding: 15px;
    border-radius: 10px;
    width: 300px;
}

</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <a href="dashboard.html"><button>Dashboard</button></a>
    <a href="vote.html"><button>Vote</button></a>
    <a href="result.html"><button>View Result</button></a>
    <a href="register.html"><button>Sign Up</button></a>
    <a href="login.html"><button>Sign In</button></a>
</div>

<!-- MAIN CONTENT -->
<div class="container">

    <h1>Online Voting System</h1>

    <img src="et.png">

    <p><b>Welcome to the secure voting platform.</b></p>

    <a href="register.html"><button>Register</button></a>
    <a href="login.html"><button>Login</button></a>

</div>

<!-- SERVICES -->
<div class="services">
    <button onclick="showBox('info')">ℹ️ Info</button>
    <button onclick="showBox('contact')">📞 Contact</button>
    <button onclick="showBox('support')">🆘 Support</button>
    <button onclick="showBox('settings')">⚙️ Settings</button>
</div>

<!-- POPUPS -->
<div id="info" class="box">
    <h3>ℹ️ System Info</h3>
    <p>This is a secure online voting system for fair elections.</p>
</div>

<div id="contact" class="box">
    <h3>📞 Contact Info</h3>
    <p>Email: support@votingsystem.com</p>
    <p>Phone: +251-900-000-000</p>
</div>

<div id="support" class="box">
    <h3>🆘 Help & Support</h3>
    <ul>
        <li>Use correct voter code</li>
        <li>Check password carefully</li>
    </ul>
</div>

<div id="settings" class="box">
    <h3>⚙️ Settings</h3>
    <p>Coming soon...</p>
</div>

<!-- SCRIPT -->
<script>
function showBox(id){

    let box = document.getElementById(id);

    if (box.style.display === "block") {
        box.style.display = "none";
        return;
    }

    let boxes = document.getElementsByClassName("box");

    for (let i = 0; i < boxes.length; i++) {
        boxes[i].style.display = "none";
    }

    box.style.display = "block";
}
</script>

</body>
</html>