// Gửi form bộ lọc khi chọn thuộc tính
function guiBoLoc() {
    var form = document.getElementById("form-bo-loc");
    if (form) {
        form.submit();
    }
}

// Sắp xếp sản phẩm qua server (giữ nguyên bộ lọc hiện tại)
function sapXepTheo(kieu) {
    var inputSapXep = document.getElementById("input-sap-xep");
    var form = document.getElementById("form-bo-loc");
    if (inputSapXep && form) {
        inputSapXep.value = kieu;
        form.submit();
    }
}

// Ẩn hoặc hiện cột bộ lọc bên trái
var dangAnBoLoc = false;
function anBoLoc() {
    var khoiTrai = document.getElementById("khoi-trai");
    var nutAnLoc = document.getElementById("nut-an-loc");
    if (!khoiTrai || !nutAnLoc) return;

    if (dangAnBoLoc === false) {
        khoiTrai.style.display = "none";
        nutAnLoc.innerHTML = "Hiện bộ lọc";
        dangAnBoLoc = true;
    } else {
        khoiTrai.style.display = "block";
        nutAnLoc.innerHTML = "Ẩn bộ lọc";
        dangAnBoLoc = false;
    }
}
