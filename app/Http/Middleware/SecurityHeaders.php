<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Headers de segurança "seguros por padrão": nenhum deles depende de como
 * views/JS/CSS são escritos hoje, então não têm risco de quebrar telas
 * existentes.
 *
 * IMPORTANTE: Content-Security-Policy foi analisado e, propositalmente,
 * NÃO foi incluído aqui ainda. O sistema usa bastante <script> inline e
 * atributos onclick="..." nas views (produtos, pdv, vendas, pedidos,
 * estoque etc.). Uma CSP que bloqueie script inline (o que é o objetivo
 * real de uma CSP contra XSS) quebraria essas telas; uma CSP com
 * 'unsafe-inline' não quebraria nada, mas também não bloquearia o tipo de
 * ataque que uma CSP existe pra impedir — ou seja, daria falsa sensação
 * de proteção. Implementar CSP de verdade aqui exige mover esse JS inline
 * para arquivos externos (ou usar nonce por requisição), o que é uma
 * mudança maior e deveria ser feita como projeto à parte, não como parte
 * desta auditoria.
 */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        /** @var Response $response */
        $response = $next($request);

        $response->headers->set('X-Content-Type-Options', 'nosniff');
        // SAMEORIGIN: as telas do ERP abrem em janelas (iframes) do próprio sistema;
        // nenhum outro site pode embutir o ERP.
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set(
            'Permissions-Policy',
            'geolocation=(), camera=(), microphone=(), payment=(), usb=()'
        );

        // HSTS só faz sentido (e só é seguro) numa requisição que já está
        // em HTTPS — nunca envie isso numa resposta HTTP, senão o
        // navegador pode passar a recusar acessar o site por HTTP mesmo
        // em ambientes onde isso ainda seja necessário (ex.: local/dev).
        if ($request->secure()) {
            $response->headers->set(
                'Strict-Transport-Security',
                'max-age=31536000; includeSubDomains'
            );
        }

        return $response;
    }
}
