<html>  
<head lang="en">  
    <meta charset="UTF-8">  
    <link type="text/css" rel="stylesheet" href="bootstrap-3.2.0-dist\css\bootstrap.css">  
    <title>Registration</title>  
</head>  
<style>  
    .login-panel {  
        margin-top: 150px;  
  
</style>  
<body>  
  
<div class="container"><!-- container class is used to centered  the body of the browser with some decent width-->  
    <div class="row"><!-- row class is used for grid system in Bootstrap-->  
        <div class="col-md-4 col-md-offset-4"><!--col-md-4 is used to create the no of colums in the grid also use for medimum and large devices-->  
            <div class="login-panel panel panel-success">  
                <div class="panel-heading">  
                    <h3 class="panel-title">Regjistro</h3>  
                </div>  
                <div class="panel-body">  
                    <form role="form" method="post" action="registration.php">  
                        <fieldset> 
						
							<div class="form-group">  
                                <input class="form-control" placeholder="Titulli" name="title" type="text" autofocus>  
                            </div>  
						
                            <div class="form-group">  
                                <input class="form-control" placeholder="Emer" name="name" type="text" >  
                            </div>  
  
                            
                            <div class="form-group">  
                                <input class="form-control" placeholder="Mbiemer" name="lastname" type="text">  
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
                                <input class="form-control" placeholder="E-Mail" name="mail" type="email">  
                            </div>  
							
							<div class="form-group">  
                                <input class="form-control" placeholder="Organizata" name="organisation" type="text" >  
                            </div>  
							
							  <div class="form-group">  
                                <input class="form-control" placeholder="Adresa" name="adress" type="text">  
                            </div>  
							
							  <div class="form-group">  
                                <input class="form-control" placeholder="Numer Telefoni" name="numb" type="text">  
                            </div>  
							
							<div class="form-group">  
                                <input class="form-control" placeholder="Diagnoza" name="diagnose" type="text" >  
                            </div>  
  
  
                            <input class="btn btn-lg btn-success btn-block" type="submit" value="Shto" name="register" >  
  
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
  
include("db_conection.php");//make connection here  
if(isset($_POST['register']))  
{  
	$user_title=$_POST['title'];
    $user_name=$_POST['name'];//here getting result from the post array after submitting the form.  
    $user_lastname=$_POST['lastname'];
	$user_gend=$_POST['gend'];
	$user_mail=$_POST['mail'];
	$user_organisation=$_POST['organisation'];
	$user_address=$_POST['adress'];
	$user_numb=$_POST['numb'];
	$user_diagnose=$_POST['diagnose'];

  
  



//insert the user into the database.  
    $insert_user="insert into users (id,title,name,lastname,gender,mail,organisation,adress,number,diagnose) VALUE (null,'$user_title','$user_name','$user_lastname','$user_gend','$user_mail','$user_organisation','$user_address','$user_numb','$user_diagnose')";  
    if(mysqli_query($dbcon,$insert_user))  
    {  
        echo"<script>window.open('view_users.php','_self')</script>";  
    }  
  
  
  
}  
  
?>  