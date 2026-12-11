<div class="space-y-4">
    <div>
        <label for="batch_id" class="label">Batch<span class="text-rose-600"> *</span></label>
        <select id="batch_id" name="batch_id" required class="input">
            <option value="">Select a batch</option>
            @foreach ($batches as $batch)
                <option value="{{ $batch->id }}" @selected((int) old('batch_id', $student->batch_id) === $batch->id)>{{ $batch->name }}</option>
            @endforeach
        </select>
        @error('batch_id')
            <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <x-field name="name" label="Name" :value="$student->name" required />
    <x-field name="email" label="Email" type="email" :value="$student->email" required />
    <x-field name="contact_no" label="Contact No" type="tel" :value="$student->contact_no" required />
    <x-field name="address" label="Home Address" :value="$student->address" textarea />
</div>
