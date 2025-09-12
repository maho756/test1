<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use App\Models\Category;
use Illuminate\Support\Facades\Response;


class AdminController extends Controller
{
    
    public function index(Request $request)
    {
        
        $keyword     = $request->input('name_or_email');
        $gender      = $request->input('gender');
        $inquiryType = $request->input('inquiry_type');
        $createdAt   = $request->input('created_at');

        
        $contacts = Contact::with('category')
            ->keywordSearch($keyword)
            ->genderSearch($gender)
            ->categorySearch($inquiryType)
            ->dateSearch($createdAt)
            ->orderBy('created_at', 'desc')
            ->paginate(7);

        
        $contacts->appends($request->all());

        
        $categories = Category::all();

        
        return view('admin.index', compact('contacts', 'categories'));
    }

    
    public function export(Request $request)
    {
        $keyword = $request->input('name_or_email');

        $gender = $request->input('gender');
        $query = Contact::query();
        if (!empty($gender)) {
            $query->where('gender', $gender);
        }


        $inquiryType = $request->input('inquiry_type');
        $createdAt   = $request->input('created_at');

        $contacts = Contact::with('category')
        ->keywordSearch($keyword)
        ->genderSearch($gender)
        ->categorySearch($inquiryType)
        ->dateSearch($createdAt)
        ->orderBy('created_at', 'desc')
        ->get();

        $csvData = [];
        $csvData[] = ['お名前', '性別', 'メールアドレス', 'お問い合わせの種類', '登録日'];

        foreach ($contacts as $contact) {
            $genderLabel = match ($contact->gender) {
                1 => '男性',
                2 => '女性',
                3 => 'その他',
                default => '―',
            };

            
            $csvData[] = [
                $contact->last_name . $contact->first_name,
                $genderLabel,
                $contact->email,
                $contact->category->content ?? '',
                $contact->created_at->format('Y-m-d'),
            ];
        }

    
    $filename = 'contacts_export_' . now()->format('Ymd_His') . '.csv';

    $headers = [
        'Content-Type' => 'text/csv',
        'Content-Disposition' => "attachment; filename=\"$filename\"",
    ];

    
    $callback = function () use ($csvData) {
        $file = fopen('php://output', 'w');

        fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

        foreach ($csvData as $row) {
            fputcsv($file, $row);
        }
        fclose($file);
    };

    return Response::stream($callback, 200, $headers);
        
    }

    public function show($id)
    {
        $contact = Contact::with('category')->findOrFail($id);
        return response()->json($contact);
    }

    public function destroy($id)
    {
        Contact::findOrFail($id)->delete();
        return redirect()->route('admin.index')->with('success', '削除しました');
    }


    
}
