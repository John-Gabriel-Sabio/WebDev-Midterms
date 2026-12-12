<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ComputeController extends Controller
{
    public function index()
    {
        Log::info('=================START INDEX=================');
        Log::debug('==============DEBUG INDEX=============');
        return view('calculate');
    }

    public function compute(Request $request) {
        //dd($request);
        log::info('==========START COMPUTE=============');
        $firstNumber = $request->input('firstnumber');
        $secondNumber = $request->input('secondnumber');
        $sum = $this->sumOfNumbers($firstNumber, $secondNumber);
        log::info('Sum= '. $sum);
        $quotient = $this->quotientOfNumbers($firstNumber, $secondNumber);
         log::info('Quoetient=   '. $quotient);
        $product = $this->productOfNumbers($firstNumber, $secondNumber);
        log::info('Product=   '. $product);
        //dd('error');
        $difference = $this->differenceOfNumbers($firstNumber, $secondNumber);
        
        log::info('============END COMPUTE===============');
        return "Sum:" . $sum . "<br>" . "Quotient:" . $quotient . "<br>" . "Product:" . $product . "<br>" . "Difference:" . $difference;



        
        
    }

    public function sumOfNumbers(float $firstNumber, float $secondNumber): float {
        return $firstNumber + $secondNumber;
    }

    public function quotientOfNumbers(float $firstNumber, float $secondNumber): float {
        return $firstNumber / $secondNumber;
    }

    public function productOfNumbers(float $firstNumber, float $secondNumber): float {
        return $firstNumber * $secondNumber;
    }

    public function differenceOfNumbers(float $firstNumber, float $secondNumber): float {
        return $firstNumber - $secondNumber;
    }
}