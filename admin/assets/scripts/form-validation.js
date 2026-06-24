var FormValidation = function () {

    var handleValidation1 = function() {
        // for more info visit the official plugin documentation: 
            // http://docs.jquery.com/Plugins/Validation

            var form1 = $('#general_settings');
            var error1 = $('.alert-error', form1);
            var success1 = $('.alert-success', form1);

            form1.validate({
                errorElement: 'span', //default input error message container
                errorClass: 'help-inline', // default input error message class
                focusInvalid: false, // do not focus the last invalid input
                ignore: "",
                rules: {
                    "pval[website_name]": { 
							  required: true
							  },
					 "pval[from_email]": { 
							  required: true,email: true
							  },
					 "pval[url]": { 
							  required: true,url:true
							  },
					  "pval[admin_mail_id]": { 
							  required: true,email: true
							  }
                },

                messages: { // custom messages for radio buttons and checkboxes
                    "pval[website_name]": { 
							required: "Please Enter Website Name"
					  },
					  "pval[from_email]": { 
							required: "Please Enter From Email"
					  },
					  "pval[url]": { 
							required: "Please Enter URl"
					  },
					  "pval[admin_mail_id]": { 
							required: "Please Enter Admin Mail Id"
					  }
                },

                invalidHandler: function (event, validator) { //display error alert on form submit              
                    success1.hide();
                    error1.show();
                    App.scrollTo(error1, -200);
                },

                highlight: function (element) { // hightlight error inputs
                    $(element)
                        .closest('.help-inline').removeClass('ok'); // display OK icon
                    $(element)
                        .closest('.control-group').removeClass('success').addClass('error'); // set error class to the control group
                },

                unhighlight: function (element) { // revert the change done by hightlight
                    $(element)
                        .closest('.control-group').removeClass('error'); // set error class to the control group
                },

                success: function (label) {
                    label
                        .addClass('valid').addClass('help-inline ok') // mark the current input as valid and display OK icon
                    .closest('.control-group').removeClass('error').addClass('success'); // set success class to the control group
                },

                submitHandler: function (form) {
                    success1.show();
                    error1.hide();
					document.general_settings.submit();
                }
            });
    }

    var handleValidation2 = function() {
        // for more info visit the official plugin documentation: 
        // http://docs.jquery.com/Plugins/Validation
	/**/

			var form2 = $('#change_password');
            var error2 = $('.alert-error', form2);
			var err2 = $('.alert-error-in', form2);
            var success2 = $('.alert-success', form2);

            form2.validate({
                errorElement: 'span', //default input error message container
                errorClass: 'help-inline', // default input error message class
                focusInvalid: false, // do not focus the last invalid input
                ignore: "",
                rules: {
                    "old_password": { 
							  required: true
							  },
					 "pval[password]": { 
							  required: true
							  },
					 "confirm_password": { 
							  required: true,
							  equalTo:"#password"
							  }
                },

                messages: { // custom messages for radio buttons and checkboxes
                    "old_password": { 
							required: "Please Enter Old Password"
					  },
					  "pval[password]": { 
							required: "Please Enter New Password"
					  },
					  "confirm_password": { 
							required: "Please Re-Enter Your Password"
					  }
                },

                invalidHandler: function (event, validator) { //display error alert on form submit   
                    success2.hide();
                    error2.show();
                    App.scrollTo(error2, -200);
                },

                highlight: function (element) { // hightlight error inputs
                    $(element)
                        .closest('.help-inline').removeClass('ok'); // display OK icon
                    $(element)
                        .closest('.control-group').removeClass('success').addClass('error'); // set error class to the control group
                },

                unhighlight: function (element) { // revert the change done by hightlight
                    $(element)
                        .closest('.control-group').removeClass('error'); // set error class to the control group
                },

                submitHandler: function (form) {
					
					var old_password = jQuery('[name="old_password"]').val();
					var confirm_password = jQuery('[name="confirm_password"]').val();	
					var password = jQuery('[name="pval[password]"]').val();

					$.ajax({
					   type: "POST",
					   url: "change_password.php",
					   data:{
							type : "exists",
							"old_password": old_password,
							mod : "Ajax"
					   },
					   success: function(msg)
					   {
							if(msg==1)
							{
								err2.hide();
								document.getElementById("change_password").submit();;
								return true;
							}
							else if(msg==0)
							{
								success2.hide();
								error2.hide();
								err2.show();
								return false;	
							}
						}
				  });
					
                    //success2.show();
                    //error2.hide();
					//document.change_password.submit();
                }

            });
			
		
    }
	
	var handleValidation3 = function() {
        // for more info visit the official plugin documentation: 
            // http://docs.jquery.com/Plugins/Validation

            var form3 = $('#blog_frm');
            var error3 = $('.alert-error', form3);
			var err3 = $('.alert-error1', form3);
            var success3 = $('.alert-success', form3);

            form3.validate({
                errorElement: 'span', //default input error message container
                errorClass: 'help-inline', // default input error message class
                focusInvalid: false, // do not focus the last invalid input
                ignore: "",
                rules: {
                    "pval[title]": {
                        required: true
                    },
					"pval[date]": {
                        minlength: 6,
                        required: true
                    }
                },
				messages: {
					  "pval[title]": { 
							  required: "Please Enter title"
							  },
					  "pval[date]": { 
							  required: "Please Enter date"
							  }
				},
				
                invalidHandler: function (event, validator) { //display error alert on form submit              
                    success3.hide();
                    error3.show();
                    App.scrollTo(error3, -200);
                },

                highlight: function (element) { // hightlight error inputs
                    $(element)
                        .closest('.help-inline').removeClass('ok'); // display OK icon
                    $(element)
                        .closest('.control-group').removeClass('success').addClass('error'); // set error class to the control group
                },

                unhighlight: function (element) { // revert the change done by hightlight
                    $(element)
                        .closest('.control-group').removeClass('error'); // set error class to the control group
                },

                success: function (label) {
                    label
                        .addClass('valid').addClass('help-inline ok') // mark the current input as valid and display OK icon
                    .closest('.control-group').removeClass('error').addClass('success'); // set success class to the control group
                },

                submitHandler: function (form) {
                   var title = jQuery('[id="title"]').val();
				   var id = jQuery('[id="id"]').val();
				  
					$.ajax({
					   type: "POST",
					   url: "blog.php",
					   data:{
							type : "exists",
							"title": title,
							"id": id,
							mod : "Ajax"
					   },
					   success: function(msg)
					   {
							if(msg>=1)
							{
								success3.hide();
								error3.hide();
								err3.show();
								return false;									
							}
							else
							{
								err3.hide();
								document.blog.submit();;
								return true;
							}
						}
				  });
                }
            });
    }
	

    
	
	
	var handleValidation4 = function() {
        // for more info visit the official plugin documentation: 
            // http://docs.jquery.com/Plugins/Validation

            var form4 = $('#profile_list');
            var error4 = $('.alert-error', form4);
			var err4 = $('.alert-error1', form4);
            var success4 = $('.alert-success', form4);

            form4.validate({
                errorElement: 'span', //default input error message container
                errorClass: 'help-inline', // default input error message class
                focusInvalid: false, // do not focus the last invalid input
                ignore: "",
                rules: {
                    "pval[first_name]": {
                        required: true
                    },
					"pval[last_name]": {
                        required: true
                    },
					"pval[username]": {
                        required: true
                    },
					"pval[password]": {
                        required: true
                    },
					"pval[email]": {
                        required: true,
						email:true
                    },
					"pval[address]": {
                        required: true
                    },
					"pval[phone]": {
                        required: true
						
                    },
					"pval[city]": {
                        required: true
                    },
					"pval[state]": {
                        required: true
                    },
					"pval[postcode]": {
                        required: true
                    }
					
                },
				
				
                invalidHandler: function (event, validator) { //display error alert on form submit              
                    success4.hide();
                    error4.show();
                    App.scrollTo(error4, -200);
                },

                highlight: function (element) { // hightlight error inputs
                    $(element)
                        .closest('.help-inline').removeClass('ok'); // display OK icon
                    $(element)
                        .closest('.control-group').removeClass('success').addClass('error'); // set error class to the control group
                },

                unhighlight: function (element) { // revert the change done by hightlight
                    $(element)
                        .closest('.control-group').removeClass('error'); // set error class to the control group
                },

                success: function (label) {
                    label
                        .addClass('valid').addClass('help-inline ok') // mark the current input as valid and display OK icon
                    .closest('.control-group').removeClass('error').addClass('success'); // set success class to the control group
                },

                submitHandler: function (form) {
                   var email = jQuery('[id="email"]').val();
				   var id = jQuery('[id="id"]').val();
				  
					$.ajax({
					   type: "POST",
					   url: "profile_list.php",
					   data:{
							type : "exists",
							"email": email,
							"id": id,
							mod : "Ajax"
					   },
					   success: function(msg)
					   {
							if(msg>=1)
							{
								success4.hide();
								error4.hide();
								//err4.show();
								show_productStatus('This E-mail Already Exists',0);
								return false;									
							}
							else
							{
								err4.hide();
								document.profile_list.submit();;
								return true;
							}
						}
				  });
                }
            });
    }
	
	var handleValidation5 = function() {
        // for more info visit the official plugin documentation: 
            // http://docs.jquery.com/Plugins/Validation

            var form5 = $('#company_edit');
            var error5 = $('.alert-error', form5);
			var err5 = $('.alert-error1', form5);
            var success5 = $('.alert-success', form5);

            form5.validate({
                errorElement: 'span', //default input error message container
                errorClass: 'help-inline', // default input error message class
                focusInvalid: false, // do not focus the last invalid input
                ignore: "",
                rules: {
                    "pval[name]": {
                        required: true
                    },
					"pval[address]": {
                        required: true
                    },
					"pval[city]": {
                        required: true
                    },
					"pval[state]": {
                        required: true
                    },
					"pval[zipcode]": {
                        required: true,
                    },
					"pval[country]": {
                        required: true
                    },
					"pval[website]": {
                        required: true
                    },
					"pval[mobile]": {
                        required: true
						
                    },
					"pval[ein]": {
                        required: true
                    },
					"pval[description]": {
                        required: true
                    },
					"pval[legal_formation]": {
                        required: true
                    },
					"pval[specific_business_model]": {
                        required: true
                    },
					"pval[no_of_supplier_relationship]": {
                        required: true
                    },
					"pval[no_of_buyer_relationship]": {
                        required: true
                    },
					
					"pval[key_supply_chain_partners]": {
                        required: true
                    },
					
					"pval[no_of_strategic_relationship]": {
                        required: true
                    },
					
					"pval[key_strategic_relationship]": {
                        required: true
                    },
					"pval[no_of_board_advisors]": {
                        required: true
                    },
					"pval[no_of_board_directors]": {
                        required: true
                    },
					"pval[annual_growth]": {
                        required: true
                    },
					"pval[funding_goal]": {
                        required: true
                    }
					
                },
				
				
                invalidHandler: function (event, validator) { //display error alert on form submit              
                    success5.hide();
                    error5.show();
                    App.scrollTo(error5, -200);
                },

                highlight: function (element) { // hightlight error inputs
                    $(element)
                        .closest('.help-inline').removeClass('ok'); // display OK icon
                    $(element)
                        .closest('.control-group').removeClass('success').addClass('error'); // set error class to the control group
                },

                unhighlight: function (element) { // revert the change done by hightlight
                    $(element)
                        .closest('.control-group').removeClass('error'); // set error class to the control group
                },

                success: function (label) {
                    label
                    .addClass('valid').addClass('help-inline ok') // mark the current input as valid and display OK icon
                    .closest('.control-group').removeClass('error').addClass('success'); // set success class to the control group
                },

                submitHandler: function (form) {
                   var name = jQuery('[id="name"]').val();
				  /* var address = jQuery('[id="name"]').val();
				   var city = jQuery('[id="name"]').val();
				   var state = jQuery('[id="name"]').val();
				   var zipcode = jQuery('[id="name"]').val();
				   var country = jQuery('[id="name"]').val();*/
				   var id = jQuery('[id="cid"]').val();
				  
					$.ajax({
					   type: "POST",
					   url: "company_edit.php",
					   data:{
							type : "exists",
							"name": name,
							"id": id,
							mod : "Ajax"
					   },
					   success: function(msg)
					   {
							if(msg>=1)
							{
								success5.hide();
								error5.hide();
								//err5.show();
								show_productStatus('Company Name Already Exists',0);
								return false;									
							}
							else
							{
								err5.hide();
								document.company_edit.submit();;
								return true;
							}
						}
				  });
                }
            });
    }
	
	
	var handleValidation6 = function() {
        // for more info visit the official plugin documentation: 
            // http://docs.jquery.com/Plugins/Validation

            var form6 = $('#category_frm');
            var error6 = $('.alert-error', form6);
			var err6 = $('.alert-error1', form6);
            var success6 = $('.alert-success', form6);

            form6.validate({
                errorElement: 'span', //default input error message container
                errorClass: 'help-inline', // default input error message class
                focusInvalid: false, // do not focus the last invalid input
                ignore: "",
                rules: {
                    "pval[category]": {
                        required: true
                    },
					
                },
				messages: {
					  "pval[title]": { 
							  required: "Please Enter Category"
							  },
					
				},
				
                invalidHandler: function (event, validator) { //display error alert on form submit              
                    success6.hide();
                    error6.show();
                    App.scrollTo(error6, -200);
                },

                highlight: function (element) { // hightlight error inputs
                    $(element)
                        .closest('.help-inline').removeClass('ok'); // display OK icon
                    $(element)
                        .closest('.control-group').removeClass('success').addClass('error'); // set error class to the control group
                },

                unhighlight: function (element) { // revert the change done by hightlight
                    $(element)
                        .closest('.control-group').removeClass('error'); // set error class to the control group
                },

                success: function (label) {
                    label
                        .addClass('valid').addClass('help-inline ok') // mark the current input as valid and display OK icon
                    .closest('.control-group').removeClass('error').addClass('success'); // set success class to the control group
                },

                submitHandler: function (form) {
                   var title = jQuery('[id="title"]').val();
				   var id = jQuery('[id="id"]').val();
				  
					$.ajax({
					   type: "POST",
					   url: "blog.php",
					   data:{
							type : "exists",
							"title": title,
							"id": id,
							mod : "Ajax"
					   },
					   success: function(msg)
					   {
							if(msg>=1)
							{
								success6.hide();
								error6.hide();
								err6.show();
								return false;									
							}
							else
							{
								err6.hide();
								document.category.submit();;
								return true;
							}
						}
				  });
                }
            });
    }
	
	var handleValidation7 = function() {
        // for more info visit the official plugin documentation: 
            // http://docs.jquery.com/Plugins/Validation

            var form7 = $('#estore_frm');
            var error7 = $('.alert-error', form7);
			var err7 = $('.alert-error1', form7);
            var success7 = $('.alert-success', form7);

            form7.validate({
                errorElement: 'span', //default input error message container
                errorClass: 'help-inline', // default input error message class
                focusInvalid: false, // do not focus the last invalid input
                ignore: "",
                rules: {
                    "pval[product_name]": {
                        required: true
                    },
					"pval[company_brand]": {
                        required: true
                    },
					"pval[price]": {
                        required: true, number:true
                    },
					"pval[available]": {
                        required: true,number:true
                    }
					
                },
				messages: {
					 "pval[product_name]": { 
							  required: "Please Enter Product Name"
							  },
					"pval[company_brand]": { 
							  required: "Please Enter Brand"
							  },
					"pval[price]": { 
							  required: "Please Enter Price"
							  },
					"pval[available]": { 
							  required: "Please Enter Stock Availability"
							  },
					
				},
				
                invalidHandler: function (event, validator) { //display error alert on form submit              
                    success7.hide();
                    error7.show();
                    App.scrollTo(error7, -200);
                },

                highlight: function (element) { // hightlight error inputs
                    $(element)
                        .closest('.help-inline').removeClass('ok'); // display OK icon
                    $(element)
                        .closest('.control-group').removeClass('success').addClass('error'); // set error class to the control group
                },

                unhighlight: function (element) { // revert the change done by hightlight
                    $(element)
                        .closest('.control-group').removeClass('error'); // set error class to the control group
                },

                success: function (label) {
                    label
                        .addClass('valid').addClass('help-inline ok') // mark the current input as valid and display OK icon
                    .closest('.control-group').removeClass('error').addClass('success'); // set success class to the control group
                },

                submitHandler: function (form) {
                   var title = jQuery('[id="title"]').val();
				   var id = jQuery('[id="id"]').val();
				  
					$.ajax({
					   type: "POST",
					   url: "blog.php",
					   data:{
							type : "exists",
							"title": title,
							"id": id,
							mod : "Ajax"
					   },
					   success: function(msg)
					   {
							if(msg>=1)
							{
								success7.hide();
								error7.hide();
								err7.show();
								return false;									
							}
							else
							{
								err7.hide();
								document.estore.submit();;
								return true;
							}
						}
				  });
                }
            });
    }
	
	
	var handleWysihtml5 = function() {
        if (!jQuery().wysihtml5) {
            
            return;
        }

        if ($('.wysihtml5').size() > 0) {
            $('.wysihtml5').wysihtml5({
                "stylesheets": ["assets/plugins/bootstrap-wysihtml5/wysiwyg-color.css"]
            });
        }
    }

    return {
        //main function to initiate the module
        init: function () {
			
            handleWysihtml5();
            handleValidation1();
            handleValidation2();
			handleValidation3();
			handleValidation4();
			handleValidation5();
			handleValidation6();
			handleValidation7();
        }

    };

}();