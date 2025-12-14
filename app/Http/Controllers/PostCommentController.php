<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostCommentController extends Controller
{
    public function index($postId)
    {
        return "Comments for Post ID: $postId (index)";
    }

    public function create($postId)
    {
        return "Create form for Post ID: $postId (create)";
    }

    public function store(Request $request, $postId)
    {
        return "Storing comment for Post ID: $postId (store)";
    }

    public function show($postId, $commentId)
    {
        return "Post ID: $postId, Comment ID: $commentId (show)";
    }

    public function edit($postId, $commentId)
    {
        return "Edit Comment ID: $commentId for Post ID: $postId (edit)";
    }

    public function update(Request $request, $postId, $commentId)
    {
        return "Updating Comment ID: $commentId for Post ID: $postId (update)";
    }

    public function destroy($postId, $commentId)
    {
        return "Deleting Comment ID: $commentId for Post ID: $postId (destroy)";
    }
}
