<?php 
include "database.php";


if(isset($_POST["pass_name"])){
	$search=$_POST["pass_name"];
	$search2=$_POST["pass_id"];
	$array=array();
	$search_data=mysqli_query($con,"select * from (
		select concat(`cfname`, ' ',coalesce(`cmname`,' '),' ',`clname`) as name,emp_number,cdepartment 
		from tbl_employees where cdepartment <> '') as d  where 
		name LIKE '%$search%' and emp_number like '%$search2%' ");		
			while ($row = mysqli_fetch_array($search_data)) {			
			$array[]=$row;
			}		
			echo json_encode($array);
}

if(isset($_POST["emp_search"])){
	$search=$_POST["emp_search"];
	$search2=$_POST["dept_search"];
	$array=array();
	$search_data=mysqli_query($con,"select * from (
		select *, concat(`cfname`, ' ',coalesce(`cmname`,' '),' ',`clname`) as name
		from tbl_employees where cdepartment <> '') as d  where 
		name LIKE '%$search%' and cdepartment like '%$search2%' ");		
			while ($row = mysqli_fetch_array($search_data)) {			
			$array[]=$row;
			}		
			echo json_encode($array);
}

if(isset($_POST["pass_dept"])){
	$search=$_POST["pass_dept"];
	 
	$array=array();
	$search_data=mysqli_query($con,"select * from cdepartment
			where cdept_name = '$search' ");
			while ($row = mysqli_fetch_array($search_data)) {
			$array[]=$row;
			}
			echo json_encode($array);
}

if(isset($_POST["hol_pass_year"])){
	$search=$_POST["hol_pass_year"];
	 
	$array=array();
	$search_data=mysqli_query($con,"select * from tbl_holidays
			where dholdate = '$search' ");
			while ($row = mysqli_fetch_array($search_data)) {
			$array[]=$row;
			}		
			echo json_encode($array);
}

if(isset($_POST["get_deps"])){
	 
	$array=array();
	$search_data=mysqli_query($con,"select * from cdepartment");		
			while ($row = mysqli_fetch_array($search_data)) {			
			$array[]=$row;
			}		
			echo json_encode($array);
}

if(isset($_POST["get_deps_up"])){
	 $get_deps_up=$_POST["get_deps_up"];
	$array=array();
	$search_data=mysqli_query($con,"select * from cdepartment where cdept_name <> '$get_deps_up'");		
			while ($row = mysqli_fetch_array($search_data)) {			
			$array[]=$row;
			}		
			echo json_encode($array);
}

if(isset($_POST["pass_year"])){
	$pass_year=$_POST["pass_year"];
	$dtr_half=$_POST["pass_dtr_half"];
	$pass_month=$_POST["pass_month"];
	$pass_day=$_POST["pass_day"];
	$pass_emp_number=$_POST["pass_emp_number"];
	$day_start;
	$day_end;
	if($dtr_half=="1-30"){
	$day_start = 1;
	$day_end = 31;	
	$go =1;
	}
	else if($dtr_half=="1-15"){
	$day_start = 1;
	$day_end = 15;
	$go =1;	
	}else{
	$day_start = 16;
	$day_end = 31;
	$go =1;	
	}
	if($go){
	$array=array();
	$search_data=mysqli_query($con,"SELECT * from(
			SELECT *,EXTRACT(YEAR FROM ddatetime) AS OrderYear
			,EXTRACT(MONTH FROM ddatetime) AS OrderMonth,
			EXTRACT(DAY FROM ddatetime) AS OrderDay, 
			CONCAT( EXTRACT(HOUR FROM ddatetime),':',EXTRACT(MINUTE FROM ddatetime),':',EXTRACT(SECOND FROM ddatetime) ) AS OrderTime,
			CONCAT( EXTRACT(HOUR FROM ddatetime),':',EXTRACT(MINUTE FROM ddatetime) ) AS OrderTime2,
			CONCAT(EXTRACT(HOUR FROM ddatetime)) AS OrderTime1,
			CONCAT(EXTRACT(MINUTE FROM ddatetime)) AS OrderTime3,
			CONCAT(EXTRACT(SECOND FROM ddatetime)) AS sec_time
			FROM `tbl_attendance`
			) AS q where emp_number = '$pass_emp_number' and OrderYear = '$pass_year'
			and OrderDay >= '$day_start' and OrderDay <= '$day_end' 
			and OrderMonth = '$pass_month' and OrderDay = '$pass_day'
			ORDER BY ddatetime ASC
			;");		
			while ($row = mysqli_fetch_array($search_data)) {			
			$array[]=$row;
			}		
			echo json_encode($array);
	}		
}

if(isset($_POST["rect_pass_year"])){
	$pass_year=$_POST["rect_pass_year"];
	$pass_month=$_POST["rect_pass_month"];
	$pass_day=$_POST["rect_pass_day"];
	$dtr_half=$_POST["pass_dtr_half"];
	$pass_emp_number=$_POST["rect_pass_emp_number"];
	$array=array();
	$day_start;
	$day_end;
	if($dtr_half=="1-30"){
	$day_start = 1;
	$day_end = 31;	
	$go =1;
	}
	else if($dtr_half=="1-15"){
	$day_start = 1;
	$day_end = 15;
	$go =1;	
	}else{
	$day_start = 16;
	$day_end = 31;
	$go =1;	
	}
	
	$search_data=mysqli_query($con,"SELECT * from(
			SELECT *,EXTRACT(YEAR FROM ddatetime) AS OrderYear
			,EXTRACT(MONTH FROM ddatetime) AS OrderMonth,
			EXTRACT(DAY FROM ddatetime) AS OrderDay, 
			CONCAT( EXTRACT(HOUR FROM ddatetime),':',EXTRACT(MINUTE FROM ddatetime),':',EXTRACT(SECOND FROM ddatetime) ) AS OrderTime,
			CONCAT( EXTRACT(HOUR FROM ddatetime),':',EXTRACT(MINUTE FROM ddatetime) ) AS OrderTime2,
			CONCAT(EXTRACT(HOUR FROM ddatetime)) AS OrderTime1,
			CONCAT(EXTRACT(MINUTE FROM ddatetime)) AS OrderTime3,
			CONCAT(EXTRACT(SECOND FROM ddatetime)) AS sec_time
			FROM `tbl_attendance`
			) AS q where emp_number = '$pass_emp_number' and OrderYear = '$pass_year'
			and OrderDay >= '$day_start' and OrderDay <= '$day_end'
			and OrderMonth = '$pass_month' and OrderDay = '$pass_day'
			ORDER BY ddatetime ASC
			;");		
			while ($row = mysqli_fetch_array($search_data)) {			
			$array[]=$row;
			}		
			echo json_encode($array);
}


if(isset($_POST["input_hr"])){
	$count_saved = 0;
	$input_hr=$_POST["input_hr"];
	$input_min=$_POST["input_min"];
	$rect_io=$_POST["rect_io"];
	$get_month=$_POST["mnth"];
	$get_year=$_POST["yr"];
	$emp=$_POST["emp"];
	$get_day_rec=$_POST["dday"];
	$attendance;
	
	for($i=0;$i<count($input_hr);$i++)
	{
	$attendance = $get_year."-".$get_month."-".$get_day_rec." ".$input_hr[$i].":".$input_min[$i].":00"; 	
	if($input_hr[$i]){
	 $sql1 = mysqli_query($con,"SELECT coalesce(MAX(id),0) + 1 as ss from tbl_attendance"); 
			$row1 = $sql1->fetch_assoc(); 
			//echo $row1["ss"];
			$increment_id = $row1["ss"];

	$save_scanlogs=mysqli_query($con,"
	INSERT INTO tbl_attendance (`id`,`cin/out`,`emp_number`,`ddatetime`)
			VALUES
			(
			'$increment_id',
			'$rect_io[$i]',
			'$emp',
			'$attendance'
			 )
	");
	if($save_scanlogs){
	$count_saved = $count_saved + 1;
	 
	}
	else{
	echo mysql_errno($con) . ": " . mysql_error($con) . "\n";	
	}
	
	}
	
	
	}	
	echo $count_saved."row/s saved";
}


if(isset($_POST["del_id"])){
	 
	$del_id=$_POST["del_id"];
	$del_scanlogs=mysqli_query($con,"
	delete from tbl_attendance where id = $del_id
	");
	if($del_scanlogs){
	echo "Data Removed";
	}
	else{
	echo mysql_errno($con) . ": " . mysql_error($con) . "\n";	
	}
	
	 
}

if(isset($_POST["del_hol"])){
	 
	$del_id=$_POST["del_hol"];
	$del_scanlogs=mysqli_query($con,"
	delete from tbl_holidays where id = $del_id
	");
	if($del_scanlogs){
	echo "Data Removed";
	}
	else{
	echo mysql_errno($con) . ": " . mysql_error($con) . "\n";	
	}
}

if(isset($_POST['signin_username'])){
        $signin_username = $_POST['signin_username'];
        $signin_password = md5($_POST['signin_password']);

		$array=array();
		$search_data=mysqli_query($con,"select * from tbl_users
			where cuser_name = '$signin_username' and cpassword = '$signin_password'");		
			while ($row = mysqli_fetch_array($search_data)) {			
			$array[]=$row;
			}		
			echo json_encode($array);
    }

if(isset($_POST['edit_stat'])){
    $edit_stat=$_POST["edit_stat"];
    $fname=$_POST["fname"];
	$mname=$_POST["mname"];
	$lname=$_POST["lname"];
	$ext=$_POST["ext"];
	$emp_pos=$_POST["emp_pos"];
	$emp_dept=$_POST["emp_dept"];
	$emp_id=$_POST["emp_id"];
	$emp_dtr=$_POST["emp_dtr"];
   
   $update_data=mysqli_query($con,"
   UPDATE
  `dtr`.`tbl_employees`
	SET
	  `emp_number` = '$emp_dtr',
	  `cfname` = '$fname',
	  `cmname` = '$mname',
	  `clname` = '$lname',
	  `cextname` = '$ext',
	  `cposition` = '$emp_pos',
	  `cdepartment` = '$emp_dept',
	  `cemp_id` = '$emp_id'
	WHERE `emp_number` = '$edit_stat';

   ");	
	$save_success = array();
	$save_fail = array();
	if($update_data){
		$save_success = array('save_success' => "Employee " . $fname . " " . $lname . " has been successfully updated");
		//echo "Employee" . $fname . " " . $lname . "added";
	}
	else{
		$save_fail = array('save_fail' => "Error description: " . mysqli_error($con));
		//echo "Error description: " . mysqli_error($con);
	}
	
	$result = array_merge($save_success, $save_fail);
	echo json_encode($result);
   }

if(isset($_POST["save_stat"])){
	$fname=$_POST["fname"];
	$mname=$_POST["mname"];
	$lname=$_POST["lname"];
	$ext=$_POST["ext"];
	$emp_pos=$_POST["emp_pos"];
	$emp_dept=$_POST["emp_dept"];
	$emp_id=$_POST["emp_id"];
	$emp_dtr=$_POST["emp_dtr"];
	 
	 
	$insert_data=mysqli_query($con,"
	INSERT INTO `dtr`.`tbl_employees`(
	  `emp_number`,
	  `cfname`,
	  `cmname`,
	  `clname`,
	  `cextname`,
	  `cposition`,
	  `cdepartment`,
	  `cimage_path`,
	  `cemp_id`
	)
	VALUES
	  (
		'$emp_dtr',
		UPPER('$fname'),
		UPPER('$mname'),
		UPPER('$lname'),
		UPPER('$ext'),
		'$emp_pos',
		'$emp_dept',
		'',
		'$emp_id'
	  );
	");		
	$save_success = array();
	$save_fail = array();
	if($insert_data){
		$save_success = array('save_success' => "Employee " . $fname . " " . $lname . " has been successfully added");
		//echo "Employee" . $fname . " " . $lname . "added";
	}
	else{
		$save_fail = array('save_fail' => "Error description: " . mysqli_error($con));
		//echo "Error description: " . mysqli_error($con);
	}
	
	$result = array_merge($save_success, $save_fail);
	echo json_encode($result);		 
}


// if (isset($_POST['emp_fname']) && isset($_POST['emp_mname']) && isset($_POST['emp_lname']) && isset($_POST['emp_num']) && isset($_POST['emp_unit'])) {
//     $host = 'localhost'; 
//     $dbname = 'dtr'; 
//     $username = 'root'; 
//     $password = ''; 

//     try {
//         $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
//         $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

//         $fname = $_POST['emp_fname'];
//         $mname = $_POST['emp_mname'];
//         $lname = $_POST['emp_lname'];
//         $extname = $_POST['emp_extname'];
//         $emp_id = $_POST['emp_num'];
//         $department = $_POST['emp_unit'];

//         $stmt = $pdo->prepare("INSERT INTO tbl_employees (cfname, cmname, clname, cextname, emp_number, cdepartment) 
//                                VALUES (UPPER(:cfname),UPPER(:cmname),UPPER( :clname), UPPER(:cextname), UPPER(:emp_number), UPPER(:cdepartment))");

//         $stmt->bindParam(':cfname', $fname);
//         $stmt->bindParam(':cmname', $mname);
//         $stmt->bindParam(':clname', $lname);
//         $stmt->bindParam(':cextname', $extname);
//         $stmt->bindParam(':emp_number', $emp_id);
//         $stmt->bindParam(':cdepartment', $department);

//         if($stmt->execute()) {
//             echo "success";
//         } else {
//             echo "Error inserting data.";
//         }
//     } catch (PDOException $e) {
//         echo "Error: " . $e->getMessage();
//     }
// }


if (isset($_POST['emp_fname'], $_POST['emp_mname'], $_POST['emp_lname'], $_POST['emp_num'], $_POST['emp_unit'])) {
    
    // Get and sanitize input values
    $fname = trim($_POST['emp_fname']);
    $mname = trim($_POST['emp_mname']);
    $lname = trim($_POST['emp_lname']);
    $extname = isset($_POST['emp_extname']) ? trim($_POST['emp_extname']) : null;
    $emp_id = trim($_POST['emp_num']);
    $department = trim($_POST['emp_unit']);

    // Ensure required fields are filled
    if (empty($fname) || empty($lname) || empty($emp_id) || empty($department)) {
        echo json_encode(["status" => "error", "message" => "Required fields are missing."]);
        exit;
    }

    try {
        // Prepare the SQL statement
        $stmt = $pdo->prepare("INSERT INTO tbl_employees 
            (cfname, cmname, clname, cextname, emp_number, cdepartment) 
            VALUES (UPPER(:cfname), UPPER(:cmname), UPPER(:clname), UPPER(:cextname), :emp_number, UPPER(:cdepartment))");

        $stmt->bindParam(':cfname', $fname);
        $stmt->bindParam(':cmname', $mname);
        $stmt->bindParam(':clname', $lname);
        $stmt->bindParam(':cextname', $extname);
        $stmt->bindParam(':emp_number', $emp_id);
        $stmt->bindParam(':cdepartment', $department);

        // Execute SQL query
        if ($stmt->execute()) {
            echo json_encode(["status" => "success", "message" => "Employee added successfully."]);
        } else {
            echo json_encode(["status" => "error", "message" => "Error inserting data."]);
        }
    } catch (PDOException $e) {
        echo json_encode(["status" => "error", "message" => "Database Error: " . $e->getMessage()]);
    }
} 


if (isset($_FILES["file"])) {
	$row_count = 0;
	$row_fail = 0;
    $go = 0;
    
    $upload_dir = $_SERVER['DOCUMENT_ROOT'] . '/uploads/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $file_name = $_FILES['file']['name'];
    $file_tmp = $_FILES['file']['tmp_name'];
    $target_file = $upload_dir . basename($file_name);

    if (move_uploaded_file($file_tmp, $target_file)) {
        $go = 1;
    } else {
        echo "Upload failed. Target path: $target_file";
        exit;  
    }

    if ($go == 1) {
        $txt_file = file_get_contents($target_file);
        $txt_file = str_replace("\r\n", "\n", $txt_file);
        $rows = explode("\n", $txt_file);
        
        if (empty(end($rows))) {
            array_pop($rows);
        }

        foreach ($rows as $row => $data) {
            $txt_file = str_replace("\r\n", "\t", $txt_file);
            $row_data = explode("\t", ltrim($data));

            $info[$row]['No'] = $row_data[0];
            $info[$row]['DateTime'] = $row_data[1];
            $info[$row]['IN/OUT'] = $row_data[3];

            $sd = $info[$row]['DateTime'];
            $io = $info[$row]['IN/OUT'];
            $en = $info[$row]['No'];

            $sqlcheck = mysqli_query($con, "SELECT * FROM `tbl_attendance` WHERE `cin/out` = '$io' AND `ddatetime` = '$sd' AND `emp_number` = '$en'");
            $num_rows = mysqli_num_rows($sqlcheck);

            if ($num_rows < 1) {
                $sql1 = mysqli_query($con, "SELECT COALESCE(MAX(id), 0) + 1 AS ss FROM tbl_attendance");
                $row1 = $sql1->fetch_assoc();
                $increment_id = $row1['ss'];

                $sql = "INSERT INTO tbl_attendance (`id`, `cin/out`, `emp_number`, `ddatetime`) 
                        VALUES ('$increment_id', '$io', '$en', '$sd')";
                
                if ($con->query($sql) === TRUE) {
                    $row_count++;
                } else {
                    $row_fail++;
                }
            }
        }

        echo "$row_count rows saved!";
        echo "$row_fail rows failed!";
    }
}


if(isset($_POST['action'])){

	$array=array();
	$search_data=mysqli_query($con,"select * from tbl_holidays order by id desc");
			while ($row = mysqli_fetch_array($search_data)) {
			$array[]=$row;
			}
			echo json_encode($array);
}


if(isset($_POST['description']) && isset($_POST['day_holiday'])) {
    $description = trim($_POST['description']);
    $day_holiday = trim($_POST['day_holiday']);
    
    if (DateTime::createFromFormat('Y-m-d\TH:i', $holiday_datetime) === false) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid date-time format']);
        exit;
    
	}

    // Convert the datetime to MySQL format (Y-m-d H:i:s)
    $date = DateTime::createFromFormat('Y-m-d\TH:i', $holiday_datetime);
    $formatted_datetime = $date->format('Y-m-d H:i:s'); 

    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $pdo->prepare("INSERT INTO tbl_holidays (choldesc, dholdate) 
                               VALUES (UPPER(:description),UPPER (:day_holiday)");

        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':day_holiday', $day_holiday);

        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'New Holiday is Successfully Added!']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Error inserting data']);
        }
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
    } 
	}
	 


/*SELECT * from(
SELECT *,EXTRACT(YEAR FROM ddatetime) AS OrderYear,EXTRACT(MONTH FROM ddatetime) AS OrderMonth,
EXTRACT(DAY FROM ddatetime) AS OrderDay, concat( EXTRACT(HOUR FROM ddatetime),':',EXTRACT(MINUTE FROM ddatetime),':',EXTRACT(SECOND FROM ddatetime) ) AS OrderTime
FROM `tbl_attendance`
) as q*/
?>