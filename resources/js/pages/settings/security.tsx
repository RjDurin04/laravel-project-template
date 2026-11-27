import { Form, Head, usePage } from '@inertiajs/react';
import { ShieldAlert } from 'lucide-react';
import { useRef, useState } from 'react';
import SecurityController from '@/actions/App/Http/Controllers/Settings/SecurityController';
import {
    SectionCard,
    SectionCardContent,
    SectionCardFooter,
    SectionCardHeader,
} from '@/components/common/section-card';
import { FormField } from '@/components/forms/form-field';
import type { Props as ManagePasskeysProps } from '@/components/manage-passkeys';
import ManagePasskeys from '@/components/manage-passkeys';
import type { Props as ManageTwoFactorProps } from '@/components/manage-two-factor';
import ManageTwoFactor from '@/components/manage-two-factor';
import PasswordInput from '@/components/password-input';
import PasswordRequirements from '@/components/password-requirements';
import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert';
import { Button } from '@/components/ui/button';
import { edit } from '@/routes/security';

type Props = {
    passwordRules: string;
} & ManagePasskeysProps &
    ManageTwoFactorProps;

export default function Security(props: Props) {
    const passwordInput = useRef<HTMLInputElement>(null);
    const currentPasswordInput = useRef<HTMLInputElement>(null);
    const [password, setPassword] = useState('');
    const [passwordConfirmation, setPasswordConfirmation] = useState('');
    const { errors: pageErrors } = usePage<{ errors: Record<string, string | undefined> }>().props;

    return (
        <>
            <Head title="Security settings" />

            <h1 className="sr-only">Security settings</h1>

            {pageErrors.two_factor && (
                <Alert variant="destructive">
                    <ShieldAlert className="size-4" />
                    <AlertTitle>Two-factor authentication required</AlertTitle>
                    <AlertDescription>{pageErrors.two_factor}</AlertDescription>
                </Alert>
            )}

            <SectionCard>
                <SectionCardHeader
                    title="Update password"
                    description="Ensure your account is using a long, random password to stay secure"
                />

                <Form
                    {...SecurityController.update.form()}
                    options={{
                        preserveScroll: true,
                    }}
                    resetOnError={['password', 'password_confirmation', 'current_password']}
                    resetOnSuccess
                    onSuccess={() => {
                        setPassword('');
                        setPasswordConfirmation('');
                    }}
                    onError={(errors) => {
                        setPassword('');
                        setPasswordConfirmation('');

                        if (errors.password) {
                            passwordInput.current?.focus();
                        }

                        if (errors.current_password) {
                            currentPasswordInput.current?.focus();
                        }
                    }}
                >
                    {({ errors, processing }) => (
                        <>
                            <SectionCardContent className="space-y-3">
                                <div className="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                                    <FormField
                                        label="Current password"
                                        htmlFor="current_password"
                                        error={errors.current_password}
                                        className="sm:col-span-2 lg:col-span-1"
                                    >
                                        <PasswordInput
                                            id="current_password"
                                            ref={currentPasswordInput}
                                            name="current_password"
                                            autoComplete="current-password"
                                            placeholder="Current password"
                                        />
                                    </FormField>

                                    <FormField
                                        label="New password"
                                        htmlFor="password"
                                        error={errors.password}
                                    >
                                        <PasswordInput
                                            id="password"
                                            ref={passwordInput}
                                            name="password"
                                            value={password}
                                            onChange={(e) => setPassword(e.target.value)}
                                            autoComplete="new-password"
                                            placeholder="New password"
                                            passwordrules={props.passwordRules}
                                        />
                                    </FormField>

                                    <FormField
                                        label="Confirm password"
                                        htmlFor="password_confirmation"
                                        error={errors.password_confirmation}
                                    >
                                        <PasswordInput
                                            id="password_confirmation"
                                            name="password_confirmation"
                                            value={passwordConfirmation}
                                            onChange={(e) =>
                                                setPasswordConfirmation(e.target.value)
                                            }
                                            autoComplete="new-password"
                                            placeholder="Confirm password"
                                            passwordrules={props.passwordRules}
                                        />
                                    </FormField>
                                </div>

                                <PasswordRequirements
                                    password={password}
                                    passwordConfirmation={passwordConfirmation}
                                    passwordRules={props.passwordRules}
                                    className="bg-muted/25 rounded-md border px-3 py-2"
                                />
                            </SectionCardContent>

                            <SectionCardFooter>
                                <Button
                                    size="sm"
                                    disabled={processing}
                                    className="w-full sm:w-auto"
                                    data-test="update-password-button"
                                >
                                    Save
                                </Button>
                            </SectionCardFooter>
                        </>
                    )}
                </Form>
            </SectionCard>

            <ManageTwoFactor
                canManageTwoFactor={props.canManageTwoFactor}
                requiresConfirmation={props.requiresConfirmation}
                twoFactorEnabled={props.twoFactorEnabled}
            />

            <ManagePasskeys canManagePasskeys={props.canManagePasskeys} passkeys={props.passkeys} />
        </>
    );
}

Security.layout = {
    breadcrumbs: [
        {
            title: 'Security settings',
            href: edit(),
        },
    ],
};
