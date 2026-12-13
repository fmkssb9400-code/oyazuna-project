<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Company;
use App\Models\Prefecture;
use App\Models\BuildingType;
use App\Models\ServiceCategory;
use App\Models\ServiceMethod;
use App\Models\QuoteRequest;
use App\Models\QuoteRecipient;
use App\Models\EmailSettings;
use App\Models\ConsultationSubmission;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cache;

class QuoteController extends Controller
{
    public function create(Request $request)
    {
        $prefectures = Prefecture::all();
        $buildingTypes = BuildingType::all();
        $serviceCategories = ServiceCategory::all();
        $serviceMethods = ServiceMethod::all();

        // Get target companies
        $compareIds = session('compare_company_ids', []);
        $targetCompanies = [];

        if (!empty($compareIds)) {
            // From compare
            $targetCompanies = Company::published()->whereIn('id', $compareIds)->get();
        }
        // Remove automatic company selection - only show user-selected companies

        return view('quote.create', compact(
            'prefectures', 
            'buildingTypes', 
            'serviceCategories', 
            'serviceMethods',
            'targetCompanies'
        ));
    }

    public function store(Request $request)
    {
        // 2026-10: 入力負担を減らすため9項目(依頼者区分・会社名・担当者名・メール・電話・
        // 都道府県・建物名・階数・作業内容)に絞った。建物種別・作業規模・希望時期は
        // フォームで聞かず、送信後の個別の打ち合わせで確認する運用に変更(DB側も
        // nullable化済み: 2026_10_02_084822_make_quote_requests_detail_fields_nullable)。
        // 法人のみ受付(個人は対象外)。client_kindはcorp固定。
        $request->merge(['client_kind' => 'corp']);
        // 受付メールを入力されたアドレスへ自動送信するため、宛名や本文に使う欄のURLは拒否する(迷惑メールの踏み台対策)
        $noUrl = 'not_regex:~(https?://|www\.|[a-z0-9-]+\.(com|net|org|info|biz|jp|cn|ru|xyz|top|io)(?![a-z]))~i';

        $validated = $request->validate([
            'client_kind' => 'required|in:corp',
            'company_name' => ['required', 'string', 'max:255', $noUrl],
            'name' => ['required', 'string', 'max:255', $noUrl],
            'email' => 'required|email|max:255',
            'phone' => ['nullable', 'string', 'max:255', new \App\Rules\JapanesePhone],
            'prefecture_id' => 'required|exists:prefectures,id',
            'building_name' => ['nullable', 'string', 'max:255', $noUrl],
            'floors' => 'required|integer|min:1',
            'service_category_id' => 'required|exists:service_categories,id',
            'wishlist_companies' => 'nullable|string', // JSON string of selected companies
            'note' => ['nullable', 'string', 'max:1000', $noUrl], // シミュレーターの内容
        ], [
            'company_name.not_regex' => '会社名にURLは入力できません。',
            'name.not_regex' => 'ご担当者名にURLは入力できません。',
            'building_name.not_regex' => '建物名にURLは入力できません。',
            'note.not_regex' => '添付内容にURLは入力できません。',
        ]);

        // Rate limiting check
        $rateLimitKey = 'quote_request:' . $validated['email'] . ':' .
                       $validated['prefecture_id'] . ':' .
                       $validated['floors'] . ':' .
                       $validated['service_category_id'];

        if (Cache::has($rateLimitKey)) {
            return back()->withErrors(['email' => '同じ条件での見積もり依頼は30分間に1回までです。']);
        }

        // Create quote request
        $quoteRequest = QuoteRequest::create($validated);

        // Determine target companies
        $compareIds = session('compare_company_ids', []);
        $targetCompanies = [];
        $wishlistCompanies = [];

        // Parse wishlist companies from form data
        if (!empty($validated['wishlist_companies'])) {
            $wishlistData = json_decode($validated['wishlist_companies'], true);
            if (is_array($wishlistData)) {
                $wishlistCompanyIds = collect($wishlistData)->pluck('id')->filter();
                $wishlistCompanies = Company::published()->whereIn('id', $wishlistCompanyIds)->get();
            }
        }

        // 空のCollectionは empty() が false になるため count() で判定する
        if (count($wishlistCompanies) > 0) {
            // Use wishlist companies
            $targetCompanies = $wishlistCompanies;
            // type列は enum('bulk','single') のため 'wishlist' は保存できない
            $quoteRequest->update(['type' => 'bulk']);
        } elseif (!empty($compareIds)) {
            // Use compare companies
            $targetCompanies = Company::published()->whereIn('id', $compareIds)->get();
            $quoteRequest->update(['type' => 'bulk']);
        } else {
            // Use filter-based matching
            $filters = [
                'prefecture_id' => $validated['prefecture_id'],
                'floors' => $validated['floors'],
                'service_category_id' => $validated['service_category_id'],
            ];

            $targetCompanies = Company::forQuote($filters)
                ->orderByDesc('rank_score')
                ->take(5)
                ->get();
        }

        // 記録で失敗しても依頼に気づけるよう、先に通知する
        $this->notifyAdmin($quoteRequest, $targetCompanies);
        $this->sendReceipt($quoteRequest);

        // 掲載企業へは自動送信しない。候補を記録して管理者に知らせ、内容を確認してから共有する
        foreach ($targetCompanies as $company) {
            QuoteRecipient::create([
                'quote_request_id' => $quoteRequest->id,
                'company_id' => $company->id,
                'delivery_status' => 'queued',
            ]);
        }

        // Set rate limit
        Cache::put($rateLimitKey, true, now()->addMinutes(30));

        // Clear compare session
        session()->forget('compare_company_ids');

        // Record consultation submission
        ConsultationSubmission::create([
            'session_id' => session()->getId(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'form_data' => json_encode([
                'client_kind' => $validated['client_kind'],
                'name' => $validated['name'],
                'email' => $validated['email'],
                'prefecture_id' => $validated['prefecture_id'],
                'service_category_id' => $validated['service_category_id'],
                'target_companies_count' => $targetCompanies->count(),
            ]),
            'submitted_at' => now(),
        ]);

        return redirect()->route('quote.complete')->with('quote_request', $quoteRequest);
    }

    public function complete()
    {
        $quoteRequest = session('quote_request');
        
        return view('quote.complete', compact('quoteRequest'));
    }

    private function notifyAdmin($quoteRequest, $companies)
    {
        $adminEmail = EmailSettings::getValue('quote_notification_email');
        if (!$adminEmail) {
            \Log::error('Quote notification address is not set', ['quote_request_id' => $quoteRequest->id]);
            return;
        }

        $candidates = collect($companies)
            ->map(fn ($c) => "・{$c->name} " . ($c->email_quote ?: '(メール未登録)'))
            ->implode("\n");

        $body = implode("\n", [
            "見積もり依頼を受け付けました。(依頼ID: {$quoteRequest->id} / 案件番号: {$quoteRequest->public_id})",
            '掲載企業へは自動送信していません。内容を確認して共有してください。',
            '',
            '会社名: ' . $quoteRequest->company_name,
            '担当者: ' . $quoteRequest->name,
            'メール: ' . $quoteRequest->email,
            '電話: ' . ($quoteRequest->phone ?: '未記入'),
            '都道府県: ' . ($quoteRequest->prefecture->name ?? ''),
            '建物名: ' . ($quoteRequest->building_name ?: '未記入'),
            '階数: ' . $quoteRequest->floors,
            '作業内容: ' . ($quoteRequest->serviceCategory->label ?? ''),
            ...($quoteRequest->note ? ['', '■添付内容', $quoteRequest->note] : []),
            '',
            '■候補企業',
            $candidates ?: '該当なし',
        ]);

        try {
            Mail::raw($body, function ($message) use ($adminEmail, $quoteRequest) {
                $message->from(
                    EmailSettings::getValue('quote_from_email', 'noreply@oyazuna.com'),
                    EmailSettings::getValue('quote_from_name', 'オヤズナ')
                )
                    ->replyTo($quoteRequest->email)
                    ->to($adminEmail)
                    ->subject('[管理者通知] 新しい見積もり依頼');
            });
        } catch (\Exception $e) {
            \Log::error('Quote admin notification failed', [
                'quote_request_id' => $quoteRequest->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    // 依頼した方への受付メール。返信は管理者の通知先に届く
    private function sendReceipt($quoteRequest)
    {
        $oneLine = fn ($v) => trim(preg_replace('/\s+/u', ' ', (string) $v));

        $body = implode("\n", [
            $oneLine($quoteRequest->company_name),
            $oneLine($quoteRequest->name) . ' 様',
            '',
            'この度はオヤズナから見積もりをご依頼いただき、ありがとうございます。',
            '以下の内容で受け付けました。',
            '',
            '━━━━━━━━━━━━━━',
            '案件番号: ' . $quoteRequest->public_id,
            '都道府県: ' . ($quoteRequest->prefecture->name ?? ''),
            '建物名　: ' . ($oneLine($quoteRequest->building_name) ?: '未記入'),
            '階数　　: ' . $quoteRequest->floors . '階',
            '作業内容: ' . ($quoteRequest->serviceCategory->label ?? ''),
            '━━━━━━━━━━━━━━',
            '',
            '対応の体制が整い次第、改めてご連絡いたします。',
            '今しばらくお待ちください。',
            '',
            '内容に誤りがある場合や、お心当たりがない場合は、このメールへご返信ください。',
            '',
            'オヤズナ',
            'https://oyazuna.com',
        ]);

        try {
            Mail::raw($body, function ($message) use ($quoteRequest) {
                $message->from(
                    EmailSettings::getValue('quote_from_email', 'noreply@oyazuna.com'),
                    EmailSettings::getValue('quote_from_name', 'オヤズナ')
                )
                    ->to($quoteRequest->email)
                    ->subject("【オヤズナ】お見積もり依頼を受け付けました(案件番号: {$quoteRequest->public_id})");

                if ($replyTo = EmailSettings::getValue('quote_notification_email')) {
                    $message->replyTo($replyTo);
                }
            });
        } catch (\Exception $e) {
            \Log::error('Quote receipt mail failed', [
                'quote_request_id' => $quoteRequest->id,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
