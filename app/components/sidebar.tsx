"use client"

import Link from "next/link";
import { IUser } from "./Check";
import axios from "axios";
import { useState } from "react";

interface ISidebar {
    user: IUser
}

const Sidebar = ({ user }: ISidebar) => {

    const [isShow, setShow] = useState<boolean>(false)

    const handleNewChat = () => {
        const token = localStorage.getItem("token")
        if (token) {
            axios.post("http://127.0.0.1:8000/api/groupchat", {}, {
                headers: {
                    Authorization: `Bearer ${token}`,
                    Accept: 'Application/json'
                }
            })
                .then(data => {
                    const fetched = data.data
                    location.href = `/${fetched.data.slug}`
                })
        }
    }
    const handleLogout = () => {
        const token = localStorage.getItem("token")
        if (token) {
            axios.post("http://127.0.0.1:8000/api/logout", {}, {
                headers: {
                    Authorization: `Bearer ${token}`,
                    Accept: 'Application/json'
                }
            })
                .then(data => {
                    const fetched = data.data
                    if (fetched.status == "success") {
                        localStorage.setItem("token", "")
                        location.href = `/login`
                    }
                })
        }
    }
    const handleShow = () => {
        setShow(!isShow)
    }
    return (
        <aside className='bg-[#1e1f20] w-72 text-white flex flex-col h-full overflow-hidden shrink-0 transition-all shadow-lg z-100 duration-300'>
            <div className='p-4 flex flex-col gap-2 mb-4'>
                <div className='flex items-center gap-2 px-2'>
                    <i className="bi bi-list text-2xl cursor-pointer hover:bg-neutral-800 px-2 py-1 rounded-full transition-colors"></i>
                    <h1 className='text-white text-2xl font-judul '>Dashboard</h1>
                </div>
            </div>
            <div className='flex-1 overflow-y-auto mt-2 font-deskripsi p-4'>
                <div className=" mb-4">
                    <button type="button" className=" p-2 px-4 rounded-xl shadow bg-neutral-700 transition-all duration-500 hover:opacity-75" onClick={() => handleNewChat()}>
                        <i className="bi bi-plus-circle me-2"></i>
                        <span>New Chat</span>
                    </button>
                </div>
                <div className=" flex justify-start items-center mb-4">
                    <i className="bi bi-clock-history me-2"></i>
                    <h3 className='text-neutral-200 font-semibold'>Percakapan</h3>
                </div>
                <div className='flex flex-col gap-1'>
                    {user.group_chats.reverse().map((a) => {
                        if (a.text) {
                            return (
                                <Link href={`/${a.slug}`} className='flex items-center gap-2 hover:bg-neutral-800 cursor-pointer text-sm text-neutral-200 transition-colors truncate'
                                    key={a.id}>
                                    <i className="bi bi-chat-left text-neutral-600"></i>
                                    <span className="truncate text-neutral-400">{a.text}</span>
                                </Link>
                            )
                        }
                    })}

                </div>
            </div>
            {isShow && (
                <section className=" shadow p-2 rounded-xl m-2 bg-neutral-800 w-fit flex flex-col gap-2">
                    <button type="button" className=" text-red-600 bg-red-600/16 p-2 px-4 rounded-lg font-semibold text-start" onClick={() => handleLogout()}>
                        <i className="bi bi-box-arrow-right me-2"></i>
                        <span>Logout</span>
                    </button>
                    <Link href="/" className=" text-neutral-400 bg-neutral-400/16 p-2 px-4 rounded-lg font-semibold text-start">
                        <i className="bi bi-house me-2"></i>
                        <span>Home</span>
                    </Link>
                </section>
            )}
            <div className='p-4 flex flex-col gap-1 mb-2 font-deskripsi'>
                <button type="button" className='flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-neutral-800 cursor-pointer text-sm text-neutral-200 transition-colors mt-2'
                    onClick={() => handleShow()}>
                    <div className="w-8 h-8 rounded-full bg-blue-500 flex items-center justify-center text-white font-bold text-xs">
                        {user?.name[0]}{user?.name[1]}
                    </div>
                    <div className="flex flex-col">
                        <span className="text-sm font-semibold">{user?.name}</span>
                        <span className="text-xs text-neutral-400">{user?.email}</span>
                    </div>
                </button>
            </div>
        </aside>
    );
};

export default Sidebar;