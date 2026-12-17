<?php

namespace Tests\Unit;

use App\Support\Documento;
use PHPUnit\Framework\TestCase;

class DocumentoTest extends TestCase
{
    public function test_cpf_valido_e_invalido(): void
    {
        $this->assertTrue(Documento::cpfValido('529.982.247-25'));
        $this->assertTrue(Documento::cpfValido('11144477735'));
        $this->assertFalse(Documento::cpfValido('529.982.247-24'));
        $this->assertFalse(Documento::cpfValido('111.111.111-11'));
        $this->assertFalse(Documento::cpfValido('123'));
    }

    public function test_cnpj_valido_e_invalido(): void
    {
        $this->assertTrue(Documento::cnpjValido('11.222.333/0001-81'));
        $this->assertFalse(Documento::cnpjValido('11.222.333/0001-80'));
        $this->assertFalse(Documento::cnpjValido('00.000.000/0000-00'));
    }

    public function test_formatacao(): void
    {
        $this->assertSame('529.982.247-25', Documento::formatar('52998224725'));
        $this->assertSame('11.222.333/0001-81', Documento::formatar('11222333000181'));
        $this->assertNull(Documento::formatar(null));
    }
}
