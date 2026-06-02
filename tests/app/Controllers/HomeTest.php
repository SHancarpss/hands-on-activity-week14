<?php

namespace App\Tests\Controllers;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

class HomeTest extends CIUnitTestCase
{
    
    use FeatureTestTrait;

    public function testHomePageLoads()
    {
        
        $result = $this->get('/user/viewUsers'); 

    
        $result->assertStatus(200);

        
        $result->assertSee('User Gallery');
    }
}