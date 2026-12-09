<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GdpTicketAcceptanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_event_catalogue_filters_active_events_by_search_and_category(): void
    {
        $category = Category::create(['name' => 'Nature']);
        $otherCategory = Category::create(['name' => 'Music']);
        $admin = User::factory()->create(['role' => 'admin']);
        $matchingEvent = $this->createEvent($admin, $category, [
            'title' => 'Climate Workshop',
            'description' => 'A practical community workshop.',
        ]);
        $descriptionMatch = $this->createEvent($admin, $category, [
            'title' => 'Community Gathering',
            'description' => 'A workshop about climate action.',
        ]);
        $this->createEvent($admin, $otherCategory, [
            'title' => 'Climate Concert',
            'description' => 'A live music night.',
        ]);
        $archivedEvent = $this->createEvent($admin, $category, [
            'title' => 'Archived Climate Workshop',
            'is_active' => false,
        ]);

        $this->get(route('events.index', [
            'search' => 'climate',
            'category' => $category->id,
        ]))
            ->assertOk()
            ->assertSee($matchingEvent->title)
            ->assertSee($descriptionMatch->title)
            ->assertDontSee('Climate Concert')
            ->assertDontSee('Archived Climate Workshop')
            ->assertSee('Toutes les catégories');

        $this->get(route('events.show', $archivedEvent))->assertNotFound();
    }

    public function test_event_catalogue_shows_empty_state_and_paginates_nine_events_by_start_date(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::create(['name' => 'Community']);

        $this->get(route('events.index', ['search' => 'no matching event']))
            ->assertOk()
            ->assertSee('Aucun événement trouvé');

        for ($day = 1; $day <= 10; $day++) {
            $this->createEvent($admin, $category, [
                'title' => sprintf('Discovery Event %02d', $day),
                'start_date' => now()->addDays($day)->format('Y-m-d H:i:s'),
                'end_date' => now()->addDays($day)->addHour()->format('Y-m-d H:i:s'),
            ]);
        }

        $this->get(route('events.index'))
            ->assertOk()
            ->assertSee('Discovery Event 01')
            ->assertSee('Discovery Event 09')
            ->assertDontSee('Discovery Event 10')
            ->assertSee('page=2', false);

        $this->get(route('events.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('Discovery Event 10')
            ->assertDontSee('Discovery Event 1');
    }

    public function test_admin_can_create_update_archive_and_delete_events_with_uploaded_images(): void
    {
        Storage::fake('public');
        Notification::fake();

        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::create(['name' => 'Technology']);
        $createData = $this->validEventData($category);
        $createData['image'] = UploadedFile::fake()->image('conference.jpg');

        $this->actingAs($admin)
            ->post(route('admin.events.store'), $createData)
            ->assertRedirect(route('admin.events.index'));

        $event = Event::where('title', $createData['title'])->firstOrFail();
        $originalImage = $event->image;
        Storage::disk('public')->assertExists($originalImage);
        $this->assertSame('36.8065000', $event->latitude);
        $this->assertSame('10.1815000', $event->longitude);

        $updateData = $this->validEventData($category);
        $updateData['title'] = 'Updated Conference';
        $updateData['image'] = UploadedFile::fake()->image('updated.jpg');

        $this->put(route('admin.events.update', $event), $updateData)
            ->assertRedirect(route('admin.events.index'));

        $event->refresh();
        $updatedImage = $event->image;
        $this->assertSame('Updated Conference', $event->title);
        Storage::disk('public')->assertMissing($originalImage);
        Storage::disk('public')->assertExists($updatedImage);

        $this->post(route('admin.events.archive', $event))
            ->assertRedirect(route('admin.events.index'));

        $this->assertFalse($event->fresh()->is_active);
        $this->get(route('events.index'))->assertDontSee('Updated Conference');

        $this->delete(route('admin.events.destroy', $event))
            ->assertRedirect(route('admin.events.index'));

        $this->assertDatabaseMissing('events', ['id' => $event->id]);
        Storage::disk('public')->assertMissing($updatedImage);
    }

    public function test_admin_event_creation_rejects_invalid_dates_capacity_price_category_and_image(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->from(route('admin.events.create'))
            ->post(route('admin.events.store'), [
                'title' => 'Invalid Event',
                'description' => 'Invalid data should not be stored.',
                'start_date' => 'not-a-date',
                'end_date' => 'also-not-a-date',
                'place' => 'City Hall',
                'capacity' => 0,
                'price' => -1,
                'is_free' => '0',
                'category_id' => 99999,
                'image' => UploadedFile::fake()->create('notes.pdf', 100, 'application/pdf'),
            ])
            ->assertRedirect(route('admin.events.create'))
            ->assertSessionHasErrors([
                'start_date',
                'end_date',
                'capacity',
                'price',
                'category_id',
                'image',
            ]);

        $this->assertDatabaseMissing('events', ['title' => 'Invalid Event']);
    }

    public function test_user_can_only_see_their_own_registrations_with_empty_state_and_pagination(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::create(['name' => 'Community']);

        $this->actingAs($user)
            ->get(route('registrations.my'))
            ->assertOk()
            ->assertSee("Vous n'avez encore aucune inscription.");

        for ($day = 1; $day <= 10; $day++) {
            $event = $this->createEvent($admin, $category, [
                'title' => sprintf('My Event %02d', $day),
                'start_date' => now()->addDays($day)->format('Y-m-d H:i:s'),
                'end_date' => now()->addDays($day)->addHour()->format('Y-m-d H:i:s'),
            ]);

            Registration::create([
                'user_id' => $user->id,
                'event_id' => $event->id,
            ]);
        }

        $otherEvent = $this->createEvent($admin, $category, [
            'title' => 'Another User Event',
        ]);
        Registration::create([
            'user_id' => $otherUser->id,
            'event_id' => $otherEvent->id,
        ]);

        $this->get(route('registrations.my'))
            ->assertOk()
            ->assertSee('My Event 01')
            ->assertSee('My Event 09')
            ->assertDontSee('My Event 10')
            ->assertDontSee('Another User Event')
            ->assertSee('page=2', false);

        $this->get(route('registrations.my', ['page' => 2]))
            ->assertOk()
            ->assertSee('My Event 10')
            ->assertDontSee('My Event 01')
            ->assertDontSee('Another User Event');
    }

    private function validEventData(Category $category): array
    {
        return [
            'title' => 'Event Planner Conference',
            'description' => 'A gathering for event professionals.',
            'start_date' => now()->addDays(2)->format('Y-m-d H:i:s'),
            'end_date' => now()->addDays(2)->addHours(2)->format('Y-m-d H:i:s'),
            'place' => 'City Amphitheatre',
            'latitude' => '36.8065',
            'longitude' => '10.1815',
            'capacity' => 100,
            'price' => 25,
            'is_free' => '0',
            'is_active' => '1',
            'category_id' => $category->id,
        ];
    }

    private function createEvent(User $admin, Category $category, array $overrides = []): Event
    {
        $startDate = $overrides['start_date'] ?? now()->addDays(2)->format('Y-m-d H:i:s');
        $endDate = $overrides['end_date'] ?? now()->addDays(2)->addHours(2)->format('Y-m-d H:i:s');

        return Event::create(array_merge([
            'title' => 'Community Event',
            'description' => 'An event description.',
            'start_date' => $startDate,
            'end_date' => $endDate,
            'place' => 'City Hall',
            'capacity' => 50,
            'price' => 0,
            'is_free' => true,
            'is_active' => true,
            'category_id' => $category->id,
            'created_by' => $admin->id,
        ], $overrides));
    }
}
