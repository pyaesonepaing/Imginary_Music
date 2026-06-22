<?php

namespace App\Services;

use App\Models\LoyaltyAccount;
use App\Models\LoyaltyPointRange;
use App\Models\LoyaltyTransaction;

class LoyaltyService
{
    public float $pointsPerDollar = 1.5; // 1.5 points = $1 discount

    public function awardPoints(int $userId, string $actionType, float $amount, string $sourceType, ?int $sourceId): float
    {
        $range = LoyaltyPointRange::where('action_type', $actionType)
            ->where('is_active', true)
            ->where('min_amount', '<=', $amount)
            ->where(function ($q) use ($amount) {
                $q->whereNull('max_amount')->orWhere('max_amount', '>=', $amount);
            })
            ->orderBy('min_amount', 'desc')
            ->first();

        $points = (float) ($range?->points_awarded ?? 0);

        if ($points <= 0) return 0;

        $account = LoyaltyAccount::firstOrCreate(['user_id' => $userId], ['balance_points' => 0]);
        $account->increment('balance_points', $points);

        LoyaltyTransaction::create([
            'user_id' => $userId,
            'type' => 'earn',
            'source_type' => $sourceType,
            'source_id' => $sourceId,
            'points' => $points,
            'note' => "Earn from {$actionType}",
        ]);

        return $points;
    }

    public function pointsToDiscount(float $points): float
    {
        return $points / $this->pointsPerDollar;
    }
}
