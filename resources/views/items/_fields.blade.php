{{-- Shared form fields for "Submit Item Report" and "Admin Edit". $item is optional. --}}
<label>Report Type</label>
<div class="radio">
    <label><input type="radio" name="type" value="lost" @checked(old('type', $item->type ?? 'lost') === 'lost')> Lost Item</label>
    <label><input type="radio" name="type" value="found" @checked(old('type', $item->type ?? 'lost') === 'found')> Found Item</label>
</div>

<div class="row">
    <div>
        <label for="name">Item Name</label>
        <input id="name" name="name" value="{{ old('name', $item->name ?? '') }}" required>
    </div>
    <div>
        <label for="category">Category</label>
        <select id="category" name="category" required>
            @foreach (\App\Models\Item::CATEGORIES as $category)
                <option value="{{ $category }}" @selected(old('category', $item->category ?? '') === $category)>{{ $category }}</option>
            @endforeach
        </select>
    </div>
</div>

<label for="description">Description</label>
<textarea id="description" name="description" rows="3" required>{{ old('description', $item->description ?? '') }}</textarea>

<div class="row">
    <div>
        <label for="location">Location</label>
        <input id="location" name="location" value="{{ old('location', $item->location ?? '') }}" required>
    </div>
    <div>
        <label for="date">Date</label>
        <input id="date" type="date" name="date" value="{{ old('date', (isset($item) && $item->date) ? $item->date->format('Y-m-d') : now()->format('Y-m-d')) }}" required>
    </div>
</div>

<label for="contact">Contact Information</label>
<input id="contact" name="contact" value="{{ old('contact', $item->contact ?? '') }}" placeholder="email and/or phone" required>
