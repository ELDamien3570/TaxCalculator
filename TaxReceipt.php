<?php

class TaxReceipt {
    public $name;
    public $gross_income = "asdassd";
    public $total_deductions;
    public $adjusted_gross_income;
    public $owed_at_bracket = array(0, 0, 0, 0, 0, 0, 0); //one element for each bracket, 0=10%, 1=12%, 2=22%, 3=24%, 4=32%, 5=35%, 6=37%
    public $total_taxes_owed;
    
    function __construct($inName, $grossIncome, $totalDeductions, $adjustedGross){
        $this->name = $inName;
        $this->gross_income = $grossIncome;
        $this->total_deductions = $totalDeductions;
        $this->adjusted_gross_income = $adjustedGross;
    }
    
    public function printTaxReceipt(){
        echo "Tax Receipt for {$this->name}</br>"
        . "~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~</br>"
        . "</br><b>Gross Income:</b> {$this->gross_income} </br> "
        . "<b>Total Deductions:</b> {$this->total_deductions} </br>"
        . "<b>Adjusted Gross Income:</b> {$this->adjusted_gross_income} </br>"
        . "<b>Taxes Owed at 10% bracket: </b> {$this->owed_at_bracket[0]} </br>"
        . "<b>Taxes Owed at 12% bracket: </b> {$this->owed_at_bracket[1]} </br>"
        . "<b>Taxes Owed at 22% bracket: </b> {$this->owed_at_bracket[2]} </br>"   
        . "<b>Taxes Owed at 24% bracket: </b> {$this->owed_at_bracket[3]} </br>"   
        . "<b>Taxes Owed at 32% bracket: </b> {$this->owed_at_bracket[4]} </br>"   
        . "<b>Taxes Owed at 35% bracket: </b> {$this->owed_at_bracket[5]} </br>"   
        . "<b>Taxes Owed at 37% bracket: </b> {$this->owed_at_bracket[6]} </br>"   
        . "<b>Total Taxes Owed: </b> {$this->total_taxes_owed} </br>"
        . "<b>Taxes Owed as Percentage of Gross Income: </b>" . $this->getTaxAsPercentage($this->gross_income, $this->total_taxes_owed)
        . "<b>Taxes Owed as Percentage of Adjusted Gross Income: </b>" . $this->getTaxAsPercentage($this->adjusted_gross_income, $this->total_taxes_owed);             
    }
    
    private function getTaxAsPercentage($income, $tax)
    {
        return ($tax/$income) * 100;
    }
}
