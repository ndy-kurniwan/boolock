<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Court;
use App\Models\OperatingHour;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Tests\TestCase;

class ModelRelationshipsTest extends TestCase
{
    public function test_models_define_the_confirmed_relationships_and_foreign_keys(): void
    {
        $court = new Court;
        $this->assertInstanceOf(HasMany::class, $court->operatingHours());
        $this->assertSame('court_id', $court->operatingHours()->getForeignKeyName());
        $this->assertInstanceOf(HasMany::class, $court->bookings());
        $this->assertSame('court_id', $court->bookings()->getForeignKeyName());
        $this->assertInstanceOf(HasManyThrough::class, $court->reviews());
        $this->assertSame('court_id', $court->reviews()->getFirstKeyName());
        $this->assertSame('booking_id', $court->reviews()->getForeignKeyName());

        $operatingHour = new OperatingHour;
        $this->assertInstanceOf(BelongsTo::class, $operatingHour->court());
        $this->assertSame('court_id', $operatingHour->court()->getForeignKeyName());

        $booking = new Booking;
        $this->assertInstanceOf(BelongsTo::class, $booking->user());
        $this->assertSame('user_id', $booking->user()->getForeignKeyName());
        $this->assertInstanceOf(BelongsTo::class, $booking->court());
        $this->assertSame('court_id', $booking->court()->getForeignKeyName());
        $this->assertInstanceOf(HasMany::class, $booking->payments());
        $this->assertSame('booking_id', $booking->payments()->getForeignKeyName());
        $this->assertInstanceOf(HasOne::class, $booking->review());
        $this->assertSame('booking_id', $booking->review()->getForeignKeyName());

        $payment = new Payment;
        $this->assertInstanceOf(BelongsTo::class, $payment->booking());
        $this->assertSame('booking_id', $payment->booking()->getForeignKeyName());
        $this->assertInstanceOf(BelongsTo::class, $payment->paymentMethod());
        $this->assertSame('payment_method_id', $payment->paymentMethod()->getForeignKeyName());

        $paymentMethod = new PaymentMethod;
        $this->assertInstanceOf(HasMany::class, $paymentMethod->payments());
        $this->assertSame('payment_method_id', $paymentMethod->payments()->getForeignKeyName());

        $review = new Review;
        $this->assertInstanceOf(BelongsTo::class, $review->user());
        $this->assertSame('user_id', $review->user()->getForeignKeyName());
        $this->assertInstanceOf(BelongsTo::class, $review->booking());
        $this->assertSame('booking_id', $review->booking()->getForeignKeyName());

        $user = new User;
        $this->assertInstanceOf(HasMany::class, $user->bookings());
        $this->assertSame('user_id', $user->bookings()->getForeignKeyName());
        $this->assertInstanceOf(HasMany::class, $user->reviews());
        $this->assertSame('user_id', $user->reviews()->getForeignKeyName());
    }
}
