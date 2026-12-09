import { Head } from "@inertiajs/react";

const features = [
    [
        "⚡",
        "Lightning fast",
        "A polished experience designed to help you move quickly.",
    ],
    [
        "✦",
        "Beautiful by default",
        "Thoughtful design and delightful details on every screen.",
    ],
    [
        "⌘",
        "Built to scale",
        "Flexible tools that grow with your team and your ambitions.",
    ],
];

export default function Welcome() {
    return (
        <>
            <Head title="Welcome" />
            <div className="min-h-screen bg-slate-950 text-white">
                <header className="mx-auto flex max-w-7xl items-center justify-between px-6 py-6 lg:px-8">
                    <a
                        href="#home"
                        className="flex items-center gap-2 text-xl font-bold"
                    >
                        {" "}
                        <span className="grid h-9 w-9 place-items-center rounded-xl bg-indigo-500">
                            R
                        </span>{" "}
                        rakit<span className="text-indigo-400">.</span>
                    </a>
                    <nav className="hidden items-center gap-8 text-sm text-slate-300 md:flex">
                        <a href="#features" className="hover:text-white">
                            Features
                        </a>
                        <a href="#components" className="hover:text-white">
                            Components
                        </a>
                        <a href="#about" className="hover:text-white">
                            About
                        </a>
                        <a
                            href="#contact"
                            className="rounded-lg bg-white px-4 py-2 font-semibold text-slate-950 hover:bg-indigo-100"
                        >
                            Get started
                        </a>
                    </nav>
                </header>
                <main id="home">
                    <section className="relative overflow-hidden px-6 pb-24 pt-24 text-center lg:px-8 lg:pt-32">
                        <div className="absolute left-1/2 top-0 -z-0 h-96 w-96 -translate-x-1/2 rounded-full bg-indigo-600/20 blur-3xl" />
                        <div className="relative mx-auto max-w-4xl">
                            <span className="rounded-full border border-indigo-400/30 bg-indigo-400/10 px-4 py-2 text-sm text-indigo-200">
                                ✦ The smarter way to build
                            </span>
                            <h1 className="mt-8 text-5xl font-black tracking-tight sm:text-7xl">
                                Turn your ideas into{" "}
                                <span className="bg-gradient-to-r from-indigo-300 to-fuchsia-400 bg-clip-text text-transparent">
                                    impact.
                                </span>
                            </h1>
                            <p className="mx-auto mt-6 max-w-2xl text-lg leading-8 text-slate-400">
                                Everything you need to launch, grow, and scale
                                your next great idea. Simple tools, powerful
                                results.
                            </p>
                            <div className="mt-10 flex flex-col justify-center gap-4 sm:flex-row">
                                <a
                                    href="#contact"
                                    className="rounded-xl bg-indigo-500 px-6 py-3.5 font-semibold shadow-lg shadow-indigo-500/25 hover:bg-indigo-400"
                                >
                                    Start building free →
                                </a>
                                <a
                                    href="#components"
                                    className="rounded-xl border border-white/15 px-6 py-3.5 font-semibold hover:bg-white/5"
                                >
                                    Explore components
                                </a>
                            </div>
                        </div>
                    </section>

                    <section
                        id="features"
                        className="border-y border-white/10 bg-white/[0.03] px-6 py-20 lg:px-8"
                    >
                        <div className="mx-auto max-w-7xl">
                            <p className="font-semibold text-indigo-400">
                                WHY RAKIT
                            </p>
                            <h2 className="mt-3 text-3xl font-bold">
                                All the tools you need. None of the noise.
                            </h2>
                            <div className="mt-12 grid gap-6 md:grid-cols-3">
                                {features.map(([icon, title, text]) => (
                                    <article
                                        key={title}
                                        className="rounded-2xl border border-white/10 bg-slate-900 p-7 hover:border-indigo-400/50"
                                    >
                                        <div className="mb-6 text-3xl text-indigo-300">
                                            {icon}
                                        </div>
                                        <h3 className="text-xl font-bold">
                                            {title}
                                        </h3>
                                        <p className="mt-3 leading-7 text-slate-400">
                                            {text}
                                        </p>
                                    </article>
                                ))}
                            </div>
                        </div>
                    </section>

                    <section
                        id="components"
                        className="mx-auto max-w-7xl px-6 py-24"
                    >
                        <div className="mb-10 text-center">
                            <p className="font-semibold text-indigo-400">
                                SHADCN UI
                            </p>
                            <h2 className="mt-3 text-4xl font-bold">
                                Component gallery
                            </h2>
                        </div>

                        <div className="grid gap-8 lg:grid-cols-2">
                            <div className="rounded-2xl border border-white/10 bg-slate-900 p-6">
                                <div className="mb-4 flex items-center justify-between">
                                    <h3 className="text-lg font-semibold">
                                        Buttons
                                    </h3>
                                    <span className="rounded-full border border-indigo-400/30 bg-indigo-500/10 px-2 py-1 text-xs text-indigo-200">
                                        Primary
                                    </span>
                                </div>
                                <div className="flex flex-wrap gap-3">
                                    <button className="rounded-md bg-indigo-500 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-400">
                                        Primary
                                    </button>
                                    <button className="rounded-md bg-slate-800 px-4 py-2 text-sm font-medium text-slate-200 hover:bg-slate-700">
                                        Secondary
                                    </button>
                                    <button className="rounded-md border border-white/15 bg-transparent px-4 py-2 text-sm font-medium text-white hover:bg-white/5">
                                        Outline
                                    </button>
                                </div>
                                <div className="mt-5 flex flex-wrap gap-2">
                                    {["New", "Featured", "Stable", "Beta"].map(
                                        (label) => (
                                            <span
                                                key={label}
                                                className="rounded-full border border-slate-700 bg-slate-800 px-2.5 py-1 text-xs text-slate-200"
                                            >
                                                {label}
                                            </span>
                                        ),
                                    )}
                                </div>
                            </div>

                            <div className="rounded-2xl border border-white/10 bg-slate-900 p-6">
                                <div className="mb-4 flex items-center justify-between">
                                    <h3 className="text-lg font-semibold">
                                        Card
                                    </h3>
                                    <span className="text-xs text-slate-400">
                                        Premium
                                    </span>
                                </div>
                                <div className="rounded-xl border border-white/10 bg-slate-950 p-4">
                                    <div className="flex items-center gap-3">
                                        <div className="flex h-10 w-10 items-center justify-center rounded-full bg-indigo-500 font-bold text-white">
                                            R
                                        </div>
                                        <div>
                                            <p className="font-medium">
                                                Rakit Studio
                                            </p>
                                            <p className="text-sm text-slate-400">
                                                Design system
                                            </p>
                                        </div>
                                    </div>
                                    <p className="mt-4 text-sm leading-6 text-slate-300">
                                        Build polished products faster with
                                        reusable, accessible UI blocks.
                                    </p>
                                    <div className="mt-4 flex gap-2">
                                        <button className="rounded-md bg-indigo-500 px-3 py-2 text-xs font-medium text-white hover:bg-indigo-400">
                                            Open
                                        </button>
                                        <button className="rounded-md border border-white/15 px-3 py-2 text-xs font-medium text-slate-200 hover:bg-white/5">
                                            Preview
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div className="rounded-2xl border border-white/10 bg-slate-900 p-6">
                                <h3 className="mb-4 text-lg font-semibold">
                                    Form controls
                                </h3>
                                <div className="space-y-4">
                                    <div>
                                        <label className="mb-2 block text-sm text-slate-300">
                                            Email
                                        </label>
                                        <input
                                            type="email"
                                            placeholder="name@example.com"
                                            className="w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2 text-sm text-white placeholder:text-slate-500 focus:border-indigo-400 focus:outline-none"
                                        />
                                    </div>
                                    <div>
                                        <label className="mb-2 block text-sm text-slate-300">
                                            Notes
                                        </label>
                                        <textarea
                                            rows={3}
                                            placeholder="Tell us about your project"
                                            className="w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2 text-sm text-white placeholder:text-slate-500 focus:border-indigo-400 focus:outline-none"
                                        />
                                    </div>
                                    <div className="flex items-center justify-between rounded-md border border-white/10 bg-slate-950 px-3 py-2">
                                        <span className="text-sm text-slate-200">
                                            Dark mode
                                        </span>
                                        <button className="relative h-6 w-11 rounded-full bg-indigo-500">
                                            <span className="absolute right-1 top-1 h-4 w-4 rounded-full bg-white" />
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div className="rounded-2xl border border-white/10 bg-slate-900 p-6">
                                <h3 className="mb-4 text-lg font-semibold">
                                    Selection
                                </h3>
                                <div className="space-y-4">
                                    <div className="flex items-center gap-3 rounded-md border border-white/10 bg-slate-950 px-3 py-2">
                                        <input
                                            type="checkbox"
                                            defaultChecked
                                            className="h-4 w-4 rounded border-slate-600 bg-slate-800 text-indigo-500 focus:ring-indigo-500"
                                        />
                                        <span className="text-sm text-slate-200">
                                            Enable AI suggestions
                                        </span>
                                    </div>
                                    <div className="flex items-center gap-3 rounded-md border border-white/10 bg-slate-950 px-3 py-2">
                                        <input
                                            type="checkbox"
                                            className="h-4 w-4 rounded border-slate-600 bg-slate-800 text-indigo-500 focus:ring-indigo-500"
                                        />
                                        <span className="text-sm text-slate-200">
                                            Receive product updates
                                        </span>
                                    </div>
                                    <select className="w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2 text-sm text-white focus:border-indigo-400 focus:outline-none">
                                        <option>Team plan</option>
                                        <option>Growth plan</option>
                                        <option>Enterprise</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section
                        id="about"
                        className="mx-auto max-w-4xl px-6 py-24 text-center"
                    >
                        <p className="font-semibold text-indigo-400">
                            MADE FOR MOMENTUM
                        </p>
                        <h2 className="mt-3 text-4xl font-bold">
                            From first sketch to final launch.
                        </h2>
                        <p className="mx-auto mt-5 max-w-2xl leading-8 text-slate-400">
                            Rakit brings your workflow, team, and customers
                            together in one calm, powerful workspace. Spend less
                            time managing tools and more time doing your best
                            work.
                        </p>
                    </section>
                    <section
                        id="contact"
                        className="border-t border-white/10 px-6 py-24 text-center"
                    >
                        <h2 className="text-4xl font-bold">
                            Ready to make it happen?
                        </h2>
                        <p className="mt-4 text-slate-400">
                            Join thousands of creators building what comes next.
                        </p>
                        <a
                            href="mailto:hello@example.com"
                            className="mt-8 inline-block rounded-xl bg-white px-7 py-3.5 font-semibold text-slate-950 hover:bg-indigo-100"
                        >
                            Get started today
                        </a>
                    </section>
                </main>
                <footer className="border-t border-white/10 px-6 py-8 text-center text-sm text-slate-500">
                    © {new Date().getFullYear()} rakit. Built for better ideas.
                </footer>
            </div>
        </>
    );
}
