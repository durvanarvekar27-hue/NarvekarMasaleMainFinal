document.addEventListener("DOMContentLoaded", () => {

    const params = new URLSearchParams(window.location.search);
    const productId = params.get("id");

    if (!productId) {
        document.body.innerHTML = "<h2 style='text-align:center'>Product Not Found</h2>";
        return;
    }

    const product = productData.find(p => p.id === productId);

    if (!product) {
        document.body.innerHTML = "<h2 style='text-align:center'>Product Not Found</h2>";
        return;
    }

    // Fill Product Info
    document.getElementById("productName").textContent = product.name;
document.getElementById("productImage").src = product.image;
document.getElementById("productDescription").textContent = product.description;
document.getElementById("productVendor").textContent = "Vendor: " + product.vendor;
document.getElementById("productStock").textContent = product.availability;
document.getElementById("productPrice").textContent = `₹${product.price}`;
document.getElementById("totalPrice").textContent = `₹${product.price}`;


    const priceEl = document.getElementById("productPrice");
    const totalPriceEl = document.getElementById("totalPrice");
    const qtyInput = document.getElementById("quantity");

    let quantity = 1;

    priceEl.textContent = "₹" + product.price;
    totalPriceEl.textContent = "₹" + product.price;

    // Quantity Buttons
    document.getElementById("qtyPlus").addEventListener("click", () => {
        quantity++;
        qtyInput.value = quantity;
        updatePrice();
    });

    document.getElementById("qtyMinus").addEventListener("click", () => {
        if (quantity > 1) {
            quantity--;
            qtyInput.value = quantity;
            updatePrice();
        }
    });

    qtyInput.addEventListener("input", () => {
        quantity = Math.max(1, parseInt(qtyInput.value) || 1);
        qtyInput.value = quantity;
        updatePrice();
    });

    function updatePrice() {
        totalPriceEl.textContent = "₹" + (product.price * quantity);
    }

    // Add to Cart
    document.getElementById("addToCart").addEventListener("click", () => {
        alert(`${product.name} added to cart (${quantity} kg)`);
    });

    // Buy Now
     function buyNow() {
    // Get product ID from URL
    const params = new URLSearchParams(window.location.search);
    const productId = params.get("id");

    // Get quantity value
    const qty = document.getElementById("quantity").value || 1;

    if (!productId) {
        alert("Product not found!");
        return;
    }

    // Redirect to checkout page
    window.location.href = `checkout.html?id=${productId}&qty=${qty}`;
}


    // Wishlist
    document.getElementById("wishlist").addEventListener("click", () => {
        alert(`${product.name} added to wishlist ❤️`);
    });
    
});
