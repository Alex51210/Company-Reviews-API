<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TopCompaniesController extends Controller
{
    public function getTopRatedCompanies(): JsonResponse
    {
        try {
            $sql = "
                SELECT
                    companies.id,
                    companies.name,
                    companies.logo,
                    companies.description,
                    ROUND(AVG(comments.rating), 2) as average_rating,
                    COUNT(comments.id) as total_ratings
                FROM comments
                INNER JOIN companies ON comments.company_id = companies.id
                GROUP BY companies.id, companies.name, companies.logo, companies.description
                ORDER BY average_rating DESC
                LIMIT 10
            ";

            $results = DB::select($sql);

            $topCompanies = collect($results)->map(function($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->name,
                    'logo' => $item->logo,
                    'description' => $item->description,
                    'average_rating' => (float) $item->average_rating,
                    'total_ratings' => $item->total_ratings,
                    'total_comments' => $item->total_ratings,
                ];
            });

            return response()->json([
                'success' => true,
                'data' => [
                    'top_companies' => $topCompanies,
                    'total_companies_with_ratings' => $topCompanies->count(),
                    'overall_average_rating' => $topCompanies->count() > 0 ?
                        round($topCompanies->avg('average_rating'), 2) : 0
                ],
                'message' => 'Top 10 companies retrieved successfully'
            ], Response::HTTP_OK);

        } catch (\Exception $e) {
            Log::error('Error in TopCompaniesController: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve top companies'
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
