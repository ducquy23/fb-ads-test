<?php

namespace App\Http\Controllers;

use App\Models\FacebookAdAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class FacebookController extends Controller
{
    /**
    * Trang chính: hiển thị nút Login Facebook
    * và (nếu có) danh sách tài khoản quảng cáo.
    */
    public function index()
    {
        $adAccounts = FacebookAdAccount::orderBy('name')
            ->get()
            ->map(function (FacebookAdAccount $account) {
                return [
                    'id'             => $account->facebook_id,
                    'account_id'     => $account->account_id,
                    'name'           => $account->name,
                    'account_status' => $account->account_status,
                    'currency'       => $account->currency,
                ];
            })
            ->values()
            ->all();

        return view('facebook', [
            'adAccounts' => $adAccounts,
        ]);
    }

    /**
    * Redirect người dùng sang trang đăng nhập Facebook.
    */
    public function redirect()
    {
        $clientId = config('services.facebook.client_id');
        $redirectUri = config('services.facebook.redirect');

        if (! $clientId || ! $redirectUri) {
            return redirect('/')
                ->with('error', 'Chưa cấu hình FACEBOOK_CLIENT_ID hoặc FACEBOOK_REDIRECT_URI trong file .env');
        }

        $state = Str::random(40);
        session(['facebook_oauth_state' => $state]);

        $query = http_build_query([
            'client_id'     => $clientId,
            'redirect_uri'  => $redirectUri,
            'state'         => $state,
            // quyền tối thiểu để đọc tài khoản quảng cáo
            'scope'         => 'ads_read,ads_management',
            'response_type' => 'code',
        ]);

        $authUrl = 'https://www.facebook.com/v21.0/dialog/oauth?' . $query;

        return redirect()->away($authUrl);
    }

    /**
    * Callback sau khi Facebook xác thực.
    * Đổi code lấy access_token rồi gọi Graph API /me/adaccounts.
    */
    public function callback(Request $request)
    {
        $storedState = session('facebook_oauth_state');
        session()->forget('facebook_oauth_state');

        if (! $storedState || $storedState !== $request->query('state')) {
            return redirect('/')
                ->with('error', 'Xác thực Facebook không hợp lệ (sai state). Vui lòng thử lại.');
        }

        $code = $request->query('code');

        if (! $code) {
            $errorDescription = $request->query('error_description') ?? 'Thiếu mã xác thực từ Facebook.';

            return redirect('/')
                ->with('error', 'Đăng nhập Facebook thất bại: ' . $errorDescription);
        }

        $clientId = config('services.facebook.client_id');
        $clientSecret = config('services.facebook.client_secret');
        $redirectUri = config('services.facebook.redirect');

        if (! $clientId || ! $clientSecret || ! $redirectUri) {
            return redirect('/')
                ->with('error', 'Chưa cấu hình đủ thông tin Facebook (CLIENT_ID / CLIENT_SECRET / REDIRECT_URI).');
        }

        // Đổi code sang access token
        $tokenResponse = Http::get('https://graph.facebook.com/v21.0/oauth/access_token', [
            'client_id'     => $clientId,
            'client_secret' => $clientSecret,
            'redirect_uri'  => $redirectUri,
            'code'          => $code,
        ]);

        if (! $tokenResponse->successful()) {
            return redirect('/')
                ->with('error', 'Không lấy được access token từ Facebook: ' . $tokenResponse->body());
        }

        $accessToken = $tokenResponse->json('access_token');

        if (! $accessToken) {
            return redirect('/')
                ->with('error', 'Facebook không trả về access token.');
        }

        // Gọi API lấy danh sách tài khoản quảng cáo
        $adsResponse = Http::get('https://graph.facebook.com/v21.0/me/adaccounts', [
            'access_token' => $accessToken,
            'fields'       => 'id,account_id,name,account_status,currency',
            'limit'        => 500,
        ]);

        if (! $adsResponse->successful()) {
            return redirect('/')
                ->with('error', 'Không lấy được danh sách tài khoản quảng cáo: ' . $adsResponse->body());
        }

        $adAccounts = $adsResponse->json('data') ?? [];

        // Lấy thông tin user Facebook để gắn vào bản ghi (nếu cần dùng sau này)
        $meResponse = Http::get('https://graph.facebook.com/v21.0/me', [
            'access_token' => $accessToken,
            'fields'       => 'id,name',
        ]);

        $facebookUserId = $meResponse->successful()
            ? $meResponse->json('id')
            : null;

        // Lưu/ cập nhật vào database
        foreach ($adAccounts as $account) {
            if (! isset($account['id'])) {
                continue;
            }

            FacebookAdAccount::updateOrCreate(
                ['facebook_id' => $account['id']],
                [
                    'facebook_user_id' => $facebookUserId,
                    'account_id'       => $account['account_id'] ?? null,
                    'name'             => $account['name'] ?? null,
                    'account_status'   => $account['account_status'] ?? null,
                    'currency'         => $account['currency'] ?? null,
                    'data'             => $account,
                ],
            );
        }

        // Lấy lại từ DB để hiển thị (đảm bảo dữ liệu đang show chính là dữ liệu đã lưu)
        $storedAccountsQuery = FacebookAdAccount::query();

        if ($facebookUserId) {
            $storedAccountsQuery->where('facebook_user_id', $facebookUserId);
        }

        $storedAccounts = $storedAccountsQuery
            ->orderBy('name')
            ->get()
            ->map(function (FacebookAdAccount $account) {
                return [
                    'id'             => $account->facebook_id,
                    'account_id'     => $account->account_id,
                    'name'           => $account->name,
                    'account_status' => $account->account_status,
                    'currency'       => $account->currency,
                ];
            })
            ->values()
            ->all();

        return view('facebook', [
            'adAccounts' => $storedAccounts,
        ]);
    }
}


