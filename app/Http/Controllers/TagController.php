<?php namespace App\Http\Controllers;

use App\Models\Tag;

class TagController extends Controller {

    /**
     * Show all tags
     *
     */
    public function index()
    {
        $tags = Tag::all();

        $data = [
            "tags" => $tags
        ];

        return $data;
    }

    /**
     * Get tag by ID
     *
     */
    public function show($id)
    {
        $tag = Tag::find($id);

        $data = [
            $tag
        ];

        return $data;
    }
}