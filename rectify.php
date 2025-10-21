<?php
 
session_start();
    if(!isset($_SESSION['user'])){
		echo "<script>
		 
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
<script src="js/support.js"></script>       
 
<link rel="stylesheet" type="text/css" href="css/jquery.dataTables.css">
<!--script src="https://code.jquery.com/jquery-3.6.0.min.js"></script-->
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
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
		<li class="active"><a href="#">Rectification Page</a></li>
		<li id="togemp" ><a href="#">Add Employee</a></li>
		<li id="togup"><a href="#">Upload DTR</a></li>
		<li id="toghol" ><a href="#">Manage Holiday</a></li>
		<li id="togsig" ><a href="#">Manage Signatory</a></li>
		</ul>
			
			
      <ul class="nav navbar-nav navbar-right">
        <li><a href="employees">Employee Profile</a></li>
         
        <li class="dropdown">
			<a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
				<?php echo $_SESSION["user"]; ?> 
				<span class="glyphicon glyphicon-user"></span> 
				<span class="caret"></span>
			</a>
			<ul class="dropdown-menu">
			<li id="cpass"><a href="#">Change Password</a></li>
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
	<div class="panel panel-success">
	<div class="panel-heading" style="background-color:#D4DEDF">View DTR</div>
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
			<option value="<?php echo date("Y") - 1;?>"><?php echo date("Y") - 1;?></option>
			<option value="<?php echo date("Y") - 2;?>"><?php echo date("Y") - 2;?></option>
		</select>
	</div>
   
	<div class="col-sm-4" >
		<label>Month: </label>
		<select id="dtr_month" class="form-control">
			<option value="<?php echo date("n");?>"><?php echo date("F");?></option>
			<option value="1">January</option>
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
			<option value="1-30">all</option>
			<option value="1-15">1-15</option>
			<option value="16-31">16-31</option>
		</select> 
	</div>
	
	<div class="col-sm-12" align="center">
	  
		 </br>
		<button class="btn btn-success" name="display_dtr" id="display_dtr">display</button> 
		<button class="btn" id="printdtr">CSC Form No. 48</button> 
		<button class="btn" id="rectify_attendance">rectify</button> 
		<button class="btn" id="clear_sig">Clear Signatory</button> 
		<button class="btn" id="click_sig">Select Signatory</button> 
	</br>
	</br>
	</div>
  
  </div>
  </div>
  
  <div class="panel panel-success">
			<div class="panel-body" align="center">
				<div id="emp_info">
						<table style="width:80%" id="dtr_info" class="table table-bordered table-hover table-striped">
							<thead align="center" style="font-weight: bold;">
								<tr>
									<td style="vertical-align: middle;"  rowspan="2">Day</td>
									<td style="vertical-align: middle;" rowspan="2">Weekday</td>
									<td colspan="2">A.M.</td>
									<td colspan="2">P.M.</td>
									<td style="vertical-align: middle;width:200px" rowspan="2">Scan Logs</td>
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
								<td></td>
								<td></td>
								<td></td>
								<td></td>
								<td></td>
								<td></td>
								<td style=" width:300px;word-wrap: break-word;"></td>
								</tr>
							</tbody>
						</table>
						</div>
			</div>
  </div>
  
</div>
 <label></label>
</div>

<div id="print_dtr">
<table id="pop_dtr" style="border-spacing: 30px 50px;" >
<tr>
<td>
<div id="side1" style="left: 50%; width: 40%;">
<table class="border" style="font-size: .45em;text-align: center;padding-top: 0px;padding-bottom: 0px;border: 1px;border-bottom-width: 0px;border-top-width: 0px;border-left-width: 0px;border-right-width: 0px;border-spacing: 0px;">
<tbody><tr>
<td colspan="7" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 0px white;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;font-size:12px" class="headers"><center><b>DAILY TIME RECORD</b></center>
</td>
</tr>
<tr>
<td colspan="7" align="left" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 0px white;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;font-size:4px" class="headers">&nbsp;</td>
</tr>
<tr>
<td colspan="7" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 0px white;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;font-size:18px" class="headers" id="headname2"><center><u>    &nbsp;&nbsp; &nbsp;&nbsp;    </u></center>
</td>
</tr>
<tr>
<td colspan="7" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 0px white;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;font-size:12px" class="headers"><center>(NAME)</center></td>
</tr>
<tr><td align="left" colspan="4" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 0px white;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;font-size:12px" class="headers">For the month of</td>
<td align="left" colspan="7" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 0px white;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;font-size:13px" class="headers" id="head_date2"><u>January&nbsp;1-31&nbsp;2016</u></td></tr>
<tr><td align="left" colspan="4" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 0px white;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;font-size:12px" class="headers">Official Hours for</td>
<td align="left" colspan="3" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 0px white;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;font-size:12px" class="headers">Reg. Days</td></tr>
<tr>
<td colspan="4" align="left" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 0px white;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;font-size:12px" class="headers">Arrival and Departure</td>
<td colspan="3" align="left" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 0px white;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;font-size:12px" class="headers">Saturdays</td>
</tr>
<tr>
<td class="border1" style="border-top-width: 0px;border-bottom-width: solid 1px black;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;" colspan="7" height="1px"></td>
</tr>
<tr>
<td class="border1" style="border-top-width: 0px;border-bottom-width: solid 1px black;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;" rowspan="2">Day</td>
<td class="border1" style="border-top-width: 0px;border-bottom-width: solid 1px black;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;" colspan="2">
									<center>A.M.</center></td>
			<td class="border1" style="border-top-width: 0px;border-bottom-width: solid 1px black;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;" colspan="2">
									<center>P.M.</center></td>
			<td class="border1" style="border-top-width: 0px;border-bottom-width: solid 1px black;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;" colspan="2">
								 <center>UNDERTIME</center></td>    </tr>
<tr bgcolor="white">
    
   <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"> <center>Arrival </center></td>
	<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"> <center>Departure </center></td>
 		<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"> <center>Arrival </center></td>
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"> <center>Departure</center></td>
					<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"> <center>Hours</center></td>
					<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"> <center>Minutes</center></td>

</tr>

</tbody>
		<tbody>

			<tr id="dtr1" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>1</center></td>
			<td class="border dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dtr2" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>2</center></td>
			<td class="border dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dtr3" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>3</center></td>
			<td class="border dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dtr4" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>4</center></td>
			<td class="border dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dtr5" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>5</center></td>
			<td class="border dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dtr6" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>6</center></td>
			<td class="border dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dtr7" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>7</center></td>
			<td class="border dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dtr8" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>8</center></td>
			<td class="border dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dtr9" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>9</center></td>
			<td class="border dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dtr10" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>10</center></td>
			<td class="border dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dtr11" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>11</center></td>
			<td class="border dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dtr12" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>12</center></td>
			<td class="border dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dtr13" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>13</center></td>
			<td class="border dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dtr14" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>14</center></td>
			<td class="border dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dtr15" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>15</center></td>
			<td class="border dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dtr16" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>16</center></td>
			<td class="border dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dtr17" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>17</center></td>
			<td class="border dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dtr18" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>18</center></td>
			<td class="border dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dtr19" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>19</center></td>
			<td class="border dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dtr20" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>20</center></td>
			<td class="border dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dtr21" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>21</center></td>
			<td class="border dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dtr22" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>22</center></td>
			<td class="border dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dtr23" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>23</center></td>
			<td class="border dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dtr24" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>24</center></td>
			<td class="border dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dtr25" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>25</center></td>
			<td class="border dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dtr26" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>26</center></td>
			<td class="border dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dtr27" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>27</center></td>
			<td class="border dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dtr28" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>28</center></td>
			<td class="border dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dtr29" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>29</center></td>
			<td class="border dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dtr30" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>30</center></td>
			<td class="border dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dtr31" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>31</center></td>
			<td class="border dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>


		 
<td colspan="5" class="border" align="left" style="font-size:15px">Total</td><td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;">&nbsp;</td><td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;">&nbsp;</td></tr>
<tr><td class="headers" colspan="7" align="left" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 0px white;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;font-size:11px">&nbsp;&nbsp;&nbsp; I CERTIFY on my honor that the above is a true and correct report
of the hours of work performed record of which was made daily at the time of arrival
and departure from office.</td></tr>
<tr><td class="headers" colspan="7" height="2px" align="left" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 0px white;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;font-size:11px">&nbsp;</td></tr><tr>
</tr><tr><td class="headers" colspan="7" height="4px" align="left" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 0px white;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;font-size:11px">&nbsp;</td></tr><tr>
</tr><tr><td class="headers" colspan="7" height="2px" align="left" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 0px white;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;font-size:15px" id="footname"><center><u>    &nbsp;&nbsp; &nbsp;&nbsp;    </u><br>
Verified as to the prescribed office hours
</center></td></tr><tr>
</tr><tr><td class="headers" colspan="7" height="31px" align="left" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 0px white;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;font-size:8px">&nbsp;</td></tr><tr>
</tr><tr><td class="headers" colspan="7" height="2px" align="right" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 0px white;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;font-size:15px" id="incharge_name"><center><u>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</u></center></td></tr><tr>
</tr><tr><td class="headers" colspan="7" height="1px" align="right" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 0px white;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;font-size:11px" id="incharge_pos"><center>Regional Director</center></td></tr><tr>
</tr><tr><td class="headers" colspan="7" height="1px" align="right" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 0px white;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;font-size:11px"> </td></tr><tr>
</tr><tr><td class="headers" colspan="7" height="1px" align="right" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 0px white;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;font-size:11px"> </td></tr><tr>
</tr><tr><td class="headers" colspan="7" height="1px" align="right" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 0px white;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;font-size:11px"> </td></tr><tr>
</tr><tr><td class="headers" colspan="7" height="1px" align="left" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 0px white;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;font-size:11px"><i>DSI - Duty Staff In</i></td></tr><tr>
</tr><tr><td class="headers" colspan="7" height="1px" align="left" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 0px white;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;font-size:11px"><i>DSO - Duty Staff Out</i></td></tr><tr>
</tr><tr><td class="headers" colspan="7" height="1px" align="left" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 0px white;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;font-size:11px"><i>OT - Official Travel</i></td></tr><tr>
</tr><tr><td class="headers" colspan="7" height="1px" align="left" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 0px white;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;font-size:11px;" ><i>OB - Official Business</i></td></tr><tr>
</tr><tr><td class="headers" colspan="7" height="1px" align="left" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 0px white;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;font-size:11px;" ><i>OL - On Leave</i></td></tr><tr>
</tr><tr><td class="headers" colspan="7" height="1px" align="left" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 0px white;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;font-size:11px;" ><i>DO - Day Off</i></td></tr><tr>
</tr></tbody></table>
</div>
</td>
<td>
<div id="side2" style="right: 50%; width: 40%;">
<table class="border" style="font-size: .45em;text-align: center;padding-top: 0px;padding-bottom: 0px;border: 1px;border-bottom-width: 0px;border-top-width: 0px;border-left-width: 0px;border-right-width: 0px;border-spacing: 0px;">
<tbody><tr>
<td colspan="7" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 0px white;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;font-size:12px" class="headers"><center><b>DAILY TIME RECORD</b></center>
</td>
</tr>
<tr>
<td colspan="7" align="left" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 0px white;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;font-size:4px" class="headers">&nbsp;</td>
</tr>
<tr>
<td colspan="7" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 0px white;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;font-size:18px" class="headers" id="headname"><center><u>    &nbsp;&nbsp; &nbsp;&nbsp;       </u></center>
</td>
</tr>
<tr>
<td colspan="7" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 0px white;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;font-size:12px" class="headers"><center>(NAME)</center></td>
</tr>
<tr><td align="left" colspan="4" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 0px white;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;font-size:12px" class="headers">For the month of</td>
<td align="left" colspan="7" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 0px white;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;font-size:13px" class="headers" id="head_date"><u>January&nbsp;1-31&nbsp;2016</u></td></tr>
<tr><td align="left" colspan="4" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 0px white;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;font-size:12px" class="headers">Official Hours for</td>
<td align="left" colspan="3" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 0px white;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;font-size:12px" class="headers">Reg. Days</td></tr>
<tr>
<td colspan="4" align="left" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 0px white;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;font-size:12px" class="headers">Arrival and Departure</td>
<td colspan="3" align="left" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 0px white;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;font-size:12px" class="headers">Saturdays</td>
</tr>
<tr>
<td class="border1" style="border-top-width: 0px;border-bottom-width: solid 1px black;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;" colspan="7" height="1px"></td>
</tr>
<tr>
<td class="border1" style="border-top-width: 0px;border-bottom-width: solid 1px black;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;" rowspan="2">Day</td>
<td class="border1" style="border-top-width: 0px;border-bottom-width: solid 1px black;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;" colspan="2">
									<center>A.M.</center></td>
			<td class="border1" style="border-top-width: 0px;border-bottom-width: solid 1px black;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;" colspan="2">
									<center>P.M.</center></td>
			<td class="border1" style="border-top-width: 0px;border-bottom-width: solid 1px black;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;" colspan="2">
								 <center>UNDERTIME</center></td>    </tr>
<tr bgcolor="white">
    
   <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"> <center>Arrival </center></td>
	<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"> <center>Departure </center></td>
 		<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"> <center>Arrival </center></td>
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"> <center>Departure</center></td>
					<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"> <center>Hours</center></td>
					<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"> <center>Minutes</center></td>

</tr>
</tbody><tbody>

			<tr id="dup_dtr1" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>1</center></td>
			<td class="border dup_dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dup_dtr2" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>2</center></td>
			<td class="border dup_dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dup_dtr3" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>3</center></td>
			<td class="border dup_dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dup_dtr4" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>4</center></td>
			<td class="border dup_dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dup_dtr5" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>5</center></td>
			<td class="border dup_dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dup_dtr6" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>6</center></td>
			<td class="border dup_dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dup_dtr7" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>7</center></td>
			<td class="border dup_dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dup_dtr8" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>8</center></td>
			<td class="border dup_dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dup_dtr9" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>9</center></td>
			<td class="border dup_dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dup_dtr10" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>10</center></td>
			<td class="border dup_dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dup_dtr11" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>11</center></td>
			<td class="border dup_dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dup_dtr12" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>12</center></td>
			<td class="border dup_dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dup_dtr13" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>13</center></td>
			<td class="border dup_dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dup_dtr14" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>14</center></td>
			<td class="border dup_dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dup_dtr15" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>15</center></td>
			<td class="border dup_dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dup_dtr16" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>16</center></td>
			<td class="border dup_dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dup_dtr17" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>17</center></td>
			<td class="border dup_dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dup_dtr18" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>18</center></td>
			<td class="border dup_dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dup_dtr19" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>19</center></td>
			<td class="border dup_dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dup_dtr20" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>20</center></td>
			<td class="border dup_dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dup_dtr21" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>21</center></td>
			<td class="border dup_dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dup_dtr22" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>22</center></td>
			<td class="border dup_dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dup_dtr23" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>23</center></td>
			<td class="border dup_dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dup_dtr24" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>24</center></td>
			<td class="border dup_dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dup_dtr25" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>25</center></td>
			<td class="border dup_dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dup_dtr26" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>26</center></td>
			<td class="border dup_dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dup_dtr27" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>27</center></td>
			<td class="border dup_dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dup_dtr28" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>28</center></td>
			<td class="border dup_dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dup_dtr29" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>29</center></td>
			<td class="border dup_dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dup_dtr30" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>30</center></td>
			<td class="border dup_dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>
			<tr id="dup_dtr31" height="10px">
			<td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center>31</center></td>
			<td class="border dup_dtr_am_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_am_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_in" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
			<td class="border dup_dtr_pm_out" nowrap="nowrap" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;"><center></center></td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            <td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;" nowrap="nowrap" align="center">&nbsp;</td>
            </tr>


			 
<td colspan="5" class="border" align="left" style="font-size:15px">Total</td><td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;">&nbsp;</td><td class="border" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 1px black;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 13px;">&nbsp;</td></tr>
<tr><td class="headers" colspan="7" align="left" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 0px white;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;font-size:11px">&nbsp;&nbsp;&nbsp; I CERTIFY on my honor that the above is a true and correct report
of the hours of work performed record of which was made daily at the time of arrival
and departure from office.</td></tr>
<tr><td class="headers" colspan="7" height="2px" align="left" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 0px white;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;font-size:11px">&nbsp;</td></tr><tr>
</tr><tr><td class="headers" colspan="7" height="4px" align="left" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 0px white;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;font-size:11px">&nbsp;</td></tr><tr>
</tr><tr><td class="headers" colspan="7" height="2px" align="left" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 0px white;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;font-size:15px" id="footname2"><center><u>    &nbsp;&nbsp; &nbsp;&nbsp;       </u><br>
Verified as to the prescribed office hours
</center></td></tr><tr>
</tr><tr><td class="headers" colspan="7" height="31px" align="left" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 0px white;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;font-size:8px">&nbsp;</td></tr><tr>
</tr><tr><td class="headers" colspan="7" height="2px" align="right" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 0px white;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;font-size:15px" id="incharge_name2"><center><u>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</u></center></td></tr><tr>
</tr><tr><td class="headers" colspan="7" height="1px" align="right" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 0px white;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;font-size:11px" id="incharge_pos2"><center>Regional Director</center></td></tr><tr>
</tr><tr><td class="headers" colspan="7" height="1px" align="right" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 0px white;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;font-size:11px"> </td></tr><tr>
</tr><tr><td class="headers" colspan="7" height="1px" align="right" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 0px white;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;font-size:11px"> </td></tr><tr>
</tr><tr><td class="headers" colspan="7" height="1px" align="right" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 0px white;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;font-size:11px"> </td></tr><tr>
</tr><tr><td class="headers" colspan="7" height="1px" align="left" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 0px white;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;font-size:11px"><i>DSI - Duty Staff In</i></td></tr><tr>
</tr><tr><td class="headers" colspan="7" height="1px" align="left" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 0px white;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;font-size:11px"><i>DSO - Duty Staff Out</i></td></tr><tr>
</tr><tr><td class="headers" colspan="7" height="1px" align="left" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 0px white;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;font-size:11px"><i>OT - Official Travel</i></td></tr><tr>
</tr><tr><td class="headers" colspan="7" height="1px" align="left" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 0px white;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;font-size:11px;" ><i>OB - Official Business</i></td></tr><tr>
</tr><tr><td class="headers" colspan="7" height="1px" align="left" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 0px white;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;font-size:11px;" ><i>OL - On Leave</i></td></tr><tr>
</tr><tr><td class="headers" colspan="7" height="1px" align="left" style="border-top-width: 1px;padding-top: 0px;padding-bottom: 0px;border: solid 0px white;border-width: thin;font-family: Arial, Verdana, Helvetica, sans-serif;font-size: 12px;font-size:11px;" ><i>DO - Day Off</i></td></tr><tr>

</tr></tbody></table>
</div>
</td>
</tr>
</table>
</div>

</body>

<!-- MOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOODDDDDDDDDDDDAAAAAAAAAAAAAAAAAAAAAAAALLLLLLLLLLLLSSSSSSSSSSSS -->

			<div class="modal fade" id="staticBackdrop" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel">
				<div class="modal-dialog">
					<div class="modal-content">
						<div class="modal-header">
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
							<h5 class="modal-title text-center" id="staticBackdropLabel"><b>NEW EMPLOYEE</b></h5>
						</div>
						<form id="employeeForm">  
							<div class="modal-body">
								<div class="employeeForm">
									<div class="New_employeeForm">
										<label for="emp_fname">Employee's First Name</label>
										<input type="text" class="form-control" id="emp_fname" name="emp_fname" required>

										<label for="emp_mname">Employee's Middle Name</label>
										<input type="text" class="form-control" id="emp_mname" name="emp_mname">

										<label for="emp_lname">Employee's Last Name</label>
										<input type="text" class="form-control" id="emp_lname" name="emp_lname" required>

										<label for="emp_extname">Employee's Ext Name</label>
										<input type="text" class="form-control" id="emp_extname" name="emp_extname">

										<label for="emp_num">Employee's DTR Number</label>
										<input type="text" class="form-control" id="emp_num" name="emp_num" required>

										<label for="emp_unit">Employee's Section/Unit</label>
										<input type="text" class="form-control" id="emp_unit" name="emp_unit" required>
									</div>
								</div>
							</div>

							<div class="modal-footer">
								<button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
								<button type="submit" class="btn btn-primary">Save</button>
							</div>
						</form>
					</div>
				</div>
			</div>

			
			<div class="modal fade" id="Uploadmodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
				<div class="modal-dialog modal-dialog-centered" role="document">
					<div class="modal-content">
					
						<div class="modal-header">
						<a type="button" class="btn btn-secondary" href="../zkteco_project/" target="_blank">Upload Via Network</a>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
								
								<span aria-hidden="true">&times;</span>
							</button>
							<h5 class="modal-title text-center" id="exampleModalLongTitle"><b>UPLOAD DTR</h5>
						</div>
						<div class="modal-body">
						
							<form id="uploadForm" enctype="multipart/form-data">
								<div class="form-group">
									<label for="file">Choose a File</label>
									<input type="file" class="form-control" id="file" name="file" required>
								</div>
							</form>
						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
							<button type="button" class="btn btn-primary" id="uploadButton">Upload</button>
							
						</div>
					</div>
				</div>
			</div>

			<div id="addholiday" class="modal fade">
				<div class="modal-dialog" style="width: 70%;">
					<div class="modal-content">
						<div class="modal-header">
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
							<h4 class="modal-title text-center"><b>ADD HOLIDAY</b></h4>
						</div> 

						<div class="modal-body">
							<div class="row">
								<form id="add_new_holiday"> <!-- ✅ Ensure form wraps inputs -->
									<div class="col-md-6"> 
										<div class="form-group">
											<label for="description">Holiday</label>
											<input type="text" class="form-control" id="description" name="description" aria-describedby="emailHelp" required>
										</div>
									</div>
									<div class="col-md-6"> 
										<label>Select Day: &nbsp;</label>
										<input type="date" class="form-control" id="day_holiday" name="day_holiday" aria-describedby="date" required>
									</div>   
								</form>
							</div>
							<button type="button" class="btn btn-success" id="add_holiday">ADD</button>    
						</div>
 							<!-- Added missing closing div for .row -->
						
							<!-- Add Button -->
							
							<br/>
							<br/>
							<!-- Table for displaying holidays -->
							<table id="holiday_logs" class="table table-hover table-striped">
								<thead>
									<tr>
										<th>Holiday</th>
										<th>Date</th>
										<th>Action</th>
									</tr>
								</thead>
								<tbody>
									<!-- Dynamic rows will be added here -->
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>


			<div id="addsignatory" class="modal fade">
				<div class="modal-dialog" style="width: 70%;">
					<div class="modal-content">
						<div class="modal-header">
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
							<h4 class="modal-title text-center"><b>ADD SIGNATORY</b></h4>
						</div> 

						<div class="modal-body">
							<div class="row">
								<form id="add_new_signatory">  
									<div class="col-md-6"> 
										<div class="form-group">
											<label for="sig_name">Name:</label>
											<input type="text" class="form-control" id="sig_name" name="sig_name" aria-describedby="emailHelp" required>
										</div>
									</div>
									<div class="col-md-6"> 
										<label>Designation: &nbsp;</label>
										<input type="text" class="form-control" id="sig_des" name="sig_des" aria-describedby="date" required>
									</div>   
								</form>
							</div>
							<button type="button" class="btn btn-success" id="add_sig">ADD</button>    
						</div>
 							<!-- Added missing closing div for .row -->
						
							<!-- Add Button -->
							
							<br/>
							<br/>
							<!-- Table for displaying holidays -->
							 <div id="signotify"></div>
							<table id="sig_logs" class="table table-hover table-striped">
								<thead>
									<tr>
										<th>Name</th>
										<th>Designation</th>
										<th>Action</th>
									</tr>
								</thead>
								<tbody>
									<!-- Dynamic rows will be added here -->
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>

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
									<input name="emp_search" id="emp_search" class="form-control" placeholder="enter keyword or blank to select all" type="text" />
								</div>                                                                                           
								<div class="col-md-6"> 
									<label>DTR Number</label>
									<input name="numsearch" maxlength="8" id="numsearch" class="form-control" type="text" />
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
						<option value="A">duty staff in</option>
						<option value="F">duty staff out</option>
						<option value="OL">On Leave</option>
						<option value="DO">Day Off</option>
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
		
		
		<div id="select_signatory" class="modal fade">
			<div class="modal-dialog" style= "width: 25%;">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
						<h4 id="month_head" class="modal-title text-center">Select</h4>
					</div> 

					<div class="modal-body">

						<label>Signatory: </label>
						<select id="sig_select">
						<option >Select</option>
						<option value="">Blank</option>
						<option value="LIZA R. MAZO, CESO V">LIZA R. MAZO, CESO V</option>
						<option value="LORENE S. CATEDRAL">LORENE S. CATEDRAL</option>
						</select>
					<br/>
					<br/>
					<br/>
						<div style="float: right;"><button class="btn btn-success" id="save_sig">Ok</button></div>	
					<br/>
					<br/>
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

	<!-- Change Password Modal -->
	 
	<div class="modal fade" id="changePasswordModal" tabindex="-1" aria-labelledby="changePasswordModalLabel" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="changePasswordModalLabel">Change Password</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					<form id="change-password-form">
						<div class="form-group">
							<label for="current_password">Current Password</label>
							<input type="password" class="form-control" id="current_password" name="current_password" required>
						</div>
						<div class="form-group">
							<label for="new_password">New Password</label>
							<input type="password" class="form-control" id="new_password" name="new_password" required>
						</div>
						<div class="form-group">
							<label for="confirm_password">Confirm Password</label>
							<input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
						</div>
						<div id="message" style="margin-top: 10px;"></div>
					</form>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
					<button type="submit" class="btn btn-primary" id="submit-password-change">Change Password</button>
				</div>
			</div>
		</div>
	</div>	
<!-- MOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOODDDDDDDDDDDDAAAAAAAAAAAAAAAAAAAAAAAALLLLLLLLLLLLSSSSSSSSSSSS -->



</html>



<script language="Javascript">
var increment;	
var input_count = 1;	
var department;
$(document).ready(function(){

	$("#cpass").click(function(){
	$("#changePasswordModal").modal('show');
					
	});

	$('#submit-password-change').click(function (event) {
        event.preventDefault(); 

        var formData = $('#change-password-form').serialize();

        $.ajax({
            url: 'change_password.php', 
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function (response) {
                if (response.status === 'success') {
                    $('#message').html(response.message).css('color', 'green');
                    setTimeout(function () {
                        $('#changePasswordModal').modal('hide'); 
                        $('#change-password-form')[0].reset(); 
                    }, 1500);
                } else {
                    $('#message').html(response.message).css('color', 'red');
                }
            },
            error: function () {
                $('#message').html('An unexpected error occurred.').css('color', 'red');
            }
        });
    });
	
	$('.dropdown-toggle').dropdown();
	
	$('#print_dtr').hide();
	$('#printdtr').hide();
	$('#clear_sig').hide();
	$('#click_sig').hide();
	$('#rectify_attendance').hide();
 
	
	var serial = 1;
	 
	var monthStart = new Date(new Date().getFullYear(), new Date().getMonth(), 1);
	var monthEnd = new Date(new Date().getFullYear(), new Date().getMonth() + 1, 1);
	var monthLength = (monthEnd - monthStart) / (1000 * 60 * 60 * 24)
	 
	var myDays=["Sunday","Monday","Tuesday","Wednesday","Thursday","Friday","Saturday","Sunday"]
	
	
	for (i=0;i<monthLength;i++){
		
		var date_name = new Date().getFullYear() +"-"+ pad2(new Date().getMonth()+1) +"-"+ pad2(serial) +"T00:00:00Z";
		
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


$("#searchproperty").click(function(event){
	 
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
						$('#emp_table').empty().append("<thead><tr> <th>Name</th> <th>DTR Number</th><th>Department</th> <th>action</th> </tr></thead><tbody></tbody>"); 
                        for (i=0;i<holder.length;i++){
                           $('#emp_table tbody').append("<tr id='"+holder[i]['emp_number']+"' style='cursor:default'>"+
                                "<td  class='emp_name'>"+holder[i]['name']+"</td>"+
                                "<td  class='emp_number'>"+holder[i]['emp_number']+"</td>"+ 
                                "<td  class='emp_dept'>"+holder[i]['cdepartment']+"</td>"+ 
                                "<td  class='select_emp'><button class='btn btn-success'>select</button></td>"+ 
                                "</tr>");
                            };   
					}
					
					if ($.fn.dataTable.isDataTable('#emp_table')) {
						$('#emp_table').DataTable().destroy();
					}
					$('#emp_table').DataTable();

					
					$('#emp_table').on('click', '.select_emp', function () {
						
						var row = $(this).closest('tr');
						var hold_name = row.find('td.emp_name').text();
						var hold_num = row.find('td.emp_number').text();
						var empl_dept = row.find('td.emp_dept').text();

						
						$('#owner_name').val(hold_name);
						$('#owner_number').val(hold_num);

						
						$("#propertiesmodal").modal('hide');
					});
					  
					  },
						  
					error: function(){
					alert("error");
					}
			});
			event.preventDefault();	
			
});

$("#display_dtr").click(function(event){
		var dtr_date_range;
		var monthStart = new Date($("#dtr_year").val(), $("#dtr_month").val() -1, 1);
		var monthEnd = new Date($("#dtr_year").val(), $("#dtr_month").val(), 1);
		var monthLength = (monthEnd - monthStart) / (1000 * 60 * 60 * 24);
		
		if($('#dtr_half').val()=="1-30"){
			dtr_date_range = "1-"+Math.round(monthLength);
		}
		else if($('#dtr_half').val()=="16-31"){
			dtr_date_range = "16-"+Math.round(monthLength);
		}
		else{
			dtr_date_range = $('#dtr_half').val();
		}
		
		$('#headname').empty().append("<center><u>"+$('#owner_name').val()+"</u></center>");
		$('#headname2').empty().append("<center><u>"+$('#owner_name').val()+"</u></center>");
		$('#footname').empty().append("<center><u>"+$('#owner_name').val()+"</u></center>");
		$('#footname2').empty().append("<center><u>"+$('#owner_name').val()+"</u></center>");
		$('#head_date2').empty().append("<u>"+$("#dtr_month option:selected").text()+" "+dtr_date_range+" "+ $('#dtr_year').val()+"</u>");
		$('#head_date').empty().append("<u>"+$("#dtr_month option:selected").text()+" "+dtr_date_range+" "+ $('#dtr_year').val()+"</u>");
		
		
		
		
		if(!$('#owner_name').val()) {
        $('#owner_name').notify("Please Select Employee first","error",{position:"top"});
		$('#owner_name').focus();
        } 	 
		else{
			
		populate_dtr_table();
		get_dtr_signatory();
		$('#printdtr').show();
		
		$('#click_sig').show();
		$('#rectify_attendance').show();
		}	 
	});	

$("#clear_sig").click(function(event){	
$('#incharge_name').empty().append("<center><u>____________________________</u></center>");
$('#incharge_name2').empty().append("<center><u>____________________________</u></center>");
$('#incharge_pos').empty().append("<center>In Charge</center>");
$('#incharge_pos2').empty().append("<center>In Charge</center>");
});	

$("#save_sig").click(function(event){	

	let selectedText = $("#sig_select option:selected").text();  // Get selected text (dtr_sign)
    let selectedValue = $("#sig_select").val();  // Get selected value (designation)


	if ($("#sig_select").val()==""){
		$('#incharge_name').empty().append("<center><u>____________________________</u></center>");
		$('#incharge_name2').empty().append("<center><u>____________________________</u></center>");
		$('#incharge_pos').empty().append("<center>In Charge</center>");
		$('#incharge_pos2').empty().append("<center>In Charge</center>");
	}
 	else{
		$('#incharge_name, #incharge_name2').html("<center><u>" + selectedText + "</u></center>");
        $('#incharge_pos, #incharge_pos2').html("<center>" + selectedValue + "</center>");
		$('#incharge_name2, #incharge_name2').html("<center><u>" + selectedText + "</u></center>");
        $('#incharge_pos2, #incharge_pos2').html("<center>" + selectedValue + "</center>");
	
	}	

	$("#select_signatory").modal('hide');
});	

function get_dtr_signatory() {
    check_session();  
	var holder = new Array();
    $.ajax({
        url: 'ocd_query.php',
        type: 'POST',
        data: { pass_dept: "OCD CARAGA" },  
        dataType: "json",
        success: function(data) {
		if (data.length > 0) {
			let holder = data; 

			
			$('#incharge_name, #incharge_name2, #incharge_pos, #incharge_pos2').empty();
			$('#sig_select').empty();

			
			$('#sig_select').append('<option value="">Blank</option>');

			
			let firstRecord = holder[0]; 
			$('#incharge_name, #incharge_name2').append("<center><u>" + firstRecord.dtr_sign + "</u></center>");
			$('#incharge_pos, #incharge_pos2').append("<center>" + firstRecord.designation + "</center>");

			
			data.forEach(function(record) {
				$('#sig_select').append(`<option value="${record.designation}">${record.dtr_sign}</option>`);
			});
		} else {
			alert("No data found for the selected department.");
		}
	},
        error: function(xhr, status, error) {
            console.error("Server Response:", xhr.responseText);
            alert("An error occurred: " + error);
        }
    });
}
	


function populate_dtr_table(){
	check_session();
	var checkday = 0;
	$('.dtr_am_in').empty();
	$('.dtr_am_out').empty();
	$('.dtr_pm_in').empty();
	$('.dtr_pm_out').empty();
	
	$('.dup_dtr_am_in').empty();
	$('.dup_dtr_am_out').empty();
	$('.dup_dtr_pm_in').empty();
	$('.dup_dtr_pm_out').empty();
		
	increment = 1;
	$('#dtr_info tbody').empty();

	
	
     
	var myDays=["Sunday","Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"];
	var monthStart = new Date($("#dtr_year").val(), $("#dtr_month").val() -1, 1);
	var monthEnd = new Date($("#dtr_year").val(), $("#dtr_month").val(), 1);
	var monthLength = (monthEnd - monthStart) / (1000 * 60 * 60 * 24);
	
	for (i=0;i<monthLength;i++){
		var date_name = $("#dtr_year").val() +"-"+ pad2($("#dtr_month").val()) +"-"+ pad2(increment) +"T00:00:00Z";
		var get_day = new Date(date_name);
		var weekday = get_day.getDay();
		 $('#dtr_info tbody').append("<tr id='row"+increment+"' style='cursor:default'>"+
                                "<td  class=''>"+pad2(increment)+"</td>"+
                                "<td  class=''>"+myDays[weekday]+"</td>"+
                                "<td  class='am_in'></td>"+
                                "<td  class='am_out'></td>"+
                                "<td  class='pm_in'></td>"+
                                "<td  class='pm_out'></td>"+
                                "<td  style='' class='scan_logs'></td>"+
                                "</tr>");
		
		 
		populate_2(increment,weekday,$("#dtr_half").val());						

		if ($("#day_rec option[value='" + (i + 1) + "']").length === 0) {
			$('#day_rec').append("<option value='"+(i + 1)+"'>"+(i + 1)+"</option>");
		}
		increment = increment + 1;  
	 		
   } 
	  
}

function populate_2(receiver,receiver2,receiver3){
	
	
	  var date_for_holiday = $("#dtr_year").val() + "-" + pad2($("#dtr_month").val()) + "-" + pad2(receiver);
	var holder = new Array();
		  $.ajax({
			url:'ocd_query.php',
			type: 'POST',
			data: {pass_year: $("#dtr_year").val(), pass_month: $("#dtr_month").val(),pass_day: receiver,pass_emp_number: $("#owner_number").val(),pass_dtr_half: $("#dtr_half").val()},
			dataType: "json",
			success: function(data){
					
					holder = data;
					
					
					
					
					var array_out1 = new Array();
					var array_out = new Array();
					var array_in1 = new Array();
					var array_in = new Array();
				    var scan_log = new Array();	
					for (j=0;j<holder.length;j++){
						var hold_dso = 1;
						var in_or_out;
						
						if(holder[j]['cin_out']=="A" || holder[j]['cin_out']=="4" ){
							in_or_out = "DSI";
						}
						else if(holder[j]['cin_out']=="F" || holder[j]['cin_out']=="5"){
							in_or_out = "DSO";
						}
						else if(holder[j]['cin_out']=="S" || holder[j]['cin_out']=="0"){
							in_or_out = "in";
						}
						else if(holder[j]['cin_out']=="E" || holder[j]['cin_out']=="1"){
							in_or_out = "out";
						}
						else if(holder[j]['cin_out']=="X"){
							in_or_out = "OB";
						}
						else if(holder[j]['cin_out']=="Y"){
							in_or_out = "OT";
						}
						else if(holder[j]['cin_out']=="Z"){
							in_or_out = "duty staff";
						}
						else if(holder[j]['cin_out']=="DO"){
							in_or_out = "DO";
						}
						else if(holder[j]['cin_out']=="OL"){
							in_or_out = "OL";
						}
						else{
							in_or_out = holder[j]['cin_out'];
						}
					if (holder[j]['Modified'] == 1){
						scan_log.push('<li style="color:red;">' + holder[j]['OrderTime1'] + ':' + pad2(holder[j]['OrderTime3']) + ':' + pad2(holder[j]['sec_time']) + ' ' + in_or_out + '</li>');

					}
					else{
						scan_log.push("<li>" + holder[j]['OrderTime1'] + ":"+ pad2(holder[j]['OrderTime3']) + ":" + pad2(holder[j]['sec_time']) +" "+ in_or_out + "</li>");
						
					}
					// <-- normal days
					//am out
					if((holder[j]['cin_out'] =='E' || holder[j]['cin_out'] =='1') && holder[j]['OrderTime1'] >= 5 && holder[j]['OrderTime1'] <= 13){
						if($('#dtr_info tbody #row'+receiver+' td.am_out').text() ){
							
						//alert(receiver + "_"+$('#dtr_info tbody #row'+receiver+' td.am_out').text());
						$('#dtr_info tbody #row'+receiver+' td.am_in').text($('#dtr_info tbody #row'+receiver+' td.am_out').text());
						$('#pop_dtr tbody #dtr'+receiver+' td.dtr_am_in').text($('#pop_dtr tbody #dtr'+receiver+' td.dtr_am_out').text());
						$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_am_in').text($('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_am_out').text());	
						
						if($('#dtr_info tbody #row'+receiver+' td.am_out').text()){
						$('#dtr_info tbody #row'+receiver+' td.am_out').text(tConvert(pad2(holder[j]['OrderTime1']) + ":"+ pad2(holder[j]['OrderTime3']) + ":" + pad2(holder[j]['sec_time'])));
						$('#pop_dtr tbody #dtr'+receiver+' td.dtr_am_out').text(tConvert(pad2(holder[j]['OrderTime1']) + ":"+ pad2(holder[j]['OrderTime3'])));
						$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_am_out').text(tConvert(pad2(holder[j]['OrderTime1']) + ":"+ pad2(holder[j]['OrderTime3']))); 
						//alert(receiver + "_"+$('#dtr_info tbody #row'+receiver+' td.am_out').text());
						 
						}
						} 
						else{
						
						$('#dtr_info tbody #row'+receiver+' td.am_out').text(tConvert(pad2(holder[j]['OrderTime1']) + ":"+ pad2(holder[j]['OrderTime3']) + ":" + pad2(holder[j]['sec_time'])));
						$('#pop_dtr tbody #dtr'+receiver+' td.dtr_am_out').text(tConvert(pad2(holder[j]['OrderTime1']) + ":"+ pad2(holder[j]['OrderTime3'])));
						$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_am_out').text(tConvert(pad2(holder[j]['OrderTime1']) + ":"+ pad2(holder[j]['OrderTime3']))); 
						}
					
					}
					//am in
					else if((holder[j]['cin_out'] =='S' || holder[j]['cin_out'] =='0') && holder[j]['OrderTime1'] >= 3 && holder[j]['OrderTime1'] <= 11){
						
						//array_in.push(tConvert(pad2(holder[j]['OrderTime1']) + ":"+ pad2(holder[j]['OrderTime3']) + ":" + pad2(holder[j]['sec_time'])));
						//array_in1.push(tConvert(pad2(holder[j]['OrderTime1']) + ":"+ pad2(holder[j]['OrderTime3'])));
						$('#dtr_info tbody #row'+receiver+' td.am_in').text(tConvert(pad2(holder[j]['OrderTime1']) + ":"+ pad2(holder[j]['OrderTime3']) + ":" + pad2(holder[j]['sec_time'])));
						$('#pop_dtr tbody #dtr'+receiver+' td.dtr_am_in').text(tConvert(pad2(holder[j]['OrderTime1']) + ":"+ pad2(holder[j]['OrderTime3'])));
						$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_am_in').text(tConvert(pad2(holder[j]['OrderTime1']) + ":"+ pad2(holder[j]['OrderTime3'])));
				 
					}
					//pm in
					else if((holder[j]['cin_out'] =='S' || holder[j]['cin_out'] =='0') && holder[j]['OrderTime1'] >= 12 && holder[j]['OrderTime1'] <= 16){
						$('#dtr_info tbody #row'+receiver+' td.pm_in').text(tConvert(holder[j]['OrderTime1'] + ":"+ pad2(holder[j]['OrderTime3']) + ":" + pad2(holder[j]['sec_time'])));
						$('#pop_dtr tbody #dtr'+receiver+' td.dtr_pm_in').text(tConvert(holder[j]['OrderTime1'] + ":"+ pad2(holder[j]['OrderTime3'])));
						$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_pm_in').text(tConvert(holder[j]['OrderTime1'] + ":"+ pad2(holder[j]['OrderTime3'])));  
					}
					
					//pm out
					else if((holder[j]['cin_out'] =='E' || holder[j]['cin_out'] =='1') && holder[j]['OrderTime1'] >= 13 && holder[j]['OrderTime1'] <= 24){
						
						//array_out.push(tConvert(pad2(holder[j]['OrderTime1']) + ":"+ pad2(holder[j]['OrderTime3']) + ":" + pad2(holder[j]['sec_time'])));
						//array_out1.push(tConvert(pad2(holder[j]['OrderTime1']) + ":"+ pad2(holder[j]['OrderTime3'])));
						if(!$('#dtr_info tbody #row'+receiver+' td.pm_out').text()){
						$('#dtr_info tbody #row'+receiver+' td.pm_out').text(tConvert(holder[j]['OrderTime1'] + ":"+ pad2(holder[j]['OrderTime3']) + ":" + pad2(holder[j]['sec_time'])));
						$('#pop_dtr tbody #dtr'+receiver+' td.dtr_pm_out').text(tConvert(holder[j]['OrderTime1'] + ":"+ pad2(holder[j]['OrderTime3'])));
						$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_pm_out').text(tConvert(holder[j]['OrderTime1'] + ":"+ pad2(holder[j]['OrderTime3']))); 
						}
					}
					//normal days -->
					
					
					//special days
					//am in special
					if((holder[j]['cin_out'] =='X' || holder[j]['cin_out'] =='Y' || holder[j]['cin_out'] =='Z' || holder[j]['cin_out'] =='DO' || holder[j]['cin_out'] =='OL' ) && holder[j]['OrderTime1'] >= 3 && holder[j]['OrderTime1'] <= 11){
						/* 
						array_in.push(in_or_out);
						array_in1.push(in_or_out); */
						$('#dtr_info tbody #row'+receiver+' td.am_in').text(in_or_out);
						$('#pop_dtr tbody #dtr'+receiver+' td.dtr_am_in').text(in_or_out);
						$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_am_in').text(in_or_out);
					}
					//am out special
					else if( (holder[j]['cin_out'] =='X' || holder[j]['cin_out'] =='Y' || holder[j]['cin_out'] =='Z' || holder[j]['cin_out'] =='DO' || holder[j]['cin_out'] =='OL' ) && holder[j]['OrderTime1'] >= 5 && holder[j]['OrderTime1'] <= 12){
					  
						
						if($('#dtr_info tbody #row'+receiver+' td.am_out').text() ){
							
						//alert(receiver + "_"+$('#dtr_info tbody #row'+receiver+' td.am_out').text());
						$('#dtr_info tbody #row'+receiver+' td.am_in').text($('#dtr_info tbody #row'+receiver+' td.am_out').text());
						$('#pop_dtr tbody #dtr'+receiver+' td.dtr_am_in').text($('#pop_dtr tbody #dtr'+receiver+' td.dtr_am_out').text());
						$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_am_in').text($('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_am_out').text());	
						
						if($('#dtr_info tbody #row'+receiver+' td.am_out').text()){
						$('#dtr_info tbody #row'+receiver+' td.am_out').text(in_or_out);
						$('#pop_dtr tbody #dtr'+receiver+' td.dtr_am_out').text(in_or_out);
						$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_am_out').text(in_or_out);
						//alert(receiver + "_"+$('#dtr_info tbody #row'+receiver+' td.am_out').text());
						 
						}
						} 
						else{
						$('#dtr_info tbody #row'+receiver+' td.am_out').text(in_or_out);
						$('#pop_dtr tbody #dtr'+receiver+' td.dtr_am_out').text(in_or_out);
						$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_am_out').text(in_or_out);	
						}
					}
					//pm in special
					else if( (holder[j]['cin_out'] =='X' || holder[j]['cin_out'] =='Y' || holder[j]['cin_out'] =='Z' || holder[j]['cin_out'] =='DO' || holder[j]['cin_out'] =='OL' ) && holder[j]['OrderTime1'] >= 12 && holder[j]['OrderTime1'] <= 16){
						
						$('#dtr_info tbody #row'+receiver+' td.pm_in').text(in_or_out);
						$('#pop_dtr tbody #dtr'+receiver+' td.dtr_pm_in').text(in_or_out);
						$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_pm_in').text(in_or_out); 
					}
					//pm out special
					else if( (holder[j]['cin_out'] =='X' || holder[j]['cin_out'] =='Y' || holder[j]['cin_out'] =='Z' || holder[j]['cin_out'] =='DO' || holder[j]['cin_out'] =='OL' ) && holder[j]['OrderTime1'] >= 14 && holder[j]['OrderTime1'] <= 24){
						/* array_out = [];
						array_out1 = [];
						array_out.push(in_or_out);
						array_out1.push(in_or_out); */
						$('#dtr_info tbody #row'+receiver+' td.pm_out').text(in_or_out);
						$('#pop_dtr tbody #dtr'+receiver+' td.dtr_pm_out').text(in_or_out);
						$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_pm_out').text(in_or_out);
					
					}
						//special days
				//get_ds(inout,holder[j]['OrderTime1'],holder[j]['OrderTime1'],receiver);		
				// Duty Staff
					if((holder[j]['cin_out'] =='A' || holder[j]['cin_out'] =='5') && holder[j]['OrderTime1'] >= 13 && holder[j]['OrderTime1'] <= 24){
						//array_out = [];
						//array_out1 = [];
						//array_out.push(in_or_out +" "+ tConvert(pad2(holder[j]['OrderTime1']) + ":"+ pad2(holder[j]['OrderTime3'])));
						//array_out1.push(in_or_out +" "+ tConvert(pad2(holder[j]['OrderTime1']) + ":"+ pad2(holder[j]['OrderTime3']))); 
				/*		if(!$('#dtr_info tbody #row'+receiver+' td.pm_in').text()){
						$('#dtr_info tbody #row'+receiver+' td.pm_in').text(in_or_out +" "+ tConvert(pad2(holder[j]['OrderTime1']) + ":"+ pad2(holder[j]['OrderTime3'])));
						$('#pop_dtr tbody #dtr'+receiver+' td.dtr_pm_in').text(in_or_out +" "+ tConvert(pad2(holder[j]['OrderTime1']) + ":"+ pad2(holder[j]['OrderTime3'])));
						$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_pm_in').text(in_or_out +" "+ tConvert(pad2(holder[j]['OrderTime1']) + ":"+ pad2(holder[j]['OrderTime3'])));
						}
						else{ */
						$('#dtr_info tbody #row'+receiver+' td.pm_out').text(in_or_out +" "+ tConvert(pad2(holder[j]['OrderTime1']) + ":"+ pad2(holder[j]['OrderTime3'])));
						$('#pop_dtr tbody #dtr'+receiver+' td.dtr_pm_out').text(in_or_out +" "+ tConvert(pad2(holder[j]['OrderTime1']) + ":"+ pad2(holder[j]['OrderTime3'])));
						$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_pm_out').text(in_or_out +" "+ tConvert(pad2(holder[j]['OrderTime1']) + ":"+ pad2(holder[j]['OrderTime3'])));
						//}
					}
					else if((holder[j]['cin_out'] =='A' || holder[j]['cin_out'] =='5' ) && holder[j]['OrderTime1'] >= 1 && holder[j]['OrderTime1'] <= 12){
						/* array_in = [];
						array_in1 = [];
						array_in.push(in_or_out +" "+ tConvert(pad2(holder[j]['OrderTime1']) + ":"+ pad2(holder[j]['OrderTime3'])));
						array_in1.push(in_or_out +" "+ tConvert(pad2(holder[j]['OrderTime1']) + ":"+ pad2(holder[j]['OrderTime3']))); */
						
											
										
						$('#dtr_info tbody #row'+receiver+' td.am_in').text(in_or_out +" "+ tConvert(pad2(holder[j]['OrderTime1']) + ":"+ pad2(holder[j]['OrderTime3'])));
						$('#pop_dtr tbody #dtr'+receiver+' td.dtr_am_in').text(in_or_out +" "+ tConvert(pad2(holder[j]['OrderTime1']) + ":"+ pad2(holder[j]['OrderTime3'])));
						$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_am_in').text(in_or_out +" "+ tConvert(pad2(holder[j]['OrderTime1']) + ":"+ pad2(holder[j]['OrderTime3']))); 
						
						
						if($('#dtr_info tbody #row'+receiver+' td.am_in').text() && !$('#dtr_info tbody #row'+receiver+' td.pm_out').text() && !$('#dtr_info tbody #row'+receiver+' td.am_out').text() && !$('#dtr_info tbody #row'+receiver+' td.pm_in').text()){
				/* /dave		
						$('#dtr_info tbody #row'+receiver+' td.am_in').attr('colspan',3);
						$('#pop_dtr tbody #dtr'+receiver+' td.dtr_am_in').attr('colspan',3);
						$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_am_in').attr('colspan',3);
						
						$('#dtr_info tbody #row'+receiver+' td.am_out').remove();
						$('#pop_dtr tbody #dtr'+receiver+' td.dtr_am_out').remove();
						$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_am_out').remove();
						
						$('#dtr_info tbody #row'+receiver+' td.pm_in').remove();
						$('#pop_dtr tbody #dtr'+receiver+' td.dtr_pm_in').remove();
						$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_pm_in').remove();
					*/	
						}
						
						
						
					
					}
					
					else if((holder[j]['cin_out'] =='F' || holder[j]['cin_out'] =='4') && holder[j]['OrderTime1'] >= 13 && holder[j]['OrderTime1'] <= 24){
						/* array_out = [];
						array_out1 = [];
						array_out.push(in_or_out +" "+ tConvert(pad2(holder[j]['OrderTime1']) + ":"+ pad2(holder[j]['OrderTime3'])));
						array_out1.push(in_or_out +" "+ tConvert(pad2(holder[j]['OrderTime1']) + ":"+ pad2(holder[j]['OrderTime3']))); */ 
						$('#dtr_info tbody #row'+receiver+' td.pm_out').text(in_or_out +" "+ tConvert(pad2(holder[j]['OrderTime1']) + ":"+ pad2(holder[j]['OrderTime3'])));
						$('#pop_dtr tbody #dtr'+receiver+' td.dtr_pm_out').text(in_or_out +" "+ tConvert(pad2(holder[j]['OrderTime1']) + ":"+ pad2(holder[j]['OrderTime3'])));
						$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_pm_out').text(in_or_out +" "+ tConvert(pad2(holder[j]['OrderTime1']) + ":"+ pad2(holder[j]['OrderTime3'])));
					}
					else if(( holder[j]['cin_out'] =='F' || holder[j]['cin_out'] =='4') && holder[j]['OrderTime1'] >= 1 && holder[j]['OrderTime1'] <= 12){
					/* 	array_in = [];
						array_in1 = [];
						array_in.push(in_or_out +" "+ tConvert(pad2(holder[j]['OrderTime1']) + ":"+ pad2(holder[j]['OrderTime3'])));
						array_in1.push(in_or_out +" "+ tConvert(pad2(holder[j]['OrderTime1']) + ":"+ pad2(holder[j]['OrderTime3']))); */
						
					/*	if(!$('#dtr_info tbody #row'+receiver+' td.am_out').text()){
							 
						$('#dtr_info tbody #row'+receiver+' td.am_out').text(in_or_out +" "+ tConvert(pad2(holder[j]['OrderTime1']) + ":"+ pad2(holder[j]['OrderTime3'])));
						$('#pop_dtr tbody #dtr'+receiver+' td.dtr_am_out').text(in_or_out +" "+ tConvert(pad2(holder[j]['OrderTime1']) + ":"+ pad2(holder[j]['OrderTime3'])));
						$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_am_out').text(in_or_out +" "+ tConvert(pad2(holder[j]['OrderTime1']) + ":"+ pad2(holder[j]['OrderTime3'])));
						//alert(receiver + "+"+$('#dtr_info tbody #row'+receiver+' td.am_out').text()); 
						}
						else{ */
							 
						$('#dtr_info tbody #row'+receiver+' td.am_in').text(in_or_out +" "+ tConvert(pad2(holder[j]['OrderTime1']) + ":"+ pad2(holder[j]['OrderTime3'])));
						$('#pop_dtr tbody #dtr'+receiver+' td.dtr_am_in').text(in_or_out +" "+ tConvert(pad2(holder[j]['OrderTime1']) + ":"+ pad2(holder[j]['OrderTime3'])));
						$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_am_in').text(in_or_out +" "+ tConvert(pad2(holder[j]['OrderTime1']) + ":"+ pad2(holder[j]['OrderTime3'])));	
						
						//}
					}
				// Duty Staff
					
					}
					//scan logs
					var scan_log_view = scan_log.join('\n');
					$('#dtr_info tbody #row'+receiver+' td.scan_logs').html("<ul>" +scan_log_view +"</ul>" ); 
					 
					/* //PM Out
					$('#dtr_info tbody #row'+receiver+' td.pm_out').text(array_out[0]);
					$('#pop_dtr tbody #dtr'+receiver+' td.dtr_pm_out').text(array_out1[0]);
					$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_pm_out').text(array_out1[0]);
					//AM IN
					$('#dtr_info tbody #row'+receiver+' td.am_in').text(array_in[0]);
					$('#pop_dtr tbody #dtr'+receiver+' td.dtr_am_in').text(array_in1[0]);
					$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_am_in').text(array_in1[0]); */
						
					if(receiver3 == "1-15"){
						if(receiver <= 15){
							if(receiver2 == 0){
							if(!$('#dtr_info tbody #row'+receiver+' td.pm_out').text() && !$('#dtr_info tbody #row'+receiver+' td.am_in').text() && !$('#dtr_info tbody #row'+receiver+' td.am_out').text() && !$('#dtr_info tbody #row'+receiver+' td.pm_in').text()){
								/* $('#dtr_info tbody #row'+receiver+' td.am_in').text("Sunday");
								$('#dtr_info tbody #row'+receiver+' td.am_out').text("Sunday");
								$('#dtr_info tbody #row'+receiver+' td.pm_in').text("Sunday");
								$('#dtr_info tbody #row'+receiver+' td.pm_out').text("Sunday"); */
								
								$('#pop_dtr tbody #dtr'+receiver+' td.dtr_pm_out').text("Sunday");
								$('#pop_dtr tbody #dtr'+receiver+' td.dtr_pm_in').text("Sunday");
								$('#pop_dtr tbody #dtr'+receiver+' td.dtr_am_out').text("Sunday");
								$('#pop_dtr tbody #dtr'+receiver+' td.dtr_am_in').text("Sunday");
								
								$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_pm_out').text("Sunday");
								$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_pm_in').text("Sunday");
								$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_am_out').text("Sunday");
								$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_am_in').text("Sunday");
							}
							
							}
							else if(receiver2 == 6){
								if(!$('#dtr_info tbody #row'+receiver+' td.pm_out').text() && !$('#dtr_info tbody #row'+receiver+' td.am_in').text() && !$('#dtr_info tbody #row'+receiver+' td.am_out').text() && !$('#dtr_info tbody #row'+receiver+' td.pm_in').text()){
									/* $('#dtr_info tbody #row'+receiver+' td.am_in').text("Saturday");
									$('#dtr_info tbody #row'+receiver+' td.am_out').text("Saturday");
									$('#dtr_info tbody #row'+receiver+' td.pm_in').text("Saturday");
									$('#dtr_info tbody #row'+receiver+' td.pm_out').text("Saturday"); */
									
									$('#pop_dtr tbody #dtr'+receiver+' td.dtr_pm_out').text("Saturday");
									$('#pop_dtr tbody #dtr'+receiver+' td.dtr_pm_in').text("Saturday");
									$('#pop_dtr tbody #dtr'+receiver+' td.dtr_am_out').text("Saturday");
									$('#pop_dtr tbody #dtr'+receiver+' td.dtr_am_in').text("Saturday");
									
									$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_pm_out').text("Saturday");
									$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_pm_in').text("Saturday");
									$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_am_out').text("Saturday");
									$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_am_in').text("Saturday");
								}
							}
							else{
								
							}	
						}
					}
					else if(receiver3 == "16-31"){
						if(receiver >= 16 && receiver <=31){
							if(receiver2 == 0){
							if(!$('#dtr_info tbody #row'+receiver+' td.pm_out').text() && !$('#dtr_info tbody #row'+receiver+' td.am_in').text() && !$('#dtr_info tbody #row'+receiver+' td.am_out').text() && !$('#dtr_info tbody #row'+receiver+' td.pm_in').text()){
								/* $('#dtr_info tbody #row'+receiver+' td.am_in').text("Sunday");
								$('#dtr_info tbody #row'+receiver+' td.am_out').text("Sunday");
								$('#dtr_info tbody #row'+receiver+' td.pm_in').text("Sunday");
								$('#dtr_info tbody #row'+receiver+' td.pm_out').text("Sunday"); */
								
								$('#pop_dtr tbody #dtr'+receiver+' td.dtr_pm_out').text("Sunday");
								$('#pop_dtr tbody #dtr'+receiver+' td.dtr_pm_in').text("Sunday");
								$('#pop_dtr tbody #dtr'+receiver+' td.dtr_am_out').text("Sunday");
								$('#pop_dtr tbody #dtr'+receiver+' td.dtr_am_in').text("Sunday");
								
								$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_pm_out').text("Sunday");
								$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_pm_in').text("Sunday");
								$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_am_out').text("Sunday");
								$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_am_in').text("Sunday");
							}
							
							}
							else if(receiver2 == 6){
								if(!$('#dtr_info tbody #row'+receiver+' td.pm_out').text() && !$('#dtr_info tbody #row'+receiver+' td.am_in').text() && !$('#dtr_info tbody #row'+receiver+' td.am_out').text() && !$('#dtr_info tbody #row'+receiver+' td.pm_in').text()){
									/* $('#dtr_info tbody #row'+receiver+' td.am_in').text("Saturday");
									$('#dtr_info tbody #row'+receiver+' td.am_out').text("Saturday");
									$('#dtr_info tbody #row'+receiver+' td.pm_in').text("Saturday");
									$('#dtr_info tbody #row'+receiver+' td.pm_out').text("Saturday"); */
									
									$('#pop_dtr tbody #dtr'+receiver+' td.dtr_pm_out').text("Saturday");
									$('#pop_dtr tbody #dtr'+receiver+' td.dtr_pm_in').text("Saturday");
									$('#pop_dtr tbody #dtr'+receiver+' td.dtr_am_out').text("Saturday");
									$('#pop_dtr tbody #dtr'+receiver+' td.dtr_am_in').text("Saturday");
									
									$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_pm_out').text("Saturday");
									$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_pm_in').text("Saturday");
									$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_am_out').text("Saturday");
									$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_am_in').text("Saturday");
								}
							}
							else{
								
							}	
						}
					}
					else{
						if(receiver2 == 0){
							if(!$('#dtr_info tbody #row'+receiver+' td.pm_out').text() && !$('#dtr_info tbody #row'+receiver+' td.am_in').text() && !$('#dtr_info tbody #row'+receiver+' td.am_out').text() && !$('#dtr_info tbody #row'+receiver+' td.pm_in').text()){
								/* $('#dtr_info tbody #row'+receiver+' td.am_in').text("Sunday");
								$('#dtr_info tbody #row'+receiver+' td.am_out').text("Sunday");
								$('#dtr_info tbody #row'+receiver+' td.pm_in').text("Sunday");
								$('#dtr_info tbody #row'+receiver+' td.pm_out').text("Sunday"); */
								
								$('#pop_dtr tbody #dtr'+receiver+' td.dtr_pm_out').text("Sunday");
								$('#pop_dtr tbody #dtr'+receiver+' td.dtr_pm_in').text("Sunday");
								$('#pop_dtr tbody #dtr'+receiver+' td.dtr_am_out').text("Sunday");
								$('#pop_dtr tbody #dtr'+receiver+' td.dtr_am_in').text("Sunday");
								
								$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_pm_out').text("Sunday");
								$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_pm_in').text("Sunday");
								$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_am_out').text("Sunday");
								$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_am_in').text("Sunday");
							}
							
							}
							else if(receiver2 == 6){
								if(!$('#dtr_info tbody #row'+receiver+' td.pm_out').text() && !$('#dtr_info tbody #row'+receiver+' td.am_in').text() && !$('#dtr_info tbody #row'+receiver+' td.am_out').text() && !$('#dtr_info tbody #row'+receiver+' td.pm_in').text()){
									/* $('#dtr_info tbody #row'+receiver+' td.am_in').text("Saturday");
									$('#dtr_info tbody #row'+receiver+' td.am_out').text("Saturday");
									$('#dtr_info tbody #row'+receiver+' td.pm_in').text("Saturday");
									$('#dtr_info tbody #row'+receiver+' td.pm_out').text("Saturday"); */
									
									$('#pop_dtr tbody #dtr'+receiver+' td.dtr_pm_out').text("Saturday");
									$('#pop_dtr tbody #dtr'+receiver+' td.dtr_pm_in').text("Saturday");
									$('#pop_dtr tbody #dtr'+receiver+' td.dtr_am_out').text("Saturday");
									$('#pop_dtr tbody #dtr'+receiver+' td.dtr_am_in').text("Saturday");
									
									$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_pm_out').text("Saturday");
									$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_pm_in').text("Saturday");
									$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_am_out').text("Saturday");
									$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_am_in').text("Saturday");

								}
							}
							else{
								
							}
					}
					 
					get_holidays(receiver,date_for_holiday);
					
					 },
						  
					error: function(){
					alert("error");
					}
			});
			//event.preventDefault();	
}
function get_ds(inout,time1,time3,receiver){
	
}
function get_holidays(receiver,date_for_holiday){
	var holder = new Array();
		$.ajax({
		   url:'ocd_query.php',
		   type: 'POST',
		   data: {hol_pass_year: date_for_holiday},
		   dataType: "json",
		   success: function(data){
			
			holder = data;	   
			 
		   for (i=0;i<holder.length;i++){
			   
				if(holder[i]['dholdate']==date_for_holiday){
					if(!$('#dtr_info tbody #row'+receiver+' td.pm_out').text() && !$('#dtr_info tbody #row'+receiver+' td.am_in').text() && !$('#dtr_info tbody #row'+receiver+' td.am_out').text() && !$('#dtr_info tbody #row'+receiver+' td.pm_in').text()){
									$('#dtr_info tbody #row'+receiver+' td.am_in').text("Holiday");
									$('#dtr_info tbody #row'+receiver+' td.am_out').text("Holiday");
									$('#dtr_info tbody #row'+receiver+' td.pm_in').text("Holiday");
									$('#dtr_info tbody #row'+receiver+' td.pm_out').text("Holiday");
									
									$('#pop_dtr tbody #dtr'+receiver+' td.dtr_pm_out').text("Holiday");
									$('#pop_dtr tbody #dtr'+receiver+' td.dtr_pm_in').text("Holiday");
									$('#pop_dtr tbody #dtr'+receiver+' td.dtr_am_out').text("Holiday");
									$('#pop_dtr tbody #dtr'+receiver+' td.dtr_am_in').text("Holiday");
									
									$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_pm_out').text("Holiday");
									$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_pm_in').text("Holiday");
									$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_am_out').text("Holiday");
									$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_am_in').text("Holiday");
									
					}
					else if(!$('#dtr_info tbody #row'+receiver+' td.pm_out').text() && !$('#dtr_info tbody #row'+receiver+' td.pm_in').text() && $('#dtr_info tbody #row'+receiver+' td.am_in').text() && $('#dtr_info tbody #row'+receiver+' td.am_out').text()){
									$('#dtr_info tbody #row'+receiver+' td.pm_in').text("Holiday");
									$('#dtr_info tbody #row'+receiver+' td.pm_out').text("Holiday");
									
									$('#pop_dtr tbody #dtr'+receiver+' td.dtr_pm_out').text("Holiday");
									$('#pop_dtr tbody #dtr'+receiver+' td.dtr_pm_in').text("Holiday");
									
									$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_pm_out').text("Holiday");
									$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_pm_in').text("Holiday");
										
					}
					
					else if($('#dtr_info tbody #row'+receiver+' td.pm_out').text() && $('#dtr_info tbody #row'+receiver+' td.pm_in').text() && !$('#dtr_info tbody #row'+receiver+' td.am_in').text() && !$('#dtr_info tbody #row'+receiver+' td.am_out').text()){
									$('#dtr_info tbody #row'+receiver+' td.am_in').text("Holiday");
									$('#dtr_info tbody #row'+receiver+' td.am_out').text("Holiday");
									
									$('#pop_dtr tbody #dtr'+receiver+' td.dtr_am_out').text("Holiday");
									$('#pop_dtr tbody #dtr'+receiver+' td.dtr_am_in').text("Holiday");
									
									$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_pm_out').text("Holiday");
									$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_pm_in').text("Holiday");
									 
										
					}
					
					else if($('#dtr_info tbody #row'+receiver+' td.pm_out').text() && !$('#dtr_info tbody #row'+receiver+' td.am_out').text() && !$('#dtr_info tbody #row'+receiver+' td.am_in').text() && !$('#dtr_info tbody #row'+receiver+' td.pm_in').text()){
								//	$('#dtr_info tbody #row'+receiver+' td.pm_in').text("Holiday");
								//	$('#dtr_info tbody #row'+receiver+' td.am_in').text("Holiday");
								//	$('#dtr_info tbody #row'+receiver+' td.am_out').text("Holiday");
									
								//	$('#pop_dtr tbody #dtr'+receiver+' td.dtr_am_out').text("Holiday");
								//	$('#pop_dtr tbody #dtr'+receiver+' td.dtr_am_in').text("Holiday");
								//	$('#pop_dtr tbody #dtr'+receiver+' td.dtr_pm_in').text("Holiday");
									
								//	$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_am_out').text("Holiday");
								//	$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_am_in').text("Holiday");
								//	$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_pm_in').text("Holiday");
										
					}

					else if($('#dtr_info tbody #row'+receiver+' td.pm_out').text() && $('#dtr_info tbody #row'+receiver+' td.am_out').text() && $('#dtr_info tbody #row'+receiver+' td.am_in').text() && $('#dtr_info tbody #row'+receiver+' td.pm_in').text()){
								//	$('#dtr_info tbody #row'+receiver+' td.pm_in').text("Holiday");
								//	$('#dtr_info tbody #row'+receiver+' td.am_in').text("Holiday");
								//	$('#dtr_info tbody #row'+receiver+' td.am_out').text("Holiday");
									
								//	$('#pop_dtr tbody #dtr'+receiver+' td.dtr_am_out').text("Holiday");
								//	$('#pop_dtr tbody #dtr'+receiver+' td.dtr_am_in').text("Holiday");
								//	$('#pop_dtr tbody #dtr'+receiver+' td.dtr_pm_in').text("Holiday");
									
								//	$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_am_out').text("Holiday");
								//	$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_am_in').text("Holiday");
								//	$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_pm_in').text("Holiday");
										
					}
					
					else if(!$('#dtr_info tbody #row'+receiver+' td.am_out').text() && !$('#dtr_info tbody #row'+receiver+' td.pm_out').text() && !$('#dtr_info tbody #row'+receiver+' td.pm_in').text() && $('#dtr_info tbody #row'+receiver+' td.am_in').text()){
								//	$('#dtr_info tbody #row'+receiver+' td.pm_in').text("Holiday");
								//	$('#dtr_info tbody #row'+receiver+' td.pm_out').text("Holiday");
								//	$('#dtr_info tbody #row'+receiver+' td.am_out').text("Holiday");
									
								//	$('#pop_dtr tbody #dtr'+receiver+' td.dtr_am_out').text("Holiday");
								//	$('#pop_dtr tbody #dtr'+receiver+' td.dtr_pm_out').text("Holiday");
								//	$('#pop_dtr tbody #dtr'+receiver+' td.dtr_pm_in').text("Holiday");
									
								//	$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_am_out').text("Holiday");
								//	$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_pm_out').text("Holiday");
								//	$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_pm_in').text("Holiday");
					}
					else if(!$('#dtr_info tbody #row'+receiver+' td.am_out').text() && $('#dtr_info tbody #row'+receiver+' td.pm_out').text() && !$('#dtr_info tbody #row'+receiver+' td.pm_in').text() && $('#dtr_info tbody #row'+receiver+' td.am_in').text()){
								//	$('#dtr_info tbody #row'+receiver+' td.pm_in').text("Holiday");
								//	$('#dtr_info tbody #row'+receiver+' td.pm_out').text("Holiday");
								//	$('#dtr_info tbody #row'+receiver+' td.am_out').text("Holiday");
									
								//	$('#pop_dtr tbody #dtr'+receiver+' td.dtr_am_out').text("Holiday");
								//	$('#pop_dtr tbody #dtr'+receiver+' td.dtr_pm_out').text("Holiday");
								//	$('#pop_dtr tbody #dtr'+receiver+' td.dtr_pm_in').text("Holiday");
									
								//	$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_am_out').text("Holiday");
								//	$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_pm_out').text("Holiday");
								//	$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_pm_in').text("Holiday");
								
					}
					else{
						
						$('#dtr_info tbody #row'+receiver+' td.pm_in').text("Holiday");
									$('#dtr_info tbody #row'+receiver+' td.pm_in').text("Holiday");
									$('#dtr_info tbody #row'+receiver+' td.am_out').text("Holiday");
									
									$('#pop_dtr tbody #dtr'+receiver+' td.dtr_am_out').text("Holiday");
									$('#pop_dtr tbody #dtr'+receiver+' td.dtr_pm_in').text("Holiday");
									
									$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_am_out').text("Holiday");
									$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_pm_in').text("Holiday");
						
					}
					/*else if(!$('#dtr_info tbody #row'+receiver+' td.am_out').text() && !$('#dtr_info tbody #row'+receiver+' td.am_in').text() && !$('#dtr_info tbody #row'+receiver+' td.pm_in').text()){
									$('#dtr_info tbody #row'+receiver+' td.am_in').text("Holiday");
									$('#dtr_info tbody #row'+receiver+' td.am_out').text("Holiday");
									$('#dtr_info tbody #row'+receiver+' td.pm_in').text("Holiday");
									
									$('#pop_dtr tbody #dtr'+receiver+' td.dtr_am_out').text("Holiday");
									$('#pop_dtr tbody #dtr'+receiver+' td.dtr_am_in').text("Holiday");
									$('#pop_dtr tbody #dtr'+receiver+' td.dtr_pm_in').text("Holiday");
									
									$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_am_out').text("Holiday");
									$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_am_in').text("Holiday");
									$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_pm_in').text("Holiday");
										
					}*/
				 
				} 
			/*	if(holder[i]['dholdate']==date_for_holiday){
					if(!$('#dtr_info tbody #row'+receiver+' td.pm_out').text() && !$('#dtr_info tbody #row'+receiver+' td.am_in').text() && !$('#dtr_info tbody #row'+receiver+' td.am_out').text() && !$('#dtr_info tbody #row'+receiver+' td.pm_in').text()){
									$('#dtr_info tbody #row'+receiver+' td.am_in').text("Holiday");
									$('#dtr_info tbody #row'+receiver+' td.am_out').text("Holiday");
									$('#dtr_info tbody #row'+receiver+' td.pm_in').text("Holiday");
									$('#dtr_info tbody #row'+receiver+' td.pm_out').text("Holiday");
									
									$('#pop_dtr tbody #dtr'+receiver+' td.dtr_pm_out').text("Holiday");
									$('#pop_dtr tbody #dtr'+receiver+' td.dtr_pm_in').text("Holiday");
									$('#pop_dtr tbody #dtr'+receiver+' td.dtr_am_out').text("Holiday");
									$('#pop_dtr tbody #dtr'+receiver+' td.dtr_am_in').text("Holiday");
									
									$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_pm_out').text("Holiday");
									$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_pm_in').text("Holiday");
									$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_am_out').text("Holiday");
									$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_am_in').text("Holiday");
				}
				}*/
				
			};	
							
			 
			},
			   error: function(){
			  alert("error");
			   }
		   });
	
}

// function get_holidays(receiver,date_for_holiday){
// 	var holder = new Array();
// 		$.ajax({
// 		   url:'ocd_query.php',
// 		   type: 'POST',
// 		   data: {hol_pass_year: date_for_holiday},
// 		   dataType: "json",
// 		   success: function(data){
			
// 			holder = data;	   
			 
// 		   for (i=0;i<holder.length;i++){
			   
// 				if(holder[i]['dholdate']==date_for_holiday){
// 					if(!$('#dtr_info tbody #row'+receiver+' td.pm_out').text() && !$('#dtr_info tbody #row'+receiver+' td.am_in').text() && !$('#dtr_info tbody #row'+receiver+' td.am_out').text() && !$('#dtr_info tbody #row'+receiver+' td.pm_in').text()){
// 									$('#dtr_info tbody #row'+receiver+' td.am_in').text("Holiday");
// 									$('#dtr_info tbody #row'+receiver+' td.am_out').text("Holiday");
// 									$('#dtr_info tbody #row'+receiver+' td.pm_in').text("Holiday");
// 									$('#dtr_info tbody #row'+receiver+' td.pm_out').text("Holiday");
									
// 									$('#pop_dtr tbody #dtr'+receiver+' td.dtr_pm_out').text("Holiday");
// 									$('#pop_dtr tbody #dtr'+receiver+' td.dtr_pm_in').text("Holiday");
// 									$('#pop_dtr tbody #dtr'+receiver+' td.dtr_am_out').text("Holiday");
// 									$('#pop_dtr tbody #dtr'+receiver+' td.dtr_am_in').text("Holiday");
									
// 									$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_pm_out').text("Holiday");
// 									$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_pm_in').text("Holiday");
// 									$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_am_out').text("Holiday");
// 									$('#pop_dtr tbody #dup_dtr'+receiver+' td.dup_dtr_am_in').text("Holiday");
// 				}
// 				}
// 			};	
							
			 
// 			},
// 			   error: function(){
// 			  alert("errors");
// 			   }
// 		   });
	
// }

$('#printdtr').click(function(event){
	check_session();
     var divContents = $("#print_dtr").html();
            var printWindow = window.open('newWin.html','NewWindow','fullscreen=yes');
           // printWindow.document.write('<html><head><title>DIV Contents</title>');
            printWindow.document.write('</head><body >');
            printWindow.document.write(divContents);
            printWindow.document.write('</body></html>');
            printWindow.document.close();
            printWindow.window.print();
			printWindow.close();
			 
	});
/* $('#exportxls').click(function(){
    window.open('data:application/vnd.ms-excel,' + $('#print_dtr').html());
    e.preventDefault();
			
	 });	 */ 
	 
$("#rectify_attendance").click(function(event){
		$('#attendance_logs tbody').empty();	 
		$("#rectify_modal").modal('show');
		$('#append_rectifications_inputs').hide();
		$('#append_rectifications').hide();
		$("#name_of_emp").text($("#owner_name").val());
		$("#month_head").text("Month of " + $("#dtr_month option:selected").text());
			 
	});	 

$("#click_sig").click(function(event){
		//$('#attendance_logs tbody').empty();	 
		$("#select_signatory").modal('show');
		//$('#append_rectifications_inputs').hide();
		//$('#append_rectifications').hide();
		//$("#name_of_emp").text($("#owner_name").val());
		//$("#month_head").text("Month of " + $("#dtr_month option:selected").text());
			 
	});	 
	
	
$("#add_inputs").click(function(event){
	if(input_count == 4){
		alert("can add only up to 3");
	}
	else{
$('#append_rectifications_inputs').append("<label>hour : </label> <input class='input_hr' name='input_hr[]' type='number' min='1' max='24' placeholder='24hr'/>"+
						"<label> minutes: </label> <input class='input_min' name='input_min[]' value='00' type='number' min='00' max='60'/> " +
						"<label>Action: </label>"+
						"<select name='rect_io[]'>"+
						"<option value=''>select</option>"+
						"<option value='S'>In</option>"+
						"<option value='E'>Out</option>"+
						"<option value='X'>OB</option>"+
						"<option value='Y'>OT</option>"+
						 
						"<option value='A'>duty staff in</option>"+
						"<option value='F'>duty staff out</option>"+
						"<option value='OL'>On Leave</option>"+
						"<option value='DO'>Day Off</option>"+
						"</select>"+
						"</br>");	
	 
	input_count = input_count + 1;	
}	
});	 

$("#reload_inputs").click(function(event){
	input_count = 1
$('#append_rectifications_inputs').empty().append("<label>hour : </label> <input class='input_hr' name='input_hr[]' type='number' min='1' max='24' placeholder='24hr'/>"+
						"<label> minutes: </label> <input class='input_min' name='input_min[]' value='00' type='number' min='00' max='60'/> " +
						"<label>Action: </label>"+
						"<select name='rect_io[]'>"+
						"<option value=''>select</option>"+
						"<option value='S'>In</option>"+
						"<option value='E'>Out</option>"+
						"<option value='X'>OB</option>"+
						"<option value='Y'>OT</option>"+
						 
						"<option value='A'>duty staff in</option>"+
						"<option value='F'>duty staff out</option>"+
						"<option value='OL'>On Leave</option>"+
						"<option value='DO'>Day Off</option>"+
						"</select>"+
						"</br>");	
	
});

$("#add_holiday").click(function(event){
    check_session();
    
    $.ajax({
        url: 'ocd_query.php',
        type: 'POST',
        data: $("#add_new_holiday").serialize(),  
        dataType: 'json',  

        success: function(response){
            console.log("Server Response:", response); 

            if(response.status === "success"){
                //alert(response.message);
				$("#holiday_logs").notify(response.message, { className: 'success', elementPosition: 'top center', autoHideDelay: 2000 });
				manageHolidays();
                $("#add_new_holiday")[0].reset(); 
                //$("#addHolidayModal").modal('hide'); 
            } else {
                alert("Error: " + response.message); 
            }
        },
        error: function(xhr, status, error) {
            console.error("AJAX Error:", xhr.responseText);
            alert("Request failed: " + xhr.responseText);
        }
    });
});


$("#add_sig").click(function(event){
    check_session();
    
    $.ajax({
        url: 'ocd_query.php',
        type: 'POST',
        data: $("#add_new_signatory").serialize(),  
        dataType: 'json',  

        success: function(response){
            console.log("Server Response:", response); 

          
            $("#signotify").notify(response.message, { 
                className: response.status === "success" ? 'success' : 'error', 
                elementPosition: 'top center', 
                autoHideDelay: 2000 
            });

            if(response.status === "success"){
                ManageSignatories(); 
                $("#add_new_signatory")[0].reset(); 
                $("#addSignatoryModal").modal('hide'); 
            }
        },
        error: function(xhr, status, error) {
            console.error("AJAX Error:", xhr.responseText);

           
            try {
                let response = JSON.parse(xhr.responseText);
                $("#signotify").notify(response.message, { className: 'error', elementPosition: 'top center', autoHideDelay: 2000 });
            } catch (e) {
                
                $("#signotify").notify("Request failed: " + xhr.responseText, { className: 'error', elementPosition: 'top center', autoHideDelay: 2000 });
            }
        }
    });
});




$("#employeeForm").submit(function(event) {
    event.preventDefault(); 
    check_session(); 

    
    var isValid = true;
    $("#employeeForm input[required]").each(function() {
        if ($(this).val().trim() === "") {
            isValid = false;
            $(this).addClass("is-invalid"); 
        } else {
            $(this).removeClass("is-invalid");
        }
    });

    if (!isValid) {
        alert("Please fill in all required fields.");
        return; 
    }

    
    var formData = $("#employeeForm").serialize();

   
    $.ajax({
        url: 'ocd_query.php', 
        type: 'POST',
        data: formData,
        dataType: "json", 
        success: function(response) {
            if (response.status === "success") {
                alert(response.message);
                $("#employeeForm")[0].reset(); 
                $('#staticBackdrop').modal('hide'); 
            } else {
                alert(response.message);
            }
        },
        error: function(xhr, status, error) {
            alert("AJAX Error: " + error);
        }
    });
});

$("#uploadButton").click(function(event) {
        var formData = new FormData($("#uploadForm")[0]);

        $.ajax({
            url: 'ocd_query.php',
            type: 'POST',
            data: formData,
            contentType: false,  
            processData: false,
            dataType: "json",   
            success: function(response) {
                $('#Uploadmodal').modal('hide');

                
                alert("✅ Success: " + response.success + "\n❌ Failures: " + response.failures);
            },
            error: function(xhr, status, error) {
                alert("Upload failed: " + error);
            }
        });
    });


$("#save_rectify").click(function(event) {
    check_session();
	var cheat="<?php echo $_SESSION['user']; ?>";
    var get_month_rec = pad2($('#dtr_month').val());
    var get_day_rec = pad2($('#day_rec').val());
    var get_year_rec = $('#dtr_year').val();
    var emp_number = $('#owner_number').val();
	//alert (cheat);
    var formData = $("#append_rectifications_inputs :input").serialize() +
        "&mnth=" + get_month_rec + "&yr=" + get_year_rec + "&emp=" + emp_number + "&cheat=" + cheat + "&dday=" + get_day_rec;

    console.log("Sending Data:", formData); 

    $.ajax({
        url: 'ocd_query.php',
        type: 'POST',
        data: formData,
        success: function(response) {
            console.log("Server Response:", response);
            get_emp_logs_to_rec();
            populate_dtr_table();
        },
        error: function(xhr, status, error) {
            console.error("AJAX Error:", error);
            alert("update_com_list error");
        }
    });

    event.preventDefault();
});

$(document).ready(function() {
    


    function displayHolidays(holidays) {
        $('#holiday_logs tbody').empty(); 

        holidays.forEach(function(holiday) {
            var row = $('<tr></tr>');
            row.append('<td>' + holiday.name + '</td>');
            row.append('<td>' + holiday.date + '</td>');
            row.append('<td><button class="btn btn-danger delete-btn" data-id="' + holiday.id + '">Delete</button></td>');
            $('#holiday_logs tbody').append(row);
        });
    }
});

$("#toghol").click(function(){
	manageHolidays();
	$("#addholiday").modal('show');
			 	
});

$("#togsig").click(function(){
	ManageSignatories();
	$("#addsignatory").modal('show');
			 	
});

$("#togup").click(function(){
	
	$("#Uploadmodal").modal('show');
			 	
});

$("#togemp").click(function(){
	
	$("#staticBackdrop").modal('show');
			 	
});

function manageHolidays() {
    $.ajax({
        url: 'ocd_query.php',
        type: 'POST',
        data: { action: 1 },
        dataType: 'json',
        success: function(response) {
            let holder = response;
            
            
            $("#holiday_logs").empty().append(`
                <table id="hol_tbl" class="table table-hover">
                    <thead>
                        <tr>
                            <th>Holiday</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            `);

            
            holder.forEach(function(holiday) {
                $('#hol_tbl tbody').append(`
                    <tr id="${holiday.id}" style="cursor:default">
                        <td class="description">${holiday.choldesc}</td>
                        <td class="day_holiday">${holiday.dholdate}</td>
                        <td class="deletehol">
                            <button class="btn btn-danger">Remove</button>
                        </td>
                    </tr>
                `);
            });

            
            $("#hol_tbl").on("click", ".deletehol", function(event) {
                let tr = $(this).closest('tr');
                let trid = tr.attr('id');

                remove_hol(trid);
                tr.css("background-color", "#FF3700");
                tr.fadeOut(400, function() {
                    tr.remove();
                });
                return false;
            });

           
            if ($.fn.dataTable.isDataTable('#hol_tbl')) {
                $('#hol_tbl').DataTable().destroy();
            }
            $('#hol_tbl').DataTable();
        },
        error: function(xhr, status, error) {
            console.error("AJAX Error:", xhr.responseText);
            alert('An error occurred. Please try again.');
        }
    });
}

function ManageSignatories() {
    $.ajax({
        url: 'ocd_query.php',
        type: 'POST',
        data: { sig_action: 1 },
        dataType: 'json',
        success: function(response) {
            let holder = response;

            
            if ($.fn.dataTable.isDataTable('#sig_logs')) {
                $('#sig_logs').DataTable().destroy();
            }

       
            $('#sig_logs tbody').empty();
            
            holder.forEach(function(data) {
                $('#sig_logs tbody').append(`
                    <tr id="${data.id}" style="cursor:default">
                        <td class="description">${data.dtr_sign}</td>
                        <td class="designation">${data.designation}</td>
                        <td class="deletesig">
                            <button class="btn btn-danger">Remove</button>
                        </td>
                    </tr>
                `);
            });

            
            $('#sig_logs').DataTable();

           
            $("#sig_logs").off("click", ".deletesig").on("click", ".deletesig", function(event) {
                let tr = $(this).closest('tr');
                let trid = tr.attr('id');

                remove_sig(trid);
                tr.css("background-color", "#FF3700");
                tr.fadeOut(400, function() {
                    tr.remove();
                    ManageSignatories(); 
                });
                return false;
            });

        },
        error: function(xhr, status, error) {
            console.error("AJAX Error:", xhr.responseText);
            alert('An error occurred. Please try again.');
        }
    });
}


 $("#day_rec").change(function(event){
	 get_emp_logs_to_rec();
}); 

function get_emp_logs_to_rec(){
	
	$('#append_rectifications_inputs').show();
	$('#append_rectifications').show();
	 var holder = new Array();
		$.ajax({
		   url:'ocd_query.php',
		   type: 'POST',
		   data: {rect_pass_year: $("#dtr_year").val(), rect_pass_month: $("#dtr_month").val(),rect_pass_day: $("#day_rec").val(),rect_pass_emp_number: $("#owner_number").val(),pass_dtr_half: $("#dtr_half").val() },
		   dataType: "json",
		   success: function(data){
			
			holder = data;	   
			$('#attendance_logs tbody').empty();   
		   for (i=0;i<holder.length;i++){
			   var out_arrival;
			   if(holder[i]['cin_out']=="S" || holder[i]['cin_out']=="0"){
				   out_arrival ="in";
			   }
			   else if (holder[i]['cin_out']=="E" || holder[i]['cin_out']=="1"){
				   out_arrival ="out";
			   }
			   else if (holder[i]['cin_out']=="X"){
				   out_arrival ="OB";
			   }
			   else if (holder[i]['cin_out']=="Y"){
				   out_arrival ="OT";
			   }
			   else if (holder[i]['cin_out']=="Z"){
				   out_arrival ="duty staff";
			   }
			   else if (holder[i]['cin_out']=="A" || holder[i]['cin_out']=="4"){
				   out_arrival ="duty staff in";
			   }
			   else if (holder[i]['cin_out']=="F" || holder[i]['cin_out']=="5"){
				   out_arrival ="duty staff out";
			   }
			   else if (holder[i]['cin_out']=="DO"){
				   out_arrival ="Day Off";
			   }
			   else if (holder[i]['cin_out']=="OL"){
				   out_arrival ="On Leave";
			   }
			   
			   
		   $('#attendance_logs tbody').append("<tr id='"+holder[i]['id']+"' style='cursor:default'>"+
				"<td  class=''>"+holder[i]['OrderTime1']+":"+pad2(holder[i]['OrderTime3'])+":"+pad2(holder[i]['sec_time'])+"</td>"+
				"<td  class=''>"+out_arrival+"</td>"+ 
				"<td  ><label class='deleteLink btn btn-danger'>remove</label></td>"+
				"</tr>");
			};	
							
			
			$("#attendance_logs tbody tr .deleteLink").on("click",function(event) {
						 
						var tr = $(this).closest('tr');
						var trid = $(this).closest('tr').attr('id');
						 
						remove_owner(trid);
						tr.css("background-color","#FF3700");
						tr.fadeOut(400, function(){
							tr.remove();
						});
						return false;
						;
					});
			},
			   error: function(){
			  alert("error");
			   }
		   });
		   
}

function remove_hol(receiver) {
    check_session();
    

    $.ajax({
        url: 'ocd_query.php',
        type: 'POST',
        data: { del_hol: receiver },
        dataType: "json",  
        success: function(response) {
            if (response.status === "success") {
               
                $("#holiday_logs").notify(response.message, { className: 'success', elementPosition: 'top center', autoHideDelay: 2000 });
               
                manageHolidays();
            } else {
                alert("Error: " + response.message);
            }
        },
        error: function(xhr, status, error) {
            console.error("AJAX Error: ", xhr.responseText);
            alert("An error occurred: " + xhr.responseText);
        }
    });
}

function remove_sig(receiver) {
    check_session();
    //alert(receiver);

    $.ajax({
        url: 'ocd_query.php',
        type: 'POST',
        data: { del_sig: receiver },
        dataType: "json",  
        success: function(response) {
            if (response.status === "success") {
                //alert(response.message);
                $("#sig_logs").notify(response.message, { className: 'success', elementPosition: 'top center', autoHideDelay: 2000 });
                //$.notify(response.message, { className: 'success', globalPosition: 'right middle', autoHideDelay: 2000 });
                manageHolidays();
            } else {
                alert("Error: " + response.message);
            }
        },
        error: function(xhr, status, error) {
            console.error("AJAX Error: ", xhr.responseText);
            alert("An error occurred: " + xhr.responseText);
        }
    });
}

function remove_owner(receiver) {
    check_session(); 

    $.ajax({
        url: 'ocd_query.php',
        type: 'POST',
        data: { del_id: receiver },
        dataType: "json",  
        success: function(response) {
            console.log("Server Response:", response); 

            if (response.status === "success") {
                console.log("Success:", response.message);

                
                $("#attendance_logs").notify(response.message, { className: 'success', elementPosition: 'top center', autoHideDelay: 2000 });
               

              
                populate_dtr_table();
            } else {
              
                console.error("Error:", response.message);
                alert("Deletion failed: " + response.message);
            }
        },
        error: function(xhr, status, error) {
            console.error("AJAX Error:", xhr.responseText);
            alert("An error occurred: " + xhr.responseText);
        }
    });
}



function check_session(){
	
	 $.ajax({
			url:'sessions.php',
			type: 'POST',
			data: {check_ses: 1},
			 
			success: function(data){
				   if(data==0){
					   //alert('Session Expired, please login again');
					   window.location.href='login';
				   }
					},
						  
					error: function(){
					alert("error");
					}
			});
	 
}
function tConvert (time) {
 
  time = time.toString ().match (/^([01]\d|2[0-3])(:)([0-5]\d)(:[0-5]\d)?$/) || [time];

  if (time.length > 1) { // If time format correct
    time = time.slice (1);  // Remove full string match value
    time[5] = +time[0] < 12 ? 'am' : 'pm'; // Set AM/PM
    time[0] = +time[0] % 12 || 12; // Adjust hours
  }
  return time.join (''); // return adjusted time or original string
}
</script>