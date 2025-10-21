<?php
 
session_start();
    if(!isset($_SESSION['user'])){
		echo "<script>
		alert('Session Expired, please login again');
		window.location.href='login';
		</script>";
        
    }
 
include_once "database.php";
 
   
?>

<html>
<head>
<style> 
body {
	background: url(images/bg.png) repeat;
	font-family: "HelveticaNeue-Light", "Helvetica Neue Light", "Helvetica Neue", Helvetica, Arial, "Lucida Grande", sans-serif;
	font-weight:300;
	text-align: left;
	text-decoration: none;
	}
</style>
<title>OCD CARAGA</title>
<script src="js/jquery-2.2.0.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/jquery.dataTables.js"></script>       
<script src="js/notify.min.js"></script>       
 
<link rel="stylesheet" type="text/css" href="css/jquery.dataTables.css">
 
<link href="css/bootstrap.min.css" rel="stylesheet"/>
<link rel="shortcut icon" href="images/favicon.ico" />
</head>


<body>
<nav class="navbar navbar-default" >
  <div class="container-fluid">
    <!-- Brand and toggle get grouped for better mobile display -->
    <div class="navbar-header">
      <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
        <span class="sr-only">Toggle navigation</span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
      </button>
      <a class="navbar-brand" style="background-color:#E0E0E0  " href="#">OCD Attendance Page</a>
    </div>

    <!-- Collect the nav links, forms, and other content for toggling -->
    <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
        <ul class="nav navbar-nav">
		<li class=""><a href="rectify">Rectification Page</a></li>
       </ul>
      <ul class="nav navbar-nav navbar-right">
        <li class="active"><a href="#">Employee Profile</a></li>
        
         
        <li class="dropdown">
          <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false"><?php echo $_SESSION["user"]; ?> <span class="glyphicon glyphicon-user"></span></a>
          <ul class="dropdown-menu">
            <li><a href="#">Change Password</a></li>
			 <li role="separator" class="divider"></li>
            <li><a href="login">Logout</a></li>
            
          </ul>
        </li>
      </ul>
    </div><!-- /.navbar-collapse -->
  </div><!-- /.container-fluid -->
</nav>
</br>
</br>
</br>
<div class="container">

	<div id="emp_forms" class="panel panel-success">
	<div id="notify_here" class="panel-heading" style="background-color:#D4DEDF">
	Employee Profile
	<label id="reload_inputs" class="btn btn-info" ><span class="glyphicon glyphicon-plus"></span></label>
	<button class="btn btn-success pull-right" id="save_emp" style="padding:2px 8px" >save</button>
	<button class="btn btn-warning pull-right" id="update_emp" style="padding:2px 8px" >update</button>
	</div>
	<div class="panel-body" align="center">
   
	<div class="row">
		<div class="col-sm-3" align="left">
			<label class="">First Name:</label>
			<input type="text" id="fname" name="fname" class="col-sm-8 form-control" placeholder="first name" /> 
		</div>
		
		<div class="col-sm-3" align="left" >
			<label class="">Middle Name:</label>
			<input type="text" id="mname" name="mname" class="col-sm-8 form-control" placeholder="middle name"/> 
		</div>
		
		<div class="col-sm-3" align="left" >
			<label class="">Last Name:</label>
			<input type="text" id="lname" name="lname" class="col-sm-8 form-control" placeholder="last name"/> 
		</div>
		
		<div class="col-sm-3" align="left" >
			<label class="">Ext Name:</label>
			<input type="text" id="ext" name="ext" class="col-sm-8 form-control" placeholder="ext"/> 
		</div>
  
	</div>
	
	<div class="row">
		<div class="col-sm-3" align="left">
			<label class="">Position:</label>
			<input type="text" id="emp_pos" name="emp_pos" class="col-sm-8 form-control" placeholder="position" /> 
		</div>
		
		<div class="col-sm-3" align="left" >
			<label class="">Department:</label>
			 
			<select class="col-sm-8 form-control" id="emp_dept" name="emp_dept">
			</select>
		</div>
		
		<div class="col-sm-3" align="left" >
			<label class="">Dtr Id:</label>
			<input type="text" id="emp_dtr" name="emp_dtr" maxlength="8" class="col-sm-8 form-control" placeholder="id"/> 
		</div>
		
		<div class="col-sm-3" align="left" >
			<label class="">Employee Id:</label>
			<input type="text" id="emp_id" name="emp_id" class="col-sm-8 form-control" placeholder="id"/> 
		</div>
		
		 
  
	</div>
  
	</div>
   
   
  </div>
  
  <div class="panel panel-success">
  <div class="panel-heading" style="background-color:#D4DEDF">
	 Search Employee 
	</div>
			<div class="panel-body" align="center">
				<div id="emp_info">
						<div class="row">
							<div class="form-group">
								<div class="col-md-4"> 
									<label>Name</label>
									<input name="emp_search" id="emp_search" class="form-control" placeholder="enter keyword or blank to select all" type="text" />
								</div>                                                                                           
								<div class="col-md-4"> 
									<label>Department</label>
									<select name="dept_search" id="dept_search" class="form-control" type="text">
									</select>
								</div>                                                                           
								<div class="col-md-4"> 
								<br/>
								<button style="padding: 9px 8px; " class="btn btn-info col-md-4" name="search_emp" id="search_emp">search</button> 
									</select>
								</div>  
								
							<br/> 
							</div>
							<br/> 
							<hr/>
							<br/>
							<br/>
							<div id="pop_emp"></div>
							 
						</div>
				</div>
			</div>
  </div>
  
</div>
 <label></label>
</div>



</body>

<!-- MOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOODDDDDDDDDDDDAAAAAAAAAAAAAAAAAAAAAAAALLLLLLLLLLLLSSSSSSSSSSSS -->
		<div id="propertiesmodal" class="modal fade">
			<div class="modal-dialog" style= "width: 70%;">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
						<h4 class="modal-title text-center">SEARCH EMPLOYEE</h4>
					</div> 

					<div class="modal-body">

						
						 
						<br/>
						<div class="col-md-2">
							<label id="searchproperty" class="btn btn-warning" ><span class="glyphicon glyphicon-search"></span> SEARCH</label>
						</div>
						<br/>
						<br/>
						<br/>
						<br/>
						<div id="employee_result">
						
						</div>
						
					</div>

					 
					<div class="modal-footer">
						<div class="row">
							<div class="form-goup">
								<div class="col-md-12 col-sm-12 col-xs-12">
									<!-- button type="button" class="btn btn-default" data-dismiss="modal">Close</button -->

									<div id="property_content">

										<!-- dri mugawas ang based sa g.search -->

									</div>
								</div>
							</div>
						</div> 
					</div>

				</div>
			</div>
		</div>
		
		
		<div id="rectify_modal" class="modal fade">
			<div class="modal-dialog" style= "width: 70%;">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
						<h4 id="month_head" class="modal-title text-center">Select Date</h4>
					</div> 

					<div class="modal-body">

						<div class="row">
							<div class="form-group">
								<div class="col-md-6"> 
									<label>Name: &nbsp;</label>
									<label id="name_of_emp">Name</label>
									 
								</div> 
							</br>								
								<div class="col-md-12"> 
									<label>Select Day: &nbsp;</label>
								
									<select id="day_rec">
									<option value="">-select-</option>
									</select> 
								</div>                                                                           
								 
							</div>
						</div>
						 
						<br/>
						<div id="append_rectifications_inputs">
						<label>hour : </label> <input class="input_hr" name="input_hr[]" type="number" min="1" max="24" placeholder="24hr"/>
						<label>minutes: </label> <input class="input_min" name="input_min[]" value="00" type="number" min="00" max="60"/>
						<label>Action: </label>
						<select name="rect_io[]">
						<option value="">select</option>
						<option value="S">In</option>
						<option value="E">Out</option>
						<option value="X">OB</option>
						<option value="Y">OT</option>
						<option value="Z">on duty</option>
						</select>
						</br>
						</div>
						<div id="append_rectifications">
						<div class="col-md-2">
							<label id="add_inputs" class="btn btn-default" ><span class="glyphicon glyphicon-plus"></span></label>
							<label id="reload_inputs" class="btn btn-default" ><span class="glyphicon glyphicon-refresh"></span></label>
						</div>
						</div>
						
						<br/>
						<br/>
						<br/>
						<br/>
						<button class="btn btn-success" id="save_rectify">save</button>
						<table id="attendance_logs" class="table table-hover table-striped">
						<thead>
						<tr>
						<th>Time</th>
						<th>IN/OUT</th>
						<th></th>
						</tr>
						</thead>
						<tbody>
						</tbody>
						</table>
						
					</div>

					 
					<div class="modal-footer">
						<div class="row">
							<div class="form-goup">
								<div class="col-md-12 col-sm-12 col-xs-12">
									<!-- button type="button" class="btn btn-default" data-dismiss="modal">Close</button -->

									<div id="property_content">

										<!-- dri mugawas ang based sa g.search -->

									</div>
								</div>
							</div>
						</div> 
					</div>

				</div>
			</div>
		</div>
<!-- MOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOODDDDDDDDDDDDAAAAAAAAAAAAAAAAAAAAAAAALLLLLLLLLLLLSSSSSSSSSSSS -->


</html>



<script language="Javascript">
var increment;	
var input_count = 1;	
var dtr_holder;
$(document).ready(function(){
	 get_dept();
	 $('#update_emp').hide();

	 

	});
	
function get_dept(){
	var holder = new Array();
		$.ajax({
		url:'ocd_query.php',
		type: 'POST',
		data: {get_deps: "2" },
		dataType: "json",
		success: function(data){
			  
			holder = data;	
			$('#emp_dept').empty().append("<option value=''>SELECT</option>");
			$('#dept_search').empty().append("<option value=''>SELECT</option>");
			for (i=0;i<holder.length;i++){
                           $('#emp_dept').append(
						   "<option value='"+holder[i]['cdept_name']+"'>"+holder[i]['cdept_name']+"</option>"                                        
							);
							
							$('#dept_search').append(
						   "<option value='"+holder[i]['cdept_name']+"'>"+holder[i]['cdept_name']+"</option>"                                        
							);
                        };
					
					  },
					  
					error: function(){
					}
			});
		 
}	

function get_dept_searched(receiver){
	var holder = new Array();
		$.ajax({
		url:'ocd_query.php',
		type: 'POST',
		data: {get_deps_up: receiver },
		dataType: "json",
		success: function(data){
			holder = data;	
			for (i=0;i<holder.length;i++){
                           $('#emp_dept').append(
						   "<option value='"+holder[i]['cdept_name']+"'>"+holder[i]['cdept_name']+"</option>"                                        
							);
						 };
					
					  },
					  
					error: function(){
					}
			});
		 
}

function pad2(number) {   
     return (number < 10 ? '0' : '') + number
}
	
$("#owner_name").click(function(){
			 
		$("#propertiesmodal").modal('show');
			 
	});
 	


function check_session(){
	
	 $.ajax({
			url:'sessions.php',
			type: 'POST',
			data: {check_ses: 1},
			 
			success: function(data){
				   if(data==0){
					   alert('Session Expired, please login again');
					   window.location.href='login';
				   }
					},
						  
					error: function(){
					alert("error");
					}
			});
	 
}

$("#reload_inputs").click(function(){
		$('#save_emp').show();
		$('#update_emp').hide();
		get_dept();	
		$("#fname").val('');		
		$("#mname").val('');		
		$("#lname").val('');		
		$("#ext").val('');		
		$("#emp_pos").val('');		
		$("#emp_id").val('');		
		$("#emp_dtr").val('');		
	});
 
$("#save_emp").click(function(){
		 
		if(!$("#fname").val()){
		$('#fname').notify("first name required",{className:'error',position:"top",autoHideDelay: 2000});
		$('#fname').focus();		
		}
		else if(!$("#lname").val()){
		$('#lname').notify("last name required",{className:'error',position:"top",autoHideDelay: 2000});		
		$('#lname').focus();		
		}
		else if(!$("#emp_dept").val()){
		$('#emp_dept').notify("department required",{className:'error',position:"top",autoHideDelay: 2000});		
		$('#emp_dept').focus();	
		}
		else if(!$("#emp_dtr").val()){
		$('#emp_dtr').notify("dtr ID required",{className:'error',position:"top",autoHideDelay: 2000});		
		$('#emp_dtr').focus();		
		}
		else{
			save_employee();
		}
	
	}); 
	
$("#update_emp").click(function(){
		 
		if(!$("#fname").val()){
		$('#fname').notify("first name required",{className:'error',position:"top",autoHideDelay: 2000});
		$('#fname').focus();		
		}
		else if(!$("#lname").val()){
		$('#lname').notify("last name required",{className:'error',position:"top",autoHideDelay: 2000});		
		$('#lname').focus();		
		}
		else if(!$("#emp_dept").val()){
		$('#emp_dept').notify("department required",{className:'error',position:"top",autoHideDelay: 2000});		
		$('#emp_dept').focus();	
		}
		else if(!$("#emp_dtr").val()){
		$('#emp_dtr').notify("dtr ID required",{className:'error',position:"top",autoHideDelay: 2000});		
		$('#emp_dtr').focus();		
		}
		else{
			update_employee();
		}
	
	}); 	
	
function save_employee(){
	var holder = new Array();
	$.ajax({
		url:'ocd_query.php',
		type: 'POST',
		data: $("#emp_forms :input").serialize() + "&save_stat= save",
		dataType: "json", 
		success: function(data){
			holder = data;
			  if(holder['save_success']){
			  $('#notify_here').notify(holder['save_success'],{className:'success',elementPosition:'top center',autoHideDelay: 4000}); 
				}
			  else{
			   $('#notify_here').notify(holder['save_fail'],{className:'error',elementPosition:'top center',autoHideDelay: 4000}); 	  
			  }	
				},
					  
				error: function(){
				alert("save_emp error")
					}
			});
		//	event.preventDefault(); 
}

function update_employee(){
	var holder = new Array();
	$.ajax({
		url:'ocd_query.php',
		type: 'POST',
		data: $("#emp_forms :input").serialize() + "&edit_stat=" + dtr_holder,
		dataType: "json", 
		success: function(data){
			holder = data;
			  if(holder['save_success']){
			  $('#notify_here').notify(holder['save_success'],{className:'success',elementPosition:'top center',autoHideDelay: 4000}); 
				}
			  else{
			   $('#notify_here').notify(holder['save_fail'],{className:'error',elementPosition:'top center',autoHideDelay: 4000}); 	  
			  }	
			  dtr_holder = $("#emp_dtr").val();	
				},
					  
				error: function(){
				alert("save_emp error")
					}
			});
		//	event.preventDefault(); 
}	

$("#search_emp").click(function(event) {
    event.preventDefault(); // Prevent default form submission

    var holder = [];
    $.ajax({
        url: 'ocd_query.php',
        type: 'POST',
        data: {
            emp_search: $("#emp_search").val(),
            dept_search: $("#dept_search").val()
        },
        dataType: "json",
        success: function(data) {
            holder = data;

            // ✅ Clear & recreate the table
            $('#pop_emp').empty().append(`
                <table id='emp_table' class='table table-hover'>
                    <thead>
                        <th>Name</th>
                        <th>DTR Number</th>
                        <th>Department</th>
                        <th>Position</th>
                        <th>Employee ID</th>
                        <th style='display:none'>Action</th>
                        <th style='display:none'>Action</th>
                        <th style='display:none'>Action</th>
                        <th style='display:none'>Action</th>
                        <th>Action</th>
                        <th></th>
                    </thead>
                    <tbody></tbody>
                </table>`);

            // ✅ Loop through results and add rows
            holder.forEach(function(record) {
                $('#emp_table tbody').append(`
                    <tr id="${record.emp_number}" style="cursor:default">
                        <td class='emp_name'>${record.name}</td>
                        <td class='emp_number'>${record.emp_number}</td> 
                        <td class='emp_dept'>${record.cdepartment}</td> 
                        <td class='emp_pos'>${record.cposition}</td> 
                        <td class='emp_id'>${record.cemp_id}</td> 
                        <td style='display:none' class='hold_fname'>${record.cfname}</td>
                        <td style='display:none' class='hold_mname'>${record.cmname}</td>
                        <td style='display:none' class='hold_lname'>${record.clname}</td>
                        <td style='display:none' class='hold_ext'>${record.cextname}</td>
                        <td class='select_emp'><button class='btn btn-success'>Select</button></td>
                        <td class='remove_emp'><button class='btn btn-danger'>Delete</button></td>
                    </tr>`);
            });

            // ✅ Destroy previous DataTable instance before reinitializing
            if ($.fn.dataTable.isDataTable("#emp_table")) {
                $('#emp_table').DataTable().destroy();
            }
            $('#emp_table').DataTable();

            // ✅ Handle Select Button Click
            $('#emp_table').on('click', '.select_emp', function() {
                var row = $(this).closest('tr');
                var hold_name = row.find('.emp_name').text();
                var hold_num = row.find('.emp_number').text();
                var empl_dept = row.find('.emp_dept').text();
                var hold_pos = row.find('.emp_pos').text();
                var hold_id = row.find('.emp_id').text();
                var hold_fname = row.find('.hold_fname').text();
                var hold_mname = row.find('.hold_mname').text();
                var hold_lname = row.find('.hold_lname').text();
                var hold_ext = row.find('.hold_ext').text();

                // ✅ Populate input fields
                $('#fname').val(hold_fname);
                $('#mname').val(hold_mname);
                $('#lname').val(hold_lname);
                $('#ext').val(hold_ext);
                $('#emp_pos').val(hold_pos);
                $('#emp_dtr').val(hold_num);
                $('#emp_id').val(hold_id);
                $('#emp_dept').empty().append(`<option value="${empl_dept}">${empl_dept}</option>`);
                dtr_holder = hold_num;
                get_dept_searched(empl_dept);

                $('#save_emp').hide();
                $('#update_emp').show();
                $('#fname').focus();
            });

            // ✅ Handle Delete Button Click
            $('#emp_table').on('click', '.remove_emp', function() {
                var row = $(this).closest('tr');
                var empId = row.find('.emp_number').text().trim();

                if (confirm("Are you sure you want to delete this employee?")) {
                    $.ajax({
                        url: 'ocd_query.php',
                        type: 'POST',
                        data: { delete_emp: empId },
                        dataType: "json",
                        success: function(response) {
                            if (response.status === "success") {
                                alert("Employee deleted successfully!");
                                row.remove();
                            } else {
                                alert("Error deleting employee: " + response.message);
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error("Error: ", xhr.responseText);
                            alert("An error occurred while deleting the employee.");
                        }
                    });
                }
            });

        },
        error: function() {
            alert("Error fetching employee data.");
        }
    });
});

</script>