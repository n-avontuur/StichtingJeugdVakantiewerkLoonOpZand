<?php
include("global.inc.php");
$errors=0;
$error="The following errors occured while processing your form input.<ul>";
pt_register('POST','Voornaam');
pt_register('POST','Achternaam');
pt_register('POST','Email');
pt_register('POST','Telefoonnummer');
pt_register('POST','Aantalkinderen');
pt_register('POST','Groupkinderen');
if($Voornaam=="" || $Achternaam=="" || $Email=="" || $Aantalkinderen=="" || $Groupkinderen=="" ){
$errors=1;
$error.="<li>You did not enter one or more of the required fields. Please go back and try again.";
}
if(!eregi("^[a-z0-9]+([_\\.-][a-z0-9]+)*" ."@"."([a-z0-9]+([\.-][a-z0-9]+)*)+"."\\.[a-z]{2,}"."$",$Email)){
$error.="<li>Invalid email address entered";
$errors=1;
}
if($errors==1) echo $error;
else{
$where_form_is="http".($HTTP_SERVER_VARS["HTTPS"]=="on"?"s":"")."://".$SERVER_NAME.strrev(strstr(strrev($PHP_SELF),"/"));
$message="Voornaam: ".$Voornaam."
Achternaam: ".$Achternaam."
Email: ".$Email."
Telefoonnummer: ".$Telefoonnummer."
Aantal kinderen: ".$Aantalkinderen."
Group kinderen: ".$Groupkinderen."
";
$message = stripslashes($message);
mail("daan.coolen@hotmail.com","Form Submitted at your website",$message,"From: phpFormGenerator");
$link = mysql_connect("localhost","p50247_admin","JVW");
mysql_select_db("p50247_JVW",$link);
$query="insert into TESTJVW (Voornaam,Achternaam,Email,Telefoonnummer,Aantal_kinderen,Group_kinderen) values ('".$Voornaam."','".$Achternaam."','".$Email."','".$Telefoonnummer."','".$Aantalkinderen."','".$Groupkinderen."')";
mysql_query($query);
$make=fopen("admin/data.dat","a");
$to_put="";
$to_put .= $Voornaam."|".$Achternaam."|".$Email."|".$Telefoonnummer."|".$Aantalkinderen."|".$Groupkinderen."
";
fwrite($make,$to_put);
?>


<!-- This is the content of the Thank you page, be careful while changing it -->

<h2>Thank you!</h2>

<table width=50%>
<tr><td>Voornaam: </td><td> <?php echo $Voornaam; ?> </td></tr>
<tr><td>Achternaam: </td><td> <?php echo $Achternaam; ?> </td></tr>
<tr><td>Email: </td><td> <?php echo $Email; ?> </td></tr>
<tr><td>Telefoonnummer: </td><td> <?php echo $Telefoonnummer; ?> </td></tr>
<tr><td>Aantal kinderen: </td><td> <?php echo $Aantalkinderen; ?> </td></tr>
<tr><td>Group kinderen: </td><td> <?php echo $Groupkinderen; ?> </td></tr>
</table>
<!-- Do not change anything below this line -->

<?php 
}
?>