<?php

namespace App\Http\Controllers;

use App\Contracts\WorkshopServiceInterface;
use App\Http\Requests\StoreWorkshopRequest;
use App\Http\Requests\UpdateWorkshopRequest;
use App\Models\Workshop;
use Inertia\Inertia;

class WorkshopController extends Controller
{
    public function __construct(private readonly WorkshopServiceInterface $workshopService)
    {
    }

    public function index()
    {
        $workshops = $this->workshopService->getAllWorkshopsWithCount();

        return Inertia::render('Admin/Workshops/Index', [
            'workshops' => $workshops
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Workshops/Create');
    }

    public function store(StoreWorkshopRequest $request)
    {
        $this->workshopService->createWorkshop($request->validated());

        return redirect()->route('admin.workshops.index')->with('success', 'Workshop creato con successo.');
    }

    public function edit(Workshop $workshop)
    {
        return Inertia::render('Admin/Workshops/Edit', [
            'workshop' => $workshop
        ]);
    }

    public function update(UpdateWorkshopRequest $request, Workshop $workshop)
    {
        $this->workshopService->updateWorkshop($workshop, $request->validated());

        return redirect()->route('admin.workshops.index')->with('success', 'Workshop aggiornato con successo.');
    }

    public function destroy(Workshop $workshop)
    {
        $this->workshopService->deleteWorkshop($workshop);

        return redirect()->route('admin.workshops.index')->with('success', 'Workshop eliminato.');
    }
}
