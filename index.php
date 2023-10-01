<!DOCTYPE html>
<html>
   <head>
      <title>TRIVIA HOTEL AND RESORT</title>
      <link rel="stylesheet" type="text/css" href="style.css">
   </head>
   <body class="body">
      <div class="container">
         <h1 class="h1">TRIVIA HOTEL AND RESORT</h1>
         <h1 class="colorh1">(VIP INN)</h1>
         <hr>
         <br>
         <form action="receipt.php" method="post">
            <table class="table">
               <tr>
                  <td class="td"><label for="nama">Name:</label></td>
                  <td class="td"><input type="text" name="nama" id="nama" class="input-field" required></td>
               </tr>
               <tr>
                  <td class="td"><label for="phone">Phone Number:</label></td>
                  <td class="td"><input type="number" name="phone" id="phone" class="input-field" required></td>
               </tr>
               <tr>
                  <td class="td"><label for="address">Address:</label></td>
                  <td class="td"><textarea name="address" id="address" rows="4" cols="50" class="input-field" required></textarea></td>
               </tr>
               <tr>
                  <td class="td"><label for="membership">Are You A Member?</label></td>
                  <td class="td">
                     <input type="radio" name="membership" value="yes" id="membership_yes" class="input" required> Yes
                     <input type="radio" name="membership" value="no" id="membership_no" class="input" required> No
                  </td>
               </tr>
               <tr>
                  <td class="td"><label for="membershipType">Membership Type:</label></td>
                  <td class="td">
                     <select name="membershipType" id="membershipType" class="select-field">
                        <option value="">- Choose Membership Type -</option>
                        <option value="vip">VIP</option>
                        <option value="gold">Gold</option>
                     </select>
                  </td>
               </tr>
               <tr>
                  <td colspan="2" class="td">
                     <h2>Room Details</h2>
                     <table class="center">
                        <tr>
                           <th class="th">Room Image</th>
                           <th class="th">Room Type</th>
                           <th class="th">Price Per Night</th>
                        </tr>
                        <tr>
                           <td class="td"><img src="image/bilik3.jpg" alt="Sultan Room" class="img"></td>
                           <td class="td">Sultan</td>
                           <td class="td">RM 500</td>
                        </tr>
                        <tr>
                           <td class="td"><img src="image/bilik1.jpg" alt="Elit Room" class="img"></td>
                           <td class="td">Elit</td>
                           <td class="td">RM 350</td>
                        </tr>
                        <tr>
                           <td class="td"><img src="image/bilik2.jpg" alt="Bajet Room" class="img"></td>
                           <td class="td">Bajet</td>
                           <td class="td">RM 100</td>
                        </tr>
                     </table>
                  </td>
               </tr>
               <tr>
                  <td class="td"><label for="roomType">Choose Room Type:</label></td>
                  <td class="td">
                     <select name="roomType" id="roomType" class="select-field" required>
                        <option value="pilih">- Choose Room Type -</option>
                        <option value="Sultan">SULTAN</option>
                        <option value="Elit">ELIT</option>
                        <option value="Bajet">BAJET</option>
                     </select>
                  </td>
               </tr>
               <tr>
                  <td class="td"><label for="numberOfDays">Number of Days:</label></td>
                  <td class="td"><input type="number" name="numberOfDays" id="numberOfDays" class="input-field" min="1" required></td>
               </tr>
            </table>
            <button type="submit" class="submit-button">BOOK NOW</button>
         </form>
      </div>
   </body>
</html>