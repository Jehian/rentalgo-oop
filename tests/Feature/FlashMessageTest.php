<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FlashMessageTest extends TestCase
{
    use RefreshDatabase;

    public function test_operator_layout_renders_success_and_error_flash_for_sweetalert(): void
    {
        $staff = User::factory()->staff()->create();

        $this->actingAs($staff)
            ->withSession(['success' => 'Data tersimpan.', 'error' => 'Ada masalah.'])
            ->get(route('dashboard'))
            ->assertSee('data-flash-type="success"', false)
            ->assertSee('Data tersimpan.')
            ->assertSee('data-flash-type="error"', false)
            ->assertSee('Ada masalah.');
    }

    public function test_operator_layout_renders_validation_errors_for_sweetalert(): void
    {
        $staff = User::factory()->staff()->create();

        $this->actingAs($staff)
            ->from(route('vehicles.create'))
            ->post(route('vehicles.store'), [])
            ->assertRedirect(route('vehicles.create'));

        $this->get(route('vehicles.create'))
            ->assertSee('data-flash-type="validation"', false)
            ->assertSee('Nomor polisi wajib diisi.');
    }

    public function test_pages_without_messages_render_no_flash_container(): void
    {
        $staff = User::factory()->staff()->create();

        $this->actingAs($staff)
            ->get(route('dashboard'))
            ->assertDontSee('data-flash', false);
    }
}
