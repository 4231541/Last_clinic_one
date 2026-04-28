<?php

namespace App\Http\Controllers\Web\Clinic;

use App\Http\Controllers\Controller;
use App\Models\core\Expense;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExpenseController extends Controller
{
    public function index(): View
    {
        $clinicId = auth()->user()->doctor->clinics()->value('clinics.id');
        
        $expenses = Expense::where('clinic_id', $clinicId)
            ->latest('date')
            ->paginate(15);
            
        return view('clinic.expenses.index', compact('expenses'));
    }

    public function store(Request $request)
    {
        $clinicId = auth()->user()->doctor->clinics()->value('clinics.id');
        $doctorId = auth()->user()->doctor->id ?? null;

        $validated = $request->validate([
            'category' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        // If 'other', a 'custom_category' might be passed
        if ($validated['category'] === 'other' && $request->filled('custom_category')) {
            $validated['category'] = $request->input('custom_category');
        }

        Expense::create([
            'clinic_id' => $clinicId,
            'doctor_id' => $doctorId,
            'category' => $validated['category'],
            'amount' => $validated['amount'],
            'date' => $validated['date'],
            'description' => $validated['description'],
        ]);

        return redirect()->route('clinic.expenses.index')->with('success', 'Expense added successfully.');
    }

    public function destroy(Expense $expense)
    {
        $clinicId = auth()->user()->doctor->clinics()->value('clinics.id');
        abort_if($expense->clinic_id !== $clinicId, 403);

        $expense->delete();

        return redirect()->route('clinic.expenses.index')->with('success', 'Expense deleted successfully.');
    }
}
