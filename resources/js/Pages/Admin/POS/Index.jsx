import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, router } from '@inertiajs/react';
import axios from 'axios';
import { useState } from 'react';

export default function Index({ products, recentSales }) {
    const [cart, setCart] = useState([]);
    const [search, setSearch] = useState('');
    const [category, setCategory] = useState('');
    const [loading, setLoading] = useState(false);
    const [message, setMessage] = useState(null);
    const [error, setError] = useState(null);

    const categories = Array.from(new Set(products.map((p) => p.category)));

    const filteredProducts = products.filter((p) => {
        const matchesSearch = p.name.toLowerCase().includes(search.toLowerCase()) || p.sku.toLowerCase().includes(search.toLowerCase());
        const matchesCategory = !category || p.category === category;
        return matchesSearch && matchesCategory;
    });

    const addToCart = (product) => {
        if (product.stock_quantity <= 0) return;
        const existing = cart.find((i) => i.id === product.id);
        if (existing) {
            if (existing.quantity >= product.stock_quantity) {
                setError(`Cannot add more than available stock (${product.stock_quantity})`);
                return;
            }
            setCart(cart.map((i) => (i.id === product.id ? { ...i, quantity: i.quantity + 1 } : i)));
        } else {
            setCart([...cart, { ...product, quantity: 1 }]);
        }
        setError(null);
    };

    const updateQuantity = (productId, delta) => {
        const product = products.find((p) => p.id === productId);
        setCart(
            cart
                .map((item) => {
                    if (item.id === productId) {
                        const newQty = item.quantity + delta;
                        if (newQty > product.stock_quantity) {
                            setError(`Maximum available stock is ${product.stock_quantity}`);
                            return item;
                        }
                        return newQty > 0 ? { ...item, quantity: newQty } : null;
                    }
                    return item;
                })
                .filter(Boolean)
            );
        setError(null);
    };

    const removeFromCart = (productId) => {
        setCart(cart.filter((i) => i.id !== productId));
    };

    const totalAmount = cart.reduce((sum, item) => sum + item.selling_price * item.quantity, 0);

    const handleCheckout = async () => {
        if (cart.length === 0) return;
        setLoading(true);
        setError(null);
        setMessage(null);

        try {
            const payload = {
                items: cart.map((i) => ({ product_id: i.id, quantity: i.quantity })),
            };
            const res = await axios.post('/api/pos/sales', payload);
            setMessage(`Sale completed! Invoice: ${res.data.sale.invoice_number} ($${parseFloat(res.data.sale.total_amount).toFixed(2)})`);
            setCart([]);
            router.reload({ preserveScroll: true });
        } catch (err) {
            setError(err.response?.data?.message || 'Failed to complete sale. Check stock levels.');
        } finally {
            setLoading(false);
        }
    };

    const handleVoid = async (saleId) => {
        const reason = prompt('Enter reason for voiding this sale:');
        if (!reason) return;

        try {
            await axios.post(`/api/pos/sales/${saleId}/void`, { void_reason: reason });
            alert('Sale voided successfully. Stock restored.');
            router.reload({ preserveScroll: true });
        } catch (err) {
            alert(err.response?.data?.message || 'Failed to void sale.');
        }
    };

    return (
        <AuthenticatedLayout
            header={
                <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h1 className="text-2xl font-black text-white tracking-tight font-display uppercase">
                            Point of Sale (POS) Cash Register
                        </h1>
                        <p className="text-xs text-zinc-400 mt-1">Atomic inventory management, real-time stock deduction, and cash receipting</p>
                    </div>
                </div>
            }
        >
            <Head title="POS Register" />

            <div className="space-y-6 animate-fade-in-up">
                {message && (
                    <div className="rounded-xl bg-emerald-950/80 p-4 text-emerald-300 border border-emerald-800 text-xs font-semibold flex items-center gap-2 animate-fade-in-up">
                        <svg className="w-4 h-4 text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2.5}><path strokeLinecap="round" strokeLinejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                        <span>{message}</span>
                    </div>
                )}
                {error && (
                    <div className="rounded-xl bg-red-950/80 p-4 text-red-300 border border-red-800 text-xs font-semibold flex items-center gap-2 animate-fade-in-up">
                        <svg className="w-4 h-4 text-red-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2.5}><path strokeLinecap="round" strokeLinejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                        <span>{error}</span>
                    </div>
                )}

                <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    {/* Product Catalog Section */}
                    <section className="lg:col-span-2 space-y-4">
                        <div className="bg-zinc-900 p-4 rounded-2xl border border-zinc-800 flex gap-3 shadow-lg">
                            <div className="relative flex-1">
                                <input
                                    type="text"
                                    placeholder="Search products by name or SKU..."
                                    value={search}
                                    onChange={(e) => setSearch(e.target.value)}
                                    className="w-full bg-zinc-950 border border-zinc-700 text-white rounded-xl px-3.5 py-2.5 text-xs focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 placeholder-zinc-500"
                                />
                            </div>
                            <select
                                value={category}
                                onChange={(e) => setCategory(e.target.value)}
                                className="bg-zinc-950 border border-zinc-700 text-white rounded-xl px-3.5 py-2.5 text-xs focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500"
                            >
                                <option value="">All Categories</option>
                                {categories.map((cat) => (
                                    <option key={cat} value={cat}>{cat}</option>
                                ))}
                            </select>
                        </div>

                        <div className="grid grid-cols-2 sm:grid-cols-3 gap-4">
                            {filteredProducts.map((p) => {
                                const isOutOfStock = p.stock_quantity <= 0;
                                const isLowStock = p.stock_quantity > 0 && p.stock_quantity <= p.low_stock_threshold;
                                return (
                                    <button
                                        key={p.id}
                                        disabled={isOutOfStock}
                                        onClick={() => addToCart(p)}
                                        className={`p-4 bg-zinc-900 rounded-2xl text-left flex flex-col justify-between border transition-all duration-200 ${
                                            isOutOfStock
                                                ? 'opacity-40 cursor-not-allowed border-zinc-800'
                                                : 'hover:border-yellow-400/60 hover:bg-zinc-850 active:scale-[0.98] cursor-pointer border-zinc-800 shadow-md hover:shadow-xl'
                                        }`}
                                    >
                                        <div>
                                            <div className="font-bold text-white text-xs leading-snug">{p.name}</div>
                                            <div className="text-[10px] text-zinc-400 mt-1 font-mono">{p.sku} • {p.category}</div>
                                        </div>
                                        <div className="mt-4 flex justify-between items-end">
                                            <span className="font-black text-yellow-400 text-base font-display">${parseFloat(p.selling_price).toFixed(2)}</span>
                                            <span className={`text-[10px] px-2 py-0.5 rounded-lg font-bold uppercase tracking-wider ${
                                                isOutOfStock ? 'bg-red-950 text-red-300 border border-red-800' :
                                                isLowStock ? 'bg-yellow-950 text-yellow-300 border border-yellow-800' :
                                                'bg-emerald-950 text-emerald-300 border border-emerald-800'
                                            }`}>
                                                {isOutOfStock ? 'Out' : `${p.stock_quantity} left`}
                                            </span>
                                        </div>
                                    </button>
                                );
                            })}
                        </div>
                    </section>

                    {/* Cart & Cash Checkout Aside */}
                    <aside className="bg-zinc-900 p-6 rounded-2xl border border-zinc-800 space-y-6 flex flex-col justify-between h-fit shadow-2xl">
                        <div>
                            <header className="border-b border-zinc-800 pb-3 flex items-center justify-between">
                                <h2 className="text-xs font-bold text-white uppercase tracking-wider font-display">
                                    Current Sale (Cash Only)
                                </h2>
                                <span className="text-[11px] text-yellow-400 font-mono font-bold">{cart.length} items</span>
                            </header>

                            {cart.length === 0 ? (
                                <div className="py-12 text-center text-xs text-zinc-500">
                                    Cart is empty. Click any item on the left to add.
                                </div>
                            ) : (
                                <div className="divide-y divide-zinc-800 max-h-80 overflow-y-auto mt-2 space-y-1">
                                    {cart.map((item) => (
                                        <div key={item.id} className="py-3 flex justify-between items-center text-xs animate-fade-in-up">
                                            <div className="flex-1 pr-2">
                                                <div className="font-bold text-white leading-tight">{item.name}</div>
                                                <div className="text-[11px] text-zinc-400 font-mono mt-0.5">${parseFloat(item.selling_price).toFixed(2)} each</div>
                                            </div>
                                            <div className="flex items-center space-x-1.5 shrink-0">
                                                <button
                                                    onClick={() => updateQuantity(item.id, -1)}
                                                    className="w-6 h-6 rounded-lg bg-zinc-800 hover:bg-zinc-700 active:scale-95 text-white font-bold flex items-center justify-center transition"
                                                >
                                                    -
                                                </button>
                                                <span className="font-mono font-bold text-white w-6 text-center">{item.quantity}</span>
                                                <button
                                                    onClick={() => updateQuantity(item.id, 1)}
                                                    className="w-6 h-6 rounded-lg bg-zinc-800 hover:bg-zinc-700 active:scale-95 text-white font-bold flex items-center justify-center transition"
                                                >
                                                    +
                                                </button>
                                                <button
                                                    onClick={() => removeFromCart(item.id)}
                                                    className="text-red-400 hover:text-red-300 active:scale-90 font-bold p-1 transition"
                                                    title="Remove item"
                                                >
                                                    <svg className="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2.5}><path strokeLinecap="round" strokeLinejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                                                </button>
                                            </div>
                                        </div>
                                    ))}
                                </div>
                            )}
                        </div>

                        <div className="border-t border-zinc-800 pt-4 space-y-4">
                            <div className="flex justify-between items-center text-sm font-bold text-white">
                                <span>Total Amount Due:</span>
                                <span className="text-2xl text-yellow-400 font-black font-display">${totalAmount.toFixed(2)}</span>
                            </div>
                            <button
                                onClick={handleCheckout}
                                disabled={cart.length === 0 || loading}
                                className="w-full py-3.5 bg-yellow-400 hover:bg-yellow-300 active:scale-[0.98] disabled:opacity-40 text-black font-bold text-xs uppercase tracking-wider rounded-xl transition-all duration-150 shadow-lg shadow-yellow-400/20 flex items-center justify-center gap-2"
                            >
                                <svg className="w-4 h-4 text-black" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2.5}><path strokeLinecap="round" strokeLinejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z" /></svg>
                                {loading ? 'Processing Cash Sale...' : 'Collect Cash & Complete Sale'}
                            </button>
                        </div>
                    </aside>
                </div>

                {/* Recent Sales / Void Section */}
                <section className="bg-zinc-900 p-6 rounded-2xl border border-zinc-800 shadow-xl">
                    <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-4">
                        <h2 className="text-sm font-bold text-white uppercase tracking-wider font-display">Recent Sales Transactions</h2>
                        <a
                            href={route('admin.pos.export')}
                            className="inline-flex items-center gap-1.5 px-3.5 py-2 bg-zinc-800 hover:bg-zinc-700 text-zinc-200 border border-zinc-700 rounded-xl text-xs font-bold transition"
                        >
                            <svg className="w-3.5 h-3.5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            Export Sales CSV
                        </a>
                    </div>
                    <div className="overflow-x-auto">
                        <table className="min-w-full divide-y divide-zinc-800 text-xs">
                            <thead className="bg-zinc-950/80">
                                <tr>
                                    <th className="px-4 py-3 text-left font-bold text-zinc-400 uppercase tracking-wider">Invoice</th>
                                    <th className="px-4 py-3 text-left font-bold text-zinc-400 uppercase tracking-wider">Cashier</th>
                                    <th className="px-4 py-3 text-left font-bold text-zinc-400 uppercase tracking-wider">Total</th>
                                    <th className="px-4 py-3 text-left font-bold text-zinc-400 uppercase tracking-wider">Status</th>
                                    <th className="px-4 py-3 text-right font-bold text-zinc-400 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-zinc-800/80 font-mono">
                                {recentSales.map((sale) => (
                                    <tr key={sale.id} className="hover:bg-zinc-800/40 transition">
                                        <td className="px-4 py-3 text-zinc-300 font-bold">{sale.invoice_number}</td>
                                        <td className="px-4 py-3 font-sans text-zinc-300">{sale.cashier?.name || 'Staff'}</td>
                                        <td className="px-4 py-3 font-bold text-yellow-400">${parseFloat(sale.total_amount).toFixed(2)}</td>
                                        <td className="px-4 py-3">
                                            <span className={`px-2.5 py-0.5 rounded-lg text-[10px] font-bold uppercase tracking-wider border ${
                                                sale.status === 'completed' ? 'bg-emerald-950 text-emerald-300 border-emerald-800' : 'bg-red-950 text-red-300 border-red-800'
                                            }`}>
                                                {sale.status}
                                            </span>
                                        </td>
                                        <td className="px-4 py-3 text-right font-sans">
                                            {sale.status === 'completed' && (
                                                <button
                                                    onClick={() => handleVoid(sale.id)}
                                                    className="text-xs text-red-400 hover:text-red-300 font-semibold transition"
                                                >
                                                    Void & Restore Stock
                                                </button>
                                            )}
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>
        </AuthenticatedLayout>
    );
}
