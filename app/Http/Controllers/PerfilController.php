<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PerfilController extends Controller
{
    /**
     * Exibe o perfil do usuário autenticado.
     */
    public function index(): View
    {
        return view('perfil.index', [
            'usuario' => Auth::user(),
        ]);
    }

    /**
     * Atualiza nome, e-mail e foto do usuário autenticado.
     */
    public function update(Request $request): RedirectResponse
    {
        $usuario = Auth::user();

        $dados = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'string', 'email', 'max:150', Rule::unique('users', 'email')->ignore($usuario->id)],
            'foto' => ['nullable', 'image', 'max:4096'],
            'remover_foto' => ['nullable', 'boolean'],
        ], [
            'foto.image' => 'O arquivo precisa ser uma imagem.',
            'foto.max' => 'A imagem deve ter no máximo 4MB.',
        ]);

        // Removeu a foto explicitamente (botão "remover") e não enviou uma nova.
        if ($request->boolean('remover_foto') && ! $request->hasFile('foto')) {
            if ($usuario->foto) {
                Storage::disk('public')->delete($usuario->foto);
            }
            $dados['foto'] = null;
        } elseif ($request->hasFile('foto')) {
            $caminho = $request->file('foto')->store('perfil', 'public');

            if (! $caminho || ! Storage::disk('public')->exists($caminho)) {
                throw ValidationException::withMessages([
                    'foto' => 'Não foi possível salvar a imagem no servidor. Tente novamente.',
                ]);
            }

            // Apaga a foto anterior pra não acumular arquivo órfão.
            if ($usuario->foto) {
                Storage::disk('public')->delete($usuario->foto);
            }

            $dados['foto'] = $caminho;
        } else {
            unset($dados['foto']);
        }

        unset($dados['remover_foto']);

        $usuario->update($dados);

        return back()->with('sucesso_titulo', 'Perfil atualizado com sucesso!')->with('sucesso_nome', $usuario->name);
    }

    /**
     * Atualiza a senha do usuário autenticado.
     */
    public function atualizarSenha(Request $request): RedirectResponse
    {
        $usuario = Auth::user();

        $dados = $request->validate([
            'senha_atual' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'senha_atual.current_password' => 'A senha atual informada está incorreta.',
            'password.confirmed' => 'A confirmação da nova senha não confere.',
        ]);

        $usuario->update(['password' => Hash::make($dados['password'])]);

        return back()->with('sucesso_titulo', 'Senha alterada com sucesso!')->with('sucesso_nome', $usuario->name);
    }
}
