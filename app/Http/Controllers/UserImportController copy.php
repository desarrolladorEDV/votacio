<?php

namespace App\Http\Controllers;

use App\Imports\UsersImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class UserImportController extends Controller
{
    public function import(Request $request)
    {
        $request->validate([
            'excel_file' => 'required|mimes:xlsx,xls,csv|max:10240',
        ]);
    
        try {
            Excel::import(new UsersImport, $request->file('excel_file'));
            
            return redirect()->back()->with([
                'flash' => [
                    'toast' => [
                        'type' => 'success',
                        'message' => 'Usuarios importados: ' . UsersImport::$importedCount
                    ]
                ]
            ]);
    
        } catch (\Exception $e) {
            return back()->with([
                'flash' => [
                    'toast' => [
                        'type' => 'error',
                        'message' => 'Error en fila ' . $e->getLine() . ': ' . $e->getMessage()
                    ]
                ]
            ]);
        }
    }
}
