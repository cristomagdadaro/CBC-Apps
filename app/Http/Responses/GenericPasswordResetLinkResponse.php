<?php

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Laravel\Fortify\Contracts\FailedPasswordResetLinkRequestResponse as FailedContract;
use Laravel\Fortify\Contracts\SuccessfulPasswordResetLinkRequestResponse as SuccessfulContract;

/**
 * Anti-enumeration response for password reset link requests.
 *
 * Fortify's stock FailedPasswordResetLinkRequestResponse throws a
 * ValidationException ("We can't find a user with that email address")
 * while the Successful one returns 200 — the differing responses let
 * anyone enumerate valid employee email accounts via /forgot-password.
 *
 * Both contracts are bound to this class so the response is identical
 * whether or not the account exists.
 */
class GenericPasswordResetLinkResponse implements FailedContract, SuccessfulContract
{
    public function __construct(protected ?string $status = null)
    {
        // $status is intentionally ignored — see class docblock.
    }

    public function toResponse($request)
    {
        $message = __('If an account exists for this email address, a password reset link has been sent.');

        return $request->wantsJson()
            ? new JsonResponse(['message' => $message], 200)
            : back()->with('status', $message);
    }
}