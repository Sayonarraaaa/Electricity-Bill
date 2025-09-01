<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BillController extends Controller
{
    public function form()
    {
        return view('bill.form');
    }

    public function compute(Request $request)
    {
        $customerName = $request->input('name');
        $customerType = $request->input('type');
        $consumption  = $request->input('consumption');

        /*defaults*/
        $ratePerKwh = 0;
        $fixedCharge = 0;
        $discountRate = 0;

        switch ($customerType) {
            case "Lifeline":
                $ratePerKwh = 5.00;
                $fixedCharge = 0;
                $discountRate = 0.20;
                break;

            case "Regular":
                $ratePerKwh = 9.50;
                $fixedCharge = 50;
                break;

            case "Commercial":
                $ratePerKwh = 12.00;
                $fixedCharge = 200;
                $discountRate = 0.05;
                break;
        }

        $baseBill = $consumption * $ratePerKwh;
        $discount = $baseBill * $discountRate;
        $totalBill = ($baseBill + $fixedCharge) - $discount;

        return view('bill.result', compact(
            'customerName',
            'customerType',
            'consumption',
            'baseBill',
            'totalBill'
        ));
    }
}
