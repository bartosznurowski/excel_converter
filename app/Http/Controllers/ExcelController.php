<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExcelRequest;
use App\Services\ExcelConverter;

class ExcelController extends Controller
{
    public function __construct(private ExcelConverter $converter) {}

    public function index()
    {
        return view('excel.form');
    }

    public function convert(ExcelRequest $request)
    {
        $input = $request->cell;
        $output = $this->converter->convert($input);

        return back()->with([
            'input' => $input,
            'output' => $output
        ]);
    }
}
