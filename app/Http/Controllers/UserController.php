<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Barryvdh\DomPDF\Facade\Pdf;


class UserController extends Controller
{
    /*      *
     * Display a listing of the resource.
     */
   public function index(Request $request){
        $users = User::paginate(20);

        return view('user.index', compact('users'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create(){
        $targetForm = route('user.store');
        $methodForm = 'POST';
        return view('user.form', compact('targetForm', 'methodForm'));
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|min:3|max:255',
            'email' =>'required|email|unique:users|max:255',
            'password' => 'required|string|max:255|confirmed'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request ->email,
            'password' => bcrypt($request->password)

        ]);
        
        return redirect()->route('user.index')->with('success', 'User created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
   public function edit($id){
    $user = User::findOrFail($id);
    $targetForm = route('user.update', $id);
    $methodForm = 'PUT';
    return view('user.form', compact('user', 'targetForm', 'methodForm'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id){
        $user = User::findOrFail($id);
        $validated = $request->validate([
        'name' => 'required|string|min:3|max:255',
        'email' => 'required|string|email|max:255|unique:users,email,'.$user->id,
        'password' => 'nullable|string|min:8|confirmed',
    ]);
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        if (!empty($validated['password'])) {
        $user->password = bcrypt($validated['password']);
        }
    $user->save();
    return redirect()->route('user.index')->with('success', 'User updated successfully.');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function exportExcel(){
        // mengambil semua data user
        $users = User::all();
        // mempersiapkan dokumen dan header
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', 'ID');
        $sheet->setCellValue('B1', 'Name');
        $sheet->setCellValue('C1', 'Email');
        $sheet->setCellValue('D1', 'Created At');

        $row = 2;
        foreach ($users as $user) {
        $sheet->setCellValue('A' . $row, $user->id);
        $sheet->setCellValue('B' . $row, $user->name);
        $sheet->setCellValue('C' . $row, $user->email);
        $sheet->setCellValue('D' . $row, $user->created_at);
        $row++;
        }

        $writer = new Xlsx($spreadsheet);
        $fileName = 'users.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $fileName . '"');
        $writer->save('php://output');
    }

    public function exportMemberCard($id){
    $user = User::findOrFail($id);
    $pdf = Pdf::loadView('pdf.member', compact('user'));
    return $pdf->download('member invoice.pdf');
    }

    public function showChart()
    {
    $users = User::selectRaw('YEAR(created_at) as year, COUNT(*) as count')
            ->groupBy('year')
            ->orderBy('year', 'asc')
            ->get();

    $years = $users->pluck('year');
    $counts = $users->pluck('count');

    return view('user.chart', compact('years', 'counts'));
    }
}



