 <?php
 function convertToUnicodeNumber($input) {
    
    $standard_numsets =  array("०","१","२","३","४","५","६","७","८","९");
    $devanagari_numsets = array("0","1","2","3","4","5","6","7","8","9");
    
    return str_replace($standard_numsets, $devanagari_numsets, $input);
  }
  
   if(isset($_POST["recordToView"]) && strlen($_POST["recordToView"])>0)
{
	$recordToView = $_POST["recordToView"];
	
  $value =  convertToUnicodeNumber($recordToView); // Displays १२३४
  	echo $value;
}

?>

  