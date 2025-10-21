<?php
include 'database.php';
$row_count = 0;
$row_fail = 0;
if (isset($_FILES["file"])) {
$go = 0;
if (move_uploaded_file($_FILES['file']['tmp_name'][0], $_FILES['file']['name'][0])) {
  echo "File was successfully uploaded.\n";
  $go = 1;
} else {
   echo "Upload failed";
}

if($go==1){

 
   
	$txt_file    = file_get_contents($_FILES['file']['name'][0]);
	$txt_file = str_replace("\r\n", "\n", $txt_file);
	$rows        = explode("\n", $txt_file);
	//var_dump($rows);
	if (empty(end($rows))){
		array_pop($rows);
	}

	foreach($rows as $row => $data)
	{
		//get row data
		//echo $rows.length;
		$txt_file = str_replace("\r\n", "\t", $txt_file);
		$row_data = explode("\t", ltrim($data));

		$info[$row]['No']           = $row_data[0];
		$info[$row]['DateTime']       = $row_data[1];
		$info[$row]['IN/OUT']       = $row_data[3];
		
		$sd = $info[$row]['DateTime'];
		$io = $info[$row]['IN/OUT'];
		$en = $info[$row]['No'];

			$sqlcheck = mysqli_query($con,"SELECT * from `tbl_attendance`
									where `cin/out`='$io' and `ddatetime`='$sd' and `emp_number`='$en'");
			$num_rows = mysqli_num_rows($sqlcheck);
			if($num_rows < 1)
			{

			$sql1 = mysqli_query($con,"SELECT coalesce(MAX(id),0) + 1 as ss from tbl_attendance"); 
				$row1 = $sql1->fetch_assoc();
				//echo $row1["ss"];
				$increment_id = $row1["ss"];
				
				$sql = "INSERT INTO tbl_attendance (`id`,`cin/out`,`emp_number`,`ddatetime`)
				VALUES
				(
				'$increment_id',
				'$io',
				'$en',
				'$sd'
				)";
				
				if ($con->query($sql) === true) {
					$row_count = $row_count + 1;
					
				} else {
					echo "Error: " . $sql . "<br>" . $con->error;
					$row_fail = $row_fail + 1;
				}
			}
	}
echo $row_count." rows saved! </br>";
echo $row_fail." rows failed!";
}
}
?>