<?php
namespace App\Http\Controllers\Builder;
use App\Http\Controllers\Controller;
class SettingsController extends Controller {
    public function index() { return view('builder.settings.index'); }
}
