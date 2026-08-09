<?php

namespace App\Http\Controllers;

use App\Http\Requests\Program\StoreProgramRequest;
use App\Http\Requests\Program\UpdateProgramRequest;
use App\Models\Program;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProgramController extends Controller
{
    public function index(Request $request): View
    {
        $program = Program::query()
            ->where('NA', 'N')
            ->when($request->filled('q'), fn ($q) => $q->where('Nama', 'like', '%'.$request->string('q').'%'))
            ->withCount('mahasiswa')
            ->orderBy('Nama')
            ->paginate(25)
            ->withQueryString();

        return view('program.index', compact('program'));
    }

    /**
     * The create/edit forms are modals on the index page, not separate
     * pages — this route just redirects there for anyone who navigates in.
     */
    public function create(): RedirectResponse
    {
        return redirect()->route('program.index');
    }

    public function store(StoreProgramRequest $request): RedirectResponse
    {
        Program::create($request->validated());

        return redirect()->route('program.index')->with('status', 'Program berhasil ditambahkan.');
    }

    public function edit(Program $program): RedirectResponse
    {
        return redirect()->route('program.index');
    }

    public function update(UpdateProgramRequest $request, Program $program): RedirectResponse
    {
        $program->update($request->validated());

        return redirect()->route('program.index')->with('status', 'Program berhasil diperbarui.');
    }

    public function destroy(Program $program): RedirectResponse
    {
        $program->update(['NA' => 'Y']);

        return redirect()->route('program.index')->with('status', 'Program berhasil dinonaktifkan.');
    }
}
