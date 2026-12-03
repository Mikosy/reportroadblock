<?php

namespace App\Http\Controllers;

use App\Models\Intake;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StatusController extends Controller
{
    public function form(): View
    {
        return view('status.form', ['intake' => null]);
    }

    public function lookup(Request $request): View|RedirectResponse
    {
        $data = $request->validate([
            'reference' => ['required', 'string', 'max:20'],
            'phone' => ['required', 'string', 'max:20'],
        ]);

        // Unique index on reference + equality on reporter_phone_hash. Only public columns loaded.
        $intake = Intake::query()
            ->lookup(strtoupper(trim($data['reference'])), $data['phone'])
            ->select('id', 'reference', 'status', 'received_at')
            ->with('case:id,intake_id,case_number,status')
            ->first();

        if (! $intake) {
            return back()
                ->withErrors(['reference' => 'No report matches those details. Check the reference and phone number.'])
                ->onlyInput('reference');
        }

        return view('status.form', compact('intake'));
    }
}