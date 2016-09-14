<?php namespace App\Http\Controllers\Models\Tags;

use App\Http\Controllers\Controller;
use App\Models\Tag;

class TagsController extends Controller {

    /**
     * Show all Tags
     *
     */
    public function index()
    {
        $tags = Tag::all();

        $data = [
            "Tags" => $tags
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