<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html>
<head>
<meta http-equiv="content-type" content="text/html; charset=utf-8" />
<title>backend</title>
<link rel="stylesheet" type="text/css" href="css/style.css" media="screen" />

<link rel="stylesheet" type="text/css" href="css/datepickr.css" />

<script type="text/javascript" src="js/jquery-1.7.2.min.js"></script>
		
<script type="text/javascript">

$(document).ready(function() {
	//-----------	
	
		$("#btnSave").click(function (e) {
			window.open('data:application/vnd.ms-excel,' + encodeURIComponent($('#tabla_datos').html()));
    e.preventDefault();
			
			});		


});
</script>

</head>
<body>
<br><br><br><br><br><br><br><br>
<div id="tabla_datos">
<table>
    <tr>
        <th>Columna 1</th>
        <th>Columna 2</th>
        <th>Columna 3</th>
    </tr>
	<tr>
        <td rowspan="2">Dato2</td>
		<td>Dato2</td>
		<td>Dato2</td>
   </tr>
    <tr>
        <td>Dato2</td>
		<td>Dato2</td>
   </tr>
</table>
</div>
<input type="button" id="btnSave" value=" Export Table data into Excel " />
</body>
</html>
