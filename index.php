    <?php
    require("connection.php");
    $sql = "select * from items";
    $records = mysqli_query($conn, $sql);
    ?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="style.css">
        <link rel="stylesheet" href="cart.css">
        <title>CivilMart</title>
    </head>
    <body>

    <div class="container">
        <h1 class="modern">CivilMart</h1>
    </div>

    <div class="main-wrapper">

        <div class="itemsdiv">
            <h2 class="section-header">ITEMS</h2>

            <?php foreach ($records as $record) { ?>
                <div class="item-card-wrapper">
                <div class="item-card">
                    <h3 class="card-info-header"><?php echo $record['item_name']; ?></h3>
                    <p class="price" data-price="<?php echo $record['item_price']; ?>">
                        Rs. <?php echo $record['item_price']; ?>
                    </p>
                    <button class="add-btn">Add</button>
                </div>
            </div>
            <?php } ?>

        </div>

        <div class="cartdiv">
            <div class="cart">
                <h2>Cart</h2>

                <div class="cart-items"></div>

                <hr>

                <div class="cart-total">
                    <strong>Total</strong>
                    <strong>Rs. <span id="total">0</span></strong>
                </div>

                <button class="checkout-btn">Checkout</button>
            </div>
        </div>

    </div>

    <script>
    let total = 0;
    const cartItemsDiv = document.querySelector(".cart-items");
    const totalSpan = document.getElementById("total");

    document.querySelectorAll(".add-btn").forEach(button => {
        button.addEventListener("click", () => {
            const card = button.parentElement;
            const name = card.querySelector("h3").innerText;
            const price = parseInt(card.querySelector(".price").dataset.price);

            const cartItem = document.createElement("div");
            cartItem.className = "cart-item";
            cartItem.innerHTML = `<span>${name}</span><span>Rs. ${price}</span>`;

            cartItemsDiv.appendChild(cartItem);

            total += price;
            totalSpan.innerText = total;
        });
    });
    </script>

    </body>
    </html>
