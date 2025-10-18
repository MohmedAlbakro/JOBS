<?php

namespace Tests\Unit;

use App\Models\Employer;
use App\Models\Job;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
//use PHPUnit\Framework\TestCase;

class JobTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic unit test example.
     */
    public function test_example(): void
    {
        $employer =Employer::factory()->create();
        $job = Job::factory()->create(['employer_id'=>$employer->id]);
        $this->assertTrue($job->employer->is($employer));
    }
}
