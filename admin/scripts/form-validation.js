var FormValidation = function () {

    var handleValidation1 = function() {
        // for more info visit the official plugin documentation: 
            // http://docs.jquery.com/Plugins/Validation

            var form1 = $('#change_password');
            var error1 = $('.alert-error', form1);
            var success1 = $('.alert-success', form1);

            form1.validate({
                errorElement: 'span', //default input error message container
                errorClass: 'help-inline', // default input error message class
                focusInvalid: false, // do not focus the last invalid input
                ignore: "",
                rules: {
                    "pval[password]": {
                        minlength: 6,
                        required: true
                    },
                    confirm_password: {
                        required: true,
						equalTo:"#password"
                    }
                },
				messages: {
					  "pval[password]": { 
							  required: "Please Enter New Password"
							  },
					  "confirm_password": { 
							  required: "Please Enter Confirm Password"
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
					document.change_password.submit();
                    success1.show();
                    error1.hide();
                }
            });
    }

    var handleValidation2 = function() {
        // for more info visit the official plugin documentation: 
        // http://docs.jquery.com/Plugins/Validation
	/**/

            var form2 = $('#general_settings');
            var error2 = $('.alert-error', form2);
            var success2 = $('.alert-success', form2);

            form2.validate({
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
							  },
					  "pval[paypal_payment_type]": { 
							  required: true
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
					  },
					   "pval[paypal_payment_type]": { 
							required: "Please Select Payment Type"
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
                    success2.show();
                    error2.hide();
					document.general_settings.submit();
                }

            });
			
		
    }
	
	 var handleValidation3 = function() {
        // for more info visit the official plugin documentation: 
            // http://docs.jquery.com/Plugins/Validation

            var form3 = $('#student_frm');
            var error3 = $('.alert-error', form3);
            var success3 = $('.alert-success', form3);

            form3.validate({
                errorElement: 'span', //default input error message container
                errorClass: 'help-inline', // default input error message class
                focusInvalid: false, // do not focus the last invalid input
                ignore: "",
                rules: {
                    "pval[username]": {
                        required: true
                    },
					"pval[password]": {
                        minlength: 6,
                        required: true
                    },
					"pval[class]": {
                        required: true
                    },
					"pval[section]": {
                        required: true
                    },
					"pval[email]": { 
						required: true,email: true
					},
					"pval[mobile_no]": {
                        required: true
                    }
                },
				messages: {
					  "pval[username]": { 
							  required: "Please Enter Student Name"
							  },
					  "pval[password]": { 
							  required: "Please Enter New Password"
							  },
					  "pval[class]": { 
							  required: "Please Enter Student Class"
							  },
					  "pval[section]": { 
							  required: "Please Enter Student Section"
							  },
					  "pval[email]": { 
							required: "Please Enter Email Id"
					          },
					  "pval[mobile_no]": { 
							required: "Please Enter Mobile No"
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
                    success3.show();
                    error3.hide();
					document.student.submit();
                }
            });
    }
	
	var handleValidation4 = function() {
        // for more info visit the official plugin documentation: 
            // http://docs.jquery.com/Plugins/Validation

            var form4 = $('#instructor_frm');
            var error4 = $('.alert-error', form4);
            var success4 = $('.alert-success', form4);

            form4.validate({
                errorElement: 'span', //default input error message container
                errorClass: 'help-inline', // default input error message class
                focusInvalid: false, // do not focus the last invalid input
                ignore: "",
                rules: {
                    "pval[username]": {
                        required: true
                    },
					"pval[password]": {
                        minlength: 6,
                        required: true
                    },
					"pval[email]": { 
						required: true,email: true
					},
					"pval[mobile_no]": {
                        required: true
                    }
                },
				messages: {
					  "pval[username]": { 
							  required: "Please Enter Username"
							  },
					  "pval[password]": { 
							  required: "Please Enter New Password"
							  },
					  "pval[email]": { 
							required: "Please Enter Email Id"
					          },
					  "pval[mobile_no]": { 
							  required: "Please Enter Mobile No"
							  },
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
                    success4.show();
                    error4.hide();
					document.instructor.submit();
                }
            });
    }
	
	
	var handleValidation5 = function() {
        // for more info visit the official plugin documentation: 
            // http://docs.jquery.com/Plugins/Validation
             
            var form5 = $('#class_category_frm');
            var error5 = $('.alert-error', form5);
            var success5 = $('.alert-success', form5);

            form5.validate({
                errorElement: 'span', //default input error message container
                errorClass: 'help-inline', // default input error message class
                focusInvalid: false, // do not focus the last invalid input
                ignore: "",
                rules: {
                    "pval[class_category]": {
                        required: true
                    }
                },
				messages: {
					  "pval[class_category]": { 
							  required: "Please Enter Tutor Class Category"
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
                    success5.show();
                    error5.hide();
					document.tutor_category.submit();
                }
            });
    }

	

	var handleWysihtml5 = function() {
        if (!jQuery().wysihtml5) {
            
            return;
        }

        if ($('.wysihtml5').size() > 0) {
            $('.wysihtml5').wysihtml5({
                "stylesheets": ["plugins/bootstrap-wysihtml5/wysiwyg-color.css"]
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
			$('#form_2_select2').select2({
				placeholder: "Select an Option",
                allowClear: true
            });
        }

    };

}();