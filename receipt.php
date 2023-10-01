<!DOCTYPE html>
<html>
   <head>
      <title>TRIVIA HOTEL AND RESORT RECEIPT</title>
      <link rel="stylesheet" type="text/css" href="style.css">
   </head>
   <body class="body">
      <div class="container">
         <h1 class="header">TRIVIA HOTEL AND RESORT VIP INN BOOKING RECEIPT</h1>
         <?php
            include 'function.php';
            
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $name = $_POST["nama"];
                $phoneNumber = $_POST["phone"];
                $address = $_POST["address"];
                $isMember = $_POST["membership"];
                $membershipType = $_POST["membershipType"];
                $roomType = $_POST["roomType"];
                $numberOfDays = $_POST["numberOfDays"];
            
                $priceDetails = calculatePrice($roomType, $numberOfDays, $membershipType);
                $unitPrice = $priceDetails["unitPrice"];
                $totalPrice = $priceDetails["totalPrice"];
                $discountAmount = $priceDetails["discountAmount"];
                $grandTotal = $priceDetails["grandTotal"];
                ?>
         <br><br>
         <table class="table">
            <h2 class="h2">Customer Details</h2>
            <tr>
               <td class="td">Name:</td>
               <td class="td"><?= $name ?></td>
            </tr>
            <tr>
               <td class="td">Phone Number:</td>
               <td class="td"><?= $phoneNumber ?></td>
            </tr>
            <tr>
               <td class="td">Address:</td>
               <td class="td"><?= $address ?></td>
            </tr>
            <tr>
               <td class="td">Membership:</td>
               <td class="td"><?= $isMember ?></td>
            </tr>
            <tr>
               <td class="td">Membership Type:</td>
               <td class="td"><?= $membershipType ?></td>
            </tr>
         </table>
         <br><br>
         <table class="table">
            <h2 class="h2">Booking Details</h2>
            <tr>
               <td class="td">Room Type:</td>
               <td class="td"><?= $roomType ?></td>
            </tr>
            <tr>
               <td class="td">Number of Days:</td>
               <td class="td"><?= $numberOfDays ?></td>
            </tr>
            <tr>
               <td class="td">Unit Price Per Night:</td>
               <td class="td"><?= $unitPrice ?></td>
            </tr>
         </table>
         <br><br>
         <table class="table">
            <h2 class="h2">Payment Details</h2>
            <tr>
               <td class="td">Total Price:</td>
               <td class="td"><?= $totalPrice ?></td>
            </tr>
            <tr>
               <td class="td">Discount Amount:</td >
               <td class="td"><?= $discountAmount ?></td>
            </tr>
            <tr>
               <td class="td">Grand Total:</td>
               <td class="td"><?= $grandTotal ?></td>
            </tr>
         </table>
         <br><br>
         <form action="index.php" method="post">
            <button type="submit" class="submit-button" name="returnToIndex">Return to Booking</button>
         </form>
         <?php
            } else {
                echo "<p class='no-info'>No booking information available.</p>";
            }
            ?>
      </div>
   </body>
</html>