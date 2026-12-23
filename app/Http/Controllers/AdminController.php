<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->route('admin.dashboard')->with('success', 'Selamat datang kembali di Admin Panel!');
        }

        return back()
            ->withInput($request->only('email', 'remember'))
            ->withErrors(['email' => 'Email atau password tidak sesuai.']);
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.register');
    }

    public function register(Request $request)
    {
        $secretKey = env('ADMIN_REGISTER_KEY');

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ];

        if (!empty($secretKey)) {
            $rules['invite_key'] = ['required', 'string', 'in:' . $secretKey];
        }

        $validated = $request->validate($rules, [
            'invite_key.required' => 'Kunci akses pendaftaran wajib diisi.',
            'invite_key.in' => 'Kunci akses pendaftaran tidak valid.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('admin.dashboard')->with('success', 'Akun admin baru berhasil dibuat dan kamu sudah login.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'Kamu sudah logout.');
    }

    public function dashboard()
    {
        $profile = Profile::first();
        $projects = Project::orderBy('sort_order')->orderBy('id')->get();
        $experiences = Experience::orderBy('sort_order')->orderBy('id')->get();
        $skills = Skill::orderBy('sort_order')->orderBy('id')->get();
        $admins = User::orderBy('id')->get();

        return view('admin.dashboard', [
            'profile' => $profile,
            'projects' => $projects,
            'experiences' => $experiences,
            'skills' => $skills,
            'admins' => $admins,
            'totalProjects' => $projects->count(),
            'totalExperiences' => $experiences->count(),
            'totalSkills' => $skills->count(),
        ]);
    }

    // --- KELOLA AKUN ADMIN (GANTI EMAIL, PASSWORD, HAPUS AKUN) ---
    public function updateAccount(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'current_password' => ['required', 'string'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ], [
            'current_password.required' => 'Masukkan password saat ini untuk menyimpan perubahan akun.',
        ]);

        if (!Hash::check($validated['current_password'], $user->password)) {
            return redirect()->route('admin.dashboard', ['tab' => 'account'])
                ->withErrors(['current_password' => 'Password saat ini salah.'])
                ->withInput();
        }

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('admin.dashboard', ['tab' => 'account'])
            ->with('success', 'Email / password akun admin berhasil diperbarui.');
    }

    public function destroyAccount(User $user)
    {
        if (Auth::id() === $user->id) {
            return redirect()->route('admin.dashboard', ['tab' => 'account'])
                ->withErrors(['account' => 'Akun yang sedang dipakai login tidak bisa dihapus. Login ke akun lain dulu jika ingin menghapus akun ini.']);
        }

        if (User::count() <= 1) {
            return redirect()->route('admin.dashboard', ['tab' => 'account'])
                ->withErrors(['account' => 'Minimal harus ada 1 akun admin yang tersisa.']);
        }

        $user->delete();

        return redirect()->route('admin.dashboard', ['tab' => 'account'])
            ->with('success', 'Akun admin yang tidak dipakai berhasil dihapus.');
    }

    // --- PROFILE / ABOUT ---
    public function updateProfile(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'short_name' => ['nullable', 'string', 'max:100'],
            'role_headline' => ['required', 'string', 'max:255'],
            'hero_description' => ['required', 'string'],
            'about_paragraph_1' => ['required', 'string'],
            'about_paragraph_2' => ['required', 'string'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'cv_url' => ['nullable', 'string', 'max:500'],
            'email' => ['nullable', 'email', 'max:255'],
            'whatsapp' => ['nullable', 'string', 'max:100'],
            'whatsapp_url' => ['nullable', 'string', 'max:500'],
            'location' => ['nullable', 'string', 'max:255'],
            'github_url' => ['nullable', 'string', 'max:500'],
            'instagram_url' => ['nullable', 'string', 'max:500'],
            'linkedin_url' => ['nullable', 'string', 'max:500'],
        ]);

        $profile = Profile::first() ?? new Profile();

        if ($request->hasFile('avatar')) {
            $this->deleteStoredFile($profile->avatar_path);
            $stored = $request->file('avatar')->store('profiles', 'public');
            $validated['avatar_path'] = 'storage/' . $stored;
        }

        unset($validated['avatar']);
        $profile->fill($validated)->save();

        return redirect()->route('admin.dashboard', ['tab' => 'profile'])
            ->with('success', 'Data profil & about berhasil diperbarui.');
    }

    // --- PROJECTS CRUD ---
    public function storeProject(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'project_url' => ['nullable', 'string', 'max:500'],
            'tags_input' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
            'cropped_image_base64' => ['nullable', 'string'],
        ]);

        $imagePath = $this->resolveUploadedImage($request, 'projects', 'images/project-1.jpg');

        Project::create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'project_url' => $validated['project_url'] ?: '#',
            'tags' => $this->parseTags($validated['tags_input'] ?? ''),
            'sort_order' => $validated['sort_order'] ?? ((int) Project::max('sort_order') + 1),
            'image_path' => $imagePath,
        ]);

        return redirect()->route('admin.dashboard', ['tab' => 'projects'])
            ->with('success', 'Project baru berhasil ditambahkan.');
    }

    public function updateProject(Request $request, Project $project)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'project_url' => ['nullable', 'string', 'max:500'],
            'tags_input' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
            'cropped_image_base64' => ['nullable', 'string'],
        ]);

        $data = [
            'title' => $validated['title'],
            'description' => $validated['description'],
            'project_url' => $validated['project_url'] ?: '#',
            'tags' => $this->parseTags($validated['tags_input'] ?? ''),
            'sort_order' => $validated['sort_order'] ?? $project->sort_order,
        ];

        $newImage = $this->resolveUploadedImage($request, 'projects');
        if ($newImage) {
            $this->deleteStoredFile($project->image_path);
            $data['image_path'] = $newImage;
        }

        $project->update($data);

        return redirect()->route('admin.dashboard', ['tab' => 'projects'])
            ->with('success', 'Project berhasil diperbarui.');
    }

    public function destroyProject(Project $project)
    {
        $this->deleteStoredFile($project->image_path);
        $project->delete();

        return redirect()->route('admin.dashboard', ['tab' => 'projects'])
            ->with('success', 'Project berhasil dihapus.');
    }

    // --- EXPERIENCES CRUD ---
    public function storeExperience(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'year' => ['required', 'string', 'max:20'],
            'organization' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'icon' => ['nullable', 'string', 'max:20'],
            'gradient' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
            'cropped_image_base64' => ['nullable', 'string'],
        ]);

        $imagePath = $this->resolveUploadedImage(
            $request,
            'experiences',
            'https://images.unsplash.com/photo-1552664730-d307ca884978?w=600&h=400&fit=crop'
        );

        Experience::create([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'year' => $validated['year'],
            'organization' => $validated['organization'],
            'description' => $validated['description'],
            'icon' => $validated['icon'] ?: '🏆',
            'gradient' => $validated['gradient'] ?: 'linear-gradient(135deg, #9333ea, #7c3aed)',
            'sort_order' => $validated['sort_order'] ?? ((int) Experience::max('sort_order') + 1),
            'image_path' => $imagePath,
        ]);

        return redirect()->route('admin.dashboard', ['tab' => 'experiences'])
            ->with('success', 'Experience baru berhasil ditambahkan.');
    }

    public function updateExperience(Request $request, Experience $experience)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'year' => ['required', 'string', 'max:20'],
            'organization' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'icon' => ['nullable', 'string', 'max:20'],
            'gradient' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
            'cropped_image_base64' => ['nullable', 'string'],
        ]);

        $data = [
            'title' => $validated['title'],
            'category' => $validated['category'],
            'year' => $validated['year'],
            'organization' => $validated['organization'],
            'description' => $validated['description'],
            'icon' => $validated['icon'] ?: $experience->icon,
            'gradient' => $validated['gradient'] ?: $experience->gradient,
            'sort_order' => $validated['sort_order'] ?? $experience->sort_order,
        ];

        $newImage = $this->resolveUploadedImage($request, 'experiences');
        if ($newImage) {
            $this->deleteStoredFile($experience->image_path);
            $data['image_path'] = $newImage;
        }

        $experience->update($data);

        return redirect()->route('admin.dashboard', ['tab' => 'experiences'])
            ->with('success', 'Experience berhasil diperbarui.');
    }

    public function destroyExperience(Experience $experience)
    {
        $this->deleteStoredFile($experience->image_path);
        $experience->delete();

        return redirect()->route('admin.dashboard', ['tab' => 'experiences'])
            ->with('success', 'Experience berhasil dihapus.');
    }

    // --- SKILLS CRUD ---
    public function storeSkill(Request $request)
    {
        $validated = $request->validate([
            'category' => ['required', 'string', 'max:120'],
            'name' => ['required', 'string', 'max:120'],
            'level' => ['required', 'integer', 'min:1', 'max:100'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        Skill::create([
            'category' => $validated['category'],
            'name' => $validated['name'],
            'level' => $validated['level'],
            'sort_order' => $validated['sort_order'] ?? ((int) Skill::max('sort_order') + 1),
        ]);

        return redirect()->route('admin.dashboard', ['tab' => 'skills'])
            ->with('success', 'Skill baru berhasil ditambahkan.');
    }

    public function updateSkill(Request $request, Skill $skill)
    {
        $validated = $request->validate([
            'category' => ['required', 'string', 'max:120'],
            'name' => ['required', 'string', 'max:120'],
            'level' => ['required', 'integer', 'min:1', 'max:100'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $skill->update([
            'category' => $validated['category'],
            'name' => $validated['name'],
            'level' => $validated['level'],
            'sort_order' => $validated['sort_order'] ?? $skill->sort_order,
        ]);

        return redirect()->route('admin.dashboard', ['tab' => 'skills'])
            ->with('success', 'Skill berhasil diperbarui.');
    }

    public function destroySkill(Skill $skill)
    {
        $skill->delete();

        return redirect()->route('admin.dashboard', ['tab' => 'skills'])
            ->with('success', 'Skill berhasil dihapus.');
    }

    // --- HELPERS ---
    private function resolveUploadedImage(Request $request, string $folder, ?string $default = null): ?string
    {
        $base64 = $request->input('cropped_image_base64');
        if (!empty($base64) && str_contains($base64, ',')) {
            [$meta, $encoded] = explode(',', $base64, 2);
            $binary = base64_decode($encoded, true);

            if ($binary !== false) {
                $ext = str_contains($meta, 'image/png') ? 'png' : (str_contains($meta, 'image/webp') ? 'webp' : 'jpg');
                $filename = $folder . '/' . uniqid($folder . '_', true) . '.' . $ext;
                Storage::disk('public')->put($filename, $binary);

                return 'storage/' . $filename;
            }
        }

        if ($request->hasFile('image')) {
            $stored = $request->file('image')->store($folder, 'public');

            return 'storage/' . $stored;
        }

        return $default;
    }

    private function parseTags(string $raw): array
    {
        return collect(explode(',', $raw))
            ->map(fn ($tag) => trim($tag))
            ->filter()
            ->values()
            ->all();
    }

    private function deleteStoredFile(?string $path): void
    {
        if (!$path || !str_starts_with($path, 'storage/')) {
            return;
        }

        $relative = substr($path, strlen('storage/'));
        if ($relative && Storage::disk('public')->exists($relative)) {
            Storage::disk('public')->delete($relative);
        }
    }
}