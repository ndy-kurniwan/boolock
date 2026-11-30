<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Court;
use App\Models\OperatingHour;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\User;
use App\Services\BookingCreator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase as ApplicationTestCase;

class AdminCustomerWorkflowTest extends ApplicationTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('users', function ($table): void {
            $table->id();
            $table->string('name', 100);
            $table->string('email', 150)->unique();
            $table->string('phone', 20)->nullable();
            $table->string('password');
            $table->string('role')->default('customer');
            $table->timestamp('email_verified_at')->nullable();
            $table->string('remember_token', 100)->nullable();
            $table->timestamps();
        });

        Schema::create('courts', function ($table): void {
            $table->id();
            $table->string('name', 100);
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->decimal('price_per_hour', 12, 2);
            $table->string('status')->default('available');
            $table->timestamps();
        });

        Schema::create('operating_hours', function ($table): void {
            $table->id();
            $table->foreignId('court_id');
            $table->unsignedTinyInteger('day_of_week');
            $table->time('open_time');
            $table->time('close_time');
            $table->boolean('is_closed')->default(false);
            $table->timestamps();
            $table->unique(['court_id', 'day_of_week']);
        });

        Schema::create('bookings', function ($table): void {
            $table->id();
            $table->string('booking_code', 30)->unique();
            $table->foreignId('user_id');
            $table->foreignId('court_id');
            $table->date('booking_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->unsignedInteger('duration');
            $table->decimal('total_price', 12, 2);
            $table->string('status')->default('pending');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('payments', function ($table): void {
            $table->id();
            $table->foreignId('booking_id');
            $table->foreignId('payment_method_id');
            $table->decimal('amount', 12, 2);
            $table->string('payment_status')->default('pending');
            $table->string('proof_image')->nullable();
            $table->string('transaction_reference', 150)->nullable();
            $table->dateTime('payment_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('payment_methods', function ($table): void {
            $table->id();
            $table->string('name', 100);
            $table->string('type');
            $table->string('account_number', 100)->nullable();
            $table->string('account_name', 150)->nullable();
            $table->string('provider', 100)->nullable();
            $table->string('status')->default('active');
            $table->timestamps();
        });

        Schema::create('reviews', function ($table): void {
            $table->id();
            $table->foreignId('user_id');
            $table->foreignId('booking_id')->unique();
            $table->unsignedTinyInteger('rating');
            $table->text('comment')->nullable();
            $table->timestamps();
        });
    }

    public function test_registration_always_creates_a_customer_with_a_hashed_password(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'New Customer',
            'email' => 'customer@example.test',
            'phone' => '0812345678',
            'password' => 'strong-password',
            'password_confirmation' => 'strong-password',
            'role' => 'admin',
        ]);

        $user = User::query()->where('email', 'customer@example.test')->firstOrFail();

        $response->assertRedirect(route('customer.dashboard'));
        $this->assertSame('customer', $user->role);
        $this->assertTrue(Hash::check('strong-password', $user->password));
    }

    public function test_customers_cannot_access_admin_routes(): void
    {
        $customer = User::factory()->create();

        $this->actingAs($customer)
            ->get(route('admin.users.index'))
            ->assertForbidden();
    }

    public function test_admins_cannot_access_customer_routes(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('customer.dashboard'))
            ->assertForbidden();
    }

    public function test_admin_cannot_change_their_own_role_to_customer(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->from(route('admin.users.edit', $admin))
            ->put(route('admin.users.update', $admin), [
                'name' => $admin->name,
                'email' => $admin->email,
                'role' => 'customer',
                'password' => '',
                'password_confirmation' => '',
            ])
            ->assertRedirect(route('admin.users.edit', $admin))
            ->assertSessionHasErrors('role');

        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'role' => 'admin',
        ]);
    }

    public function test_admin_can_open_account_management(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('Akun pengguna')
            ->assertSee('id="layoutSidenav"', false)
            ->assertSee('templateBoolock/dist/css/styles.css', false);
    }

    public function test_admin_can_create_a_court(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('admin.courts.store'), [
                'name' => 'Court C',
                'description' => 'Indoor court',
                'price_per_hour' => '75000.00',
                'status' => 'available',
            ])
            ->assertRedirect(route('admin.courts.index'));

        $this->assertDatabaseHas('courts', [
            'name' => 'Court C',
            'price_per_hour' => '75000.00',
            'status' => 'available',
        ]);
    }

    public function test_guest_can_browse_available_courts_only(): void
    {
        Court::create(['name' => 'Available Court', 'price_per_hour' => '30000.00', 'status' => 'available']);
        Court::create(['name' => 'Unavailable Court', 'price_per_hour' => '30000.00', 'status' => 'maintenance']);

        $this->get(route('courts.index'))
            ->assertOk()
            ->assertSee('Available Court')
            ->assertDontSee('Unavailable Court');
    }

    public function test_customer_can_login_and_logout(): void
    {
        $user = User::factory()->create([
            'email' => 'login@example.test',
            'password' => 'strong-password',
        ]);

        $response = $this->post(route('login.store'), [
            'email' => 'login@example.test',
            'password' => 'strong-password',
        ]);

        $response->assertRedirect(route('customer.dashboard'));
        $this->assertAuthenticatedAs($user);
        $this->get(route('customer.dashboard'))
            ->assertOk()
            ->assertSee('id="layoutSidenav"', false)
            ->assertSee('Keluar')
            ->assertSee(route('logout'), false)
            ->assertSee('method="POST"', false);

        $response = $this->post(route('logout'));

        $response->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_booking_uses_the_court_rate_and_rejects_overlapping_times(): void
    {
        $user = User::factory()->create();
        $bookingDate = today()->addDay();
        $court = Court::create([
            'name' => 'Court A',
            'price_per_hour' => '50000.00',
            'status' => 'available',
        ]);
        OperatingHour::create([
            'court_id' => $court->id,
            'day_of_week' => $bookingDate->dayOfWeek,
            'open_time' => '09:00:00',
            'close_time' => '22:00:00',
            'is_closed' => false,
        ]);

        $creator = app(BookingCreator::class);
        $booking = $creator->create($user, [
            'court_id' => $court->id,
            'booking_date' => $bookingDate->toDateString(),
            'start_time' => '10:00',
            'duration' => 2,
        ]);

        $this->assertSame('12:00:00', $booking->end_time);
        $this->assertSame('100000.00', $booking->total_price);

        $this->actingAs($user)
            ->from(route('customer.bookings.create'))
            ->post(route('customer.bookings.store'), [
                'court_id' => $court->id,
                'booking_date' => $bookingDate->toDateString(),
                'start_time' => '11:00',
                'duration' => 1,
            ])
            ->assertRedirect(route('customer.bookings.create'))
            ->assertSessionHasErrors('start_time');

        $this->assertSame(1, Booking::query()->count());
    }

    public function test_customer_cannot_view_another_customers_booking(): void
    {
        $owner = User::factory()->create();
        $otherCustomer = User::factory()->create();
        $bookingDate = today()->addDay();
        $court = Court::create([
            'name' => 'Court Private',
            'price_per_hour' => '40000.00',
            'status' => 'available',
        ]);
        OperatingHour::create([
            'court_id' => $court->id,
            'day_of_week' => $bookingDate->dayOfWeek,
            'open_time' => '09:00:00',
            'close_time' => '22:00:00',
            'is_closed' => false,
        ]);
        $booking = app(BookingCreator::class)->create($owner, [
            'court_id' => $court->id,
            'booking_date' => $bookingDate->toDateString(),
            'start_time' => '10:00',
            'duration' => 1,
        ]);

        $this->actingAs($otherCustomer)
            ->get(route('customer.bookings.show', $booking))
            ->assertNotFound();
    }

    public function test_simulated_payment_uses_the_booking_total_and_confirms_booking(): void
    {
        $user = User::factory()->create();
        $bookingDate = today()->addDay();
        $court = Court::create([
            'name' => 'Court B',
            'price_per_hour' => '25000.00',
            'status' => 'available',
        ]);
        OperatingHour::create([
            'court_id' => $court->id,
            'day_of_week' => $bookingDate->dayOfWeek,
            'open_time' => '09:00:00',
            'close_time' => '22:00:00',
            'is_closed' => false,
        ]);
        $booking = app(BookingCreator::class)->create($user, [
            'court_id' => $court->id,
            'booking_date' => $bookingDate->toDateString(),
            'start_time' => '10:00',
            'duration' => 2,
        ]);
        $paymentMethod = PaymentMethod::create([
            'name' => 'Simulasi gateway',
            'type' => 'gateway',
            'status' => 'active',
        ]);

        $this->actingAs($user)
            ->post(route('customer.bookings.payments.store', $booking), [
                'payment_method_id' => $paymentMethod->id,
                'amount' => '1.00',
            ])
            ->assertRedirect(route('customer.bookings.show', $booking));

        $payment = Payment::query()->where('booking_id', $booking->id)->firstOrFail();
        $this->assertSame('50000.00', $payment->amount);
        $this->assertSame('paid', $payment->payment_status);
        $this->assertSame('confirmed', $booking->fresh()->status);
    }
}
