<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function __invoke(Request $request){

        $jobs = Job::with(['tags','employer'])
               ->where('title','Like','%'.request('q').'%')
               ->get();
        return view('Job.results',['jobs'=>$jobs]);
    }
}
