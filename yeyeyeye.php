<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title> Kaeya Alberich ╰(*°▽°*)╯ </title>
  <link href="./assets/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="carousel.css" rel="stylesheet" />
</head>
<style>
  /*ownstyle css*/
  body {
    background-color: rgba(140, 184, 212, 1);
    color: #152a41ff;
  }

  /*navbar*/
  header {
    background-color: rgba(115, 168, 203, 1);
    height: 50px;
    position: sticky;
    top: 0;
    display: flex;
    justify-content: space-between;
    padding: 0px 15px;
    z-index: 100;
  }

  nav {
    position: sticky;
    display: flex;
    line-height: 50px;
    gap: 20px;
  }

  a {
    text-decoration: none;
    font-family: Georgia, 'Times New Roman', Times, serif;
    color: #152a41ff;
  }

  .search {
    margin-top: 8px;
  }

  #searchbutton {
    position: sticky;
    background-color: rgba(159, 208, 239, 1);
    border: outset rgba(67, 109, 136, 1);
    border-radius: 7px;
    align-items: center;
    font-family: Georgia, 'Times New Roman', Times, serif;
    color: #152a41ff;
    height: 35px;
    transition: background-color 0.3 ease;
  }

  #searchbutton:hover {
    background-color: rgba(85, 149, 191, 1);
    cursor: pointer;
  }

  .carousel-item {
    height: 100%;
    width: 100%;
  }

  /*placeholder */

  .product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin: auto;
    padding: 20px;
  }

  .product-card {
    width: 100%;
    margin: auto;
    padding: 20px;
    background: rgba(115, 168, 203, 1);
    border: outset rgba(67, 109, 136, 1);
    border-radius: 12px;
    box-shadow: 0 0 10px black;
    font-family: Georgia, 'Times New Roman', Times, serif;
  }

  .product-img-holder {
    width: 100%;
    height: 250px;
    overflow: hidden;
    margin-bottom: 15px;
  }

  @media(max-width: 500px) {
    .product-img-holder {
      height: 160px;
    }
  }

  .product-img-holder img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }

  /* buttons */
  .add-cart {
    background-color: rgba(159, 208, 239, 1);
    color: #152a41ff;
    font-family: Georgia, 'Times New Roman', Times, serif;
    border: outset rgba(67, 109, 136, 1);
    border-radius: 7px;
    transition: background-color 0.3 ease;
  }

  .add-cart:hover {
    background-color: rgba(85, 149, 191, 1);
    cursor: pointer;
  }

  .buy-now {
    background-color: rgba(159, 208, 239, 1);
    color: #152a41ff;
    font-family: Georgia, 'Times New Roman', Times, serif;
    border: outset rgba(67, 109, 136, 1);
    border-radius: 7px;
    transition: background-color 0.3 ease;
  }

  .buy-now:hover {
    background-color: rgba(85, 149, 191, 1);
    cursor: pointer;
  }

  /* pop-up cart */
    #cartModal .modal-content {  
      background-color:rgba(115, 168, 203, 1) !important; 
      color: #152a41ff !important; 
      width: 100%;
      font-family: Georgia, 'Times New Roman', Times, serif;
    }

    #cartModal .table { 
      color: #152a41ff !important; 
      background-color: rgba(115, 168, 203, 1);
    }

    .qty-display { 
      color: #152a41ff !important; 
      font-weight: bold; 
      min-width: 10px; 
      display: inline-block; 
      text-align: center; 
      font-size: large; 
    }

    .table td { 
      vertical-align: left !important; 
    }

    .text-center {
      background-color: rgba(115, 168, 203, 1);
    }

  /* footer */
  footer {
    background-color: rgba(115, 168, 203, 1);
    padding: 1px;
    margin-top: 50px;
    margin-bottom: -50px;
    font-family: Georgia, 'Times New Roman', Times, serif;
    text-align: center;
    font-size: medium;
  }
</style>

<!--Navbar-->
<header>
  <nav>
    <a href="yeyeyeye.php"> Home </a>
    <a href="about.php"> About </a>
    <a href="products.php"> Products </a>
    <a href="contactus.php "> Contact Us </a>
    <a href="admin.php"> Admin </a>
  </nav>

  <!--Icons-->
  <div class="search">
    <button type="button" id="searchbutton"> <img src="account_circle_24dp_000000_FILL0_wght400_GRAD0_opsz24.svg"> Profile </button>
    <button type="button" id="searchbutton" data-bs-toggle="modal" data-bs-target="#cartModal"> 
      <img src="shopping_cart_24dp_000000_FILL0_wght400_GRAD0_opsz24.svg"> Cart <span id="cart-count">0</span>
    </button>
  </div>
</header>

<body>
  <!--Carousel-->
  <div id="myCarousel" class="carousel slide mb-6" data-bs-ride="carousel">
    <div class="carousel-indicators">
      <button
        type="button"
        data-bs-target="#myCarousel"
        data-bs-slide-to="0"
        class="active"
        aria-current="true"
        aria-label="Slide 1"></button>

      <button
        type="button"
        data-bs-target="#myCarousel"
        data-bs-slide-to="1"
        aria-label="Slide 2"></button>

      <button
        type="button"
        data-bs-target="#myCarousel"
        data-bs-slide-to="2"
        aria-label="Slide 3"></button>
    </div>

    <div class="carousel-inner">
      <div class="carousel-item active">
        <!--insert img 1-->
        <img src="https://i.pinimg.com/1200x/72/5f/03/725f0346cf9cf50e62b79f09ae72c704.jpg" width="100%" height="100%" alt="">

        <div class="container">
          <div class="carousel-caption text-start">
          </div>
        </div>
      </div>
      <div class="carousel-item">
        <!--insert img 2-->
        <img src="https://i.pinimg.com/1200x/aa/be/45/aabe45d089b4b0db3de9bb282c43ba2e.jpg" width="100%" height="100%" alt="">

        <div class="container">
          <div class="carousel-caption">
          </div>
        </div>
      </div>
      <div class="carousel-item">
        <!--insert img 3-->
        <img src="https://i.pinimg.com/1200x/d0/87/07/d08707a2faf9844fb69227bbce3c89cf.jpg" width="100%" height="100%" alt="">

        <div class="container">
          <div class="carousel-caption text-end">
          </div>
        </div>
      </div>
    </div>
    <button
      class="carousel-control-prev"
      type="button"
      data-bs-target="#myCarousel"
      data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button
      class="carousel-control-next"
      type="button"
      data-bs-target="#myCarousel"
      data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>
  </div>

  <script
    src="./assets/dist/js/bootstrap.bundle.min.js"
    class="astro-vvvwv3sm"></script>

  <br>

  <!--placeholder-->
<body>
  <section>
    <?php
    include 'db.php';
    $sql = "SELECT * FROM products";
    $result = $conn->query($sql);
    ?>

    <div class="product-grid">
      <?php if ($result->num_rows > 0): ?>
        <?php while ($products = $result->fetch_assoc()): ?>
          <div class="product-card">
            <div class="product-img-holder">
              <img src="showimage.php?id=<?php echo $products['product_id']; ?>" alt="product image">
            </div>
            <div><strong>Product:</strong> <?php echo htmlspecialchars($products['product_name']); ?></div>
            <div><strong>Price:</strong> ₱<?php echo number_format($products['price'], 2); ?></div>
            <div><strong>Stocks:</strong> <?php echo $products['stocks']; ?></div>

<!-- buttons -->
            <div class="button-group">
              <button class="add-cart" 
                      data-id="<?php echo $products['product_id']; ?>" 
                      data-name="<?php echo htmlspecialchars($products['product_name']); ?>" 
                      data-price="<?php echo $products['price']; ?>">
                Add to Cart
              </button>
              <button class="buy-now" 
                      data-id="<?php echo $products['product_id']; ?>" 
                      data-name="<?php echo htmlspecialchars($products['product_name']); ?>" 
                      data-price="<?php echo $products['price']; ?>">
                Buy Now
              </button>
            </div>
          </div>

<!-- modal/cart  -->
        <?php endwhile; ?>
      <?php else: ?>
        <p> No products available. </p>
      <?php endif; $conn->close(); ?>
    </div>
  </section>

  <div class="modal fade" id="cartModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"> Confirm Your Order </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <table class="table table-borderless">
            <thead>
              <tr>
                <th>Product</th>
                <th class="text-center">Quantity</th>
                <th class="text-end">Price</th>
                <th></th>
              </tr>
            </thead>
            <tbody id="cart-table-body"></tbody>
          </table>
          <hr>
          <div class="text-end fw-bold"> Total: <span id="cart-total">₱0.00</span></div>
        </div>
        <div class="modal-footer">
          <button id="cart-clear" class="btn btn-outline-danger">Clear Cart</button>
          <button id="cart-checkout" class="btn btn-primary">Place Order</button>
        </div>
      </div>
    </div>
  </div>

  <footer>
        <h5 align="center"><b>© 2026 MyKaeyaSantuary Shop — All Rights Reserved</b>  </h5>
  </footer>

  <script src="./assets/dist/js/bootstrap.bundle.min.js"></script>

 <script>
  (function(){
    const CART_KEY = 'kaeya_shop_v1';

    const getCart = () => JSON.parse(localStorage.getItem(CART_KEY)) || [];
    const saveCart = (cart) => {
      localStorage.setItem(CART_KEY, JSON.stringify(cart));
      updateCount();
    };

    function updateCount() {
      const cart = getCart();
      const count = cart.reduce((total, item) => total + item.qty, 0);
      document.getElementById('cart-count').textContent = count;
    }

    function renderModal() {
      const cart = getCart();
      const tbody = document.getElementById('cart-table-body');
      const totalEl = document.getElementById('cart-total');
      tbody.innerHTML = '';
      let total = 0;

      if(cart.length === 0) {
        tbody.innerHTML = '<tr><td colspan="4" class="text-center">Your cart is empty.</td></tr>';
      } else {
        cart.forEach((item, index) => {
          total += item.price * item.qty;
          tbody.innerHTML += `
            <tr>
              <td>${item.name}</td>
              <td class="text-center">
                <button class="btn btn-sm btn-outline-dark" onclick="changeQty(${index}, -1)">-</button>
                <span class="qty-display mx-2">${item.qty}</span>
                <button class="btn btn-sm btn-outline-dark" onclick="changeQty(${index}, 1)">+</button>
              </td>
              <td class="text-end">₱${(item.price * item.qty).toLocaleString()}</td>
              <td class="text-end">
                <button class="btn btn-sm btn-danger" onclick="changeQty(${index}, -999)">Remove</button>
              </td>
            </tr>`;
        });
      }
      totalEl.textContent = `₱${total.toLocaleString(undefined, {minimumFractionDigits: 2})}`;
    }

    window.changeQty = (index, delta) => {
      let cart = getCart();
      cart[index].qty += delta;
      if(cart[index].qty <= 0) cart.splice(index, 1);
      saveCart(cart);
      renderModal();
    };

    document.addEventListener('click', (e) => {
      if(e.target.classList.contains('add-cart') || e.target.classList.contains('buy-now')) {
        const d = e.target.dataset;
        let cart = getCart();
        const idx = cart.findIndex(i => i.id === d.id);
        
        if(idx > -1) cart[idx].qty++;
        else cart.push({ id: d.id, name: d.name, price: parseFloat(d.price), qty: 1 });
        
        saveCart(cart);
        bootstrap.Modal.getOrCreateInstance(document.getElementById('cartModal')).show();
      }
    });

    /* ✅ FIXED PLACE ORDER ONLY */
    document.getElementById('cart-checkout').onclick = async () => {
      const cart = getCart();

      if (cart.length === 0) {
        alert("Cart is empty!");
        return;
      }

      try {
        const res = await fetch('checkout.php', {
          method: 'POST',
          headers: {'Content-Type': 'application/json'},
          body: JSON.stringify({ cart })
        });

        if (!res.ok) {
          throw new Error("Server error");
        }

        const text = await res.text();
        console.log("SERVER RESPONSE:", text);

        let data;
        try {
          data = JSON.parse(text);
        } catch {
          throw new Error("Invalid JSON from PHP");
        }

        if (data.success) {
          alert("Success! Order placed and stock updated.");
          saveCart([]);
          location.reload();
        } else {
          alert("Error: " + (data.message || "Unknown error"));
        }

      } catch (err) {
        console.error(err);
        alert("Checkout failed! Check checkout.php or server.");
      }
    };

    document.getElementById('cartModal').addEventListener('show.bs.modal', renderModal);
    document.getElementById('cart-clear').onclick = () => { saveCart([]); renderModal(); };
    
    updateCount();
  })();
</script>
</body>
</html>