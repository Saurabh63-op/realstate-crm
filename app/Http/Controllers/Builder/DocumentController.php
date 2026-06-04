<?php
namespace App\Http\Controllers\Builder;
use App\Http\Controllers\Controller;
use App\Models\Document;

class DocumentController extends Controller {
    public function index() {
        return view('builder.documents.index', ['documents'=>Document::with('lead','booking','uploader')->latest()->paginate(20)]);
    }
}
