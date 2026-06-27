<?php
// electricity calculator
// calculate power, energy and total charge based on voltage, current and rate

// function to calculate power in watt-hours
function calculatePower($voltage, $current) {
    // power (wh) = voltage (v) * current (a)
    $power = $voltage * $current;
    return $power;
}

// function to calculate energy in kilowatt-hours
function calculateEnergy($power, $hours) {
    // energy (kwh) = power * hour / 1000
    $energy = ($power * $hours) / 1000;
    return $energy;
}

// function to calculate total charge
function calculateTotal($energy, $rate) {
    // total = energy (kwh) * (current rate / 100)
    $total = $energy * ($rate / 100);
    return $total;
}

// default empty values
$voltage = '';
$current = '';
$rate = '';
$error = '';
$calculated = false;

// check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $voltage = $_POST['voltage'];
    $current = $_POST['current'];
    $rate = $_POST['rate'];

    // simple validation
    if ($voltage == '' || $current == '' || $rate == '') {
        $error = 'please fill in all the fields.';
    } elseif (!is_numeric($voltage) || !is_numeric($current) || !is_numeric($rate)) {
        $error = 'please enter valid numbers only.';
    } elseif ($voltage <= 0 || $current <= 0 || $rate <= 0) {
        $error = 'please enter values greater than zero.';
    } else {
        $calculated = true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>electricity calculator</title>
</head>
<body>

<h2>Calculate</h2>

<?php if ($error != '') { ?>
    <p><b><?php echo $error; ?></b></p>
<?php } ?>

<form method="POST" action="">
    <p>
        <b>Voltage</b><br>
        <input type="number" step="any" name="voltage" value="<?php echo htmlspecialchars($voltage); ?>"><br>
        Voltage (V)
    </p>

    <p>
        <b>Current</b><br>
        <input type="number" step="any" name="current" value="<?php echo htmlspecialchars($current); ?>"><br>
        Ampere (A)
    </p>

    <p>
        <b>Current Rate</b><br>
        <input type="number" step="any" name="rate" value="<?php echo htmlspecialchars($rate); ?>"><br>
        sen/kWh
    </p>

    <input type="submit" value="calculate">
</form>

<br>

<?php if ($calculated) {
    // calculate power
    $power = calculatePower($voltage, $current);

    // power in kw
    $powerKw = $power / 1000;

    // rate in rm
    $rateRm = $rate / 100;
?>

    <p>
        <b>Power : <?php echo $powerKw; ?>kw</b><br><br>
        <b>Rate : <?php echo $rateRm; ?>RM</b>
    </p>

    <table border="1" cellpadding="5">
        <tr>
            <th>#</th>
            <th>Hour</th>
            <th>Energy (kWh)</th>
            <th>Total (RM)</th>
        </tr>

        <?php
        // loop from hour 1 to 24
        for ($i = 1; $i <= 24; $i++) {
            $energy = calculateEnergy($power, $i);
            $total = calculateTotal($energy, $rate);
        ?>
        <tr>
            <td><b><?php echo $i; ?></b></td>
            <td><?php echo $i; ?></td>
            <td><?php echo round($energy, 5); ?></td>
            <td><?php echo round($total, 2); ?></td>
        </tr>
        <?php } ?>

    </table>

<?php } ?>

</body>
</html>