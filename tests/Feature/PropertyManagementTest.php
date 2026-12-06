<?php
namespace Tests\Feature;
use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
class PropertyManagementTest extends TestCase
{
    use RefreshDatabase;
    public function test_guest_is_redirected_from_protected_pages(): void { $this->get('/')->assertRedirect('/login'); $this->get('/my-listings')->assertRedirect('/login'); }
    public function test_registration_hashes_password_and_login_logout_work(): void
    {
        $this->post('/register', ['name'=>'Ava Example','email'=>'ava@example.test','password'=>'secure-pass-123','password_confirmation'=>'secure-pass-123'])->assertRedirect('/');
        $this->assertAuthenticated();
        $user = User::where('email','ava@example.test')->firstOrFail();
        $this->assertNotSame('secure-pass-123', $user->password);
        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }
    public function test_duplicate_email_is_rejected(): void
    {
        User::create(['name'=>'Ava','email'=>'ava@example.test','password'=>'secure-pass-123']);
        $this->post('/register', ['name'=>'Other','email'=>'ava@example.test','password'=>'secure-pass-123','password_confirmation'=>'secure-pass-123'])->assertSessionHasErrors('email');
    }
    public function test_owner_can_create_update_and_delete_property(): void
    {
        Storage::fake('public');
        $user = User::create(['name'=>'Ava','email'=>'ava@example.test','password'=>'secure-pass-123']);
        $this->actingAs($user)->post('/properties', ['title'=>'Garden house','property_image'=>UploadedFile::fake()->image('home.jpg'),'description'=>'A lovely home.','location'=>'Colombo','price'=>'250000','contact_number'=>'0771234567'])->assertRedirect('/my-listings');
        $property = Property::firstOrFail();
        $this->assertSame($user->id, $property->user_id);
        $this->actingAs($user)->put("/properties/{$property->id}", ['title'=>'Updated home','description'=>'Updated description.','location'=>'Kandy','price'=>'300000','contact_number'=>'0771234567'])->assertRedirect('/my-listings');
        $this->assertDatabaseHas('properties', ['id'=>$property->id,'title'=>'Updated home']);
        $this->actingAs($user)->delete("/properties/{$property->id}")->assertRedirect('/my-listings');
        $this->assertDatabaseMissing('properties', ['id'=>$property->id]);
    }
    public function test_user_cannot_modify_another_users_property(): void
    {
        $owner = User::create(['name'=>'Owner','email'=>'owner@example.test','password'=>'secure-pass-123']);
        $other = User::create(['name'=>'Other','email'=>'other@example.test','password'=>'secure-pass-123']);
        $property = $owner->properties()->create(['title'=>'Owner home','property_image'=>'properties/home.jpg','description'=>'Home','location'=>'Galle','price'=>1000,'contact_number'=>'0712345678']);
        $this->actingAs($other)->get("/properties/{$property->id}/edit")->assertNotFound();
        $this->actingAs($other)->put("/properties/{$property->id}", ['title'=>'Tampered'])->assertNotFound();
        $this->actingAs($other)->delete("/properties/{$property->id}")->assertNotFound();
        $this->assertDatabaseHas('properties', ['id'=>$property->id,'title'=>'Owner home']);
    }
}
