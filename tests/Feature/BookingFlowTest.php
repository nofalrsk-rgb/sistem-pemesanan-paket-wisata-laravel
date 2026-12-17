<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Destination;
use App\Models\Package;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_open_package_booking_page(): void
    {
        $destination = Destination::create(['name'=>'Bali','location'=>'Bali']);
        $package = Package::create(['destination_id'=>$destination->id,'name'=>'Trip Bali','description'=>'Liburan','duration_days'=>2,'price'=>1000000,'quota'=>10,'is_active'=>true]);
        $user = User::factory()->create(['role'=>'user']);

        $this->actingAs($user)->get(route('packages.show',$package))->assertOk();
    }
}
