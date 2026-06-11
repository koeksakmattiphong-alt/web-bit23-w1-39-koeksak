<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>โปรแกรมสูตรคูณ</title>

<style>
body{
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg,#667eea,#764ba2);
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.container{
    background:white;
    padding:30px;
    border-radius:20px;
    box-shadow:0 10px 30px rgba(0,0,0,0.2);
    width:400px;
    text-align:center;
}

h1{
    color:#ff4757;
}

a{
    display:inline-block;
    margin:10px 0;
    color:#5865F2;
    text-decoration:none;
    font-weight:bold;
}

input[type="number"]{
    width:90%;
    padding:12px;
    border:2px solid #ddd;
    border-radius:10px;
    margin:10px 0;
    font-size:16px;
}

input[type="submit"]{
    background:#5865F2;
    color:white;
    border:none;
    padding:12px 25px;
    border-radius:10px;
    cursor:pointer;
    font-size:16px;
    transition:0.3s;
}

input[type="submit"]:hover{
    background:#4752C4;
    transform:scale(1.05);
}

.result{
    margin-top:20px;
    background:#f8f9fa;
    padding:15px;
    border-radius:10px;
    text-align:left;
}
</style>
</head>

<body>

<div class="container">

<?php
echo "<h1>W1 - Koeksak BIT 2/3 No 39</h1>";
?>

<a href="index.php">for Loop</a>

<form action="">
    <label>เลขแม่สูตรคูณ</label><br>
    <input type="number" name="num" required>
    <br>
    <input type="submit" value="คำนวณ">
</form>

<?php
if(isset($_GET["num"])){
    $num = $_GET["num"];

    echo "<div class='result'>";
    echo "<h2>สูตรคูณแม่ $num</h2>";

    $i = 1; 
    while($i < 13){
        echo "$num × $i = " . ($num * $i) . "<br>";
        $i++;
    }

    echo "</div>";
}
?>

</div>

</body>
</html>