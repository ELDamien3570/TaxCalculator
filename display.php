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
    
    $bracket_cutoffs = array(12400, 50400, 105700, 201775, 256225, 640600);
    $bracket_rates = array(.1, .12, .22, .24, .32, .35, .37);
    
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
            $tax_bracket = calculate_tax_bracket($adjusted_gross, $bracket_cutoffs);
            
            function calculate_tax_bracket($adjusted_gross, $bracket_cutoffs){
                switch ($adjusted_gross){
                    case $adjusted_gross > $bracket_cutoffs[5]:
                        return 7;
                    case $adjusted_gross > $bracket_cutoffs[4]:
                        return 6;
                    case $adjusted_gross > $bracket_cutoffs[3]:
                        return 5;
                    case $adjusted_gross > $bracket_cutoffs[2]:
                        return 4;
                    case $adjusted_gross > $bracket_cutoffs[1]:
                        return 3;
                    case $adjusted_gross > $bracket_cutoffs[0]:
                        return 2;
                    case $adjusted_gross < $bracket_cutoffs[0]:
                        return 1;
                }
            }
            
            $taxReceipt = new TaxReceipt($name, $gross_income, $total_deductions, $adjusted_gross);
            echo $taxReceipt->printTaxReceipt();
            
        ?>
    </body>
</html>