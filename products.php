<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title> Home </title>
</head>
<style>
  /*ownstyle css*/
  body {
    background-color: rgba(140, 184, 212, 1);
    color: #152a41ff;
  }

  /*navbar*/

  * {
    margin: 0;
    padding: 0;
  }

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

  .banner {
    margin-top: -8px;
    margin-left: -8px;
    margin-right: -8px;

    text-align: center;
    font-size: larger;
    font-family: Georgia, 'Times New Roman', Times, serif;
  }

  .welcome {
    margin-top: -250px;
    font-size: xx-large;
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
    width: 85%;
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
    padding: 6px;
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
    padding: 6px;
  }

  .buy-now:hover {
    background-color: rgba(85, 149, 191, 1);
    cursor: pointer;
  }

  /*title*/
  .title {
    margin: 30px;
    text-align: center;
    font-family: Georgia, 'Times New Roman', Times, serif;
    font-size: x-large;

  }

  footer {
    margin-top: 50px;
    font-family: Georgia, 'Times New Roman', Times, serif;
    text-align: center;
    font-size: larger;
  }
</style>

<body>
  <header>
    <nav>
      <a href="yeyeyeye.php"> Home </a>
      <a href="about.php"> About </a>
      <a href="products.php"> Products </a>
      <a href="contactus.php "> Contact Us </a>
      <a href="admin.php"> Admin </a>

    </nav>
  </header>

  <!--placeholder-->
  <section>

    <div class="title">
      <h1> Featured Products </h1>
    </div>

    <?php
    include 'db.php';

    $sql = "SELECT * FROM products";
    $result = $conn->query($sql);
    ?>

    <div class="product-grid">

      <?php
      if ($result->num_rows > 0) {
        while ($product = $result->fetch_assoc()) {
      ?>


          <!--image holder -->
          <div class="product-card">
            <div class="product-img-holder">
              <img src="showimage.php?id=<?php echo $product['product_id']; ?>" alt="product image">
            </div>

            <!--name -->
            <div class="label-box">
              <strong> Product Name: </strong> <?php echo $product['product_name']; ?>
            </div>

            <!-- price-->
            <div class="label-box">
              <strong> Price: </strong> ₱<?php echo number_format($product['price'], 2); ?>
            </div>

            <!--stocks -->
            <div class="label-box">
              <strong> Stocks Available: </strong> <?php echo $product['stocks']; ?>
            </div>

            <!-- buttons -->
            <div class="button-group">
              <br>
              <button class="add-cart" onclick="addToCart(<?php echo $product['product_id']; ?>)">
                Add to Cart
              </button>

              <button class="buy-now" onclick="openBuyNow(<?php echo $product['product_id']; ?>)">
                Buy Now
              </button>
            </div>
          </div>

      <?php
        }
      } else {
        echo "<p> No products available. </p>";
      }
      $conn->close();
      ?>
    </div>
  </section>
  <footer>
    <h5 align="center"><b> © 2026 MyKaeyaSantuary Shop — All Rights Reserved</b> </h5>
  </footer>
</body>

</html>