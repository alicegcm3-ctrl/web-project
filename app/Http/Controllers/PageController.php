<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Post;
use Illuminate\Http\Request;


class PageController extends Controller
{
    public function dashboard(Request $request)
        {
           // dd($request->all());
           // dd($request->get('for-my'));
            //dd($request->user());
           // dd($request->user()->id);

           if($request->get('for-my'))
           {
               $user = $request->user();
                //$posts = Post::where('user_id', $request->user()->id)->latest()->get();
              /*  $friends_from_ids = $user->friendsFrom()->pluck('users.id');
                $friends_to_ids = $user->friendsTo()->pluck('users.id');*/
               // $user_ids = $friends_from_ids->merge($friends_to_ids)->push($user->id);
                $user_ids = $user->friends()->pluck('id')->push($user->id);

               // dd($user_ids);

                $posts = Post::whereIn('user_id', $user_ids)->latest()->with('user')->get();

           }else{
                $posts = Post::latest()->with('user')->get();
           }
            return view('dashboard', compact('posts'));
     }

     public function profile(User $user)
     {
          $posts = $user->posts()->latest()->get();
            
          return view('profile', compact('user','posts'));
     }

     public function status(Request $request)
     {
          $requests = $request->user()->pendingTo;
          $sent     = $request->user()->pendingFrom;
          $friends  = $request->user()->friends();
            
          return view('status', compact('requests','sent', 'friends'));/* pasamos estas consultas
          $request = $request->user()->pendingFrom;
          $sent    = $request->user()->pendingTo;
          a esta vista. return view('status', compact('request','sent'));
           */
     }
    
}
