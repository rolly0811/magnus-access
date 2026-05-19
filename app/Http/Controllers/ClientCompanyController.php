<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use App\Company;
use App\PaymentCollection;
use App\HandlerTransaction;
use App\FinanceTransaction;
use App\PODetails;
use App\CompanyDocument;
use App\User;
use App\DirectorySummary;
class ClientCompanyController extends Controller
{
    public function index() {
        return view('client.company-details.index');
    }
        
}
