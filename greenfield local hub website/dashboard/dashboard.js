const searchInput = document.getElementById("searchInput");
const categoryFilter = document.getElementById("categoryFilter");
const searchBtn = document.getElementById("searchBtn");
const tableRows = document.querySelectorAll("#ordersTable tbody tr");

function filterTable() {
  const searchValue = searchInput.value.toLowerCase().trim();
  const categoryValue = categoryFilter.value;

  tableRows.forEach((row) => {
    const productName = row.dataset.name.toLowerCase();
    const categoryName = row.dataset.category;

    const matchesSearch = productName.includes(searchValue);
    const matchesCategory =
      categoryValue === "all" || categoryName === categoryValue;

    if (matchesSearch && matchesCategory) {
      row.style.display = "";
    } else {
      row.style.display = "none";
    }
  });
}

searchInput.addEventListener("input", filterTable);
categoryFilter.addEventListener("change", filterTable);
searchBtn.addEventListener("click", filterTable);