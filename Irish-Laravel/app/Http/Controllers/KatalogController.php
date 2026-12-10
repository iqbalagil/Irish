<?php

namespace App\Http\Controllers;

use App\Models\AkunData;
use App\Models\FeedbackData;
use App\Models\ProductData;

class KatalogController extends Controller
{
    public function home()
    {
        return view('home.index');
    }

    public function index()
    {
        return view('katalog.index');
    }

    public function show(int $id)
    {
        $product = ProductData::where('id', $id)
            ->where('status_pengajuan', 'disetujui')
            ->firstOrFail();

        $feedbacks = FeedbackData::where('product_id', $product->id)
            ->orderByDesc('id')
            ->get();

        $ratedFeedbacks = $feedbacks->whereNotNull('rating');
        $ratingCount = $ratedFeedbacks->count();
        $averageRating = $ratingCount > 0 ? round((float) $ratedFeedbacks->avg('rating'), 1) : 0.0;

        $ratingBreakdown = [];
        for ($star = 5; $star >= 1; $star--) {
            $count = $ratedFeedbacks->where('rating', $star)->count();
            $percent = $ratingCount > 0 ? (int) round(($count / $ratingCount) * 100) : 0;
            $ratingBreakdown[$star] = [
                'count' => $count,
                'percent' => $percent,
            ];
        }

        $prefillName = session('username') ?? '';
        $prefillEmail = '';
        if (session('user_id')) {
            $akun = AkunData::select(['username', 'email'])->find((int) session('user_id'));
            if ($akun) {
                $prefillName = $akun->username ?: $prefillName;
                $prefillEmail = $akun->email ?: '';
            }
        }

        return view('katalog.show', compact(
            'product',
            'feedbacks',
            'ratingCount',
            'averageRating',
            'ratingBreakdown',
            'prefillName',
            'prefillEmail'
        ));
    }
}
