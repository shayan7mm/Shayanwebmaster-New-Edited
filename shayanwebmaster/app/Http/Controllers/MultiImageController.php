<?php

namespace App\Http\Controllers;

use App\Models\MultiImage;
use App\Models\nemonekar;
use Illuminate\Http\Request;

class MultiImageController extends Controller
{
    public function multyImage()
    {
        $nemonekars = nemonekar::all();
        return view("AdminViews.multyImage" , ['nemonekars'=> $nemonekars]);
    }

    public function insertMultyImage(Request $request)
    {   $request -> validate([
        'image' => 'required|' . self::IMAGE_RULES,
        'nemonekar_id' => 'nullable|exists:nemonekars,id',
    ]);
        $alt_image = $request->input('alt_image');
        $image = $this->storeUploadedImage($request->file('image'));
        $nemonekar_id= $request->input('nemonekar_id');
        
        $multyImages = new MultiImage();
        $multyImages->alt_image=$alt_image;
        $multyImages->image=$image;
        $multyImages->nemonekar_id=$nemonekar_id;
       

        $multyImages->save();
        return redirect(route('multyImage'));
    }

    public function DeleteMultyImage()
    {
        $nemonekars = nemonekar::all();
        $multyImages = multiImage::all();
        return view("AdminViews.DeleteMultyImage" , ['nemonekars'=> $nemonekars , 'multyImages' => $multyImages]);
    }

    public function deleteMulty($id)
    {
        $multy = MultiImage::findOrFail($id);

        $img = ('img/'.$multy->image);
        if(file_exists($img))
        {
            unlink($img);
        }
        $multy->delete();
         return redirect()->back();
    }
}
