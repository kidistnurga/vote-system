<?php
session_start();

// 🔐 Check login
if (!isset($_SESSION['user'])) {
    header("Location: login.html");
    exit();
}

// 🔐 Check already voted
if (isset($_SESSION['user']['has_voted']) && $_SESSION['user']['has_voted'] == 1) {
    echo "You already voted!";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Vote</title>
<style>
body {
  margin: 0;
  font-family: Arial;
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
  background: url("vote.png") no-repeat center/cover;
}

.container {
  background: rgba(255,255,255,0.9);
  padding: 30px;
  border-radius: 15px;
  text-align: center;
  width: 400px;
}

.candidate {
  display: flex;
  align-items: center;
  gap: 10px;
  margin: 10px 0;
  cursor: pointer;
}

.candidate img {
  width: 50px;
  height: 50px;
  border-radius: 50%;
}

button {
  margin-top: 10px;
  padding: 10px;
}
</style>
</head>

<body>

<div class="container">

<h2>🗳️ Select Your Candidate</h2>

<form action="vote_process.php" method="POST">

<label class="candidate">
<input type="radio" name="candidate" value="Abiy Ahmed">
<img src="abiy.png">
<p>Abiy Ahmed</p>
</label>

<label class="candidate">
<input type="radio" name="candidate" value="DebrTsion">
<img src="deb.png">
<p>DebrTsion</p>
</label>

<label class="candidate">
<input type="radio" name="candidate" value="Jawar Mohammed">
<img src="jawar.png">
<p>Jawar Mohammed</p>
</label>

<label class="candidate">
<input type="radio" name="candidate" value="Berhanu Nega">
<img src="berhanu.png">
<p>Berhanu Nega</p>
</label>

<button type="submit">Vote ✅</button>

</form>

</div>

</body>
</html>