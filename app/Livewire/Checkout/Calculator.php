<?php

namespace App\Livewire\Checkout;

use Livewire\Component;


class Calculator extends Component
{
    public string $display = '' ;

    public ?float $firstNumber = null;
    public ?float $secondNumber = null;
    public ?string $operator = null;

    public bool $waitingSecondNumber = false;
    
    public $amount = '';
    public function render()
    {
        return view('livewire.checkout.calculator');
    }

    public function pressNumber($number)
    {


        $this->display .= $number;
        $this->dispatch(
            'payment-updated',
            payment: (int) $this->display
        );
    }

    public function pressOperator($operator)
    {
        $this->firstNumber = (float) $this->display;
        $this->operator = $operator;
        $this->waitingSecondNumber = true;
    }

    public function calculate()
    {
        $this->secondNumber = (float) $this->display;

        switch ($this->operator){
            case '+':
                $result = $this->firstNumber + $this->secondNumber;
                break;
            case '-':
                $result = $this->firstNumber - $this->secondNumber;
                break;
            case '*':
                $result = $this->firstNumber * $this->secondNumber;
                break;
            case '/':
                $result = $this->firstNumber / $this->secondNumber;
                break;
            default:
                return;
        }

        $this->display = (string) $result;

        $this->firstNumber = $result;
        $this->secondNumber = null;
        $this->operator = null;
    }
    public function clear()
    {
        $this->display = '';
        $this->dispatch(
            'payment-updated',
            payment: (int) $this->display
        );
    }

    public function getFormattedDisplayProperty()
    {
        return number_format((int) $this->display, 0, ',', '.');
    }



    



}
