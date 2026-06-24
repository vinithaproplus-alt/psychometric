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
  <h3 class="error-msg text-danger">Email doesn't match.</h3>  
<?php } ?>


<?php
if($_GET[msg]=="success") { ?>
  <h3 class="error-msg text-success">Please check your mail for account details. </h3>  
<?php } ?>

            <h3>Forgot Password</h3>

          </div>
         
         <br/>
        

  </div>
        
        <div class="container" style=" background: #FCFCFC;">

          <div class="row">
            <div class="firstChild col-sm-6 col-12"  >
              
              <h3 style="color: #135270; font-size: 23px;">Not a member? <a href="index"> Sign up now</a></h3>				

            
              <div class="text5" style="margin-top:30px;">
               
                 <p class="text-center">
                   Expert-led training and comprehensive guidance sessions 
            to help students excel at MUN conferences. 
                   
                 </p> 

                  <?php if($_SESSION['uid']=="") { ?> 
        <p>Already have an account? <a href="login"> Click here to Login</a></p>
        <?php } ?>
                 
                 <br/>
                 
                
                 
               </div>
             
            </div>

            <span class="vl" ></span>

           
            <div class="secondChild col-sm-5 col-12">
         
             
              <div class="frm2">
                  <input type="email" name="email" class="form-control mb-2 mr-sm-2" placeholder="Email" required="">
                  
             
            </div>
                    
        
        
            <div class="frm4">
                
                <input style="background-color:#135270;color:#fff;" type="submit" name="forgot_pwd" id="forgot_pwd" class="btn btn-primary" value="Submit">
          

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
						
