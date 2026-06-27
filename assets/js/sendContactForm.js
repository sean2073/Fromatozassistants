console.log("in js file");


function sendContactForm() {
    console.log("about to perform sendContactForm() function");
    var valid;	
    valid = validateEmail();
    console.log("the email address is " + valid);
     if(valid) {

    $.ajax({
        url: "https://www.mtolivebaptistchurch.net/Fromatozassistants/assets/php/phpmail.php",
        data: 'name= ' + $("#nameInput").val() + 
              '&userEmail-address= ' +  $("#emailInput").val() + 
              '&company-name= ' + $("#companyName").val() + 
              '&services= ' + $("#servicesInput").val() +
              '&role= ' + $("#selectRole").val() +
              '&help= ' + $("#helpTextarea").val(),
        method: 'POST',
        success: function (data) {
            $("#emailError").html(data);
            $("form").trigger("reset");
            // console.log(data);
            alert("Message sent!");
            console.log("Everything was successful");
        },
        error: function (err) {
            $("#emailError").html("Error Sending Emeil!");
            console.log(err);
        }
    })
    } else {
        console.log("email address is invalid");
    }
}

function validateEmail() {
    var valid = true;
    //if (!$("#emailInput").val().match(/^([\w-\.]+@([\w-]+\.)+[\w-]{2,4})?$/)) {
        if (!$("#emailInput").val().match(/^([a-zA-Z0-9_.+-])+\@(([a-zA-Z0-9-])+\.)+([a-zA-Z0-9]{2,4})+$/)) {

       // var regex = /^([a-zA-Z0-9_.+-])+\@(([a-zA-Z0-9-])+\.)+([a-zA-Z0-9]{2,4})+$/;
        $("#emailError").html(" * Invalid Email Address!  *");
        $("#emailError").css({
            'background-color': '#e9f1f162',
            'color': 'red',
            'font-weight': 'bold' });
       
        valid = false;
    }
   
    return valid;
}
