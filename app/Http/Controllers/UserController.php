<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('users.index');

        $users = User::paginate(10);

        return view('users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('users.create');
        
        return view('users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
public function store(Request $request)
{
    $this->authorize('users.create');

    $validated = $request->validate([
        'fname' => 'required|string|max:100',
        'sname' => 'required|string|max:100',
        'lname' => 'required|string|max:100',
        'tname' => 'required|string|max:100',

        'username' => 'required|string|max:255|unique:users,username',
        'email' => 'required|email|max:255|unique:users,email',
        'phone' => 'required|string|max:8|unique:users,phone',

        'password' => 'required|string|min:8|confirmed',

        'active' => 'required|in:0,1',

        'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ], [

        'fname.required' => 'حقل الاسم الأول مطلوب',
        'fname.max' => 'الاسم الأول لا يمكن أن يزيد عن 100 حرف',

        'sname.required' => 'حقل اسم الأب مطلوب',
        'sname.max' => 'اسم الأب لا يمكن أن يزيد عن 100 حرف',

        'lname.required' => 'حقل اسم الجد مطلوب',
        'lname.max' => 'اسم الجد لا يمكن أن يزيد عن 100 حرف',

        'tname.required' => 'حقل اسم العائلة مطلوب',
        'tname.max' => 'اسم العائلة لا يمكن أن يزيد عن 100 حرف',

        'username.required' => 'حقل اسم المستخدم مطلوب',
        'username.max' => 'اسم المستخدم لا يمكن أن يزيد عن 255 حرفًا',
        'username.unique' => 'اسم المستخدم مُستخدم مسبقًا',

        'email.required' => 'حقل البريد الإلكتروني مطلوب',
        'email.email' => 'صيغة البريد الإلكتروني غير صحيحة',
        'email.max' => 'البريد الإلكتروني لا يمكن أن يزيد عن 255 حرفًا',
        'email.unique' => 'البريد الإلكتروني مُستخدم مسبقًا',

        'phone.required' => 'حقل الهاتف مطلوب',
        'phone.max' => 'رقم الهاتف لا يمكن أن يزيد عن 8 أرقام',
        'phone.unique' => 'رقم الهاتف مُستخدم مسبقًا',

        'password.required' => 'حقل كلمة المرور مطلوب',
        'password.min' => 'كلمة المرور يجب ألا تقل عن 8 أحرف',
        'password.confirmed' => 'تأكيد كلمة المرور غير متطابق',

        'active.required' => 'يجب اختيار حالة التفعيل',
        'active.in' => 'حالة التفعيل غير صحيحة',

        'photo.image' => 'الصورة يجب أن تكون ملف صور',
        'photo.mimes' => 'صيغة الصورة يجب أن تكون JPG أو JPEG أو PNG أو WEBP',
        'photo.max' => 'حجم الصورة لا يمكن أن يتجاوز 2 ميجا',
    ]);

    try {

        $user = new User();

        // بيانات الاسم
        $user->fname = $validated['fname'];
        $user->sname = $validated['sname'];
        $user->lname = $validated['lname'];
        $user->tname = $validated['tname'];

        // بيانات الدخول
        $user->username = $validated['username'];
        $user->email = $validated['email'];
        $user->phone = $validated['phone'];

        // كلمة المرور
        $user->password = $validated['password'];

        // حالة المستخدم
        $user->active = $validated['active'];

        // رفع الصورة
        if ($request->hasFile('photo')) {

            $file = $request->file('photo');

            $filename = time() . '_' . $file->getClientOriginalName();

            $path = $file->storeAs(
                'uploads/users',
                $filename,
                'public'
            );

            $user->photo = $path;
        }

        $user->save();

        return redirect()
            ->route('users.index')
            ->with('success', 'تم إضافة الموظف بنجاح');

    } catch (\Exception $e) {

        return back()
            ->withInput()
            ->with('error', 'حدث خطأ أثناء الإضافة: ' . $e->getMessage());
    }
}
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        
        $this->authorize('users.show');

        $user = User::findOrFail($id);
        return view('users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {

    $this->authorize('users.edit');

        $user = User::findOrFail($id);
        return view('users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, $id)
{
    $this->authorize('users.edit');

    $user = User::findOrFail($id);

    $validated = $request->validate([
        'fname' => 'required|string|max:100',
        'sname' => 'required|string|max:100',
        'lname' => 'required|string|max:100',
        'tname' => 'required|string|max:100',

        'username' => 'required|string|max:255|unique:users,username,' . $user->id,
        'email' => 'required|email|max:255|unique:users,email,' . $user->id,
        'phone' => 'required|string|max:8|unique:users,phone,' . $user->id,

        'password' => 'nullable|string|min:8|confirmed',

        'active' => 'required|in:0,1',

        'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ], [

        'fname.required' => 'حقل الاسم الأول مطلوب',
        'fname.max' => 'الاسم الأول لا يمكن أن يزيد عن 100 حرف',

        'sname.required' => 'حقل اسم الأب مطلوب',
        'sname.max' => 'اسم الأب لا يمكن أن يزيد عن 100 حرف',

        'lname.required' => 'حقل اسم الجد مطلوب',
        'lname.max' => 'اسم الجد لا يمكن أن يزيد عن 100 حرف',

        'tname.required' => 'حقل اسم العائلة مطلوب',
        'tname.max' => 'اسم العائلة لا يمكن أن يزيد عن 100 حرف',

        'username.required' => 'حقل اسم المستخدم مطلوب',
        'username.max' => 'اسم المستخدم لا يمكن أن يزيد عن 255 حرفًا',
        'username.unique' => 'اسم المستخدم مُستخدم مسبقًا',

        'email.required' => 'حقل البريد الإلكتروني مطلوب',
        'email.email' => 'صيغة البريد الإلكتروني غير صحيحة',
        'email.max' => 'البريد الإلكتروني لا يمكن أن يزيد عن 255 حرفًا',
        'email.unique' => 'البريد الإلكتروني مُستخدم مسبقًا',

        'phone.required' => 'حقل الهاتف مطلوب',
        'phone.unique' => 'رقم الهاتف مُستخدم مسبقًا',

        'password.min' => 'كلمة المرور يجب ألا تقل عن 8 أحرف',
        'password.confirmed' => 'تأكيد كلمة المرور غير متطابق',

        'active.required' => 'يجب اختيار حالة التفعيل',
        'active.in' => 'حالة التفعيل غير صحيحة',

        'photo.image' => 'الصورة يجب أن تكون ملف صور',
        'photo.mimes' => 'صيغة الصورة يجب أن تكون JPG أو JPEG أو PNG أو WEBP',
        'photo.max' => 'حجم الصورة لا يمكن أن يتجاوز 2 ميجا',
    ]);

    try {

        // تحديث بيانات الاسم
        $user->fname = $validated['fname'];
        $user->sname = $validated['sname'];
        $user->lname = $validated['lname'];
        $user->tname = $validated['tname'];

        // تحديث بيانات الدخول
        $user->username = $validated['username'];
        $user->email = $validated['email'];
        $user->phone = $validated['phone'];
        $user->active = $validated['active'];

        // تحديث كلمة المرور فقط إذا تم إدخالها
        if (!empty($validated['password'])) {
            $user->password = $validated['password'];
        }

        // رفع صورة جديدة
        if ($request->hasFile('photo')) {

            // حذف الصورة القديمة
            if (
                $user->photo &&
                Storage::disk('public')->exists($user->photo)
            ) {
                Storage::disk('public')->delete($user->photo);
            }

            $file = $request->file('photo');

            $filename = time() . '_' . $file->getClientOriginalName();

            $path = $file->storeAs(
                'uploads/users',
                $filename,
                'public'
            );

            $user->photo = $path;
        }

        // التحقق هل حدث تغيير فعلي
        if (!$user->isDirty()) {

            return redirect()
                ->route('users.index')
                ->with('info', 'لم يتم تعديل أي بيانات');
        }

        // حفظ التعديلات
        $user->save();

        return redirect()
            ->route('users.index')
            ->with('success', 'تم تحديث بيانات الموظف بنجاح');

    } catch (\Exception $e) {

        return back()
            ->withInput()
            ->with('error', 'حدث خطأ أثناء التحديث: ' . $e->getMessage());
    }
}

    
  public function destroy(string $id)
{
    $this->authorize('users.delete');

    try {

        $user = User::findOrFail($id);

        // حذف الصورة من التخزين
        if (
            $user->photo &&
            Storage::disk('public')->exists($user->photo)
        ) {
            Storage::disk('public')->delete($user->photo);
        }

        // حذف المستخدم
        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'تم حذف الموظف بنجاح');

    } catch (\Exception $e) {

        return back()
            ->with('error', 'حدث خطأ أثناء الحذف: ' . $e->getMessage());
    }
}
}
