<?php

namespace App\Http\Controllers;

use App\CompanyProjectQuotation;
use App\Services\QuotationService;
use Illuminate\Http\Request;

class QuotationController extends Controller
{
    public function resetQuotation($quotation_number) {
        QuotationService::deleteQuotation($quotation_number);

        return response()->json(['success' => true]);
    }
}
