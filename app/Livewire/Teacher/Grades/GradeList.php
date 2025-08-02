<?php

namespace App\Livewire\Teacher\Grades;

use App\Models\Grade;
use Illuminate\Database\QueryException;
use Livewire\Component;
use Masmerise\Toaster\Toaster;

class GradeList extends Component
{
    public function delete($id)
    {
        // use try and catch block for error prone code such as database queries.
        try {
            Grade::find($id)->delete();
            Toaster::success("grade deleted successfully.");

            return redirect()->route("grade.index");
        } catch (QueryException $e) {
            Toaster::error("Cannot delete grade with students.");
            return back();
        }
    }
    public function render()
    {
        return view('livewire.teacher.grades.grade-list', [
            'grades' => Grade::all(),
        ]);
    }
}
