<?php

namespace App\Http\View\Composers;

use App\Models\Borrowing;
use Illuminate\View\View;
use Carbon\Carbon;

class NavigationComposer
{
    public function compose(View $view)
    {
        $overdue_count = Borrowing::where('status', 'borrowed')
            ->where('due_date', '<', Carbon::today())
            ->count();
            
        $view->with('stats', [
            'overdue_books' => $overdue_count
        ]);
    }
}
