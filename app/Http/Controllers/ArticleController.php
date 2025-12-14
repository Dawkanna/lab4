<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index()
    {
        return "All articles (index)";
    }

    public function create()
    {
        return "Form to create an article (create)";
    }

    public function store(Request $request)
    {
        return "Store new article (store)";
    }

    public function show($id)
    {
        return "Show article with ID: $id (show)";
    }

    public function edit($id)
    {
        return "Edit article with ID: $id (edit)";
    }

    public function update(Request $request, $id)
    {
        return "Update article with ID: $id (update)";
    }

    public function destroy($id)
    {
        return "Delete article with ID: $id (destroy)";
    }
}
