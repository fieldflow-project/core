<?php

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
        $contracts = Contract::pagenate(15);
		
		return ContractResource::collection($contracts);
    }

    public function store(StoreRequest $request)
    {
        $contract = Contract::query()->create($request->validated);
		
		return (new ContractRecourse($contract))
			->response()
			->setStatusCode(201);
    }

    public function show(Contract $contract)
    {
        return (new ContractRecourse($contract));
    }

    public function update(UpdateRequest $request, Contract $contract)
    {
        $contract->update()
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Contract $contract)
    {
        //
    }
}
