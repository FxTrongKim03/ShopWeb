document.addEventListener("DOMContentLoaded", () => {
    let cart = [];
    const cartItemsEl = document.getElementById("cart-items");
    const totalPriceEl = document.getElementById("total-price");

    // Xử lý khi bấm "Thêm vào giỏ"
    document.querySelectorAll(".add-to-cart").forEach(button => {
        button.addEventListener("click", () => {
            const id = button.getAttribute("data-id");
            const name = button.getAttribute("data-name");
            const price = parseFloat(button.getAttribute("data-price"));

            // Kiểm tra xem sản phẩm đã có trong giỏ chưa
            const existingItem = cart.find(item => item.id === id);
            if (existingItem) {
                existingItem.quantity += 1;
            } else {
                cart.push({ id, name, price, quantity: 1 });
            }

            updateCart();
        });
    });

    // Cập nhật giỏ hàng
    function updateCart() {
        cartItemsEl.innerHTML = "";
        let total = 0;

        cart.forEach(item => {
            total += item.price * item.quantity;
            const li = document.createElement("li");
            li.textContent = `${item.name} x${item.quantity} - ${item.price * item.quantity} VND`;
            cartItemsEl.appendChild(li);
        });

        totalPriceEl.textContent = total.toLocaleString();
    }

    // Xử lý khi bấm "Thanh toán"
    document.getElementById("checkout").addEventListener("click", () => {
        if (cart.length === 0) {
            alert("Giỏ hàng đang trống!");
            return;
        }
        alert("Đặt hàng thành công!");
        cart = [];
        updateCart();
    });
});
