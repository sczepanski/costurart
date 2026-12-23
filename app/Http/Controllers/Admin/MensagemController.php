<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MensagemContato;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class MensagemController extends Controller
{
    public function index(Request $request): Response
    {
        $q = trim((string) $request->input('q', ''));

        $mensagens = MensagemContato::query()
            ->when($q !== '', fn ($query) => $query->where(
                fn ($sub) => $sub->where('nome', 'like', "%{$q}%")
                    ->orWhere('whatsapp', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('mensagem', 'like', "%{$q}%")
            ))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Admin/Mensagens/Index', [
            'mensagens' => $mensagens,
            'q' => $q,
        ]);
    }

    public function marcarComoLida(MensagemContato $mensagem): RedirectResponse
    {
        if ($mensagem->lida_em === null) {
            $mensagem->update(['lida_em' => now()]);
        }

        return back();
    }

    public function destroy(MensagemContato $mensagem): RedirectResponse
    {
        $mensagem->delete();

        return back()->with('sucesso', 'Mensagem excluída.');
    }
}
