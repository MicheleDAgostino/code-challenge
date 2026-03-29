<?php

namespace App\Http\Controllers;

use App\Contracts\EnrollmentServiceInterface;
use App\Models\Workshop;
use Illuminate\Http\Request;
use Exception;

class EnrollmentController extends Controller
{
    public function __construct(private readonly EnrollmentServiceInterface $enrollmentService)
    {
    }

    public function store(Request $request, Workshop $workshop)
    {
        try {
            $this->enrollmentService->enrollUser($workshop, $request->user());
            return back()->with('success', 'Iscrizione completata con successo!');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function destroy(Request $request, Workshop $workshop)
    {
        $this->enrollmentService->unenrollUser($workshop, $request->user());
        return back()->with('success', 'Iscrizione annullata correttamente.');
    }
}
