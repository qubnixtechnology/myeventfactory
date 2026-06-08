<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Settings;
use App\User;
use App\Rules\MatchOldPassword;
use Hash;
use Carbon\Carbon;
use Spatie\Activitylog\Models\Activity;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;

class AdminController extends Controller
{
    public function index(){
        $data = User::select(\DB::raw("COUNT(*) as count"), \DB::raw("DAYNAME(created_at) as day_name"), \DB::raw("DAY(created_at) as day"))
        ->where('created_at', '>', Carbon::today()->subDay(6))
        ->groupBy('day_name','day')
        ->orderBy('day')
        ->get();
     $array[] = ['Name', 'Number'];
     foreach($data as $key => $value)
     {
       $array[++$key] = [$value->day_name, $value->count];
     }
     return view('backend.index')->with('users', json_encode($array));
    }

    public function profile(){
        $profile=Auth()->user();
        return view('backend.users.profile')->with('profile',$profile);
    }

    public function profileUpdate(Request $request,$id){
        $user=User::findOrFail($id);
        $data=$request->all();
        $status=$user->fill($data)->save();
        if($status){
            request()->session()->flash('success','Successfully updated your profile');
        }
        else{
            request()->session()->flash('error','Please try again!');
        }
        return redirect()->back();
    }

    public function settings(){
        $data=Settings::first();
        $presets = Settings::themePresets();
        return view('backend.setting')->with('data',$data)->with('presets',$presets);
    }

    public function settingsUpdate(Request $request){
        $this->validate($request,[
            'short_des'=>'required|string',
            'description'=>'required|string',
            'photo'=>'required',
            'logo'=>'required',
            'address'=>'required|string',
            'email'=>'required|email',
            'phone'=>'required|string',
        ]);
        $data=$request->only(['short_des','description','photo','logo','address','email','phone']);
        $settings=Settings::first();
        $status=$settings->fill($data)->save();
        if($status){
            request()->session()->flash('success','Setting successfully updated');
        }
        else{
            request()->session()->flash('error','Please try again');
        }
        return redirect()->route('admin');
    }

    /**
     * Update theme & appearance settings from the admin panel.
     */
    public function themeUpdate(Request $request){
        $request->validate([
            'active_theme'  => 'required|string',
            'primary_color' => 'required|string|max:20',
            'accent_color'  => 'required|string|max:20',
            'font_family'   => 'required|string|max:100',
        ]);

        $settings = Settings::first();
        if (!$settings) {
            request()->session()->flash('error', 'Settings not found. Please create settings first.');
            return redirect()->back();
        }

        // Build sections config from checkboxes
        $allSections = array_keys(Settings::defaultSections());
        $sectionsConfig = [];
        foreach ($allSections as $section) {
            $sectionsConfig[$section] = $request->has('section_' . $section);
        }

        $settings->active_theme    = $request->active_theme;
        $settings->primary_color   = $request->primary_color;
        $settings->accent_color    = $request->accent_color;
        $settings->font_family     = $request->font_family;
        $settings->sections_config = json_encode($sectionsConfig);
        $status = $settings->save();

        if ($status) {
            request()->session()->flash('success', '🎨 Theme updated successfully! Your storefront now looks amazing.');
        } else {
            request()->session()->flash('error', 'Could not save theme. Please try again.');
        }

        return redirect()->route('settings');
    }

    public function changePassword(){
        return view('backend.layouts.changePassword');
    }

    public function changPasswordStore(Request $request)
    {
        $request->validate([
            'current_password' => ['required', new MatchOldPassword],
            'new_password' => ['required'],
            'new_confirm_password' => ['same:new_password'],
        ]);

        User::find(auth()->user()->id)->update(['password'=> Hash::make($request->new_password)]);

        return redirect()->route('admin')->with('success','Password successfully changed');
    }

    // Pie chart
    public function userPieChart(Request $request){
        $data = User::select(\DB::raw("COUNT(*) as count"), \DB::raw("DAYNAME(created_at) as day_name"), \DB::raw("DAY(created_at) as day"))
        ->where('created_at', '>', Carbon::today()->subDay(6))
        ->groupBy('day_name','day')
        ->orderBy('day')
        ->get();
     $array[] = ['Name', 'Number'];
     foreach($data as $key => $value)
     {
       $array[++$key] = [$value->day_name, $value->count];
     }
     return view('backend.index')->with('course', json_encode($array));
    }

    public function storageLink(){
        // The symlink is managed manually on the Hostinger server because symlink() PHP function is disabled.
        request()->session()->flash('success', 'Storage link is managed automatically on this server.');
        return redirect()->back();
    }

}
