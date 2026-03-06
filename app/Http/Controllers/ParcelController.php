<?php

namespace App\Http\Controllers;

use App\Http\Requests\ParcelRequest;
use App\Services\ParcelService;
use Illuminate\Http\Request;

class ParcelController extends BaseController
{

    private ?ParcelService $parcelService;

    public function __construct(ParcelService $service)
    {
        $this->parcelService = $service;
    }


    public function createParcel(ParcelRequest $request)
    {
        $data = $request->validated();

        $this->parcelService->create($data);

        return $this->successResponse('Parcel created successfully');
    }


    public function parcelInfo($id)
    {
        $parcelInfo = $this->parcelService->getParcelInfo($id);

        return $this->successResponse('', $parcelInfo->toArray());
    }

    public function updateParcel($id, Request $request)
    {
        $dataToUpdate = $request->toArray();

        $parcel = $this->parcelService->update($id, $dataToUpdate);

        return $this->successResponse('Parcel updated successfully', $parcel);
    }

    public function deleteParcel($id)
    {
        $this->parcelService->delete($id);

        return $this->successResponse('Parcel deleted successfully');
    }


    public function changeParcelState($id, $stateToChange)
    {
        $this->parcelService->changeParcelState($id, $stateToChange);

        return $this->successResponse('Parcel state changed successfully to ' . $stateToChange);
    }

    public function parcels()
    {
        $parcels = $this->parcelService->allParcels();

        return $this->successResponse('Parcels retrieved', $parcels);
    }
}
