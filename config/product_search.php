<?php
function normalizeProductSearchToken($token) {
    $token = mb_strtolower($token, 'UTF-8');
    static $diacriticMap = [
        'á' => 'a', 'à' => 'a', 'ả' => 'a', 'ã' => 'a', 'ạ' => 'a',
        'ă' => 'a', 'ắ' => 'a', 'ằ' => 'a', 'ẳ' => 'a', 'ẵ' => 'a', 'ặ' => 'a',
        'â' => 'a', 'ấ' => 'a', 'ầ' => 'a', 'ẩ' => 'a', 'ẫ' => 'a', 'ậ' => 'a',
        'é' => 'e', 'è' => 'e', 'ẻ' => 'e', 'ẽ' => 'e', 'ẹ' => 'e',
        'ê' => 'e', 'ế' => 'e', 'ề' => 'e', 'ể' => 'e', 'ễ' => 'e', 'ệ' => 'e',
        'í' => 'i', 'ì' => 'i', 'ỉ' => 'i', 'ĩ' => 'i', 'ị' => 'i',
        'ó' => 'o', 'ò' => 'o', 'ỏ' => 'o', 'õ' => 'o', 'ọ' => 'o',
        'ô' => 'o', 'ố' => 'o', 'ồ' => 'o', 'ổ' => 'o', 'ỗ' => 'o', 'ộ' => 'o',
        'ơ' => 'o', 'ớ' => 'o', 'ờ' => 'o', 'ở' => 'o', 'ỡ' => 'o', 'ợ' => 'o',
        'ú' => 'u', 'ù' => 'u', 'ủ' => 'u', 'ũ' => 'u', 'ụ' => 'u',
        'ư' => 'u', 'ứ' => 'u', 'ừ' => 'u', 'ử' => 'u', 'ữ' => 'u', 'ự' => 'u',
        'ý' => 'y', 'ỳ' => 'y', 'ỷ' => 'y', 'ỹ' => 'y', 'ỵ' => 'y',
        'đ' => 'd'
    ];

    return strtr($token, $diacriticMap);
}

function getProductSearchScore($productName, $keyword) {
    $queryTokens = preg_split('/[\s\p{P}\p{S}]+/u', trim($keyword), -1, PREG_SPLIT_NO_EMPTY);
    $nameTokens = preg_split('/[\s\p{P}\p{S}]+/u', trim($productName), -1, PREG_SPLIT_NO_EMPTY);
    if (!$queryTokens || !$nameTokens) {
        return false;
    }

    $usedNameTokens = [];
    $score = 0;
    foreach ($queryTokens as $queryToken) {
        $queryTokenLower = mb_strtolower($queryToken, 'UTF-8');
        $normalizedQueryToken = normalizeProductSearchToken($queryToken);
        $hasDiacritics = $queryTokenLower !== $normalizedQueryToken;
        $matchedIndex = null;
        $matchedExact = false;

        foreach ($nameTokens as $index => $nameToken) {
            if (isset($usedNameTokens[$index])) {
                continue;
            }

            if ($hasDiacritics) {
                $candidate = mb_strtolower($nameToken, 'UTF-8');
                $matches = mb_strlen($queryTokenLower, 'UTF-8') <= 2
                    ? $candidate === $queryTokenLower
                    : mb_strpos($candidate, $queryTokenLower, 0, 'UTF-8') === 0;
                $isExact = $candidate === $queryTokenLower;
            } else {
                $candidate = normalizeProductSearchToken($nameToken);
                $matches = strlen($normalizedQueryToken) <= 2
                    ? $candidate === $normalizedQueryToken
                    : strpos($candidate, $normalizedQueryToken) === 0;
                if (strlen($normalizedQueryToken) === 1) {
                    $matches = strpos($candidate, $normalizedQueryToken) === 0;
                }
                $isExact = $candidate === $normalizedQueryToken;
            }

            if ($matches && ($matchedIndex === null || ($isExact && !$matchedExact))) {
                $matchedIndex = $index;
                $matchedExact = $isExact;
            }
        }

        if ($matchedIndex === null) {
            return false;
        }

        $usedNameTokens[$matchedIndex] = true;
        $score += $matchedExact ? 10 : 5;
    }

    return $score;
}

function filterProductsBySearch(array $products, $keyword) {
    if (trim((string) $keyword) === '') {
        return $products;
    }

    $matches = [];
    foreach ($products as $index => $product) {
        $score = getProductSearchScore($product['tensp'], $keyword);
        if ($score !== false) {
            $matches[] = ['product' => $product, 'score' => $score, 'index' => $index];
        }
    }

    usort($matches, static function ($first, $second) {
        if ($first['score'] !== $second['score']) {
            return $second['score'] <=> $first['score'];
        }
        return $first['index'] <=> $second['index'];
    });

    return array_column($matches, 'product');
}
