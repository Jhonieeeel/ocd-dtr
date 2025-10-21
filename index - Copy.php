<?php
    include_once "database.php";
   
?>

<html>
<head>
<title>OCD CARAGA</title>
<script src="js/jquery-2.2.0.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/jquery.dataTables.js"></script>       
<script src="js/notify.min.js"></script>       
 
<link rel="stylesheet" type="text/css" href="css/jquery.dataTables.css">
<link href="css/bootstrap.min.css" rel="stylesheet"/>
<link rel="shortcut icon" href="favicon.ico" />
</head>


<body>
</br>
</br>
</br>
<div class="container">

	<div class="panel panel-danger">
	<div class="panel-heading">View DTR</div>
	<div class="panel-body" align="center">
   
	<div class="row">
		<div class="col-sm-6" align="left">
			<label class="col-sm-4">NAME:</label>
			<input type="text" id="owner_name" name="owner_name" class="col-sm-8 form-control" placeholder="click here" readonly/> 
		</div>
		
		<div class="col-sm-6" align="left" >
			<label class="col-sm-4">DTR number:</label>
			<input type="text" id="owner_number" class="col-sm-8 form-control" readonly/> 
		</div>
  
	</div>
  
	</div>
   
   
	<div class="row">
	<div class="col-sm-4" >
		<label>Year: </label>
			<select id="dtr_year" class="form-control">
			<option value="<?php echo date("Y");?>"><?php echo date("Y");?></option>
			<option value="2015">2015</option>
			<option value="2014">2014</option>
		</select>
	</div>
   
	<div class="col-sm-4" >
		<label>Month: </label>
		<select id="dtr_month" class="form-control">
			<option value="<?php echo date("n");?>"><?php echo date("F");?></option>
			<option value="1">Jaunary</option>
			<option value="2">February</option>
			<option value="3">March</option>
			<option value="4">April</option>
			<option value="5">May</option>
			<option value="6">June</option>
			<option value="7">July</option>
			<option value="8">August</option>
			<option value="9">September</option>
			<option value="10">October</option>
			<option value="11">November</option>
			<option value="12">December</option>
		</select>
	</div>
  
	<div class="col-sm-4" >
		<label> &nbsp; </label>
		<select id="dtr_half" class="form-control">
			<option value="all">all</option>
			<option value="1-15">1-15</option>
			<option value="16-30">16-30</option>
		</select> 
	</div>
	
	<div class="col-sm-12" align="center">
	  
		 </br>
		<button class="btn btn-warning" id="display_dtr">display</button>
	</div>
  
  </div>
  </div>
  
  <div class="panel panel-success">
			<div class="panel-body" align="center">
				<div id="emp_info">
						<table id="dtr_info" class="table table-bordered table-hover table-striped">
							<thead align="center" style="font-weight: bold;">
								<tr>
									<td style="vertical-align: middle;"  rowspan="2">Day</td>
									<td style="vertical-align: middle;" rowspan="2">Weekday</td>
									<td colspan="2">A.M.</td>
									<td colspan="2">P.M.</td>
									<td style="vertical-align: middle;" rowspan="2">Scan Logs</td>
								</tr>
								
								<tr>
									<td>Arival</td>
									<td>Departure</td>
									<td>Arival</td>
									<td>Departure</td>
									 
								</tr>
							</thead>
							
							<tbody>
								<tr>
								<td>01</td>
								<td>Monday</td>
								<td>7:34am</td>
								<td>12:13pm</td>
								<td>12:13pm</td>
								<td>5:49pm</td>
								<td style=" width:300px;word-wrap: break-word;">IN - 07:34@ Main Gate </br> IN - 07:34@ Main Gate </br> IN - 07:34@ Main Gate </br> IN - 07:34@ Main Gate</td>
								</tr>
							</tbody>
						</table>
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

						<div class="row">
							<div class="form-group">
								<div class="col-md-6"> 
									<label>Name</label>
									<input name="emp_search" id="emp_search" class="form-control" type="text" />
								</div>                                                                                           
								<div class="col-md-6"> 
									<label>Employee Number</label>
									<input name="numsearch" id="numsearch" class="form-control" type="text" />
								</div>                                                                           
								 
							</div>
						</div>
						 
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
<!-- MOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOODDDDDDDDDDDDAAAAAAAAAAAAAAAAAAAAAAAALLLLLLLLLLLLSSSSSSSSSSSS -->
</html>

<script language="Javascript">
var increment;	
$(document).ready(function(){
	
	//alert(new Date().getMonth());
	var serial = 1;
	 
	var monthStart = new Date(new Date().getFullYear(), new Date().getMonth(), 1);
	var monthEnd = new Date(new Date().getFullYear(), new Date().getMonth() + 1, 1);
	var monthLength = (monthEnd - monthStart) / (1000 * 60 * 60 * 24)
	 
	var myDays=["Sunday","Monday","Tuesday","Wednesday","Thursday","Friday","Saturday","Sunday"]
	//get day
	

	//alert(weekday); // 1
	
	for (i=0;i<monthLength;i++){
		//get days on present month and year
		var date_name = new Date().getFullYear() +"-"+ (new Date().getMonth()+1) +"-"+ pad2(serial);
		
		var get_day = new Date(date_name);
		var weekday = get_day.getDay();
		
                           $('#dtr_info tbody').append("<tr id='"+pad2(serial)+"' style='cursor:default'>"+
                                "<td  class=''>"+pad2(serial)+"</td>"+
                                "<td  class=''>"+myDays[weekday]+"</td>"+
                                "<td  class=''></td>"+
                                "<td  class=''></td>"+
                                "<td  class=''></td>"+
                                "<td  class=''></td>"+
                                "<td  class='scan_logs'></td>"+
                                "</tr>");
                            serial = serial + 1;
							}; 
	});

function pad2(number) {   
     return (number < 10 ? '0' : '') + number
}
	
$("#owner_name").click(function(){
			 
		$("#propertiesmodal").modal('show');
			 
	});
 	
$("#searchproperty").click(function(){
	 
	var holder = new Array();
		  $.ajax({
			url:'ocd_query.php',
			type: 'POST',
			data: {pass_name: $("#emp_search").val(), pass_id: $("#numsearch").val()},
			dataType: "json",
			success: function(data){
				     holder = data;	
					for (i=0;i<holder.length;i++){
						// alert(holder[i]['name']);
						$('#employee_result').empty().append(' <table id="emp_table" class="table table-hover" style="overflow: scroll;"></table>'); 
						$('#emp_table').empty().append("<thead><tr> <th>Name</th> <th>Employee Number</th> <th>action</th> </tr></thead><tbody></tbody>"); 
                        for (i=0;i<holder.length;i++){
                           $('#emp_table tbody').append("<tr id='"+holder[i]['emp_number']+"' style='cursor:default'>"+
                                "<td  class='emp_name'>"+holder[i]['name']+"</td>"+
                                "<td  class='emp_number'>"+holder[i]['emp_number']+"</td>"+ 
                                "<td  class='select_emp'><button class='btn btn-success'>select</button></td>"+ 
                                "</tr>");
                            };   
					}
					$('#emp_table').dataTable(); 
					 
					$('#emp_table').on('click','.select_emp',function() {
					var tr_id = $(this).closest('tr').attr('id');
					var hold_name = $('#' + tr_id + ' td.emp_name').text();  
					var hold_num = $('#' + tr_id + ' td.emp_number').text();  
					$('#owner_name').val(hold_name);
					$('#owner_number').val(hold_num);
					$( "#propertiesmodal" ).modal('hide');   
					});	
					  
					  
					  },
						  
					error: function(){
					alert("error");
					}
			});
			event.preventDefault();	
});

$("#display_dtr").click(function(){
		if(!$('#owner_name').val()) {
        $('#owner_name').notify("Please Select Employee first","error",{position:"top"});
		$('#owner_name').focus();
        } 	 
		else{
			//alert("asd");
		populate_dtr_table();
		}	 
	});	
	
function populate_dtr_table(){
	increment = 1;
	$('#dtr_info tbody').empty()
	
    // alert (increment);
	 
	var monthStart = new Date($("#dtr_year").val(), $("#dtr_month").val() -1, 1);
	var monthEnd = new Date($("#dtr_year").val(), $("#dtr_month").val(), 1);
	var monthLength = (monthEnd - monthStart) / (1000 * 60 * 60 * 24);
	
	for (i=0;i<monthLength;i++){
		populate_2(increment);
		increment = increment + 1;             
   }; 
}

function populate_2(receiver){
	//alert(receiver);
	var date_name = $("#dtr_year").val() +"-"+ $("#dtr_month").val() +"-"+ pad2(receiver);
	
	var get_day = new Date(date_name);
	var weekday = get_day.getDay();
	var holder = new Array();
		  $.ajax({
			url:'ocd_query.php',
			type: 'POST',
			data: {pass_year: $("#dtr_year").val(), pass_month: $("#dtr_month").val(),pass_day: receiver,pass_emp_number: $("#owner_number").val() },
			dataType: "json",
			success: function(data){
					//alert(increment);
					holder = data;
					//get day
					var myDays=["Sunday","Monday","Tuesday","Wednesday","Thursday","Friday","Saturday","Sunday"];
					//alert(weekday);
				    var scan_log = new Array();	
					for (j=0;j<holder.length;j++){
					scan_log.push(holder[j]['ddatetime']+" "+ holder[j]['cin/out']);
					}
					 
					var scan_log_view = scan_log.join(" </br> ");
					//alert(scan_log_view); 
					 $('#dtr_info tbody').append("<tr id='"+pad2(receiver)+"' style='cursor:default'>"+
                                "<td  class=''>"+pad2(receiver)+"</td>"+
                                "<td  class=''>"+myDays[weekday]+"</td>"+
                                "<td  class=''></td>"+
                                "<td  class=''></td>"+
                                "<td  class=''></td>"+
                                "<td  class=''></td>"+
                                "<td  class='scan_logs'>"+scan_log_view+"</td>"+
                                "</tr>");
					 
					  },
						  
					error: function(){
					alert("error");
					}
			});
			event.preventDefault();	
}


 
</script>