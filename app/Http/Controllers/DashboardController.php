<?php

namespace App\Http\Controllers;

use Akaunting\Module\Facade as Module;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade as PDF;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cookie;
use DB;
use App\Exports\ReportsExport;
use App\Models\Company;
use App\Models\Plans;
use Maatwebsite\Excel\Facades\Excel;
class DashboardController extends Controller
{
    protected $title = 'Report';
    protected $titlePlural = 'reports';
    protected $view_path = 'reports.';
    protected $webroute_path = 'getReport.';
    protected $parameter_name = 'Reports';

    public function dashboard($lang = null)
    {

        //Check if there is special admin for owners
        if (config('settings.ownerAdmin', 'default') != 'default' && auth()->user()->hasRole('owner')) {
            return redirect()->route(config('settings.ownerAdmin'));
        }

        $locale = Cookie::get('lang') ? Cookie::get('lang') : config('settings.app_locale');
        if ($lang != null) {
            //this is language route
            $locale = $lang;

        }
        if ($locale != 'android-chrome-256x256.png') {
            App::setLocale(strtolower($locale));
            session(['applocale_change' => strtolower($locale)]);
        }


        $dataToDisplay = [
            'locale' => $locale,
        ];
        foreach (config('global.modulesWithDashboardInfo') as $moduleWithDashboardInfo) {
            $generatedClass = Module::get($moduleWithDashboardInfo)->get('nameSpace')."\Http\Controllers\DashboardController";
            $dataFromModule = (new $generatedClass())->index();
            if ($dataFromModule != null) {
                if ($dataFromModule instanceof RedirectResponse) {

                    return $dataFromModule;
                }
                $dataToDisplay[$moduleWithDashboardInfo] = $dataFromModule;
            }

        }

        //The current logged in user
        $currentUser = auth()->user();

        //Finish tasks
        if (isset($_GET['task_done'])) {
            $currentUser->setConfig('task_done_'.$_GET['task_done'], true);
        }

        //Get the task to be done for admins
        $taskToBeDone = [];

        if ($currentUser->hasRole('admin')) {
            for ($i = 1; $i < 7; $i++) {
                if (config('settings.task_'.$i, null)) {
                    if (! $currentUser->getConfig('task_done_'.$i, false)) {

                        array_push($taskToBeDone, [
                            'task' => config('settings.task_'.$i, ''),
                            'id' => $i,
                            'task_docs' => config('settings.task_'.$i.'_docs', ''),
                            'task_info' => str_replace('{url}', config('app.url'), config('settings.task_'.$i.'_info', '')),
                        ]);
                    }
                }
            }
        }else{
            //Check if current user company is active
            if ($currentUser->company->active == 0) {
                //Logout and redirect to home page
                auth()->logout();
                return redirect()->route('home')->withError(__('Your account is not active. Please contact the administrator.'));
            }
        }
        $dataToDisplay['tasks'] = $taskToBeDone;

        $response = new \Illuminate\Http\Response(view('dashboard::index', $dataToDisplay));
        $response->withCookie(cookie('lang', $locale, 120));
        App::setLocale(strtolower($locale));

        return $response;

    }

    // public function getReport(Request $request)
    // {
    //     // Base query
    //     $query = DB::table('messages')
    //         ->join('companies', 'companies.id', '=', 'messages.company_id')
    //         ->join('contacts', 'contacts.id', '=', 'messages.contact_id')
    //         ->select([
    //             'messages.*', 
    //             'companies.name as company_name', 
    //             'contacts.name as contact_name', 
    //             'contacts.phone as contact_phone',
    //             'messages.created_at as message_date'
    //         ]);

    //     // Search
    //     if ($request->has('search') && !empty($request->search)) {
    //         $search = $request->search;
    //         $query->where(function($q) use ($search) {
    //             $q->where('contacts.name', 'like', "%{$search}%")
    //               ->orWhere('contacts.phone', 'like', "%{$search}%")
    //               ->orWhere('messages.header_text', 'like', "%{$search}%")
    //               ->orWhere('messages.footer_text', 'like', "%{$search}%");
    //         });
    //     }

    //     // Date range filter
    //     if ($request->has('date_from') && !empty($request->date_from)) {
    //         $query->whereDate('messages.created_at', '>=', $request->date_from);
    //     }
    //     if ($request->has('date_to') && !empty($request->date_to)) {
    //         $query->whereDate('messages.created_at', '<=', $request->date_to);
    //     }

    //     // Company filter
    //     if ($request->has('company_id') && !empty($request->company_id)) {
    //         $query->where('messages.company_id', $request->company_id);
    //     }

    //     // Status filter
    //     if ($request->has('status') && $request->status !== null) {
    //         $query->where('messages.status', $request->status);
    //     }

    //     // Sorting
    //     $sortColumn = $request->get('sort_by', 'messages.created_at');
    //     $sortDirection = $request->get('sort_dir', 'desc');
        
    //     // Validate sort direction
    //     $sortDirection = in_array(strtolower($sortDirection), ['asc', 'desc']) ? $sortDirection : 'desc';
        
    //     // Validate sort column
    //     $validSortColumns = [
    //         'messages.created_at', 'contacts.name', 'companies.name', 
    //         'messages.status', 'messages.header_text'
    //     ];
        
    //     if (in_array($sortColumn, $validSortColumns)) {
    //         $query->orderBy($sortColumn, $sortDirection);
    //     } else {
    //         $query->orderBy('messages.created_at', 'desc');
    //     }

    //     // Export to Excel
    //     if ($request->has('export') && $request->export === 'excel') {
    //         return $this->exportToExcel($query->get());
    //     }

    //     // Export to PDF
    //     if ($request->has('export') && $request->export === 'pdf') {
    //         return $this->exportToPDF($query->get());
    //     }

    //     // Pagination
    //     $perPage = $request->get('per_page', 15);
    //     $reports = $query->paginate($perPage)->withQueryString();

    //     // Get companies for filter dropdown
    //     $companies = Company::orderBy('name')->pluck('name', 'id');

    //     return view('Reports.index', [
    //         'reports' => $reports,
    //         'companies' => $companies,
    //         'filters' => $request->all()
    //     ]);
    // }

    public function getReport(Request $request)
    {
        $query = DB::table('messages')
            ->join('companies', 'companies.id', '=', 'messages.company_id')
            ->join('contacts', 'contacts.id', '=', 'messages.contact_id')
            ->select([
                'messages.*', 
                'companies.name as company_name', 
                'contacts.name as contact_name', 
                'contacts.phone as contact_phone',
                'messages.created_at as message_date'
            ]);
    
        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('contacts.name', 'like', "%{$search}%")
                  ->orWhere('contacts.phone', 'like', "%{$search}%")
                  ->orWhere('messages.header_text', 'like', "%{$search}%")
                  ->orWhere('messages.footer_text', 'like', "%{$search}%");
            });
        }
    
        // Date range filter
        if ($request->filled('date_from')) {
            $query->whereDate('messages.created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('messages.created_at', '<=', $request->date_to);
        }
    
        // Status filter
        if ($request->filled('status')) {
            $query->where('messages.status', $request->status);
        }
    
        // Sorting
        $sortColumn = $request->get('sort_by', 'messages.created_at');
        $sortDirection = $request->get('sort_dir', 'desc');
        $validSortColumns = ['messages.created_at', 'contacts.name', 'companies.name', 'messages.status', 'messages.header_text'];
    
        if (!in_array($sortColumn, $validSortColumns)) {
            $sortColumn = 'messages.created_at';
        }
    
        $query->orderBy($sortColumn, $sortDirection);
    
        $perPage = $request->get('per_page', 15);
        $reports = $query->paginate($perPage)->withQueryString();
    
        // If AJAX request, return JSON response
        if ($request->ajax() || $request->has('ajax')) {
            return response()->json([
                'table_html' => view('Reports.partials.table_rows', compact('reports'))->render(),
                'pagination_info' => "Showing {$reports->firstItem()} to {$reports->lastItem()} of {$reports->total()} entries",
                'pagination_links' => $reports->appends($request->except('page'))->links()->toHtml()
            ]);
        }
    
        // Otherwise return full page
        $companies = Company::orderBy('name')->pluck('name', 'id');
    
        return view('Reports.index', compact('reports', 'companies'));
    }

    /**
     * Export data to Excel
     */
    private function exportToExcel($data)
    {
        return Excel::download(new ReportsExport($data), 'messages_export_' . date('Y-m-d') . '.xlsx');
    }

    /**
     * Export data to PDF
     */
    private function exportToPDF($data)
    {
        $pdf = PDF::loadView('Reports.export_pdf', ['reports' => $data]);
        return $pdf->download('messages_export_' . date('Y-m-d') . '.pdf');
    }
        // } else {
        //     return redirect()->route('dashboard');
        // }
    

    private function getFilterFields(){
        $fields=$this->getFields('col-md-3');
        $fields[0]['required']=true;
        return $fields;
    }

    private function getFields($class='col-md-4')
    {
        $fields=[];
        
        //Add name field
        $fields[0]=['class'=>$class, 'ftype'=>'input', 'name'=>'Name', 'id'=>'name', 'placeholder'=>'Enter name', 'required'=>true];

        //Return fields
        return $fields;
    }
}
