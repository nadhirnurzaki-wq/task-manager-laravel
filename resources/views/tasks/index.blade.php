<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>TaskFlow - Task Manager</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, Helvetica, sans-serif;
            background: #071a13;
            color: #ecfdf5;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 25px;
        }

        /* =========================
           HEADER
        ========================= */

        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 35px;
        }

        .brand h1 {
            margin: 0 0 8px;
            font-size: 32px;
            color: #ecfdf5;
        }

        .brand p {
            margin: 0;
            color: #86a89a;
            font-size: 14px;
        }

        /* =========================
           BUTTON
        ========================= */

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 17px;
            border-radius: 9px;
            border: none;
            font-size: 13px;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-primary {
            background: #10b981;
            color: white;
        }

        .btn-primary:hover {
            background: #059669;
            transform: translateY(-2px);
        }

        .btn-reset {
            background: #173326;
            color: #b7cfc2;
            border: 1px solid #254c39;
        }

        .btn-reset:hover {
            background: #254c39;
            color: white;
        }

        /* =========================
           ALERT
        ========================= */

        .alert {
            margin-bottom: 25px;
            padding: 14px 18px;
            border-radius: 9px;
            background: #064e3b;
            border: 1px solid #10b981;
            color: #a7f3d0;
            font-size: 14px;
        }

        /* =========================
           STATISTICS
        ========================= */

        .stats{
            display:grid;
            grid-template-columns:repeat(4,1fr);
            gap:20px;
            margin-bottom:35px;
            overflow:visible;
        }

        .stat-card {
            padding: 22px;
            background: linear-gradient(145deg, #0d261b, #123325);
            border: 1px solid #193b2c;
            border-radius: 16px;
            position: relative;
            overflow: hidden;
            transition: all .3s ease;
        }

        .stat-card::before{
            content:"";
            position:absolute;
            top:0;
            left:0;
            width:100%;
            height:4px;
            background:linear-gradient(90deg,#10b981,#34d399);
        }

        .stat-card:hover{
            transform:translate3d(0,-8px,0);
            box-shadow:0 20px 40px rgba(16,185,129,.22);
            border-color:#10b981;
            z-index:10;
        }

        .stat-icon{
            font-size:30px;
            width:40px;
            height:40px;
            display:flex;
            align-items:center;
            justify-content:center;
            margin-bottom:12px;
            transition:.3s ease;
        }

        .stat-card:hover .stat-icon{
            transform:translateY(-5px);
        }

        .stat-label {
            margin-bottom: 10px;
            color: #86a89a;
            font-size: 13px;
        }

        .stat-number {
            font-size: 28px;
            font-weight: bold;
            color: #ecfdf5;
        }

        .stat-card.highlight {
            border-color: #10b981;
        }

        .stat-card.highlight .stat-number {
            color: #34d399;
        }

        /* =========================
           PROGRESS
        ========================= */

        .progress-card {
            margin-bottom: 30px;
            padding: 22px;
            background: #0d261b;
            border: 1px solid #193b2c;
            border-radius: 12px;
        }

        .progress-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
        }

        .progress-header strong {
            font-size: 14px;
        }

        .progress-header span {
            color: #34d399;
            font-size: 14px;
            font-weight: bold;
        }

        .progress-bar {
            width: 100%;
            height: 8px;
            background: #173326;
            border-radius: 20px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;

            width: {{
                $totalTasks > 0
                    ? ($completedTasks / $totalTasks) * 100
                    : 0
            }}%;

            background: #10b981;
            border-radius: 20px;
        }

        /* =========================
           SEARCH & FILTER
        ========================= */

        .filter-card {
            margin-bottom: 30px;
            padding: 20px;

            background: #0d261b;
            border: 1px solid #193b2c;
            border-radius: 12px;
        }

        .filter-title {
            margin: 0 0 15px;
            font-size: 16px;
            color: #d1fae5;
        }

        .filter-form {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr 1fr auto auto;
            gap: 10px;
            align-items: end;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .form-group label {
            font-size: 12px;
            color: #86a89a;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            height: 42px;
            padding: 0 12px;

            border: 1px solid #254c39;
            border-radius: 8px;

            background: #071a13;
            color: #ecfdf5;

            outline: none;
            font-size: 13px;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: #10b981;
        }

        .form-group select option {
            background: #0d261b;
            color: #ecfdf5;
        }

        /* =========================
           ACTIVE FILTER
        ========================= */

        .active-filter {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 15px;
            color: #86a89a;
            font-size: 12px;
        }

        .filter-tag {
            padding: 6px 10px;
            border-radius: 20px;
            background: #064e3b;
            border: 1px solid #126e51;
            color: #6ee7b7;
            font-size: 11px;
        }

        /* =========================
           CATEGORY
        ========================= */

        .category {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .category-kuliah {
            background: #123b2b;
            color: #6ee7b7;
        }

        .category-project {
            background: #143b35;
            color: #5eead4;
        }

        .category-tugas {
            background: #3f3514;
            color: #facc15;
        }

        .category-pribadi {
            background: #3b1f3f;
            color: #e9a8ff;
        }

        .category-organisasi {
            background: #3b2414;
            color: #fdba74;
        }

        /* =========================
           TASK HEADER
        ========================= */

        .task-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 15px;
        }

        .task-header h2 {
            margin: 0;
            font-size: 20px;
        }

        .task-count {
            color: #6f9380;
            font-size: 13px;
        }

        /* =========================
           TASK LIST
        ========================= */

        .task-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .task-item {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 20px;
            align-items: center;

            padding: 22px;

            background: linear-gradient(145deg, #0d261b, #123325);
            border: 1px solid #1f4d39;
            border-radius: 16px;

            transition: all .35s ease;
            position: relative;
            overflow: hidden;
        }

        .task-item::before{
            content:"";
            position:absolute;
            top:0;
            left:0;
            width:4px;
            height:100%;
            background:linear-gradient(#10b981,#34d399);
            opacity:0;
            transition:.35s;
        }

        .task-item:hover{
            transform:translateY(-6px);
            border-color:#10b981;
            background:linear-gradient(145deg,#123325,#153a2b);
            box-shadow:0 18px 35px rgba(16,185,129,.18);
        }

        .task-item:hover::before{
            opacity:1;
        }

        .task-title{
            margin:0 0 10px;
            font-size:18px;
            font-weight:700;
            color:#ecfdf5;
            transition:.3s;
        }

        .task-item:hover .task-title{
            color:#6ee7b7;
        }

        .task-description{
            margin:0 0 14px;
            color:#9bb7ab;
            font-size:13px;
            line-height:1.7;
        }

        .task-meta {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        /* =========================
           PRIORITY
        ========================= */

        .priority{
            display:inline-flex;
            align-items:center;
            padding:6px 12px;
            border-radius:999px;
            font-size:11px;
            font-weight:700;
            transition:.25s;
        }

        .priority:hover{
            transform:scale(1.05);
        }

        .priority-low {
            background: #123b2b;
            color: #6ee7b7;
        }

        .priority-medium {
            background: #493d15;
            color: #facc15;
        }

        .priority-high {
            background: #491b1b;
            color: #fca5a5;
        }

        .deadline{
            color:#7fa894;
            font-size:12px;
            font-weight:500;
        }

        /* =========================
           STATUS
        ========================= */

        .status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .status-pending {
            background: #3f3514;
            color: #facc15;
        }

        .status-completed {
            background: #064e3b;
            color: #6ee7b7;
        }

        /* =========================
           ACTIONS
        ========================= */

        .task-actions{
            display:flex;
            align-items:center;
            gap:10px;
            flex-wrap:wrap;
        }

        .action-btn{
            display:inline-flex;
            align-items:center;
            justify-content:center;
            gap:6px;

            min-width:95px;
            padding:10px 14px;

            border-radius:10px;
            border:1px solid #254c39;

            background:#102d20;
            color:#d1fae5;

            font-size:13px;
            font-weight:600;
            text-decoration:none;
            cursor:pointer;

            transition:all .3s ease;
        }

        .action-btn:hover{

            transform:translateY(-3px);

            color:#fff;

            border-color:#10b981;

            box-shadow:0 8px 18px rgba(16,185,129,.20);

        }

        .action-btn:active{

            transform:scale(.97);

        }

        .action-success{

            background:#065f46;

            border-color:#10b981;

        }

        .action-success:hover{

            background:#047857;

        }

        .action-edit{

            background:#92400e;

            border-color:#f59e0b;

        }

        .action-edit:hover{

            background:#b45309;

            border-color:#fbbf24;

        }

        .action-delete{

            background:#7f1d1d;

            border-color:#ef4444;

        }

        .action-delete:hover{

            background:#991b1b;

            border-color:#f87171;

        }

        /* =========================
           COMPLETED TASK
        ========================= */

        .task-item.completed {
            opacity: 0.65;
        }

        .task-item.completed .task-title {
            text-decoration: line-through;
            color: #86a89a;
        }

        /* =========================
           EMPTY
        ========================= */

        .empty {
            padding: 60px 20px;
            text-align: center;

            background: #0d261b;
            border: 1px solid #193b2c;
            border-radius: 12px;
        }

        .empty h2 {
            margin: 0 0 8px;
        }

        .empty p {
            margin: 0 0 20px;
            color: #86a89a;
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 1150px) {

            .filter-form {
                grid-template-columns: 1fr 1fr 1fr;
            }

            .filter-form .search-group {
                grid-column: span 3;
            }

        }

        @media (max-width: 950px) {

            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .filter-form {
                grid-template-columns: 1fr 1fr;
            }

            .filter-form .search-group {
                grid-column: span 2;
            }

        }

        @media (max-width: 700px) {

            .container {
                padding: 25px 15px;
            }

            .header {
                align-items: flex-start;
                flex-direction: column;
            }

            .brand h1 {
                font-size: 26px;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .filter-form {
                grid-template-columns: 1fr;
            }

            .filter-form .search-group {
                grid-column: auto;
            }

            .task-item {
                grid-template-columns: 1fr;
            }

            .task-actions {
                flex-wrap: wrap;
            }

        }
    </style>
</head>

<body>

<div class="container">

    {{-- =========================
         HEADER
    ========================= --}}

    <div class="header">

        <div class="brand">

            <h1>
                TaskFlow
            </h1>

            <p>
                Kelola tugas, deadline, dan prioritas pekerjaanmu
                dalam satu tempat.
            </p>

        </div>

        <a
            href="{{ route('tasks.create') }}"
            class="btn btn-primary"
        >
            + Tambah Task
        </a>

    </div>


    {{-- =========================
         SUCCESS MESSAGE
    ========================= --}}

    @if (session('success'))

        <div class="alert">
            ✓ {{ session('success') }}
        </div>

    @endif


    {{-- =========================
         STATISTICS
    ========================= --}}

    <div class="stats">

        <div class="stat-card highlight">
            <div class="stat-icon">
                📋
            </div>

            <div class="stat-label">
                Total Task
            </div>

            <div class="stat-number">
                {{ $totalTasks }}
            </div>
        </div>


        <div class="stat-card">
            <div class="stat-icon">
                ⏳
            </div>

            <div class="stat-label">
                Belum Selesai
            </div>

            <div class="stat-number">
                {{ $pendingTasks }}
            </div>
        </div>


        <div class="stat-card">
            <div class="stat-icon">
                ✅
            </div>

            <div class="stat-label">
                Selesai
            </div>

            <div class="stat-number">
                {{ $completedTasks }}
            </div>
        </div>


        <div class="stat-card">
            <div class="stat-icon">
                🔥
            </div>

            <div class="stat-label">
                Prioritas Tinggi
            </div>

            <div class="stat-number">
                {{ $highPriorityTasks }}
            </div>
        </div>

    </div>


    {{-- =========================
         PROGRESS
    ========================= --}}

    <div class="progress-card">

        <div class="progress-header">

            <strong>
                Progress Penyelesaian
            </strong>

            <span>

                {{
                    $totalTasks > 0
                        ? round(
                            ($completedTasks / $totalTasks) * 100
                        )
                        : 0
                }}%

            </span>

        </div>

        <div class="progress-bar">

            <div class="progress-fill"></div>

        </div>

    </div>


    {{-- =========================
         SEARCH & FILTER
    ========================= --}}

    <div class="filter-card">

        <h3 class="filter-title">
            Cari dan Filter Task
        </h3>


        <form
            action="{{ route('tasks.index') }}"
            method="GET"
            class="filter-form"
        >

            {{-- SEARCH --}}

            <div class="form-group search-group">

                <label for="search">
                    Cari Task
                </label>

                <input
                    type="text"
                    id="search"
                    name="search"
                    placeholder="Cari berdasarkan judul task..."
                    value="{{ $search ?? '' }}"
                >

            </div>


            {{-- STATUS --}}

            <div class="form-group">

                <label for="status">
                    Status
                </label>

                <select
                    name="status"
                    id="status"
                >

                    <option value="">
                        Semua Status
                    </option>

                    <option
                        value="pending"
                        {{ ($status ?? '') === 'pending'
                            ? 'selected'
                            : '' }}
                    >
                        Pending
                    </option>

                    <option
                        value="completed"
                        {{ ($status ?? '') === 'completed'
                            ? 'selected'
                            : '' }}
                    >
                        Selesai
                    </option>

                </select>

            </div>


            {{-- PRIORITAS --}}

            <div class="form-group">

                <label for="priority">
                    Prioritas
                </label>

                <select
                    name="priority"
                    id="priority"
                >

                    <option value="">
                        Semua Prioritas
                    </option>

                    <option
                        value="low"
                        {{ ($priority ?? '') === 'low'
                            ? 'selected'
                            : '' }}
                    >
                        Rendah
                    </option>

                    <option
                        value="medium"
                        {{ ($priority ?? '') === 'medium'
                            ? 'selected'
                            : '' }}
                    >
                        Sedang
                    </option>

                    <option
                        value="high"
                        {{ ($priority ?? '') === 'high'
                            ? 'selected'
                            : '' }}
                    >
                        Tinggi
                    </option>

                </select>

            </div>


            {{-- KATEGORI --}}

            <div class="form-group">

                <label for="category">
                    Kategori
                </label>

                <select
                    name="category"
                    id="category"
                >

                    <option value="">
                        Semua Kategori
                    </option>

                    <option
                        value="kuliah"
                        {{ ($category ?? '') === 'kuliah'
                            ? 'selected'
                            : '' }}
                    >
                        📚 Kuliah
                    </option>

                    <option
                        value="project"
                        {{ ($category ?? '') === 'project'
                            ? 'selected'
                            : '' }}
                    >
                        💻 Project
                    </option>

                    <option
                        value="tugas"
                        {{ ($category ?? '') === 'tugas'
                            ? 'selected'
                            : '' }}
                    >
                        📝 Tugas
                    </option>

                    <option
                        value="pribadi"
                        {{ ($category ?? '') === 'pribadi'
                            ? 'selected'
                            : '' }}
                    >
                        🎯 Pribadi
                    </option>

                    <option
                        value="organisasi"
                        {{ ($category ?? '') === 'organisasi'
                            ? 'selected'
                            : '' }}
                    >
                        💼 Organisasi
                    </option>

                </select>

            </div>


            {{-- SORTING --}}

            <div class="form-group">

                <label for="sort">
                    Urutkan
                </label>

                <select
                    name="sort"
                    id="sort"
                >

                    <option
                        value="latest"
                        {{ ($sort ?? 'latest') === 'latest'
                            ? 'selected'
                            : '' }}
                    >
                        Terbaru
                    </option>

                    <option
                        value="oldest"
                        {{ ($sort ?? '') === 'oldest'
                            ? 'selected'
                            : '' }}
                    >
                        Terlama
                    </option>

                    <option
                        value="due_date"
                        {{ ($sort ?? '') === 'due_date'
                            ? 'selected'
                            : '' }}
                    >
                        Deadline Terdekat
                    </option>

                    <option
                        value="priority"
                        {{ ($sort ?? '') === 'priority'
                            ? 'selected'
                            : '' }}
                    >
                        Prioritas Tertinggi
                    </option>

                </select>

            </div>


            {{-- CARI --}}

            <button
                type="submit"
                class="btn btn-primary"
            >
                🔍 Cari
            </button>


            {{-- RESET --}}

            <a
                href="{{ route('tasks.index') }}"
                class="btn btn-reset"
            >
                Reset
            </a>

        </form>

    </div>


    {{-- =========================
         ACTIVE FILTER
    ========================= --}}

    @if (
        ($search ?? '') ||
        ($status ?? '') ||
        ($priority ?? '') ||
        ($category ?? '') ||
        ($sort ?? 'latest') !== 'latest'
    )

        <div class="active-filter">

            <span>
                Filter aktif:
            </span>


            @if ($search)

                <span class="filter-tag">
                    🔍 {{ $search }}
                </span>

            @endif


            @if ($status)

                <span class="filter-tag">

                    Status:

                    {{
                        $status === 'pending'
                            ? 'Pending'
                            : 'Selesai'
                    }}

                </span>

            @endif


            @if ($priority)

                <span class="filter-tag">

                    Prioritas:

                    {{
                        ucfirst($priority)
                    }}

                </span>

            @endif


            @if ($category)

                <span class="filter-tag">

                    Kategori:

                    @if ($category === 'kuliah')
                        📚 Kuliah
                    @elseif ($category === 'project')
                        💻 Project
                    @elseif ($category === 'tugas')
                        📝 Tugas
                    @elseif ($category === 'pribadi')
                        🎯 Pribadi
                    @elseif ($category === 'organisasi')
                        💼 Organisasi
                    @endif

                </span>

            @endif


            @if (($sort ?? 'latest') !== 'latest')

                <span class="filter-tag">

                    Urutan:

                    @if ($sort === 'oldest')
                        Terlama
                    @elseif ($sort === 'due_date')
                        Deadline Terdekat
                    @elseif ($sort === 'priority')
                        Prioritas Tertinggi
                    @endif

                </span>

            @endif

        </div>

    @endif


    {{-- =========================
         TASK HEADER
    ========================= --}}

    <div class="task-header">

        <h2>
            Daftar Task
        </h2>

        <span class="task-count">

            Menampilkan
            {{ $tasks->count() }}
            task

        </span>

    </div>


    {{-- =========================
         TASK LIST
    ========================= --}}

    @if ($tasks->count() > 0)

        <div class="task-list">

            @foreach ($tasks as $task)

                <div
                    class="
                        task-item
                        {{
                            $task->status === 'completed'
                                ? 'completed'
                                : ''
                        }}
                    "
                >

                    {{-- INFORMASI TASK --}}

                    <div class="task-information">

                        <h3 class="task-title">
                            {{ $task->title }}
                        </h3>


                        <p class="task-description">

                            {{
                                $task->description
                                    ?? 'Tidak ada deskripsi.'
                            }}

                        </p>


                        <div class="task-meta">


                            {{-- KATEGORI --}}

                            @php
                                $categoryLabels = [
                                    'kuliah' => '📚 Kuliah',
                                    'project' => '💻 Project',
                                    'tugas' => '📝 Tugas',
                                    'pribadi' => '🎯 Pribadi',
                                    'organisasi' => '💼 Organisasi',
                                ];
                            @endphp


                            <span
                                class="
                                    category
                                    category-{{ $task->category }}
                                "
                            >

                                {{
                                    $categoryLabels[
                                        $task->category
                                    ]
                                    ?? '📝 Tugas'
                                }}

                            </span>


                            {{-- PRIORITAS --}}

                            <span
                                class="
                                    priority
                                    priority-{{ $task->priority }}
                                "
                            >

                                Prioritas:

                                {{
                                    ucfirst(
                                        $task->priority
                                    )
                                }}

                            </span>


                            {{-- DEADLINE --}}

                            @if ($task->due_date)

                                <span class="deadline">

                                    📅

                                    {{
                                        $task->due_date
                                            ->format(
                                                'd M Y'
                                            )
                                    }}

                                </span>

                            @endif


                            {{-- STATUS --}}

                            @if (
                                $task->status
                                === 'completed'
                            )

                                <span
                                    class="
                                        status
                                        status-completed
                                    "
                                >
                                    ✓ Selesai
                                </span>

                            @else

                                <span
                                    class="
                                        status
                                        status-pending
                                    "
                                >
                                    ⏳ Pending
                                </span>

                            @endif

                        </div>

                    </div>


                    {{-- =========================
                         ACTIONS
                    ========================= --}}

                    <div class="task-actions">


                        {{-- SELESAI --}}

                        @if (
                            $task->status
                            === 'pending'
                        )

                            <form
                                action="{{
                                    route(
                                        'tasks.update',
                                        $task->id
                                    )
                                }}"
                                method="POST"
                            >

                                @csrf

                                @method('PUT')


                                <input
                                    type="hidden"
                                    name="title"
                                    value="{{
                                        $task->title
                                    }}"
                                >


                                <input
                                    type="hidden"
                                    name="description"
                                    value="{{
                                        $task->description
                                    }}"
                                >


                                <input
                                    type="hidden"
                                    name="priority"
                                    value="{{
                                        $task->priority
                                    }}"
                                >


                                <input
                                    type="hidden"
                                    name="category"
                                    value="{{
                                        $task->category
                                    }}"
                                >


                                <input
                                    type="hidden"
                                    name="due_date"
                                    value="{{
                                        $task->due_date
                                            ?->format(
                                                'Y-m-d'
                                            )
                                    }}"
                                >


                                <input
                                    type="hidden"
                                    name="status"
                                    value="completed"
                                >


                                <button
                                    type="submit"
                                    class="
                                        action-btn
                                        action-success
                                    "
                                >

                                    ✓ Selesai

                                </button>

                            </form>

                        @endif


                        {{-- EDIT --}}

                        <a
                            href="{{
                                route(
                                    'tasks.edit',
                                    $task->id
                                )
                            }}"
                            class="action-btn"
                        >

                            ✏️ Edit

                        </a>


                        {{-- HAPUS --}}

                        <form
                            action="{{ route('tasks.destroy', $task->id) }}"
                            method="POST"
                            class="delete-form"
                        >

                            @csrf

                            @method('DELETE')


                            <button
                                type="submit"
                                class="
                                    action-btn
                                    action-delete
                                "
                            >

                                🗑 Hapus

                            </button>

                        </form>


                    </div>

                </div>

            @endforeach

        </div>


    @else


        {{-- =========================
             TIDAK ADA TASK
        ========================= --}}

        <div class="empty">

            <h2>
                Task Tidak Ditemukan
            </h2>

            <p>

                Tidak ada task yang sesuai
                dengan pencarian atau filter.

            </p>


            <a
                href="{{ route('tasks.index') }}"
                class="btn btn-reset"
            >

                Reset Filter

            </a>

        </div>


    @endif


</div>

<!-- SweetAlert2 -->
Swal.fire({
    title: "Hapus Task?",
    text: "Task yang dihapus tidak dapat dikembalikan!",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#e74c3c",
    cancelButtonColor: "#6c757d",
    confirmButtonText: '<i class="fas fa-trash"></i> Ya, Hapus',
    cancelButtonText: '<i class="fas fa-times"></i> Batal',
    reverseButtons: true,
    backdrop: `
        rgba(0,0,0,0.6)
    `,
    allowOutsideClick: false,
    allowEscapeKey: false
});

</body>
</html>