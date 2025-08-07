<?php
namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests; 

class TaskController extends Controller
{
    use AuthorizesRequests;
    // Menampilkan daftar semua tugas yang belum selesai untuk pengguna saat ini
    public function index(): View

    {
        $tasks = Task::where('user_id', auth()->id())->get();
        $tasks = Auth::user()->tasks()
                    ->where('is_completed', false)
                    ->latest()
                    ->get();

        return view('tasks.index', compact('tasks'));
    }

    // Menampilkan formulir untuk membuat tugas baru
    public function create(): View
    {
        return view('tasks.create');
    }

    // Menyimpan tugas baru ke database
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
            'is_completed' => 'boolean',
        ]);

        Auth::user()->tasks()->create($validated);
        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil dibuat!');
    }

    // Menampilkan formulir untuk mengedit tugas
    public function edit(Task $task): View
    {
        // Panggil metode authorize() yang sekarang tersedia
        $this->authorize('update', $task);
        return view('tasks.edit', compact('task'));
    }

    // Memperbarui tugas di database
    public function update(Request $request, Task $task): RedirectResponse
    {
        // Panggil metode authorize() yang sekarang tersedia
        $this->authorize('update', $task);
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
            'is_completed' => 'boolean',
        ]);
        
        $task->update($validated);
        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil diperbarui!');
    }
    
    // Menghapus tugas dari database
    public function destroy(Task $task): RedirectResponse
    {
        // Panggil metode authorize() yang sekarang tersedia
        $this->authorize('delete', $task);
        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil dihapus!');
    }

    // Menampilkan dashboard kustom
    public function dashboard(): View
    {
        $tasks = Auth::user()->tasks()
            ->where('is_completed', false)
            ->latest('due_date')
            ->get();
        
        $now = Carbon::now()->toDateString();
        $threeDaysLater = Carbon::now()->addDays(3)->toDateString();

        return view('task-dashboard', compact('tasks', 'now', 'threeDaysLater'));
    }

    // Menandai tugas sebagai selesai
    public function complete(Task $task): RedirectResponse
    {
        // Panggil metode authorize() yang sekarang tersedia
        $this->authorize('update', $task);
        $task->update(['is_completed' => true]);
        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil diselesaikan!');
    }
}
