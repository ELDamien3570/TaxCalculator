<?php

class TaxReceipt {
    private $name;
    private $gross_income;
    private $total_deductions;
    private $adjusted_gross_income;
    private $owed_at_bracket = array(0, 0, 0, 0, 0, 0, 0); //one element for each bracket, 0=10%, 1=12%, 2=22%, 3=24%, 4=32%, 5=35%, 6=37%
    private $total_taxes_owed;
    
    const BRACKET_CUTOFFS = array(0, 12400, 50400, 105700, 201775, 256225, 640600);
    const BRACKET_RATES = array(.1, .12, .22, .24, .32, .35, .37);
    
    function __construct($inName, $grossIncome, $totalDeductions, $adjustedGross){
        $this->name = $inName;
        $this->gross_income = $grossIncome;
        $this->total_deductions = $totalDeductions;
        $this->adjusted_gross_income = $adjustedGross;
    }
    
    public function calculateTax(){
        for ($i = 0; $i < count($this->owed_at_bracket); $i++){
            $floor = self::BRACKET_CUTOFFS[$i];
            
            if (isset(self::BRACKET_CUTOFFS[$i+1])){
                $ceiling = self::BRACKET_CUTOFFS[$i+1];
            }
            else
            {
                $ceiling = $this->adjusted_gross_income;
            }           
            
            $taxable_income = min($ceiling, $this->adjusted_gross_income) - $floor;       
            
            if ($taxable_income > 0){
                $this->owed_at_bracket[$i] = $taxable_income * self::BRACKET_RATES[$i];
            }
        }
        $this->total_taxes_owed = array_sum($this->owed_at_bracket);
    }
    
    public function printTaxReceipt(){
        
        echo "<b>Tax Receipt for {$this->name}</b></br>"
        . "~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~</br>"
        . "<b>Gross Income:</b> $" . number_format($this->gross_income, 2) ."</br> "
        . "<b>Total Deductions:</b> $" . number_format($this->total_deductions, 2). "</br>"
        . "<b>Adjusted Gross Income:</b> $" . number_format($this->adjusted_gross_income, 2). "</br>"
        . "<b>Taxes Owed at 10% bracket: </b>$" . number_format($this->owed_at_bracket[0], 2) . "</br>"
        . "<b>Taxes Owed at 12% bracket: </b>$" . number_format($this->owed_at_bracket[1], 2) . "</br>"
        . "<b>Taxes Owed at 22% bracket: </b>$" . number_format($this->owed_at_bracket[2], 2) . "</br>"   
        . "<b>Taxes Owed at 24% bracket: </b>$" . number_format($this->owed_at_bracket[3], 2) . "</br>"   
        . "<b>Taxes Owed at 32% bracket: </b>$" . number_format($this->owed_at_bracket[4], 2) . "</br>"   
        . "<b>Taxes Owed at 35% bracket: </b>$" . number_format($this->owed_at_bracket[5], 2) . "</br>"   
        . "<b>Taxes Owed at 37% bracket: </b>$" . number_format($this->owed_at_bracket[6], 2) . "</br>"   
        . "<b>Total Taxes Owed: </b>$" . number_format($this->total_taxes_owed, 2) . "</br>"
        . "<b>Taxes Owed as Percentage of Gross Income: </b>%" . number_format($this->getTaxAsPercentage($this->gross_income, $this->total_taxes_owed), 2) 
        . "</br><b>Taxes Owed as Percentage of Adjusted Gross Income: </b>%" . number_format($this->getTaxAsPercentage($this->adjusted_gross_income, $this->total_taxes_owed), 2); 
        
        echo '</br></br><a href="index.php"><button>Calculate Again</button></a>';
        Exit;
    }
    
    private function getTaxAsPercentage($income, $tax)
    {
        if ($tax == 0 || $income == 0)
        {
            return 0;
        }
        return ($tax/$income) * 100;
    }
}
