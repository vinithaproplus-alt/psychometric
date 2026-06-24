
//variable assigned for page loading image
var loader ="<IMG SRC='' WIDTH='16' HEIGHT='11'> <font color='#000' size='2px'> Processing</font>";
//variable assigned for progress loading image
var progress ="<IMG SRC='' WIDTH='16' HEIGHT='11' >  <font color='#000' size='2px'>Processing</font>";

var status_change ="<IMG SRC='../images/dots_white.gif' >";
//Adjust the speed of fade out for display notice
var FADE_SPEED = 2000;
//Adjust the speed of scroll
var SCROLL = 500;
//Adjust the speed of fade toggle
var FADE_TOGGLE = 500;
var error_msg = "<table width='98%' align='center' cellpadding='0' cellspacing='0' bgcolor='#FFFFFF' class='alert_border'><tr class='table_cont black'><td class='red_alert'><strong>Please Enter Page Number</strong></td></tr></table>"
var error_msg_search = "<table width='98%' align='center' cellpadding='0' cellspacing='0' bgcolor='#FFFFFF' class='alert_border'><tr class='table_cont black'><td class='red_alert'><strong>Please Select Category</strong></td></tr></table>"
var error_msg_drag = "<table width='98%' align='center' cellpadding='0' cellspacing='0' bgcolor='#FFFFFF' class='alert_border'><tr class='table_cont black'><td class='red_alert'><strong>Please drag and drop the menu and then save</strong></td></tr></table>"
var error_msg_category= "<table width='98%' align='center' cellpadding='0' cellspacing='0' bgcolor='#FFFFFF' class='alert_border'><tr class='table_cont black'><td class='red_alert'><strong>Select category name</strong></td></tr></table>"
var field_missing= "<table width='98%' align='center' cellpadding='0' cellspacing='0' bgcolor='#FFFFFF' class='alert_border'><tr class='table_cont black'><td class='red_alert'><strong>Required field missing</strong></td></tr></table>"

function sessionTimeOut() {
	window.location = 'index.php';
}
function highlight_time_out() {
 
    setTimeout("show_highlight('show_highlight')", 100);
 }
 
 function create_function(div_id, module)
{   
	$("#"+div_id).html(loader);//return false;
    var success = 0;
    $.ajax({
           type: "GET",
           url: module + ".php",
           data:{
                type : "create",
				mod : "Ajax"
           },
           success: function(msg){
			   //alert(msg);
			msg = msg.replace(/^[\s]+/g,"");
			
			if(msg!='session_timed_out'){
				var success = 1;
				SplitMsg = msg.split("~~");
				$("#"+div_id).html(SplitMsg[0]);
				$("#bread_crum_list").html(SplitMsg[1]); 
			}
           else{
				sessionTimeOut();
			}
           }
         });
    return false;   
}

 
function delete_logo()
{
	var con=confirm('Are you sure,you want to delete this logo?');
	if(con)
	{
		window.location='general_settings.php?type=delete'	
	}
	
}

function delete_function(div_id, module, id, page_value)
{
		if(confirm("Are you sure want to delete?"))
		{
                $("#"+div_id).html(loader);//return false;
				
                $.ajax({
                    type: "POST",
                    url: module + ".php",
                    data:{
						type : 'delete',
                        id : id,
                        page_no : page_value,
						mod : "Ajax"
                    },
                    success: function(msg){				
					
                        msg = msg.replace(/^[\s]+/g,"");
						
						if(msg!='session_timed_out')
						{
							SplitMsg = msg.split("~~");			
							$("#"+div_id).html(SplitMsg[0]);						
							show_productStatus(SplitMsg[1],1);       
							
						 }
						 else
						 {
							 sessionTimeOut();
						 }
                    }
                });   
			}
          	
			return false;   
}

function edit_function(div_id, module, id, page_value)
{
	$("#"+div_id).html(loader);
	
    $.ajax({
           type: "GET",
           url: module + ".php?type=edit",
           data:{
                id : id,				 
                page_no : page_value,
				mod : "Ajax"
                
           },
           success: function(msg){	
				msg = msg.replace(/^[\s]+/g,"");
				 if(msg!='session_timed_out'){
					SplitMsg = msg.split("~~");				
					$("#"+div_id).html(SplitMsg[0]);
					$("#bread_crum_list").html(SplitMsg[1]); 
					
				 }
				 else{
					  sessionTimeOut();
				 }
           }
         });
    return false;   
}

function show_productStatus(content,val)
{	
	//alert(content);
	//alert(val);
	if(val == 0){
		var color='#990000';
		var back_color ="#FFEAEA";
		var border_color ="2px solid #990000";
	}
	if(val == 1){
		var color='#446423';                
		var back_color ="#EFF5EA";
		var border_color ="2px solid #446423 ";
	}
	
	$(".header-floating-message-querybuilder").slideUp();
	$("#common-floating-message").css({ border:border_color});
	$("#common-floating-message").css({ backgroundColor:back_color});
	$("#common-floating-message").css("color",color);
	$("#common-floating-message").hide();
    $("#common-floating-message").html('<div style="margin-top:48px;font-weight:bold"><center>'+content+'</center></div>');
    $("#common-floating-message").slideDown(1000);   
    $("#common-floating-message").fadeTo(3000, 1);
    $("#common-floating-message").slideUp(1000);
	$(".header-floating-message-querybuilder").slideDown(6000);
}

function paging(div_id, module, page_value)
{
		
    var active_customer_list = $("#active_customer_list").val();
	$("#"+div_id).html(loader);//return false;

    $.ajax({
           type: "POST",
           url: module,
           data:{
                type : "paging",
                page_no : page_value,
                customer_list : active_customer_list,
				mod : "Ajax"
           },
           success: function(msg){
				msg = msg.replace(/^[\s]+/g,"");
				$("#"+div_id).html(msg);				
           }
         });
    return false;       
}



function back(div_id, module, page_value) {
    $.ajax({
           type: "POST",
           url: module + ".php",
           data: {
			   type : 'back',
			   page_no : page_value,
			   mod : "Ajax"
			   },
           success: function(msg){
		   	msg = msg.replace(/^[\s]+/g,"");
			
			 if(msg!='session_timed_out'){
				SplitMsg = msg.split("~~");
				$("#"+div_id).html(SplitMsg[0]);
				$("#bread_crum_list").html(SplitMsg[1]);
			 }
			 else{
				  sessionTimeOut();
			 }
           }
         });
    return false;       
}




function change_status(div_id, module, id, status)
{
//alert(div_id);
//alert(module);
//alert(status);
   $.ajax({
           type: "POST",
           url: module + ".php?type=change_status&status="+status+"&id="+id,
           data : {
			     mod : "Ajax"
			},
           success: function(msg)
           {
				  msg = msg.replace(/^[\s]+/g,"");
				   if(msg!='session_timed_out'){ 
						SplitMsg = msg.split("~~");
						if(SplitMsg[0] == 'Error') {
							show(SplitMsg[1]);            
						}
						else {
							var image_name = '<span class="label label-inverse">Blocked</span>';
							var alt_text = 'enable';
							var status = 1;
						if(msg == 1) {
							image_name = '<span class="label label-success">Approved</span>';
							alt_text = 'disable';
							status = 0;
						}
						
						$("#"+div_id).html('<a href="javascript:;" title="click here to '+alt_text+'" onclick=\'change_status("status_div'+id+'", "'+module+'", '+id+', '+status+');\' class="status_row">'+image_name+'</a>');
						}
				   }
				   else{
					   sessionTimeOut();
				   }
           }
         });
    return false;        
}

function change_status_approved(div_id, module, id, approved)
{
//alert(div_id);
//alert(module);
//alert(approved);
   $.ajax({
           type: "POST",
           url: module + ".php?type=approved_status&approved="+approved+"&id="+id,
           data : {
			     mod : "Ajax"
			},
           success: function(msg)
           {
			   //alert(msg);
				  msg = msg.replace(/^[\s]+/g,"");
				   if(msg!='session_timed_out'){ 
						SplitMsg = msg.split("~~");
						if(SplitMsg[0] == 'Error') {
							show(SplitMsg[1]);            
						}
						else {
							var image_name = '<span class="label label-inverse"><b>Un Approved</b></span>';
							var alt_text = 'enable';
							var approved = 1;
						if(msg == 1) {
							image_name = '<span class="label label-success"><b>Approved</b></span>';
							alt_text = 'disable';
							approved = 0;
						}
						
						$("#"+div_id).html('<a href="javascript:;" title="click here to '+alt_text+'" onclick=\'change_status_approved("status_div'+id+'", "'+module+'", '+id+', '+approved+');\' class="status_row">'+image_name+'</a>');
						}
				   }
				   else{
					   sessionTimeOut();
				   }
           }
         });
    return false;        
}


function change_property_status(div_id, module, id, hold)
{
//alert(div_id);
//alert(module);
//alert(status);
   $.ajax({
           type: "POST",
           url: module + ".php?type=change_property_status&hold="+hold+"&id="+id,
           data : {
			     mod : "Ajax"
			},
           success: function(msg)
           {
				  msg = msg.replace(/^[\s]+/g,"");
				   if(msg!='session_timed_out'){ 
						SplitMsg = msg.split("~~");
						if(SplitMsg[0] == 'Error') {
							show(SplitMsg[1]);            
						}
						else {
							var image_name = '<span class="label label-inverse"> OFF HOLD </span>';
							var alt_text = 'enable';
							var status = 1;
						if(msg == 1) {
							image_name = '<span class="label label-success"> ON HOLD </span>';
							alt_text = 'disable';
							status = 0;
						}
						
						$("#"+div_id).html('<a href="javascript:;" onclick=\'change_property_status("property_status_div'+id+'", "'+module+'", '+id+', '+hold+');\' class="status_row">'+image_name+'</a>');
						}
				   }
				   else{
					   sessionTimeOut();
				   }
           }
         });
    return false;        
}


function show(div_msg)
{    
    $("#display_notice").hide();
    $("#display_notice").html(div_msg);
    $("#display_notice").show(1000);   
    $("#display_notice").fadeTo(3000, 1);
    $("#display_notice").hide(1000);
}


/*       Create Enquiry Form Dynamic */



/******************************** Common Functions *************************************/
function removefirstspace(form,field)
{
        var re = /^(\s+$|^\s|\-+|\.+|\,+|\/+|\_+)/g;

        var fieldval=eval("document."+form+"."+field+".value");
        var splchar = fieldval.match(re);

        if(splchar && !fieldval.match("\n"))
        {

                var trimstr=fieldval.replace(re, "");

                eval("document."+form+"."+field+".value=\""+trimstr+"\"");

                eval("document."+form+"."+field+".focus()");
        }
}

function removefirst_specialchar(form,field)
{
    var re = /^(\$|!|@|#|~|`|%|\*|\^|\+|\=|\[|\]|\}|\{|\<|\>|\:|\;|\'|\"|\||\/|\\|\?|\.|\&)/g;
        var fieldval=eval("document."+form+"."+field+".value");
        var splchar = fieldval.match(re);
        if((splchar && !fieldval.match("\n")) || (fieldval.charCodeAt(0)==13))
        {
                var trimstr=fieldval.replace(re, "");
                eval("document."+form+"."+field+".value=\""+trimstr+"\"");
                eval("document."+form+"."+field+".focus()");
        }
}





function limitChars_textarea(textarea, limit, infodiv)
 {

     var text = textarea.value;
     var textlength = text.length;
     var info = document.getElementById(infodiv);
     if(textlength > limit)
     {
	     info.innerHTML = "You cannot write more than "+limit+" characters!";
		 textarea.value = text.substr(0,limit);
	     return false;
     }
     else
     {
		 info.innerHTML = "You have "+ (limit - textlength) +" characters left.";
	     return true;
     }
 }





function openFile(file,id,req,msg) {
	
	//alert(file);
	switch(req){
		case '1':
		if($.inArray(file,['doc','pdf','docx']) == -1) {
			$('#'+id).val('');
			show_productStatus(msg,0);
			return false;
		}
		return true;
		break;
		
		case '2':
		if($.inArray(file,['jpg','jpeg','gif','png']) == -1) { 
			$('#'+id).val('');
			show_productStatus(msg,0);
			return false;
		}
		return true;
		break;
		
		case '3':
		if($.inArray(file,['csv']) == -1) { 
			$('#'+id).val('');
			show_productStatus(msg,0);
			return false;
		}
		return true;
		break;
		
		case '4':
		if($.inArray(file,['xls','xlsx']) == -1) { 
			$('#'+id).val('');
			show_productStatus(msg,0);
			return false;
		}
		
		case '5':
		if($.inArray(file,['doc','pdf','docx','jpg','jpeg','gif','png','xls','xlsx']) == -1) { 
			$('#'+id).val('');
			show_productStatus(msg,0);
			return false;
		}
		
		return true;
		break;
				
	}
    

};
function numbervalidate(val,id){
	
	var value = $('#'+id).val();
	
	if(isNaN(value) == true ){
		$('#'+id).val('')
		return false;
	}
	
		  
		  
}

function number_only(e)
{
		var charCode=(e.which)?e.which:event.keyCode;	
		if (charCode > 32 && (charCode < 46 || charCode > 57))
		{
			return false;
		} 
		else
		{
			return true;
		}
}


function number_only_mobile(e)
{
		var charCode=(e.which)?e.which:event.keyCode;
		//alert(charCode);
		if (charCode > 32 && (charCode < 48 || charCode > 57))
		{
			return false;
		} 
		else
		{
			return true;
		}
}

/* Shoping Cart */

function redirect_url(url)
{
	window.location.href=url;
	return false;
}

function add_to_cart(productId){
	
	var cat_id = jQuery("#cat_id_"+ productId).val();
	var quantity = jQuery("#quantity_"+ productId).val();
	var prod_name = jQuery("#prod_name_"+ productId).val();	
	var prod_img = jQuery("#prod_image_"+ productId).val();	
	var prod_price = jQuery("#prod_price_"+ productId).val();
	var prod_code = jQuery("#prod_code_"+ productId).val();


jQuery("#add_"+productId).html(loader);

jQuery.ajax({

	   type: "POST",
	   url: "cart.php",
	   data:{
			 "type" : "addcart",
			 "pval[cat_id]" :cat_id,
			 "pval[quantity]" : quantity,
			  "pval[prod_name]" :prod_name,
			  "pval[img]" : prod_img,
			  "pval[price]" : prod_price,
			  "pval[id]" : productId
		},
	   success: function(msg){
		   //alert(msg);		
					   
			msg = msg.replace(/^[\s]+/g,"");
			SplitMsg = msg.split("~~");
			
			/*if(SplitMsg[2] == '1')
			{
				 show(SplitMsg[1]); */
			   setTimeout("redirect_url('product_cart.php')",1000);
			   
			/*} else {
				setTimeout("redirect_url('login.php')",000);
			}*/
			

	   }
	 });
	
}

function update_cart(val,cart_status)
{
	

	if(cart_status == "order" || cart_status == "billing_address"){
		jQuery("#con_none").show();
		jQuery("#con").hide();
		jQuery("#upda_none").show();
		jQuery("#upda").hide();
		jQuery("#rem_none").show();
		jQuery("#rem").hide();
		jQuery("#ord").html(loader);
	}
	if(cart_status == "continue"){
		jQuery("#con").html(loader);
		jQuery("#upda_none").show();
		jQuery("#upda").hide();
		jQuery("#rem_none").show();
		jQuery("#rem").hide();
		jQuery("#ord_none").show();
		jQuery("#ord").hide();
	}
	if(cart_status == "update"){
		jQuery("#con_none").show();
		jQuery("#con").hide();
		jQuery("#upda").html(loader);
		jQuery("#rem_none").show();
		jQuery("#rem").hide();
		jQuery("#ord_none").show();
		jQuery("#ord").hide();
	}
	if(cart_status =="remove")
	{
		var form_obj = eval("document.updatecart_form");
		var k = 0;
		var item_list = new Array();
		var flag = 0;
	
		for(i=0;i<form_obj.elements.length;i++)
		{
			if(form_obj.elements[i].type == "checkbox" && form_obj.elements[i].checked == true)
			{
				item_list[k++]=form_obj.elements[i].value;
				flag=1;
			}
		}
		if(flag == 0)
		{
			alert("Select item(s) to remove");
			return false;
		}
		if((confirmation = confirm("Are you sure to Remove the product")) == true)
			{
				if(cart_status == "remove"){
					jQuery("#con_none").show();
					jQuery("#con").hide();
					jQuery("#upda_none").show();
					jQuery("#upda").hide();
					jQuery("#rem").html(loader);
					jQuery("#ord_none").show();
					jQuery("#ord").hide();
				}
				document.updatecart_form.type.value=val;
				document.updatecart_form.cart_status.value=cart_status;
				document.updatecart_form.submit();
				return false;
			}
			else 
			return false;
	}
	
	document.updatecart_form.type.value=val;
	document.updatecart_form.cart_status.value=cart_status;
	document.updatecart_form.submit();

	
}

//Billing Address

function billing_address_session(div_id)
{
	
	if(document.billing_add.first_name.value=="")
	{
		alert("Please Enter Billing First Name");
		document.billing_add.first_name.focus();
		return false;
	}
	if(document.billing_add.last_name.value=="")
	{
		alert("Please Enter Billing Last Name");
		document.billing_add.last_name.focus();
		return false;
	}
	if(document.billing_add.e_mail.value=="")
	{
		alert("Please Enter Billing Email");
		document.billing_add.e_mail.focus();
		return false;
	}
	
	
	
	if(document.billing_add.e_mail.value!="")
	{
		var e_mail = document.billing_add.e_mail.value;
		var pattern=/^([a-zA-Z0-9_.-])+@([a-zA-Z0-9_.-])+\.([a-zA-Z])+([a-zA-Z])+/;
		  if(!e_mail.match(pattern))
		   {
		   alert("Enter valid Email Id");
		   document.billing_add.e_mail.focus();
		   return false;									
		   }		
	 }
	
	if(document.billing_add.street_address.value=="")
	{
		alert("Please Enter Billing Street Address");
		document.billing_add.street_address.focus();
		return false;
	}	
	if(document.billing_add.state.value=="")
	{
		alert("Please Enter Billing State");
		document.billing_add.state.focus();
		return false;
	}
	if(document.billing_add.country.value=="")
	{
		alert("Please Enter Billing Country");
		document.billing_add.country.focus();
		return false;
	}
	if(document.billing_add.post_code.value=="")
	{
		alert("Please Enter Billing Post Code");
		document.billing_add.post_code.focus();
		return false;
	}
	if(document.billing_add.phone.value=="")
	{
		alert("Please Enter Billing phone");
		document.billing_add.phone.focus();
		return false;
	}
	
	if(document.billing_add.s_first_name.value=="")
	{
		alert("Please Enter Shipping  First Name");
		document.billing_add.s_first_name.focus();
		return false;
	}	
	

	
	/*if(document.billing_add.s_first_name.value=="")
	{
		alert("Please Enter Shipping  First Name");
		document.billing_add.s_first_name.focus();
		return false;
	}*/	
	if(document.billing_add.s_last_name.value=="")
	{
		alert("Please Enter Shipping  Last Name");
		document.billing_add.s_last_name.focus();
		return false;
	}
	if(document.billing_add.s_e_mail.value=="")
	{
		alert("Please Enter Shipping  Email");
		document.billing_add.s_e_mail.focus();
		return false;
	}
	
	if(document.billing_add.s_e_mail.value!="")
	{
		var s_e_mail = document.billing_add.s_e_mail.value;
		var pattern=/^([a-zA-Z0-9_.-])+@([a-zA-Z0-9_.-])+\.([a-zA-Z])+([a-zA-Z])+/;
		  if(!s_e_mail.match(pattern))
		   {
		   alert("Enter valid Email Id");
		   document.billing_add.s_e_mail.focus();
		   return false;									
		   }		
	 }
		
	if(document.billing_add.s_street_address.value=="")
	{
		alert("Please Enter Shipping  Street Address");
		document.billing_add.s_street_address.focus();
		return false;
	}	
	if(document.billing_add.s_state.value=="")
	{
		alert("Please Enter Shipping  State");
		document.billing_add.s_state.focus();
		return false;
	}
	if(document.billing_add.s_country.value=="")
	{
		alert("Please Enter Shipping  Country");
		document.billing_add.s_country.focus();
		return false;
	}
	if(document.billing_add.s_post_code.value=="")
	{
		alert("Please Enter Shipping  Post Code");
		document.billing_add.s_post_code.focus();
		return false;
	}
	if(document.billing_add.s_phone.value=="")
	{
		alert("Please Enter Shipping  phone");
		document.billing_add.s_phone.focus();
		return false;
	}
	
	var first_name1 = jQuery('#first_name').val();
	var last_name1 = jQuery('#last_name').val();
	var e_mail1 = jQuery('#e_mail').val();
    var street_address1 = jQuery('#street_address').val();
    var state1 = jQuery('#state').val();	
	var country1 = jQuery('#country').val();
	var post_code1 = jQuery('#post_code').val();
	var phone1 = jQuery('#phone').val();
	
		
	var first_name2 = jQuery('#s_first_name').val();
	var last_name2 = jQuery('#s_last_name').val();
	var e_mail2 = jQuery('#s_e_mail').val();
    var street_address2 = jQuery('#s_street_address').val();
    var state2 = jQuery('#s_state').val();	
	var country2 = jQuery('#s_country').val();
	var post_code2 = jQuery('#s_post_code').val();
	var phone2 = jQuery('#s_phone').val();
	
	var agree = document.getElementById("agree").checked;
	
	if(agree==true)
	{
		var agree = 'dont_register';	
	}
	
	var type = jQuery('#type').val();
	
		    
   jQuery.ajax({

           type: "POST",
           url: "billing_address.php?type="+type,		   

           data:{			
				"pval[b_first_name]" : first_name1,
			    "pval[b_last_name]" : last_name1,				
				"pval[b_e_mail]" : e_mail1,
				"pval[b_street_address]" : street_address1,
				"pval[b_state]" : state1,
				"pval[b_country]" : country1,
				"pval[b_post_code]" : post_code1,				
				"pval[b_phone]" : phone1,
				
				"pval[s_first_name]" : first_name2,
			    "pval[s_last_name]" : last_name2,				
				"pval[s_e_mail]" : e_mail2,
				"pval[s_street_address]" : street_address2,
				"pval[s_state]" : state2,
				"pval[s_country]" : country2,
				"pval[s_post_code]" : post_code2,				
				"pval[s_phone]" : phone2,
				"pval[agree]":agree
				
				
           },
           success: function(msg){
				msg = msg.replace(/^[\s]+/g,"");

				/*alert(msg);*/
               /* SplitMsg = msg.split("~~");
				if(SplitMsg[3] == '0'){
				 show(SplitMsg[1]);
				}
		
				if(SplitMsg[2] == '1')
                {*/

                    redirect_url('order.php');
				/*} */
				return false;

				
           }
         });
}


/* Shopping cart */


	function resizeThumbnailImage($thumb_image_name, $image, $width, $height, $start_width, $start_height, $scale)
	{
		list($imagewidth, $imageheight, $imageType) = getimagesize($image);
		$imageType = image_type_to_mime_type($imageType);
		
		$newImageWidth = ceil($width * $scale);
		$newImageHeight = ceil($height * $scale);
		$newImage = imagecreatetruecolor($newImageWidth,$newImageHeight);
		switch($imageType) {
			case "image/gif":
				$source=imagecreatefromgif($image); 
				break;
			case "image/pjpeg":
			case "image/jpeg":
			case "image/jpg":
				$source=imagecreatefromjpeg($image); 
				break;
			case "image/png":
			case "image/x-png":
				$source=imagecreatefrompng($image); 
				break;
		}
		imagecopyresampled($newImage,$source,0,0,$start_width,$start_height,$newImageWidth,$newImageHeight,$width,$height);
		switch($imageType) {
			case "image/gif":
				imagegif($newImage,$thumb_image_name); 
				break;
			case "image/pjpeg":
			case "image/jpeg":
			case "image/jpg":
				imagejpeg($newImage,$thumb_image_name,90); 
				break;
			case "image/png":
			case "image/x-png":
				imagepng($newImage,$thumb_image_name);  
				break;
		}
		chmod($thumb_image_name, 0777);
		return $thumb_image_name;
	}

