import ApplicationLogo from '@/Components/ApplicationLogo';
import Dropdown from '@/Components/Dropdown';
import { Link, usePage } from '@inertiajs/react';
import { useState } from 'react';

export default function AuthenticatedLayout({ header, children }) {
    const user = usePage().props.auth.user;
    const [showingNavigationDropdown, setShowingNavigationDropdown] = useState(false);

    const roleBadges = {
        admin: 'bg-zinc-800 text-zinc-300 border-zinc-700',
        trainer: 'bg-yellow-950 text-yellow-300 border-yellow-800/80',
        client: 'bg-emerald-950 text-emerald-300 border-emerald-800/80',
    };

    const linkClasses = (active) =>
        `inline-flex items-center px-3 py-1.5 rounded-md text-xs font-semibold transition ${
            active
                ? 'bg-zinc-800 text-yellow-400 font-bold'
                : 'text-zinc-400 hover:text-zinc-200 hover:bg-zinc-900'
        }`;

    const mobileLinkClasses = (active) =>
        `block w-full ps-3 pe-4 py-2 text-start text-sm font-semibold transition ${
            active
                ? 'bg-zinc-800 text-yellow-400 font-bold border-l-2 border-yellow-400'
                : 'text-zinc-400 hover:text-zinc-200 hover:bg-zinc-900'
        }`;

    return (
        <div className="min-h-screen bg-black text-zinc-100 flex flex-col font-sans selection:bg-yellow-500 selection:text-black">
            {/* Top Navigation */}
            <nav className="border-b border-zinc-800 bg-zinc-950/90 backdrop-blur-sm sticky top-0 z-40">
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div className="flex h-16 justify-between items-center">
                        <div className="flex items-center space-x-6">
                            <Link href="/" className="flex items-center space-x-3">
                                <ApplicationLogo className="w-10 h-10 object-contain rounded" />
                                <div>
                                    <span className="text-sm font-black tracking-tight text-white uppercase block leading-none">
                                        Boiyets <span className="text-yellow-400">Fitness</span>
                                    </span>
                                    <span className="text-[9px] text-red-500 font-bold uppercase tracking-wider">Est. 2024</span>
                                </div>
                            </Link>

                            {/* Desktop Nav Links */}
                            <div className="hidden sm:flex items-center space-x-1">
                                <Link
                                    href={route('dashboard')}
                                    className={linkClasses(route().current('dashboard'))}
                                >
                                    Dashboard
                                </Link>

                                {user.role === 'admin' && (
                                    <>
                                        <Link href={route('admin.users.index')} className={linkClasses(route().current('admin.users.*'))}>
                                            Users
                                        </Link>
                                        <Link href={route('admin.equipment.index')} className={linkClasses(route().current('admin.equipment.*'))}>
                                            Equipment
                                        </Link>
                                        <Link href={route('admin.analytics.index')} className={linkClasses(route().current('admin.analytics.*'))}>
                                            Analytics
                                        </Link>
                                        <Link href={route('admin.audit-logs.index')} className={linkClasses(route().current('admin.audit-logs.*'))}>
                                            Audit Logs
                                        </Link>
                                    </>
                                )}

                                {user.role === 'trainer' && (
                                    <>
                                        <Link href={route('trainer.clients.index')} className={linkClasses(route().current('trainer.clients.*'))}>
                                            Clients
                                        </Link>
                                        <Link href={route('trainer.workout-plans.index')} className={linkClasses(route().current('trainer.workout-plans.*'))}>
                                            Workout Plans
                                        </Link>
                                        <Link href={route('trainer.meal-plans.index')} className={linkClasses(route().current('trainer.meal-plans.*'))}>
                                            Meal Plans
                                        </Link>
                                        <Link href={route('trainer.bookings.index')} className={linkClasses(route().current('trainer.bookings.*'))}>
                                            Bookings
                                        </Link>
                                    </>
                                )}

                                {user.role === 'client' && (
                                    <>
                                        <Link href={route('client.qr-pass')} className={linkClasses(route().current('client.qr-pass'))}>
                                            QR Pass
                                        </Link>
                                        <Link href={route('client.workouts.index')} className={linkClasses(route().current('client.workouts.*'))}>
                                            Workouts
                                        </Link>
                                        <Link href={route('client.progress.index')} className={linkClasses(route().current('client.progress.*'))}>
                                            Progress
                                        </Link>
                                        <Link href={route('client.bookings.index')} className={linkClasses(route().current('client.bookings.*'))}>
                                            Book Coaching
                                        </Link>
                                    </>
                                )}

                                <Link href={route('chat.index')} className={linkClasses(route().current('chat.*'))}>
                                    Messages
                                </Link>
                            </div>
                        </div>

                        {/* User Profile Dropdown */}
                        <div className="hidden sm:flex sm:items-center sm:space-x-3">
                            <span className={`px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider rounded border ${roleBadges[user.role] || 'bg-zinc-800 text-zinc-300'}`}>
                                {user.role}
                            </span>

                            <div className="relative">
                                <Dropdown>
                                    <Dropdown.Trigger>
                                        <button
                                            type="button"
                                            className="inline-flex items-center space-x-2 text-xs font-semibold text-zinc-300 hover:text-white px-2.5 py-1.5 rounded-md hover:bg-zinc-900 transition"
                                        >
                                            <span className="w-6 h-6 rounded-full bg-yellow-400 text-black flex items-center justify-center text-[11px] font-black uppercase">
                                                {user.name.charAt(0)}
                                            </span>
                                            <span>{user.name}</span>
                                            <svg className="h-3 w-3 text-zinc-500" viewBox="0 0 20 20" fill="currentColor">
                                                <path fillRule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clipRule="evenodd" />
                                            </svg>
                                        </button>
                                    </Dropdown.Trigger>

                                    <Dropdown.Content contentClasses="py-1 bg-zinc-900 border border-zinc-800 rounded-lg shadow-2xl text-xs">
                                        <div className="px-3 py-2 border-b border-zinc-800 text-[11px]">
                                            <p className="text-zinc-500">Signed in as</p>
                                            <p className="font-semibold text-zinc-200 truncate">{user.email}</p>
                                        </div>
                                        <Dropdown.Link href={route('profile.edit')} className="text-zinc-300 hover:bg-zinc-800 hover:text-white">
                                            Account Settings
                                        </Dropdown.Link>
                                        <Dropdown.Link href={route('logout')} method="post" as="button" className="text-red-400 hover:bg-zinc-800 hover:text-red-300">
                                            Log Out
                                        </Dropdown.Link>
                                    </Dropdown.Content>
                                </Dropdown>
                            </div>
                        </div>

                        {/* Mobile Hamburger */}
                        <div className="-me-2 flex items-center sm:hidden">
                            <button
                                onClick={() => setShowingNavigationDropdown((prev) => !prev)}
                                className="p-2 rounded-md text-zinc-400 hover:bg-zinc-900 hover:text-zinc-200"
                            >
                                <svg className="h-5 w-5" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                    <path
                                        className={!showingNavigationDropdown ? 'inline-flex' : 'hidden'}
                                        strokeLinecap="round"
                                        strokeLinejoin="round"
                                        strokeWidth="2"
                                        d="M4 6h16M4 12h16M4 18h16"
                                    />
                                    <path
                                        className={showingNavigationDropdown ? 'inline-flex' : 'hidden'}
                                        strokeLinecap="round"
                                        strokeLinejoin="round"
                                        strokeWidth="2"
                                        d="M6 18L18 6M6 6l12 12"
                                    />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                {/* Mobile Drawer */}
                <div className={(showingNavigationDropdown ? 'block' : 'hidden') + ' sm:hidden border-t border-zinc-800 bg-zinc-950'}>
                    <div className="space-y-0.5 p-2">
                        <Link href={route('dashboard')} className={mobileLinkClasses(route().current('dashboard'))}>
                            Dashboard
                        </Link>

                        {user.role === 'admin' && (
                            <>
                                <Link href={route('admin.users.index')} className={mobileLinkClasses(route().current('admin.users.*'))}>
                                    Users
                                </Link>
                                <Link href={route('admin.equipment.index')} className={mobileLinkClasses(route().current('admin.equipment.*'))}>
                                    Equipment
                                </Link>
                                <Link href={route('admin.analytics.index')} className={mobileLinkClasses(route().current('admin.analytics.*'))}>
                                    Analytics
                                </Link>
                                <Link href={route('admin.audit-logs.index')} className={mobileLinkClasses(route().current('admin.audit-logs.*'))}>
                                    Audit Logs
                                </Link>
                            </>
                        )}

                        {user.role === 'trainer' && (
                            <>
                                <Link href={route('trainer.clients.index')} className={mobileLinkClasses(route().current('trainer.clients.*'))}>
                                    Clients
                                </Link>
                                <Link href={route('trainer.workout-plans.index')} className={mobileLinkClasses(route().current('trainer.workout-plans.*'))}>
                                    Workout Plans
                                </Link>
                                <Link href={route('trainer.meal-plans.index')} className={mobileLinkClasses(route().current('trainer.meal-plans.*'))}>
                                    Meal Plans
                                </Link>
                                <Link href={route('trainer.bookings.index')} className={mobileLinkClasses(route().current('trainer.bookings.*'))}>
                                    Bookings
                                </Link>
                            </>
                        )}

                        {user.role === 'client' && (
                            <>
                                <Link href={route('client.qr-pass')} className={mobileLinkClasses(route().current('client.qr-pass'))}>
                                    QR Pass
                                </Link>
                                <Link href={route('client.workouts.index')} className={mobileLinkClasses(route().current('client.workouts.*'))}>
                                    Workouts
                                </Link>
                                <Link href={route('client.progress.index')} className={mobileLinkClasses(route().current('client.progress.*'))}>
                                    Progress
                                </Link>
                                <Link href={route('client.bookings.index')} className={mobileLinkClasses(route().current('client.bookings.*'))}>
                                    Book Coaching
                                </Link>
                            </>
                        )}

                        <Link href={route('chat.index')} className={mobileLinkClasses(route().current('chat.*'))}>
                            Messages
                        </Link>
                    </div>

                    <div className="border-t border-zinc-800 p-3 flex items-center justify-between">
                        <div>
                            <div className="text-xs font-bold text-white">{user.name}</div>
                            <div className="text-[11px] text-zinc-500">{user.email}</div>
                        </div>
                        <Link
                            method="post"
                            href={route('logout')}
                            as="button"
                            className="px-2.5 py-1 text-xs font-semibold text-red-400 hover:text-red-300"
                        >
                            Log Out
                        </Link>
                    </div>
                </div>
            </nav>

            {/* Header */}
            {header && (
                <header className="border-b border-zinc-800/80 bg-zinc-950/60">
                    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5">
                        {header}
                    </div>
                </header>
            )}

            {/* Main Content */}
            <main className="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
                {children}
            </main>
        </div>
    );
}
