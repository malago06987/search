document.addEventListener("DOMContentLoaded", function () {

    const searchBox = document.getElementById("search");
    const showList = document.getElementById("show-list");

    searchBox.addEventListener("keyup", function () {
        const searchText = this.value;

        if (searchText !== "") {
            fetch("action.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded",
                },
                body: "query=" + encodeURIComponent(searchText)
            })
            .then(response => response.text())
            .then(data => {
                showList.innerHTML = data;
            })
            .catch(error => console.error(error));
        } else {
            showList.innerHTML = "";
        }
    });

    document.addEventListener("click", function (e) {
        if (e.target.tagName === "A") {
            searchBox.value = e.target.textContent;
            showList.innerHTML = "";
        }
    });

});
