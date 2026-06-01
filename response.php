<?php


include_once('includes/config.php');


ini_set('display_errors', 0);


if ($mysqli->connect_error) {
    die('Error : ('. $mysqli->connect_errno .') '. $mysqli->connect_error);
}

$action = isset($_POST['action']) ? $_POST['action'] : "";


if ($action == 'download_csv'){

	header("Content-type: text/csv"); 

	if ($mysqli->connect_error) {
		die('Error : ('.$mysqli->connect_errno .') '. $mysqli->connect_error);
	}
 
    $file_name = 'invoice-export-'.date('d-m-Y').'.csv';
    $file_path = 'downloads/'.$file_name; 

	$file = fopen($file_path, "w");
    chmod($file_path, 0777);   

    $query_table_columns_data = "SELECT * 
									FROM invoices i
									JOIN customers c
									ON c.invoice = i.invoice
									WHERE i.invoice = c.invoice
									ORDER BY i.invoice";

    if ($result_column_data = mysqli_query($mysqli, $query_table_columns_data)) {

        while ($column_data = $result_column_data->fetch_row()) {

            $table_column_data = array();
            foreach($column_data as $data) {
                $table_column_data[] = $data;
            }


            fputcsv($file, $table_column_data, ",", '"');
        }

	}


    if ($result_column_data = mysqli_query($mysqli, $query_table_columns_data)) {
		echo json_encode(array(
			'status' => 'Success',
			'message'=> 'CSV has been generated and is available in the /downloads folder for future reference, you can download by <a href="downloads/'.$file_name.'">clicking here</a>.'
		));

	} else {

	    echo json_encode(array(
	    	'status' => 'Error',
	    	'message' => 'There has been an error, please try again.<pre>'.$mysqli->error.'</pre><pre>'.$query.'</pre>'
	    ));
	}


    fclose($file);

    $mysqli->close();

}


if ($action == 'create_customer'){


	$customer_name = $_POST['customer_name']; 
	$customer_email = $_POST['customer_email']; 
	$customer_address_1 = $_POST['customer_address_1']; 
	$customer_address_2 = $_POST['customer_address_2']; 
	$customer_town = $_POST['customer_town']; 
	$customer_county = $_POST['customer_county']; 
	$customer_postcode = $_POST['customer_postcode']; 
	$customer_phone = $_POST['customer_phone'];
	

	$customer_name_ship = $_POST['customer_name_ship']; 
	$customer_address_1_ship = $_POST['customer_address_1_ship']; 
	$customer_address_2_ship = $_POST['customer_address_2_ship'];
	$customer_town_ship = $_POST['customer_town_ship']; 
	$customer_county_ship = $_POST['customer_county_ship'];
	$customer_postcode_ship = $_POST['customer_postcode_ship']; 

	$query = "INSERT INTO store_customers (
					name,
					email,
					address_1,
					address_2,
					town,
					county,
					postcode,
					phone,
					name_ship,
					address_1_ship,
					address_2_ship,
					town_ship,
					county_ship,
					postcode_ship
				) VALUES (
					?,
					?,
					?,
					?,
					?,
					?,
					?,
					?,
					?,
					?,
					?,
					?,
					?,
					?
				);
			";


	$stmt = $mysqli->prepare($query);
	if($stmt === false) {
	  trigger_error('Wrong SQL: ' . $query . ' Error: ' . $mysqli->error, E_USER_ERROR);
	}

	$stmt->bind_param(
		'ssssssssssssss',
		$customer_name,$customer_email,$customer_address_1,$customer_address_2,$customer_town,$customer_county,$customer_postcode,
		$customer_phone,$customer_name_ship,$customer_address_1_ship,$customer_address_2_ship,$customer_town_ship,$customer_county_ship,$customer_postcode_ship);

	if($stmt->execute()){

		echo json_encode(array(
			'status' => 'Success',
			'message' => 'Customer has been created successfully!'
		));
	} else {

		echo json_encode(array(
			'status' => 'Error',
			'message' => 'There has been an error, please try again.'

		));
	}

	$mysqli->close();
}


if ($action == 'create_invoice'){


	$customer_name = $_POST['customer_name'];
	$customer_email = $_POST['customer_email'];
	$customer_address_1 = $_POST['customer_address_1'];
	$customer_address_2 = $_POST['customer_address_2'];
	$customer_town = $_POST['customer_town'];
	$customer_county = $_POST['customer_county']; 
	$customer_postcode = $_POST['customer_postcode']; 
	$customer_phone = $_POST['customer_phone']; 
	

	$customer_name_ship = $_POST['customer_name_ship'];
	$customer_address_1_ship = $_POST['customer_address_1_ship']; 
	$customer_address_2_ship = $_POST['customer_address_2_ship']; 
	$customer_town_ship = $_POST['customer_town_ship']; 
	$customer_county_ship = $_POST['customer_county_ship'];
	$customer_postcode_ship = $_POST['customer_postcode_ship']; 


	$invoice_number = $_POST['invoice_id'];
	$invoice_date = $_POST['invoice_date']; 
	$invoice_due_date = $_POST['invoice_due_date']; 
	$invoice_subtotal = $_POST['invoice_subtotal']; 
	$invoice_shipping = $_POST['invoice_shipping']; 
	$invoice_discount = $_POST['invoice_discount']; 
	$invoice_vat = $_POST['invoice_vat']; 
	$invoice_total = $_POST['invoice_total']; 
	$invoice_notes = $_POST['invoice_notes']; 
	$invoice_type = $_POST['invoice_type'];
	$invoice_status = $_POST['invoice_status']; 


	$query = "INSERT INTO invoices (
					invoice,
					invoice_date,
					invoice_due_date,
					subtotal,
					shipping,
					discount,
					vat,
					total,
					notes,
					invoice_type,
					status
				) VALUES (
				  	'".$invoice_number."',
				  	'".$invoice_date."',
				  	'".$invoice_due_date."',
				  	'".$invoice_subtotal."',
				  	'".$invoice_shipping."',
				  	'".$invoice_discount."',
				  	'".$invoice_vat."',
				  	'".$invoice_total."',
				  	'".$invoice_notes."',
				  	'".$invoice_type."',
				  	'".$invoice_status."'
			    );
			";

	$query .= "INSERT INTO customers (
					invoice,
					name,
					email,
					address_1,
					address_2,
					town,
					county,
					postcode,
					phone,
					name_ship,
					address_1_ship,
					address_2_ship,
					town_ship,
					county_ship,
					postcode_ship
				) VALUES (
					'".$invoice_number."',
					'".$customer_name."',
					'".$customer_email."',
					'".$customer_address_1."',
					'".$customer_address_2."',
					'".$customer_town."',
					'".$customer_county."',
					'".$customer_postcode."',
					'".$customer_phone."',
					'".$customer_name_ship."',
					'".$customer_address_1_ship."',
					'".$customer_address_2_ship."',
					'".$customer_town_ship."',
					'".$customer_county_ship."',
					'".$customer_postcode_ship."'
				);
			";


	foreach($_POST['invoice_product'] as $key => $value) {
	    $item_product = $value;

	    $item_qty = $_POST['invoice_product_qty'][$key];
	    $item_price = $_POST['invoice_product_price'][$key];
	    $item_discount = $_POST['invoice_product_discount'][$key];
	    $item_subtotal = $_POST['invoice_product_sub'][$key];


		$query .= "INSERT INTO invoice_items (
				invoice,
				product,
				qty,
				price,
				discount,
				subtotal
			) VALUES (
				'".$invoice_number."',
				'".$item_product."',
				'".$item_qty."',
				'".$item_price."',
				'".$item_discount."',
				'".$item_subtotal."'
			);
		";
	}

	header('Content-Type: application/json');


	if($mysqli -> multi_query($query)){

		echo json_encode(array(
			'status' => 'Success',
			'message' => 'Invoice has been created successfully!'
		));
	} else {

		echo json_encode(array(
			'status' => 'Error',
			'message' => 'There has been an error, please try again.'

		));
	}


	$mysqli->close();

}


if($action == 'delete_invoice') {

	header('Content-Type: application/json');


	if ($mysqli->connect_error) {
	    die('Error : ('. $mysqli->connect_errno .') '. $mysqli->connect_error);
	}

	$id = $_POST["delete"];

	$stmt1 = $mysqli->prepare("DELETE FROM invoices WHERE invoice = ?");
	$stmt1->bind_param('s', $id);
	$delete_invoice = $stmt1->execute();

	$stmt2 = $mysqli->prepare("DELETE FROM customers WHERE invoice = ?");
	$stmt2->bind_param('s', $id);
	$delete_customers = $stmt2->execute();


	$stmt3 = $mysqli->prepare("DELETE FROM invoice_items WHERE invoice = ?");
	$stmt3->bind_param('s', $id);
	$delete_items = $stmt3->execute();



	if($delete_invoice && $delete_customers && $delete_items) {

		echo json_encode(array(
			'status' => 'Success',
			'message'=> 'Invoice has been deleted successfully!'
		));
		exit;

	} else {

	    echo json_encode(array(
	    	'status' => 'Error',

	    	'message' => 'There has been an error, please try again.<pre>'.$mysqli->error.'</pre>'
	    ));
		exit;
	}


	$mysqli->close();

}

if($action == 'update_customer') {

	if ($mysqli->connect_error) {
	    die('Error : ('. $mysqli->connect_errno .') '. $mysqli->connect_error);
	}

	$getID = $_POST['id'];


	$customer_name = $_POST['customer_name']; 
	$customer_email = $_POST['customer_email']; 
	$customer_address_1 = $_POST['customer_address_1']; 
	$customer_address_2 = $_POST['customer_address_2']; 
	$customer_town = $_POST['customer_town']; 
	$customer_county = $_POST['customer_county']; 
	$customer_postcode = $_POST['customer_postcode'];
	$customer_phone = $_POST['customer_phone']; 
	

	$customer_name_ship = $_POST['customer_name_ship']; 
	$customer_address_1_ship = $_POST['customer_address_1_ship']; 
	$customer_address_2_ship = $_POST['customer_address_2_ship']; 
	$customer_town_ship = $_POST['customer_town_ship']; 
	$customer_county_ship = $_POST['customer_county_ship']; 
	$customer_postcode_ship = $_POST['customer_postcode_ship']; 


	$query = "UPDATE store_customers SET
				name = ?,
				email = ?,
				address_1 = ?,
				address_2 = ?,
				town = ?,
				county = ?,
				postcode = ?,
				phone = ?,

				name_ship = ?,
				address_1_ship = ?,
				address_2_ship = ?,
				town_ship = ?,
				county_ship = ?,
				postcode_ship = ?

				WHERE id = ?

			";

	$stmt = $mysqli->prepare($query);
	if($stmt === false) {
	  trigger_error('Wrong SQL: ' . $query . ' Error: ' . $mysqli->error, E_USER_ERROR);
	}

	$stmt->bind_param(
		'sssssssssssssss',
		$customer_name,$customer_email,$customer_address_1,$customer_address_2,$customer_town,$customer_county,$customer_postcode,
		$customer_phone,$customer_name_ship,$customer_address_1_ship,$customer_address_2_ship,$customer_town_ship,$customer_county_ship,$customer_postcode_ship,$getID);


	if($stmt->execute()){

		echo json_encode(array(
			'status' => 'Success',
			'message'=> 'Customer has been updated successfully!'
		));

	} else {

	    echo json_encode(array(
	    	'status' => 'Error',

	    	'message' => 'There has been an error, please try again.<pre>'.$mysqli->error.'</pre><pre>'.$query.'</pre>'
	    ));
	}

	$mysqli->close();
	
}

if($action == 'update_product') {


	if ($mysqli->connect_error) {
	    die('Error : ('. $mysqli->connect_errno .') '. $mysqli->connect_error);
	}

	$getID = $_POST['id']; 
	$product_name = $_POST['product_name'];
	$product_desc = $_POST['product_desc'];
	$product_price = $_POST['product_price']; 


	$query = "UPDATE products SET
				product_name = ?,
				product_desc = ?,
				product_price = ?
			 WHERE product_id = ?
			";


	$stmt = $mysqli->prepare($query);
	if($stmt === false) {
	  trigger_error('Wrong SQL: ' . $query . ' Error: ' . $mysqli->error, E_USER_ERROR);
	}


	$stmt->bind_param(
		'ssss',
		$product_name,$product_desc,$product_price,$getID
	);

	if($stmt->execute()){

		echo json_encode(array(
			'status' => 'Success',
			'message'=> 'Product has been updated successfully!'
		));

	} else {

	    echo json_encode(array(
	    	'status' => 'Error',

	    	'message' => 'There has been an error, please try again.<pre>'.$mysqli->error.'</pre><pre>'.$query.'</pre>'
	    ));
	}


	$mysqli->close();
	
}



if($action == 'update_invoice') {


	if ($mysqli->connect_error) {
	    die('Error : ('. $mysqli->connect_errno .') '. $mysqli->connect_error);
	}

	$id = $_POST["update_id"];


	$customer_name = $_POST['customer_name'];
	$customer_email = $_POST['customer_email'];
	$customer_address_1 = $_POST['customer_address_1']; 
	$customer_address_2 = $_POST['customer_address_2']; 
	$customer_town = $_POST['customer_town']; 
	$customer_county = $_POST['customer_county']; 
	$customer_postcode = $_POST['customer_postcode']; 
	$customer_phone = $_POST['customer_phone']; 


	$customer_name_ship = $_POST['customer_name_ship'];
	$customer_address_1_ship = $_POST['customer_address_1_ship']; 
	$customer_address_2_ship = $_POST['customer_address_2_ship']; 
	$customer_town_ship = $_POST['customer_town_ship']; 
	$customer_county_ship = $_POST['customer_county_ship']; 
	$customer_postcode_ship = $_POST['customer_postcode_ship']; 


	$invoice_number = $_POST['invoice_id'];
	$invoice_date = $_POST['invoice_date'];
	$invoice_due_date = $_POST['invoice_due_date'];
	$invoice_subtotal = $_POST['invoice_subtotal'];
	$invoice_shipping = $_POST['invoice_shipping']; 
	$invoice_discount = $_POST['invoice_discount']; 
	$invoice_vat = $_POST['invoice_vat']; 
	$invoice_total = $_POST['invoice_total']; 
	$invoice_notes = $_POST['invoice_notes']; 
	$invoice_type = $_POST['invoice_type']; 
	$invoice_status = $_POST['invoice_status']; 


	$query = "UPDATE invoices SET
					invoice = ?,
					invoice_date = ?,
					invoice_due_date = ?,
					subtotal = ?,
					shipping = ?,
					discount = ?,
					vat = ?,
					total = ?,
					notes = ?,
					invoice_type = ?,
					status = ?
				WHERE invoice = ?
			";

	$stmt = $mysqli->prepare($query);
	if($stmt === false) {
	  trigger_error('Wrong SQL: ' . $query . ' Error: ' . $mysqli->error, E_USER_ERROR);
	}

	$stmt->bind_param(
		'sssssssssssss',
		$invoice_number,$customer_email,$invoice_date,$invoice_due_date,$invoice_subtotal,$invoice_shipping,$invoice_discount,$invoice_vat,$invoice_total,$invoice_notes,$invoice_type,$invoice_status,$id);

	$invoice_updated = $stmt->execute();


	$query2 = "UPDATE customers SET
					name = ?,
					email = ?,
					address_1 = ?,
					address_2 = ?,
					town = ?,
					county = ?,
					postcode = ?,
					phone = ?,
					name_ship = ?,
					address_1_ship = ?,
					address_2_ship = ?,
					town_ship = ?,
					county_ship = ?,
					postcode_ship = ?
				WHERE invoice = ?
			";

	$stmt2 = $mysqli->prepare($query2);
	if($stmt2 === false) {
	  trigger_error('Wrong SQL: ' . $query2 . ' Error: ' . $mysqli->error, E_USER_ERROR);
	}


	$stmt2->bind_param(
		'sssssssssssssss',
		$customer_name,$customer_email,$customer_address_1,$customer_address_2,$customer_town,$customer_county,$customer_postcode,$customer_phone,$customer_name_ship,$customer_address_1_ship,$customer_address_2_ship,$customer_town_ship,$customer_county_ship,$customer_postcode_ship,$id);

	$customer_updated = $stmt2->execute();


	$query3 = "DELETE FROM invoice_items WHERE invoice = ?";
	$stmt3 = $mysqli->prepare($query3);
	$stmt3->bind_param('s', $id);
	$stmt3->execute();


	$items_inserted = true;
	foreach($_POST['invoice_product'] as $key => $value) {
	    $item_product = $value;
	    $item_qty = $_POST['invoice_product_qty'][$key];
	    $item_price = $_POST['invoice_product_price'][$key];
	    $item_discount = $_POST['invoice_product_discount'][$key];
	    $item_subtotal = $_POST['invoice_product_sub'][$key];


		$query4 = "INSERT INTO invoice_items (
				invoice,
				product,
				qty,
				price,
				discount,
				subtotal
			) VALUES (
				?,
				?,
				?,
				?,
				?,
				?
			);
		";

		$stmt4 = $mysqli->prepare($query4);
		if($stmt4 === false) {
		  trigger_error('Wrong SQL: ' . $query4 . ' Error: ' . $mysqli->error, E_USER_ERROR);
		}

		$stmt4->bind_param('ssssss', $invoice_number, $item_product, $item_qty, $item_price, $item_discount, $item_subtotal);
		if(!$stmt4->execute()) {
			$items_inserted = false;
		}
	}

	header('Content-Type: application/json');

	if($invoice_updated && $customer_updated && $items_inserted){

		echo json_encode(array(
			'status' => 'Success',
			'message' => 'Invoice has been updated successfully!'
		));
	} else {

		echo json_encode(array(
			'status' => 'Error',
			'message' => 'There has been an error, please try again.'

		));
	}


	$mysqli->close();

}


if($action == 'delete_product') {


	if ($mysqli->connect_error) {
	    die('Error : ('. $mysqli->connect_errno .') '. $mysqli->connect_error);
	}

	$id = $_POST["delete"];


	$query = "DELETE FROM products WHERE product_id = ?";


	$stmt = $mysqli->prepare($query);
	if($stmt === false) {
	  trigger_error('Wrong SQL: ' . $query . ' Error: ' . $mysqli->error, E_USER_ERROR);
	}


	$stmt->bind_param('s',$id);


	if($stmt->execute()){

		echo json_encode(array(
			'status' => 'Success',
			'message'=> 'Product has been deleted successfully!'
		));

	} else {

	    echo json_encode(array(
	    	'status' => 'Error',

	    	'message' => 'There has been an error, please try again.<pre>'.$mysqli->error.'</pre><pre>'.$query.'</pre>'
	    ));
	}

	$mysqli->close();

}


if($action == 'login') {


	if ($mysqli->connect_error) {
	    die('Error : ('. $mysqli->connect_errno .') '. $mysqli->connect_error);
	}

	session_start();

    $username = mysqli_real_escape_string($mysqli, $_POST['username']);
    $password = mysqli_real_escape_string($mysqli, $_POST['password']);
    $pass_encrypt = md5($password);

    // Use prepared statement to prevent SQL injection
    $stmt = $mysqli->prepare("SELECT * FROM `users` WHERE username = ? AND `password` = ?");
    $stmt->bind_param("ss", $username, $pass_encrypt);
    $stmt->execute();
    $results = $stmt->get_result();
    $count = mysqli_num_rows($results);

    if($count != 0) {
		$row = $results->fetch_assoc();

		$_SESSION['login_username'] = $row['username'];


		if (isset($_POST['remember'])) {
			session_set_cookie_params('604800');
			session_regenerate_id(true);
		}

		echo json_encode(array(
			'status' => 'Success',
			'message'=> 'Login was a success! Transfering you to the system now, hold tight!'
		));
    } else {
    	echo json_encode(array(
	    	'status' => 'Error',

	    	'message' => 'Login incorrect, does not exist or simply a problem! Try again!'
	    ));
    }

    $stmt->close();
}


if($action == 'add_product') {

	$product_name = $_POST['product_name'];
	$product_desc = $_POST['product_desc'];
	$product_price = $_POST['product_price'];

	$query  = "INSERT INTO products
				(
					product_name,
					product_desc,
					product_price
				)
				VALUES (
					?, 
                	?,
                	?
                );
              ";

    header('Content-Type: application/json');

	$stmt = $mysqli->prepare($query);
	if($stmt === false) {
	  trigger_error('Wrong SQL: ' . $query . ' Error: ' . $mysqli->error, E_USER_ERROR);
	}

	$stmt->bind_param('sss',$product_name,$product_desc,$product_price);

	if($stmt->execute()){

		echo json_encode(array(
			'status' => 'Success',
			'message'=> 'Product has been added successfully!'
		));

	} else {

	    echo json_encode(array(
	    	'status' => 'Error',

	    	'message' => 'There has been an error, please try again.<pre>'.$mysqli->error.'</pre><pre>'.$query.'</pre>'
	    ));
	}


	$mysqli->close();
}


if($action == 'add_user') {

	$user_name = $_POST['name'];
	$user_username = $_POST['username'];
	$user_email = $_POST['email'];
	$user_phone = $_POST['phone'];
	$user_password = $_POST['password'];


	$query  = "INSERT INTO users
				(
					name,
					username,
					email,
					phone,
					password
				)
				VALUES (
					?,
					?, 
                	?,
                	?,
                	?
                );
              ";

    header('Content-Type: application/json');


	$stmt = $mysqli->prepare($query);
	if($stmt === false) {
	  trigger_error('Wrong SQL: ' . $query . ' Error: ' . $mysqli->error, E_USER_ERROR);
	}

	$user_password = md5($user_password);

	$stmt->bind_param('sssss',$user_name,$user_username,$user_email,$user_phone,$user_password);

	if($stmt->execute()){

		echo json_encode(array(
			'status' => 'Success',
			'message'=> 'User has been added successfully!'
		));

	} else {

	    echo json_encode(array(
	    	'status' => 'Error',

	    	'message' => 'There has been an error, please try again.<pre>'.$mysqli->error.'</pre><pre>'.$query.'</pre>'
	    ));
	}

	$mysqli->close();
}

if($action == 'update_user') {

	if ($mysqli->connect_error) {
	    die('Error : ('. $mysqli->connect_errno .') '. $mysqli->connect_error);
	}

	$getID = $_POST['id']; 
	$name = $_POST['name']; 
	$username = $_POST['username']; 
	$email = $_POST['email']; 
	$phone = $_POST['phone']; 
	$password = $_POST['password']; 

	if($password == ''){

		$query = "UPDATE users SET
					name = ?,
					username = ?,
					email = ?,
					phone = ?
				 WHERE id = ?
				";
	} else {

		$query = "UPDATE users SET
					name = ?,
					username = ?,
					email = ?,
					phone = ?,
					password =?
				 WHERE id = ?
				";
	}

	$stmt = $mysqli->prepare($query);
	if($stmt === false) {
	  trigger_error('Wrong SQL: ' . $query . ' Error: ' . $mysqli->error, E_USER_ERROR);
	}

	if($password == ''){

		$stmt->bind_param(
			'sssss',
			$name,$username,$email,$phone,$getID
		);
	} else {
		$password = md5($password);

		$stmt->bind_param(
			'ssssss',
			$name,$username,$email,$phone,$password,$getID
		);
	}


	if($stmt->execute()){

		echo json_encode(array(
			'status' => 'Success',
			'message'=> 'User has been updated successfully!'
		));

	} else {

	    echo json_encode(array(
	    	'status' => 'Error',

	    	'message' => 'There has been an error, please try again.<pre>'.$mysqli->error.'</pre><pre>'.$query.'</pre>'
	    ));
	}

	$mysqli->close();
	
}


if($action == 'delete_user') {


	if ($mysqli->connect_error) {
	    die('Error : ('. $mysqli->connect_errno .') '. $mysqli->connect_error);
	}

	$id = $_POST["delete"];


	$query = "DELETE FROM users WHERE id = ?";


	$stmt = $mysqli->prepare($query);
	if($stmt === false) {
	  trigger_error('Wrong SQL: ' . $query . ' Error: ' . $mysqli->error, E_USER_ERROR);
	}

	$stmt->bind_param('s',$id);

	if($stmt->execute()){

		echo json_encode(array(
			'status' => 'Success',
			'message'=> 'User has been deleted successfully!'
		));

	} else {

	    echo json_encode(array(
	    	'status' => 'Error',

	    	'message' => 'There has been an error, please try again.<pre>'.$mysqli->error.'</pre><pre>'.$query.'</pre>'
	    ));
	}

	$mysqli->close();

}


if($action == 'delete_customer') {


	if ($mysqli->connect_error) {
	    die('Error : ('. $mysqli->connect_errno .') '. $mysqli->connect_error);
	}

	$id = $_POST["delete"];

	$query = "DELETE FROM store_customers WHERE id = ?";

	$stmt = $mysqli->prepare($query);
	if($stmt === false) {
	  trigger_error('Wrong SQL: ' . $query . ' Error: ' . $mysqli->error, E_USER_ERROR);
	}

	$stmt->bind_param('s',$id);

	if($stmt->execute()){

		echo json_encode(array(
			'status' => 'Success',
			'message'=> 'Customer has been deleted successfully!'
		));

	} else {

	    echo json_encode(array(
	    	'status' => 'Error',

	    	'message' => 'There has been an error, please try again.<pre>'.$mysqli->error.'</pre><pre>'.$query.'</pre>'
	    ));
	}

	$mysqli->close();

}

?>