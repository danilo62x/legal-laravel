<?php

namespace App\Support;

/**
 * Mock authentication (mirrors legal/react stores/auth.ts).
 *
 * Any non-empty email/password logs in. A suggested demo account
 * (advogado@escritorio.com / demo123) is shown on the login screen.
 */
class MockUsers
{
    public const DEMO_EMAIL = 'advogado@escritorio.com';
    public const DEMO_PASSWORD = 'demo123';

    /**
     * @return array{id:int,name:string,email:string,oab:string,role:string,firm:string}|null
     */
    public function authenticate(string $email, string $password): ?array
    {
        if ($email === '' || $password === '') {
            return null;
        }

        $isDemo = $email === self::DEMO_EMAIL;
        $handle = explode('@', $email)[0] ?: 'Advogado';
        $raw = trim(preg_replace('/[._-]/', ' ', $handle)) ?: 'Advogado';
        $name = $isDemo ? 'Dra. Helena Vasconcelos' : ucfirst($raw);

        return [
            'id' => 1,
            'name' => $name,
            'email' => $email,
            'oab' => 'OAB/SP 142.380',
            'role' => 'Advogado(a) responsável',
            'firm' => 'Vasconcelos & Tavares Advocacia',
        ];
    }

    /** @return array<string,mixed> */
    public function register(string $name, string $email): array
    {
        return [
            'id' => 1,
            'name' => $name,
            'email' => $email,
            'oab' => 'OAB/SP 000.000',
            'role' => 'Administrador(a)',
            'firm' => 'Meu Escritório',
        ];
    }
}
