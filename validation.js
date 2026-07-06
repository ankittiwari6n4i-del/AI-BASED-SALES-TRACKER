function validateRegisterForm(){

    let fullName = document.getElementById("full_name").value.trim();
    let mobile = document.getElementById("mobile").value.trim();
    let password = document.getElementById("password").value;
    let confirmPassword = document.getElementById("confirm_password").value;

    if(fullName.length < 3){
        alert("Full Name must be at least 3 characters.");
        return false;
    }

    if(!/^[0-9]{10}$/.test(mobile)){
        alert("Enter a valid 10-digit mobile number.");
        return false;
    }

    if(password.length < 6){
        alert("Password must be at least 6 characters.");
        return false;
    }

    if(password !== confirmPassword){
        alert("Passwords do not match.");
        return false;
    }

    return true;
}