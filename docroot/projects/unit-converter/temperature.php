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
                <li><a href="./weight.php">Weight</a></li>
                <li><a href="#">Temperature</a></li>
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
        <form class="unit-converter" action="./temperature.php" method="POST">
            <fieldset class="field-group">    
                <div>
                    <label for="value">Enter the temperature to convert</label>
                    <br>
                    <input name="value" for="value" type="text" required>
                </div>

                <div class="dropdown-convert-from">
                    <label for="convert-from">Unit to convert from</label>
                    <br>
                    <select name="convert-from" id="convert-from">
                        <option value="celsius">Celsius</option>
                        <option value="fahrenheit">Fahrenheit</option>
                        <option value="kelvin">Kelvin</option>
                    </select>
                </div>
                

                <div class="dropdown-convert-to">
                    <label for="convert-to">Unit to convert to</label>
                    <br>
                    <select name="convert-to" id="convert-to">
                        <option value="celsius">Celsius</option>
                        <option value="fahrenheit">Fahrenheit</option>
                        <option value="kelvin">Kelvin</option>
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

                    // Declare the variables we will use.
                    $value = $convert_from = $convert_to = "";

                    // Validate all variables.
                    $value = validate_input($_POST['value']);
                    $convert_from = validate_input($_POST['convert-from']);
                    $convert_to = validate_input($_POST['convert-to']);
                    $temperature_conversion_table = [
                        'celsius' => array(
                            'celsius' => 1.00,
                            'fahrenheit' => 33.8,
                            'kelvin' => 274.15,
                        ),
                        'fahrenheit' => array(
                            'celsius' => -1.72 * (10 ** 1),
                            'fahrenheit' => 1.00,
                            'kelvin' => 255.9278,
                        ),
                        'kelvin' => array(
                            'celsius' => -2.72 * (10 ** 2),
                            'fahrenheit' => -4.58 * (10 ** 2),
                            'kelvin' => 1.00,
                        ),
                    ];

                    $temperature_abbreviation_table = [
                        'celsius' => '&deg;C',
                        'fahrenheit' => '&deg;F',
                        'kelvin' => 'K',
                    ];

                    foreach ($temperature_conversion_table[$convert_from] as $desired_metric => $conversion_factor) {
                        if ($desired_metric === $convert_to) {
                            $result = $value * $conversion_factor;
                            echo "<div class=\"container\">";
                            echo "<div class=\"results\">";
                            echo "Result of your calculation<br>";
                            echo htmlspecialchars($value) . " " . htmlspecialchars($convert_from) . "(s) = " . htmlspecialchars($result) . " " . htmlspecialchars($desired_metric) . "(s)";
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