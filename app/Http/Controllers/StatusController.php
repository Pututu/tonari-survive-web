<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Status; // ဒါလေးပါဖို့ အရေးကြီးပါတယ်

class StatusController extends Controller
{
    public function store(Request $request)
    {
        // ၁။ စာပါ၊ မပါ စစ်ဆေးခြင်း (Validation)
        $request->validate([
            'body' => 'required|string|max:255',
            'type' => 'required',
            'image' => 'nullable|image|max:2048',
        ]);
        // 1. ပုံပါလာရင် သိမ်းမယ်
        $imagePath = null;
        if ($request->hasFile('image')) {
            // 'status_images' ဆိုတဲ့ folder ထဲမှာ သိမ်းမယ်
            $imagePath = $request->file('image')->store('status_images', 'public');
        }

        // ၂။ Database ထဲ သိမ်းခြင်း
        Status::create([
            'user_id' => auth()->id(), // လက်ရှိ Login ဝင်ထားသူရဲ့ ID
            'body' => $request->body,  // ရိုက်ထည့်လိုက်တဲ့ စာ
            'type' => $request->type,
            'image' => $imagePath,
            'latitude' => $request->latitude,   // Hidden input ထဲက lat ကို ယူမယ်
            'longitude' => $request->longitude, // Hidden input ထဲက long ကို ယူမယ်
        ]);
        return redirect()->back()->with('success', 'Status posted successfully!');
    }

    public function destroy($id)
        {
        $status = Status::findOrFail($id);

        // ၁။ ကိုယ်ပိုင်တဲ့ Post ဟုတ်၊ မဟုတ် စစ်ဆေးမယ်
        if ($status->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.'); // မဟုတ်ရင် တားလိုက်မယ်
        }

        // ၂။ အကယ်၍ ဓာတ်ပုံပါရင် ဓာတ်ပုံဖိုင်ကိုပါ ဖျက်မယ် (Storage ရှင်းအောင်)
        if ($status->image) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($status->image);
        }

        // ၃။ Database ထဲကနေ ဖျက်မယ်
        $status->delete();

        // ၃။ ပြီးရင် မူလနေရာကို ပြန်ပို့ခြင်း
        return redirect()->back()->with('success', 'Status posted successfully!');
    }
}