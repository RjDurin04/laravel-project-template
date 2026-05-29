import { Head } from '@inertiajs/react';
import { ShieldCheck, UsersRound, Wrench } from 'lucide-react';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';

const stats = [
    { label: 'Role Groups', value: '3', icon: ShieldCheck },
    { label: 'Seeded Users', value: '3', icon: UsersRound },
    { label: 'Service Areas', value: 'Ready', icon: Wrench },
];

export default function AdminDashboard() {
    return (
        <>
            <Head title="Admin Dashboard" />
            <div className="flex h-full flex-1 flex-col gap-4 p-4">
                <div>
                    <h1 className="font-semibold text-2xl">Admin Dashboard</h1>
                    <p className="text-muted-foreground text-sm">
                        Manage users, permissions, reports, and system settings.
                    </p>
                </div>

                <div className="grid gap-4 md:grid-cols-3">
                    {stats.map((item) => (
                        <Card key={item.label} className="rounded-lg">
                            <CardHeader className="flex flex-row items-center justify-between space-y-0">
                                <CardTitle className="font-medium text-sm">
                                    {item.label}
                                </CardTitle>
                                <item.icon className="size-4 text-muted-foreground" />
                            </CardHeader>
                            <CardContent>
                                <div className="font-semibold text-2xl">
                                    {item.value}
                                </div>
                            </CardContent>
                        </Card>
                    ))}
                </div>
            </div>
        </>
    );
}

AdminDashboard.layout = {
    breadcrumbs: [{ title: 'Admin Dashboard', href: '/admin/dashboard' }],
};
