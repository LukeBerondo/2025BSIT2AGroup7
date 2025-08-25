function validateSignup() {
    let name = document.getElementById('signupName').value.trim();
    let email = document.getElementById('signupEmail').value.trim();
    let password = document.getElementById('signupPassword').value.trim();
    let confirmpass = document.getElementById('signupConfirmPassword').value.trim();
    let emailcheck = new RegExp("@");

    let isValid = true;

        if (name.length < 3) {
            document.getElementById('condition').innerHTML="Name must be more than 3 characters";
            isValid = false;
        }
        else {
            document.getElementById('condition').innerHTML="";
        }
        
        if (!emailcheck.test(email))  {
            document.getElementById('condition1').innerHTML = "Invalid email format";
            isValid = false;
        }
        else {
            document.getElementById('condition1').innerHTML="";
        }

        if (password !== confirmpass || password == "") {
            document.getElementById('condition2').innerHTML="Please input correct password";
            isValid = false;
        }
        else {
            document.getElementById('condition2').innerHTML="";
        }

        if (isValid) {
        let users = JSON.parse(localStorage.getItem("users") || "[]");
        users.push({ name, email, password });
        localStorage.setItem("users", JSON.stringify(users));
        localStorage.setItem("loggedInUser", name);
        localStorage.setItem("loggedInUserEmail", email);
        window.location.replace("home.php");
        }
    }
    
    function validateLogin() {
        let name = document.getElementById('loginName').value.trim();
        let password = document.getElementById('loginPassword').value.trim();
        let loggedUser = null;
        let users = JSON.parse(localStorage.getItem("users") || "[]");

        for (let i=0;i<users.length;i++) {
            if (users[i].name === name && users[i].password === password) {
            loggedUser = users[i];
            break;
            }
        }

        if (!loggedUser) {
            document.getElementById('logcondition').innerHTML="Name or password is incorrect";
        }
        else {
            document.getElementById('logcondition').innerHTML="";
            localStorage.setItem("loggedInUser", loggedUser.name);
            localStorage.setItem("loggedInUserEmail", loggedUser.email);
            window.location.replace("home.php");
        }

    }

function validateAdminLogin() {
    let name = document.getElementById('adminName').value.trim();
    let password = document.getElementById('adminPassword').value.trim();

    if (name === "admin" && password === "12345") {
        localStorage.setItem("loggedInUser", name);
        window.location.replace("adminrecord.php");
    } else {
        document.getElementById('admincondition').innerHTML="Invalid admin credentials";
    }
}


let admintab = document.getElementById("adminonlytab1");
let admincheck = localStorage.getItem("loggedInUser"); 

if (admincheck !== "admin") {
    admintab.style.display = "none";
}



    