<!DOCTYPE html>
<html>  
    <head>
        <meta charset="UTF-8"
    </head>
    <body>
        <form action ="display.php" method ="post">
            <label>Name: </label>
            <input type="text" name="name"/><br>
            
            <label>Gross Income: </label>
            <input type="number" name="gross_income" step="0.01" required/><br>
            
            <label>Total Deductions: </label>
            <input type="number" name="total_deductions" step="0.01" required/><br>      
            
            <input type="submit" value="Calculate"/><br>
        </form>                       
    </body>
</html>


