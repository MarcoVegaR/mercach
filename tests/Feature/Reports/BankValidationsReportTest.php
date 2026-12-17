<?php

declare(strict_types=1);

use App\Models\Audit;
use App\Models\Bank;
use App\Models\CompanyBankAccount;
use App\Models\Payment;
use App\Services\ReportService;

it('loads destination accounts for failed validations in a fixed number of queries', function () {
    $bank = Bank::create([
        'code' => 'BANKTEST',
        'bank_code' => '156',
        'name' => 'Banco Prueba',
        'is_active' => true,
    ]);

    $accounts = collect(['01560030680000776369', '01560030680000776370', '01560030680000776371'])
        ->map(fn (string $accountNumber) => CompanyBankAccount::create([
            'bank_id' => $bank->id,
            'account_number' => $accountNumber,
            'account_holder_name' => 'Cuenta Receptora',
            'document_type' => 'J',
            'document_number' => '123456789012',
            'is_active' => true,
        ]));
    [$firstAccount, $secondAccount, $deletedAccount] = $accounts->all();
    $deletedAccount->delete();

    foreach ([
        ['100001', $firstAccount->id, 'request-1'],
        ['100001', $firstAccount->id, null],
        ['100002', $firstAccount->id, 'request-2'],
        ['100003', $secondAccount->id, 'request-3'],
        ['100004', $deletedAccount->id, 'request-4'],
        ['100005', null, 'request-5'],
    ] as [$reference, $accountId, $requestId]) {
        Audit::create([
            'event' => 'payment.verify_failed',
            'auditable_type' => Payment::class,
            'auditable_id' => 0,
            'new_values' => [
                'input' => [
                    'reference' => $reference,
                    'paid_on' => '2026-12-17',
                    'company_bank_account_id' => $accountId,
                ],
                'req_id' => $requestId,
            ],
        ]);
    }

    $report = app(ReportService::class);

    $this->expectsDatabaseQueryCount(4);

    $result = $report->getBankValidations(filters: [], search: '', sort: 'reference', dir: 'asc');

    expect($result['rows']->pluck('destination_account')->all())->toBe([
        'Banco Prueba 01560030680000776369',
        'Banco Prueba 01560030680000776369',
        'Banco Prueba 01560030680000776370',
        null,
        null,
    ])->and($result['rows']->first()['req_id'])->toBe('request-1');
});
