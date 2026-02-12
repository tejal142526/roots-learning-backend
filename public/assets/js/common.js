/*================================================================================================
	No           : 1	
	Purpose      : Common JS functions
	Created By   : Vidhi Desai
	Created On   : 09-06-2022
	Updated On   : 09-06-2022
================================================================================================*/

var data = '';
var base_url = '';
var base_url_image = '';
var uiux = '';

/*================================================================================================
	No           : 2
	Purpose      : Ajax Token
	Created By   : Vidhi Desai
	Created On   : 09-06-2022
	Updated On   : 09-06-2022
================================================================================================*/

var x_csrf_token = $('meta[name="csrf-token"]').attr('content');
$.ajaxSetup({
	headers: {
		'X-CSRF-TOKEN': x_csrf_token
	}
});

/*================================================================================================
	No           : 3
	Purpose      : common function
	Created By   : Vidhi Desai
	Created On   : 09-06-2022
	Updated On   : 09-06-2022
================================================================================================*/

var functions = {
	'notification': function(type,message) {
		try {
			var title = '';
			switch(type) {
				case 'default':
					type = 'default';
					title = '';
					break;
				case 'primary':
					type = 'primary';
					title = '';
					break;
				case 'success':
					type = 'success';
					title = 'Success';
					break;
				case 'danger':
				case 'failed':
				case 'fail':
					type = 'danger';
					title = 'Error';
					break;
				case 'warning':
					type = 'warning';
					title = 'Warning';
					break;
				case 'info':
					type = 'info';
					title = '';
					break;
				case 'dark':
					type = 'dark';
					title = '';
					break;
				default:
					type = 'default';
					title = '';
			}
			$.notify({title:title,message:message},{
				type:type,
				allow_dismiss:true,
				newest_on_top:true ,
				mouse_over:true,
				showProgressbar:false,
				spacing:10,
				timer:2000,
				placement:{
					from:'top',
					align:'right'
				},
				offset:{
					x:30,
					y:30
				},
				delay:1000 ,
				z_index:10000,
				animate:{
					enter:'animated bounce',
					exit:'animated bounce'
				}
			});
		} catch (error) {
			console.log(error);
		}
	},
    'page_reload': function(time = '3000') {
		try {
			setTimeout(function(){ location.reload(); }, time);
		} catch (error) {
			console.log(error);
		}
	},
	'page_redirect': function(url) {
		try {
			window.location = url;
		} catch (error) {
			console.log(error);
		}
	},
	'to_slug': function(id) {
		try {
			var str = document.getElementById(id).value;
			str = str.replace(/[`~!@#$%^&*()_\-+=\[\]{};:'"\\|\/,.<>?\s]/g, ' ').toLowerCase();
			str = str.replace(/^\s+|\s+$/gm,'');
			str = str.replace(/\s+/g, '-');
			document.getElementById(id+'slug').value = str;
		} catch (error) {
			console.log(error);
		}
	},
	'nullchk': function(input,type = 'string') {
		var defaultRet = '';
        if(type == 'int') {
            defaultRet = 0;
        }
        return input != null ? input : defaultRet;
	}
}

/*================================================================================================
	No           : 5
	Purpose      : article submit
	Created By   : Vidhi Desai
	Created On   : 09-06-2022
	Updated On   : 09-06-2022
================================================================================================*/

$('#article_form').on('submit', function (e) {
	try {
		e.preventDefault();

		var f = $(this);
		f.parsley().validate();
		if (f.parsley().isValid()) {
			var url = f.attr('action');
			var form_data = f.serializeArray();
			var objIndex = form_data.findIndex((obj => obj.name == 'about_event'));
			if(objIndex != -1){
				form_data[objIndex].value = about_eventEditor.getData();
			}
			var facilitator = form_data.findIndex((obj => obj.name == 'facilitator_description'));
			if(facilitator != -1){
				form_data[facilitator].value = facilitator_descriptionEditor.getData();
			}

			$.ajax({
				url : url,
				type : "POST",
				data : form_data,
				dataType : 'json',
				encode : true,
				beforeSend: function() {
					f.find('.is-invalid').removeClass('is-invalid');
					f.find('button[type=submit]').prop('disabled',true).html('Submiting...');
					f.find('.invalid-feedback').html('').css('display','none');
				},
				complete: function() {
					f.find('button[type=submit]').prop('disabled',false).html('Submit');
				},
				success: function(value, textStatus, xhr) {
					console.log(xhr.status);
					if(xhr.status == 200) {
						if(value.status == 'success') {
							functions.page_redirect(value.redirect);
							functions.notification('success',value.message);
						} else {
							var i = 1;
							f.find('button[type=submit]').prop('disabled',false).html('Submit');
							$.each(value.errors, function(key, value) {
								$('.invalid-feedback.'+key+'-error').html(value).css('display','block');
								$('#' + key).addClass('is-invalid');
								if(i == 1) {
									$('#' + key).focus();
								}
								i++;
							});
							functions.notification('failed',value.message);
						}
					} else {
						functions.notification('failed','Something went wrong! Try again later!');
					}
				},
				error: function(xhr, ajaxOptions, thrownError) {
					f.find('button[type=submit]').prop('disabled',false).html('Submit');
					functions.notification('failed','Something went wrong! Try again later!');
					console.log(thrownError + "\r\n" + xhr.statusText + "\r\n" + xhr.status + "\r\n" + xhr.responseText);
				}
			});
		} else {
			e.preventDefault();
		}
	} catch (error) {
		console.log(error);
	}
});

/*================================================================================================
	No           : 6
	Purpose      : article delete
	Created By   : Vidhi Desai
	Created On   : 08-07-2022
	Updated On   : 08-07-2022
================================================================================================*/
$('.delete-article').on('click', function (e) {
	var f = $(this);
	var url = f.attr('data-action');
	
	swal({
		title: "Are you sure?",
		text: "Once deleted, you will not be able to recover this Events!",
		icon: "warning",
		buttons: true,
		dangerMode: true,
	}).then((willDelete) => {
		if (willDelete) {
			$.ajax({
				url : url,
				type : "delete",
				dataType : 'json',
				encode : true,
				beforeSend: function() {
					f.prop('disabled',true).html('Deleting...');
				},
				complete: function() {
					f.prop('disabled',false).html('Delete');
				},
				success: function(value, textStatus, xhr) {
					if(xhr.status == 200) {
						if(value.status == 'success') {
							f.closest('tr').remove();
							swal("Events has been deleted!", {
								icon: "success",
							}).then(() => {
								location.reload();
							});
						} else {
							swal("Error", value.message, "error");
						}
					} else {
						swal("Error", "Something went wrong! Try again later!", "error");
					}
				},
				error: function(xhr, ajaxOptions, thrownError) {
					f.find('button[type=submit]').prop('disabled',false).html('Submit');
					swal("Error", "Something went wrong! Try again later!", "error");
					console.log(thrownError + "\r\n" + xhr.statusText + "\r\n" + xhr.status + "\r\n" + xhr.responseText);
				}
			});
		} else {
			swal("Your Events is safe!");
		}
	})
});

/*================================================================================================
	No           : 7
	Purpose      : change status Enable/Disable
	Created By   : Vidhi Desai
	Created On   : 11-07-2022
	Updated On   : 11-07-2022
================================================================================================*/

$(document).on("change","input[data-input='statuscheck']", function() {
	try {
	    var checkbox = $(this);
	    var url = checkbox.data('url');
	    var id = checkbox.val();
	    var checked = (checkbox.prop('checked') == true) ? '1' : '2';
	    data = {"checked":checked};

	    $.ajax({
	        type: 'POST',
	        url : url,
	        datatype: 'JSON',
	        contentType: 'application/json',
	        data: JSON.stringify(data),
			beforeSend: function() {
				checkbox.prop('disabled',true);
			},
			complete: function() {
				checkbox.prop('disabled',false);
			},
	        success: function(value){
				if(value.status == 'success') {
					if(checked == true) {
		        		checkbox.closest('.switch').find('span.switch-state').removeClass('bg-danger').addClass('bg-success');
		        	} else {
		        		checkbox.closest('.switch').find('span.switch-state').removeClass('bg-success').addClass('bg-danger');
		        	}
		        	functions.notification('success',value.message);
		        } else {
		        	if(checked == true) {
		        		checkbox.prop('checked', false);
		        	} else {
		        		checkbox.prop('checked', true);
		        	}
		        	functions.notification('failed',value.message);
		        }
	        },
			error: function(xhr, ajaxOptions, thrownError) {
				checkbox.prop('disabled',false);
				functions.notification('failed', "Something went wrong! Try again later!");
				console.log(thrownError + "\r\n" + xhr.statusText + "\r\n" + xhr.status + "\r\n" + xhr.responseText);
			}
	    });
	} catch (error) {
		console.log(error);
	}
});

/*================================================================================================
	No           : 8
	Purpose      : key highlight delete
	Created By   : Vidhi Desai
	Created On   : 22-02-2024
	Updated On   : 22-02-2024
================================================================================================*/
$('.delete-article2').on('click', function (e) {
	var f = $(this);
	var url = f.attr('data-action');
	
	swal({
		title: "Are you sure?",
		text: "Once deleted, you will not be able to recover this Blog",
		icon: "warning",
		buttons: true,
		dangerMode: true,
	}).then((willDelete) => {
		if (willDelete) {
			$.ajax({
				url : url,
				type : "delete",
				dataType : 'json',
				encode : true,
				beforeSend: function() {
					f.prop('disabled',true).html('Deleting...');
				},
				complete: function() {
					f.prop('disabled',false).html('Delete');
				},
				success: function(value, textStatus, xhr) {
					if(xhr.status == 200) {
						if(value.status == 'success') {
							f.closest('tr').remove();
							swal("Blog has been deleted!", {
								icon: "success",
							}).then(() => {
								location.reload();
							});
						} else {
							swal("Error", value.message, "error");
						}
					} else {
						swal("Error", "Something went wrong! Try again later!", "error");
					}
				},
				error: function(xhr, ajaxOptions, thrownError) {
					f.find('button[type=submit]').prop('disabled',false).html('Submit');
					swal("Error", "Something went wrong! Try again later!", "error");
					console.log(thrownError + "\r\n" + xhr.statusText + "\r\n" + xhr.status + "\r\n" + xhr.responseText);
				}
			});
		} else {
			swal("Your Blog is safe!");
		}
	})
});

/*================================================================================================
	No           : 9
	Purpose      : Event Gallery delete
	Created By   : Vidhi Desai
	Created On   : 22-02-2024
	Updated On   : 22-02-2024
================================================================================================*/
$('.delete-article3').on('click', function (e) {
	var f = $(this);
	var url = f.attr('data-action');
	
	swal({
		title: "Are you sure?",
		text: "Once deleted, you will not be able to recover this Banner!",
		icon: "warning",
		buttons: true,
		dangerMode: true,
	}).then((willDelete) => {
		if (willDelete) {
			$.ajax({
				url : url,
				type : "delete",
				dataType : 'json',
				encode : true,
				beforeSend: function() {
					f.prop('disabled',true).html('Deleting...');
				},
				complete: function() {
					f.prop('disabled',false).html('Delete');
				},
				success: function(value, textStatus, xhr) {
					if(xhr.status == 200) {
						if(value.status == 'success') {
							f.closest('tr').remove();
							swal("Banner has been deleted!", {
								icon: "success",
							}).then(() => {
								location.reload();
							});
						} else {
							swal("Error", value.message, "error");
						}
					} else {
						swal("Error", "Something went wrong! Try again later!", "error");
					}
				},
				error: function(xhr, ajaxOptions, thrownError) {
					f.find('button[type=submit]').prop('disabled',false).html('Submit');
					swal("Error", "Something went wrong! Try again later!", "error");
					console.log(thrownError + "\r\n" + xhr.statusText + "\r\n" + xhr.status + "\r\n" + xhr.responseText);
				}
			});
		} else {
			swal("Your Banner is safe!");
		}
	})
});


/*================================================================================================
	No           : 10
	Purpose      : Skills 
	Created By   : Vidhi Desai
	Created On   : 22-02-2024
	Updated On   : 22-02-2024
================================================================================================*/

$('#skills_form').on('submit', function (e) {
	try {
		e.preventDefault();

		var f = $(this);
		f.parsley().validate();
		if (f.parsley().isValid()) {
			var url = f.attr('action');
			var form_data = f.serializeArray();
			$.ajax({
				url : url,
				type : "POST",
				data : form_data,
				dataType : 'json',
				encode : true,
				beforeSend: function() {
					f.find('.is-invalid').removeClass('is-invalid');
					f.find('button[type=submit]').prop('disabled',true).html('Submiting...');
					f.find('.invalid-feedback').html('').css('display','none');
				},
				complete: function() {
					f.find('button[type=submit]').prop('disabled',false).html('Submit');
				},
				success: function(value, textStatus, xhr) {
					console.log(xhr.status);
					if(xhr.status == 200) {
						if(value.status == 'success') {
							functions.page_redirect(value.redirect);
							functions.notification('success',value.message);
						} else {
							var i = 1;
							f.find('button[type=submit]').prop('disabled',false).html('Submit');
							$.each(value.errors, function(key, value) {
								$('.invalid-feedback.'+key+'-error').html(value).css('display','block');
								$('#' + key).addClass('is-invalid');
								if(i == 1) {
									$('#' + key).focus();
								}
								i++;
							});
							functions.notification('failed',value.message);
						}
					} else {
						functions.notification('failed','Something went wrong! Try again later!');
					}
				},
				error: function(xhr, ajaxOptions, thrownError) {
					f.find('button[type=submit]').prop('disabled',false).html('Submit');
					functions.notification('failed','Something went wrong! Try again later!');
					console.log(thrownError + "\r\n" + xhr.statusText + "\r\n" + xhr.status + "\r\n" + xhr.responseText);
				}
			});
		} else {
			e.preventDefault();
		}
	} catch (error) {
		console.log(error);
	}
});

/*================================================================================================
	No           : 11
	Purpose      : Skills Assessment delete
	Created By   : Vidhi Desai
	Created On   : 22-02-2024
	Updated On   : 22-02-2024
================================================================================================*/
$('.delete-skill').on('click', function (e) {
	var f = $(this);
	var url = f.attr('data-action');
	
	swal({
		title: "Are you sure?",
		text: "Once deleted, you will not be able to recover this Assessment!",
		icon: "warning",
		buttons: true,
		dangerMode: true,
	}).then((willDelete) => {
		if (willDelete) {
			$.ajax({
				url : url,
				type : "delete",
				dataType : 'json',
				encode : true,
				beforeSend: function() {
					f.prop('disabled',true).html('Deleting...');
				},
				complete: function() {
					f.prop('disabled',false).html('Delete');
				},
				success: function(value, textStatus, xhr) {
					if(xhr.status == 200) {
						if(value.status == 'success') {
							f.closest('tr').remove();
							swal("Assessment has been deleted!", {
								icon: "success",
							}).then(() => {
								location.reload();
							});
						} else {
							swal("Error", value.message, "error");
						}
					} else {
						swal("Error", "Something went wrong! Try again later!", "error");
					}
				},
				error: function(xhr, ajaxOptions, thrownError) {
					f.find('button[type=submit]').prop('disabled',false).html('Submit');
					swal("Error", "Something went wrong! Try again later!", "error");
					console.log(thrownError + "\r\n" + xhr.statusText + "\r\n" + xhr.status + "\r\n" + xhr.responseText);
				}
			});
		} else {
			swal("Your Assessment is safe!");
		}
	})
});


/*================================================================================================
	No           : 12
	Purpose      : ABout Us submit
	Created By   : Vidhi Desai
	Created On   : 02-12-2024
	Updated On   : 02-12-2024
================================================================================================*/

$('#about-us').on('submit', function (e) {
	try {
		e.preventDefault();

		var f = $(this);
		f.parsley().validate();
		if (f.parsley().isValid()) {
			var url = f.attr('action');
			var form_data = f.serializeArray();
			

			$.ajax({
				url : url,
				type : "POST",
				data : form_data,
				dataType : 'json',
				encode : true,
				beforeSend: function() {
					f.find('.is-invalid').removeClass('is-invalid');
					f.find('button[type=submit]').prop('disabled',true).html('Submiting...');
					f.find('.invalid-feedback').html('').css('display','none');
				},
				complete: function() {
					f.find('button[type=submit]').prop('disabled',false).html('Submit');
				},
				success: function(value, textStatus, xhr) {
					console.log(xhr.status);
					if(xhr.status == 200) {
						if(value.status == 'success') {
							functions.page_redirect(value.redirect);
							functions.notification('success',value.message);
						} else {
							var i = 1;
							f.find('button[type=submit]').prop('disabled',false).html('Submit');
							$.each(value.errors, function(key, value) {
								$('.invalid-feedback.'+key+'-error').html(value).css('display','block');
								$('#' + key).addClass('is-invalid');
								if(i == 1) {
									$('#' + key).focus();
								}
								i++;
							});
							functions.notification('failed',value.message);
						}
					} else {
						functions.notification('failed','Something went wrong! Try again later!');
					}
				},
				error: function(xhr, ajaxOptions, thrownError) {
					f.find('button[type=submit]').prop('disabled',false).html('Submit');
					functions.notification('failed','Something went wrong! Try again later!');
					console.log(thrownError + "\r\n" + xhr.statusText + "\r\n" + xhr.status + "\r\n" + xhr.responseText);
				}
			});
		} else {
			e.preventDefault();
		}
	} catch (error) {
		console.log(error);
	}
});

/*================================================================================================
	No           : 13
	Purpose      : ABout Us delete
	Created By   : Vidhi Desai
	Created On   : 02-12-2024
	Updated On   : 02-12-2024
================================================================================================*/

$('.delete-about').on('click', function (e) {
	var f = $(this);
	var url = f.attr('data-action');
	
	swal({
		title: "Are you sure?",
		text: "Once deleted, you will not be able to recover this Banner!",
		icon: "warning",
		buttons: true,
		dangerMode: true,
	}).then((willDelete) => {
		if (willDelete) {
			$.ajax({
				url : url,
				type : "delete",
				dataType : 'json',
				encode : true,
				beforeSend: function() {
					f.prop('disabled',true).html('Deleting...');
				},
				complete: function() {
					f.prop('disabled',false).html('Delete');
				},
				success: function(value, textStatus, xhr) {
					if(xhr.status == 200) {
						if(value.status == 'success') {
							f.closest('tr').remove();
							swal("Banner has been deleted!", {
								icon: "success",
							}).then(() => {
								location.reload();
							});
						} else {
							swal("Error", value.message, "error");
						}
					} else {
						swal("Error", "Something went wrong! Try again later!", "error");
					}
				},
				error: function(xhr, ajaxOptions, thrownError) {
					f.find('button[type=submit]').prop('disabled',false).html('Submit');
					swal("Error", "Something went wrong! Try again later!", "error");
					console.log(thrownError + "\r\n" + xhr.statusText + "\r\n" + xhr.status + "\r\n" + xhr.responseText);
				}
			});
		} else {
			swal("Your Banner is safe!");
		}
	})
});

/*================================================================================================
	No           : 14
	Purpose      : ABout Us submit
	Created By   : Vidhi Desai
	Created On   : 02-12-2024
	Updated On   : 02-12-2024
================================================================================================*/

$('#contact_form').on('submit', function (e) {
	try {
		e.preventDefault();

		var f = $(this);
		f.parsley().validate();
		if (f.parsley().isValid()) {
			var url = f.attr('action');
			var form_data = f.serializeArray();
			

			$.ajax({
				url : url,
				type : "POST",
				data : form_data,
				dataType : 'json',
				encode : true,
				beforeSend: function() {
					f.find('.is-invalid').removeClass('is-invalid');
					f.find('button[type=submit]').prop('disabled',true).html('Submiting...');
					f.find('.invalid-feedback').html('').css('display','none');
				},
				complete: function() {
					f.find('button[type=submit]').prop('disabled',false).html('Submit');
				},
				success: function(value, textStatus, xhr) {
					console.log(xhr.status);
					if(xhr.status == 200) {
						if(value.status == 'success') {
							functions.page_redirect(value.redirect);
							functions.notification('success',value.message);
						} else {
							var i = 1;
							f.find('button[type=submit]').prop('disabled',false).html('Submit');
							$.each(value.errors, function(key, value) {
								$('.invalid-feedback.'+key+'-error').html(value).css('display','block');
								$('#' + key).addClass('is-invalid');
								if(i == 1) {
									$('#' + key).focus();
								}
								i++;
							});
							functions.notification('failed',value.message);
						}
					} else {
						functions.notification('failed','Something went wrong! Try again later!');
					}
				},
				error: function(xhr, ajaxOptions, thrownError) {
					f.find('button[type=submit]').prop('disabled',false).html('Submit');
					functions.notification('failed','Something went wrong! Try again later!');
					console.log(thrownError + "\r\n" + xhr.statusText + "\r\n" + xhr.status + "\r\n" + xhr.responseText);
				}
			});
		} else {
			e.preventDefault();
		}
	} catch (error) {
		console.log(error);
	}
});

/*================================================================================================
	No           : 15
	Purpose      : ABout Us delete
	Created By   : Vidhi Desai
	Created On   : 02-12-2024
	Updated On   : 02-12-2024
================================================================================================*/

$('.delete-contact1').on('click', function (e) {
	var f = $(this);
	var url = f.attr('data-action');
	
	swal({
		title: "Are you sure?",
		text: "Once deleted, you will not be able to recover this Banner!",
		icon: "warning",
		buttons: true,
		dangerMode: true,
	}).then((willDelete) => {
		if (willDelete) {
			$.ajax({
				url : url,
				type : "delete",
				dataType : 'json',
				encode : true,
				beforeSend: function() {
					f.prop('disabled',true).html('Deleting...');
				},
				complete: function() {
					f.prop('disabled',false).html('Delete');
				},
				success: function(value, textStatus, xhr) {
					if(xhr.status == 200) {
						if(value.status == 'success') {
							f.closest('tr').remove();
							swal("Banner has been deleted!", {
								icon: "success",
							}).then(() => {
								location.reload();
							});
						} else {
							swal("Error", value.message, "error");
						}
					} else {
						swal("Error", "Something went wrong! Try again later!", "error");
					}
				},
				error: function(xhr, ajaxOptions, thrownError) {
					f.find('button[type=submit]').prop('disabled',false).html('Submit');
					swal("Error", "Something went wrong! Try again later!", "error");
					console.log(thrownError + "\r\n" + xhr.statusText + "\r\n" + xhr.status + "\r\n" + xhr.responseText);
				}
			});
		} else {
			swal("Your Banner is safe!");
		}
	})
});

/*================================================================================================
	No           : 16
	Purpose      : ABout Us submit
	Created By   : Vidhi Desai
	Created On   : 02-12-2024
	Updated On   : 02-12-2024
================================================================================================*/

$('#resource_form').on('submit', function (e) {
	try {
		e.preventDefault();

		var f = $(this);
		f.parsley().validate();
		if (f.parsley().isValid()) {
			var url = f.attr('action');
			var form_data = f.serializeArray();
			

			$.ajax({
				url : url,
				type : "POST",
				data : form_data,
				dataType : 'json',
				encode : true,
				beforeSend: function() {
					f.find('.is-invalid').removeClass('is-invalid');
					f.find('button[type=submit]').prop('disabled',true).html('Submiting...');
					f.find('.invalid-feedback').html('').css('display','none');
				},
				complete: function() {
					f.find('button[type=submit]').prop('disabled',false).html('Submit');
				},
				success: function(value, textStatus, xhr) {
					console.log(xhr.status);
					if(xhr.status == 200) {
						if(value.status == 'success') {
							functions.page_redirect(value.redirect);
							functions.notification('success',value.message);
						} else {
							var i = 1;
							f.find('button[type=submit]').prop('disabled',false).html('Submit');
							$.each(value.errors, function(key, value) {
								$('.invalid-feedback.'+key+'-error').html(value).css('display','block');
								$('#' + key).addClass('is-invalid');
								if(i == 1) {
									$('#' + key).focus();
								}
								i++;
							});
							functions.notification('failed',value.message);
						}
					} else {
						functions.notification('failed','Something went wrong! Try again later!');
					}
				},
				error: function(xhr, ajaxOptions, thrownError) {
					f.find('button[type=submit]').prop('disabled',false).html('Submit');
					functions.notification('failed','Something went wrong! Try again later!');
					console.log(thrownError + "\r\n" + xhr.statusText + "\r\n" + xhr.status + "\r\n" + xhr.responseText);
				}
			});
		} else {
			e.preventDefault();
		}
	} catch (error) {
		console.log(error);
	}
});

/*================================================================================================
	No           : 17
	Purpose      : ABout Us delete
	Created By   : Vidhi Desai
	Created On   : 02-12-2024
	Updated On   : 02-12-2024
================================================================================================*/

$('.delete-resource').on('click', function (e) {
	var f = $(this);
	var url = f.attr('data-action');
	
	swal({
		title: "Are you sure?",
		text: "Once deleted, you will not be able to recover this Banner!",
		icon: "warning",
		buttons: true,
		dangerMode: true,
	}).then((willDelete) => {
		if (willDelete) {
			$.ajax({
				url : url,
				type : "delete",
				dataType : 'json',
				encode : true,
				beforeSend: function() {
					f.prop('disabled',true).html('Deleting...');
				},
				complete: function() {
					f.prop('disabled',false).html('Delete');
				},
				success: function(value, textStatus, xhr) {
					if(xhr.status == 200) {
						if(value.status == 'success') {
							f.closest('tr').remove();
							swal("Banner has been deleted!", {
								icon: "success",
							}).then(() => {
								location.reload();
							});
						} else {
							swal("Error", value.message, "error");
						}
					} else {
						swal("Error", "Something went wrong! Try again later!", "error");
					}
				},
				error: function(xhr, ajaxOptions, thrownError) {
					f.find('button[type=submit]').prop('disabled',false).html('Submit');
					swal("Error", "Something went wrong! Try again later!", "error");
					console.log(thrownError + "\r\n" + xhr.statusText + "\r\n" + xhr.status + "\r\n" + xhr.responseText);
				}
			});
		} else {
			swal("Your Banner is safe!");
		}
	})
});

/*================================================================================================
	No           : 18
	Purpose      : homepage submit
	Created By   : Vidhi Desai
	Created On   : 04-12-2024
	Updated On   : 04-12-2024
================================================================================================*/

$('#homepage').on('submit', function (e) {
	try {
		e.preventDefault();

		var f = $(this);
		f.parsley().validate();
		if (f.parsley().isValid()) {
			var url = f.attr('action');
			var form_data = f.serializeArray();
			

			$.ajax({
				url : url,
				type : "POST",
				data : form_data,
				dataType : 'json',
				encode : true,
				beforeSend: function() {
					f.find('.is-invalid').removeClass('is-invalid');
					f.find('button[type=submit]').prop('disabled',true).html('Submiting...');
					f.find('.invalid-feedback').html('').css('display','none');
				},
				complete: function() {
					f.find('button[type=submit]').prop('disabled',false).html('Submit');
				},
				success: function(value, textStatus, xhr) {
					if(xhr.status == 200) {
						if(value.status == 'success') {
							functions.page_redirect(value.redirect);
							functions.notification('success',value.message);
						} else {
							var i = 1;
							f.find('button[type=submit]').prop('disabled',false).html('Submit');
							$.each(value.errors, function(key, value) {
								$('.invalid-feedback.'+key+'-error').html(value).css('display','block');
								$('#' + key).addClass('is-invalid');
								if(i == 1) {
									$('#' + key).focus();
								}
								i++;
							});
							functions.notification('failed',value.message);
						}
					} else {
						functions.notification('failed','Something went wrong! Try again later!');
					}
				},
				error: function(xhr, ajaxOptions, thrownError) {
					f.find('button[type=submit]').prop('disabled',false).html('Submit');
					functions.notification('failed','Something went wrong! Try again later!');
					console.log(thrownError + "\r\n" + xhr.statusText + "\r\n" + xhr.status + "\r\n" + xhr.responseText);
				}
			});
		} else {
			e.preventDefault();
		}
	} catch (error) {
		console.log(error);
	}
});

/*================================================================================================
	No           : 19
	Purpose      : homepage delete
	Created By   : Vidhi Desai
	Created On   : 04-12-2024
	Updated On   : 04-12-2024
================================================================================================*/

$('.delete-homepage').on('click', function (e) {
	var f = $(this);
	var url = f.attr('data-action');
	
	swal({
		title: "Are you sure?",
		text: "Once deleted, you will not be able to recover this Fields!",
		icon: "warning",
		buttons: true,
		dangerMode: true,
	}).then((willDelete) => {
		if (willDelete) {
			$.ajax({
				url : url,
				type : "delete",
				dataType : 'json',
				encode : true,
				beforeSend: function() {
					f.prop('disabled',true).html('Deleting...');
				},
				complete: function() {
					f.prop('disabled',false).html('Delete');
				},
				success: function(value, textStatus, xhr) {
					if(xhr.status == 200) {
						if(value.status == 'success') {
							f.closest('tr').remove();
							swal("Fields has been deleted!", {
								icon: "success",
							}).then(() => {
								location.reload();
							});
						} else {
							swal("Error", value.message, "error");
						}
					} else {
						swal("Error", "Something went wrong! Try again later!", "error");
					}
				},
				error: function(xhr, ajaxOptions, thrownError) {
					f.find('button[type=submit]').prop('disabled',false).html('Submit');
					swal("Error", "Something went wrong! Try again later!", "error");
					console.log(thrownError + "\r\n" + xhr.statusText + "\r\n" + xhr.status + "\r\n" + xhr.responseText);
				}
			});
		} else {
			swal("Your Fields are safe!");
		}
	})
});

/*================================================================================================
	No           : 20
	Purpose      : upcomingeventmain submit
	Created By   : Vidhi Desai
	Created On   : 04-12-2024
	Updated On   : 04-12-2024
================================================================================================*/

$('#upcomingeventmain').on('submit', function (e) {
	try {
		e.preventDefault();

		var f = $(this);
		f.parsley().validate();
		if (f.parsley().isValid()) {
			var url = f.attr('action');
			var form_data = f.serializeArray();
			

			$.ajax({
				url : url,
				type : "POST",
				data : form_data,
				dataType : 'json',
				encode : true,
				beforeSend: function() {
					f.find('.is-invalid').removeClass('is-invalid');
					f.find('button[type=submit]').prop('disabled',true).html('Submiting...');
					f.find('.invalid-feedback').html('').css('display','none');
				},
				complete: function() {
					f.find('button[type=submit]').prop('disabled',false).html('Submit');
				},
				success: function(value, textStatus, xhr) {
					if(xhr.status == 200) {
						if(value.status == 'success') {
							functions.page_redirect(value.redirect);
							functions.notification('success',value.message);
						} else {
							var i = 1;
							f.find('button[type=submit]').prop('disabled',false).html('Submit');
							$.each(value.errors, function(key, value) {
								$('.invalid-feedback.'+key+'-error').html(value).css('display','block');
								$('#' + key).addClass('is-invalid');
								if(i == 1) {
									$('#' + key).focus();
								}
								i++;
							});
							functions.notification('failed',value.message);
						}
					} else {
						functions.notification('failed','Something went wrong! Try again later!');
					}
				},
				error: function(xhr, ajaxOptions, thrownError) {
					f.find('button[type=submit]').prop('disabled',false).html('Submit');
					functions.notification('failed','Something went wrong! Try again later!');
					console.log(thrownError + "\r\n" + xhr.statusText + "\r\n" + xhr.status + "\r\n" + xhr.responseText);
				}
			});
		} else {
			e.preventDefault();
		}
	} catch (error) {
		console.log(error);
	}
});

/*================================================================================================
	No           : 21
	Purpose      : upcomingeventmain delete
	Created By   : Vidhi Desai
	Created On   : 04-12-2024
	Updated On   : 04-12-2024
================================================================================================*/

$('.delete-upcomingeventmain').on('click', function (e) {
	var f = $(this);
	var url = f.attr('data-action');
	
	swal({
		title: "Are you sure?",
		text: "Once deleted, you will not be able to recover this Fields!",
		icon: "warning",
		buttons: true,
		dangerMode: true,
	}).then((willDelete) => {
		if (willDelete) {
			$.ajax({
				url : url,
				type : "delete",
				dataType : 'json',
				encode : true,
				beforeSend: function() {
					f.prop('disabled',true).html('Deleting...');
				},
				complete: function() {
					f.prop('disabled',false).html('Delete');
				},
				success: function(value, textStatus, xhr) {
					if(xhr.status == 200) {
						if(value.status == 'success') {
							f.closest('tr').remove();
							swal("Banner has been deleted!", {
								icon: "success",
							}).then(() => {
								location.reload();
							});
						} else {
							swal("Error", value.message, "error");
						}
					} else {
						swal("Error", "Something went wrong! Try again later!", "error");
					}
				},
				error: function(xhr, ajaxOptions, thrownError) {
					f.find('button[type=submit]').prop('disabled',false).html('Submit');
					swal("Error", "Something went wrong! Try again later!", "error");
					console.log(thrownError + "\r\n" + xhr.statusText + "\r\n" + xhr.status + "\r\n" + xhr.responseText);
				}
			});
		} else {
			swal("Your Banner is safe!");
		}
	})
});

/*================================================================================================
	No           : 22
	Purpose      : homepagepopup submit
	Created By   : Vidhi Desai
	Created On   : 11-12-2024
	Updated On   : 11-12-2024
================================================================================================*/

$('#homepagepopup-form').on('submit', function (e) {
	try {
		e.preventDefault();

		var f = $(this);
		f.parsley().validate();
		if (f.parsley().isValid()) {
			var url = f.attr('action');
			var form_data = f.serializeArray();
			

			$.ajax({
				url : url,
				type : "POST",
				data : form_data,
				dataType : 'json',
				encode : true,
				beforeSend: function() {
					f.find('.is-invalid').removeClass('is-invalid');
					f.find('button[type=submit]').prop('disabled',true).html('Submiting...');
					f.find('.invalid-feedback').html('').css('display','none');
				},
				complete: function() {
					f.find('button[type=submit]').prop('disabled',false).html('Submit');
				},
				success: function(value, textStatus, xhr) {
					if(xhr.status == 200) {
						if(value.status == 'success') {
							functions.page_redirect(value.redirect);
							functions.notification('success',value.message);
						} else {
							var i = 1;
							f.find('button[type=submit]').prop('disabled',false).html('Submit');
							$.each(value.errors, function(key, value) {
								$('.invalid-feedback.'+key+'-error').html(value).css('display','block');
								$('#' + key).addClass('is-invalid');
								if(i == 1) {
									$('#' + key).focus();
								}
								i++;
							});
							functions.notification('failed',value.message);
						}
					} else {
						functions.notification('failed','Something went wrong! Try again later!');
					}
				},
				error: function(xhr, ajaxOptions, thrownError) {
					f.find('button[type=submit]').prop('disabled',false).html('Submit');
					functions.notification('failed','Something went wrong! Try again later!');
					console.log(thrownError + "\r\n" + xhr.statusText + "\r\n" + xhr.status + "\r\n" + xhr.responseText);
				}
			});
		} else {
			e.preventDefault();
		}
	} catch (error) {
		console.log(error);
	}
});

/*================================================================================================
	No           : 23
	Purpose      : homepagepopup delete
	Created By   : Vidhi Desai
	Created On   : 11-12-2024
	Updated On   : 11-12-2024
================================================================================================*/

$('.delete-homepagepopup').on('click', function (e) {
	var f = $(this);
	var url = f.attr('data-action');
	
	swal({
		title: "Are you sure?",
		text: "Once deleted, you will not be able to recover this URL!",
		icon: "warning",
		buttons: true,
		dangerMode: true,
	}).then((willDelete) => {
		if (willDelete) {
			$.ajax({
				url : url,
				type : "delete",
				dataType : 'json',
				encode : true,
				beforeSend: function() {
					f.prop('disabled',true).html('Deleting...');
				},
				complete: function() {
					f.prop('disabled',false).html('Delete');
				},
				success: function(value, textStatus, xhr) {
					if(xhr.status == 200) {
						if(value.status == 'success') {
							f.closest('tr').remove();
							swal("URL has been deleted!", {
								icon: "success",
							}).then(() => {
								location.reload();
							});
						} else {
							swal("Error", value.message, "error");
						}
					} else {
						swal("Error", "Something went wrong! Try again later!", "error");
					}
				},
				error: function(xhr, ajaxOptions, thrownError) {
					f.find('button[type=submit]').prop('disabled',false).html('Submit');
					swal("Error", "Something went wrong! Try again later!", "error");
					console.log(thrownError + "\r\n" + xhr.statusText + "\r\n" + xhr.status + "\r\n" + xhr.responseText);
				}
			});
		} else {
			swal("Your URL is safe!");
		}
	})
});