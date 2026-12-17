<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;

class MedicalUploadController extends Controller {
    public function index()  { return view('admin.placeholder', ['title' => 'Medical Uploads']); }
    public function show($id) { return view('admin.placeholder', ['title' => 'Upload #'.$id]); }
}