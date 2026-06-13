<?php  
session_start();

if (isset($_SESSION['user_id']) &&
    isset($_SESSION['user_email'])) {

	include "../db_conn.php";

	if (isset($_POST['user_name']) &&
        isset($_POST['user_id'])) {

		$name = $_POST['user_name'];
		$id = $_POST['user_id'];

		if (empty($name)) {
			$em = "The username is required";
			header("Location: ../admin-edit-user.php?error=$em&id=$id");
            exit;
		}else {

			$sql  = "UPDATE users 
			         SET full_name=?
			         WHERE id=?";
			$stmt = $conn->prepare($sql);
			$res  = $stmt->execute([$name, $id]);

		     if ($res) {

		     	$sm = "Successfully updated!";
				header("Location: ../admin-edit-user.php?success=$sm&id=$id");
	            exit;
		     }else{

		     	$em = "Unknown Error Occurred!";
				header("Location: ../admin-edit-user.php?error=$em&id=$id");
	            exit;
		     }
		}
	}else {
      header("Location: ../admin.php");
      exit;
	}

}else{
  header("Location: ../login.php");
  exit;
}