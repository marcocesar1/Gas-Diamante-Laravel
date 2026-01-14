<?php

namespace App\Http\Controllers;

use App\Services\ProviderService;

use App\Http\Requests\Provider\StoreProviderRequest;
use App\Http\Requests\Provider\UpdateProviderRequest;

use Illuminate\Http\Request;

class ProviderController extends Controller
{
    public function __construct(private ProviderService $providerService)
    {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $filters = $request->all();
        $filters['withPagination'] = true;

        $providers = $this->providerService->findAll(
            filters: $filters
        );

        return view('providers.list', compact('providers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('providers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProviderRequest $request)
    {
        $this->providerService->create($request->validated());

        return redirect()->route('provider.index')->with('success', 'Proveedor creado exitosamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $provider = $this->providerService->findOne($id);

        if (!$provider) {
            abort(404);
        }

        return view('providers.show', compact('provider'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $provider = $this->providerService->findOne($id);

        if (!$provider) {
            abort(404);
        }

        return view('providers.edit', compact('provider'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProviderRequest $request, string $id)
    {
        $this->providerService->update($id, $request->validated());

        return redirect()->route('provider.index')->with('success', 'Proveedor actualizado exitosamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $this->providerService->delete($id);

        return redirect()->route('provider.index')->with('success', 'Proveedor eliminado exitosamente');
    }

    /**
     * Display the specified resource.
     */
    public function detail(string $id, Request $request)
    {
        $provider = $this->providerService->findOne($id, $request->all());

        return response()->json($provider);
    }
}
