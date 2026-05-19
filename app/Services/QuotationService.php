<?php

namespace App\Services;

use App\CompanyProjectQuotation;
use App\CompanyProjectSOA;

class QuotationService {
    
    public static function getQuotationByNumber($quotation_number) {
        $quotation = CompanyProjectQuotation::where('quotation_number', $quotation_number)->first();
        return $quotation;
    }

    public static function deleteSOA($quotation_number) {
        $quotation = self::getQuotationByNumber($quotation_number);
        CompanyProjectSOA::where('project_id', $quotation->project_id)->delete();
        return true;
    }
    
    public static function deleteQuotation($quotation_number) {
        CompanyProjectQuotation::where('quotation_number', $quotation_number)->delete();
        return true;
    }
}