<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Counterparty;
use App\Http\Resources\Counterparty\Resource as CounterpartyResource;
use App\Http\Requests\Counterparty\StoreRequest;
use App\Http\Requests\Counterparty\UpdateRequest;
use Illuminate\Http\JsonResponse;

class CounterpartyController extends Controller
{
    public function index()
    {
		$this->authorize('viewAny', Counterparty::class);
		
		$counterparties = Counterparty::paginate(15);

        return CounterpartyResource::collection($counterparties);
    }

    public function store(StoreRequest $request): JsonResponse
    {
		$this->authorize('create', Counterparty::class);

        $counterparty = Counterparty::query()->create($request->validated());
		
		return (new CounterpartyResource($counterparty))
			->response()
			->setStatusCode(201);
    }

    public function show(Counterparty $counterparty): CounterpartyResource
    {
		$this->authorize('view', $counterparty);

		return (new CounterpartyResource($counterparty));
    }

    public function update(UpdateRequest $request, Counterparty $counterparty): CounterpartyResource
    {
		$this->authorize('update', $counterparty);

		$counterparty->update($request->validated());
		
		return (new CounterpartyResource($counterparty));
    }

    public function destroy(Counterparty $counterparty): JsonResponse
    {
		$this->authorize('delete', $counterparty);

        $counterparty->delete();
		
		return response()->noContent()
			->setStatusCode(204);
    }
}
