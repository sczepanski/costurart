<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $whatsappNumber = config('services.whatsapp.number');

        return [
            ...parent::share($request),
            'appUrl' => rtrim((string) config('app.url'), '/'),
            'auth' => [
                'user' => $request->user()?->only('name', 'email'),
            ],
            'flash' => [
                'sucesso' => $request->session()->get('sucesso'),
            ],
            'contact' => [
                'whatsapp' => $whatsappNumber ? 'https://wa.me/'.$whatsappNumber : null,
                'phone' => config('services.contact.phone'),
                'email' => config('services.contact.email'),
                'address' => config('services.contact.address'),
                'hours' => config('services.contact.hours'),
                'instagram' => config('services.contact.instagram'),
                'facebook' => config('services.contact.facebook'),
                'maps' => config('services.contact.maps'),
            ],
        ];
    }
}
