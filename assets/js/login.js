document.querySelectorAll(".toggle-sandi").forEach(function (tombol) {
    tombol.addEventListener("click", function () {
        var idTarget = tombol.getAttribute("data-target");
        var input = document.getElementById(idTarget);
        if (!input) return;

        var sedangTersembunyi = input.type === "password";
        input.type = sedangTersembunyi ? "text" : "password";
        tombol.setAttribute("aria-pressed", sedangTersembunyi ? "true" : "false");
        tombol.setAttribute(
            "aria-label",
            sedangTersembunyi ? "Sembunyikan password" : "Tampilkan password"
        );
        tombol.classList.toggle("aktif", sedangTersembunyi);
    });
});
