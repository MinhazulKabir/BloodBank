<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\BloodGroup;
use App\Enums\DonorStatus;
use App\Enums\UserRole;
use App\Models\Blog;
use App\Models\ContactMessage;
use App\Models\Profile;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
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

        $this->adminRole = Role::create(['id' => UserRole::Admin->value, 'title' => 'Administrator']);
        $this->userRole = Role::create(['id' => UserRole::User->value, 'title' => 'Simple user']);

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
            'blood_group' => BloodGroup::OPlus,
            'status' => DonorStatus::Available,
            'location' => 'Zindabazar, Sylhet',
        ]);

        $blog = Blog::factory()->create(['head_line' => 'Blood Donation Guide']);

        $this->get('/')->assertOk()->assertSee('রক্ত দিন জীবন বাঁচান');
        $this->get('/donors')->assertOk()->assertSee('Sylhet Hero')->assertSee('O+');
        $this->get('/donar')->assertOk()->assertSee('Sylhet Hero');
        $this->get('/donors/' . $profile->id)->assertOk()->assertSee('Sylhet Hero');
        $this->get('/donar/' . $profile->id)->assertOk()->assertSee('Sylhet Hero');
        $this->get('/blog')->assertOk()->assertSee('Blood Donation Guide');
        $this->get('/blog/' . $blog->id)->assertOk()->assertSee('Blood Donation Guide');
        $this->get('/manual')->assertOk();
        $this->get('/manuel')->assertOk();
        $this->get('/about-us')->assertOk();
        $this->get('/contact-us')->assertOk();
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
        $this->get('/password/reset')->assertOk();
        $this->get('/up')->assertOk();
        $this->get('/non-existent-page-xyz')->assertStatus(404);
    }

    public function test_donor_search_supports_plus_notation_eligibility_and_inventory_counts(): void
    {
        Profile::factory()->create([
            'name' => 'Available Eligible A+',
            'blood_group' => BloodGroup::APlus,
            'status' => DonorStatus::Available,
            'last_donation' => now()->subDays(120)->format('Y-m-d'),
            'location' => 'Sylhet',
        ]);
        Profile::factory()->create([
            'name' => 'Available Recent A+',
            'blood_group' => BloodGroup::APlus,
            'status' => DonorStatus::Available,
            'last_donation' => now()->subDays(10)->format('Y-m-d'),
            'location' => 'Sylhet',
        ]);
        Profile::factory()->create([
            'name' => 'Unavailable A+',
            'blood_group' => BloodGroup::APlus,
            'status' => DonorStatus::Unavailable,
            'location' => 'Dhaka',
        ]);

        $softDeleted = Profile::factory()->create([
            'name' => 'Deleted A+',
            'blood_group' => BloodGroup::APlus,
            'status' => DonorStatus::Available,
        ]);
        $softDeleted->delete();

        $counts = Profile::availableCountsByBloodGroup();
        $this->assertSame(2, $counts[BloodGroup::APlus->value]);

        $this->get('/donors?search=A%2B&status=available')
            ->assertOk()
            ->assertSee('Available Eligible A+')
            ->assertSee('Available Recent A+')
            ->assertDontSee('Unavailable A+');

        $this->get('/donors?search=A%2B&status=available&eligible=1')
            ->assertOk()
            ->assertSee('Available Eligible A+')
            ->assertDontSee('Available Recent A+');
    }

    public function test_user_auth_flows_and_profile_ownership_isolation(): void
    {
        $this->post('/register', [
            'name' => 'New Donor',
            'email' => 'newdonor@test.local',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertRedirect('/admin/home');

        $newUser = User::where('email', 'newdonor@test.local')->firstOrFail();
        $this->assertSame(UserRole::User->value, (int) $newUser->role_id);

        $this->post('/logout')->assertRedirect('/');

        $this->post('/login', [
            'email' => 'donora@test.local',
            'password' => 'password',
        ])->assertRedirect('/admin/home');

        $this->patch('/change_password', [
            'current_password' => 'password',
            'new_password' => 'newpass123',
            'new_password_confirmation' => 'newpass123',
        ])->assertRedirect('/change_password');
        $this->assertTrue(Hash::check('newpass123', $this->donorA->fresh()->password));

        $otherProfile = Profile::factory()->create([
            'user_id' => $this->donorB->id,
            'name' => 'Private Donor B',
        ]);

        $this->get('/admin/home')->assertOk();
        $this->get('/admin/profiles')->assertOk()->assertDontSee('Private Donor B');
        $this->get('/admin/profiles/' . $otherProfile->id)->assertForbidden();
        $this->get('/admin/profiles/' . $otherProfile->id . '/edit')->assertForbidden();
        $this->put('/admin/profiles/' . $otherProfile->id, [
            'name' => 'Hacked Name',
            'phone_number' => $otherProfile->phone_number,
            'blood_group' => BloodGroup::OPlus->value,
            'status' => DonorStatus::Available->value,
            'location' => 'Nowhere',
        ])->assertForbidden();
        $this->delete('/admin/profiles/' . $otherProfile->id)->assertForbidden();

        // Simple user cannot access admin-only resources.
        $this->get('/admin/users')->assertForbidden();
        $this->get('/admin/roles')->assertForbidden();
        $this->get('/admin/blogs')->assertForbidden();
        $this->get('/admin/messages')->assertForbidden();
    }

    public function test_admin_can_crud_profiles_blogs_users_roles_and_messages(): void
    {
        $this->actingAs($this->admin);

        $this->get('/admin/home')->assertOk();
        $this->get('/admin/users')->assertOk();
        $this->get('/admin/users/create')->assertOk();
        $this->get('/admin/users/' . $this->donorA->id)->assertOk();
        $this->get('/admin/users/' . $this->donorA->id . '/edit')->assertOk();
        $this->get('/admin/roles')->assertOk();
        $this->get('/admin/roles/create')->assertOk();
        $this->get('/admin/roles/' . $this->adminRole->id)->assertOk();
        $this->get('/admin/roles/' . $this->adminRole->id . '/edit')->assertOk();
        $this->get('/admin/blogs')->assertOk();
        $this->get('/admin/blogs/create')->assertOk();
        $this->get('/admin/profiles/create')->assertOk();
        $this->get('/change_password')->assertOk();

        // System role and self-account deletion are blocked
        $this->delete('/admin/roles/' . $this->adminRole->id)->assertRedirect('/admin/roles');
        $this->assertDatabaseHas('roles', ['id' => $this->adminRole->id]);

        $this->delete('/admin/users/' . $this->admin->id)->assertRedirect('/admin/users');
        $this->assertDatabaseHas('users', ['id' => $this->admin->id]);

        // Reject invalid or future last_donation dates
        $this->post('/admin/profiles', [
            'name' => 'Invalid Date Donor',
            'phone_number' => '01700009999',
            'blood_group' => BloodGroup::BPlus->value,
            'status' => DonorStatus::Available->value,
            'last_donation' => '31-02-2026',
            'location' => 'Sylhet',
        ])->assertSessionHasErrors('last_donation');

        $this->post('/admin/profiles', [
            'name' => 'Future Date Donor',
            'phone_number' => '01700008888',
            'blood_group' => BloodGroup::BPlus->value,
            'status' => DonorStatus::Available->value,
            'last_donation' => now()->addDays(5)->format('Y-m-d'),
            'location' => 'Sylhet',
        ])->assertSessionHasErrors('last_donation');

        // Create donor profile with Intervention Image 4 upload & HTML sanitization
        $fakeAvatar = UploadedFile::fake()->image('avatar.jpg', 400, 400);
        $this->post('/admin/profiles', [
            'profile_picture' => $fakeAvatar,
            'name' => 'Test Donor Upload',
            'phone_number' => '01700001122',
            'email' => '',
            'facebook_url' => 'facebook.com/testdonor',
            'blood_group' => BloodGroup::BPlus->value,
            'status' => DonorStatus::Available->value,
            'last_donation' => '2026-05-15',
            'location' => 'Amborkhana, Sylhet',
            'details_information' => '<p>Ready</p><script>alert(1)</script>',
        ])->assertRedirect('/admin/profiles');

        $profile = Profile::where('phone_number', '01700001122')->firstOrFail();
        $this->get('/admin/profiles/' . $profile->id)->assertOk()->assertSee('Test Donor Upload');
        $this->get('/admin/profiles/' . $profile->id . '/edit')->assertOk()->assertSee('2026-05-15');
        $this->assertNotNull($profile->profile_picture);
        $this->assertSame('15-05-2026', $profile->last_donation);
        $this->assertSame('https://facebook.com/testdonor', $profile->safe_facebook_url);
        $this->assertFileExists(public_path('uploads/' . $profile->profile_picture));
        $this->assertFileExists(public_path('uploads/thumb/' . $profile->profile_picture));
        $this->assertStringNotContainsString('<script>', $profile->details_information);

        $pictureFilename = $profile->profile_picture;

        // Soft delete, restore, then force delete cleans up image files
        $this->delete('/admin/profiles/' . $profile->id)->assertRedirect('/admin/profiles');
        $this->assertSoftDeleted('profiles', ['id' => $profile->id]);

        $this->post('/admin/profiles_restore/' . $profile->id)->assertRedirect('/admin/profiles');
        $this->assertDatabaseHas('profiles', ['id' => $profile->id, 'deleted_at' => null]);

        $this->delete('/admin/profiles/' . $profile->id);
        $this->delete('/admin/profiles_perma_del/' . $profile->id)->assertRedirect('/admin/profiles?show_deleted=1');
        $this->assertDatabaseMissing('profiles', ['id' => $profile->id]);
        $this->assertFileDoesNotExist(public_path('uploads/' . $pictureFilename));
        $this->assertFileDoesNotExist(public_path('uploads/thumb/' . $pictureFilename));

        // Message inbox read status transition
        $msg = ContactMessage::create([
            'name' => 'Urgent Caller',
            'phone' => '01799990000',
            'blood_group' => BloodGroup::OMinus->value,
            'subject' => 'Emergency O-',
            'message' => 'Need urgent blood at Osmani Medical College.',
        ]);
        $this->assertFalse($msg->is_read);
        $this->get('/admin/messages/' . $msg->id)->assertOk()->assertSee('Urgent Caller');
        $this->assertTrue($msg->fresh()->is_read);
        $this->delete('/admin/messages/' . $msg->id)->assertRedirect('/admin/messages');
        $this->assertDatabaseMissing('contact_messages', ['id' => $msg->id]);

        // Blog CRUD + cover upload + soft delete + restore + forceDelete cleans up files
        $fakeCover = UploadedFile::fake()->image('cover.png', 800, 600);
        $this->post('/admin/blogs', [
            'blog_picture' => $fakeCover,
            'head_line' => 'Donor Wellness Tips',
            'post' => '<p>Drink plenty of water.</p><script>alert(1)</script>',
        ])->assertRedirect('/admin/blogs');

        $blog = Blog::where('head_line', 'Donor Wellness Tips')->firstOrFail();
        $this->get('/admin/blogs/' . $blog->id)->assertOk()->assertSee('Donor Wellness Tips');
        $this->get('/admin/blogs/' . $blog->id . '/edit')->assertOk()->assertSee('Donor Wellness Tips');
        $this->assertNotNull($blog->blog_picture);
        $this->assertFileExists(public_path('uploads/' . $blog->blog_picture));
        $this->assertStringNotContainsString('<script>', $blog->post);
        $coverFilename = $blog->blog_picture;

        $this->delete('/admin/blogs/' . $blog->id)->assertRedirect('/admin/blogs');
        $this->assertSoftDeleted('blogs', ['id' => $blog->id]);
        $this->post('/admin/blogs_restore/' . $blog->id)->assertRedirect('/admin/blogs');
        $this->assertDatabaseHas('blogs', ['id' => $blog->id, 'deleted_at' => null]);

        $this->post('/admin/blogs_mass_destroy', ['ids' => [$blog->id]])->assertRedirect('/admin/blogs');
        $this->assertSoftDeleted('blogs', ['id' => $blog->id]);

        $this->delete('/admin/blogs_perma_del/' . $blog->id)->assertRedirect('/admin/blogs?show_deleted=1');
        $this->assertDatabaseMissing('blogs', ['id' => $blog->id]);
        $this->assertFileDoesNotExist(public_path('uploads/' . $coverFilename));
        $this->assertFileDoesNotExist(public_path('uploads/thumb/' . $coverFilename));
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
            'blood_group' => BloodGroup::OMinus->value,
            'subject' => 'Urgent O- needed',
            'message' => 'Need 1 bag O- blood at Osmani Medical College.',
        ])->assertRedirect('/contact-us');

        $this->assertDatabaseHas('contact_messages', [
            'subject' => 'Urgent O- needed',
            'blood_group' => BloodGroup::OMinus->value,
        ]);
    }
}
