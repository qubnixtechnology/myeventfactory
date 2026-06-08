<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use UniSharp\LaravelFilemanager\Controllers\LfmController;
use Intervention\Image\Facades\Image;

class SafeCropController extends LfmController
{
    public function getCropimage(Request $request)
    {
        $data_width = (int)$request->get('dataWidth');
        $data_height = (int)$request->get('dataHeight');
        $data_x = (int)$request->get('dataX');
        $data_y = (int)$request->get('dataY');

        // SAFETY CHECK: If width or height is missing or zero, do not attempt to crop
        if ($data_width <= 0 || $data_height <= 0) {
            return "Invalid crop dimensions. Please select an area to crop.";
        }

        // Proceed with original logic if valid
        return parent::getCropimage($request);
    }
}
