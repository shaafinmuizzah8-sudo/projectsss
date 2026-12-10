<?php
/**
 * SwiftTrack - Public entry page
 *
 * This page introduces the courier management system and provides
 * a link to the main application. Dashboard pages and business logic
 * should remain in app.php, controllers/, models/, and views/.
 */

require_once __DIR__ . '/config.php';

$appUrl = function_exists('url') ? url('app.php') : 'app.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="SwiftTrack courier distributor management system">
    <title>SwiftTrack | Courier Management</title>

    <!-- Keep the project's current Tailwind CDN styling approach. -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f5f7fb;
            color: #172033;
        }
        .brand-gradient {
            background: linear-gradient(135deg, #0f1d35 0%, #18385b 100%);
        }
        .hero-pattern {
            background-image: radial-gradient(rgba(255,255,255,.10) 1px, transparent 1px);
            background-size: 22px 22px;
        }
        .feature-card {
            transition: transform .2s ease, box-shadow .2s ease;
        }
        .feature-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 18px 35px rgba(15, 29, 53, .10);
        }
    </style>
</head>

<body class="min-h-screen flex flex-col">

<header class="bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-5 py-4 flex items-center justify-between">
        <a href="#home" class="flex items-center gap-3" aria-label="SwiftTrack home">
            <span class="w-10 h-10 rounded-xl bg-emerald-500 text-white grid place-items-center font-extrabold text-xl">S</span>
            <span class="text-2xl font-extrabold tracking-tight text-slate-900">Swift<span class="text-emerald-600">Track</span></span>
        </a>

        <nav class="hidden md:flex items-center gap-7 text-sm font-semibold text-slate-600">
            <a href="#features" class="hover:text-emerald-600">Features</a>
            <a href="#workflow" class="hover:text-emerald-600">Workflow</a>
            <a href="#modules" class="hover:text-emerald-600">Modules</a>
        </nav>

        <a href="<?= htmlspecialchars($appUrl, ENT_QUOTES, 'UTF-8') ?>"
           class="inline-flex items-center justify-center rounded-lg bg-emerald-600 px-5 py-2.5 text-sm font-bold text-white hover:bg-emerald-700 focus:outline-none focus:ring-4 focus:ring-emerald-200">
            Open SwiftTrack
        </a>
    </div>
</header>

<main class="flex-grow">
    <!-- Welcome / hero -->
    <section id="home" class="brand-gradient hero-pattern text-white">
        <div class="max-w-7xl mx-auto px-5 py-20 md:py-28 grid md:grid-cols-2 gap-12 items-center">
            <div>
                <div class="inline-flex items-center gap-2 rounded-full border border-emerald-300/30 bg-emerald-300/10 px-4 py-2 text-sm font-semibold text-emerald-200 mb-6">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                    Courier Distributor Management
                </div>
                <h1 class="text-4xl md:text-6xl font-extrabold leading-tight tracking-tight">
                    Every parcel.<br>
                    Every rider.<br>
                    <span class="text-emerald-400">One simple system.</span>
                </h1>
                <p class="mt-6 max-w-xl text-lg leading-8 text-slate-300">
                    Manage daily parcel lists, rider assignments, delivery statuses, returns,
                    accounts and deposits from one shared workspace.
                </p>
                <div class="mt-9 flex flex-col sm:flex-row gap-4">
                    <a href="<?= htmlspecialchars($appUrl, ENT_QUOTES, 'UTF-8') ?>"
                       class="rounded-lg bg-emerald-500 px-7 py-3.5 text-center font-bold text-white hover:bg-emerald-400">
                        Open Dashboard <span aria-hidden="true">→</span>
                    </a>
                    <a href="#modules"
                       class="rounded-lg border border-slate-500 px-7 py-3.5 text-center font-semibold text-white hover:bg-white/10">
                        Explore Modules
                    </a>
                </div>
            </div>

            <!-- Static preview only; live figures will come from the database in the dashboard. -->
            <div class="rounded-2xl border border-white/10 bg-white p-5 shadow-2xl text-slate-800">
                <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                    <div>
                        <p class="text-sm font-bold text-slate-900">Daily Delivery Overview</p>
                        <p class="text-xs text-slate-500 mt-1">Illustrative preview</p>
                    </div>
                    <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">SwiftTrack</span>
                </div>
                <div class="grid grid-cols-3 gap-3 py-5">
                    <div class="rounded-xl bg-emerald-50 p-3">
                        <p class="text-xs text-slate-500">Delivered</p>
                        <p class="mt-1 text-2xl font-extrabold text-emerald-700">—</p>
                    </div>
                    <div class="rounded-xl bg-red-50 p-3">
                        <p class="text-xs text-slate-500">Returned</p>
                        <p class="mt-1 text-2xl font-extrabold text-red-600">—</p>
                    </div>
                    <div class="rounded-xl bg-slate-100 p-3">
                        <p class="text-xs text-slate-500">Pending</p>
                        <p class="mt-1 text-2xl font-extrabold text-slate-700">—</p>
                    </div>
                </div>
                <div class="overflow-hidden rounded-xl border border-slate-200">
                    <div class="grid grid-cols-3 bg-slate-50 px-3 py-2 text-xs font-bold text-slate-500">
                        <span>Tracking No.</span><span>Rider</span><span>Status</span>
                    </div>
                    <div class="grid grid-cols-3 items-center px-3 py-3 text-xs border-t border-slate-100">
                        <span class="font-semibold">Parcel record</span><span>Assigned rider</span>
                        <span class="rounded-full bg-emerald-100 px-2 py-1 text-center font-bold text-emerald-700">Delivered</span>
                    </div>
                    <div class="grid grid-cols-3 items-center px-3 py-3 text-xs border-t border-slate-100">
                        <span class="font-semibold">Parcel record</span><span>Assigned rider</span>
                        <span class="rounded-full bg-red-100 px-2 py-1 text-center font-bold text-red-700">Returned</span>
                    </div>
                    <div class="grid grid-cols-3 items-center px-3 py-3 text-xs border-t border-slate-100">
                        <span class="font-semibold">Parcel record</span><span>Assigned rider</span>
                        <span class="rounded-full bg-slate-100 px-2 py-1 text-center font-bold text-slate-700">Pending</span>
                    </div>
                </div>
                <p class="mt-4 text-xs text-slate-400">This is a design preview, not live parcel data.</p>
            </div>
        </div>
    </section>

    <!-- Modules -->
    <section id="modules" class="max-w-7xl mx-auto px-5 py-16 md:py-20">
        <div class="max-w-2xl mb-10">
            <p class="text-sm font-extrabold uppercase tracking-widest text-emerald-600">Main modules</p>
            <h2 class="mt-3 text-3xl md:text-4xl font-extrabold text-slate-900">Everything your daily work needs</h2>
            <p class="mt-4 text-slate-600 leading-7">The application is planned around the four worksheets and processes used in your existing courier operation.</p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <article class="feature-card rounded-2xl border border-slate-200 bg-white p-6">
                <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-700 grid place-items-center text-2xl">📦</div>
                <h3 class="mt-5 text-lg font-extrabold">Deliveries</h3>
                <p class="mt-2 text-sm leading-6 text-slate-600">Create a new table for each day, import parcel details, assign riders and update parcel status.</p>
            </article>
            <article class="feature-card rounded-2xl border border-slate-200 bg-white p-6">
                <div class="w-12 h-12 rounded-xl bg-blue-100 text-blue-700 grid place-items-center text-2xl">🧾</div>
                <h3 class="mt-5 text-lg font-extrabold">Parcel Accounts</h3>
                <p class="mt-2 text-sm leading-6 text-slate-600">Keep separate dated parcel batches, tracking numbers, amounts, totals and cash-with-me records.</p>
            </article>
            <article class="feature-card rounded-2xl border border-slate-200 bg-white p-6">
                <div class="w-12 h-12 rounded-xl bg-red-100 text-red-700 grid place-items-center text-2xl">↩️</div>
                <h3 class="mt-5 text-lg font-extrabold">Returns</h3>
                <p class="mt-2 text-sm leading-6 text-slate-600">Record returned parcel tracking numbers, amounts and return dates in separate tables.</p>
            </article>
            <article class="feature-card rounded-2xl border border-slate-200 bg-white p-6">
                <div class="w-12 h-12 rounded-xl bg-violet-100 text-violet-700 grid place-items-center text-2xl">📊</div>
                <h3 class="mt-5 text-lg font-extrabold">Rider Summary</h3>
                <p class="mt-2 text-sm leading-6 text-slate-600">Summarise each rider's delivered, returned and pending parcels and calculate payment.</p>
            </article>
        </div>
    </section>

    <!-- Workflow -->
    <section id="workflow" class="bg-white border-y border-slate-200">
        <div class="max-w-7xl mx-auto px-5 py-16 md:py-20">
            <div class="text-center max-w-2xl mx-auto">
                <p class="text-sm font-extrabold uppercase tracking-widest text-emerald-600">Daily workflow</p>
                <h2 class="mt-3 text-3xl md:text-4xl font-extrabold text-slate-900">From parcel list to daily summary</h2>
                <p class="mt-4 text-slate-600 leading-7">A simple flow designed around the way your office already works.</p>
            </div>

            <div class="mt-12 grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="text-center">
                    <div class="mx-auto w-12 h-12 rounded-full bg-slate-900 text-white grid place-items-center font-extrabold">1</div>
                    <h3 class="mt-4 font-extrabold">Receive & import</h3>
                    <p class="mt-2 text-sm text-slate-600 leading-6">Upload a photo of the incoming parcel list and review the extracted details.</p>
                </div>
                <div class="text-center">
                    <div class="mx-auto w-12 h-12 rounded-full bg-slate-900 text-white grid place-items-center font-extrabold">2</div>
                    <h3 class="mt-4 font-extrabold">Assign riders</h3>
                    <p class="mt-2 text-sm text-slate-600 leading-6">Add the rider name to each parcel record.</p>
                </div>
                <div class="text-center">
                    <div class="mx-auto w-12 h-12 rounded-full bg-slate-900 text-white grid place-items-center font-extrabold">3</div>
                    <h3 class="mt-4 font-extrabold">Update status</h3>
                    <p class="mt-2 text-sm text-slate-600 leading-6">Green for delivered, red for returned and white for pending.</p>
                </div>
                <div class="text-center">
                    <div class="mx-auto w-12 h-12 rounded-full bg-slate-900 text-white grid place-items-center font-extrabold">4</div>
                    <h3 class="mt-4 font-extrabold">Review accounts</h3>
                    <p class="mt-2 text-sm text-slate-600 leading-6">Review parcel totals, deposits, returns and rider payments.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Fixed rider rate -->
    <section id="features" class="max-w-7xl mx-auto px-5 py-16">
        <div class="rounded-2xl bg-slate-900 px-7 py-9 md:px-12 md:py-11 text-white flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <div>
                <p class="text-sm font-bold uppercase tracking-widest text-emerald-400">Rider payment rule</p>
                <h2 class="mt-2 text-2xl md:text-3xl font-extrabold">Rs. 200 per delivered parcel</h2>
                <p class="mt-2 text-slate-300">Rider payments are calculated from delivered parcels only.</p>
            </div>
            <a href="<?= htmlspecialchars($appUrl, ENT_QUOTES, 'UTF-8') ?>"
               class="shrink-0 rounded-lg bg-emerald-500 px-6 py-3 font-bold text-white hover:bg-emerald-400">
                Go to SwiftTrack →
            </a>
        </div>
    </section>
</main>

<footer class="bg-slate-950 text-slate-400">
    <div class="max-w-7xl mx-auto px-5 py-7 flex flex-col sm:flex-row items-center justify-between gap-3">
        <p class="font-bold text-white">Swift<span class="text-emerald-400">Track</span></p>
        <p class="text-sm">Courier Distributor Management System</p>
        <p class="text-xs">© <?= date('Y') ?> SwiftTrack</p>
    </div>
</footer>

</body>
</html>
