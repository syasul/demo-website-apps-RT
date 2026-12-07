<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PrivacyController extends Controller
{
    use ApiResponse;

    /**
     * UU PDP: Export personal data of the authenticated user.
     */
    public function exportMyData(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        return $this->success([
            'exported_at' => now()->toIso8601String(),
            'user' => [
                'id' => $user->id,
                'tenant_id' => $user->tenant_id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'status' => $user->status,
                'roles' => $user->getRoleNames(),
                'created_at' => $user->created_at?->toIso8601String(),
            ],
        ]);
    }

    /**
     * UU PDP: Anonymize and soft-delete the authenticated user account.
     */
    public function deleteMyAccount(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        DB::transaction(function () use ($user): void {
            $user->tokens()->delete();
            $user->update([
                'name' => 'Deleted User',
                'email' => null,
                'phone' => null,
                'status' => 'suspended',
            ]);
            $user->delete();
        });

        return $this->success(message: 'Akun Anda telah dianonimisasi dan dihapus sesuai hak UU PDP.');
    }
}
