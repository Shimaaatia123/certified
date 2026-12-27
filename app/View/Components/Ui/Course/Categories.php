<?php

namespace App\View\Components\Ui\Course;

use App\Models\Category;
use App\Models\Course;
use Illuminate\View\Component;

class Categories extends Component
{
    public function render()
    {
        return view('components.ui.course.categories', [
            // status is an enum of '0' and '1', so compare with a string
            'categories' => Category::where('status', '1')->get(),
            // English title => course id, used to link a category to its course
            'courseIds' => Course::pluck('id', 'title_en'),
        ]);
    }
}
