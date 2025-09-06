<?php

$connection = mysqli_connect("localhost","root","","ldrpdb");
if($_POST){
	$name =$_POST['txt1'];
	$moblie =$_POST['txt2'];


	$q = mysqli_query($connction,"insert into tbl_proffessor(pr_name,pr_monile)values('{$name}','{$moblie}')");

	if($q){
		echo "<script>alert('record added');</script>";
	}

}
?>
<html>
<body>

<form method="post">
	name : <input type='text' name='txt1'/>
	mobile : <input type='text' name='txt2/>
	<input type='submit'/>

</form>

</body>

</html>