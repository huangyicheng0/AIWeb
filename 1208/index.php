<html>
<body bgcolor=pink text=brown>
<marquee><h1>拍賣會</marquee>

<form action="" method="post">
	<p>一、拍賣品<br>
		LV  (66000元)<input type=checkbox name='lv' value=1>
		<img src=lv.jpg width=250>
		YSL (13400元)<input type=checkbox name='ysl' value=1>
		<img src=ysl.jpg width=250>
	<p>二、吊飾 (100元)<br><img src=a.jpg width=150><br>

		<input type=radio name='a' value="0"><label>0</label>
		<input type=radio name='a' value="1"><label>1</label>
		<input type=radio name='a' value="2"><label>2</label>
		<input type=radio name='a' value="3"><label>3</label>
		<input type=radio name='a' value="4"><label>4</label>
	<p><input type="submit" value="點我送出">
</form>

</body>
</html>

<?php
	error_reporting(0);
	$lv  = $_POST['lv'];
	$ysl = $_POST['ysl'];
	$a   = $_POST['a'];
	$sum = 0;
	if($lv)  {echo " 您買了一個L包包，恭喜!恭喜!"; $sum+=66000;}
	if($ysl) {echo " 您買了一個Y包包，恭喜!";     $sum+=13400;}
	if($a)   {echo " 您買了$a吊飾，恭喜$a點點!";    $sum+=$a*100;}
	if($lv || $ysl) echo "總價= $sum, 從您的帳戶扣除, 謝謝光臨";
?>