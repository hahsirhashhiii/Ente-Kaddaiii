<form action="cart_action.php" method="POST" style="margin-top: 15px;">
    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
    <input type="hidden" name="product_name" value="<?php echo htmlspecialchars($product['name']); ?>">
    <input type="hidden" name="product_price" value="<?php echo $product['discount_price']; ?>">
    <input type="hidden" name="product_image" value="<?php echo $product['image']; ?>">
    
    <button type="submit" name="add_to_cart" class="cart-btn-luxury">
        <i class="fa fa-shopping-bag"></i> ADD TO CART
    </button>
</form>

<style>
/* കാർട്ട് ബട്ടൺ സ്റ്റൈൽ */
.cart-btn-luxury {
    width: 100%;
    padding: 15px;
    background: transparent;
    border: 1px solid #d4af37;
    color: #d4af37;
    font-weight: bold;
    letter-spacing: 2px;
    cursor: pointer;
    transition: 0.3s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    text-transform: uppercase;
}

.cart-btn-luxury:hover {
    background: #d4af37;
    color: #000;
}
</style>
