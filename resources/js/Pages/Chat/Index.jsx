import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, usePage } from '@inertiajs/react';
import axios from 'axios';
import { useState, useEffect, useRef } from 'react';

export default function Index({ threads: initialThreads, contacts }) {
    const { auth } = usePage().props;
    const currentUser = auth.user;

    const [threads, setThreads] = useState(initialThreads);
    const [activeThread, setActiveThread] = useState(initialThreads[0] || null);
    const [messages, setMessages] = useState([]);
    const [messageText, setMessageText] = useState('');
    const [attachment, setAttachment] = useState(null);
    const [isNewChatOpen, setIsNewChatOpen] = useState(false);
    const [isSending, setIsSending] = useState(false);
    const messagesEndRef = useRef(null);

    const scrollToBottom = () => {
        messagesEndRef.current?.scrollIntoView({ behavior: 'smooth' });
    };

    const getOtherParticipant = (thread) => {
        if (!thread) return null;
        return thread.user_one_id === currentUser.id ? thread.user_two : thread.user_one;
    };

    const fetchMessages = async (threadId) => {
        try {
            const res = await axios.get(`/api/chat/threads/${threadId}/messages`);
            setMessages(res.data);
            await axios.post(`/api/chat/threads/${threadId}/read`);
        } catch (err) {
            console.error('Failed to load messages:', err);
        }
    };

    useEffect(() => {
        if (activeThread && activeThread.id !== 'new') {
            fetchMessages(activeThread.id);

            // Real-time live polling interval (4 seconds)
            const interval = setInterval(() => {
                axios.get(`/api/chat/threads/${activeThread.id}/messages`)
                    .then((res) => {
                        setMessages(res.data);
                    })
                    .catch(() => {});
            }, 4000);

            return () => clearInterval(interval);
        }
    }, [activeThread]);

    useEffect(() => {
        scrollToBottom();
    }, [messages]);

    const handleSendMessage = async (e) => {
        e.preventDefault();
        if ((!messageText && !attachment) || isSending) return;

        const recipient = getOtherParticipant(activeThread);
        if (!recipient) return;

        setIsSending(true);
        const formData = new FormData();
        formData.append('recipient_id', recipient.id);
        if (messageText) formData.append('message', messageText);
        if (attachment) formData.append('attachment', attachment);

        try {
            const res = await axios.post('/api/chat/messages', formData, {
                headers: { 'Content-Type': 'multipart/form-data' },
            });
            setMessages((prev) => [...prev, res.data]);
            setMessageText('');
            setAttachment(null);
        } catch (err) {
            alert('Failed to send message.');
        } finally {
            setIsSending(false);
        }
    };

    const startNewChat = (contact) => {
        const existing = threads.find(
            (t) => (t.user_one_id === contact.id && t.user_two_id === currentUser.id) ||
                   (t.user_two_id === contact.id && t.user_one_id === currentUser.id)
        );

        if (existing) {
            setActiveThread(existing);
        } else {
            const tempThread = {
                id: 'new',
                user_one_id: Math.min(currentUser.id, contact.id),
                user_two_id: Math.max(currentUser.id, contact.id),
                user_one: currentUser.id < contact.id ? currentUser : contact,
                user_two: currentUser.id < contact.id ? contact : currentUser,
            };
            setActiveThread(tempThread);
            setMessages([]);
        }
        setIsNewChatOpen(false);
    };

    const activeOtherUser = getOtherParticipant(activeThread);

    return (
        <AuthenticatedLayout
            header={
                <div className="flex items-center justify-between">
                    <div>
                        <h2 className="text-2xl font-extrabold tracking-tight text-white font-display">
                            Direct Messages
                        </h2>
                        <p className="text-xs text-zinc-400 mt-1">
                            Private 1-on-1 messaging with verified streaming attachments
                        </p>
                    </div>
                </div>
            }
        >
            <Head title="Direct Messages" />

            <div className="py-6">
                <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div className="bg-zinc-900 border border-zinc-800 rounded-2xl shadow-2xl flex h-[680px] overflow-hidden">

                        {/* Conversations Sidebar */}
                        <div className="w-full sm:w-80 md:w-96 border-r border-zinc-800 flex flex-col bg-zinc-950/60">
                            <div className="p-4 border-b border-zinc-800 flex items-center justify-between">
                                <h3 className="font-bold text-white text-sm font-display">
                                    Conversations
                                </h3>
                                <button
                                    onClick={() => setIsNewChatOpen(!isNewChatOpen)}
                                    className="px-3 py-1 bg-yellow-400 hover:bg-yellow-300 text-black font-bold text-xs rounded-lg transition"
                                >
                                    + New Chat
                                </button>
                            </div>

                            {/* Contact Picker */}
                            {isNewChatOpen && (
                                <div className="p-3 bg-zinc-900 border-b border-zinc-800 max-h-48 overflow-y-auto space-y-1.5">
                                    <span className="text-[11px] font-bold text-zinc-500 uppercase tracking-wider block mb-1">
                                        Select Recipient:
                                    </span>
                                    {contacts.map((c) => (
                                        <button
                                            key={c.id}
                                            onClick={() => startNewChat(c)}
                                            className="w-full text-left text-xs p-2 hover:bg-zinc-800 rounded-lg flex items-center justify-between text-zinc-200 transition"
                                        >
                                            <span className="font-semibold">{c.name}</span>
                                            <span className="text-[10px] uppercase px-2 py-0.5 rounded bg-zinc-800 text-zinc-400 border border-zinc-700">
                                                {c.role}
                                            </span>
                                        </button>
                                    ))}
                                </div>
                            )}

                            {/* Threads List */}
                            <div className="flex-1 overflow-y-auto divide-y divide-zinc-800/60">
                                {threads.length === 0 ? (
                                    <div className="p-8 text-center text-xs text-zinc-500">
                                        No active conversations yet. Click <span className="text-yellow-400 font-bold">+ New Chat</span> to connect!
                                    </div>
                                ) : (
                                    threads.map((thread) => {
                                        const other = getOtherParticipant(thread);
                                        const isActive = activeThread?.id === thread.id;
                                        return (
                                            <div
                                                key={thread.id}
                                                onClick={() => setActiveThread(thread)}
                                                className={`p-4 cursor-pointer transition flex items-center space-x-3 ${
                                                    isActive
                                                        ? 'bg-zinc-800/90 border-l-4 border-yellow-400'
                                                        : 'hover:bg-zinc-900/60'
                                                }`}
                                            >
                                                <div className="w-10 h-10 rounded-full bg-yellow-400/20 border border-yellow-400/30 flex items-center justify-center font-bold text-sm text-yellow-400 shrink-0">
                                                    {other?.name?.charAt(0) || '?'}
                                                </div>
                                                <div className="flex-1 min-w-0">
                                                    <div className="flex justify-between items-center">
                                                        <span className="font-bold text-sm text-white truncate">{other?.name}</span>
                                                        <span className="text-[10px] px-2 py-0.5 rounded bg-zinc-800 text-zinc-400 font-mono uppercase">
                                                            {other?.role}
                                                        </span>
                                                    </div>
                                                    <p className="text-xs text-zinc-400 truncate mt-1">
                                                        {thread.latest_message?.message || (thread.latest_message?.attachment_name ? 'Attachment' : 'Start messaging...')}
                                                    </p>
                                                </div>
                                            </div>
                                        );
                                    })
                                )}
                            </div>
                        </div>

                        {/* Main Chat Conversation View */}
                        <div className="flex-1 flex flex-col bg-zinc-900/40">
                            {activeThread ? (
                                <>
                                    {/* Active Thread Header */}
                                    <div className="p-4 border-b border-zinc-800 bg-zinc-900/80 flex items-center justify-between">
                                        <div className="flex items-center space-x-3">
                                            <div className="w-10 h-10 rounded-full bg-yellow-400 flex items-center justify-center text-black font-bold text-sm shadow-md">
                                                {activeOtherUser?.name?.charAt(0)}
                                            </div>
                                            <div>
                                                <h4 className="font-bold text-sm text-white font-display">{activeOtherUser?.name}</h4>
                                                <p className="text-[11px] text-yellow-400/70 capitalize">{activeOtherUser?.role} • Direct Message</p>
                                            </div>
                                        </div>
                                    </div>

                                    {/* Messages Feed */}
                                    <div className="flex-1 overflow-y-auto p-4 sm:p-6 space-y-4">
                                        {messages.length === 0 ? (
                                            <div className="text-center py-12 text-xs text-zinc-500">
                                                This is the start of your direct coaching conversation with {activeOtherUser?.name}.
                                            </div>
                                        ) : (
                                            messages.map((msg) => {
                                                const isMe = msg.sender_user_id === currentUser.id;
                                                return (
                                                    <div key={msg.id} className={`flex ${isMe ? 'justify-end' : 'justify-start'}`}>
                                                        <div
                                                            className={`max-w-md rounded-2xl p-4 text-sm shadow-md ${
                                                                isMe
                                                                    ? 'bg-yellow-400 text-black rounded-br-none'
                                                                    : 'bg-zinc-800 text-zinc-200 border border-zinc-700/60 rounded-bl-none'
                                                            }`}
                                                        >
                                                            {msg.message && <p className="leading-relaxed">{msg.message}</p>}
                                                            {msg.attachment_path && (
                                                                <div className={`mt-3 pt-2 border-t ${isMe ? 'border-yellow-500/30' : 'border-zinc-700/40'}`}>
                                                                    {msg.attachment_type?.startsWith('image/') ? (
                                                                        <img
                                                                            src={`/chat/attachments/${msg.id}`}
                                                                            alt={msg.attachment_name || 'Attachment'}
                                                                            className="max-h-56 rounded-xl object-cover border border-white/10 shadow-sm"
                                                                        />
                                                                    ) : (
                                                                        <a
                                                                            href={`/chat/attachments/${msg.id}`}
                                                                            target="_blank"
                                                                            rel="noopener noreferrer"
                                                                            className={`inline-flex items-center space-x-2 px-3 py-1.5 rounded-lg text-xs font-semibold underline transition ${
                                                                                isMe
                                                                                    ? 'bg-yellow-500/20 hover:bg-yellow-500/30 text-black'
                                                                                    : 'bg-zinc-900/60 hover:bg-zinc-900 text-zinc-200'
                                                                            }`}
                                                                        >
                                                                            <svg className="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}><path strokeLinecap="round" strokeLinejoin="round" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" /></svg>
                                                                            <span className="truncate">{msg.attachment_name || 'Download Attachment'}</span>
                                                                        </a>
                                                                    )}
                                                                </div>
                                                            )}
                                                            <div className={`text-[10px] mt-1.5 text-right font-mono ${isMe ? 'text-yellow-700' : 'text-zinc-400'}`}>
                                                                {msg.created_at ? new Date(msg.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }) : ''}
                                                                {isMe && (msg.is_read ? ' • Read' : ' • Sent')}
                                                            </div>
                                                        </div>
                                                    </div>
                                                );
                                            })
                                        )}
                                        <div ref={messagesEndRef} />
                                    </div>

                                    {/* Composer */}
                                    <form onSubmit={handleSendMessage} className="p-3 bg-zinc-900 border-t border-zinc-800 flex items-center space-x-2">
                                        <label className="cursor-pointer text-zinc-400 hover:text-yellow-400 p-2 transition">
                                            <svg className="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}><path strokeLinecap="round" strokeLinejoin="round" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" /></svg>
                                            <input
                                                type="file"
                                                className="hidden"
                                                accept=".jpg,.jpeg,.png,.pdf,.webp"
                                                onChange={(e) => setAttachment(e.target.files[0] || null)}
                                            />
                                        </label>

                                        {attachment && (
                                            <div className="flex items-center space-x-1 px-2.5 py-1 bg-yellow-400/10 border border-yellow-400/30 rounded-lg text-xs text-yellow-300 max-w-[140px] truncate">
                                                <span className="truncate">{attachment.name}</span>
                                                <button
                                                    type="button"
                                                    onClick={() => setAttachment(null)}
                                                    className="text-red-400 hover:text-red-300 ml-1 font-bold"
                                                >
                                                    ×
                                                </button>
                                            </div>
                                        )}

                                        <input
                                            type="text"
                                            value={messageText}
                                            onChange={(e) => setMessageText(e.target.value)}
                                            placeholder={`Message ${activeOtherUser?.name || '...'}`}
                                            className="flex-1 bg-zinc-950 border border-zinc-700 text-zinc-100 text-sm rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-yellow-500 focus:outline-none placeholder:text-zinc-500"
                                        />

                                        <button
                                            type="submit"
                                            disabled={isSending || (!messageText && !attachment)}
                                            className="px-5 py-2.5 rounded-xl bg-yellow-400 hover:bg-yellow-300 disabled:opacity-50 text-black font-bold text-xs uppercase tracking-wider transition"
                                        >
                                            {isSending ? 'Sending...' : 'Send'}
                                        </button>
                                    </form>
                                </>
                            ) : (
                                <div className="flex-1 flex flex-col items-center justify-center text-zinc-500 space-y-2">
                                    <svg className="w-10 h-10 text-zinc-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={1.5}><path strokeLinecap="round" strokeLinejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z" /></svg>
                                    <p className="text-sm">Select a conversation or start a new chat</p>
                                </div>
                            )}
                        </div>

                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
