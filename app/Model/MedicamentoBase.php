<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicamentoBase extends Model
{
    protected $table = 'medicamentos_base';

    protected $guarded = [];

    /** Procura o medicamento pelo campo ean (usa o índice idx_ean). */
    public static function porEan(string $ean): ?self
    {
        return static::query()
            ->where('ean', $ean)
            ->where('ativo', 1)
            ->first();
    }

    /** Os 9 primeiros dígitos do registro identificam o produto na ANVISA. */
    public function getRegistroProdutoAttribute(): ?string
    {
        $digitos = preg_replace('/\D/', '', (string) $this->registro);

        return strlen($digitos) >= 9 ? substr($digitos, 0, 9) : null;
    }
}
