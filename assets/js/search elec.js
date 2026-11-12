function filter() {
    var filtre = document.querySelector("#searchInput").value.toLowerCase();
    document.querySelectorAll(".election").forEach((election)=>{
        election.style.display = (election.innerText.toLowerCase().indexOf(filtre)> -1)?'':'none';
    });
}