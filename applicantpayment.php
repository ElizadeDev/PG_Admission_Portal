<?php //error_reporting(0);
session_start();
ob_start();
require_once("includes/connection.php");
require_once("includes/class.php");
$id = $_SESSION['user_id'];
$row = $pro->retainData('user', 'id', $id); //print json_encode($row); exit;  return data from user tb

$payments = $db->query("SELECT * FROM progpayment");



//when the submit button is clicked ..insert some basic data into the payment table..
if (isset($_POST['ConfirmPayment'])) {

    $getUser = $db->query("SELECT * FROM user WHERE id='$id'");
    $rowData = $getUser->fetch_assoc();

    $ispaid = $rowData['ispaid'];
    $email = $_SESSION['email'];
    $trID = 'EUPG'. $pro->win_hash(11); //generate a changing transaction id
    //check if user has paid ...  if user has not paid keep inserting in the payment table..

    if ($ispaid != 1) {
        $db->query("INSERT INTO payment(id,email,trans_id) VALUES('$id', '$email','$trID')");
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title>Elizade University</title>
    <meta content="Admin Dashboard" name="description" />
    <meta content="Themesbrand" name="author" />
    <link rel="shortcut icon" href="assets/images/elizlogo.jpg">
    <!--Jquery steps CSS -->
    <!-- <link rel="stylesheet" href="plugins/jquery-steps/jquery.steps.css"> -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet" type="text/css">
    <link href="assets/css/icons.css" rel="stylesheet" type="text/css">
    <link href="assets/css/style.css" rel="stylesheet" type="text/css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
</head>

<body>
    <!-- Navigation Bar-->
    <?php include('includes/metas.php'); ?>

    <!-- page wrapper start -->
    <div class="container">
        <div class="container-fluid">
            <div class="page-title-box">
                <div class="row align-items-center">
                    <div class="col-sm-12 mt-3">
                        <h1 class="page-title text-uppercase">Choose the appropriate payment information. </h1>
                        <div class="card">
                            <?php
                            //REMITA
                            // LIVE CREDENTIALS
                            $liveCredentials = [
                                'ServiceTypeId' => "9908522211",
                                'ApiKey' => "046157",
                                'MerchantId' => "10115426386",
                                'URL' => "https://login.remita.net/remita/exapp/api/v1/send/api/echannelsvc/merchant/api/paymentinit",
                                'key' => "RVV8MTAxMTU0MjYzODZ8YmE2NmZiMGM5MmExNTY0N2ExYTg0YjA2MGI3N2Q1ZDU4YjNiYTlmMDViZGFmOTQ5NDVmNzgwOGM0MTRhMzgyYjA2ZDU0MTlkNDYyODg0Y2MzZTVhOGQ2ZWYzYmRjNTgwMmQxNzkxMWYzZTk5MzhlNDhmMTcyMzdiMjIxNjU3NGY=",
                                'PayInlineScript' => 'https://login.remita.net/payment/v1/remita-pay-inline.bundle.js',
                            ];

                            // DEMO CREDENTIALS
                            $demoCredentials = [
                                'ServiceTypeId' => "4430731",
                                'ApiKey' => "1946",
                                'MerchantId' => "2547916",
                                'URL' => "https://demo.remita.net/remita/exapp/api/v1/send/api/echannelsvc/merchant/api/paymentinit",
                                'key' => "QzAwMDAyNzEyNTl8MTEwNjE4NjF8OWZjOWYwNmMyZDk3MDRhYWM3YThiOThlNTNjZTE3ZjYxOTY5NDdmZWE1YzU3NDc0ZjE2ZDZjNTg1YWYxNWY3NWM4ZjMzNzZhNjNhZWZlOWQwNmJhNTFkMjIxYTRiMjYzZDkzNGQ3NTUxNDIxYWNlOGY4ZWEyODY3ZjlhNGUwYTY=",
                                'PayInlineScript' => 'https://demo.remita.net/payment/v1/remita-pay-inline.bundle.js',
                            ];

                            // Choose the appropriate set of credentials based on environment or configuration
                            $isLiveEnvironment = false; // Set to true for live environment, false for demo
                            
                            $remita = $isLiveEnvironment ? $liveCredentials : $demoCredentials;

                            if (isset($_POST['desc']) && isset($_POST['amount']) && isset($_POST['ConfirmPayment'])) { ?>
                                <div class="card-header" style="background-color: #1f0844; color: #ffffff">
                                    <h4> Please Confirm your Payment information </h4>
                                </div>
                                <div class="card-body">
                                    <?php
                                    $email = $_SESSION['email'];
                                    $amount = $_POST['amount'];

                                    // Extract individual variables from the selected credentials
                                    $ServiceTypeId = isset($remita['ServiceTypeId']) ? $remita['ServiceTypeId'] : null;
                                    $ApiKey = isset($remita['ApiKey']) ? $remita['ApiKey'] : null;
                                    $MerchantId = isset($remita['MerchantId']) ? $remita['MerchantId'] : null;

                                    // Include the Remita PayInline script in HTML
                                    echo '<script type="text/javascript" src="' . $remita['PayInlineScript'] . '"></script>';
                                    
                                    $Firstname = $rowData['firstname'];
                                    $Surname = $rowData['surname'];
                                    $Phone = $rowData['phone'];
                                    $Desc = $_POST['desc'];

                                    // Concatenate parameters for hashing
                                    $hashInput = $MerchantId . $ServiceTypeId . $trID . $amount . $ApiKey;

                                    // Generate SHA-512 hash
                                    $hash = hash('sha512', $hashInput);

                                    // Prepare data array
                                    $data = [
                                        'serviceTypeId' => $ServiceTypeId,
                                        'amount' => $amount,
                                        'orderId' => $trID,
                                        'payerName' => $Surname . ' ' . $Firstname,
                                        'payerEmail' => $email,
                                        'payerPhone' => $Phone,
                                        'description' => $Desc,
                                    ];

                                    // Convert data array to JSON
                                    $jsonPayload = json_encode($data);

                                    // Initialize cURL session
                                    $curl = curl_init();
                                    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

                                    // Set cURL options
                                    curl_setopt_array($curl, [
                                        CURLOPT_URL => $remita['URL'],
                                        CURLOPT_RETURNTRANSFER => true,
                                        CURLOPT_ENCODING => '',
                                        CURLOPT_MAXREDIRS => 10,
                                        CURLOPT_TIMEOUT => 0,
                                        CURLOPT_FOLLOWLOCATION => true,
                                        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                                        CURLOPT_CUSTOMREQUEST => 'POST',
                                        CURLOPT_POSTFIELDS => $jsonPayload,
                                        CURLOPT_HTTPHEADER => [
                                                'Content-Type: application/json',
                                                "Authorization: remitaConsumerKey=$MerchantId, remitaConsumerToken=$hash",
                                            ],
                                    ]);

                                    // Execute cURL session and get the response
                                    $response = curl_exec($curl);

                                    // Check for cURL errors
                                    if (curl_errno($curl)) {
                                        echo 'Curl error: ' . curl_error($curl);
                                        // Handle the error as needed
                                    } else {
                                        $jsonStart = strpos($response, '(') + 1;
                                        $jsonEnd = strrpos($response, ')');
                                        $jsonLength = $jsonEnd - $jsonStart;

                                        $json = substr($response, $jsonStart, $jsonLength);

                                        // Decode the JSON data
                                        $responseData = json_decode($json, true);

                                        // Check if RRR is present in the response
                                        if (isset($responseData['RRR'])) {
                                            // Assign the RRR to a variable
                                            $RRR = $responseData['RRR'];
                                        }
                                    }

                                    // Close cURL session
                                    curl_close($curl);
                                    ?>
                                    <form id="payment-form">
                                        <input type='hidden' name='TRANSACTION_ID' value="<?php echo $trID ?>">
                                        <input type='hidden' name='EMAIL' value='<?php echo $email; ?>'>
                                        <input type='hidden' name='CURRENCY_CODE' value='NGN'>
                                        <input type='hidden' name='firstname' value='<?php echo $rowData['firstname']; ?>'>
                                        <input type='hidden' name='surname' value='<?php echo $rowData['surname']; ?>'>
                                        <div class="form-group">
                                            <label for="description">Payment Description</label>
                                            <input type="text" class="form-control" name="DESCRIPTION"
                                                value="<?php echo $_POST['desc'] ?>" readonly>
                                        </div>
                                        <div class="form-group">
                                            <label for="description">Amount</label>
                                            <input type="text" class="form-control" name="AMOUNT"
                                                value="<?php echo $amount; ?>" readonly>
                                        </div>

                                        <div class="form-group">
                                            <label for="description">RRR</label>
                                            <input type="text" class="form-control" name="RRR" value="<?php echo $RRR; ?>"
                                                readonly>
                                        </div>
                                        <div class="form-group">
                                            <a href="applicantpayment.php" type="submit"
                                                class="btn btn-outline-primary ml-2 mt-1">
                                                <i class="fa fa-arrow-left"></i> Back</a>
                                            <button type="submit" class="btn btn-outline-primary mt-1"
                                                onclick="makePayments(); return false;">Proceed to Payment <i class="fa fa-arrow-right"></i></button>
                                        </div>
                                    </form>
                                </div>
                            <?php } else { ?>
                                <div class="card-header">
                                    <h4> Application Payment </h4>
                                </div>
                                <div class="card-body">
                                    <form method="POST" action="#">
                                        <div class="form-group">
                                            <label for="description">Payment Description</label>
                                            <select name="desc" id="desc" class="form-control" onchange="myfunc()" required>
                                                <option value="" disabled selected>select item</option>
                                                <?php
                                                while ($result = $payments->fetch_assoc()) { ?>
                                                    <option value="<?php echo $result['description']; ?>">
                                                        <?php echo $result['description']; ?>
                                                    </option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="description">Amount</label>
                                            <input type="text" name="amount" class="form-control" id="amount" readonly />
                                        </div>
                                        <div class="form-group">
                                            <button type="submit" name="ConfirmPayment"
                                                class="btn btn-outline-primary">Submit</button>
                                        </div>
                                    </form>

                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- end container-fluid -->

    </div>
    <!-- page wrapper end -->

    <!-- Footer -->
    <?php include('includes/footer.php'); ?>
    <!-- End Footer -->


    <!-- jQuery  -->
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/jquery.slimscroll.js"></script>
    <script src="assets/js/waves.min.js"></script>

    <!-- form wizard -->
    <script src="plugins/jquery-steps/jquery.steps.min.js"></script>

    <!-- App js -->
    <script src="assets/js/app.js"></script>

    <?php include('includes/fader.php'); ?>
    <script>
        function myfunc() {
            let desc = $("#desc").val();  //note that value is used for number and val for all data types..
            $.post("selectamount.php", { desc: desc }, function (data, status) {
                $("#amount").val(data);
            });
        }
    </script>
    <script>
        $(function () {
            $("#form-horizontal").steps({
                headerTag: "h3",
                bodyTag: "fieldset",
                transitionEffect: "slide"
            });
        });
    </script>
    <script>
        var Remitakey = "<?php echo $remita['key']; ?>";
        function makePayments() {
            var form = document.querySelector("#payment-form");
            var paymentEngine = RmPaymentEngine.init({
                key: Remitakey,
                processRrr: true,
                transactionId: form.querySelector('input[name="TRANSACTION_ID"]').value,
                channel: "CARD,USSD,QR,PAYWITHREMITA,PHONENUMBER,WALLET,ENAIRA,BANK,IBANK,BRANCH",
                customerId: form.querySelector('input[name="EMAIL"]').value,
                firstName: form.querySelector('input[name="firstname"]').value,
                lastName: form.querySelector('input[name="surname"]').value,
                email: form.querySelector('input[name="EMAIL"]').value,
                amount: form.querySelector('input[name="AMOUNT"]').value,
                narration: form.querySelector('input[name="DESCRIPTION"]').value,
                extendedData: {
                    customFields: [
                        {
                            name: "RRR",
                            value: form.querySelector('input[name="RRR"]').value,
                        }
                    ]
                },

                onSuccess: function (response) {
                    console.log('callback Successful Response', response);
                    $.ajax({
                        url: './remitaresponse.php',
                        type: 'POST',
                        data: response,
                        success: function (data) {
                            console.log('Payment saved to database', data);
                            window.location.href = './index.php';
                        },
                        error: function (error) {
                            console.log('Error saving payment to database', error);
                            alert('fail');
                            window.location.href = './applicantpayment.php';
                        }
                    });
                },

                onError: function (response) {
                    console.log('callback Error Response', response);
                    alert('stop2');
                    window.location.href = './applicantpayment.php';
                },
                onClose: function () {
                    console.log("closed");
                    window.location.href = './applicantpayment.php';
                }
            });
            paymentEngine.showPaymentWidget();
        }

    </script>
</body>

</html>