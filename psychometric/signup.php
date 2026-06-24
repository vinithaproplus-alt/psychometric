<?php
session_start();
include("includes/header.php");
include("includes/db.php");
?>


<!--inner block start here-->
<div class="signup-page-main">

<?php
if($_SESSION['uid']!="") {
	$user_details_sql="SELECT * FROM registration WHERE id='".$_SESSION['uid']."' ";
    $user_details_query=mysqli_query($con,$user_details_sql);
    $user_details_rs=mysqli_fetch_array($user_details_query);
}
 ?>

<div class="login-page">
    <div class=" old ">
      <div class="row justify-content-center">
        <div class="col-12 parent" >
             <img src="https://prospertheories.com/onlinetest/css/images/3.png" width="100%">


           </div>

<form id="msform" method="post" action="insert.php">
<br>
    <!-- fieldsets -->


    <fieldset>
      <div class="container next restrict restrict3" >


                         <?php
if($_GET[msg]=="exist") { ?>
  <h3 class="error-msg text-danger">Email already Exist</h3>
<?php } ?>


               <?php
if($_GET[msg]=="success") { ?>
  <h3 class="error-msg text-success">Profile updated successfully!</h3>
<?php } ?>



             <div class="text2">
            <p>Ready to give students the best of career guidance?</p>
          </div>

          <div class="text3">
            <p>Leave your details below and we will get in touch shortly.</p>
          </div>



         <br/>


  </div>

        <div class="container" style=" background: #FCFCFC;">

          <div class="row">

              <div class="firstChild col-sm-6 col-12"  >

              <p class="text-left" style="color: #135270; font-size: 23px;">Career Advancement Programs</p>

              <div class="text5">
                <p class="text-justify" style="color: #0b0c0c;"> MUN Training Programe</p>
                 <p class="text-left">
                   Expert-led training and comprehensive guidance sessions
            to help students excel at MUN conferences.

                 </p> <br>


                 <p class="text-justify" style="color: #0b0c0c;">Prosper Theories Talks</p>
                 <p class="text-left">Career awareness and inspirational talks for students with
                   professionals who have achieved success in their fields.</p>


                 <p><a href="dashboard">Click to go Dashboard</a></p>
                 <br/>



               </div>

            </div>

            <span class="vl" ></span>


            <div class="secondChild col-sm-5 col-12">


               <select id="title" name="title" class="form-control mb-2 mr-sm-2">
            <option <?php if($user_details_rs['title']=="Mr") { ?> selected="selected" <?php } ?> value="Mr">Mr</option>
            <option <?php if($user_details_rs['title']=="Ms") { ?> selected="selected" <?php } ?> value="Ms">Ms</option>
            <option <?php if($user_details_rs['title']=="Mrs") { ?> selected="selected" <?php } ?> value="Mrs">Mrs</option>
          </select>

                <input type="text" name="first_name" placeholder="First Name" required="" value="<?=$user_details_rs['first_name']?>" class="form-control mb-2 mr-sm-2" maxlength="80">


                  <input type="text" name="last_name" placeholder="Last Name" required="" value="<?=$user_details_rs['last_name']?>" maxlength="80" class="form-control mb-2 mr-sm-2">


              <div class="frm2">
                        <input type="email" class="form-control mb-2 mr-sm-2" name="email" placeholder="Email" required="" value="<?=$user_details_rs['email']?>" >
            </div>


              <div class="frm3">
              <select id="gender" name="gender" class="form-control mb-2 mr-sm-2">
            <option <?php if($user_details_rs['gender']=="Male") { ?> selected="selected" <?php } ?> value="Male">Male</option>
            <option <?php if($user_details_rs['gender']=="Female") { ?> selected="selected" <?php } ?> value="Female">Female</option>
          </select>
            </div>


            <input type="text" name="mobile_no" class="form-control mb-2 mr-sm-2" placeholder="Mobile No" required="" value="<?=$user_details_rs['mobile_no']?>" onkeypress="return isNumberKey(event)" maxlength="12">
          <?php $password=explode_fun(base64_decode($user_details_rs[password])); ?>
          <input type="password" name="password" class="form-control mb-2 mr-sm-2" placeholder="Password" required="" value="<?=$password[0]?>">



            <div class="frm4">
              <!-- <button type="button" class="btn btn-outline-info">Submit</button> -->

            <?php if(isset($_SESSION['uid']) && $_SESSION['uid']!="") { ?>

        <input style="background-color:#135270;color:#fff;" type="submit" name="submit" id="submit" value="Update" class="btn btn-primary">
        <input type="hidden" name="uid" id="uid" value="<?=$_SESSION['uid']?>">

        <?php } else { ?>
          <input style="background-color:#135270;color:#fff;" type="submit" name="submit" id="submit" value="Sign up" class="btn btn-primary">

        <?php } ?>
            <!----->

            </div>

          </div>

        </div>



       </div>

    </fieldset>

  </form>

      </div>
    </div>

  </body>
</html>


<!--inner block end here-->

 <?php
//include("includes/footerbckup.php");
?>


<script type="text/javascript">
	function validation() {

	}
	function isNumberKey(evt) {
    var charCode = (evt.which) ? evt.which : event.keyCode;
    if ((charCode < 48 || charCode > 57))
        return false;

    return true;
}

</script>
