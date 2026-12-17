<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;

class HealthLogController extends Controller {
    public function index()  { return view('admin.placeholder', ['title' => 'Health Logs']); }
    public function show($id) { return view('admin.placeholder', ['title' => 'Health Log #'.$id]); }
}