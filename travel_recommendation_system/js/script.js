document.addEventListener("DOMContentLoaded", function () {
    fetch("../api/api.php")
        .then(response => response.json())
        .then(data => {
            let list = document.getElementById("recommended-list");
            list.innerHTML = ""; 
            data.forEach(pkg => {
                let li = document.createElement("li");
                li.textContent = `${pkg.name} - $${pkg.price}`;
                list.appendChild(li);
            });
        })
        .catch(error => console.error("Error fetching recommendations:", error));
});
