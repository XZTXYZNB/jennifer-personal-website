function clearForm() {
    document.querySelector("input[name='title']").value = "";
    document.querySelector("textarea[name='body']").value = "";
}

document.getElementById("blogForm").addEventListener("submit", function(e) {

    let title = document.getElementById("title");
    let body = document.getElementById("body");

    let isValid = true;

    title.classList.remove("error");
    body.classList.remove("error");

    if (title.value.trim() === "") {
        title.classList.add("error");
        isValid = false;
    }

    if (body.value.trim() === "") {
        body.classList.add("error");
        isValid = false;
    }

    if (!isValid) {
        e.preventDefault();
        alert("Please fill in all fields!");
    }

});