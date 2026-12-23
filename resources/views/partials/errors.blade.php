@if($errors->any())
    <div class="mb-4 rounded-md border border-red-200 bg-red-50 p-4 text-red-700">
        <strong>Please fix the following errors:</strong>
        <ul class="mt-2 list-disc pl-5">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
