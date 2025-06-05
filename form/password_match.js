document.getElementById('button').onclick = function () {

    let password = document.getElementById("password").value;
    let konfirmasi_password = document.getElementById("konfirmasi_password").value;

    if (password != konfirmasi_password) {
        alert("Password tidak sama!");
        return false
    }
}