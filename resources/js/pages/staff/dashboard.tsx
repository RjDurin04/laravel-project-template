import { Head } from '@inertiajs/react';
import { ClipboardList, FileBarChart, UsersRound } from 'lucide-react';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';

const stats = [
    { label: 'Assigned Work', value: '0', icon: ClipboardList },
    { label: 'Visible Users', value: 'Team', icon: UsersRound },
    { label: 'Reports', value: 'Ready', icon: FileBarChart },
];

export default function StaffDashboard() {
    return (
        <>
            <Head title="Staff Dashboard" />
            <div className="flex h-full flex-1 flex-col gap-4 p-4">
                <div>
                    <h1 className="text-2xl font-semibold">Staff Dashboard</h1>
                    <p className="text-muted-foreground text-sm">
                        A focused workspace for operational users and reporting
                        tasks.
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

StaffDashboard.layout = {
    breadcrumbs: [{ title: 'Staff Dashboard', href: '/staff/dashboard' }],
};
