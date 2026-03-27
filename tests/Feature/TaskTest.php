<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Services\StringService;
use App\Services\SortService;
use App\Services\PricingService;

class TaskTest extends TestCase
{
    public function test_string_compression()
    {
        $service = new StringService();
        $this->assertEquals('a5b3c3d4ez', $service->compress('aaabbcccddeddbzaa'));
    }

    public function test_sort()
    {
        $service = new SortService();
        $this->assertEquals([1, 2, 3, 4, 5], $service->sort([5, 3, 1, 4, 2]));

        $this->assertEquals([1, 2, 2, 2, 3, 3, 4, 6, 7, 8, 9, 10], $service->sort([9,3,7,8,2,6,1,4,10,2,2,3]));
    }

    public function test_pricing_calculation()
    {
        $service = new PricingService();
        
        // PRODUCT A
        $this->assertEquals(99900, $service->calculate('A', 1, 'Tuesday')['final']);
        $this->assertEquals(5694300, $service->calculate('A', 60, 'Tuesday')['final']);
        $this->assertEquals(89910, $service->calculate('A', 1, 'Monday')['final']);
        $this->assertEquals(5094900, $service->calculate('A', 60, 'Monday')['final']);
        $this->assertEquals(89910, $service->calculate('A', 1, 'Thursday')['final']);
      
        // PRODUCT B
        $this->assertEquals(49900, $service->calculate('B', 1, 'Monday')['final']);
        $this->assertEquals(6736500, $service->calculate('B', 150, 'Tuesday')['final']);
        $this->assertEquals(47405, $service->calculate('B', 1, 'Friday')['final']);
        $this->assertEquals(6362250, $service->calculate('B', 150, 'Friday')['final']);
    }
}