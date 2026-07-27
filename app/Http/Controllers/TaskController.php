<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Menampilkan daftar task
     * dengan fitur Search, Filter, Sorting,
     * dan Filter Kategori.
     */
    public function index(Request $request)
    {
        // =========================
        // AMBIL INPUT
        // =========================

        $search = $request->input('search');

        $status = $request->input('status');

        $priority = $request->input('priority');

        $category = $request->input('category');

        $sort = $request->input(
            'sort',
            'latest'
        );


        // =========================
        // QUERY DASAR
        // =========================

        $query = Task::query();


        // =========================
        // SEARCH
        // =========================

        if ($search) {

            $query->where(
                'title',
                'like',
                '%' . $search . '%'
            );

        }


        // =========================
        // FILTER STATUS
        // =========================

        if (
            $status &&
            in_array(
                $status,
                [
                    'pending',
                    'completed'
                ]
            )
        ) {

            $query->where(
                'status',
                $status
            );

        }


        // =========================
        // FILTER PRIORITAS
        // =========================

        if (
            $priority &&
            in_array(
                $priority,
                [
                    'low',
                    'medium',
                    'high'
                ]
            )
        ) {

            $query->where(
                'priority',
                $priority
            );

        }


        // =========================
        // FILTER KATEGORI
        // =========================

        if (
            $category &&
            in_array(
                $category,
                [
                    'kuliah',
                    'project',
                    'tugas',
                    'pribadi',
                    'organisasi'
                ]
            )
        ) {

            $query->where(
                'category',
                $category
            );

        }


        // =========================
        // SORTING
        // =========================

        switch ($sort) {

            // =========================
            // TASK TERBARU
            // =========================

            case 'latest':

                $query->latest();

                break;


            // =========================
            // TASK TERLAMA
            // =========================

            case 'oldest':

                $query->oldest();

                break;


            // =========================
            // DEADLINE TERDEKAT
            // =========================

            case 'due_date':

                $query->orderByRaw(
                    'CASE
                        WHEN due_date IS NULL THEN 1
                        ELSE 0
                    END'
                );

                $query->orderBy(
                    'due_date',
                    'asc'
                );

                break;


            // =========================
            // PRIORITAS TERTINGGI
            // =========================

            case 'priority':

                $query->orderByRaw(
                    "CASE
                        WHEN priority = 'high' THEN 1
                        WHEN priority = 'medium' THEN 2
                        WHEN priority = 'low' THEN 3
                        ELSE 4
                    END"
                );

                break;


            // =========================
            // DEFAULT
            // =========================

            default:

                $query->latest();

                $sort = 'latest';

                break;

        }


        // =========================
        // AMBIL DATA TASK
        // =========================

        $tasks = $query->get();


        // =========================
        // STATISTIK
        // =========================

        $totalTasks = Task::count();


        $pendingTasks = Task::where(
            'status',
            'pending'
        )->count();


        $completedTasks = Task::where(
            'status',
            'completed'
        )->count();


        $highPriorityTasks = Task::where(
            'priority',
            'high'
        )->count();


        // =========================
        // KIRIM DATA KE VIEW
        // =========================

        return view(
            'tasks.index',
            compact(
                'tasks',
                'totalTasks',
                'pendingTasks',
                'completedTasks',
                'highPriorityTasks',
                'search',
                'status',
                'priority',
                'category',
                'sort'
            )
        );
    }


    /**
     * Menampilkan halaman
     * tambah task.
     */
    public function create()
    {
        return view(
            'tasks.create'
        );
    }


    /**
     * Menyimpan task baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([

            'title' => [
                'required',
                'string',
                'max:255'
            ],

            'description' => [
                'nullable',
                'string'
            ],

            'priority' => [
                'required',
                'in:low,medium,high'
            ],

            'category' => [
                'required',
                'in:kuliah,project,tugas,pribadi,organisasi'
            ],

            'due_date' => [
                'nullable',
                'date'
            ],

            'status' => [
                'required',
                'in:pending,completed'
            ],

        ]);


        Task::create(
            $validated
        );


        return redirect()
            ->route(
                'tasks.index'
            )
            ->with(
                'success',
                'Task berhasil ditambahkan.'
            );
    }


    /**
     * Menampilkan detail task.
     */
    public function show(Task $task)
    {
        return view(
            'tasks.show',
            compact('task')
        );
    }


    /**
     * Menampilkan halaman edit.
     */
    public function edit(Task $task)
    {
        return view(
            'tasks.edit',
            compact('task')
        );
    }


    /**
     * Memperbarui task.
     */
    public function update(
        Request $request,
        Task $task
    ) {

        $validated = $request->validate([

            'title' => [
                'required',
                'string',
                'max:255'
            ],

            'description' => [
                'nullable',
                'string'
            ],

            'priority' => [
                'required',
                'in:low,medium,high'
            ],

            'category' => [
                'required',
                'in:kuliah,project,tugas,pribadi,organisasi'
            ],

            'due_date' => [
                'nullable',
                'date'
            ],

            'status' => [
                'required',
                'in:pending,completed'
            ],

        ]);


        $task->update(
            $validated
        );


        return redirect()
            ->route(
                'tasks.index'
            )
            ->with(
                'success',
                'Task berhasil diperbarui.'
            );
    }


    /**
     * Menghapus task.
     */
    public function destroy(Task $task)
    {
        $task->delete();


        return redirect()
            ->route(
                'tasks.index'
            )
            ->with(
                'success',
                'Task berhasil dihapus.'
            );
    }
}