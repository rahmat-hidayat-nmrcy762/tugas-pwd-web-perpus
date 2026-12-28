function geser(arah) {
    var el = document.getElementById("geser");
    if (!el) return;
    el.scrollBy({
        left: arah * 600,
        behavior: "smooth"
    });
}

function cariBuku() {
    var input = document.getElementById("cariBuku");
    if (!input) return;
    var kataKunci = input.value.toLowerCase();
    var daftarBuku = document.querySelectorAll(".buku-card");

    daftarBuku.forEach(function (buku) {
        var informasiBuku = buku.innerText.toLowerCase();
        buku.style.display = informasiBuku.includes(kataKunci) ? "block" : "none";
    });
}

var inputCari = document.getElementById("cariBuku");
if (inputCari) {
    inputCari.addEventListener("keyup", function (event) {
        if (event.key === "Enter") {
            cariBuku();
        }
    });
}
