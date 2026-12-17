import { ConfirmAlert } from '@/components/dialogs/confirm-alert';
import { ShowLayout } from '@/components/show-base/ShowLayout';
import { ShowSection } from '@/components/show-base/ShowSection';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/components/ui/tabs';
import AppLayout from '@/layouts/app-layout';
import type { PageProps } from '@inertiajs/core';
import { Head, Link, router, usePage } from '@inertiajs/react';
import { ArrowLeft, Pencil, Trash2 } from 'lucide-react';
import React from 'react';

interface Item {
    id: number | string;
    billing_factor?: string | null;
    // Dynamic shape depends on module
    [key: string]: unknown;
}

interface ShowProps extends PageProps {
    item: Item;
    hasEditRoute?: boolean;
    auth?: { can?: Record<string, boolean> };
}

export default function ShowPage() {
    const { item, hasEditRoute, auth } = usePage<ShowProps>().props;
    const canEdit = !!auth?.can?.['catalogs.local.update'];
    const canDelete = !!auth?.can?.['catalogs.local.delete'];
    const [activeTab, setActiveTab] = React.useState<'detalles' | 'historial'>('detalles');

    const formatDate = (date?: string | null) => {
        if (!date) return '—';
        try {
            return new Date(date).toLocaleDateString('es-ES', { year: 'numeric', month: 'long', day: 'numeric' });
        } catch {
            return '—';
        }
    };

    const breadcrumbs = [
        { title: 'Catálogos', href: '/catalogs' },
        { title: 'Locales', href: '/catalogs/local' },
        { title: String((item as any).name ?? (item as any).code ?? (item as any).id), href: '' },
    ];

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title={`Local: ${String((item as any).name ?? (item as any).code ?? (item as any).id)}`} />

            <ShowLayout
                header={
                    <div className="flex items-center gap-4">
                        <Link href="/catalogs/local" className="text-muted-foreground hover:text-foreground transition-colors">
                            <ArrowLeft className="h-5 w-5" />
                        </Link>
                        <div>
                            <h1 className="text-2xl font-bold tracking-tight">
                                {String((item as any).name ?? (item as any).code ?? (item as any).id)}
                            </h1>
                        </div>
                    </div>
                }
                actions={
                    auth?.can && (canEdit || canDelete) ? (
                        <div className="flex gap-2">
                            {canEdit && hasEditRoute && (
                                <Button onClick={() => router.visit(`/catalogs/local/${item.id}/edit`)}>
                                    <Pencil className="h-4 w-4" />
                                    Editar
                                </Button>
                            )}
                            {canDelete && (
                                <ConfirmAlert
                                    trigger={
                                        <Button variant="destructive" type="button">
                                            <Trash2 className="h-4 w-4" />
                                            Eliminar
                                        </Button>
                                    }
                                    title="Eliminar registro"
                                    description={`¿Está seguro de eliminar "${String((item as any).name ?? (item as any).code ?? (item as any).id)}"? Esta acción no se puede deshacer.`}
                                    confirmLabel="Eliminar"
                                    onConfirm={async () => {
                                        await new Promise<void>((resolve, reject) => {
                                            router.delete(`/catalogs/local/${item.id}`, {
                                                preserveState: false,
                                                preserveScroll: true,
                                                onSuccess: () => {
                                                    resolve();
                                                    router.visit('/catalogs/local');
                                                },
                                                onError: () => reject(new Error('delete_failed')),
                                            });
                                        });
                                    }}
                                />
                            )}
                        </div>
                    ) : null
                }
                aside={
                    <Card>
                        <CardHeader>
                            <CardTitle className="text-base">Resumen</CardTitle>
                        </CardHeader>
                        <CardContent className="space-y-3">
                            <div className="flex items-center justify-between">
                                <span className="text-muted-foreground text-sm">Estado</span>
                                <div className="flex items-center gap-2">
                                    <span className={'h-2 w-2 shrink-0 rounded-full ' + (item.is_active ? 'bg-emerald-500' : 'bg-red-400')} />
                                    <Badge variant={item.is_active ? 'default' : 'destructive'} className="font-medium">
                                        {item.is_active ? 'Activo' : 'Inactivo'}
                                    </Badge>
                                </div>
                            </div>
                        </CardContent>
                    </Card>
                }
            >
                <Tabs value={activeTab} onValueChange={(v) => setActiveTab(v as 'detalles' | 'historial')} className="space-y-4">
                    <TabsList className="grid w-full grid-cols-2">
                        <TabsTrigger value="detalles">Detalles</TabsTrigger>
                        <TabsTrigger value="historial">Historial</TabsTrigger>
                    </TabsList>

                    <TabsContent value="detalles">
                        <ShowSection id="overview" title="Información Básica">
                            <Card>
                                <CardContent className="pt-6">
                                    <dl className="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                        <div>
                                            <dt className="text-muted-foreground text-sm font-medium">Código</dt>
                                            <dd className="mt-1 font-mono text-sm">{String((item as any).code ?? '—')}</dd>
                                        </div>
                                        <div>
                                            <dt className="text-muted-foreground text-sm font-medium">Nombre</dt>
                                            <dd className="mt-1 text-sm">{String((item as any).name ?? '—')}</dd>
                                        </div>
                                        <div>
                                            <dt className="text-muted-foreground text-sm font-medium">Mercado</dt>
                                            <dd className="mt-1 text-sm">{String((item as any).market_name ?? (item as any).market_id ?? '—')}</dd>
                                        </div>
                                        <div>
                                            <dt className="text-muted-foreground text-sm font-medium">Tipo de local</dt>
                                            <dd className="mt-1 text-sm">
                                                {String((item as any).local_type_name ?? (item as any).local_type_id ?? '—')}
                                            </dd>
                                        </div>
                                        <div>
                                            <dt className="text-muted-foreground text-sm font-medium">Estado de local</dt>
                                            <dd className="mt-1 text-sm">
                                                {String((item as any).local_status_name ?? (item as any).local_status_id ?? '—')}
                                            </dd>
                                        </div>
                                        <div>{null}</div>
                                        <div>
                                            <dt className="text-muted-foreground text-sm font-medium">Ubicación</dt>
                                            <dd className="mt-1 text-sm">
                                                {String((item as any).local_location_name ?? (item as any).local_location_id ?? '—')}
                                            </dd>
                                        </div>
                                        <div>
                                            <dt className="text-muted-foreground text-sm font-medium">Área (m²)</dt>
                                            <dd className="mt-1 text-sm">{String((item as any).area_m2 ?? '—')}</dd>
                                        </div>
                                        <div>
                                            <dt className="text-muted-foreground text-sm font-medium">Factor de cobro (USD/mes)</dt>
                                            <dd className="mt-1 text-sm tabular-nums">
                                                {item.billing_factor == null
                                                    ? 'Sin definir'
                                                    : Number(item.billing_factor).toLocaleString('es-VE', { minimumFractionDigits: 2 })}
                                            </dd>
                                        </div>
                                        <div>
                                            <dt className="text-muted-foreground text-sm font-medium">Estado</dt>
                                            <dd className="mt-1">
                                                <div className="flex items-center gap-2">
                                                    <span
                                                        className={
                                                            'h-2 w-2 shrink-0 rounded-full ' + (item.is_active ? 'bg-emerald-500' : 'bg-red-400')
                                                        }
                                                    />
                                                    <Badge variant={item.is_active ? 'default' : 'destructive'} className="font-medium">
                                                        {item.is_active ? 'Activo' : 'Inactivo'}
                                                    </Badge>
                                                </div>
                                            </dd>
                                        </div>
                                    </dl>
                                </CardContent>
                            </Card>
                        </ShowSection>
                    </TabsContent>

                    <TabsContent value="historial">
                        <Card>
                            <CardHeader>
                                <CardTitle className="text-base">Historial de contratos</CardTitle>
                            </CardHeader>
                            <CardContent>
                                {Array.isArray((item as any).contracts_history) && (item as any).contracts_history.length > 0 ? (
                                    <ol className="relative ml-2 border-l pl-6">
                                        {(item as any).contracts_history.map((c: any, idx: number) => (
                                            <li key={`ct-${idx}`} className="mb-6">
                                                <div
                                                    className={`absolute -left-[9px] mt-1 h-3 w-3 rounded-full ${String(c.status_code).toUpperCase() === 'TERM' ? 'bg-red-500' : 'bg-emerald-500'}`}
                                                />
                                                <div className="text-sm">
                                                    <strong>
                                                        <a
                                                            href={`/catalogs/contract/${c.id}`}
                                                            className="text-blue-600 hover:underline dark:text-blue-400"
                                                        >
                                                            {String(c.number ?? c.id)}
                                                        </a>
                                                    </strong>{' '}
                                                    — {String(c.status ?? c.status_code ?? '')}
                                                    <div className="text-muted-foreground mt-1 text-xs">
                                                        {formatDate(String(c.start_date ?? ''))} → {c.end_date ? formatDate(String(c.end_date)) : '—'}
                                                    </div>
                                                </div>
                                            </li>
                                        ))}
                                    </ol>
                                ) : (
                                    <p className="text-muted-foreground text-sm">— Sin contratos asociados —</p>
                                )}
                            </CardContent>
                        </Card>
                        <Card className="mt-6">
                            <CardHeader>
                                <CardTitle className="text-base">Histórico de área (m²)</CardTitle>
                            </CardHeader>
                            <CardContent>
                                {Array.isArray((item as any).area_history) && (item as any).area_history.length > 0 ? (
                                    <div className="overflow-x-auto">
                                        <table className="w-full text-sm">
                                            <thead className="text-muted-foreground border-b text-xs">
                                                <tr>
                                                    <th className="px-3 py-2 text-left font-medium">Fecha</th>
                                                    <th className="px-3 py-2 text-right font-medium">Área anterior (m²)</th>
                                                    <th className="px-3 py-2 text-right font-medium">Nueva área (m²)</th>
                                                    <th className="px-3 py-2 text-left font-medium">Usuario</th>
                                                </tr>
                                            </thead>
                                            <tbody className="divide-y">
                                                {(item as any).area_history.map((h: any, idx: number) => (
                                                    <tr key={`area-${idx}`} className="hover:bg-muted/40">
                                                        <td className="px-3 py-2 text-xs whitespace-nowrap">
                                                            {formatDate(String(h.changed_at ?? ''))}
                                                        </td>
                                                        <td className="px-3 py-2 text-right text-xs">
                                                            {h.old_area_m2 !== null && h.old_area_m2 !== undefined
                                                                ? Number(h.old_area_m2).toLocaleString('es-VE', {
                                                                      minimumFractionDigits: 2,
                                                                      maximumFractionDigits: 2,
                                                                  })
                                                                : '—'}
                                                        </td>
                                                        <td className="px-3 py-2 text-right text-xs">
                                                            {h.new_area_m2 !== null && h.new_area_m2 !== undefined
                                                                ? Number(h.new_area_m2).toLocaleString('es-VE', {
                                                                      minimumFractionDigits: 2,
                                                                      maximumFractionDigits: 2,
                                                                  })
                                                                : '—'}
                                                        </td>
                                                        <td className="px-3 py-2 text-xs">{String(h.user_name ?? '') || '—'}</td>
                                                    </tr>
                                                ))}
                                            </tbody>
                                        </table>
                                    </div>
                                ) : (
                                    <p className="text-muted-foreground text-sm">— Sin cambios de área registrados —</p>
                                )}
                            </CardContent>
                        </Card>
                    </TabsContent>
                </Tabs>
            </ShowLayout>
        </AppLayout>
    );
}
