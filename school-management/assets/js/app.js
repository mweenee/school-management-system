document.addEventListener("DOMContentLoaded", function () {

    const toggleButton = document.getElementById("sidebarToggle");
    const sidebar = document.querySelector(".sidebar");
    const main = document.querySelector(".main");

    console.log("Button:", toggleButton);

    toggleButton.onclick = function () {

        console.log("Button clicked!");

        sidebar.classList.toggle("hide");
        main.classList.toggle("expand");

    };

});