<?php
use App\Models\Post;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Validate;
use Livewire\Component;
new class extends Component {
 #[Validate('required|string|min:5|max:150')]
 public string $title = '';
 #[Validate('required|string|min:10')]
 public string $content = '';
 public ?int $editingId = null;
 #[Computed]
 public function myPosts(): Collection
 {
 return Auth::user()->posts()->latest()->get();
 }
 #[Computed]
 public function communityPosts(): Collection
 {
 return Post::with('user:id,name')->latest()->get();
 }

 public function save(): void
 {
 $this->validate();
 $data = ['title' => $this->title, 'content' => $this->content];
 if ($this->editingId !== null) {
 Auth::user()->posts()->findOrFail($this->editingId)->update($data);
 $message = 'Post updated successfully.';
 } else {
 Auth::user()->posts()->create($data);
 $message = 'Post published successfully.';
 }
 $this->cancelEdit();
 unset($this->myPosts, $this->communityPosts);
 session()->flash('status', $message);
 }
 public function edit(int $id): void
 {
 $post = Auth::user()->posts()->findOrFail($id);
 $this->editingId = $post->id;
 $this->title = $post->title;
 $this->content = $post->content;
 $this->resetValidation();
 }
 public function cancelEdit(): void
 {
 $this->reset(['editingId', 'title', 'content']);
 $this->resetValidation();
 }
 public function delete(int $id): void
 {
 Auth::user()->posts()->findOrFail($id)->delete();
 if ($this->editingId === $id) {
 $this->cancelEdit();
 }
 unset($this->myPosts, $this->communityPosts);
 session()->flash('status', 'Post deleted successfully.');
 }
};
?>

<div class="container-fluid">
 <div class="card card-primary card-outline mb-4">
 <div class="card-header">
 <h3 class="card-title">
 {{ $editingId ? 'Edit Post' : 'Create a Blog Post' }}
 </h3>
 </div>
 <div class="card-body">
 @if (session()->has('status'))
 <div class="alert alert-success">{{ session('status') }}</div>
 @endif
 <form wire:submit="save">
 <div class="mb-3">
 <label for="post-title" class="form-label">Title</label>
 <input id="post-title" type="text"
 class="form-control @error('title') is-invalid @enderror"
 wire:model.live.debounce.500ms="title">
 @error('title')
 <div class="invalid-feedback d-block">{{ $message }}</div>
 @enderror
 </div>
 <div class="mb-3">
 <label for="post-content" class="form-label">Content</label>
 <textarea id="post-content" rows="5"
 class="form-control @error('content') is-invalid @enderror"
 wire:model.live.blur="content"></textarea>
 @error('content')
 <div class="invalid-feedback d-block">{{ $message }}</div>
 @enderror
 </div>
 <button type="submit" class="btn btn-primary"
 wire:loading.attr="disabled" wire:target="save">
 {{ $editingId ? 'Update Post' : 'Publish Post' }}
 </button>
 @if ($editingId)
 <button type="button" class="btn btn-secondary"
 wire:click="cancelEdit">Cancel Edit</button>
 @endif
 </form>
 </div>
 </div>
 <div class="card mb-4">
 <div class="card-header">
 <h3 class="card-title">My Posts</h3>
 </div>
 <div class="card-body table-responsive">
 <table class="table table-bordered table-striped">
 <thead>
 <tr>
 <th>Title</th>
 <th>Created At</th>
 <th>Actions</th>
 </tr>
 </thead>
 <tbody>
 @forelse ($this->myPosts as $post)
 <tr wire:key="mine-{{ $post->id }}">
 <td>{{ $post->title }}</td>
 <td>{{ \Carbon\Carbon::parse($post->created_at)->format('M d, Y h:i A') }}</td>
 <td>
 <button type="button" class="btn btn-sm btn-info"
 wire:click="edit({{ $post->id }})">Edit</button>
 <button type="button" class="btn btn-sm btn-danger"
 wire:click="delete({{ $post->id }})"
 wire:confirm="Delete this post?">Delete</button>
 </td>
 </tr>
 @empty
 <tr><td colspan="3">You have not created any posts yet.</td></tr>
 @endforelse
 </tbody>
 </table>
 </div>
 </div>
 <div class="card">
 <div class="card-header">
 <h3 class="card-title">Community Posts</h3>
 </div>
 <div class="card-body">
 @forelse ($this->communityPosts as $post)
 <div class="border-bottom py-3" wire:key="feed-{{ $post->id }}">
 <h5>{{ $post->title }}</h5>
 <p class="text-muted mb-2">
 By {{ $post->user?->name ?? 'Unknown author' }}
 | {{ \Carbon\Carbon::parse($post->created_at)->format('M d, Y h:i A') }}
 </p>
 <p style="white-space: pre-wrap;">{{ $post->content }}</p>
 </div>
 @empty
 <p class="text-muted">No community posts yet.</p>
 @endforelse
 </div>
 </div>
 </div>