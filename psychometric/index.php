<?php
session_start();
include("includes/header.php");
include("includes/db.php");
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<div class="login-page">



    <div class=" old ">
      <div class="row justify-content-center">
        <div class="col-12 parent" >
        <a href="index.php"><img src="https://prospertheories.com/onlinetest/css/images/3.png" width="100%"></a>


           </div>

<form id="msform" method="post" action="insert.php" onsubmit="validation()">
    <!-- progressbar -->
    <ul id="progressbar">
      <li class="active" id="account"><strong></strong></li>
      <li id="personal"><strong></strong></li>
      <li id="payment"><strong></strong></li>
      <!-- <li id="confirm"><strong>Finish</strong></li> -->
    </ul>

    <br />
    <!-- fieldsets -->
    <fieldset>
     <div class=" txt next restrict restrict1">

<?php
if(isset($_GET['msg']) && $_GET['msg']=="success") { ?>
  <h3 class="error-msg text-success">Registered Successfully!</h3>
<?php } ?>


<?php
if(isset($_GET['msg']) && $_GET['msg']=="exist") { ?>
  <h3 class="error-msg text-danger">Email already Exist</h3>
<?php }

if(isset($_SESSION['uid']) && $_SESSION['uid']!="") {
  $user_details_sql="SELECT * FROM registration WHERE id='".$_SESSION['uid']."' ";
    $user_details_query=mysqli_query($con,$user_details_sql);
    $user_details_rs=mysqli_fetch_array($user_details_query);
}
 ?>


  <p>I am a<p>


         <div class="container topnav">
             <div class="row">

             <div class="col-lg-4 col-sm-12 mb-4 " >
                 <img onclick="select_type('Student')" src="https://prospertheories.com/onlinetest/css/images/7.png">
            </div>
             <div class="col-lg-4 col-sm-12 mb-4  ">
                <img  onclick="select_type('Institution')" src="https://prospertheories.com/onlinetest/css/images/8.png">
                </div>
             <div class="col-lg-4 col-sm-12 mb-4 ">
                <img  onclick="select_type('Career Professional')" src="https://prospertheories.com/onlinetest/css/images/9.png">
                 </div>
            </div>
         </div>
     </div>
      <!-- <input
        type="button"
        name="next"
        class="next action-button"
        value="Next"
      /> -->
    </fieldset>
    <fieldset>
        <div class="container next restrict restrict2">
          <div class="num">
            <p>I need help with</p>
          </div>
            <div class="container">
                <div class="row">
                    <div class="col-sm-1"></div>
                <div class="card col-sm-5" style="background: #135270;margin: 12px;
                 color: aliceblue;">
                  <div class="card-body s" style="padding:30px;">
                    <p style="color: #FFFFFF;">Career Selection & Planning</p>
                    <!-- <br/> -->
                    <p style="color: #B7B6B6;">Find your best-fit career, stream, course or college
                       through advanced assessments and expert guidance.</p>
                    </div>
                </div>

                 <div class="card bg-light col-sm-5 " style="margin: 12px; box-shadow: 70px;">
                  <div class="card-body" style="padding:30px;">
                      <p style="color:#000000">College applications</p>
                      <!-- <br/> -->
                      <p>Get admits from your dream colleges through end-to-end
                        applications guidance for overseas and liberal
                        arts universities.</p>

    </div>
                </div>

            </div>
            </div>
          </div>
      <!-- <input
        type="button"
        name="next"
        class="next action-button"
        value="Next"
      /> -->
      <!-- <input
        type="button"
        name="previous"
        class="previous action-button-previous"
        value="Goback"
      /> -->
      <div name="previous"
        class="previous action-button-previous arrowButton"><img src="https://prospertheories.com/onlinetest/css/images/arrow.png"/>  Go Back</div>
    </fieldset>


    <fieldset>
      <div class="container next restrict restrict3" >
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

                 </p>
                 <br/>

                 <p class="text-justify" style="color: #0b0c0c;">Prosper Theories Talks</p>
                 <p class="text-left">Career awareness and inspirational talks for students with
                   professionals who have achieved success in their fields.</p>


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

        <input required style="text-align:left;width:auto;" type="checkbox" name="terms" id="terms"> Accept <a href="https://prospertheories.com/terms-of-usage/">Terms & Conditions</a> and  <a href="https://prospertheories.com/privacy/">Privacy policy</a>

            <div class="frm4">
              <!-- <button type="button" class="btn btn-outline-info">Submit</button> -->

               <input type="hidden" name="usertype" id="usertype">

              <?php if(isset($_SESSION['uid']) && $_SESSION['uid']!="") { ?>

        <input style="background-color:#135270;color:#fff;" type="submit" name="submit" id="submit" value="Update" class="btn btn-primary">
        <input type="hidden" name="uid" id="uid" value="<?=$_SESSION['uid']?>">

        <?php } else { ?>
          <input style="background-color:#135270;color:#fff;" type="submit" name="submit" id="submit" value="Sign up" class="btn btn-primary">

        <?php } ?>

            </div>

            <!----->

            </div>


          </div>

        </div>

  <!-- <input
        type="button"
        name="previous"
        class="previous action-button-previous"
        value="Goback"
      /> -->
       <div  name="previous"
        class="previous action-button-previous arrowButton"><img src="https://prospertheories.com/onlinetest/css/images/arrow.png"/>  Go Back</div>
       </div>

    </fieldset>

 </form>
      </div>
    </div>
    <script src="https://prospertheories.com/onlinetest/css/1.js"></script>
     <script>
$(document).ready(function(){
  $(".card-body").click(function(){
    $(".yy2").toggle();
  });
});
</script>

<script type="text/javascript">
  function select_type(val) {
   $("#usertype").val(val);
  }
  function isNumberKey(evt) {
    var charCode = (evt.which) ? evt.which : event.keyCode;
    if ((charCode < 48 || charCode > 57))
        return false;

    return true;
}

</script>


  </body>
</html>



<!--inner block end here-->

 <?php
//include("includes/footer.php");
?>
