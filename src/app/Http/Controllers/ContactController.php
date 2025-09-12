<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\ContactRequest;
use App\Models\Contact;
use App\Models\Category;

class ContactController extends Controller
{
    public function showform(Request $request)
    {
        if ($request->isMethod('post')) {
        session()->flashInput($request->all());
        }

        $categories = Category::all();
        return view('contact.form', compact('categories'));
    }

    public function confirm(ContactRequest $request)
    {
        $contact = $request->only([
            'last_name',
            'first_name',
            'gender',
            'email',
            'tel1',
            'tel2',
            'tel3',
            'address',
            'building',
            'category_id',
            'detail',
        ]);

        $contact['name'] = $contact['last_name'] . ' ' . $contact['first_name'];

       
        $contact['tel'] = $contact['tel1'] . '-' . $contact['tel2'] . '-' . $contact['tel3'];

      
        $genderText = [
            1 => '男性',
            2 => '女性',
            3 => 'その他',
        ];
        $contact['gender_label'] = $genderText[$contact['gender']];

        
        $category = Category::find($contact['category_id']);
        $contact['category_name'] = $category ? $category->content : '未分類';


        return view('contact.confirm', compact('contact'));
    }

    public function store(ContactRequest $request)
    {
        
        $data = $request->only([
            'last_name',
            'first_name',
            'gender',
            'email',
            'address',
            'building',
            'category_id',
            'detail',
        ]);

        
        $data['tel'] = $request->tel1 . '-' . $request->tel2 . '-' . $request->tel3;

        
        Contact::create($data);

        return view('contact.thanks');
    }

    public function showAdmin()
    {
        
        $contacts = Contact::with('category')->get();
        return view('admin.index', compact('contacts'));
    }

    public function return()
    {
        return view('contact.form');
    }
}

