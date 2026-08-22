import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, router } from '@inertiajs/react';
import axios from 'axios';
import { useState } from 'react';

export default function Index({ plans, meals, clients }) {
    const [isCreateOpen, setIsCreateOpen] = useState(false);
    const [title, setTitle] = useState('');
    const [assignedClientId, setAssignedClientId] = useState('');
    const [targetCalories, setTargetCalories] = useState('2200');
    const [selectedMeals, setSelectedMeals] = useState([
        { meal_id: meals[0]?.id || '', day_of_week: 'monday', meal_time: 'breakfast', portion_multiplier: 1.0 },
    ]);

    const addMealRow = () => {
        setSelectedMeals([
            ...selectedMeals,
            { meal_id: meals[0]?.id || '', day_of_week: 'monday', meal_time: 'lunch', portion_multiplier: 1.0 },
        ]);
    };

    const updateMealRow = (index, field, value) => {
        const updated = [...selectedMeals];
        updated[index][field] = value;
        setSelectedMeals(updated);
    };

    const removeMealRow = (index) => {
        if (selectedMeals.length > 1) {
            setSelectedMeals(selectedMeals.filter((_, i) => i !== index));
        }
    };

    const handleCreate = async (e) => {
        e.preventDefault();
        try {
            await axios.post('/api/meal-plans', {
                title,
                assigned_client_id: assignedClientId || null,
                target_daily_calories: parseInt(targetCalories),
                items: selectedMeals.map((m) => ({
                    ...m,
                    portion_multiplier: parseFloat(m.portion_multiplier),
                })),
            });
            setIsCreateOpen(false);
            setTitle('');
            router.reload({ preserveScroll: true });
        } catch (err) {
            alert(err.response?.data?.message || 'Failed to create meal plan.');
        }
    };

    return (
        <AuthenticatedLayout
            header={
                <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h1 className="text-xl font-bold text-white tracking-tight font-display">
                            Normalized Meal Plan Builder
                        </h1>
                        <p className="text-xs text-zinc-400 mt-0.5">Macro target assignment and portion-controlled meal planning</p>
                    </div>
                    <button
                        onClick={() => setIsCreateOpen(!isCreateOpen)}
                        className="px-4 py-2 bg-yellow-400 hover:bg-yellow-300 text-black rounded-lg text-xs font-bold uppercase tracking-wider transition shadow-lg shadow-yellow-400/20"
                    >
                        {isCreateOpen ? 'Cancel' : '+ New Meal Plan'}
                    </button>
                </div>
            }
        >
            <Head title="Meal Plans" />

            <div className="space-y-6">
                {isCreateOpen && (
                    <form onSubmit={handleCreate} className="bg-zinc-900 p-6 sm:p-8 rounded-2xl border border-zinc-800 shadow-xl space-y-6">
                        <h3 className="text-sm font-bold text-white uppercase tracking-wider">Configure New Nutrition Plan</h3>
                        <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label htmlFor="meal_title" className="block text-xs font-semibold text-zinc-300">Plan Title *</label>
                                <input
                                    id="meal_title"
                                    type="text"
                                    required
                                    value={title}
                                    onChange={(e) => setTitle(e.target.value)}
                                    className="mt-1 block w-full bg-zinc-950 border border-zinc-700 text-white rounded-lg px-3 py-2 text-xs focus:ring-yellow-400 focus:border-yellow-400"
                                    placeholder="e.g. Lean Muscle 2400 kcal"
                                />
                            </div>
                            <div>
                                <label htmlFor="meal_client" className="block text-xs font-semibold text-zinc-300">Assign to Client</label>
                                <select
                                    id="meal_client"
                                    value={assignedClientId}
                                    onChange={(e) => setAssignedClientId(e.target.value)}
                                    className="mt-1 block w-full bg-zinc-950 border border-zinc-700 text-white rounded-lg px-3 py-2 text-xs focus:ring-yellow-400 focus:border-yellow-400"
                                >
                                    <option value="">General Plan (Template)</option>
                                    {clients.map((c) => (
                                        <option key={c.id} value={c.id}>{c.name}</option>
                                    ))}
                                </select>
                            </div>
                            <div>
                                <label htmlFor="meal_cals" className="block text-xs font-semibold text-zinc-300">Target Calories (kcal/day)</label>
                                <input
                                    id="meal_cals"
                                    type="number"
                                    value={targetCalories}
                                    onChange={(e) => setTargetCalories(e.target.value)}
                                    className="mt-1 block w-full bg-zinc-950 border border-zinc-700 text-white rounded-lg px-3 py-2 text-xs focus:ring-yellow-400 focus:border-yellow-400"
                                />
                            </div>
                        </div>

                        {/* Meals Table */}
                        <div className="border-t border-zinc-800 pt-4 space-y-3">
                            <div className="flex justify-between items-center">
                                <h4 className="text-xs font-bold text-white uppercase tracking-wider">Scheduled Daily Meals</h4>
                                <button
                                    type="button"
                                    onClick={addMealRow}
                                    className="text-xs font-bold text-yellow-400 hover:text-yellow-300"
                                >
                                    + Add Meal Row
                                </button>
                            </div>

                            <div className="space-y-2">
                                {selectedMeals.map((row, idx) => (
                                    <div key={idx} className="flex flex-wrap gap-2 items-center bg-zinc-950 p-3 rounded-xl border border-zinc-800">
                                        <select
                                            value={row.meal_id}
                                            onChange={(e) => updateMealRow(idx, 'meal_id', e.target.value)}
                                            className="bg-zinc-900 border border-zinc-700 text-white text-xs rounded-lg flex-1 py-1.5 focus:ring-yellow-400"
                                        >
                                            {meals.map((m) => (
                                                <option key={m.id} value={m.id}>{m.name} ({m.calories} kcal)</option>
                                            ))}
                                        </select>
                                        <select
                                            value={row.day_of_week}
                                            onChange={(e) => updateMealRow(idx, 'day_of_week', e.target.value)}
                                            className="bg-zinc-900 border border-zinc-700 text-white text-xs rounded-lg py-1.5 focus:ring-yellow-400"
                                        >
                                            <option value="monday">Monday</option>
                                            <option value="tuesday">Tuesday</option>
                                            <option value="wednesday">Wednesday</option>
                                            <option value="thursday">Thursday</option>
                                            <option value="friday">Friday</option>
                                            <option value="saturday">Saturday</option>
                                            <option value="sunday">Sunday</option>
                                        </select>
                                        <select
                                            value={row.meal_time}
                                            onChange={(e) => updateMealRow(idx, 'meal_time', e.target.value)}
                                            className="bg-zinc-900 border border-zinc-700 text-white text-xs rounded-lg py-1.5 capitalize focus:ring-yellow-400"
                                        >
                                            <option value="breakfast">Breakfast</option>
                                            <option value="lunch">Lunch</option>
                                            <option value="dinner">Dinner</option>
                                            <option value="snack_1">Snack</option>
                                            <option value="pre_workout">Pre Workout</option>
                                            <option value="post_workout">Post Workout</option>
                                        </select>
                                        <input
                                            type="number"
                                            step="0.1"
                                            min="0.1"
                                            value={row.portion_multiplier}
                                            placeholder="Portion"
                                            onChange={(e) => updateMealRow(idx, 'portion_multiplier', e.target.value)}
                                            className="w-20 bg-zinc-900 border border-zinc-700 text-white text-xs rounded-lg py-1.5 focus:ring-yellow-400"
                                        />
                                        <button
                                            type="button"
                                            onClick={() => removeMealRow(idx)}
                                            className="text-red-400 hover:text-red-300 font-bold px-2"
                                        >
                                            ✕
                                        </button>
                                    </div>
                                ))}
                            </div>
                        </div>

                        <div className="flex justify-end pt-2">
                            <button
                                type="submit"
                                className="px-6 py-2 bg-yellow-400 hover:bg-yellow-300 text-black font-bold text-xs uppercase tracking-wider rounded-lg transition shadow-md shadow-yellow-400/20"
                            >
                                Save Meal Plan
                            </button>
                        </div>
                    </form>
                )}

                {/* Plans Grid */}
                <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {plans.data.length === 0 ? (
                        <div className="col-span-2 bg-zinc-900 p-8 rounded-2xl border border-zinc-800 text-center text-zinc-500 text-xs">
                            No meal plans created yet. Click "+ New Meal Plan" above.
                        </div>
                    ) : (
                        plans.data.map((plan) => (
                            <div key={plan.id} className="bg-zinc-900 p-6 rounded-2xl border border-zinc-800 shadow-xl space-y-4">
                                <div className="flex justify-between items-start">
                                    <div>
                                        <h3 className="font-bold text-base text-white font-display">{plan.title}</h3>
                                        <span className="text-xs text-zinc-400">
                                            Assigned to: <span className="text-zinc-200 font-semibold">{plan.assigned_client ? plan.assigned_client.name : 'Template'}</span>
                                        </span>
                                    </div>
                                    <span className="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-emerald-950 text-emerald-300 border border-emerald-800/80">
                                        {plan.target_daily_calories} kcal/day
                                    </span>
                                </div>
                                <div className="divide-y divide-zinc-800/80 text-xs">
                                    {plan.items?.map((item) => (
                                        <div key={item.id} className="py-2.5 flex justify-between items-center">
                                            <span className="font-semibold text-zinc-200">{item.meal?.name}</span>
                                            <span className="text-zinc-400 capitalize">{item.day_of_week} • {item.meal_time.replace('_', ' ')} (×{item.portion_multiplier})</span>
                                        </div>
                                    ))}
                                </div>
                            </div>
                        ))
                    )}
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
