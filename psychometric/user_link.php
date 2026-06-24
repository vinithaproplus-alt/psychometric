<?php
include("includes/dashboard_header.php");
?>



<div class="inner-block">
    <div class="blank">
    	<h3>Terms and conditions</h3>
    	<div class="blankpage-main">

         <p><?=$cms_rs['privacy_policy'];?></p>



    		<form method="post" id="linkform" action="insert.php">
                                
                                <table class="table table-hover">

                                  <tr><td>
                                 <div id="result"></div>
                               </td>
                             </tr>
                                    
                                <tr>
                                      <td> <textarea readonly required placeholder="Test link will be displayed here" class="span6 m-wrap" rows="5" cols="50" type="type" name="final_test_code" id="final_test_code"></textarea>

                                        <input readonly type="hidden" class="span6 m-wrap" name="final_invite_code" id="final_invite_code">

                                        <input readonly type="hidden" class="span6 m-wrap" name="test_code" id="test_code" value="<?=$_GET[testcode]?>">

                                        <input type="button" name="send_links" id="send_links" onclick="generate_link('<?=$_GET[testcode]?>','<?=$_SESSION['login']?>')" class="btn btn-success" value="Generate"></td>

                                                                                                             
                                </tr>

                                <tr><td><input type="submit" class="btn btn-primary" name="send_link" id="send_link" value="Send Mail"></td></tr>
                              
                      </table>


                     
                     
                      
                  </form>


                  </div>
    	</div>
    </div>



<?php
include("includes/dashboard_footer.php");
?>
<script type="text/javascript">

  function validate_link() {

    if(document.getElementById('final_test_code').value=="") {
      alert('Please generate your link befor sending.');
      return false;
    } 
  }
 

  function generate_link(testcode,usercode) {

     $.ajax({
            type: "POST",
            url: 'link_generate.php',
            data: 'testcode='+testcode+'&usercode='+usercode,

            beforeSend: function(){
    // Show image container
     $('#result').html('<img src="images/loading.gif" width="50">');
   },
           
            success: function(response)
            {
              var res=response.split(",");;
              //alert(res[0]);
              document.getElementById('final_test_code').value=res[0];
              document.getElementById('final_invite_code').value=res[1];
              $("#result").html ( "<br><p style='color:green;text-align:center'>Test link generated!</p>" ); 
                
           }
       });
   }

   

</script>
                   