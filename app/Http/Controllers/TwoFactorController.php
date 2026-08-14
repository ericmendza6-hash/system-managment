<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PragmaRX\Google2FA\Google2FA;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

class TwoFactorController extends Controller
{
    protected Google2FA $google2fa;

    public function __construct()
    {
        $this->google2fa = new Google2FA();
    }

    /**
     * Display the 2FA security page.
     */
    public function index()
    {
        $user = auth()->user();

        return view('profile.two-factor', [
            'enabled' => (bool) $user->two_factor_enabled,
        ]);
    }

    /**
     * Generate a new 2FA secret and QR code.
     */
    public function setup()
    {
        $user = auth()->user();

        // Generate a new secret
        $secret = $this->google2fa->generateSecretKey();

        // Store the secret temporarily in the user's record
        $user->two_factor_secret = $secret;
        $user->two_factor_enabled = false;
        $user->save();

        // Generate the Google Authenticator URL
        $qrCodeUrl = $this->google2fa->getQRCodeUrl(
            config('app.name', 'School Management System'),
            $user->email,
            $secret
        );
        \Log::info('2FA SETUP', [
    'secret' => $secret,
    'qr_url' => $qrCodeUrl,
]);

        // Generate QR code
        $renderer = new ImageRenderer(
            new RendererStyle(220),
            new \BaconQrCode\Renderer\Image\SvgImageBackEnd()
        );

        $writer = new Writer($renderer);

        $qrCodeSvg = $writer->writeString($qrCodeUrl);

        return view('profile.two-factor-setup', [
            'qrCodeUrl' => $qrCodeUrl,
            'secret' => $secret,
            'qrCodeSvg' => $qrCodeSvg,
        ]);
    }

    /**
     * Verify the 6-digit code and enable 2FA.
     */
    public function enable(Request $request)
    {
        $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $user = auth()->user();

        // Get the exact secret stored for this user
        $secret = $user->two_factor_secret;

        if (!$secret) {
            return redirect()
                ->route('profile.2fa')
                ->with(
                    'error',
                    'No 2FA setup was found. Please start the setup again.'
                );
        }

        // Verify the Google Authenticator code
        $valid = $this->google2fa->verifyKey(
            $secret,
            $request->code,
            2
        );

        if (!$valid) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'Invalid verification code. Make sure you are using the current code from Google Authenticator.'
                );
        }

        // Enable 2FA
        $user->two_factor_enabled = true;
        $user->save();

        return redirect()
            ->route('profile.2fa')
            ->with(
                'success',
                'Two-factor authentication enabled successfully.'
            );
    }

    /**
     * Disable 2FA.
     */
    public function disable()
    {
        $user = auth()->user();

        $user->two_factor_enabled = false;
        $user->two_factor_secret = null;
        $user->two_factor_recovery_codes = null;

        $user->save();

        return redirect()
            ->route('profile.2fa')
            ->with(
                'success',
                'Two-factor authentication disabled successfully.'
            );
    }
}