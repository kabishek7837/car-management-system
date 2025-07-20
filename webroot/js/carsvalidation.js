// Document is ready
$(document).ready(function (e) {
    let count = 0;

// Validate Username
$("#usercheck").hide();
let usernameError = true;
$("#name").keyup(function () {
	validateUsername();
});



function validateUsername() {
	let usernameValue = $("#name").val();
	if (usernameValue.length == "") {
	$("#usercheck").show();
    count=1;
    usernameError = false;
	return false;
	} else if (usernameValue.length < 3 || usernameValue.length > 10) {
	$("#usercheck").show();
	$("#usercheck").html("**length of username must be between 3 and 10");
    count=1;
    usernameError = false;
	return false;
    
	} else {
	$("#usercheck").hide();
	}
}


// Validate Username
$("#descriptioncheck").hide();
let descriptionError = true;
$("#description").keyup(function () {
	validateDescription();
});



function validateDescription() {
	let descriptionValue = $("#description").val();
	if (descriptionValue.length == "") {
	$("#descriptioncheck").show();
    count=1;
    descriptionError = false;
	return false;
	} else if (descriptionValue.length < 3 || descriptionValue.length > 10) {
	$("#descriptioncheck").show();
	$("#descriptioncheck").html("**length of username must be between 3 and 10");
    count=1;
    descriptionError = false;
	return false;
    
	} else {
	$("#descriptioncheck").hide();
	}
}



// Validate Username
$("#brandcheck").hide();
let brandError = true;
$("#brand").keyup(function () {
	validateBrand();
});



function validateBrand() {
	let brandValue = $("#brand").val();
	if (brandValue.length == "") {
	$("#brandcheck").show();
    count=1;
    brandError = false;
	return false;
	}else {
	$("#brandcheck").hide();
	}
}



// Validate Username
$("#imagecheck").hide();
let imageError = true;
$("#image").keyup(function () {
	validateImage();
});



function validateImage(){
	let imageValue = $("#image").val();
	if (imageValue.length == "") {
	$("#imagecheck").show();
    count=1;
    imageError = false;
	return false;
	} else {
	$("#imagecheck").hide();
	}
}


// Model Validation

$("#modelcheck").hide();
let modelError = true;
$("#model").keyup(function () {
	validateModel();
});

function validateModel() {
	let modelValue = $("#model").val();
	if (modelValue.length == "") {
	$("#modelcheck").show();
    count=1;
    modelError = false;
	return false;
	} else {
	$("#modelcheck").hide();
	}
}


// Validate Username
$("#makecheck").hide();
let makeError = true;
$("#make").keyup(function () {
	validateMake();
});



function validateMake() {
	let makeValue = $("#make").select();
	if (makeValue.length == "") {
	$("#makecheck").show();
    count=1;
    makeError = false;
	return false;
	} else {
	$("#makecheck").hide();
	}
}




// // Year

// $("#yearcheck").hide();
// let yearError = true;
// $("#year").keyup(function () {
// 	validateYear();
// });

// function validateYear() {
// 	let yearValue = $("#year").val();
// 	if (yearValue.length == "") {
// 	$("#yearcheck").show();
//     count=1;
//     yearError = false;
// 	return false;
// 	} else {
// 	$("#yearcheck").hide();
// 	}
// }




// Submit button
$("#submitbtn2").click(function () {
	validateUsername();
	validateBrand();
    validateDescription();
	validateImage();
	if (count==1) {
        e.preventdefault(); 
       } 
});
});
