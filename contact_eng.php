<!DOCTYPE html>
<!--[if lt IE 7]>      <html class="no-js lt-ie9 lt-ie8 lt-ie7"> <![endif]-->
<!--[if IE 7]>         <html class="no-js lt-ie9 lt-ie8"> <![endif]-->
<!--[if IE 8]>         <html class="no-js lt-ie9"> <![endif]-->
<!--[if gt IE 8]><!--> <html class="no-js"> <!--<![endif]-->
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <title>Contact | Fizio-Mobil</title>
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
                    <a id="logo" class="pull-left" href="index_eng.php"></a>
                    <div class="nav-collapse collapse pull-right">
                        <ul class="nav">
                            <li><a href="index_eng.php">Home</a></li>
							<li><a href="mission_eng.php">Mission</a></li>
                            <li><a href="exercises_eng.php">Exercises</a></li>
                            <li><a href="glossary_eng.php">Glossary</a></li>
                            <li><a href="contact_eng.php">Contact</a></li>				
							<li><a href="contact.php">Albanian</a></li>
							<li><img id="usa" src="images/al.png" /></li>
                        </ul>        
                    </div><!--/.nav-collapse -->
                </div>
            </div>
        </header>
    <!-- /header -->

    <section class="no-margin">
	<script src='https://maps.googleapis.com/maps/api/js?v=3.exp&key=AIzaSyBbIjNKc1AXqtCnc4Dup3HUf94vKA_qoEM'></script><div style='overflow:hidden;height:200px;width:1350px;'><div id='gmap_canvas' style='height:200px;width:1350px;'></div><style>#gmap_canvas img{max-width:none!important;background:none!important}</style></div> <a href='https://embed-map.org/'>embed google map</a> <script type='text/javascript' src='https://embedmaps.com/google-maps-authorization/script.js?id=af201139d197626bddbb875c7d52c1ab72670f15'></script><script type='text/javascript'>function init_map(){var myOptions = {zoom:14,center:new google.maps.LatLng(42.0692985,19.5032559),mapTypeId: google.maps.MapTypeId.ROADMAP};map = new google.maps.Map(document.getElementById('gmap_canvas'), myOptions);marker = new google.maps.Marker({map: map,position: new google.maps.LatLng(42.0692985,19.5032559)});infowindow = new google.maps.InfoWindow({content:'<strong></strong><br><br> Shkoder<br>'});google.maps.event.addListener(marker, 'click', function(){infowindow.open(map,marker);});infowindow.open(map,marker);}google.maps.event.addDomListener(window, 'load', init_map);</script>
    </section>

    <section id="contact-page" class="container">
        <div class="row-fluid">

            <div class="span8">
                <center><h4>Contacts us</h4></center>
                <div class="status alert alert-success" style="display: none"></div>

                <center><form name="contactform" method="post" action="send_form_emailen.php">
					<table width="450px">
						<tr>
						<td valign="top">
							<label for="first_name">Name</label>
						</td>
						<td valign="top">
							  <input  type="text" name="first_name" maxlength="50" size="30">
							 </td>
							</tr>
							<tr>
							 <td valign="top"">
							  <label for="last_name">Lastname</label>
							 </td>
							 <td valign="top">
							  <input  type="text" name="last_name" maxlength="50" size="30">
							 </td>
							</tr>
							<tr>
							 <td valign="top">
							  <label for="email">E-Mail Adress</label>
							 </td>
							 <td valign="top">
							  <input  type="text" name="email" maxlength="80" size="30">
							 </td>
							</tr>
							<tr>
							 <td valign="top">
							  <label for="telephone">Telephone Number</label>
							 </td>
							 <td valign="top">
							  <input  type="text" name="telephone" maxlength="30" size="30">
							 </td>
							</tr>
							<tr>
							 <td valign="top">
							  <label for="comments">Message</label>
							 </td>
							 <td valign="top">
							  <textarea  name="comments" maxlength="1000" cols="25" rows="6"></textarea>
							 </td>
							</tr>
							<tr>
							 <td colspan="2" style="text-align:center">
							  <input type="submit" class="btn btn-primary" 	value="Send">   
							 </td>
							</tr>
					</table>
				</form> </center>
									</div>


        <div class="span3">
            <h4>Contact</h4>
            <p>
                <i class="icon-map-marker pull-left"></i> Shkodër, Albania
            </p>
            <p>
                <i class="icon-envelope"></i>&nbspesmeraldascheffknecht@gmail.com
            </p>
            <p>
                <i class="icon-globe"></i>&nbsphttps://www.fiziomobil.al
            </p>
			<p>Bank account for Donations: 0600580756001</p>
        </div>

    </div>

</section>

<!--Footer-->
<footer id="footer">
    <div class="container">
        <div class="row-fluid">
            <div class="span5 cp">
			2016	&copy;	Copyright Fizo-Mobil	All Rights Reserved.
            </div>
            <!--/Copyright-->

            <div align="center">
                <a id="gototop" class="gototop pull-right" href="#"><i class="icon-angle-up"></i></a>
            </div>
            <!--/Goto Top-->
        </div>
    </div>
</footer>
<!--/Footer-->



<script src="js/vendor/jquery-1.9.1.min.js"></script>
<script src="js/vendor/bootstrap.min.js"></script>
<script src="js/main.js"></script>   

</body>
</html>
