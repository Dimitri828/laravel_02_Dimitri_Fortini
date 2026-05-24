// Navbar
let navbar=document.querySelector(".navbar")
let logoSx=document.querySelector("#logoNavbarSx")
let logoDx=document.querySelector("#logoNavbarDx")
window.addEventListener(("scroll"),()=>{
    let scrolled= window.scrollY
    if(scrollY >0){
        navbar.style.height="70px";
        logoSx.style.height="70px";
        logoDx.style.height="70px";
        navbar.classList.add("navbar-opacity")

    }else{
        navbar.style.height="100px";
        logoSx.style.height="100px";
        logoDx.style.height="100px";
        navbar.classList.remove("navbar-opacity")
    }
})