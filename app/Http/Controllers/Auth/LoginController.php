<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LoginController extends Controller
{
    /**
     * Máximo de tentativas de login incorretas antes do bloqueio temporário.
     */
    private const MAX_TENTATIVAS = 3;

    /**
     * Duração do bloqueio (em segundos) após atingir o máximo de tentativas.
     * 15 minutos.
     */
    private const BLOQUEIO_SEGUNDOS = 900;

    /**
     * Exibe o formulário de login.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Tenta autenticar o usuário com as credenciais enviadas.
     *
     * O campo "login" aceita o nome de usuário OU o e-mail: se tiver "@",
     * é tratado como e-mail; senão, como nome de usuário.
     *
     * Proteção contra brute force: combina login + IP na chave do
     * rate limiter, então um atacante não consegue bloquear
     * permanentemente a conta de outra pessoa nem "gastar" as tentativas
     * de todo mundo a partir de um único IP — cada combinação
     * (login, IP) tem seu próprio contador, e o bloqueio expira
     * sozinho depois de 15 minutos (nunca é permanente).
     */
    public function store(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'login' => ['required', 'string', 'max:150'],
            'password' => ['required', 'string'],
        ]);

        $login = trim($dados['login']);
        $campo = str_contains($login, '@') ? 'email' : 'username';

        $throttleKey = $this->throttleKey($request, $login);

        if (RateLimiter::tooManyAttempts($throttleKey, self::MAX_TENTATIVAS)) {
            $segundosRestantes = RateLimiter::availableIn($throttleKey);

            Log::warning('Login bloqueado por excesso de tentativas', [
                'login' => $login,
                'ip' => $request->ip(),
            ]);

            throw ValidationException::withMessages([
                // Mensagem genérica: não confirma nem nega se o usuário existe.
                'login' => 'Muitas tentativas de login. Tente novamente em '
                    .ceil($segundosRestantes / 60).' minuto(s).',
            ]);
        }

        $credenciais = [
            $campo => $campo === 'email' ? Str::lower($login) : $login,
            'password' => $dados['password'],
        ];

        if (! Auth::attempt($credenciais, $request->boolean('remember'))) {
            RateLimiter::hit($throttleKey, self::BLOQUEIO_SEGUNDOS);

            Log::warning('Tentativa de login inválida', [
                'login' => $login,
                'ip' => $request->ip(),
                'tentativas' => RateLimiter::attempts($throttleKey),
            ]);

            throw ValidationException::withMessages([
                'login' => 'Usuário ou senha inválidos.',
            ]);
        }

        RateLimiter::clear($throttleKey);

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    private function throttleKey(Request $request, string $login): string
    {
        return Str::lower($login).'|'.$request->ip();
    }

    /**
     * Encerra a sessão do usuário autenticado.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
