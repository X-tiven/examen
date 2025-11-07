<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
     public function index() 
    { 
    
        $user = User::included()->filter()->get(); 
 
        return response()->json($user); 
    } 
 
  
    public function create() 
    { 
       
    } 
 
    public function store(Request $request) 
    { 
         
 
        $user = User::create($request->all()); 
 
        return response()->json($user); 
    } 
  
    public function show(User $user) 
    { 
        
        $user->load(['']); 
 
        return response()->json( $user); 
    } 
 
   
    public function edit(User $user) 
    { 
       
    } 
 
    public function update(Request $request, User $user) 
    { 
 
        $user->update($request->all()); 
 
        return response()->json( $user); 
    } 
 
   
    public function destroy(User $user) 
    { 
       $user->delete(); 
         
        return response()->json('eliminada correctamente'); 
    }
}
