<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

class BmiController extends Controller
{
    public function index()
    {
        return view('bmi.index');
    }

    public function calculate(Request $request)
    {
        $request->validate([
            'weight' => 'required|numeric|min:1|max:500',
            'height' => 'required|numeric|min:1|max:300',
        ]);

        $weight = $request->input('weight');
        $height = $request->input('height') / 100;
        $bmi = round($weight / ($height * $height), 2);

        if ($bmi < 18.5)      { $category = 'Underweight';   $color = 'blue'; }
        elseif ($bmi < 25)    { $category = 'Normal Weight'; $color = 'green'; }
        elseif ($bmi < 30)    { $category = 'Overweight';    $color = 'orange'; }
        else                  { $category = 'Obese';         $color = 'red'; }

        return view('bmi.result', compact('bmi', 'category', 'color', 'weight', 'height'));
    }
}