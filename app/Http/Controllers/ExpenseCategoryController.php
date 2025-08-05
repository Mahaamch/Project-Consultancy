<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TblExpenseCategory;

class ExpenseCategoryController extends Controller
{
    public function index()
    {
        return view('expensecategories.index');
    }
    //add expense categories
    public function addexpensecategory(Request $request)
    {
        $category = TblExpenseCategory::where('expcat_name','=',$request->cat_name)
        ->latest('id')
        ->first();
        if ($category)
        {
            return response()->json([
                'status' => 404,
            ]);    
        }
       else{
        $category=[
            'expcat_name'=>$request->cat_name,
            'expcat_status'=>'Y',
        ];
        TblExpenseCategory::create($category);
        return response()->json([
         'status'=>200
     ]);
       }
    }
        //fetch categories
        public function fetchexpensecategories()
        {
           $cat=TblExpenseCategory::where('expcat_status','=','Y')->get();
           $cat_data='';
           if($cat->count()>0)
           {
               $cat_data .='<table id="add-row" class="display table-bordered table-sm">
               <thead style="background-color:lightgray;color:black">
                   <tr>
                       <th>Sr#</th>
                       <th>Category Name</th>
                       <th>Action</th>
                   </tr>
               </thead>
               <tbody>';   
               foreach($cat as $key=>$cat_info)
               {
               $sr=$key+1;
               $cat_data .='<tr>
               <td>'.$sr.'</td>
                <td>'.$cat_info->expcat_name.'</td>
                <td>
                <a type="button" id="'.$cat_info->id.'" data-toggle="modal" data-target="#editExpenseCategoriesModal" title="" class="fa fa-edit text-primary mr-2 editcategoryicon" data-original-title="Edit Task">
                 
                </a>
                <a type="button" id="'.$cat_info->id.'" data-toggle="tooltip" title="" class="fa fa-trash text-danger ml-2 deletecategoryicon" data-original-title="Remove">
                
                </a>
            </td>
            
               </tr>';
               }
               $cat_data .='</tbody></table>';
               echo $cat_data;
           }
           else 
           {
             echo '<h4 class="text-center text-secondary my-5">No record present in the database!</h4>';
           }
        }
    //edit categories
    public function editexpensecategory(Request $request)
    {
        $id=$request->id;
        $cat=TblExpenseCategory::find($id);
        return response()->json($cat);
    }
      //update Category

      public function updateexpensecategory(Request $request)
      { 
        $cat = TblExpenseCategory::select('expcat_name')
        ->where('expcat_name','=',$request->cat_name)
        ->where('id','!=',$request->cat_id)
        ->where('expcat_status','=','Y')
        ->count();
        if ($cat > 0)
        {
            return response()->json(["status"=>202]);
        }
        else
        {
          $cat=TblExpenseCategory::find($request->cat_id);
          $cat_Data=[
              'expcat_name'=>$request->cat_name,
          ];
          $cat->update($cat_Data);
           return response()->json([
               'status'=>200
           ]);
          }
      }
      //delete category

    public function expcatdelete(Request $request)
    {
        $id=$request->id;
        $cat=TblExpenseCategory::find($id);
        $cat_Data=[
            'expcat_status'=>'N',
        ];
        $cat->update($cat_Data);
        return response()->json([
            'status'=> 200
        ]);
    }
}
