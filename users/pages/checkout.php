<?php
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["submitCheckOutDetails"])) {

	$selectedProducts = $_POST["selectedProducts"] ?? [];
	$productQuantities = $_POST["productQuantity"] ?? [];

	if (empty($selectedProducts) || empty($productQuantities)) {
		notification("error", "Invalid Checkout", "Please select a product to checkout first!");
		header("Location: " . $_SERVER["HTTP_REFERER"]);
		exit();
	}

	$checkedOutItems = [];
	$totalAmount = 0;
	$totalItems = 0;

	try {
		$conn->begin_transaction();

		$validateProduct = $conn->prepare("SELECT * FROM products_table WHERE product_id = ? LIMIT 1");

		foreach ($selectedProducts as $productId) {

			if (!isset($productQuantities[$productId]) || intval($productQuantities[$productId]) <= 0) {
				$conn->rollback();
				notification("error", "Invalid Quantity", "Please enter a valid quantity for all products.");
				header("Location: " . $_SERVER["HTTP_REFERER"]);
				exit();
			}

			$quantity = intval($productQuantities[$productId]);

			$validateProduct->bind_param("i", $productId);
			$validateProduct->execute();

			$queryResult = $validateProduct->get_result();

			if ($queryResult->num_rows !== 1) {
				$conn->rollback();

				notification("error", "Invalid Checkout", "Invalid product! Please try again.");
				header("Location: " . $_SERVER["HTTP_REFERER"]);
				exit();
			}

			$productData = $queryResult->fetch_assoc();

			$itemTotal = $productData['product_price'] * $quantity;
			$totalAmount += $itemTotal;
			$totalItems += $quantity;

			$checkedOutItems[] = [
				"productImage" => $productData["feature_photo"] ?? 'default-product-image.png',
				"productName" => $productData["product_name"],
				"productId" => $productData["product_id"],
				"price" => $productData["product_price"],
				"quantity" => $quantity,
				"total" => $itemTotal
			];
		}

		$conn->commit();

	} 
	
	catch (Exception $e) {

		$conn->rollback();

		notification("error", "Invalid Checkout", "Something went wrong! Please try again.");
		header("Location: " . $_SERVER["HTTP_REFERER"]);
		exit();
	}
}

else {
	header("Location: home.php?page=cart");
	exit();
}
?>

<?php
include_once "../includes/users/titlepage.php";
?>

<section id="checkout" class="p_3">

	<div class="container-xl">

		<form action="../process/users/orderManagement.php" method="POST" autocomplete="off" id="checkOutForm">

			<input type="hidden" name="checkedOutItems" value="<?php echo htmlspecialchars(json_encode($checkedOutItems)); ?>">
			<input type="hidden" name="totalAmount" value="<?php echo htmlspecialchars($totalAmount); ?>">
			<input type="hidden" name="placeOrder" value="1">

			<div class="checkout_1 row">

				<div class="col-md-8">

					<div class="checkout_1l shadow_box p-4">

						<div class="checkout_1l1">
							<h4 class="mb-4"> Delivery Address Details: </h4>
						</div>

						<div class="checkout_1l2">

							<div class="checkout_1l2i row">

								<div class="col-md-12">

									<div class="checkout_1l2il">

										<ul class="list-group">

											<?php
											$displayAddress = $conn->prepare("SELECT * FROM address_table WHERE username = ?");
											$displayAddress->bind_param("s", $username);
											$displayAddress->execute();

											$addressQueryResult = $displayAddress->get_result();

											if ($addressQueryResult->num_rows > 0) {
												while ($addressData = $addressQueryResult->fetch_array()) {
													$displayAddressName = $addressData["street"] . ", " . $addressData["barangay"] . ", " . $addressData["city_municipality"] . ", " . $addressData["province"];
													$isDefault = $addressData["is_default"];
											?>

													<li class="list-group-item d-flex justify-content-between align-items-center bg-light mb-2">

														<div class="d-flex align-items-center gap-2">

															<input
																class="form-check-input"
																type="radio"
																name="addressId"
																id="addressSelector_<?php echo $addressData['address_id']; ?>"
																value="<?php echo htmlspecialchars($addressData["address_id"]); ?>"
																<?php echo htmlspecialchars($isDefault === 1 ? "checked" : ""); ?>>

															<label class="p-2" for="addressSelector_<?php echo $addressData['address_id']; ?>">
																<div class="fw-bold">
																	<?php echo htmlspecialchars($displayAddressName); ?>
																</div>

																<div>
																	<?php echo htmlspecialchars($addressData["phone_number"]); ?> |
																	<span class="text-muted">Landmark: <?php echo htmlspecialchars($addressData["landmark"] ? $addressData["landmark"] : "N/A"); ?></span>
																</div>

															</label>

														</div>

													</li>

												<?php
												}
											} else {
												?>
												<li class="list-group-item text-center bg-light mb-2">
													<div class="text-muted">
														<i class="bi bi-exclamation-circle"></i> <!-- Bootstrap Icons optional -->
														No addresses found.
													</div>
													<a href="home.php?page=profile&addressTab=true" class="btn btn-warning btn-sm mt-3 mb-1"> Add New Address </a>
												</li>
											<?php
											}
											?>

										</ul>

									</div>

								</div>

							</div>

						</div>

						<div class="checkout_1l1 mt-4">
							<h4 class="mb-4"> Additional Information: </h4>
						</div>

						<div class="checkout_1l2">

							<div class="checkout_1l2i row">

								<div class="col-md-12">

									<div class="checkout_1l2il">
										<textarea placeholder="Other Notes" name="otherNotes" class="form-control font_14 border-0 bg-light"></textarea>
									</div>

								</div>

							</div>

						</div>

						<div class="checkout_1l1 mt-4">
							<h4 class="mb-4"> Payment Method: </h4>

							<div class="form-check mt-3">
								<input class="form-check-input" type="radio" name="paymentMethod" value="Cash on Delivery" id="flexRadioDefault3" checked required>
								<label class="form-check-label" for="flexRadioDefault3">
									Cash on delivery
								</label>
							</div>

							<?php
								if($addressQueryResult->num_rows > 0) {
							?>
							<div class="mt-4">
								<button 
								class="button border border-0" 
								type="submit"
								onclick="confirmAction(
									event,
									this.form,
									'checkOutForm',
									'Place Order?',
									'question',
									'Are you sure you want to place this order?',
									'Place Order',
									'#2eca6a'
								)">
								
									<i class="fa fa-long-arrow-right me-1"></i>
									Place Order
								</button>
							</div>
							<?php
								} else {
							?>
								<h6 class="text-danger mt-4"> Address address first to order. </h6>
							<?php
								}
							?>

						</div>

					</div>

				</div>

				<div class="col-md-4">

					<div class="checkout_1r">

						<ul class="drop_cart">

							<li>

								<div class="drop_1i row">

									<div class="col-md-6 col-6">

										<div class="drop_1il">

											<h5>
												<?php echo htmlspecialchars($totalItems); ?>
												<?php echo htmlspecialchars($totalItems > 1 ? "Items" : "Item"); ?>
											</h5>

										</div>

									</div>

									<div class="col-md-6 col-6">

										<div class="drop_1il text-end">

											<h5>
												<a href="home.php?page=cart">
													View Cart
												</a>
											</h5>

										</div>

									</div>

								</div>

								<?php
								foreach ($checkedOutItems as $checkOutData):
								?>
									<div class="drop_1i1 row">

										<div class="col-md-6 col-6">

											<div class="drop_1i1l">
												<h6>
													<span class="fw-bold">
														<?php echo htmlspecialchars($checkOutData["productName"]); ?>
													</span>

													<br>

													<span class="fw-normal d-inline-block mt-1">
														<?php echo htmlspecialchars($checkOutData["quantity"] . "x"); ?> - Php. <?php echo htmlspecialchars(amountFormatter($checkOutData["total"])); ?>
													</span>

												</h6>

											</div>

										</div>

										<div class="col-md-4 col-4">
											<div class="drop_1i1r">
												<img src="<?php echo htmlspecialchars($productPictureFolderPath . $checkOutData["productImage"]); ?>" class="w-100" alt="Product Image" width="60" height="65"></img>
											</div>
										</div>

									</div>
								<?php
								endforeach;
								?>

								<div class="drop_1i2 row mt-4">

									<div class="col-md-6 col-6">

										<div class="drop_1il">
											<h5> Subtotal </h5>
										</div>

									</div>

									<div class="col-md-6 col-6">

										<div class="drop_1il text-end">

											<h5> Php. <?php echo htmlspecialchars(amountFormatter($totalAmount)); ?> </h5>

										</div>

									</div>

								</div>

							</li>

						</ul>

					</div>

				</div>

			</div>

		</form>

	</div>

</section>