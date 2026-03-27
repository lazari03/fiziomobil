<!--[if lt IE 7]>      <html class="no-js lt-ie9 lt-ie8 lt-ie7"> <![endif]-->
<!--[if IE 7]>         <html class="no-js lt-ie9 lt-ie8"> <![endif]-->
<!--[if IE 8]>         <html class="no-js lt-ie9"> <![endif]-->
<!--[if gt IE 8]><!--> <html class="no-js"> <!--<![endif]-->
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
        <title>Hyrje | Fizio-Mobil</title>
        <meta name="description" content="">
        <meta name="viewport" content="width=device-width">

        <link rel="stylesheet" href="css/bootstrap.min.css">
        <link rel="stylesheet" href="css/bootstrap-responsive.min.css">
        <link rel="stylesheet" href="css/font-awesome.min.css">
        <link rel="stylesheet" href="css/main.css">
        <link rel="stylesheet" href="css/sl-slide.css">

        <script src="js/vendor/modernizr-2.6.2-respond-1.1.0.min.js"></script>

        <!-- Le fav and touch icons -->
        <link rel="shortcut icon" href="images/ico/f1.png">
        <link rel="apple-touch-icon-precomposed" sizes="144x144" href="images/ico/apple-touch-icon-144-precomposed.png">
        <link rel="apple-touch-icon-precomposed" sizes="114x114" href="images/ico/apple-touch-icon-114-precomposed.png">
        <link rel="apple-touch-icon-precomposed" sizes="72x72" href="images/ico/apple-touch-icon-72-precomposed.png">
        <link rel="apple-touch-icon-precomposed" href="images/ico/apple-touch-icon-57-precomposed.png">
    </head>

    <body>

        <!--Header-->
        <header class="navbar navbar-fixed-top">
            <div class="navbar-inner">
                <div class="container">
                    <a class="btn btn-navbar" data-toggle="collapse" data-target=".nav-collapse">
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </a>
                    <a id="logo" class="pull-left" href="index.php"></a>
                    <div class="nav-collapse collapse pull-right">
                        <ul class="nav">
							<li><a>Hyrje</a></li>
                            <li><a>Misioni</a></li>
							<li><a>Ushtrime</a></li>
                            <li><a>Fjalor</a></li>
							<li><a>Kontakt</a></li>
							<li class="login">
                                <a href="logout.php"><i class="icon-lock icon-medium"></i></a>
                            </li>
                        </ul>        
                    </div>
                </div>
            </div>
        </header>

<body>
<br>
<br>

<div class="table-scrol">
    <h1 align="center">Të gjithë pacientët</h1>
	<br>	
	<div style="text-align: right">
			<a href="registration.php"><button class="btn btn-success">Shto Persona te ri</button></a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
		</div>
	<br>	

<div class="table-responsive">


    <table class="table table-bordered table-hover table-striped" >
        <thead>

        <tr>

            <th>Titulli</th>
            <th>Emri</th>
            <th>Mbiemri</th>
            <th>Gjinia</th>
			<th>E-Mail</th>
			<th>Organizata</th>
            <th>Adresa</th>
			<th>Numër Telefoni</th>
			<th>Diagnoza</th>
			<th>Ndrysho</th>
			<th>Fshij</th>
        </tr>
        </thead>

        <?php
        include("db_conection.php");
        $view_users_query="select * from users";
        $run=mysqli_query($dbcon,$view_users_query);

        while($row=mysqli_fetch_array($run))
        {
            $id=$row[0];
			$title=$row[1];
            $name=$row[2];
            $lastname=$row[3];
            $gender=$row[4];
			$mail=$row[5];
			$organisation=$row[6];
			$adress=$row[7];
			$number=$row[8];
			$diagnose=$row[9];
			
        ?>

		<tbody>
        <tr>

            <td><?php echo $title;  ?></td>
            <td><?php echo $name;  ?></td>
            <td><?php echo $lastname;  ?></td>
            <td><?php echo $gender;  ?></td>
			<td><?php echo $mail;  ?></td>
			<td><?php echo $organisation;  ?></td>
			<td><?php echo $adress;  ?></td>
			<td><?php echo $number;  ?></td>
			<td><?php echo $diagnose;  ?></td>
			<td><a href="edit.php?del=<?php echo $id ?>"><button class="btn btn-info">Ndrysho</button></a></td> 
            <td><a href="delete.php?del=<?php echo $id ?>"><button class="btn btn-danger">Fshij</button></a></td> 
        </tr>
		</tbody>

        <?php } ?>

    </table>
        </div>
		
	</div>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>




</body>
<footer id="footer">
            <div class="container">
                <div class="row-fluid">
                    <div class="span5 cp">
                        2016	&copy;	Copyright Fizio-Mobil	All Rights Reserved.
                    </div>
                    <!--/Copyright-->

   
                    <div align="right">
                        <a id="gototop" class="gototop pull-right" href="#"><i class="icon-angle-up"></i></a>
                    </div>
                    <!--/Goto Top-->
                </div>
            </div>
        </footer>
</html>
