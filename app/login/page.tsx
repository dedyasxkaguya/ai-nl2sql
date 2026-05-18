'use client'

import axios from "axios"
import { useRef, useState } from "react"
import Swal from "sweetalert2"

const Page = () => {

    const [isSubmit, setSubmit] = useState<boolean>(false)

    const emailRef = useRef<HTMLInputElement>(null)
    const passwordRef = useRef<HTMLInputElement>(null)

    const handleSubmit = () => {
        setSubmit(true)
        if (emailRef.current && passwordRef.current) {
            const formdata = new FormData()
            formdata.append("email", emailRef.current.value as string)
            formdata.append("password", passwordRef.current.value as string)
            axios.post("http://127.0.0.1:8000/api/login", formdata)
                .then(data => {
                    const fetched = data.data
                    console.log(fetched)
                    if (fetched.status == "success") {
                        localStorage.setItem("token", fetched.data.token)
                        Swal.fire({
                            theme: "dark",
                            icon: 'success',
                            title: fetched.message,
                            text: "Redirecting to homepage",
                            showConfirmButton: false,
                        })
                        setTimeout(() => {
                            location.href = '/'
                        }, 2000);
                    } else {
                        Swal.fire({
                            theme: "dark",
                            icon: 'error',
                            title: fetched.message,
                            text: fetched.data,
                            showConfirmButton: false,
                            timer: 2000,
                            timerProgressBar: true
                        })
                        setSubmit(false)
                    }
                })
        }
    }

    return (
        <main className=" bg-[#131314] overflow-hidden selection:bg-blue-500/60 selection:text-white h-dvh flex justify-center items-center">
            <form action="" className=" text-neutral-100 p-4 rounded-2xl shadow bg-[#1e1f20] shadow-neutral-800">
                <div className=" pb-8">
                    <p className=" text-2xl font-semibold">Halo,</p>
                    <p className=" font-light text-neutral-400">Selamat datang di </p>
                </div>
                <section className=" flex flex-col gap-4 justify-center items-center">
                    {/* <label htmlFor="" className=" flex flex-col gap-2">
                        <input type="text" className="p-2 px-4 rounded-xl outline-0 bg-neutral-800 min-w-[16dvw]"
                            placeholder="Masukkan Nama" />
                    </label> */}
                    <label htmlFor="" className=" flex flex-col gap-2">
                        <input type="email" className="p-2 px-4 rounded-xl outline-0 bg-neutral-800 min-w-[16dvw]"
                            placeholder="Email" ref={emailRef} />
                    </label>
                    <label htmlFor="" className=" flex flex-col gap-2">
                        <input type="password" className="p-2 px-4 rounded-xl outline-0 bg-neutral-800 min-w-[16dvw]"
                            placeholder="Password" ref={passwordRef} />
                    </label>
                    <label htmlFor="" className=" flex flex-col gap-2 pt-4">
                        <button type="button" className=" p-3 px-6 rounded-xl bg-neutral-100 text-neutral-800 min-w-[16dvw] transition-all duration-500 shadow shadow-neutral-100 
                        hover:shadow-lg disabled:opacity-75 disabled:cursor-not-allowed " onClick={() => handleSubmit()} disabled={isSubmit}>
                            {isSubmit && (
                                <span>Wait a second...</span>
                            )}
                            {!isSubmit && (
                                <span>Login</span>
                            )}
                        </button>
                    </label>
                </section>
            </form>
        </main>
    )
}

export default Page