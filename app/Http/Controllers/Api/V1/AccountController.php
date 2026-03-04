<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Account\StoreAddressRequest;
use App\Http\Requests\Api\V1\Account\UpdateAddressRequest;
use App\Http\Requests\Api\V1\Account\UpdateProfileRequest;
use App\Http\Resources\Api\V1\CustomerAddressResource;
use App\Http\Resources\Api\V1\UserResource;
use App\Models\CustomerAddress;
use App\Support\ApiResponder;
use Illuminate\Validation\ValidationException;
use Throwable;

class AccountController extends Controller
{
    use ApiResponder;

    public function profile()
    {
        return $this->success(new UserResource(request()->user()), 'Profile fetched');
    }

    public function updateProfile(UpdateProfileRequest $request)
    {
        try {
            $user = $request->user();
            $user->update($request->validated());

            return $this->success(new UserResource($user->fresh()), 'Profile updated');
        } catch (ValidationException $e) {
            return $this->error('Validation failed', 422, $e->errors());
        } catch (Throwable $e) {
            return $this->error('Profile update failed', 500, ['message' => $e->getMessage()]);
        }
    }

    public function addresses()
    {
        $addresses = request()->user()->addresses()->get();
        return $this->success(CustomerAddressResource::collection($addresses), 'Addresses fetched');
    }

    public function storeAddress(StoreAddressRequest $request)
    {
        try {
            $address = request()->user()->addresses()->create($request->validated());
            return $this->success(new CustomerAddressResource($address), 'Address created', 201);
        } catch (ValidationException $e) {
            return $this->error('Validation failed', 422, $e->errors());
        } catch (Throwable $e) {
            return $this->error('Address create failed', 500, ['message' => $e->getMessage()]);
        }
    }

    public function updateAddress(UpdateAddressRequest $request, CustomerAddress $address)
    {
        try {
            if ((int) $address->user_id !== (int) $request->user()->id) {
                return $this->error('Address not found', 404);
            }

            $address->update($request->validated());
            return $this->success(new CustomerAddressResource($address->fresh()), 'Address updated');
        } catch (ValidationException $e) {
            return $this->error('Validation failed', 422, $e->errors());
        } catch (Throwable $e) {
            return $this->error('Address update failed', 500, ['message' => $e->getMessage()]);
        }
    }

    public function deleteAddress(CustomerAddress $address)
    {
        try {
            if ((int) $address->user_id !== (int) request()->user()->id) {
                return $this->error('Address not found', 404);
            }

            $address->delete();
            return $this->success(null, 'Address deleted');
        } catch (Throwable $e) {
            return $this->error('Address delete failed', 500, ['message' => $e->getMessage()]);
        }
    }
}
