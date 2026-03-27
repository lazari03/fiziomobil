<?php

session_start();

?>
<html>  
<head lang="en">  
    <meta charset="UTF-8">  
    <link type="text/css" rel="stylesheet" href="bootstrap-3.2.0-dist\css\bootstrap.css">  
    <title>Ndrysho</title>  
</head>  
<style>  
    
  
</style>  
<body>  
  
<div class="container"><!-- container class is used to centered  the body of the browser with some decent width-->  
    <div class="row"><!-- row class is used for grid system in Bootstrap-->  
        <div class="col-md-4 col-md-offset-4"><!--col-md-4 is used to create the no of colums in the grid also use for medimum and large devices-->  
            <div class="login-panel panel panel-success">  
                <div class="panel-heading">  
                    <h3 class="panel-title">Ndrysho Informacionet</h3>  
                </div>  
                <div class="panel-body">  
                    <form role="form" method="post" action="edit.php">  
                        <fieldset> 

						 <?php

				if(isset($_GET["del"])) {
                    require 'db_conection.php'; 
				
                    
					$id=$_GET['del'];
                    $query = "SELECT id, title, name, lastname, gender, mail, organisation, adress, number, diagnose FROM users where id = $id";
					

                    $stmt = $dbcon->prepare($query);
                    $stmt->execute();
					$result = $stmt->get_result();
					$row = $result->fetch_assoc();
					//$result->fetch();
                    
						?>
                            <div class="form-group">  
                                <input class="form-control" name="title" placeholder="Titulli" value="<?php echo $row['title']; ?>"  type="text" autofocus>  
                            </div>  
  
                            
                            <div class="form-group">  
                                <input class="form-control" name="name" placeholder="Emer" value="<?php echo $row['name']; ?>"  type="text">  
                            </div>  
							
							<div class="form-group">  
                                <input class="form-control" name="lastname" placeholder="Mbiemer" value="<?php echo $row['lastname']; ?>"  type="text">  
                            </div> 
							
							<form>
									<label class="checkbox-inline">
										<input type="checkbox" name="gend" value="Mashkull">Mashkull
									</label>
									<label class="checkbox-inline">
										<input type="checkbox" name="gend" value="Femer">Femer
									</label>
							</form>
							<br>
							<br>							
							
							
							
							  <div class="form-group">  
                                <input class="form-control" placeholder="E-Mail" value="<?php echo $row['mail']; ?>" name="mail" type="email">  
                            </div>  
							
							<div class="form-group">  
                                <input class="form-control" placeholder="Organizata" value="<?php echo $row['organisation']; ?>" name="organisation" type="text">  
                            </div>
							
							  <div class="form-group">  
                                <input class="form-control" placeholder="Adresa" value="<?php echo $row['adress']; ?>" name="adress" type="text">  
                            </div>  
							
							  <div class="form-group">  
                                <input class="form-control" placeholder="Numer" value="<?php echo $row['number']; ?>" name="numb" type="text">  
                            </div>  
							
							 <div class="form-group">  
                                <input class="form-control" placeholder="Diagnoza" value="<?php echo $row['diagnose']; ?>" name="diagnose" type="text">  
                            </div>
							
  
                            <input class="btn btn-lg btn-success btn-block" type="submit" value="Ndrysho" name="update" >  
							<input type="hidden" name="UserId" value="<?php echo $row['id'];?>" /> 
  
                        </fieldset>  
                    </form>  
                    <center><button onClick="location.href='view_users.php'" type="button" class="btn btn-default"> ↩ Kthehu mbrapa</button><br></b><a href="view_users.php"></a></center><!--for centered text-->  
                </div>  
            </div>  
        </div>  
    </div>  
</div>  
  
</body>  
  
</html>  
  <?php
  
				}

					if(isset($_POST["update"])) {
                    require 'db_conection.php';
                    
					$id=$_POST['UserId'];
					$title = $_POST['title'];
					$name = $_POST['name'];
					$lastname = $_POST['lastname'];
					$gender = $_POST['gend'];
					$mail = $_POST['mail'];
					$organisation = $_POST['organisation'];
					$adress = $_POST['adress'];
					$phone = $_POST['numb'];
					$diagnose = $_POST['diagnose'];
					

                    $query = "Update users Set title= '$title', name= '$name', lastname = '$lastname', 
					 gender = '$gender', mail = '$mail', organisation='$organisation',
					adress = '$adress', number = '$phone', diagnose='$diagnose' 
					where  id = $id";
					
					
					
					
                    $stmt = $dbcon->prepare($query);
                    $stmt ->execute();
                    //$result = $stmt->fetchAll(PDO::FETCH_ASSOC);
				if($stmt)
					echo "<script>window.location = 'view_users.php';</script>";
			
				else
					echo "Die Kategorie wurde nicht ge&auml;ndert!<br />" . $stmt;
				
					
			
					}


                    ?>

  
  
