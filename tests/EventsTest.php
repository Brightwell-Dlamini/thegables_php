<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use TheGables\Events\EventsManager;

final class EventsTest extends TestCase
{
    private EventsManager $eventsManager;
    private array $testEvent;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Initialize events manager
        $this->eventsManager = new EventsManager();
        
        // Create test event data
        $this->testEvent = [
            'title' => 'Test Event',
            'description' => 'This is a test event',
            'start_date' => date('Y-m-d H:i:s'),
            'end_date' => date('Y-m-d H:i:s', strtotime('+1 hour')),
            'location' => 'Test Location',
            'is_featured' => 1
        ];
    }

    protected function tearDown(): void
    {
        parent::tearDown();
        
        // Clean up test data
        $events = $this->eventsManager->getEvents();
        foreach ($events as $event) {
            if (strpos($event['title'], 'Test') !== false) {
                $this->eventsManager->deleteEvent($event['id']);
            }
        }
    }

    public function testAddEvent(): void
    {
        $result = $this->eventsManager->addEvent(
            $this->testEvent['title'],
            $this->testEvent['description'],
            $this->testEvent['start_date'],
            $this->testEvent['end_date'],
            $this->testEvent['location'],
            $this->testEvent['is_featured']
        );

        $this->assertTrue($result);
        
        // Verify event was added
        $events = $this->eventsManager->getEvents();
        $found = false;
        foreach ($events as $event) {
            if ($event['title'] === $this->testEvent['title']) {
                $found = true;
                break;
            }
        }
        $this->assertTrue($found);
    }

    public function testGetEvents(): void
    {
        // Add test event
        $this->eventsManager->addEvent(
            $this->testEvent['title'],
            $this->testEvent['description'],
            $this->testEvent['start_date'],
            $this->testEvent['end_date'],
            $this->testEvent['location'],
            $this->testEvent['is_featured']
        );

        // Get events
        $events = $this->eventsManager->getEvents();
        $this->assertIsArray($events);
        $this->assertGreaterThan(0, count($events));
    }

    public function testUpdateEvent(): void
    {
        // Add test event
        $eventId = $this->eventsManager->addEvent(
            $this->testEvent['title'],
            $this->testEvent['description'],
            $this->testEvent['start_date'],
            $this->testEvent['end_date'],
            $this->testEvent['location'],
            $this->testEvent['is_featured']
        );

        // Update event
        $updated = $this->eventsManager->updateEvent(
            $eventId,
            'Updated Test Event',
            'Updated description',
            date('Y-m-d H:i:s'),
            date('Y-m-d H:i:s', strtotime('+2 hours')),
            'Updated Location',
            0
        );

        $this->assertTrue($updated);

        // Verify update
        $event = $this->eventsManager->getEvent($eventId);
        $this->assertEquals('Updated Test Event', $event['title']);
    }

    public function testDeleteEvent(): void
    {
        // Add test event
        $eventId = $this->eventsManager->addEvent(
            $this->testEvent['title'],
            $this->testEvent['description'],
            $this->testEvent['start_date'],
            $this->testEvent['end_date'],
            $this->testEvent['location'],
            $this->testEvent['is_featured']
        );

        // Delete event
        $deleted = $this->eventsManager->deleteEvent($eventId);
        $this->assertTrue($deleted);

        // Verify deletion
        $event = $this->eventsManager->getEvent($eventId);
        $this->assertNull($event);
    }
}
