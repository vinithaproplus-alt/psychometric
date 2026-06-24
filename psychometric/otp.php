<?php
include("includes/header.php");
include("includes/db.php");
?>
<div class="login-page">
    <div class=" old ">
      <div class="row justify-content-center">
        <div class="col-12 parent" >
             <a href="https://prospertheories.com/"><img src="https://prospertheories.com/onlinetest/css/images/3.png" width="100%"></a>

            
           </div>
          
<form id="msform" method="post" action="insert.php">
<br>
    <!-- fieldsets -->
  
   
    <fieldset>
      <div class="container next restrict restrict3" >
             <div class="text2">
           
                <?php
if($_GET[msg]=="err") { ?>
  <h3 class="error-msg text-danger">Please enter a valid OTP</h3>  
<?php } ?>


<?php
if($_GET[msg]=="success") { ?>
  <h3 class="error-msg text-success">Kindly check your email for OTP.</h3>  
<?php } ?>

<br>

 <h3>OTP</h3>
            


          </div>
         
         <br/>
        

  </div>
        
        <div class="container" style=" background: #FCFCFC;">

          <div class="row">
            <div class="firstChild col-sm-6 col-12"  >
              
            
              <div class="text5" style="margin-top:30px;">
               
                 <p class="text-center">
                   Enter your OTP to complete your registration.. 
                   
                 </p> 
                 
               
                 <br/>
                 
                
                 
               </div>
             
            </div>

            <span class="vl" ></span>

           
            <div class="secondChild col-sm-5 col-12">
         
             
              <div class="frm2">
                  <input type="text" name="otp" id="otp" class="form-control mb-2 mr-sm-2" placeholder="OTP" required="" maxlength="4">
                  
             
            </div>
            
     
        
            <div class="frm4">
                <input type="hidden" name="email" id="email" value="<?php echo $_GET['email'];?>">
                
                <input style="background-color:#135270;color:#fff;" type="submit" name="otp_submit" class="btn btn-primary" value="Submit">
          

            </div>
            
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
						
