function showDiv(toShow) {
    let loginDiv = document.getElementById("login");
    let signupDiv = document.getElementById("signup");
    let mdpoDiv = document.getElementById("mdpo");
    if(toShow === "mdpo") {
        loginDiv.style.display = 'none';
        signupDiv.style.display = 'none';
        mdpoDiv.style.display = '';
    } else if(toShow === "signup") {
        loginDiv.style.display = 'none';
        signupDiv.style.display = '';
        mdpoDiv.style.display = 'none';
    } else {
        loginDiv.style.display = '';
        signupDiv.style.display = 'none';
        mdpoDiv.style.display = 'none';
    }
}