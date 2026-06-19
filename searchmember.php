<?php
 require('config.php');
  
                                                        $result=mysql_query("SET NAMES utf8");
							$sqlSelect = "SELECT * from members WHERE userType = 0";
							$result = mysql_query($sqlSelect);
							
							while($rowCat = mysql_fetch_array($result)){
							echo '<tr id="'.$rowCat["userId"].'">
							<td>'.$rowCat["userId"].'</td>
							<td>'.$rowCat["userName"].'</td>
							<td>'.$rowCat["userMobile"].'</td>
							<td>'.$rowCat["address"].'</td>
							<td>'.$rowCat["doj"].'</td>
							<td>'.$rowCat["dob"].'</td>
							
							<th><a href="#" id="edit-'.$rowCat["userId"].'" class="btn btn-edit" ><i class="icon-edit"></i></a></th>
							</tr>';
							}

	?>