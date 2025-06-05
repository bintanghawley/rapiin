let password = document.getElementById("password");
let konfirmasi_password = document.getElementById("konfirmasi_password");

function showHide() {
    if (password.type === "password") {
        password.type = "text";
    } else {
        password.type = "password";
    }
    if (konfirmasi_password.type === "password") {
        konfirmasi_password.type = "text";
    } else {
        konfirmasi_password.type = "password";
    }
}