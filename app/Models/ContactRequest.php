<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class ContactRequest extends Model
{
    use HasUuids;

    public const STATUS_NEW = 'new';
    public const STATUS_CONTACTED = 'contacted';
    public const STATUS_QUALIFIED = 'qualified';
    public const STATUS_CLOSED = 'closed';
    public const STATUS_LOST = 'lost';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'company',
        'service_type',
        'budget_range',
        'project_deadline',
        'preferred_contact',
        'message',
        'accepted_privacy_terms',
        'status',
        'source_page',
        'metadata',
        'contacted_at',
    ];

    protected $casts = [
        'id' => 'string',
        'accepted_privacy_terms' => 'boolean',
        'metadata' => 'array',
        'contacted_at' => 'datetime',
    ];

    public static function statusOptions(): array
    {
        return [
            self::STATUS_NEW => 'Novo',
            self::STATUS_CONTACTED => 'Em contato',
            self::STATUS_QUALIFIED => 'Qualificado',
            self::STATUS_CLOSED => 'Fechado',
            self::STATUS_LOST => 'Perdido',
        ];
    }

    public static function serviceTypeOptions(): array
    {
        return [
            'site' => 'Site profissional',
            'landing_page' => 'Landing page',
            'system' => 'Sistema personalizado',
            'automation' => 'Automação',
            'web_app' => 'Aplicação web',
            'other' => 'Outro projeto',
        ];
    }

    public static function budgetRangeOptions(): array
    {
        return [
            '597_1497' => 'R$ 597 a R$ 1.497',
            '1497_3000' => 'R$ 1.497 a R$ 3.000',
            '3000_7000' => 'R$ 3.000 a R$ 7.000',
            '7000_plus' => 'Acima de R$ 7.000',
            'not_sure' => 'Ainda não sei',
        ];
    }

    public static function deadlineOptions(): array
    {
        return [
            'urgent' => 'O quanto antes',
            '30_days' => 'Até 30 dias',
            '60_days' => 'Até 60 dias',
            'planning' => 'Estou planejando',
        ];
    }

    public static function preferredContactOptions(): array
    {
        return [
            'whatsapp' => 'WhatsApp',
            'email' => 'E-mail',
            'phone' => 'Ligação',
        ];
    }
}
