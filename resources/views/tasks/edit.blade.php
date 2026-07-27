<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Task - TaskFlow</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            padding: 40px;
            font-family: Arial, Helvetica, sans-serif;
            background: #071a13;
            color: #ecfdf5;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
        }

        /* =========================
           HEADER
        ========================= */

        .header {
            margin-bottom: 30px;
        }

        .header h1 {
            margin: 0 0 8px;
            font-size: 36px;
            color: #ecfdf5;
        }

        .header p {
            margin: 0;
            color: #86a89a;
            font-size: 15px;
        }

        /* =========================
           CARD
        ========================= */

        .card {
            background: #0d261b;
            border: 1px solid #193b2c;
            border-top: 5px solid #10b981;
            border-radius: 18px;
            padding: 35px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.25);
        }

        /* =========================
           FORM
        ========================= */

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #d1fae5;
            font-size: 14px;
            font-weight: bold;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 13px 15px;

            border: 1px solid #254c39;
            border-radius: 9px;

            background: #071a13;
            color: #ecfdf5;

            font-family: Arial, Helvetica, sans-serif;
            font-size: 14px;

            outline: none;
            transition: 0.2s;
        }

        .form-group textarea {
            min-height: 120px;
            resize: vertical;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            border-color: #10b981;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.12);
        }

        .form-group select option {
            background: #0d261b;
            color: #ecfdf5;
        }

        /* =========================
           CATEGORY HINT
        ========================= */

        .category-hint {
            margin-top: 7px;
            color: #6f9380;
            font-size: 12px;
        }

        /* =========================
           ACTIONS
        ========================= */

        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            padding: 12px 20px;

            border-radius: 9px;
            border: none;

            font-size: 14px;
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

        .btn-back {
            background: #173326;
            color: #b7cfc2;
            border: 1px solid #254c39;
        }

        .btn-back:hover {
            background: #254c39;
            color: white;
        }

        /* =========================
           ALERT
        ========================= */

        .alert {
            padding: 14px 16px;
            margin-bottom: 22px;

            border-radius: 9px;

            background: #491b1b;
            border: 1px solid #ef4444;

            color: #fca5a5;

            font-size: 13px;
        }

        .alert strong {
            color: #fecaca;
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 600px) {

            body {
                padding: 20px;
            }

            .card {
                padding: 25px;
            }

            .header h1 {
                font-size: 28px;
            }

            .form-actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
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

        <h1>
            Edit Task
        </h1>

        <p>
            Perbarui informasi, kategori,
            prioritas, deadline, dan status tugas.
        </p>

    </div>


    {{-- =========================
         CARD
    ========================= --}}

    <div class="card">


        {{-- =========================
             ERROR ALERT
        ========================= --}}

        @if ($errors->any())

            <div class="alert">

                <strong>
                    Terjadi kesalahan:
                </strong>

                <ul style="margin: 10px 0 0; padding-left: 20px;">

                    @foreach ($errors->all() as $error)

                        <li>
                            {{ $error }}
                        </li>

                    @endforeach

                </ul>

            </div>

        @endif


        {{-- =========================
             FORM
        ========================= --}}

        <form
            action="{{ route('tasks.update', $task->id) }}"
            method="POST"
        >

            @csrf

            @method('PUT')


            {{-- =========================
                 JUDUL
            ========================= --}}

            <div class="form-group">

                <label for="title">
                    Judul Task
                </label>

                <input
                    type="text"
                    id="title"
                    name="title"
                    value="{{ old('title', $task->title) }}"
                    placeholder="Masukkan judul task..."
                    required
                >

            </div>


            {{-- =========================
                 DESKRIPSI
            ========================= --}}

            <div class="form-group">

                <label for="description">
                    Deskripsi
                </label>

                <textarea
                    id="description"
                    name="description"
                    placeholder="Tuliskan detail tugas..."
                >{{ old('description', $task->description) }}</textarea>

            </div>


            {{-- =========================
                 KATEGORI
            ========================= --}}

            <div class="form-group">

                <label for="category">
                    Kategori
                </label>

                <select
                    id="category"
                    name="category"
                    required
                >

                    <option
                        value="kuliah"
                        {{ old(
                            'category',
                            $task->category
                        ) === 'kuliah'
                            ? 'selected'
                            : '' }}
                    >
                        📚 Kuliah
                    </option>

                    <option
                        value="project"
                        {{ old(
                            'category',
                            $task->category
                        ) === 'project'
                            ? 'selected'
                            : '' }}
                    >
                        💻 Project
                    </option>

                    <option
                        value="tugas"
                        {{ old(
                            'category',
                            $task->category
                        ) === 'tugas'
                            ? 'selected'
                            : '' }}
                    >
                        📝 Tugas
                    </option>

                    <option
                        value="pribadi"
                        {{ old(
                            'category',
                            $task->category
                        ) === 'pribadi'
                            ? 'selected'
                            : '' }}
                    >
                        🎯 Pribadi
                    </option>

                    <option
                        value="organisasi"
                        {{ old(
                            'category',
                            $task->category
                        ) === 'organisasi'
                            ? 'selected'
                            : '' }}
                    >
                        💼 Organisasi
                    </option>

                </select>

                <div class="category-hint">
                    Kamu dapat mengubah kategori task kapan saja.
                </div>

            </div>


            {{-- =========================
                 PRIORITAS
            ========================= --}}

            <div class="form-group">

                <label for="priority">
                    Prioritas
                </label>

                <select
                    id="priority"
                    name="priority"
                    required
                >

                    <option
                        value="low"
                        {{ old(
                            'priority',
                            $task->priority
                        ) === 'low'
                            ? 'selected'
                            : '' }}
                    >
                        Rendah
                    </option>

                    <option
                        value="medium"
                        {{ old(
                            'priority',
                            $task->priority
                        ) === 'medium'
                            ? 'selected'
                            : '' }}
                    >
                        Sedang
                    </option>

                    <option
                        value="high"
                        {{ old(
                            'priority',
                            $task->priority
                        ) === 'high'
                            ? 'selected'
                            : '' }}
                    >
                        Tinggi
                    </option>

                </select>

            </div>


            {{-- =========================
                 STATUS
            ========================= --}}

            <div class="form-group">

                <label for="status">
                    Status
                </label>

                <select
                    id="status"
                    name="status"
                    required
                >

                    <option
                        value="pending"
                        {{ old(
                            'status',
                            $task->status
                        ) === 'pending'
                            ? 'selected'
                            : '' }}
                    >
                        ⏳ Belum Selesai
                    </option>

                    <option
                        value="completed"
                        {{ old(
                            'status',
                            $task->status
                        ) === 'completed'
                            ? 'selected'
                            : '' }}
                    >
                        ✓ Selesai
                    </option>

                </select>

            </div>


            {{-- =========================
                 DEADLINE
            ========================= --}}

            <div class="form-group">

                <label for="due_date">
                    Deadline
                </label>

                <input
                    type="date"
                    id="due_date"
                    name="due_date"
                    value="{{
                        old(
                            'due_date',
                            $task->due_date?->format('Y-m-d')
                        )
                    }}"
                >

            </div>


            {{-- =========================
                 ACTIONS
            ========================= --}}

            <div class="form-actions">

                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    ✓ Simpan Perubahan
                </button>

                <a
                    href="{{ route('tasks.index') }}"
                    class="btn btn-back"
                >
                    ← Kembali
                </a>

            </div>


        </form>

    </div>

</div>

</body>
</html>