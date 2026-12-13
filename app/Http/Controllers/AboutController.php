<?php

namespace App\Http\Controllers;

class AboutController extends Controller
{
    public function index()
    {
        $techStack = [
            'PHP' => ['laravel', 'wordpress', 'vanilla'],
            'MySQL' => ['database design', 'optimization', 'queries'],
            'Frontend' => ['HTML5', 'CSS3', 'JavaScript', 'Vue.js'],
            'Tools' => ['Git', 'Composer', 'npm', 'VS Code'],
        ];

        // Your photo when public/images/avatar.jpg exists, the post placeholder otherwise.
        $avatar = is_file(public_path('images/avatar.jpg'))
            ? asset('images/avatar.jpg')
            : asset('images/placeholders/post-horizontal.svg');

        return view('pages.about', compact('techStack', 'avatar'));
    }
}
