<?php
//Include database configuration file
 include("./include/conn.php"); 


if(  isset($_POST["program"]) && !empty($_POST["program"])){
     $s="SELECT course FROM tblcourse where programcode='".$_POST["program"]."' ";
    $rs = $conn->query($s);
     
    //Count total number of rows
    $rowCount = $rs->num_rows;
    
    if($rowCount > 0){
   echo '<option value="">Select  Course</option>';
   while($row = $rs->fetch_assoc()){ 
   echo '<option value="'.$row['course'].'">'.$row['course'].'</option>';
        }
    }else{
       echo '<option value="">Course not available</option>';
    }
	
	$query = $conn->query("SELECT * FROM tblprograms where programcode='".$_POST["program"]."' ");
	if($row = $query->fetch_assoc()){
		echo "#".$row['program'];
	}
}

$conn->close();
?>