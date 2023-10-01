<?php
   function calculatePrice($roomType, $numberOfDays, $membershipType) {
       $roomPrices = [
           "Sultan" => 500,
           "Elit" => 350,
           "Bajet" => 100,
       ];
   
       $unitPrice = 0;
       if (isset($roomPrices[$roomType])) {
           $unitPrice = $roomPrices[$roomType];
       }
   
       $discount = 0;
       if ($membershipType === 'vip') {
           $discount = $unitPrice * $numberOfDays * 0.15;
       } elseif ($membershipType === 'gold') {
           $discount = $unitPrice * $numberOfDays * 0.10;
       }
   
       $totalPrice = $unitPrice * $numberOfDays;
       $grandTotal = $totalPrice - $discount;
   
       return [
           "unitPrice" => "RM " . $unitPrice,
           "totalPrice" => "RM " . $totalPrice,
           "discountAmount" => "RM " . $discount,
           "grandTotal" => "RM " . $grandTotal,
       ];
   }
   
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
   }
?>