console.log("ExotiVeg JavaScript loaded successfully!");


// Cart counter

let cartCount = 0;

const cartButtons = document.querySelectorAll(".add-cart");

const cartCounter = document.getElementById("cartCount");


cartButtons.forEach(function(button) {

    button.addEventListener("click", function() {

        cartCount++;

        cartCounter.textContent = cartCount;

        button.innerHTML =
            '<i class="bi bi-check"></i> Added';

        button.classList.remove("btn-success");

        button.classList.add("btn-secondary");

    });

});