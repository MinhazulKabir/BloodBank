<?php

namespace Tests\Feature;

use App\Blog;
use App\Profile;
use App\Role;
use App\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class BloodBankEndToEndTest extends TestCase
{
    use RefreshDatabase;

    private Role $adminRole;
    private Role $userRole;
    private User $admin;
    private User $donorA;
    private User $donorB;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminRole = Role::create(['id' => 1, 'title' => 'Administrator']);
        $this->userRole = Role::create(['id' => 2, 'title' => 'Simple user']);

        $this->admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@test.local',
            'password' => 'password',
            'role_id' => $this->adminRole->id,
        ]);

        $this->donorA = User::create([
            'name' => 'Donor A',
            'email' => 'donora@test.local',
            'password' => 'password',
            'role_id' => $this->userRole->id,
        ]);

        $this->donorB = User::create([
            'name' => 'Donor B',
            'email' => 'donorb@test.local',
            'password' => 'password',
            'role_id' => $this->userRole->id,
        ]);
    }

    public function test_public_pages_render_without_errors(): void
    {
        $profile = Profile::factory()->create([
            'name' => 'Sylhet Hero',
            'blood_group' => 'Oplus',
            'status' => Profile::STATUS_AVAILABLE,
            'location' => 'Zindabazar, Sylhet',
        ]);

        $blog = Blog::factory()->create(['head_line' => 'Blood Donation Guide']);

        $this->get('/')->assertOk()->assertSee('রক্ত দিন জীবন বাঁচান');
        $this->get('/donar')->assertOk()->assertSee('Sylhet Hero')->assertSee('O+');
        $this->get('/donors')->assertOk()->assertSee('Sylhet Hero');
        $this->get('/donar/' . $profile->id)->assertOk()->assertSee('Sylhet Hero');
        $this->get('/blog')->assertOk()->assertSee('Blood Donation Guide');
        $this->get('/blog/' . $blog->id)->assertOk()->assertSee('Blood Donation Guide');
        $this->get('/manuel')->assertOk();
        $this->get('/manual')->assertOk();
        $this->get('/about-us')->assertOk();
        $this->get('/contact-us')->assertOk();
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
        $this->get('/non-existent-page-xyz')->assertStatus(404);
    }

    public function test_donor_search_supports_plus_notation_and_grouped_filters(): void
    {
        Profile::factory()->create([
            'name' => 'Available A Plus',
            'blood_group' => 'Aplus',
            'status' => Profile::STATUS_AVAILABLE,
            'location' => 'Sylhet',
        ]);
        Profile::factory()->create([
            'name' => 'Unavailable A Plus',
            'blood_group' => 'Aplus',
            'status' => Profile::STATUS_UNAVAILABLE,
            'location' => 'Dhaka',
        ]);

        $this->get('/donar?search=A%2B&status=available')
            ->assertOk()
            ->assertSee('Available A Plus')
            ->assertDontSee('Unavailable A Plus');
    }

    public function test_user_can_register_and_is_isolated_to_own_profiles(): void
    {
        $registerResponse = $this->post('/register', [
            'name' => 'New Donor',
            'email' => 'newdonor@test.local',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);
        $registerResponse->assertRedirect('/admin/home');

        $newUser = User::where('email', 'newdonor@test.local')->firstOrFail();
        $this->assertSame(User::ROLE_USER, (int) $newUser->role_id);

        $otherProfile = Profile::factory()->create([
            'user_id' => $this->donorB->id,
            'name' => 'Private Donor B',
        ]);

        // Donor A can view own dashboard & create own profile, but cannot see/edit/delete Donor B's profile.
        $this->actingAs($this->donorA);
        $this->get('/admin/home')->assertOk();
        $this->get('/admin/profiles')->assertOk()->assertDontSee('Private Donor B');
        $this->get('/admin/profiles/' . $otherProfile->id)->assertForbidden();
        $this->get('/admin/profiles/' . $otherProfile->id . '/edit')->assertForbidden();
        $this->put('/admin/profiles/' . $otherProfile->id, [
            'name' => 'Hacked Name',
            'phone_number' => $otherProfile->phone_number,
            'blood_group' => 'Oplus',
            'status' => 'available',
            'location' => 'Nowhere',
        ])->assertForbidden();
        $this->delete('/admin/profiles/' . $otherProfile->id)->assertForbidden();

        // Simple user cannot access admin-only resources.
        $this->get('/admin/users')->assertForbidden();
        $this->get('/admin/roles')->assertForbidden();
        $this->get('/admin/blogs')->assertForbidden();
        $this->get('/admin/messages')->assertForbidden();
    }

    public function test_admin_can_crud_profiles_blogs_users_and_messages(): void
    {
        $this->actingAs($this->admin);

        $this->get('/admin/home')->assertOk();
        $this->get('/admin/users')->assertOk();
        $this->get('/admin/roles')->assertOk();
        $this->get('/admin/roles/' . $this->adminRole->id)->assertOk();
        $this->get('/admin/blogs')->assertOk();
        $this->get('/admin/messages')->assertOk();

        // Create donor profile with empty optional email and uploaded photo
        $fakeAvatar = UploadedFile::fake()->image('avatar.jpg', 400, 400);
        $createRes = $this->post('/admin/profiles', [
            'profile_picture' => $fakeAvatar,
            'name' => 'Test Donor Upload',
            'phone_number' => '01700001122',
            'email' => '',
            'blood_group' => 'Bplus',
            'status' => 'available',
            'last_donation' => '15-05-2026',
            'location' => 'Amborkhana, Sylhet',
            'details_information' => '<p>Ready</p><script>alert(1)</script>',
        ]);
        $createRes->assertRedirect('/admin/profiles');

        $profile = Profile::where('phone_number', '01700001122')->firstOrFail();
        $this->assertNotNull($profile->profile_picture);
        $this->assertFileExists(public_path('uploads/' . $profile->profile_picture));
        $this->assertFileExists(public_path('uploads/thumb/' . $profile->profile_picture));
        $this->assertStringNotContainsString('<script>', $profile->details_information);

        // Clean up uploaded test file
        @unlink(public_path('uploads/' . $profile->profile_picture));
        @unlink(public_path('uploads/thumb/' . $profile->profile_picture));
    }

    public function test_blog_comments_and_contact_form_persist_cleanly(): void
    {
        $blog = Blog::factory()->create();

        $this->post('/blog/' . $blog->id . '/comments', [
            'author_name' => 'Reader One',
            'comment' => 'Very informative article!',
        ])->assertRedirect('/blog/' . $blog->id);

        $this->assertDatabaseHas('blog_comments', [
            'blog_id' => $blog->id,
            'author_name' => 'Reader One',
        ]);

        $this->post('/contact-us', [
            'name' => 'Patient Attendant',
            'phone' => '01711112222',
            'email' => 'attendant@test.local',
            'blood_group' => 'Ominus',
            'subject' => 'Urgent O- needed',
            'message' => 'Need 1 bag O- blood at Osmani Medical College.',
        ])->assertRedirect('/contact-us');

        $this->assertDatabaseHas('contact_messages', [
            'subject' => 'Urgent O- needed',
            'blood_group' => 'Ominus',
        ]);
    }
}
