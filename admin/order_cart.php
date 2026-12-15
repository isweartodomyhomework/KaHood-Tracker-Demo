<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Tracker • Your Cart</title>
    <?php include 'admin_core/admin_head.php'; 
    include("../database/connect.php");
    // Session already started in admin_head
    ?>
</head>

<body class="bg-gray-50 flex flex-col min-h-screen">
    <?php include 'admin_core/admin_navbar.php'; ?>

    <main class="flex-grow max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Order Cart</h1>
            <p class="text-gray-500">Review selected items before determining the order.</p>
        </div>

        <div class="bg-white shadow-lg rounded-xl overflow-hidden border border-gray-100">
             <?php 
             if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
                 echo '
                 <div class="p-12 text-center">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-100 mb-4">
                        <i class="fa-solid fa-cart-shopping text-gray-400 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900">Your cart is empty</h3>
                    <p class="text-gray-500 mt-2 mb-6">Select items from the menu to get started.</p>
                    <a href="order_new.php" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700">
                        Browse Menu
                    </a>
                 </div>';
             } else {
             ?>
             <form action="order_checkout_act.php" method="POST">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Item</th>
                                <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                                <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                                <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                                <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php 
                            $grandTotal = 0;
                            $index = 0;
                            foreach ($_SESSION['cart'] as $i => $item) {
                                $lineTotal = $item['price'] * $item['qty'];
                                $grandTotal += $lineTotal;
                            ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-bold text-gray-900"><?php echo $item['food']; ?></div>
                                    <div class="text-xs text-gray-500">ETA: <?php echo $item['foodDesc']; ?> mins</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-500">
                                    RM <?php echo number_format($item['price'], 2); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <!-- Simple Qty visual, logic handle by Remove/Re-add for now to keep simple? 
                                    Or actual input? Let's use generic input. -->
                                    <input type="number" min="1" value="<?php echo $item['qty']; ?>" onchange="updateQty(<?php echo $i; ?>, this)" class="w-20 text-center border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-bold text-blue-600" id="item-total-<?php echo $i; ?>">
                                    RM <?php echo number_format($lineTotal, 2); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <a href="order_cart_remove.php?index=<?php echo $i; ?>" class="text-red-600 hover:text-red-900"><i class="fa-solid fa-trash"></i> Remove</a>
                                </td>
                            </tr>
                            <?php $index++; } ?>
                        </tbody>
                        <tfoot class="bg-gray-50">
                            <tr>
                                <td colspan="3" class="px-6 py-4 text-right font-bold text-gray-900 text-lg">Grand Total:</td>
                                <td class="px-6 py-4 text-center font-extrabold text-blue-700 text-xl border-t border-gray-200" id="grand-total">RM <?php echo number_format($grandTotal, 2); ?></td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="p-6 bg-gray-50 border-t border-gray-200 flex flex-col md:flex-row items-center justify-between gap-4">
                    <a href="order_new.php" class="text-gray-600 hover:text-gray-900 font-medium">
                        <i class="fa-solid fa-arrow-left mr-2"></i> Add More Items
                    </a>
                    
                    <div class="flex items-center gap-3">
                         <a href="order_cart_clear.php" class="px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-red-600 bg-white hover:bg-gray-50 focus:outline-none">
                            Clear Cart
                        </a>
                        <button type="submit" name="checkout" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transform transition hover:scale-105">
                            <i class="fa-solid fa-check-circle mr-2"></i> Confirm Order
                        </button>
                    </div>
                </div>
             </form>
             <?php } ?>
        </div>
    </main>

    <script>
    function updateQty(index, input) {
        const qty = input.value;
        if(qty < 1) {
            alert("Quantity must be at least 1");
            input.value = 1;
            return;
        }

        $.ajax({
            url: 'order_cart_update.php',
            type: 'POST',
            data: { index: index, qty: qty },
            dataType: 'json',
            success: function(response) {
                if(response.success) {
                    // Update Item Total
                    $("#item-total-" + index).text("RM " + response.itemTotal);
                    // Update Grand Total
                    $("#grand-total").text("RM " + response.grandTotal);
                } else {
                    alert('Error: ' + response.message);
                }
            },
            error: function() {
                alert('Network Error');
            }
        });
    }
    </script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

    <?php include 'admin_core/admin_footer.php'; ?>
</body>
</html>
