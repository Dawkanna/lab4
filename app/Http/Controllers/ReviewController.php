<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index()
    {
        return "All reviews (index)";
    }

    public function create()
    {
        return "Form to create a review (create)";
    }

    public function store(Request $request)
    {
        return "Store new review (store)";
    }

    public function show($id)
    {
        return "Show review with ID: $id (show)";
    }

    public function edit($id)
    {
        return "Edit review with ID: $id (edit)";
    }

    public function update(Request $request, $id)
    {
        return "Update review with ID: $id (update)";
    }

    public function destroy($id)
    {
        return "Delete review with ID: $id (destroy)";
    }
}
