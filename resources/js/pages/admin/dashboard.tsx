import { Head } from '@inertiajs/react';
import { ShieldCheck, UsersRound, Wrench } from 'lucide-react';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import admin from '@/routes/admin';

const stats = [
    { label: 'Role Groups', value: '1', icon: ShieldCheck },
    { label: 'Seeded Users', value: '1', icon: UsersRound },
    { label: 'Service Areas', value: 'Ready', icon: Wrench },
];

export default function AdminDashboard() {
    return (
        <>
            <Head title="Admin Dashboard" />
            <div className="mx-auto flex w-full max-w-7xl flex-1 flex-col gap-3 p-2.5 sm:p-3.5">
                <div className="space-y-0.5">
                    <h1 className="text-base font-semibold tracking-tight sm:text-lg">
                        Admin Dashboard
                    </h1>
                    <p className="text-muted-foreground text-xs">
                        Manage users, permissions, reports, and system settings.
                    </p>
                </div>

                <div className="grid grid-cols-1 gap-2.5 sm:grid-cols-3">
                    {stats.map((item) => (
                        <Card key={item.label} className="gap-1.5 rounded-lg py-2.5 sm:py-3">
                            <CardHeader className="flex flex-row items-center justify-between space-y-0">
                                <CardTitle className="text-xs font-medium">{item.label}</CardTitle>
                                <item.icon className="text-muted-foreground size-3.5 shrink-0" />
                            </CardHeader>
                            <CardContent>
                                <div className="text-lg font-semibold sm:text-xl">{item.value}</div>
                            </CardContent>
                        </Card>
                    ))}
                </div>
            </div>
        </>
    );
}

AdminDashboard.layout = {
    breadcrumbs: [{ title: 'Admin Dashboard', href: admin.dashboard() }],
};
