<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use Carbon\Carbon;
use DB;
class LedgerController extends Controller
{
    public function index(){
        return view('reports.ledger');
    }
    public function fetchledger(Request $request)
    {
        $mytime = Carbon::now()->format('Y-m-d');
        $from = $request->from;
        $to = $request->to;

        // Ledger data
        if ($from != '' && $to != '') {
            $ledger = DB::table('tbl_cash_flows')
                ->whereDate('cf_date', '>=', $from)
                ->whereDate('cf_date', '<=', $to)
                ->get();
        } else {
            $ledger = DB::table('tbl_cash_flows')
                ->whereDate('cf_date', '=', $mytime)
                ->get();
        }

        // Start HTML table
        $output = '
        <table class="table-sm table-condensed w-100" style="color: black;border: 2px solid black">
            <thead>
                <tr style="background-color:gray;color: black; border: 2px solid black; font-size:18px;">
                    <th class="text-left" style="border: 2px solid black; font-size:18px;"><strong>Date</strong></th>
                    <th class="text-left" style="border: 2px solid black; font-size:18px;"><strong>Party</strong></th>
                    <th class="text-left" style="border: 2px solid black; font-size:18px;"><strong>Transaction Type</strong></th>
                    <th class="text-left" style="border: 2px solid black; font-size:18px;"><strong>Total</strong></th>
                    <th class="text-left" style="border: 2px solid black; font-size:18px;"><strong>Cash In</strong></th>
                    <th class="text-left" style="border: 2px solid black; font-size:18px;"><strong>Cash Out</strong></th>
                    <th class="text-right" style="border: 2px solid black; font-size:18px;"><strong>Balance</strong></th>
                </tr>
            </thead>
            <tbody>';

        if ($ledger->count() > 0) {
            foreach ($ledger as $list) {
                $output .= '
                <tr>
                    <td class="text-left" style="border: 2px solid black; font-size:18px;">' . Carbon::parse($list->cf_date)->format('d-M-Y') . '</td>
                    <td class="text-left" style="border: 2px solid black; font-size:18px;">' . $list->cf_party . '</td>
                    <td class="text-left" style="border: 2px solid black; font-size:18px;">' . $list->cf_type . '</td>
                    <td class="text-left" style="border: 2px solid black; font-size:18px;">' . $list->cf_total . '</td>
                    <td class="text-left" style="border: 2px solid black; font-size:18px;">' . $list->cf_cash_in . '</td>
                    <td class="text-left" style="border: 2px solid black; font-size:18px;">' . $list->cf_cash_out . '</td>
                    <td class="text-right" style="border: 2px solid black; font-size:18px;">' . $list->cf_balance . '</td>
                </tr>';
            }
        } else {
            $output .= '<tr><td colspan="7" class="text-center">No record present in database.</td></tr>';
        }

        $output .= '</tbody></table>';

        return response()->json([
            'output' => $output,
            'rpt_name' => 'Ledger',
        ]);
    }

}
