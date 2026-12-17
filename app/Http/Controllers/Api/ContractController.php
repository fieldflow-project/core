<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Contract;
use App\Http\Resources\Contract\Resource as ContractResource;
use App\Http\Requests\Contract\StoreRequest;
use App\Http\Requests\Contract\UpdateRequest;
use Illuminate\Http\JsonResponse;

class ContractController extends Controller
{
    public function index()
    {
		$this->authorize('viewAny', Contract::class);
		
        $contracts = Contract::paginate(15);
		
		return ContractResource::collection($contracts);
    }

    public function store(StoreRequest $request): JsonResponse
    {
		$this->authorize('create', Contract::class);

        $contract = Contract::query()->create($request->validated());
		
		return (new ContractResource($contract))
			->response()
			->setStatusCode(201);
    }

    public function show(Contract $contract): ContractResource
    {
		$this->authorize('view', $contract);

        return (new ContractResource($contract));
    }

    public function update(UpdateRequest $request, Contract $contract): ContractResource
    {
		$this->authorize('update', $contract);

        $contract->update($request->validated());

        return (new ContractResource($contract));
    }

    public function destroy(Contract $contract): JsonResponse
    {
		$this->authorize('delete', $contract);

        $contract->delete();
		
		return response()
			->noContent()
			->setStatusCode(204);
    }
}
