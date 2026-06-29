document.querySelector("form").addEventListener("submit", function(event){

    let phone = document.getElementsByName("phone")[0].value;

    // Phone number validation
    if(!/^\d{10}$/.test(phone)){
        alert("Phone number must be exactly 10 digits.");
        event.preventDefault();
        return;
    }

    // Confirmation popup
    let confirmSubmit = confirm("Are you sure you want to submit this complaint?");

    if(!confirmSubmit){
        event.preventDefault();
    }

});