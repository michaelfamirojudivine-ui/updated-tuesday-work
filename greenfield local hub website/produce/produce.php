<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once "../includes/db.php";

$produce_items = [];
$category_options = [];

$sql = "
    SELECT 
        p.produce_id,
        p.produce_name,
        p.unit_price,
        p.quantity_available,
        p.farmer_id,
        p.category_id,
        c.category_name
    FROM produce p
    LEFT JOIN categories c ON p.category_id = c.category_id
    ORDER BY p.produce_name ASC
";

$result = $conn->query($sql);

if (!$result) {
    die("SQL Error: " . $conn->error);
}

while ($row = $result->fetch_assoc()) {
    $quantity = isset($row["quantity_available"]) ? (int)$row["quantity_available"] : 0;

    if ($quantity <= 0) {
        $stock_status = "Out of Stock";
        $stock_class = "out-stock";
    } elseif ($quantity <= 20) {
        $stock_status = "Low Stock";
        $stock_class = "low-stock";
    } else {
        $stock_status = "In Stock";
        $stock_class = "in-stock";
    }

    $row["stock_status"] = $stock_status;
    $row["stock_class"] = $stock_class;
    $produce_items[] = $row;

    if (!empty($row["category_name"]) && !in_array($row["category_name"], $category_options)) {
        $category_options[] = $row["category_name"];
    }
}

sort($category_options);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Greenfield Local Hub | Produce</title>
  <link rel="stylesheet" href="produce.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
</head>
<body>
<header class="site-header">
  <nav class="navbar">
    <div class="logo">
      <img src="../images/logo.png" alt="Greenfield Local Hub logo" />
      <span class="logo-text">Greenfield Local Hub</span>
    </div>

    <ul class="nav-links">
      <li><a href="../home/index.html">Home</a></li>
      <li><a href="produce.php" class="active-link">Produce</a></li>
      <li><a href="../produce/checkout/checkout.html">Checkout</a></li>
      <li><a href="../customer-dashboard/customer dash.html">My Account</a></li>
      <li><a href="../about/about.html">About</a></li>
      <li><a href="../contact/contact.html">Contact</a></li>
    </ul>

    <div class="nav-actions">
      <a href="checkout/checkout.html" class="basket-btn">
        <i class="fa-solid fa-basket-shopping"></i>
        <span id="basketCount">0</span>
      </a>

      <a href="../login/login.php" class="login-nav-btn">Logout</a>
    </div>
  </nav>
</header>

<main>
  <section class="hero-section">
    <div class="hero-text">
      <p class="section-tag">Fresh local produce</p>
      <h1>Browse Fresh Produce from Local Farmers</h1>
      <p>
        Explore seasonal fruit, vegetables, dairy products and other farm goods
        available through Greenfield Local Hub. Customers can check prices,
        availability and add produce to their basket.
      </p>
    </div>
  </section>

  <section class="filter-section">
    <div class="filter-bar">
      <div class="search-box">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input
          type="text"
          id="searchInput"
          placeholder="Search produce by name..."
        />
      </div>

      <select id="categoryFilter">
        <option value="all">All Categories</option>
        <?php foreach ($category_options as $category): ?>
          <option value="<?php echo htmlspecialchars($category); ?>">
            <?php echo htmlspecialchars($category); ?>
          </option>
        <?php endforeach; ?>
      </select>

      <select id="stockFilter">
        <option value="all">All Stock Status</option>
        <option value="In Stock">In Stock</option>
        <option value="Low Stock">Low Stock</option>
        <option value="Out of Stock">Out of Stock</option>
      </select>
    </div>
  </section>

  <section class="produce-section">
    <div class="section-header">
      <h2>Available Produce</h2>
      <p id="resultsText">Showing <?php echo count($produce_items); ?> produce item(s)</p>
    </div>

    <div class="produce-grid" id="produceGrid">
      <?php if (!empty($produce_items)): ?>
        <?php foreach ($produce_items as $item): ?>
          <?php
            $produce_name = htmlspecialchars($item["produce_name"] ?? "Produce Item");
            $category_name = htmlspecialchars($item["category_name"] ?? "Uncategorised");
            $quantity = isset($item["quantity_available"]) ? (int)$item["quantity_available"] : 0;
            $price = isset($item["unit_price"]) ? number_format((float)$item["unit_price"], 2) : "0.00";
            $stock_status = htmlspecialchars($item["stock_status"]);
            $stock_class = htmlspecialchars($item["stock_class"]);
            $is_out_of_stock = ($quantity <= 0);

            $description = "Fresh produce available for customers.";
            if ($produce_name === "Carrots") {
                $description = "Fresh locally grown carrots, ideal for cooking, salads and daily use.";
                $image_path = "../images/carrot.png";
            } elseif ($produce_name === "Strawberries") {
                $description = "Sweet seasonal strawberries, freshly picked and packed for customers.";
                $image_path = "../images/strawberry.jpg";
            } elseif ($produce_name === "Milk") {
                $description = "Fresh dairy milk supplied by trusted local producers in the area.";
                $image_path = "../images/milk.jpg";
            } elseif ($produce_name === "Pumpkin") {
                $description = "Seasonal pumpkin produce available for collection and local delivery.";
                $image_path = "../images/pumpkins.jpg";
            } elseif ($produce_name === "Spinach") {
                $description = "Leafy spinach harvested recently and stored under chilled conditions.";
                $image_path = "../images/spinach.jpg";
            } elseif ($produce_name === "Apples") {
                $description = "Crisp local apples packed in fresh batches and ready for purchase.";
                $image_path = "../images/apple.jpg";
            } else {
                $image_path = "../images/logo.png";
            }
          ?>
          <article
            class="produce-card"
            data-name="<?php echo strtolower($produce_name); ?>"
            data-category="<?php echo $category_name; ?>"
            data-stock="<?php echo $stock_status; ?>"
          >
            <img src="<?php echo $image_path; ?>" alt="<?php echo $produce_name; ?>" />

            <div class="card-content">
              <span class="category-badge"><?php echo $category_name; ?></span>
              <h3><?php echo $produce_name; ?></h3>
              <p class="card-description"><?php echo htmlspecialchars($description); ?></p>

              <div class="product-meta">
                <p><strong>Status:</strong> <span class="status <?php echo $stock_class; ?>"><?php echo $stock_status; ?></span></p>
              </div>

              <div class="card-footer">
                <div>
                  <p class="price">£<?php echo $price; ?></p>
                  <p class="quantity"><?php echo $quantity; ?> available</p>
                </div>

                <?php if ($is_out_of_stock): ?>
                  <button class="add-btn disabled-btn" disabled>Out of Stock</button>
                <?php else: ?>
                  <button class="add-btn">Add to Basket</button>
                <?php endif; ?>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <p class="empty-message" id="emptyMessage">
      No produce items match your search or filter.
    </p>
  </section>
</main>

<footer class="site-footer">
  <div class="footer-top-links">
    <a href="../contact/contact.html">Support</a>
    <a href="../contact/contact.html">Contact us</a>
    <a href="../privacy/privacy.html">Privacy policy</a>
    <a href="../terms/terms.html">Terms of service</a>
  </div>

  <div class="footer-bottom">
    <div class="footer-item">
      <i class="fa-solid fa-phone"></i>
      <span>1223 455 7890</span>
    </div>
    <div class="footer-item">
      <i class="fa-solid fa-location-dot"></i>
      <span>19 Greenfield Lane, Countryside CF12 4JA</span>
    </div>
    <div class="footer-item">
      <i class="fa-regular fa-envelope"></i>
      <span>support@glhmail.com</span>
    </div>
  </div>
</footer>

<script src="produce.js"></script>
</body>
</html>