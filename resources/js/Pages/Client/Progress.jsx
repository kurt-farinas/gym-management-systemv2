import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, router } from '@inertiajs/react';
import axios from 'axios';
import { useState } from 'react';

export default function Progress({ workoutLogs, nutritionLogs, bodyLogs }) {
    const [activeTab, setActiveTab] = useState('workout');

    // Workout Form
    const [workoutTitle, setWorkoutTitle] = useState('');
    const [workoutDuration, setWorkoutDuration] = useState('45');

    // Nutrition Form
    const [mealName, setMealName] = useState('');
    const [calories, setCalories] = useState('400');
    const [protein, setProtein] = useState('30');

    // Body Form
    const [weight, setWeight] = useState('');
    const [bodyFat, setBodyFat] = useState('');

    const handleLogWorkout = async (e) => {
        e.preventDefault();
        try {
            await axios.post('/api/logs/workouts', {
                title: workoutTitle,
                duration_minutes: parseInt(workoutDuration),
                performed_at: new Date().toISOString(),
            });
            setWorkoutTitle('');
            router.reload({ preserveScroll: true });
        } catch (err) {
            alert('Failed to log workout.');
        }
    };

    const handleLogNutrition = async (e) => {
        e.preventDefault();
        try {
            await axios.post('/api/logs/nutrition', {
                meal_name: mealName,
                calories: parseInt(calories),
                protein_grams: parseFloat(protein),
                consumed_at: new Date().toISOString(),
            });
            setMealName('');
            router.reload({ preserveScroll: true });
        } catch (err) {
            alert('Failed to log nutrition.');
        }
    };

    const handleLogBody = async (e) => {
        e.preventDefault();
        try {
            await axios.post('/api/logs/body-progress', {
                weight_kg: weight ? parseFloat(weight) : null,
                body_fat_percentage: bodyFat ? parseFloat(bodyFat) : null,
                recorded_date: new Date().toISOString().split('T')[0],
            });
            setWeight('');
            setBodyFat('');
            router.reload({ preserveScroll: true });
        } catch (err) {
            alert('Failed to log body measurements.');
        }
    };

    return (
        <AuthenticatedLayout
            header={
                <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h1 className="text-2xl font-black text-white tracking-tight font-display uppercase">
                            Fitness & Body Progress Tracker
                        </h1>
                        <p className="text-xs text-zinc-400 mt-1">Track daily workouts, nutrition intake, and body recomposition metrics</p>
                    </div>
                </div>
            }
        >
            <Head title="Progress Tracker" />

            <div className="space-y-6 animate-fade-in-up">
                {/* Tab Navigation */}
                <nav className="flex bg-zinc-900 border border-zinc-800 rounded-2xl p-1.5 gap-2 max-w-md shadow-lg" aria-label="Progress Tabs">
                    <button
                        onClick={() => setActiveTab('workout')}
                        className={`flex-1 py-2.5 text-xs font-bold rounded-xl transition-all duration-150 ${
                            activeTab === 'workout'
                                ? 'bg-yellow-400 text-black shadow-md shadow-yellow-400/20 scale-[1.02]'
                                : 'text-zinc-400 hover:text-white hover:bg-zinc-800/60'
                        }`}
                    >
                        Workouts
                    </button>
                    <button
                        onClick={() => setActiveTab('nutrition')}
                        className={`flex-1 py-2.5 text-xs font-bold rounded-xl transition-all duration-150 ${
                            activeTab === 'nutrition'
                                ? 'bg-yellow-400 text-black shadow-md shadow-yellow-400/20 scale-[1.02]'
                                : 'text-zinc-400 hover:text-white hover:bg-zinc-800/60'
                        }`}
                    >
                        Nutrition
                    </button>
                    <button
                        onClick={() => setActiveTab('body')}
                        className={`flex-1 py-2.5 text-xs font-bold rounded-xl transition-all duration-150 ${
                            activeTab === 'body'
                                ? 'bg-yellow-400 text-black shadow-md shadow-yellow-400/20 scale-[1.02]'
                                : 'text-zinc-400 hover:text-white hover:bg-zinc-800/60'
                        }`}
                    >
                        Body Stats
                    </button>
                </nav>

                {/* Workout Tab Content */}
                {activeTab === 'workout' && (
                    <section className="grid grid-cols-1 lg:grid-cols-3 gap-6 animate-fade-in-up">
                        <form onSubmit={handleLogWorkout} className="bg-zinc-900 p-6 rounded-2xl border border-zinc-800 shadow-xl space-y-4">
                            <header className="border-b border-zinc-800 pb-3">
                                <h2 className="text-xs font-bold text-white uppercase tracking-wider font-display">Log Workout Session</h2>
                            </header>
                            <div>
                                <label htmlFor="w_title" className="block text-xs font-semibold text-zinc-300 mb-1">Workout Name</label>
                                <input
                                    id="w_title"
                                    type="text"
                                    required
                                    value={workoutTitle}
                                    onChange={(e) => setWorkoutTitle(e.target.value)}
                                    placeholder="e.g. Heavy Leg Day & Hamstrings"
                                    className="w-full bg-zinc-950 border border-zinc-700 text-white rounded-xl px-3.5 py-2.5 text-xs focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 placeholder-zinc-500"
                                />
                            </div>
                            <div>
                                <label htmlFor="w_dur" className="block text-xs font-semibold text-zinc-300 mb-1">Duration (minutes)</label>
                                <input
                                    id="w_dur"
                                    type="number"
                                    required
                                    value={workoutDuration}
                                    onChange={(e) => setWorkoutDuration(e.target.value)}
                                    className="w-full bg-zinc-950 border border-zinc-700 text-white rounded-xl px-3.5 py-2.5 text-xs focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500"
                                />
                            </div>
                            <button
                                type="submit"
                                className="w-full py-3 bg-yellow-400 hover:bg-yellow-300 active:scale-[0.98] text-black font-bold text-xs uppercase tracking-wider rounded-xl transition shadow-md shadow-yellow-400/20"
                            >
                                Save Workout Log
                            </button>
                        </form>

                        <div className="lg:col-span-2 bg-zinc-900 p-6 rounded-2xl border border-zinc-800 shadow-xl space-y-3">
                            <header className="border-b border-zinc-800 pb-3">
                                <h2 className="text-xs font-bold text-white uppercase tracking-wider font-display">Recent Workout History</h2>
                            </header>
                            <div className="divide-y divide-zinc-800/80 text-xs">
                                {workoutLogs.length === 0 ? (
                                    <div className="text-zinc-500 py-8 text-center">No workout logs recorded yet.</div>
                                ) : (
                                    workoutLogs.map((log) => (
                                        <div key={log.id} className="py-3.5 flex justify-between items-center hover:bg-zinc-850/40 px-2 rounded-lg transition">
                                            <div>
                                                <div className="font-bold text-white text-sm">{log.title}</div>
                                                <div className="text-[11px] text-zinc-500 font-mono mt-0.5">{log.performed_at}</div>
                                            </div>
                                            <span className="text-yellow-400 font-bold font-mono text-sm">{log.duration_minutes} mins</span>
                                        </div>
                                    ))
                                )}
                            </div>
                        </div>
                    </section>
                )}

                {/* Nutrition Tab Content */}
                {activeTab === 'nutrition' && (
                    <section className="grid grid-cols-1 lg:grid-cols-3 gap-6 animate-fade-in-up">
                        <form onSubmit={handleLogNutrition} className="bg-zinc-900 p-6 rounded-2xl border border-zinc-800 shadow-xl space-y-4">
                            <header className="border-b border-zinc-800 pb-3">
                                <h2 className="text-xs font-bold text-white uppercase tracking-wider font-display">Log Meal Intake</h2>
                            </header>
                            <div>
                                <label htmlFor="n_meal" className="block text-xs font-semibold text-zinc-300 mb-1">Meal Description</label>
                                <input
                                    id="n_meal"
                                    type="text"
                                    required
                                    value={mealName}
                                    onChange={(e) => setMealName(e.target.value)}
                                    placeholder="e.g. 200g Grilled chicken breast & 1 cup brown rice"
                                    className="w-full bg-zinc-950 border border-zinc-700 text-white rounded-xl px-3.5 py-2.5 text-xs focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 placeholder-zinc-500"
                                />
                            </div>
                            <div className="grid grid-cols-2 gap-3">
                                <div>
                                    <label htmlFor="n_cal" className="block text-xs font-semibold text-zinc-300 mb-1">Calories (kcal)</label>
                                    <input
                                        id="n_cal"
                                        type="number"
                                        required
                                        value={calories}
                                        onChange={(e) => setCalories(e.target.value)}
                                        className="w-full bg-zinc-950 border border-zinc-700 text-white rounded-xl px-3.5 py-2.5 text-xs focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500"
                                    />
                                </div>
                                <div>
                                    <label htmlFor="n_pro" className="block text-xs font-semibold text-zinc-300 mb-1">Protein (g)</label>
                                    <input
                                        id="n_pro"
                                        type="number"
                                        value={protein}
                                        onChange={(e) => setProtein(e.target.value)}
                                        className="w-full bg-zinc-950 border border-zinc-700 text-white rounded-xl px-3.5 py-2.5 text-xs focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500"
                                    />
                                </div>
                            </div>
                            <button
                                type="submit"
                                className="w-full py-3 bg-yellow-400 hover:bg-yellow-300 active:scale-[0.98] text-black font-bold text-xs uppercase tracking-wider rounded-xl transition shadow-md shadow-yellow-400/20"
                            >
                                Save Nutrition Log
                            </button>
                        </form>

                        <div className="lg:col-span-2 bg-zinc-900 p-6 rounded-2xl border border-zinc-800 shadow-xl space-y-3">
                            <header className="border-b border-zinc-800 pb-3">
                                <h2 className="text-xs font-bold text-white uppercase tracking-wider font-display">Recent Nutrition History</h2>
                            </header>
                            <div className="divide-y divide-zinc-800/80 text-xs">
                                {nutritionLogs.length === 0 ? (
                                    <div className="text-zinc-500 py-8 text-center">No nutrition logs recorded yet.</div>
                                ) : (
                                    nutritionLogs.map((log) => (
                                        <div key={log.id} className="py-3.5 flex justify-between items-center hover:bg-zinc-850/40 px-2 rounded-lg transition">
                                            <div>
                                                <div className="font-bold text-white text-sm">{log.meal_name}</div>
                                                <div className="text-[11px] text-zinc-500 font-mono mt-0.5">{log.consumed_at}</div>
                                            </div>
                                            <div className="text-right font-mono">
                                                <span className="text-yellow-400 font-bold block">{log.calories} kcal</span>
                                                <span className="text-zinc-400 text-[11px]">{log.protein_grams}g protein</span>
                                            </div>
                                        </div>
                                    ))
                                )}
                            </div>
                        </div>
                    </section>
                )}

                {/* Body Tab Content */}
                {activeTab === 'body' && (
                    <section className="grid grid-cols-1 lg:grid-cols-3 gap-6 animate-fade-in-up">
                        <form onSubmit={handleLogBody} className="bg-zinc-900 p-6 rounded-2xl border border-zinc-800 shadow-xl space-y-4">
                            <header className="border-b border-zinc-800 pb-3">
                                <h2 className="text-xs font-bold text-white uppercase tracking-wider font-display">Record Body Metrics</h2>
                            </header>
                            <div>
                                <label htmlFor="b_weight" className="block text-xs font-semibold text-zinc-300 mb-1">Body Weight (kg)</label>
                                <input
                                    id="b_weight"
                                    type="number"
                                    step="0.1"
                                    value={weight}
                                    onChange={(e) => setWeight(e.target.value)}
                                    placeholder="e.g. 78.5"
                                    className="w-full bg-zinc-950 border border-zinc-700 text-white rounded-xl px-3.5 py-2.5 text-xs focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 placeholder-zinc-500"
                                />
                            </div>
                            <div>
                                <label htmlFor="b_fat" className="block text-xs font-semibold text-zinc-300 mb-1">Body Fat (%)</label>
                                <input
                                    id="b_fat"
                                    type="number"
                                    step="0.1"
                                    value={bodyFat}
                                    onChange={(e) => setBodyFat(e.target.value)}
                                    placeholder="e.g. 14.5"
                                    className="w-full bg-zinc-950 border border-zinc-700 text-white rounded-xl px-3.5 py-2.5 text-xs focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 placeholder-zinc-500"
                                />
                            </div>
                            <button
                                type="submit"
                                className="w-full py-3 bg-yellow-400 hover:bg-yellow-300 active:scale-[0.98] text-black font-bold text-xs uppercase tracking-wider rounded-xl transition shadow-md shadow-yellow-400/20"
                            >
                                Save Body Entry
                            </button>
                        </form>

                        <div className="lg:col-span-2 bg-zinc-900 p-6 rounded-2xl border border-zinc-800 shadow-xl space-y-3">
                            <header className="border-b border-zinc-800 pb-3">
                                <h2 className="text-xs font-bold text-white uppercase tracking-wider font-display">Body Measurement History</h2>
                            </header>
                            <div className="divide-y divide-zinc-800/80 text-xs">
                                {bodyLogs.length === 0 ? (
                                    <div className="text-zinc-500 py-8 text-center">No measurement entries recorded yet.</div>
                                ) : (
                                    bodyLogs.map((log) => (
                                        <div key={log.id} className="py-3.5 flex justify-between items-center hover:bg-zinc-850/40 px-2 rounded-lg transition">
                                            <div>
                                                <div className="font-bold text-white text-sm">{log.recorded_date}</div>
                                                <div className="text-[11px] text-zinc-500 font-mono">Progress Snapshot</div>
                                            </div>
                                            <div className="text-right font-mono">
                                                <span className="text-yellow-400 font-bold block">{log.weight_kg ? `${log.weight_kg} kg` : '—'}</span>
                                                {log.body_fat_percentage && <span className="text-zinc-400 text-[11px]">{log.body_fat_percentage}% fat</span>}
                                            </div>
                                        </div>
                                    ))
                                )}
                            </div>
                        </div>
                    </section>
                )}
            </div>
        </AuthenticatedLayout>
    );
}
