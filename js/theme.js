const toggleBtn =
document.getElementById("themeToggle");

if(localStorage.getItem("theme")
=== "dark")
{
    document.body.classList
    .add("dark-mode");

    toggleBtn.innerHTML =
    "☀️ Light Mode";
}

toggleBtn.addEventListener("click",()=>{

    document.body.classList
    .toggle("dark-mode");

    if(document.body.classList
    .contains("dark-mode"))
    {
        localStorage.setItem(
        "theme",
        "dark"
        );

        toggleBtn.innerHTML =
        "☀️ Light Mode";
    }
    else
    {
        localStorage.setItem(
        "theme",
        "light"
        );

        toggleBtn.innerHTML =
        "🌙 Dark Mode";
    }

});
const category =
document.getElementById("category");

const body =
document.getElementById("pageBody");

category.addEventListener("change", function(){

    if(this.value === "study")
    {
        body.style.backgroundImage =
        "url('assets/images/study.jpg')";
    }

    if(this.value === "work")
    {
        body.style.backgroundImage =
        "url('assets/images/work.jpg')";
    }

    if(this.value === "health")
    {
        body.style.backgroundImage =
        "url('assets/images/health.jpg')";
    }

    if(this.value === "personal")
    {
        body.style.backgroundImage =
        "url('assets/images/personal.jpg')";
    }

});