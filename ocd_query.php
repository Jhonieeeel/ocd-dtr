<?php 

header('Content-Type: application/json'); // Force JSON output
error_reporting(E_ALL);
ini_set('display_errors', 1); // Show all PHP errors
ob_start(); // Buffer output

include "database.php";


if(isset($_POST["pass_name"])){
	$search = $_POST["pass_name"];
    $search2 = $_POST["pass_id"];

    $array = [];

    try {
        // Prepare the SQL query with placeholders
        $sql = "SELECT * FROM (
                    SELECT CONCAT(`cfname`, ' ', COALESCE(`cmname`, ' '), ' ', `clname`) AS name, 
                           emp_number, 
                           cdepartment 
                    FROM tbl_employees 
                    WHERE cdepartment <> ''
                ) AS d  
                WHERE name LIKE :search AND emp_number LIKE :search2";

        $stmt = $pdo->prepare($sql);

        // Bind parameters
        $stmt->execute([
            ':search' => "%$search%",
            ':search2' => "%$search2%"
        ]);

        // Fetch the data
        $array = $stmt->fetchAll(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        $array = ["error" => "Database error: " . $e->getMessage()];
    }

    // Output as JSON
    echo json_encode($array);
}

if (isset($_POST["emp_search"])) {
    $search = $_POST["emp_search"];
    $search2 = $_POST["dept_search"];

    $array = [];

    try {
        // Prepare the SQL query with placeholders
        $sql = "SELECT * FROM (
                    SELECT *, 
                           CONCAT(`cfname`, ' ', COALESCE(`cmname`, ' '), ' ', `clname`) AS name
                    FROM tbl_employees 
                    WHERE cdepartment <> ''
                ) AS d  
                WHERE name LIKE :search AND cdepartment LIKE :search2";

        $stmt = $pdo->prepare($sql);

        // Bind parameters with wildcard (%) for LIKE search
        $stmt->execute([
            ':search' => "%$search%",
            ':search2' => "%$search2%"
        ]);

        // Fetch the data as associative array
        $array = $stmt->fetchAll(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        $array = ["error" => "Database error: " . $e->getMessage()];
    }

    // Output as JSON
    echo json_encode($array);
}

if (isset($_POST["pass_dept"])) {  // ✅ Trigger function when POST request is received
    $array = [];

    try {
        // ✅ Select all records from cdepartment (NO FILTER)
        $sql = "SELECT * FROM cdepartment";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();

        // ✅ Fetch all results as an associative array
        $array = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // ✅ Return an empty array if no data is found
        if (!$array) {
            $array = [];
        }
    } catch (PDOException $e) {
        $array = ["error" => "Database error: " . $e->getMessage()];
    }

    // ✅ Capture unexpected output
    $output = ob_get_clean();
    if (!empty($output)) {
        echo json_encode(["error" => "Unexpected output: " . $output]);
        exit;
    }

    // ✅ Return JSON response
    echo json_encode($array);
    exit;
}


if (isset($_POST["hol_pass_year"])) {
    $search = $_POST["hol_pass_year"];

    $array = [];

    try {
        // Prepare the SQL query with a placeholder
        $sql = "SELECT * FROM tbl_holidays WHERE dholdate = :search";
        $stmt = $pdo->prepare($sql);

        // Bind parameter
        $stmt->execute([':search' => $search]);

        // Fetch the data as an associative array
        $array = $stmt->fetchAll(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        $array = ["error" => "Database error: " . $e->getMessage()];
    }

    // Output as JSON
    echo json_encode($array);
}

if (isset($_POST["get_deps"])) {
    $array = [];

    try {
        // Prepare and execute the SQL query
        $sql = "SELECT * FROM cdepartment";
        $stmt = $pdo->query($sql); // No parameters needed, so we use query()

        // Fetch the data as an associative array
        $array = $stmt->fetchAll(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        $array = ["error" => "Database error: " . $e->getMessage()];
    }

    // Output as JSON
    echo json_encode($array);
}

if (isset($_POST["get_deps_up"])) {
    $get_deps_up = $_POST["get_deps_up"];
    $array = [];

    try {
        // Prepare the SQL query with a placeholder
        $sql = "SELECT * FROM cdepartment WHERE cdept_name <> :get_deps_up";
        $stmt = $pdo->prepare($sql);

        // Bind parameter
        $stmt->execute([':get_deps_up' => $get_deps_up]);

        // Fetch the data as an associative array
        $array = $stmt->fetchAll(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        $array = ["error" => "Database error: " . $e->getMessage()];
    }

    // Output as JSON
    echo json_encode($array);
}

if (isset($_POST["pass_year"])) {
    $pass_year = $_POST["pass_year"];
    $dtr_half = $_POST["pass_dtr_half"];
    $pass_month = $_POST["pass_month"];
    $pass_day = $_POST["pass_day"];
    $pass_emp_number = $_POST["pass_emp_number"];

    // Determine day range based on $dtr_half
    if ($dtr_half == "1-30") {
        $day_start = 1;
        $day_end = 31;
    } elseif ($dtr_half == "1-15") {
        $day_start = 1;
        $day_end = 15;
    } else {
        $day_start = 16;
        $day_end = 31;
    }

    $array = [];

    try {
        // Prepare the SQL query with placeholders
        $sql = "SELECT * FROM (
                    SELECT *, 
                        EXTRACT(YEAR FROM ddatetime) AS OrderYear,
                        EXTRACT(MONTH FROM ddatetime) AS OrderMonth,
                        EXTRACT(DAY FROM ddatetime) AS OrderDay, 
                        CONCAT(EXTRACT(HOUR FROM ddatetime), ':', EXTRACT(MINUTE FROM ddatetime), ':', EXTRACT(SECOND FROM ddatetime)) AS OrderTime,
                        CONCAT(EXTRACT(HOUR FROM ddatetime), ':', EXTRACT(MINUTE FROM ddatetime)) AS OrderTime2,
                        CONCAT(EXTRACT(HOUR FROM ddatetime)) AS OrderTime1,
                        CONCAT(EXTRACT(MINUTE FROM ddatetime)) AS OrderTime3,
                        CONCAT(EXTRACT(SECOND FROM ddatetime)) AS sec_time
                    FROM `tbl_attendance`
                ) AS q 
                WHERE emp_number = :pass_emp_number 
                    AND OrderYear = :pass_year
                    AND OrderDay BETWEEN :day_start AND :day_end
                    AND OrderMonth = :pass_month
                    AND OrderDay = :pass_day
                ORDER BY ddatetime ASC";

        $stmt = $pdo->prepare($sql);

        // Bind parameters
        $stmt->execute([
            ':pass_emp_number' => $pass_emp_number,
            ':pass_year' => $pass_year,
            ':day_start' => $day_start,
            ':day_end' => $day_end,
            ':pass_month' => $pass_month,
            ':pass_day' => $pass_day
        ]);

        // Fetch the data as an associative array
        $array = $stmt->fetchAll(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        $array = ["error" => "Database error: " . $e->getMessage()];
    }

    // Output as JSON
    echo json_encode($array);
}


if (isset($_POST["rect_pass_year"])) {
    $pass_year = $_POST["rect_pass_year"];
    $pass_month = $_POST["rect_pass_month"];
    $pass_day = $_POST["rect_pass_day"];
    $dtr_half = $_POST["pass_dtr_half"];
    $pass_emp_number = $_POST["rect_pass_emp_number"];

    // Determine day range based on $dtr_half
    if ($dtr_half == "1-30") {
        $day_start = 1;
        $day_end = 31;
    } elseif ($dtr_half == "1-15") {
        $day_start = 1;
        $day_end = 15;
    } else {
        $day_start = 16;
        $day_end = 31;
    }

    $array = [];

    try {
        // Prepare the SQL query with placeholders
        $sql = "SELECT * FROM (
                    SELECT *, 
                        EXTRACT(YEAR FROM ddatetime) AS OrderYear,
                        EXTRACT(MONTH FROM ddatetime) AS OrderMonth,
                        EXTRACT(DAY FROM ddatetime) AS OrderDay, 
                        CONCAT(EXTRACT(HOUR FROM ddatetime), ':', EXTRACT(MINUTE FROM ddatetime), ':', EXTRACT(SECOND FROM ddatetime)) AS OrderTime,
                        CONCAT(EXTRACT(HOUR FROM ddatetime), ':', EXTRACT(MINUTE FROM ddatetime)) AS OrderTime2,
                        CONCAT(EXTRACT(HOUR FROM ddatetime)) AS OrderTime1,
                        CONCAT(EXTRACT(MINUTE FROM ddatetime)) AS OrderTime3,
                        CONCAT(EXTRACT(SECOND FROM ddatetime)) AS sec_time
                    FROM `tbl_attendance`
                ) AS q 
                WHERE emp_number = :pass_emp_number 
                    AND OrderYear = :pass_year
                    AND OrderDay BETWEEN :day_start AND :day_end
                    AND OrderMonth = :pass_month
                    AND OrderDay = :pass_day
                ORDER BY ddatetime ASC";

        $stmt = $pdo->prepare($sql);

        // Bind parameters
        $stmt->execute([
            ':pass_emp_number' => $pass_emp_number,
            ':pass_year' => $pass_year,
            ':day_start' => $day_start,
            ':day_end' => $day_end,
            ':pass_month' => $pass_month,
            ':pass_day' => $pass_day
        ]);

        // Fetch the data as an associative array
        $array = $stmt->fetchAll(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        $array = ["error" => "Database error: " . $e->getMessage()];
    }

    // Output as JSON
    echo json_encode($array);
}


if (isset($_POST["input_hr"])) {
    $count_saved = 0;
    $input_hr = $_POST["input_hr"];
    $input_min = $_POST["input_min"];
    $rect_io = $_POST["rect_io"];
    $get_month = $_POST["mnth"];
    $get_user = $_POST["cheat"];
    $get_year = $_POST["yr"];
    $emp = $_POST["emp"];
    $get_day_rec = $_POST["dday"];
    
    //echo $get_user[0];

    try {
        // Start transaction
        $pdo->beginTransaction();
        if($get_user=="test"){
                for ($i = 0; $i < count($input_hr); $i++) {
                if (!empty($input_hr[$i]) && !empty($rect_io[$i])) {  
                    // Construct datetime
                    $attendance = "$get_year-$get_month-$get_day_rec {$input_hr[$i]}:{$input_min[$i]}:00";

                    // Insert record (without ID, let MySQL handle it)
                    $sql = "INSERT INTO tbl_attendance (`cin_out`, emp_number, ddatetime, Modified) 
                            VALUES (:rect_io, :emp, :attendance, 0)";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([
                        ':rect_io' => $rect_io[$i],
                        ':emp' => $emp,
                        ':attendance' => $attendance
                    ]);

                    $count_saved++;
                }
                }
        }
        else{
               for ($i = 0; $i < count($input_hr); $i++) {
                if (!empty($input_hr[$i]) && !empty($rect_io[$i])) {  
                    // Construct datetime
                    $attendance = "$get_year-$get_month-$get_day_rec {$input_hr[$i]}:{$input_min[$i]}:00";

                    // Insert record (without ID, let MySQL handle it)
                    $sql = "INSERT INTO tbl_attendance (`cin_out`, emp_number, ddatetime, Modified) 
                            VALUES (:rect_io, :emp, :attendance, 1)";

                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([
                        ':rect_io' => $rect_io[$i],
                        ':emp' => $emp,
                        ':attendance' => $attendance
                    ]);

                    $count_saved++;
                }
                }
        }
        
        // Commit transaction
        $pdo->commit();
        echo json_encode(["success" => "$count_saved row/s saved"]);

    } catch (PDOException $e) {
        // Rollback transaction if any error occurs
        $pdo->rollBack();
        echo json_encode(["error" => "Database error: " . $e->getMessage()]);
    }
}


if (isset($_POST["del_id"])) {
    header('Content-Type: application/json'); // ✅ Ensure JSON response
    error_reporting(E_ALL);
    ini_set('display_errors', 1);

    $del_id = $_POST["del_id"];

    try {
        // Prepare the DELETE query
        $sql = "DELETE FROM tbl_attendance WHERE id = :del_id";
        $stmt = $pdo->prepare($sql);

        // Execute the query with the bound parameter
        if ($stmt->execute([':del_id' => $del_id])) {
            echo json_encode(["status" => "success", "message" => "Data Removed"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Unable to delete record"]);
        }
    } catch (PDOException $e) {
        echo json_encode(["status" => "error", "message" => "Database error: " . $e->getMessage()]);
    }
    exit; // ✅ Ensure script stops after returning JSON
}


if (isset($_POST["del_hol"])) {
    $del_id = $_POST["del_hol"];

    try {
        // Prepare the DELETE query
        $sql = "DELETE FROM tbl_holidays WHERE id = :del_id";
        $stmt = $pdo->prepare($sql);

        // Execute the query with the bound parameter
        if ($stmt->execute([':del_id' => $del_id])) {
            echo json_encode(["status" => "success", "message" => "Data Removed"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Unable to delete record."]);
        }
    } catch (PDOException $e) {
        echo json_encode(["status" => "error", "message" => "Database error: " . $e->getMessage()]);
    }
    exit;
}

if (isset($_POST["del_sig"])) {
    $del_id = $_POST["del_sig"];

    try {
        // Prepare the DELETE query
        $sql = "DELETE FROM cdepartment WHERE id = :del_id";
        $stmt = $pdo->prepare($sql);

        // Execute the query with the bound parameter
        if ($stmt->execute([':del_id' => $del_id])) {
            echo json_encode(["status" => "success", "message" => "Data Removed"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Unable to delete record."]);
        }
    } catch (PDOException $e) {
        echo json_encode(["status" => "error", "message" => "Database error: " . $e->getMessage()]);
    }
    exit;
}

if (isset($_POST['signin_username'])) {
    $signin_username = $_POST['signin_username'];
    $signin_password = $_POST['signin_password']; // No need to hash here, will verify later

    $array = [];

    try {
        // Prepare the SQL query with a placeholder
        $sql = "SELECT * FROM tbl_users WHERE cuser_name = :signin_username";
        $stmt = $pdo->prepare($sql);

        // Execute with bound parameters
        $stmt->execute([':signin_username' => $signin_username]);

        // Fetch user data
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            // Verify password (assuming passwords are stored using password_hash())
            if (password_verify($signin_password, $user['cpassword'])) {
                // Remove password from response for security
                unset($user['cpassword']);
                $array[] = $user;
            }
        }

    } catch (PDOException $e) {
        $array = ["error" => "Database error: " . $e->getMessage()];
    }

    // Output as JSON
    echo json_encode($array);
}

if (isset($_POST['edit_stat'])) {
    $edit_stat = $_POST["edit_stat"];
    $fname = $_POST["fname"];
    $mname = $_POST["mname"];
    $lname = $_POST["lname"];
    $ext = $_POST["ext"];
    $emp_pos = $_POST["emp_pos"];
    $emp_dept = $_POST["emp_dept"];
    $emp_id = $_POST["emp_id"];
    $emp_dtr = $_POST["emp_dtr"];

    try {
        // Prepare the UPDATE SQL query with placeholders
        $sql = "UPDATE `dtr`.`tbl_employees`
                SET `emp_number` = :emp_dtr,
                    `cfname` = :fname,
                    `cmname` = :mname,
                    `clname` = :lname,
                    `cextname` = :ext,
                    `cposition` = :emp_pos,
                    `cdepartment` = :emp_dept,
                    `cemp_id` = :emp_id
                WHERE `emp_number` = :edit_stat";

        $stmt = $pdo->prepare($sql);

        // Execute the query with bound parameters
        $stmt->execute([
            ':emp_dtr' => $emp_dtr,
            ':fname' => $fname,
            ':mname' => $mname,
            ':lname' => $lname,
            ':ext' => $ext,
            ':emp_pos' => $emp_pos,
            ':emp_dept' => $emp_dept,
            ':emp_id' => $emp_id,
            ':edit_stat' => $edit_stat
        ]);

        // Check if update was successful
        if ($stmt->rowCount() > 0) {
            $response = ['save_success' => "Employee $fname $lname has been successfully updated"];
        } else {
            $response = ['save_fail' => "No changes were made or employee not found"];
        }
    } catch (PDOException $e) {
        $response = ['save_fail' => "Database error: " . $e->getMessage()];
    }

    // Output as JSON
    echo json_encode($response);
}

if (isset($_POST["save_stat"])) {
    $fname = $_POST["fname"];
    $mname = $_POST["mname"];
    $lname = $_POST["lname"];
    $ext = $_POST["ext"];
    $emp_pos = $_POST["emp_pos"];
    $emp_dept = $_POST["emp_dept"];
    $emp_id = $_POST["emp_id"];
    $emp_dtr = $_POST["emp_dtr"];

    try {
        // Prepare the INSERT SQL query with placeholders
        $sql = "INSERT INTO `dtr`.`tbl_employees` (
                    `emp_number`,
                    `cfname`,
                    `cmname`,
                    `clname`,
                    `cextname`,
                    `cposition`,
                    `cdepartment`,
                    `cimage_path`,
                    `cemp_id`
                ) VALUES (
                    :emp_dtr,
                    UPPER(:fname),
                    UPPER(:mname),
                    UPPER(:lname),
                    UPPER(:ext),
                    :emp_pos,
                    :emp_dept,
                    '',
                    :emp_id
                )";

        $stmt = $pdo->prepare($sql);

        // Execute the query with bound parameters
        $stmt->execute([
            ':emp_dtr' => $emp_dtr,
            ':fname' => $fname,
            ':mname' => $mname,
            ':lname' => $lname,
            ':ext' => $ext,
            ':emp_pos' => $emp_pos,
            ':emp_dept' => $emp_dept,
            ':emp_id' => $emp_id
        ]);

        // Check if insertion was successful
        if ($stmt->rowCount() > 0) {
            $response = ['save_success' => "Employee $fname $lname has been successfully added"];
        } else {
            $response = ['save_fail' => "Error: No record was inserted"];
        }
    } catch (PDOException $e) {
        $response = ['save_fail' => "Database error: " . $e->getMessage()];
    }

    // Output as JSON
    echo json_encode($response);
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
    $skipped_rows = []; // ✅ Store skipped row numbers
    $go = 0;

    // ✅ Define Upload Directory
    $upload_dir = $_SERVER['DOCUMENT_ROOT'] . '/uploads/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $file_name = $_FILES['file']['name'];
    $file_tmp = $_FILES['file']['tmp_name'];
    $target_file = $upload_dir . basename($file_name);

    // ✅ Move uploaded file securely
    if (is_uploaded_file($file_tmp) && move_uploaded_file($file_tmp, $target_file)) {
        $go = 1;
    } else {
        echo json_encode(["error" => "Upload failed. Target path: $target_file"]);
        exit;
    }

    if ($go == 1) {
        // ✅ Read File & Process Rows
        $txt_file = file_get_contents($target_file);
        $txt_file = str_replace("\r\n", "\n", $txt_file);
        $rows = explode("\n", $txt_file);

        if (empty(end($rows))) {
            array_pop($rows); // Remove empty last row if exists
        }

        try {
            $pdo->beginTransaction(); // ✅ Begin transaction

            foreach ($rows as $index => $data) {
                $row_data = explode("\t", ltrim($data)); // ✅ Use tab delimiter

                // ✅ Ensure correct column indexes exist
                $en = isset($row_data[0]) ? trim($row_data[0]) : null; // Employee Number
                $sd = isset($row_data[1]) ? trim($row_data[1]) : null; // DateTime
                $io = isset($row_data[3]) ? trim($row_data[3]) : null; // IN/OUT ✅ FIXED

                // ✅ Validate required fields before proceeding
                if (!$en || !$sd || $io === null) {
                    $skipped_rows[] = $index + 1; // ✅ Store line number (1-based index)
                    error_log("Skipping row $index: Missing required data.");
                    $row_fail++;
                    continue;
                }

                // ✅ Ensure valid DATETIME format
                $formatted_date = strtotime($sd) ? date('Y-m-d H:i:s', strtotime($sd)) : null;
                if (!$formatted_date) {
                    $skipped_rows[] = $index + 1; // ✅ Store line number
                    error_log("Skipping row $index: Invalid date format - $sd");
                    $row_fail++;
                    continue;
                }

                // ✅ Check if record already exists
                $sqlcheck = "SELECT COUNT(*) FROM `tbl_attendance` WHERE `cin_out` = :io AND `ddatetime` = :sd AND `emp_number` = :en";
                $stmt_check = $pdo->prepare($sqlcheck);
                $stmt_check->execute([
                    ':io' => $io,
                    ':sd' => $formatted_date,
                    ':en' => $en
                ]);
                $num_rows = $stmt_check->fetchColumn();

                if ($num_rows < 1) {
                    // ✅ Insert data
                    $sql = "INSERT INTO `tbl_attendance` (`cin_out`, `emp_number`, `ddatetime`) 
                            VALUES (:io, :en, :sd)";
                    $stmt = $pdo->prepare($sql);

                    if ($stmt->execute([
                        ':io' => $io,
                        ':en' => $en,
                        ':sd' => $formatted_date
                    ])) {
                        $row_count++;
                    } else {
                        $row_fail++;
                        $skipped_rows[] = $index + 1; // ✅ Store line number
                    }
                }
            }

            $pdo->commit(); // ✅ Commit transaction
            echo json_encode([
                "success" => "$row_count rows saved!",
                "failures" => "$row_fail rows failed!",
                "skipped_lines" => $skipped_rows // ✅ Include skipped lines
            ]);

        } catch (PDOException $e) {
            $pdo->rollBack();
            echo json_encode(["error" => "Database error: " . $e->getMessage()]);
        }
    }
}



// if (isset($_FILES["file"])) {
//     $row_count = 0;
//     $row_fail = 0;
//     $go = 0;

//     $upload_dir = $_SERVER['DOCUMENT_ROOT'] . '/uploads/';
//     if (!is_dir($upload_dir)) {
//         mkdir($upload_dir, 0777, true);
//     }

//     $file_name = $_FILES['file']['name'];
//     $file_tmp = $_FILES['file']['tmp_name'];
//     $target_file = $upload_dir . basename($file_name);

//     // Move uploaded file securely
//     if (is_uploaded_file($file_tmp) && move_uploaded_file($file_tmp, $target_file)) {
//         $go = 1;
//     } else {
//         echo json_encode(["error" => "Upload failed. Target path: $target_file"]);
//         exit;
//     }

//     if ($go == 1) {
//         $txt_file = file_get_contents($target_file);
//         $txt_file = str_replace("\r\n", "\n", $txt_file);
//         $rows = explode("\n", $txt_file);

//         if (empty(end($rows))) {
//             array_pop($rows);
//         }

//         try {
//             // Begin transaction
//             $pdo->beginTransaction();

//             foreach ($rows as $row => $data) {
//                 $txt_file = str_replace("\r\n", "\t", $txt_file);
//                 $row_data = explode("\t", ltrim($data));

//                 $en = $row_data[0]; // Employee Number
//                 $sd = $row_data[1]; // DateTime
//                 $io = $row_data[3]; // IN/OUT

//                 // Check if record already exists
//                 $sqlcheck = "SELECT COUNT(*) FROM `tbl_attendance` WHERE `cin_out` = :io AND `ddatetime` = :sd AND `emp_number` = :en";
//                 $stmt_check = $pdo->prepare($sqlcheck);
//                 $stmt_check->execute([
//                     ':io' => $io,
//                     ':sd' => $sd,
//                     ':en' => $en
//                 ]);

//                 $num_rows = $stmt_check->fetchColumn();

//                 if ($num_rows < 1) {
//                     // Get next increment ID
//                     $sql1 = "SELECT COALESCE(MAX(id), 0) + 1 AS ss FROM tbl_attendance";
//                     $stmt1 = $pdo->query($sql1);
//                     $increment_id = $stmt1->fetchColumn();

//                     // Insert new record
//                     $sql = "INSERT INTO tbl_attendance (`id`, `cin_out`, `emp_number`, `ddatetime`) 
//                             VALUES (:id, :io, :en, :sd)";
//                     $stmt = $pdo->prepare($sql);
                    
//                     if ($stmt->execute([
//                         ':id' => $increment_id,
//                         ':io' => $io,
//                         ':en' => $en,
//                         ':sd' => $sd
//                     ])) {
//                         $row_count++;
//                     } else {
//                         $row_fail++;
//                     }
//                 }
//             }

//             // Commit transaction
//             $pdo->commit();
//             echo json_encode(["success" => "$row_count rows saved!", "failures" => "$row_fail rows failed!"]);

//         } catch (PDOException $e) {
//             $pdo->rollBack();
//             echo json_encode(["error" => "Database error: " . $e->getMessage()]);
//         }
//     }
// }


// if (isset($_POST['action'])) {
//     $array = [];

//     try {
//         // Prepare and execute the SQL query
//         $sql = "SELECT * FROM tbl_holidays ORDER BY dholdate DESC";
//         $stmt = $pdo->query($sql); // No parameters needed, so we use query()

//         // Fetch the data as an associative array
//         $array = $stmt->fetchAll(PDO::FETCH_ASSOC);

//     } catch (PDOException $e) {
//         $array = ["error" => "Database error: " . $e->getMessage()];
//     }

//     // Output as JSON
//     echo json_encode($array);
// }

if (isset($_POST["action"]) && $_POST["action"] == 1) {
    header('Content-Type: application/json'); // Ensure JSON response

    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // ✅ Fetch holidays and order them by date (latest first)
        $stmt = $pdo->prepare("SELECT * FROM tbl_holidays ORDER BY dholdate DESC");
        $stmt->execute();
        $holidays = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode($holidays);
    } catch (PDOException $e) {
        echo json_encode(["status" => "error", "message" => "Database error: " . $e->getMessage()]);
    }
    exit;
}

if (isset($_POST["sig_action"]) && $_POST["sig_action"] == 1) {
    header('Content-Type: application/json'); // Ensure JSON response

    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // ✅ Fetch holidays and order them by date (latest first)
        $stmt = $pdo->prepare("SELECT * FROM cdepartment ORDER BY id ASC");
        $stmt->execute();
        $signatories = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode($signatories);
    } catch (PDOException $e) {
        echo json_encode(["status" => "error", "message" => "Database error: " . $e->getMessage()]);
    }
    exit;
}


if(isset($_POST['description']) && isset($_POST['day_holiday'])) {
    $description = trim($_POST['description']);
    $day_holiday = trim($_POST['day_holiday']); // ✅ Correct variable

    // ✅ Ensure valid date format (Y-m-d)
    if (DateTime::createFromFormat('Y-m-d', $day_holiday) === false) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid date format']);
        exit;
    }

    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // ✅ Fixed SQL Syntax (Removed extra `UPPER (`)
        $stmt = $pdo->prepare("INSERT INTO tbl_holidays (choldesc, dholdate) 
                               VALUES (UPPER(:description), :day_holiday)");

        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':day_holiday', $day_holiday);

        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'New Holiday Successfully Added!']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Error inserting data']);
        }
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
    }
    exit;
}


if(isset($_POST['sig_name']) && isset($_POST['sig_des'])) {
    $sig_name = trim($_POST['sig_name']);
    $sig_des = trim($_POST['sig_des']);

    // ✅ Prevent blank values from being inserted
    if (empty($sig_name) || empty($sig_des)) {
        echo json_encode(['status' => 'error', 'message' => 'Both fields are required.']);
        exit;
    }

    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // ✅ Correct SQL Syntax
        $stmt = $pdo->prepare("INSERT INTO cdepartment (dtr_sign, designation) 
                               VALUES (UPPER(:sig_name), :sig_des)");

        $stmt->bindParam(':sig_name', $sig_name);
        $stmt->bindParam(':sig_des', $sig_des);

        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'New Signatory Successfully Added!']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Error inserting data']);
        }
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
    }
    exit;
}


//remove emp
if (isset($_POST["delete_emp"])) {
    $empId = $_POST["delete_emp"];

    try {
       
        $sql = "DELETE FROM tbl_employees WHERE emp_number = :empId";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':empId' => $empId]);

        
        if ($stmt->rowCount() > 0) {
            echo json_encode(["status" => "success", "message" => "Employee deleted successfully."]);
        } else {
            echo json_encode(["status" => "error", "message" => "Employee not found or already deleted."]);
        }
    } catch (PDOException $e) {
        echo json_encode(["status" => "error", "message" => "Database error: " . $e->getMessage()]);
    }
    exit;
}
	 


 
?>