<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\View;

class BaseController extends Controller
{
    public function __construct()
    {
        //
    }

    protected function loadModuleViewPath($moduleName)
    {
        $path = app_path("Modules/Managements/{$moduleName}/Views");

        if (is_dir($path)) {
            // Dynamically add the view path for the module
            View::addLocation($path);
        }
    }
}
