import { Form, Head } from '@inertiajs/react';
import { useState } from 'react';
import { FormField } from '@/components/forms/form-field';
import PasswordInput from '@/components/password-input';
import PasswordRequirements, {
    arePasswordRequirementsMet,
} from '@/components/password-requirements';
import TextLink from '@/components/text-link';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Spinner } from '@/components/ui/spinner';
import { login } from '@/routes';
import { store } from '@/routes/register';

type Props = {
    passwordRules: string;
};

export default function Register({ passwordRules }: Props) {
    const [password, setPassword] = useState('');
    const [passwordConfirmation, setPasswordConfirmation] = useState('');
    const isPasswordValid = arePasswordRequirementsMet(
        password,
        passwordRules,
        passwordConfirmation,
    );

    return (
        <>
            <Head title="Register" />
            <Form
                {...store.form()}
                resetOnSuccess={['password', 'password_confirmation']}
                onSuccess={() => {
                    setPassword('');
                    setPasswordConfirmation('');
                }}
                disableWhileProcessing
                className="flex flex-col gap-3"
            >
                {({ processing, errors }) => (
                    <>
                        <div className="grid gap-3">
                            <FormField label="Name" htmlFor="name" error={errors.name}>
                                <Input
                                    id="name"
                                    type="text"
                                    required
                                    autoFocus
                                    autoComplete="name"
                                    name="name"
                                    placeholder="Full name"
                                />
                            </FormField>

                            <FormField label="Email address" htmlFor="email" error={errors.email}>
                                <Input
                                    id="email"
                                    type="email"
                                    required
                                    autoComplete="email"
                                    name="email"
                                    placeholder="email@example.com"
                                />
                            </FormField>

                            <FormField label="Password" htmlFor="password">
                                <PasswordInput
                                    id="password"
                                    required
                                    value={password}
                                    onChange={(e) => setPassword(e.target.value)}
                                    autoComplete="new-password"
                                    name="password"
                                    placeholder="Password"
                                    passwordrules={passwordRules}
                                    aria-invalid={
                                        (password.length > 0 && !isPasswordValid) ||
                                        Boolean(errors.password) ||
                                        undefined
                                    }
                                />
                            </FormField>

                            <FormField label="Confirm password" htmlFor="password_confirmation">
                                <PasswordInput
                                    id="password_confirmation"
                                    required
                                    value={passwordConfirmation}
                                    onChange={(e) => setPasswordConfirmation(e.target.value)}
                                    autoComplete="new-password"
                                    name="password_confirmation"
                                    placeholder="Confirm password"
                                    passwordrules={passwordRules}
                                    aria-invalid={
                                        (passwordConfirmation.length > 0 &&
                                            password !== passwordConfirmation) ||
                                        Boolean(errors.password_confirmation) ||
                                        undefined
                                    }
                                />
                            </FormField>

                            <PasswordRequirements
                                password={password}
                                passwordConfirmation={passwordConfirmation}
                                passwordRules={passwordRules}
                                showErrors={Boolean(
                                    errors.password || errors.password_confirmation,
                                )}
                                className="bg-muted/25 rounded-md border px-3 py-2 sm:grid-cols-2 lg:grid-cols-2"
                            />

                            <Button
                                type="submit"
                                className="w-full"
                                disabled={processing || !isPasswordValid}
                                data-test="register-user-button"
                            >
                                {processing && <Spinner />}
                                Create account
                            </Button>
                        </div>

                        <div className="text-muted-foreground text-center text-xs">
                            Already have an account? <TextLink href={login()}>Log in</TextLink>
                        </div>
                    </>
                )}
            </Form>
        </>
    );
}

Register.layout = {
    title: 'Create an account',
    description: 'Enter your details below to create your account',
};
