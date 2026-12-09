<?php

declare(strict_type=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Counterparty;
use App\Resourсes\Counterparty\Resource as CounterpartyResource;
use App\Http\Requests\Counterparty\StoreRequest;
use App\Http\Requests\Counterparty\UpdateRequest;
use Illuminate\Http\JsonResponse;

class CounterpartyController extends Controller
{
    public function index()
    {
		$counterparties = Counterparty::paginate(15);

        return CounterpartyResource::collection($counterparties);
    }

    public function store(StoreRequest $request): JsonResponse
    {
        $counterparty = Counterparty::query()->create($request->validated());
		
		return (new CounterpartyResource($counterparty))
			->response()
			->setStatusCode(201);
    }

    public function show(Counterparty $counterparty): JsonResponse
    {
		return (new CounterpartyResource($counterparty));
    }

    public function update(UpdateRequest $request, Counterparty $counterparty): CounterpartyResource
    {
		$counterparty->update($request->validated());
		
		return (new CounterpartyResource($counterparty));
    }

    public function destroy(Counterparty $counterparty): JsonResponse
    {
        $counterparty->delete();
		
		return response()->noContent()
			->setStatusCode(204);
    }
}
