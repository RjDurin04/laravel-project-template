import { Head } from '@inertiajs/react';
import { BadgeCheck, FileText, LifeBuoy } from 'lucide-react';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';

const stats = [
    { label: 'Account', value: 'Active', icon: BadgeCheck },
    { label: 'Documents', value: '0', icon: FileText },
    { label: 'Support', value: 'Ready', icon: LifeBuoy },
];

export default function ClientDashboard() {
    return (
        <>
            <Head title="Client Dashboard" />
            <div className="flex h-full flex-1 flex-col gap-4 p-4">
                <div>
                    <h1 className="text-2xl font-semibold">Client Dashboard</h1>
                    <p className="text-muted-foreground text-sm">
                        A clean starting point for authenticated client-facing
                        workflows.
                    </p>
                </div>

                <div className="grid gap-4 md:grid-cols-3">
                    {stats.map((item) => (
                        <Card key={item.label} className="rounded-lg">
                            <CardHeader className="flex flex-row items-center justify-between space-y-0">
                                <CardTitle className="text-sm font-medium">
                                    {item.label}
                                </CardTitle>
                                <item.icon className="text-muted-foreground size-4" />
                            </CardHeader>
                            <CardContent>
                                <div className="text-2xl font-semibold">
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

ClientDashboard.layout = {
    breadcrumbs: [{ title: 'Client Dashboard', href: '/client/dashboard' }],
};
