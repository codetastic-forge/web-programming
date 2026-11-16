<!DOCTYPE html>
<html lang="en-US">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width">
    <link rel="stylesheet" href="assets/styles.css">
    <title>Unit Converter</title>
  </head>
  <header>
    <div class="top-menu">
        <div class="header">
            <h1>Unit Converter</h1>
        </div>
        <nav class="navigation">
            <ul class="nav-items">
                <li><a href="./index.php">Length</a></li>
                <li><a href="#">Weight</a></li>
                <li><a href="./temperature.php">Temperature</a></li>
            </ul>
        </nav>
    </div>
  </header>
  <body>
    <section>
    <!-- FORM STARTS HERE! -->
    <?php
    session_start();
    if ((!isset($_POST['value']) && !isset($_POST['convert-from']) && !isset($_POST['convert-to']))):
        if (empty($_SESSION['CSRF_TOKEN'])) {
            $_SESSION['CSRF_TOKEN'] = bin2hex(random_bytes(32));
        }
        ?>
        <form class="unit-converter" action="./weight.php" method="POST">
            <fieldset class="field-group">    
                <div>
                    <label for="value">Enter the weight to convert</label>
                    <br>
                    <input name="value" for="value" type="text" required>
                </div>

                <div class="dropdown-convert-from">
                    <label for="convert-from">Unit to convert from</label>
                    <br>
                    <select name="convert-from" id="convert-from">
                        <option value="milligram" selected>milligram</option>
                        <option value="gram" selected>gram</option>
                        <option value="kilogram" selected>kilogram</option>
                        <option value="ounce" selected>ounce</option>
                        <option value="pound" selected>pound</option>
                    </select>
                </div>
                

                <div class="dropdown-convert-to">
                    <label for="convert-to">Unit to convert to</label>
                    <br>
                    <select name="convert-to" id="convert-to">
                        <option value="milligram" selected>milligram</option>
                        <option value="gram" selected>gram</option>
                        <option value="kilogram" selected>kilogram</option>
                        <option value="ounce" selected>ounce</option>
                        <option value="pound" selected>pound</option>
                    </select>
                </div>
                
                <div class="btn-group">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['CSRF_TOKEN'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                    <button type="submit">Convert</button>
                </div>
            </fieldset>
        </form>
        <!-- END OF FORM -->
        <?php 
            elseif (($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['value']) && isset($_POST['convert-from']))):
                $token = $_POST['csrf_token'] ?? '';

                if (empty($_SESSION['CSRF_TOKEN']) || empty($token) || !hash_equals($_SESSION['CSRF_TOKEN'], $token)) {
                    // No token? No submission!
                    http_response_code(403);
                    die("Invalid CSRF token");
                } else {
                    // Create validate input function and then process the submitted values.
                    function validate_input($data) {
                        $data = trim($data);
                        $data = stripslashes($data);
                        $data = htmlspecialchars($data);
                        return $data;
                    }

                    $value = $convert_from = $convert_to = "";

                    $value = validate_input($_POST['value']);
                    $convert_from = validate_input($_POST['convert-from']);
                    $convert_to = validate_input($_POST['convert-to']);
                    $weight_conversion_table = [
                        'miligram' => array(
                            'miligram' => 1.00, 
                            'gram' => 0.001, 
                            'kilogram' => 1.00 * (10 ** -6),
                            'ounce' => 2.20 * (10 ** -6), 
                            'pound' => 3.53 * (10 ** -6),
                        ),
                        'gram' => array(
                            'miligram' => 1000,
                            'gram' => 1.00,
                            'kilogram' => 0.001,
                            'ounce' => 0.035274,
                            'pound' => 0.002205,
                        ),
                        'kilogram' => array(
                            'miligram' => 1000000,
                            'gram' => 1000,
                            'kilogram' => 1.00,
                            'ounce' => 35.274,
                            'pound' => 2.2046,
                        ),
                        'ounce' => array(
                            'miligram' => 28349.52,
                            'gram' => 28.3495,
                            'kilogram' => 0.02835,
                            'ounce' => 1.00,
                            'pound' => 0.0625,
                        ),
                        'pound' => array(
                            'miligram' => 453592.37,
                            'gram' => 453.5924,
                            'kilogram' => 0.453592,
                            'ounce' => 16,
                            'pound' => 1.00,
                        ),
                    ];

                    $weight_abbreviation_table = [
                        'milligram' => 'mg', 
                        'gram' => 'g', 
                        'kilogram' => 'kg', 
                        'ounce' => 'oz', 
                        'pound' => 'lb',
                    ];

                    foreach ($weight_conversion_table[$convert_from] as $desired_metric => $conversion_factor) {
                        if ($desired_metric === $convert_to) {
                            $result = $value * $conversion_factor;
                            echo "<div class=\"container\">";
                            echo "<div class=\"results\">";
                            echo "Result of your calculation<br>";
                            echo htmlspecialchars($value) . " " . htmlspecialchars($weight_abbreviation_table[$convert_from]) . " = " . htmlspecialchars($result) . " " . htmlspecialchars($weight_abbreviation_table[$desired_metric]);
                            echo "</div>";
                            echo "<div class=\"btn-reset\">";
                            echo "<button type=\"reset\" onclick=\"location.href='./'\">Reset</button>";
                            echo "</div>";
                            echo "</div>";
                            break;
                        }
                    }
                    $_SESSION['CSRF_TOKEN'] = bin2hex(random_bytes(32));
                }
                else:
                    echo "The form is unavailable, please try again later!";
                endif; 
        ?>
    </section>
  </body>
</html>