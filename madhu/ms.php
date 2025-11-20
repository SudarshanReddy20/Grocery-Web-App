<?php

        $dname = $_POST['dname'];
        $dcode= $_POST['dcode'];
        $dloc = $_POST['dloc'];
    // creating a connection
    $con = new mysqli('localhost', 'root', '', 'vsm');

    // to ensure that the connection is made
    if ($con->connect_error)
    {
        die("Connection failed!" .$con->connect_error );
    }
	else
	{

   
  
	$sql = $con->prepare("insert into department(dname,dcode`,dloc)  values(?,?,?)");
  
    // send query to the database to add values and confirm if successful
    $sql->bind_param("sis",$dname,$dcode,$dloc);
    $sql->execute();
	echo "Registered Successfully...";
    $sql->close();
    $con->close();
	}
?>