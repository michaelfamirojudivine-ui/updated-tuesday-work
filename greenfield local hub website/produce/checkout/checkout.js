const quantityInputs = document.querySelectorAll(".quantity-input");
const removeButtons = document.querySelectorAll(".remove-btn");
const basketItems = document.querySelectorAll(".basket-item");
const subtotalElement = document.getElementById("subtotal");
const serviceFeeElement = document.getElementById("serviceFee");
const deliveryFeeElement = document.getElementById("deliveryFee");
const totalAmountElement = document.getElementById("totalAmount");
const basketCountElement = document.getElementById("basketCount");
const checkoutForm = document.getElementById("checkoutForm");
const formMessage = document.getElementById("formMessage");

function updateSummary() {
  const visibleItems = document.querySelectorAll(".basket-item:not(.removed)");
  let subtotal = 0;
  let totalBasketCount = 0;

  visibleItems.forEach((item) => {
    const price = parseFloat(item.dataset.price);
    const quantity = parseInt(item.querySelector(".quantity-input").value) || 0;

    subtotal += price * quantity;
    totalBasketCount += quantity;
  });

  const selectedMethod = document.querySelector('input[name="deliveryMethod"]:checked').value;
  const serviceFee = subtotal > 0 ? 1.5 : 0;
  const deliveryFee = selectedMethod === "delivery" && subtotal > 0 ? 2.5 : 0;
  const total = subtotal + serviceFee + deliveryFee;

  subtotalElement.textContent = `£${subtotal.toFixed(2)}`;
  serviceFeeElement.textContent = `£${serviceFee.toFixed(2)}`;
  deliveryFeeElement.textContent = `£${deliveryFee.toFixed(2)}`;
  totalAmountElement.textContent = `£${total.toFixed(2)}`;
  basketCountElement.textContent = totalBasketCount;
}

quantityInputs.forEach((input) => {
  input.addEventListener("input", function () {
    if (this.value < 1) {
      this.value = 1;
    }
    updateSummary();
  });
});

removeButtons.forEach((button) => {
  button.addEventListener("click", function () {
    const item = this.closest(".basket-item");
    item.classList.add("removed");
    item.style.display = "none";
    updateSummary();
  });
});

document.querySelectorAll('input[name="deliveryMethod"]').forEach((radio) => {
  radio.addEventListener("change", updateSummary);
});

checkoutForm.addEventListener("submit", function (event) {
  event.preventDefault();

  const fullName = document.getElementById("fullName").value.trim();
  const email = document.getElementById("email").value.trim();
  const phone = document.getElementById("phone").value.trim();
  const collectionPoint = document.getElementById("collectionPoint").value;
  const address = document.getElementById("address").value.trim();
  const scheduleDate = document.getElementById("scheduleDate").value;
  const deliveryMethod = document.querySelector('input[name="deliveryMethod"]:checked').value;
  const visibleItems = document.querySelectorAll(".basket-item:not(.removed)");

  formMessage.style.color = "#c62828";
  formMessage.textContent = "";

  if (visibleItems.length === 0) {
    formMessage.textContent = "Your basket is empty.";
    return;
  }

  if (fullName === "" || email === "" || phone === "" || scheduleDate === "") {
    formMessage.textContent = "Please complete all required fields.";
    return;
  }

  if (!email.includes("@") || !email.includes(".")) {
    formMessage.textContent = "Please enter a valid email address.";
    return;
  }

  if (deliveryMethod === "collection" && collectionPoint === "") {
    formMessage.textContent = "Please select a collection point.";
    return;
  }

  if (deliveryMethod === "delivery" && address === "") {
    formMessage.textContent = "Please enter a delivery address.";
    return;
  }

  formMessage.style.color = "#2f6b3b";
  formMessage.textContent = "Order placed successfully. Redirecting...";

  setTimeout(() => {
    window.location.href = "customer-dashboard.html";
  }, 1200);
});

updateSummary();