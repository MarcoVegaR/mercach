import { formatDateShort } from '@/lib/date-utils';

export const agreementTermLabels = {
    20: '20 años + 20 de prórroga',
    3: '3 años sin prórroga',
};

export interface AgreementPerson {
    id?: number;
    name: string;
    document: string;
    sex: string;
    marital_status_label: string;
    address?: string;
    email: string;
    phone: string;
}

interface AgreementLocal {
    code: string;
    area_m2: string;
    location: string;
    monthly_common_expenses_usd?: string;
}

export interface AgreementSnapshot {
    concessionaire: AgreementPerson;
    additional_concessionaires?: AgreementPerson[];
    source_contract?: { id: number; number: string } | null;
    local?: AgreementLocal;
    locals?: AgreementLocal[];
    monthly_common_expenses_usd?: string;
    trade: { name: string };
    start_date: string;
    term_years?: keyof typeof agreementTermLabels;
    end_date?: string;
    signature_date: string;
}

export function AgreementSummary({ snapshot }: { snapshot: AgreementSnapshot }) {
    const locals = snapshot.locals ?? (snapshot.local ? [snapshot.local] : []);
    const formatUsd = (amount: string) => `${Number(amount).toLocaleString('es-VE', { minimumFractionDigits: 2, maximumFractionDigits: 2 })} USD`;
    const details = [
        ['Cesionario principal', `${snapshot.concessionaire.name} · ${snapshot.concessionaire.document}`],
        ['Rubro autorizado', snapshot.trade.name],
        ...(snapshot.term_years ? [['Plazo del convenio', agreementTermLabels[snapshot.term_years]]] : []),
        ['Inicio de vigencia', formatDateShort(snapshot.start_date)],
        ['Firma prevista', formatDateShort(snapshot.signature_date)],
        ...(snapshot.end_date ? [['Fin de vigencia', formatDateShort(snapshot.end_date)]] : []),
        ['Referencia', snapshot.source_contract ? `Contrato ${snapshot.source_contract.number}` : 'Datos nuevos'],
    ];

    return (
        <dl className="flex flex-col gap-4 text-sm">
            <div className="flex flex-col gap-1">
                <dt className="text-muted-foreground">Locales</dt>
                <dd>
                    <ul className="flex flex-col gap-2">
                        {locals.map((local) => (
                            <li key={local.code}>
                                <strong>{local.code}</strong> · {local.area_m2} m² · {local.location}
                                {local.monthly_common_expenses_usd !== undefined && ` · ${formatUsd(local.monthly_common_expenses_usd)}/mes`}
                            </li>
                        ))}
                    </ul>
                </dd>
            </div>
            {snapshot.monthly_common_expenses_usd !== undefined && (
                <div className="flex flex-col gap-1">
                    <dt className="text-muted-foreground">Total mensual de gastos comunes</dt>
                    <dd className="font-semibold">{formatUsd(snapshot.monthly_common_expenses_usd)}</dd>
                </div>
            )}
            {details.map(([label, value]) => (
                <div key={label} className="flex flex-col gap-1">
                    <dt className="text-muted-foreground">{label}</dt>
                    <dd className="font-medium break-words">{value}</dd>
                </div>
            ))}
            <div className="flex flex-col gap-1">
                <dt className="text-muted-foreground">Cesionarios adicionales</dt>
                <dd>
                    {snapshot.additional_concessionaires?.length ? (
                        <ul className="flex flex-col gap-2">
                            {snapshot.additional_concessionaires.map((person) => (
                                <li key={person.document}>
                                    {person.name} · {person.document}
                                </li>
                            ))}
                        </ul>
                    ) : (
                        'Sin adicionales'
                    )}
                </dd>
            </div>
        </dl>
    );
}
