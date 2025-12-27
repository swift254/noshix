‎<html>
‎
‎<head>
‎    <style>
‎        body {
‎            background-color: green;
‎            font-family: Arial, sans-serif;
‎        }
‎       
‎        h1 {
‎            color: green;
‎            font-size: 2.5em;
‎            text-align: center;
‎            margin-top: 50px;
‎        }
‎       
‎        p {
‎            color: green;
‎            font-size: 1.2em;
‎            text-align: center;
‎            margin-top: 20px;
‎        }
‎       
‎       
‎    </style>
<meta name="google-site-verification" content="7gVVc2MkDwBTkZZ4nkho8XForsR-1rmzD0aEZgnOAJo" />
‎</head>
‎
‎
‎<?php
‎   // Start the session
‎    session_start();
‎
‎ // Retrieve the customer name from the session variable
‎    if (isset($_SESSION['user'])) {
‎        $user = $_SESSION['user'];
‎        $customerName = $user['name'];
‎    } else {
‎        $customerName = "Valued Customer";
‎    }
‎
‎ // Display the thank you message
‎    echo "<h1>Thank You, $customerName!</h1>";
‎    echo
‎"<p>Your order has been received and will be delivered soon.</p>";
‎    ?>
‎</html>
<nav>
‎            <ul>
‎                <section><li><a href="Logout.php">Logout</a></li></section>
‎            </ul>
‎        </nav>
</form>
</body>
<footer>
  <section><p>&copy; 2026 Swift Bee Delivery Application</p></section>
</footer>
‎</html>
