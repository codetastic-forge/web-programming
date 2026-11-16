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
                <li><a href="#">Length</a></li>
                <li><a href="./weight.php">Weight</a></li>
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
        <form class="unit-converter" action="./index.php" method="POST">
            <fieldset class="field-group">    
                <div>
                    <label for="value">Enter the length to convert</label>
                    <br>
                    <input name="value" for="value" type="text" required>
                </div>

                <div class="dropdown-convert-from">
                    <label for="convert-from">Unit to convert from</label>
                    <br>
                    <select name="convert-from" id="convert-from">
                        <option value="millimeter" selected>millimeter</option>
                        <option value="centimeter">centimeter</option>
                        <option value="meter">meter</option>
                        <option value="kilometer">kilometer</option>
                        <option value="inch">inch</option>
                        <option value="foot">foot</option>
                        <option value="yard">yard</option>
                        <option value="mile">mile</option>
                    </select>
                </div>
                

                <div class="dropdown-convert-to">
                    <label for="convert-to">Unit to convert to</label>
                    <br>
                    <select name="convert-to" id="convert-to">
                        <option value="millimeter">millimeter</option>
                        <option value="centimeter" selected>centimeter</option>
                        <option value="meter">meter</option>
                        <option value="kilometer">kilometer</option>
                        <option value="inch">inch</option>
                        <option value="foot">foot</option>
                        <option value="yard">yard</option>
                        <option value="mile">mile</option>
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
                    $length_conversion_table = [
                        'millimeter' => array( 
                            'millimeter' => 1.00, 'centimeter' => 0.1, 'kilometer' => 1.00 * (10 ** -6),
                            'meter' => 0.001, 'inch' => 0.03937, 'foot' => 0.003281, 'yard', 'mile',
                        ),
                        'centimeter' => array( 
                            'millimeter' => 10, 'centimeter' => 1.00, 'kilometer' => 1.00 * (10 ** -5),
                            'meter' => 0.01, 'inch' => 0.393701, 'foot' => 0.032808, 'yard', 'mile',
                        ),
                        'kilometer' => array( 
                            'millimeter' => 1000000, 'centimeter' => 100000, 'kilometer' => 1.00,
                            'meter' => 1000, 'inch' => 39370.08, 'foot' => 3280.84, 'yard', 'mile',
                        ),
                        'meter' => array( 
                            'millimeter' => 1000, 'centimeter' => 100, 'kilometer' => 0.001,
                            'meter' => 1.00, 'inch' => 39.3701, 'foot' => 3.2808, 'yard', 'mile',
                        ),
                        'inch' => array( 
                            'millimeter' => 25.4, 'centimeter' => 2.54, 'kilometer' => (2.54 ** -5),
                            'meter' => 0.0254, 'inch' => 1.00, 'foot' => 0.083333, 'yard', 'mile',
                        ),
                        'foot' => array( 
                            'millimeter' => 304.8, 'centimeter' => 30.48, 'kilometer' => 0.000305,
                            'meter' => 0.3048, 'inch' => 12, 'foot' => 1.00, 'yard', 'mile',
                        ),
                        'yard' => array( 
                            'millimeter' => 914, 'centimeter' => 91, 'kilometer' => 0.000914,
                            'meter' => 0.914, 'inch' => 36, 'foot' => 3, 'yard' => 1.00, 'mile' => 0.000568,
                        ),
                        'mile' => array( 
                            'millimeter' => 1609344, 'centimeter' => 160934, 'kilometer' => 2,
                            'meter' => 1609, 'inch' => 63360, 'foot' => 1, 'yard' => 1760, 'mile' => 1.00,
                        ),
                    ];
                
                    $length_abbreviations_table = [
                        'millimeter' => 'mm',
                        'centimeter' => 'cm',
                        'meter' => 'm',
                        'kilometer' => 'km',
                        'inch' => 'in',
                        'foot' => 'ft',
                        'yard' => 'yd',
                        'mile' => 'mi',
                    ];

                    foreach ($length_conversion_table[$convert_from] as $desired_metric => $conversion_factor) {
                        if ($desired_metric === $convert_to) {
                            $result = $value * $conversion_factor;
                            echo "<div class=\"container\">";
                            echo "<div class=\"results\">";
                            echo "Result of your calculation<br>";
                            echo htmlspecialchars($value) . " " . htmlspecialchars($length_abbreviations_table[$convert_from]) . " = " . htmlspecialchars($result) . " " . htmlspecialchars($length_abbreviations_table[$desired_metric]);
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