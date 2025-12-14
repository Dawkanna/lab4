<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        return "All posts (index)";
    }

    public function create()
    {
        return "Form to create a post (create)";
    }

    public function store(Request $request)
    {
        return "Store new post (store)";
    }

    public function show($id)
    {
        return "Show post with ID: $id (show)";
    }

    public function edit($id)
    {
        return "Edit post with ID: $id (edit)";
    }

    public function update(Request $request, $id)
    {
        return "Update post with ID: $id (update)";
    }

    public function destroy($id)
    {
        return "Delete post with ID: $id (destroy)";
    }
}
