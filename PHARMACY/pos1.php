<?php
session_start();
include "config.php";

// Initialize variables
$row4 = array_fill(0, 6, '');
$sid = isset($_GET['sid']) ? (int)$_GET['sid'] : 0;
$eid = 0;
$cid = 0;

// Get employee ID
if(isset($_SESSION['user'])) {
    $qry1 = "SELECT id from admin where a_username = ?";
    $stmt = $conn->prepare($qry1);
    $stmt->bind_param("s", $_SESSION['user']);
    $stmt->execute();
    $result1 = $stmt->get_result();
    $row1 = $result1->fetch_row();
    $eid = $row1[0] ?? 0;
}

// Handle customer addition
if(isset($_POST['custadd']) && !empty($_POST['cid'])) {
    $cid = (int)$_POST['cid'];
    if($cid > 0) {
        $qry2 = "INSERT INTO sales(c_id, e_id) VALUES (?, ?)";
        $stmt = $conn->prepare($qry2);
        $stmt->bind_param("ii", $cid, $eid);
        if($stmt->execute()) {
            $sid = $conn->insert_id;
            echo "<p style='color:green;'>Customer added successfully. Sale ID: $sid</p>";
        } else {
            echo "<p style='color:red;'>Error adding customer: " . $conn->error . "</p>";
        }
    } else {
        echo "<p style='color:red;'>Please select a valid customer ID</p>";
    }
}

// Handle medicine search
if(isset($_POST['search']) && !empty($_POST['med'])) {
    $med = $conn->real_escape_string($_POST['med']);
    $qry4 = "SELECT * FROM meds where med_name = ?";
    $stmt = $conn->prepare($qry4);
    $stmt->bind_param("s", $med);
    $stmt->execute();
    $result4 = $stmt->get_result();
    $row4 = $result4->fetch_row() ?? array_fill(0, 6, '');
}
?>

<!DOCTYPE html>
<html>

<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" type="text/css" href="nav2.css">
<link rel="stylesheet" type="text/css" href="form3.css">
<link rel="stylesheet" type="text/css" href="table2.css">
<title>New Sales</title>
</head>

<body>

<div class="sidenav">
    <h2 style="font-family:Arial; color:white; text-align:center;"> PHARMACIA </h2>
    <a href="adminmainpage.php">Dashboard</a>
    <button class="dropdown-btn">Inventory
    <i class="down"></i>
    </button>
    <div class="dropdown-container">
        <a href="inventory-add.php">Add New Medicine</a>
        <a href="inventory-view.php">Manage Inventory</a>
    </div>
    <button class="dropdown-btn">Suppliers
    <i class="down"></i>
    </button>
    <div class="dropdown-container">
        <a href="supplier-add.php">Add New Supplier</a>
        <a href="supplier-view.php">Manage Suppliers</a>
    </div>
    <button class="dropdown-btn">Stock Purchase
    <i class="down"></i>
    </button>
    <div class="dropdown-container">
        <a href="purchase-add.php">Add New Purchase</a>
        <a href="purchase-view.php">Manage Purchases</a>
    </div>
    <button class="dropdown-btn">Employees
    <i class="down"></i>
    </button>
    <div class="dropdown-container">
        <a href="employee-add.php">Add New Employee</a>
        <a href="employee-view.php">Manage Employees</a>
    </div>
    <button class="dropdown-btn">Customers
    <i class="down"></i>
    </button>
    <div class="dropdown-container">
        <a href="customer-add.php">Add New Customer</a>
        <a href="customer-view.php">Manage Customers</a>
    </div>
    <a href="sales-view.php">View Sales Invoice Details</a>
    <a href="salesitems-view.php">View Sold Products Details</a>
    <a href="pos1.php">Add New Sale</a>
    <button class="dropdown-btn">Reports
    <i class="down"></i>
    </button>
    <div class="dropdown-container">
        <a href="stockreport.php">Medicines - Low Stock</a>
        <a href="expiryreport.php">Medicines - Soon to Expire</a>
        <a href="salesreport.php">Transactions Reports</a>
    </div>
</div>

<div class="topnav">
    <a href="logout.php">Logout</a>
</div>

<center>
<div class="head">
    <h2> POINT OF SALE</h2>
</div>
</center>

<form action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="post">
    <center>
    <select id="cid" name="cid" required>
        <option value="0" selected disabled>*Select Customer ID (only once for a customer's sales)</option>
        <?php
        $qry = "SELECT c_id FROM customer";
        $result = $conn->query($qry);
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $selected = ($row["c_id"] == $cid) ? "selected" : "";
                echo "<option value='".htmlspecialchars($row["c_id"])."' $selected>".htmlspecialchars($row["c_id"])."</option>";
            }
        }
        ?>
    </select>
    &nbsp;&nbsp;
    <input type="submit" name="custadd" value="Add to Proceed.">
    </center>
</form>

<form method="post">
    <center>
    <select id="med" name="med" required>
        <option value="" selected disabled>Select Medicine</option>
        <?php
        $qry3 = "SELECT med_name FROM meds";
        $result3 = $conn->query($qry3);
        if ($result3->num_rows > 0) {
            while($row = $result3->fetch_assoc()) {
                $selected = ($row["med_name"] == ($_POST['med'] ?? '')) ? "selected" : "";
                echo "<option value='".htmlspecialchars($row["med_name"])."' $selected>".htmlspecialchars($row["med_name"])."</option>";
            }
        }
        ?>
    </select>
    &nbsp;&nbsp;
    <input type="submit" name="search" value="Search">
    </center>
</form>

<br><br><br>

<div class="one row" style="margin-right:160px;">
    <form method="post">
        <div class="column">
            <label for="medid">Medicine ID:</label>
            <input type="number" name="medid" value="<?= htmlspecialchars($row4[0] ?? '') ?>" readonly><br><br>
            
            <label for="mdname">Medicine Name:</label>
            <input type="text" name="mdname" value="<?= htmlspecialchars($row4[1] ?? '') ?>" readonly><br><br>
        </div>
        <div class="column">
            <label for="mcat">Category:</label>
            <input type="text" name="mcat" value="<?= htmlspecialchars($row4[3] ?? '') ?>" readonly><br><br>
            
            <label for="mloc">Location:</label>
            <input type="text" name="mloc" value="<?= htmlspecialchars($row4[5] ?? '') ?>" readonly><br><br>
        </div>
        <div class="column">
            <label for="mqty">Quantity Available:</label>
            <input type="number" name="mqty" value="<?= htmlspecialchars($row4[2] ?? '') ?>" readonly><br><br>
            
            <label for="mprice">Price of One Unit:</label>
            <input type="number" step="0.01" name="mprice" value="<?= htmlspecialchars($row4[4] ?? '') ?>" readonly><br><br>
        </div>
        <label for="mcqty">Quantity Required:</label>
        <input type="number" name="mcqty" min="1" required>
        &nbsp;&nbsp;&nbsp;
        <input type="submit" name="add" value="Add Medicine">&nbsp;&nbsp;&nbsp;

        <?php
        // Handle medicine addition to sale
        if(isset($_POST['add'])) {
            if(!empty($_POST['medid']) && !empty($_POST['mcqty'])) {
                $mid = (int)$_POST['medid'];
                $aqty = (int)$_POST['mqty'];
                $qty = (int)$_POST['mcqty'];
                
                // Get the latest sale ID
                $qry5 = "SELECT sale_id FROM sales ORDER BY sale_id DESC LIMIT 1";
                $result5 = $conn->query($qry5);
                $row5 = $result5->fetch_row();
                $sid = $row5[0] ?? 0;
                
                if($qty > $aqty || $qty <= 0) {
                    echo "<p style='color:red;'>QUANTITY INVALID! Available: $aqty</p>";
                } else {
                    $price = (float)$_POST['mprice'] * $qty;
                    
                    // First check if this medicine already exists in the sale
                    $check_qry = "SELECT * FROM sales_items WHERE sale_id = ? AND med_id = ?";
                    $stmt = $conn->prepare($check_qry);
                    $stmt->bind_param("ii", $sid, $mid);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    
                    if($result->num_rows > 0) {
                        // Medicine already exists in sale - update quantity instead
                        $update_qry = "UPDATE sales_items SET sale_qty = sale_qty + ?, tot_price = tot_price + ? WHERE sale_id = ? AND med_id = ?";
                        $stmt = $conn->prepare($update_qry);
                        $stmt->bind_param("idii", $qty, $price, $sid, $mid);
                        
                        if($stmt->execute()) {
                            echo "<p style='color:green;'>Medicine quantity updated in order successfully!</p>";
                        } else {
                            echo "<p style='color:red;'>Error updating medicine: " . $conn->error . "</p>";
                        }
                    } else {
                        // Medicine doesn't exist in sale - insert new record
                        $insert_qry = "INSERT INTO sales_items(sale_id, med_id, sale_qty, tot_price) VALUES(?, ?, ?, ?)";
                        $stmt = $conn->prepare($insert_qry);
                        $stmt->bind_param("iiid", $sid, $mid, $qty, $price);
                        
                        if($stmt->execute()) {
                            echo "<p style='color:green;'>Medicine added to order successfully!</p>";
                        } else {
                            echo "<p style='color:red;'>Error adding medicine: " . $conn->error . "</p>";
                        }
                    }
                    
                    echo "<br><br> <center>";
                    echo "<a class='button1 view-btn' href='pos2.php?sid=".$sid."'>View Order</a>";
                    echo "</center>";
                }
            } else {
                echo "<p style='color:red;'>Please fill all required fields</p>";
            }
        }
        ?>
    </form>
</div>

<script>
var dropdown = document.getElementsByClassName("dropdown-btn");
var i;

for (i = 0; i < dropdown.length; i++) {
    dropdown[i].addEventListener("click", function() {
        this.classList.toggle("active");
        var dropdownContent = this.nextElementSibling;
        if (dropdownContent.style.display === "block") {
            dropdownContent.style.display = "none";
        } else {
            dropdownContent.style.display = "block";
        }
    });
}
</script>

</body>
</html>