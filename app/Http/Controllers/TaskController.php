<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Services\StringService;
use App\Services\SortService;
use App\Services\PricingService;

class TaskController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function task1()
    {
        return view('task1');
    }

    public function task2()
    {
        return view('task2');
    }

    public function processTask1(Request $request, StringService $service )
    {
        $output = $service->compress($request->input);
        return back()->with('result', $output);
    }

    public function processTask2(SortService $service)
    {
        $array = [9,3,7,8,2,6,1,4,10,2,2,3];
        $sorted = $service->sort($array);

        return back()->with('result', json_encode($sorted));
    }

    public function task3()
    {
        return view('task3');
    }

    public function processTask3(Request $request, PricingService $service)
    {
        $validated = $request->validate([
            'type' => 'required|in:A,B',
            'qty' => 'required|integer|min:1',
            'day' => 'required'
        ]);

        $result = $service->calculate($validated['type'], $validated['qty'], $validated['day']);
        return back()->with('result', $result);
    }


}
