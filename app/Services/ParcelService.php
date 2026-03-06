<?php

namespace App\Services;
use App\Models\Parcel;
use Illuminate\Http\Exceptions\HttpResponseException;

class ParcelService {


    private static array $availableStatuses = [
        'waiting', 'paid', 'shipped'
    ];

    public function create(array $data) : Parcel
    {
        $parcel = Parcel::create($data);

        return $parcel->refresh();
    }

    public function update($id, array $dataToUpdate) : Parcel
    {
        return Parcel::updateOrCreate(['id' => $id], $dataToUpdate);
    }

    public function getParcelInfo($id) : Parcel
    {
        return Parcel::whereId($id)->firstOr(function () {
            throw new HttpResponseException(response()->json(['message' => 'Parcel not found'], 404));
        });
    }

    public function delete($id) : void
    {
        $parcel = Parcel::whereId($id)->firstOr(function () {
            throw new HttpResponseException(response()->json(['message' => 'Parcel not found'], 404));
        });

        $parcel->delete();
    }

    public function changeParcelState($id, $state) : Parcel
    {
        $this->validateNewState($state);

        $parcel = Parcel::whereId($id)->firstOr(function () {
            throw new HttpResponseException(response()->json(['message' => 'Parcel not found'], 404));
        });

        if ($parcel->state == "shipped") {
            throw new HttpResponseException(response()->json(['message' => 'Parcel already shipped'], 400));
        }

        $parcel->state = $state;
        $parcel->save();

        return $parcel->refresh();

    }

    private function validateNewState(string $stateToChange): void
    {
        throw_if(
            !in_array($stateToChange, self::$availableStatuses),
            new HttpResponseException(response()->json(['message' => 'Invalid status detected'], 400))
        );
    }

    public function allParcels(): \Illuminate\Database\Eloquent\Collection
    {
        return Parcel::all();
    }

}
