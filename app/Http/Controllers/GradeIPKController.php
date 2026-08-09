<?php

namespace App\Http\Controllers;

use App\Http\Requests\GradeIPK\StoreGradeIPKRequest;
use App\Http\Requests\GradeIPK\UpdateGradeIPKRequest;
use App\Models\GradeIPK;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class GradeIPKController extends Controller
{
    public function index(): View
    {
        $gradeIPK = GradeIPK::query()
            ->where('NA', 'N')
            ->orderByDesc('IPKMin')
            ->paginate(25);

        return view('gradeipk.index', compact('gradeIPK'));
    }

    /**
     * The create/edit forms are modals on the index page, not separate
     * pages — this route just redirects there for anyone who navigates in.
     */
    public function create(): RedirectResponse
    {
        return redirect()->route('gradeipk.index');
    }

    public function store(StoreGradeIPKRequest $request): RedirectResponse
    {
        GradeIPK::create($request->validated());

        return redirect()->route('gradeipk.index')->with('status', 'Grade IPK berhasil ditambahkan.');
    }

    public function edit(GradeIPK $gradeIPK): RedirectResponse
    {
        return redirect()->route('gradeipk.index');
    }

    public function update(UpdateGradeIPKRequest $request, GradeIPK $gradeIPK): RedirectResponse
    {
        $gradeIPK->update($request->validated());

        return redirect()->route('gradeipk.index')->with('status', 'Grade IPK berhasil diperbarui.');
    }

    public function destroy(GradeIPK $gradeIPK): RedirectResponse
    {
        $gradeIPK->update(['NA' => 'Y']);

        return redirect()->route('gradeipk.index')->with('status', 'Grade IPK berhasil dinonaktifkan.');
    }
}
