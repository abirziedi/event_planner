<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Event;
use App\Models\User;
use App\Models\UserMessage;
use App\Notifications\BlockedRegistrationAttemptNotification;
use App\Notifications\NewEventNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Auth\Notifications\ResetPassword;
use Tests\TestCase;

class AdditionalFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_rejects_an_existing_email_even_if_case_differs(): void
    {
        User::factory()->create(['email' => 'member@example.com']);

        $this->post(route('register.post'), [
            'name' => 'Another Name',
            'email' => 'MEMBER@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertSame(1, User::count());
    }

    public function test_blocked_email_cannot_register_and_notifies_admin(): void
    {
        Notification::fake();
        User::factory()->create(['role' => 'admin', 'email' => 'admin@example.com']);
        User::factory()->create([
            'email' => 'blocked@example.com',
            'blocked_at' => now(),
        ]);

        $this->post(route('register.post'), [
            'name' => 'Changed Name',
            'email' => 'BLOCKED@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertSame(2, User::count());
        Notification::assertSentOnDemand(BlockedRegistrationAttemptNotification::class);
    }

    public function test_blocked_user_cannot_log_in(): void
    {
        User::factory()->create([
            'email' => 'blocked@example.com',
            'password' => Hash::make('password'),
            'blocked_at' => now(),
        ]);

        $this->post(route('login.post'), [
            'email' => 'blocked@example.com',
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_logout_does_not_show_a_success_banner_on_the_home_page(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect(route('home'))
            ->assertSessionMissing('success');

        $this->get('/')
            ->assertOk()
            ->assertDontSee('Logged out successfully!');
    }

    public function test_blocking_an_authenticated_user_ends_their_session(): void
    {
        $user = User::factory()->create(['blocked_at' => now()]);

        $this->actingAs($user)
            ->get(route('registrations.my'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_admin_can_block_a_user(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create();

        $this->actingAs($admin)
            ->post(route('admin.users.block', $user))
            ->assertRedirect(route('admin.users.index'));

        $this->assertNotNull($user->fresh()->blocked_at);
        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('BLOCKED');
    }

    public function test_admin_can_create_update_and_delete_categories(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('admin.categories.store'), ['name' => 'Technology'])
            ->assertRedirect(route('admin.categories.index'));

        $category = Category::where('name', 'Technology')->firstOrFail();

        $this->put(route('admin.categories.update', $category), ['name' => 'Community'])
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Community',
        ]);

        $this->from(route('admin.categories.create'))
            ->post(route('admin.categories.store'), ['name' => 'Community'])
            ->assertSessionHasErrors('name');

        $this->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_admin_cannot_delete_a_category_used_by_an_event(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::create(['name' => 'Community']);
        Event::create([
            'title' => 'Open Day',
            'description' => 'Public event',
            'start_date' => now()->addDay(),
            'end_date' => now()->addDays(2),
            'place' => 'City Hall',
            'capacity' => 50,
            'is_free' => true,
            'category_id' => $category->id,
            'created_by' => $admin->id,
        ]);

        $this->actingAs($admin)
            ->from(route('admin.categories.index'))
            ->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Community',
        ]);
    }

    public function test_users_can_send_feedback_and_event_questions_for_admin_review(): void
    {
        $user = User::factory()->create();
        $event = Event::create([
            'title' => 'Open Day',
            'description' => 'Public event',
            'start_date' => now()->addDay(),
            'end_date' => now()->addDays(2),
            'place' => 'City Hall',
            'capacity' => 50,
            'is_free' => true,
            'category_id' => Category::create(['name' => 'Community'])->id,
            'created_by' => User::factory()->create(['role' => 'admin'])->id,
        ]);

        $this->actingAs($user)->get(route('feedback.create'))->assertOk();

        $this->post(route('feedback.store'), [
            'subject' => 'Suggestion',
            'message' => 'Please add more event filters.',
        ])->assertRedirect();

        $this->actingAs($user)->post(route('events.questions.store', $event), [
            'message' => 'Is the venue accessible?',
        ])->assertRedirect();

        $this->assertDatabaseHas('user_messages', [
            'user_id' => $user->id,
            'type' => UserMessage::TYPE_FEEDBACK,
            'subject' => 'Suggestion',
        ]);
        $this->assertDatabaseHas('user_messages', [
            'user_id' => $user->id,
            'event_id' => $event->id,
            'type' => UserMessage::TYPE_EVENT_QUESTION,
        ]);

        $admin = User::where('role', 'admin')->firstOrFail();
        $this->actingAs($admin)
            ->get(route('admin.messages.index'))
            ->assertOk()
            ->assertSee('Please add more event filters.')
            ->assertSee('Is the venue accessible?');
    }

    public function test_users_can_manage_general_feedback_sent_to_the_admin(): void
    {
        $user = User::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($user)
            ->post(route('feedback.store'), [
                'subject' => 'Original suggestion',
                'message' => 'Please add more event filters.',
            ])
            ->assertRedirect();

        $message = UserMessage::where('user_id', $user->id)
            ->where('type', UserMessage::TYPE_FEEDBACK)
            ->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.messages.index'))
            ->assertOk()
            ->assertSee('Original suggestion')
            ->assertSee('Please add more event filters.');

        $this->actingAs($user)
            ->get(route('messages.mine'))
            ->assertOk()
            ->assertSee('Original suggestion');

        $this->patch(route('messages.update', $message), [
            'subject' => 'Updated suggestion',
            'message' => 'Please add date filters too.',
        ])->assertRedirect(route('messages.mine'));

        $this->assertDatabaseHas('user_messages', [
            'id' => $message->id,
            'subject' => 'Updated suggestion',
            'message' => 'Please add date filters too.',
        ]);

        $this->delete(route('messages.destroy', $message))
            ->assertRedirect(route('messages.mine'));

        $this->assertDatabaseMissing('user_messages', ['id' => $message->id]);
    }

    public function test_admin_can_reply_to_an_event_question_and_user_can_read_the_reply(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $event = $this->createReviewableEvent();

        $message = UserMessage::create([
            'user_id' => $user->id,
            'event_id' => $event->id,
            'type' => UserMessage::TYPE_EVENT_QUESTION,
            'message' => 'Is the venue accessible?',
        ]);
        UserMessage::create([
            'user_id' => $otherUser->id,
            'event_id' => $event->id,
            'type' => UserMessage::TYPE_EVENT_QUESTION,
            'message' => 'A question from another user.',
            'admin_response' => 'A private reply.',
            'responded_at' => now(),
            'responded_by' => $admin->id,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.messages.index'))
            ->assertOk()
            ->assertSee('Répondre à l’utilisateur')
            ->assertDontSee('Modifier le message');

        $this->post(route('admin.messages.reply', $message), [
            'admin_response' => 'Oui, le lieu est accessible.',
        ])->assertRedirect(route('admin.messages.index'));

        $this->assertDatabaseHas('user_messages', [
            'id' => $message->id,
            'admin_response' => 'Oui, le lieu est accessible.',
            'responded_by' => $admin->id,
        ]);

        $this->actingAs($user)
            ->get(route('messages.mine'))
            ->assertOk()
            ->assertSee('Oui, le lieu est accessible.')
            ->assertDontSee('A private reply.')
            ->assertDontSee('A question from another user.')
            ->assertDontSee('Avis / contact')
            ->assertDontSee('href="'.route('home').'#users-feedback', false);
    }

    public function test_user_can_edit_and_delete_only_their_own_messages(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $event = $this->createReviewableEvent();
        $message = UserMessage::create([
            'user_id' => $user->id,
            'event_id' => $event->id,
            'type' => UserMessage::TYPE_EVENT_QUESTION,
            'message' => 'Original question',
            'admin_response' => 'Original answer',
            'responded_at' => now(),
            'responded_by' => User::factory()->create(['role' => 'admin'])->id,
        ]);
        $otherMessage = UserMessage::create([
            'user_id' => $otherUser->id,
            'type' => UserMessage::TYPE_FEEDBACK,
            'subject' => 'Other feedback',
            'message' => 'Other user message',
        ]);

        $this->actingAs($user)
            ->get(route('messages.mine'))
            ->assertOk()
            ->assertSee('#7A39E8')
            ->assertSee('Modifier mon message');

        $this->patch(route('messages.update', $otherMessage), [
                'message' => 'Unauthorized edit',
            ])
            ->assertForbidden();

        $this->patch(route('messages.update', $message), [
            'message' => 'Updated question',
        ])->assertRedirect(route('messages.mine'));

        $this->assertDatabaseHas('user_messages', [
            'id' => $message->id,
            'message' => 'Updated question',
            'admin_response' => null,
        ]);

        $this->delete(route('messages.destroy', $message))
            ->assertRedirect(route('messages.mine'));
        $this->assertDatabaseMissing('user_messages', ['id' => $message->id]);
        $this->assertDatabaseHas('user_messages', ['id' => $otherMessage->id]);
    }

    public function test_admin_can_delete_user_messages(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create();
        $message = UserMessage::create([
            'user_id' => $user->id,
            'type' => UserMessage::TYPE_FEEDBACK,
            'subject' => 'Suggestion',
            'message' => 'Original feedback',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.messages.destroy', $message))
            ->assertRedirect(route('admin.messages.index'));
        $this->assertDatabaseMissing('user_messages', ['id' => $message->id]);
    }

    public function test_non_admin_cannot_reply_to_event_questions(): void
    {
        $user = User::factory()->create();
        $event = $this->createReviewableEvent();
        $message = UserMessage::create([
            'user_id' => $user->id,
            'event_id' => $event->id,
            'type' => UserMessage::TYPE_EVENT_QUESTION,
            'message' => 'A question.',
        ]);

        $this->actingAs($user)
            ->post(route('admin.messages.reply', $message), [
                'admin_response' => 'Unauthorized reply.',
            ])
            ->assertForbidden();

        $this->assertNull($message->fresh()->admin_response);
    }

    public function test_reviews_are_public_but_only_authenticated_users_can_submit_them(): void
    {
        $event = $this->createReviewableEvent();

        $this->get(route('reviews.index'))->assertOk();
        $this->post(route('reviews.store'), [
            'target' => 'application',
            'rating' => 5,
            'message' => 'Application review from a visitor.',
        ])->assertRedirect(route('login'));

        $user = User::factory()->create();
        $this->from('/')->actingAs($user)->post(route('reviews.store'), [
            'target' => 'application',
            'rating' => 5,
            'message' => 'Très bonne application.',
        ])->assertRedirect('/');

        $this->from('/')->post(route('reviews.store'), [
            'target' => 'event',
            'event_id' => $event->id,
            'rating' => 4,
            'message' => 'Événement très agréable.',
        ])->assertRedirect('/');

        $this->get('/')
            ->assertOk()
            ->assertSee('Users feedback')
            ->assertSee('Très bonne application.')
            ->assertSee('Événement très agréable.')
            ->assertSee('Open Day');

        $this->get(route('reviews.index'))
            ->assertOk()
            ->assertSee('Très bonne application.');
    }

    public function test_admin_can_hide_or_delete_reviews(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create();
        $review = UserMessage::create([
            'user_id' => $user->id,
            'type' => UserMessage::TYPE_APPLICATION_REVIEW,
            'rating' => 1,
            'message' => 'Review requiring moderation.',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.reviews.index'))
            ->assertOk()
            ->assertSee('Review requiring moderation.');

        $this->patch(route('admin.reviews.visibility', $review))
            ->assertRedirect(route('admin.reviews.index'));

        $this->assertFalse($review->fresh()->is_visible);
        $this->get('/')->assertDontSee('Review requiring moderation.');
        $this->get(route('admin.reviews.index'))->assertSee('Review requiring moderation.');

        $this->delete(route('admin.reviews.destroy', $review))
            ->assertRedirect(route('admin.reviews.index'));
        $this->assertDatabaseMissing('user_messages', ['id' => $review->id]);
    }

    public function test_admin_home_links_to_review_management_and_hides_public_reviews_section(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get('/')
            ->assertOk()
            ->assertSee(route('admin.reviews.index'))
            ->assertSee(route('admin.messages.index'))
            ->assertSee('>Avis</a>', false)
            ->assertDontSee('users-feedback');
    }

    public function test_registered_user_home_links_to_messages_without_review_contact_links(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/')
            ->assertOk()
            ->assertSee(route('messages.mine'))
            ->assertSee('>Messages</a>', false)
            ->assertDontSee('Avis / contact');
    }

    public function test_admin_event_creation_saves_map_coordinates_and_notifies_existing_users(): void
    {
        Notification::fake();
        $admin = User::factory()->create(['role' => 'admin']);
        $member = User::factory()->create();
        $category = Category::create(['name' => 'Music']);

        $this->actingAs($admin)->post(route('admin.events.store'), [
            'title' => 'Concert',
            'description' => 'An outdoor concert.',
            'start_date' => now()->addDays(2)->format('Y-m-d H:i:s'),
            'end_date' => now()->addDays(2)->addHours(2)->format('Y-m-d H:i:s'),
            'place' => 'City Amphitheatre',
            'latitude' => '36.8065',
            'longitude' => '10.1815',
            'capacity' => 100,
            'is_free' => '1',
            'is_active' => '1',
            'category_id' => $category->id,
        ])->assertRedirect(route('admin.events.index'));

        $event = Event::firstOrFail();
        $this->assertSame('36.8065000', $event->latitude);
        $this->assertSame('10.1815000', $event->longitude);
        Notification::assertSentTo($member, NewEventNotification::class);
        Notification::assertSentTo($admin, NewEventNotification::class);

        $this->get(route('events.show', $event))
            ->assertOk()
            ->assertSee('maps.google.com/maps')
            ->assertSee('Poser une question sur cet événement');
    }

    public function test_admin_event_form_allows_location_selection_without_a_google_api_key(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Category::create(['name' => 'Community']);

        $this->actingAs($admin)
            ->get(route('admin.events.create'))
            ->assertOk()
            ->assertSee('event-location-map')
            ->assertSee('event-location-search')
            ->assertSee('tile.openstreetmap.org')
            ->assertDontSee('GOOGLE_MAPS_API_KEY');
    }

    public function test_password_reset_uses_a_token_to_update_the_password(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        $this->post(route('password.email'), ['email' => $user->email])
            ->assertSessionHas('status');

        Notification::assertSentTo($user, ResetPassword::class);

        $originalPassword = $user->password;
        $this->post(route('password.update'), [
            'token' => 'invalid-token',
            'email' => $user->email,
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])->assertSessionHasErrors('email');
        $this->assertSame($originalPassword, $user->fresh()->password);

        $token = Password::broker()->createToken($user);
        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])->assertSessionHas('status');

        $this->assertTrue(Hash::check('new-password', $user->fresh()->password));
    }

    private function createReviewableEvent(): Event
    {
        return Event::create([
            'title' => 'Open Day',
            'description' => 'Public event',
            'start_date' => now()->addDay(),
            'end_date' => now()->addDays(2),
            'place' => 'City Hall',
            'capacity' => 50,
            'is_free' => true,
            'category_id' => Category::create(['name' => 'Reviewable'])->id,
            'created_by' => User::factory()->create(['role' => 'admin'])->id,
        ]);
    }
}
