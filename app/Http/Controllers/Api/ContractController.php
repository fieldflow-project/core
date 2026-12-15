<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Contract;
use Illuminate\Http\Request;
use App\Http\Resources\Contract\Resource as ContractResource;
use App\Http\Requests\Contract\StoreRequest;
use App\Http\Requests\Contract\UpdateRequest;
use Illuminate\Http\JsonResponse;

class ContractController extends Controller
{
    public function index()
    {
        $contracts = Contract::paginate(15);
		
		return ContractResource::collection($contracts);
    }

    public function store(StoreRequest $request)
    {
        $contract = Contract::query()->create($request->validated());
		
		return (new ContractResource($contract))
			->response()
			->setStatusCode(201);
    }

    public function show(Contract $contract)
    {
        return (new ContractResource($contract));
    }

    public function update(UpdateRequest $request, Contract $contract)
    {
        $contract->update($request->validated());

        return (new ContractResource($contract));
    }

    public function destroy(Contract $contract)
    {
        $contract->delete();
		
		return response()
			->noContent()
			->setStatusCode(204);
    }
}
