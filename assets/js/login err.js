
function setErr(msg) {
    let loginError = document.getElementById("err_login");
    let signupError = document.getElementById("err__signup");
    if (loginError) {
        loginError.innerText = msg;
    }
    if (signupError) {
        signupError.innerText = msg;
    }
}
