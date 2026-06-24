<?php
    $name = htmlspecialchars(filter_input(INPUT_POST, 'name'));
    $gross_income = htmlspecialchars(filter_input(INPUT_POST, 'gross_income', FILTER_VALIDATE_FLOAT));
    $total_deductions = htmlspecialchars(filter_input(INPUT_POST, 'total_deductions', FILTER_VALIDATE_FLOAT));
   
    if ($gross_income <= 0 || $total_deductions < 0 || $gross_income === false || $total_deductions === false)
    {
        echo "<p>Error: Invalid gross income or total deduction.</p>";
        echo '<a href="index.php"><button>Try Again</button></a>';
        Exit;
    }     
?>



<html>
    <head>
        <meta charset="UTF-8">
        <title></title>
    </head>
    <body>  
        <?php 
            require 'TaxReceipt.php';
            
            $adjusted_gross = $gross_income - $total_deductions;
            
            $taxReceipt = new TaxReceipt($name, $gross_income, $total_deductions, $adjusted_gross);
            
            $taxReceipt->calculateTax();
            $taxReceipt->printTaxReceipt();
        ?>
    </body>
</html>