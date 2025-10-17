<?php

namespace App\Helper;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use App\Models\order\Proposal;
use App\Models\order\Spk;
use App\Models\dfinance\InvoiceDetails;
use App\Models\dfinance\Invoice;
use App\Models\Districts;
use App\Models\Order;
use App\Models\order\Order as OrderV2;
use App\Models\hrd\Office;
use Illuminate\Support\Facades\DB;
use App\Models\dteknik\TeknikTeam;
use App\Models\Provinces;
use App\Models\Regencies;
use App\Models\Villages;
use App\Models\dteknik\TeknikReference;
use Illuminate\Support\Facades\Http;

class Tcl {


	public static function defaultPassword(){
		$defaultcharacter = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
		$defaultPassword = "";
		for ( $i=0; $i <=6 ; $i++ ){
			$randomIndex = rand(1, strlen($defaultcharacter));
			$getString = substr($defaultcharacter, $randomIndex, 1);
			$defaultPassword .= $getString;
		}

		return $defaultPassword;
	}

	public static function decodeJwt($jwt){
		$key = config("jwt.secret");
		$decoded = JWT::decode($jwt, new Key($key, 'HS256'));
		return $decoded;
	}
	
}

?>