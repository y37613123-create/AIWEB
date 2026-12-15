
<html>
<body bgcolor=pink text=brown>
<marquee><h1>莊英翰大拍賣</marquee>

<form action="" method="post">
    <p>一、拍賣品<br>
        doge (380元) <input type=checkbox name='doge' value=1>
        <img src=1.jpg width=250>
        青蛙(280元) <input type=checkbox name='青蛙' value=1>
        <img src=123.jpg width=250>
    <p>二、附件:火影吊飾 (100元) <img src=2.jpg width=150><br>
        <input type=radio name= "a" value="0" <label>0</label>
        <input type=radio name= "a" value="1" <label>1</label>
        <input type=radio name= "a" value="2" <label>2</label>
        <input type=radio name= "a" value="3" <label>3</label>
        <input type=radio name= "a" value="4" <label>4</label>
    <p> <input type="submit" value="點我送出" >
</form>

</body>
</html>

<?php
    error_reporting(0);
    $doge = $_POST['doge'];
    $青蛙 = $_POST['青蛙'];
    $a = $_POST['a'];
    $sum = 0;
    if($doge) {echo " 您買了一個doge包包，恭喜！恭喜！";  $sum+= 380;}
    if($青蛙) {echo " 您買了一個青蛙包包，恭喜！";        $sum+= 280;}
    if($a) {echo " 您買了 $火影 吊飾，恭喜 $a 點點！";  $sum+= a*100;}
    if($doge || $青蛙) echo "總價= $sum, 從你帳戶扣除,謝謝光臨";
    else echo "最少買一個包包";
?>
