import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head } from '@inertiajs/react';
import DeleteUserForm from './Partials/DeleteUserForm';
import UpdatePasswordForm from './Partials/UpdatePasswordForm';
import UpdateProfileInformationForm from './Partials/UpdateProfileInformationForm';

export default function Edit({ mustVerifyEmail, status }) {
    return (
        <AuthenticatedLayout
            header={
                <div className="flex items-center justify-between">
                    <div>
                        <h1 className="text-xl font-bold text-white tracking-tight font-display">
                            Account Profile & Security
                        </h1>
                        <p className="text-xs text-zinc-400 mt-0.5">Manage credentials, personal details, and account security</p>
                    </div>
                </div>
            }
        >
            <Head title="Profile Settings" />

            <div className="max-w-4xl mx-auto space-y-6">
                <div className="bg-zinc-900 p-6 sm:p-8 rounded-2xl border border-zinc-800 shadow-xl">
                    <UpdateProfileInformationForm
                        mustVerifyEmail={mustVerifyEmail}
                        status={status}
                        className="max-w-xl"
                    />
                </div>

                <div className="bg-zinc-900 p-6 sm:p-8 rounded-2xl border border-zinc-800 shadow-xl">
                    <UpdatePasswordForm className="max-w-xl" />
                </div>

                <div className="bg-zinc-900 p-6 sm:p-8 rounded-2xl border border-zinc-800 shadow-xl">
                    <DeleteUserForm className="max-w-xl" />
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
