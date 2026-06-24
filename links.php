	<?php
include("includes/dashboard_header.php");
session_start();
?>


<div class="inner-block">
    <div class="blank">
    	<h2>Test report:</h2>
    	<div class="blankpage-main">


        <?php

    $sql="SELECT * FROM test_link WHERE user_id='".$_SESSION['uid']."' AND (test_code!='CP1' OR test_code!='CD' OR test_code!='CO' OR test_code!='AP' OR test_code!='IP' OR test_code!='IN' OR test_code!='EGO' OR test_code!='LP' OR test_code!='INJ' OR test_code!='DR') ORDER BY id DESC ";
    $query=mysqli_query($con,$sql);
    while($rs=mysqli_fetch_array($query)) { 


$curl = curl_init();
curl_setopt_array($curl, array(
 CURLOPT_URL => "http://api.onlinepsychometrictest.com/report_data",
 CURLOPT_RETURNTRANSFER => true,
 CURLOPT_ENCODING => "",
 CURLOPT_MAXREDIRS => 10,
 CURLOPT_TIMEOUT => 30,
 CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
 CURLOPT_CUSTOMREQUEST => "POST",
 CURLOPT_POSTFIELDS =>
"secretCode=107b4d42ab435980e40d22bdd1e175a1&inviteCode=".$rs[invite_code]."&reportID=11",
 CURLOPT_HTTPHEADER => array(
 "cache-control: no-cache",
 "content-type: application/x-www-form-urlencoded",
 "postman-token: 6685a8ee-c678-4609-c478-4ed40d25d996"
 ),
));
$response = curl_exec($curl);
$err = curl_error($curl);
curl_close($curl);

$report_data = json_decode($response,true);

if($report_data['message']=="OK") { 
?>

<p>Report ID: <?=$report_data['reportData']['report_id'];?></p>
<p>Full Name: <?=$report_data['reportData']['candidate'];?></p></p>
<p>Completion Date: <?=$report_data['reportData']['completion_date'];?></p>
<p><?=$report_data['reportData']['name'];?></p>

<?php

if($report_data!="") { 
echo "<pre>";
print_r($report_data);
echo "</pre>";

/*for($i=0;$i<count($api_data['message']);$i++){

  }*/
} 
} else {

  echo "<pre>";
print_r($report_data);
echo "</pre>";


echo "<p>".$report_data['message']."</p>"; 
echo "<p>Link : ".$report_data['testLink']."</p>";  
}

}

?>














    		<!--<form method="post" id="linkform">
                                
                                <table class="table table-hover">
                                    <tr>
                                      <td>Enter Test Link</td>
                                      <td><input type="text" class="input-box" name="link" id="link" required=""></td>                                   
                                                                                                             
                                </tr>
                                <tr>
                                      <td>Select Email: <input type="checkbox" id="ckbCheckAll" />Select all</td><td>
                                      	
                                      <?php
                                      $sql="SELECT * FROM users WHERE email!='' ";
                                      $query=mysqli_query($con,$sql);
                                      while($rs=mysqli_fetch_array($query)) { 
                                      ?>
                                      
        <input type="checkbox" class="checkBoxClass" name="email[]" id="email" value="<?=$rs['email'];?>" /> <?=$rs['email'];?>
        <br />
                                      
                                      <?php } ?> </td>                                   
                                                                                                             
                                </tr>
                                <tr>
                                      <td></td>
                                      <td><input type="submit" name="send_links" id="send_links" class="hvr-bounce-to-top" value="Send"><div id="result" ></div></td>

                                                                                                             
                                </tr>
                              
                      </table>
                      
                  </form>-->
    	</div>
    </div>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script type="text/javascript">

	$(document).ready(function () {
    $("#ckbCheckAll").click(function () {
        $(".checkBoxClass").prop('checked', $(this).prop('checked'));
    });
});
	
$(document).ready(function() {
    $('#linkform').submit(function(e) {
        e.preventDefault();


        $.ajax({
            type: "POST",
            url: 'mail.php',
            data: $(this).serialize(),
            beforeSend: function(){
    // Show image container
     $('#result').html('<img src="images/loading.gif" width="50">');
   },
            success: function(response)
            {
            	//alert(response);
            	 $( "#result" ).html ( "<br><p style='color:green'>Email Sent Successfully!</p>" ); 
                /*var jsonData = JSON.parse(response);
 
                // user is logged in successfully in the back-end
                // let's redirect
                if (jsonData.success == "1")
                {
                    location.href = 'my_profile.php';
                }
                else
                {
                    alert('Invalid Credentials!');
                }*/
           }
       });

});
});	
</script>
<?php
include("includes/dashboard_footer.php");
?>
                   