@extends('admin.layouts.app')

@section('title', 'Create Article')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <h1 class="admin-page-title">Create Article</h1>
        <a href="{{ route('admin.articles.index') }}" 
           class="admin-btn admin-btn-secondary">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to Articles
        </a>
    </div>

    <!-- Form -->
    <div class="admin-form-container">
        <form method="POST" action="{{ route('admin.articles.store') }}" enctype="multipart/form-data" class="admin-form-body">
            @csrf
            
            <!-- Title -->
            <div class="admin-form-group">
                <label for="title" class="admin-label required">Title</label>
                <input type="text" name="title" id="title" value="{{ old('title') }}" 
                       class="admin-input @error('title') error @enderror"
                       placeholder="Enter article title">
                @error('title')
                    <span class="admin-error-message">{{ $message }}</span>
                @enderror
            </div>

            <!-- Category and Status -->
            <div class="admin-form-grid admin-form-grid-2">
                <div class="admin-form-group">
                    <label for="category_id" class="admin-label required">Category</label>
                    <select name="category_id" id="category_id" 
                            class="admin-select @error('category_id') error @enderror">
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <span class="admin-error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="admin-form-group">
                    <label for="status" class="admin-label required">Status</label>
                    <select name="status" id="status" 
                            class="admin-select @error('status') error @enderror">
                        <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="published" {{ old('status') === 'published' ? 'selected' : '' }}>Published</option>
                    </select>
                    @error('status')
                        <span class="admin-error-message">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- Featured Image -->
            <div class="admin-form-group">
                <label for="featured_image" class="admin-label">Featured Image</label>
                <input type="file" name="featured_image" id="featured_image" accept="image/*"
                       class="admin-file-input @error('featured_image') error @enderror">
                @error('featured_image')
                    <span class="admin-error-message">{{ $message }}</span>
                @enderror
                <span class="admin-help-text">Upload an image file (max 2MB). Supported formats: JPG, PNG, GIF</span>
            </div>

            <!-- Excerpt -->
            <div class="admin-form-group">
                <label for="excerpt" class="admin-label">Excerpt (Optional)</label>
                <textarea name="excerpt" id="excerpt" rows="3" 
                          class="admin-textarea @error('excerpt') error @enderror"
                          placeholder="Brief description of the article...">{{ old('excerpt') }}</textarea>
                @error('excerpt')
                    <span class="admin-error-message">{{ $message }}</span>
                @enderror
                <span class="admin-help-text">If left empty, excerpt will be auto-generated from content.</span>
            </div>

            <!-- Content -->
            <div class="admin-form-group">
                <label for="content" class="admin-label required">Content</label>
                <textarea name="content" id="content" rows="15" 
                          class="admin-textarea @error('content') error @enderror"
                          placeholder="Write your article content here...">{{ old('content') }}</textarea>
                @error('content')
                    <span class="admin-error-message">{{ $message }}</span>
                @enderror
            </div>

            <!-- Featured Toggle -->
            <div class="admin-form-group">
                <div class="flex items-center">
                    <input type="checkbox" name="is_featured" id="is_featured" value="1" 
                           {{ old('is_featured') ? 'checked' : '' }}
                           class="admin-checkbox">
                    <label for="is_featured" class="ml-2 admin-text-primary">
                        Mark as featured article
                    </label>
                </div>
                <span class="admin-help-text">Featured articles will be displayed prominently on the homepage.</span>
            </div>

            <!-- Submit Buttons -->
            <div class="admin-form-actions">
                <a href="{{ route('admin.articles.index') }}" 
                   class="admin-btn admin-btn-secondary">
                    Cancel
                </a>
                <button type="submit" 
                        class="admin-btn admin-btn-primary">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    Create Article
                </button>
            </div>
        </form>
    </div>
</div>
@endsection