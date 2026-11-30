<?php

namespace Tests\Feature;

use App\Enums\EstadoUsuario;
use App\Enums\RolUsuario;
use App\Models\Usuario;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ViewErrorBag;
use Tests\TestCase;

class LegacyAuthRoutesTest extends TestCase
{
    public function test_login_page_is_available_to_guests(): void
    {
        $this->get(route('login'))->assertOk();
    }

    public function test_laravel_root_redirects_to_the_project_landing_page(): void
    {
        $this->get('/')
            ->assertRedirect(route('inicio'));
    }

    public function test_landing_page_uses_named_routes_without_legacy_public_directory_paths(): void
    {
        $this->get(route('inicio'))
            ->assertOk()
            ->assertSee('href="'.route('login').'"', false)
            ->assertSee('href="'.route('register').'"', false)
            ->assertSee('action="'.route('api.contacto.store').'"', false)
            ->assertDontSee('laravel/public/');
    }

    public function test_landing_page_route_preserves_clean_links_and_serves_its_assets(): void
    {
        $this->get(route('inicio'))
            ->assertOk()
            ->assertSee(route('inicio.asset', ['folder' => 'css', 'file' => 'style.css']).'?v=', false)
            ->assertSee(route('inicio.asset', ['folder' => 'js', 'file' => 'main.js']).'?v=', false);

        $this->get(route('inicio.asset', ['folder' => 'css', 'file' => 'style.css']))
            ->assertOk()
            ->assertHeader('Content-Type', 'text/css; charset=utf-8');

        $this->get(route('inicio.asset', ['folder' => 'js', 'file' => 'main.js']))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/javascript');

        $this->get(route('inicio.asset', ['folder' => 'imagenes', 'file' => 'ima1.png']))
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png');
    }

    public function test_dashboard_redirects_guests_to_login(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_report_routes_redirect_guests_to_login(): void
    {
        $this->get(route('reportes.index'))->assertRedirect(route('login'));
        $this->get(route('reportes.pdf'))->assertRedirect(route('login'));
        $this->get(route('reportes.pdf.print'))->assertRedirect(route('login'));
    }

    public function test_service_request_routes_redirect_guests_to_login(): void
    {
        $this->get(route('solicitudes.index'))->assertRedirect(route('login'));
        $this->post(route('solicitudes.store'))->assertRedirect(route('login'));
    }

    public function test_authenticated_layout_renders_mobile_navigation_and_quick_search(): void
    {
        $usuario = new Usuario;
        $usuario->forceFill([
            'id_usuario' => 1,
            'usuario' => 'Operador',
            'rol' => RolUsuario::Administrador,
            'estado' => EstadoUsuario::Activo,
        ]);

        $this->actingAs($usuario)
            ->view('layouts.app', ['errors' => new ViewErrorBag])
            ->assertSee('mobile-navigation')
            ->assertSee('quick-search-input')
            ->assertSee('profile-menu')
            ->assertSee('build/assets/app-', false);
    }

    public function test_customers_cannot_generate_staff_pdf_reports(): void
    {
        $usuario = new Usuario;
        $usuario->forceFill([
            'id_usuario' => 1,
            'usuario' => 'Cliente',
            'rol' => RolUsuario::Cliente,
            'estado' => EstadoUsuario::Activo,
        ]);

        $this->actingAs($usuario)
            ->get(route('reportes.pdf'))
            ->assertForbidden();

        $this->actingAs($usuario)
            ->get(route('reportes.pdf.print'))
            ->assertForbidden();
    }

    public function test_login_rejects_invalid_input_before_accessing_the_database(): void
    {
        $this->post(route('login.store'), [
            'correo' => 'no-es-un-correo',
            'contrasena' => '',
        ])->assertSessionHasErrors(['correo', 'contrasena']);
    }

    public function test_security_headers_are_added_to_web_responses(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
    }

    public function test_role_middleware_rejects_a_user_without_the_required_role(): void
    {
        Route::middleware(['auth', 'role:administrador'])
            ->get('/test/admin-only', static fn () => response()->noContent());

        $usuario = new Usuario;
        $usuario->forceFill([
            'id_usuario' => 1,
            'usuario' => 'Cliente',
            'rol' => RolUsuario::Cliente,
            'estado' => EstadoUsuario::Activo,
        ]);

        $this->actingAs($usuario)->get('/test/admin-only')->assertForbidden();
    }
}
