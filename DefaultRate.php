
<html>
<head>
  <style>
table {
  color: Black;
  font-family: arial, sans-serif;
  border-collapse: collapse;
  width: 100%;
  border: 2px solid #DB9D00; /* fixed hex color */
}

body {
  margin-top: 130px;
  background-image: url('back3.png');
  background-size: 100% 100%; 
}

th {
  height: 50px;
  border: 2px solid Black;
  text-align: center;
  padding: 6px;
}

td {
  height: 40px;
  border: 2px solid Black;  
  text-align: center;
  padding-left: 20px;
  padding: 8px;  
}

thead {
  font-size: 35px;
  font-weight: bold;
  /* background-color: #D1CCCB; */
}

tbody {
  font-size: 35px;
  font-weight: bold;
  /* color: white; */
}

/* 🔹 Customize a particular row */
tr.special-row td {
  font-size: 40px;
  font-weight: bold;
  color: Black;           /* custom text */
  text-align: center;
}

/* 🔹 Customize a particular column (2nd column here) */
td:nth-child(3) {
  color: Black;
  font-size: 30px;
  text-align: center;
}

td:nth-child(2) {
  color: Black;
  font-size: 30px;
  text-align: center;
}

td:nth-child(1) {
  color: Black;
  font-size: 30px;
  text-align: left;
  padding-left: 85px;
}

/* 🔹 Customize a single cell by ID */
td#highlight {
  
  font-size: 40px;
  font-weight: bold;
  text-align: left;
  padding-left: 110px;
}

h1{
font-family: arial, sans-serif;
text-align:center;
color: DB9D00;
}

</style>
</head>
<body>

<?php

// ----------------------------API -------------------------------
$url = "https://acmepadm.com:4000/tvapi/branchrates";

// Username and Password
$username = "8999767184";
$password = "42fa435e-d09e-427b-8f26-d4f3a4f8c5fcd7848bdd-21d8-4490-a9b7-deba401f7f82";

// Initialize cURL session
$ch = curl_init();


// Initialize cURL session
$ch = curl_init();

// Set cURL options
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
curl_setopt($ch, CURLOPT_USERPWD, "$username:$password");
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Ignore SSL verification if needed
curl_setopt($ch, CURLOPT_POST, true); // Use POST method
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);


// Execute API request
$response = curl_exec($ch);
$http_status = curl_getinfo($ch, CURLINFO_HTTP_CODE);

// Check for errors
if (curl_errno($ch) && $http_status != 200) {
   // echo "cURL Error: " . curl_error($ch);
   
   $dttime = $_GET["dttime"];   

   for ($i = 1; $i <= 8; $i++) {
        ${"purity" . $i . "_1"} = isset($_GET["rw" . $i . "p"]) ? $_GET["rw" . $i . "p"] : "";
        ${"rate" . $i . "_1"}   = isset($_GET["rw" . $i . "r1"]) ? $_GET["rw" . $i . "r1"] : "";
        ${"rate" . $i . "_2"}   = isset($_GET["rw" . $i . "r2"]) ? $_GET["rw" . $i . "r2"] : "";
        ${"rate" . $i . "_3"}   = isset($_GET["rw" . $i . "r3"]) ? $_GET["rw" . $i . "r3"] : "";
        ${"rate" . $i . "_4"}   = isset($_GET["rw" . $i . "r4"]) ? $_GET["rw" . $i . "r4"] : "";
    }


}else {
   // echo "API Response: " . $response;

   // Decode API Response   For All Purity Rates
$data = json_decode($response, true);

if ($data && isset($data["currentRates"]) && is_array($data["currentRates"])) {
    $allRates = array_values($data["currentRates"]); // Process all rates (no filter)

    // Loop through each rate
    foreach ($allRates as $index => $rate) {
        // Creating variable names dynamically
        $purityVar = "purity" . ($index + 1) . "_1";
        $rateVar1 = "rate" . ($index + 1) . "_1";
        $rateVar2 = "rate" . ($index + 1) . "_2";
        $rateVar3 = "rate" . ($index + 1) . "_3";
        $rateVar4 = "rate" . ($index + 1) . "_4";

        // Assigning values to dynamically created variables
        ${$purityVar} = isset($rate["purityDesc"]) ? $rate["purityDesc"] : "";
        ${$rateVar1}  = isset($rate["saleRate"]) ? $rate["saleRate"] : "";
        ${$rateVar2}  = isset($rate["urdRate"]) ? $rate["urdRate"] : "";
        ${$rateVar3}  = isset($rate["exchangeRate"]) ? $rate["exchangeRate"] : "";
        ${$rateVar4}  = isset($rate["lastUpdateTime"]) ? $rate["lastUpdateTime"] : "";

        // Print extracted values
        //echo "Rate " . ($index + 1) . " - Purity: " . ${$purityVar} . ", Sale Rate: " . ${$rateVar1} . ", Urd Rate: " . ${$rateVar2} . ", Exchange Rate: " . ${$rateVar3} . ", Last Update: " . ${$rateVar4} . "<br>";
    }
} else {
    //echo "Invalid API Response or No Rates Found";
}

//---------------------------------------------------------------------------------------------------



}

// Close cURL session
curl_close($ch);



$rate1_1   = $rate1_1  ;
$rate1_2   = $rate1_2  ;
$rate1_3   = $rate1_3  ;
$rate1_4   = $rate1_4  ;

$rate2_1   = $rate2_1  ;
$rate2_2   = $rate2_2  ;
$rate2_3   = $rate2_3  ;
$rate2_4   = $rate2_4  ;

$rate3_1   = $rate3_1  ;
$rate3_2   = $rate3_2  ;
$rate3_3   = $rate3_3  ;
$rate3_4   = $rate3_4  ;


$rate4_1   = $rate4_1  ;
$rate4_2   = $rate4_2  ;
$rate4_3   = $rate4_3  ;
$rate4_4   = $rate4_4  ;


$rate5_1   = $rate5_1  ;
$rate5_2   = $rate5_2  ;
$rate5_3   = $rate5_3  ;
$rate5_4   = $rate5_4  ;


$rate6_1   = $rate6_1  ;
$rate6_2   = $rate6_2  ;
$rate6_3   = $rate6_3  ;
$rate6_4   = $rate6_4  ;


$rate7_1   = $rate7_1  ;
$rate7_2   = $rate7_2  ;
$rate7_3   = $rate7_3  ;
$rate7_4   = $rate7_4  ;

$rate8_1   = $rate8_1  ;
$rate8_2   = $rate8_2  ;
$rate8_3   = $rate8_3  ;
$rate8_4   = $rate8_4  ;



	if (empty($rate1_1)) $rate1_1="";
	if (empty($rate2_1)) $rate2_1="";
	if (empty($rate3_1)) $rate3_1="";
	if (empty($rate4_1)) $rate4_1="";
	if (empty($rate5_1)) $rate5_1="";
	if (empty($rate6_1)) $rate6_1="";
	if (empty($rate7_1)) $rate7_1="";
	if (empty($rate8_1)) $rate8_1="";
	if (empty($rate9_1)) $rate9_1="";
	if (empty($rate10_1)) $rate10_1="";

	if (empty($rate1_2)) $rate1_2="";
	if (empty($rate2_2)) $rate2_2="";
	if (empty($rate3_2)) $rate3_2="";
	if (empty($rate4_2)) $rate4_2="";
	if (empty($rate5_2)) $rate5_2="";
	if (empty($rate6_2)) $rate6_2="";
	if (empty($rate7_2)) $rate7_2="";
	if (empty($rate8_2)) $rate8_2="";
	if (empty($rate9_2)) $rate9_2="";
	if (empty($rate10_2)) $rate10_2="";


	if (empty($rate1_3)) $rate1_3="";
	if (empty($rate2_3)) $rate2_3="";
	if (empty($rate3_3)) $rate3_3="";
	if (empty($rate4_3)) $rate4_3="";
	if (empty($rate5_3)) $rate5_3="";
	if (empty($rate6_3)) $rate6_3="";
	if (empty($rate7_3)) $rate7_3="";
	if (empty($rate8_3)) $rate8_3="";
	if (empty($rate9_3)) $rate9_3="";
	if (empty($rate10_3)) $rate10_3="";


	if (empty($rate1_4)) $rate1_4="";
	if (empty($rate2_4)) $rate2_4="";
	if (empty($rate3_4)) $rate3_4="";
	if (empty($rate4_4)) $rate4_4="";
	if (empty($rate5_4)) $rate5_4="";
	if (empty($rate6_4)) $rate6_4="";
	if (empty($rate7_4)) $rate7_4="";
	if (empty($rate8_4)) $rate8_4="";
	if (empty($rate9_4)) $rate9_4="";
	if (empty($rate10_4)) $rate10_4="";


echo "<br>";

//----------Time Date Rate Change------
$timestampMillis = $rate1_4  ;

// Convert to seconds
$timestamp = $timestampMillis / 1000;

// Create DateTime object
$datetime = new DateTime("@$timestamp"); // "@" treats it as a UNIX timestamp in seconds

// Set time zone to IST
$datetime->setTimezone(new DateTimeZone('Asia/Kolkata'));

$dttime = $datetime->format("d M Y h:i:s A T");

//----------------------

// echo "<h1>" . $dttime . "</h1>";

  //$RowStyle = "style=font-size:40px; font-weight: bold";
//  $RowStyle = "style=font-weight: bold";
  $RowStyle = "";
echo '<table style="width:80%; margin-left:auto;margin-right:auto;" >
<thead>
<tr class="special-row">
<td width="40%" id="highlight"="ITEM" align="center">ITEM</td>
<td width="40%"  align="center">     RATE <span style="font-size:15px;">( Per Gram )</span></td>
<td width="40%"  align="center">URD</td>

</tr>
 </thead>';

  echo "<tbody>";
  echo "<tr $RowStyle>";
  echo "<td>" . (int)$purity1_1 . " ct</td>";
  echo "<td>" . $rate1_1 . "</td>";
  echo "<td>" . $rate1_2 . "</td>";
  echo "</tr>";



  echo "<tr $RowStyle>";
  echo "<td>" . (int)$purity2_1 . " ct </td>";
  echo "<td>" . $rate2_1 . "</td>";
  echo "<td>" . $rate2_2 . "</td>";
  echo "</tr>";



  echo "<tr $RowStyle>";
  echo "<td >" . (int)$purity3_1 . " ct</td>";
  echo "<td>" . $rate3_1 . "</td>";
  echo "<td>" . $rate3_2 . "</td>";
  echo "</tr>";


  echo "<tr $RowStyle>";
  echo "<td> Silver ( Pure ) </td>";
  echo "<td>" .   $rate4_1 . "</td>";
  echo "<td>" .   $rate4_2 . "</td>";
  echo "</tr>";

  echo "<tr $RowStyle>";
  echo "<td> Silver ( Fancy )</td>";
  echo "<td>" .   $rate5_1 .   "</td>";
  echo "<td>" .   $rate5_2 .   "</td>";
  echo "</tr>";
 
/*
  echo "<tr $RowStyle>";
  echo "<td>" . $purity6_1 . " </td>";
  echo "<td>" .   $rate6_1 . " </td>";
  echo "<td>" .   $rate6_2 . " </td>";
 
  echo "</tr>";
  echo "</tbody>";

  echo "<tr $RowStyle>";
  echo "<td>" . $purity8_1 . "</td>";
  echo "<td>" .   $rate8_1 . "</td>";
  echo "<td>" .   $rate8_2 . "</td>";
  echo "<td>" .   $rate8_3 . "</td>";
  echo "</tr>";

  echo "<tr $RowStyle>";
  echo "<td>" . $purity9_1 . "</td>";
  echo "<td>" .   $rate9_1 . "</td>";
  echo "<td>" .   $rate9_2 . "</td>";
  echo "<td>" .   $rate9_3 . "</td>";
  echo "</tr>";

  echo "<tr $RowStyle>";
  echo "<td>" . $purity10_1 . "</td>";
  echo "<td>" .   $rate10_1 . "</td>";
  echo "<td>" .   $rate10_2 . "</td>";
  echo "<td>" .   $rate10_3 . "</td>";
  echo "</tr>";
*/

echo "</table>";


?>


</body>
</html>

