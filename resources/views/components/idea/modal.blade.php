@props(['idea' => new App\Models\Idea()])

<x-modal name="{{ $idea->exists ? 'edit-idea' : 'create-idea' }}" 
    title="{{ $idea->exists ? 'Edit Idea' : 'New Idea' }}">
    <form 
        x-data="{ 
            status: @js(old('status', $idea->status->value)),
            newStep: '',
            steps: @js(old('steps', $idea->steps->map->only(['id', 'description', 'completed']))), 
            newLink: '',
            links: @js(old('links', $idea->links ?? [])),
        }" 
        method="POST" 
        action="{{ $idea->exists ? route('idea.update', $idea) : route('idea.store') }}"
        enctype="multipart/form-data"
        >        
        @csrf
        @if($idea->exists)
            @method('PATCH')
        @endif
        <div class="space-y-6">
            <x-form.field
                label="Title"
                name="title"
                placeholder="Enter title"
                outoffocus
                required
                :value="$idea->title"
            />
            <div class="space-y-2">  
                <label for="status" class="label">Status</label>
                <div class="flex gap-x-3">
                    @foreach (App\IdeaStatus::cases() as $status)
                        <button 
                            type="button"
                            @click="status = @js($status->value)"
                            data-test="button-status-{{ $status->value }}"
                            class="btn flex-1 h-10"
                            :class="{'btn-outlined': status !== @js($status->value)}"
                        >
                            {{ $status->label() }}
                        </button>
                    @endforeach
                    <input 
                        type="hidden" 
                        name="status" 
                        value="{{ old('status', $idea->status->value ?? 'draft') }}"
                        :value="status" 
                        class="input"
                    >
                </div>
                <x-form.error name="status" />

            </div>
            <x-form.field
                label="Description"
                name="description"
                type="textarea"
                placeholder="Describe idea"
                :value="$idea->description"
            />
            <div class="space-y-2">
                <label for="image" class="label">Featured Image</label>
                @if($idea->image_path)
                <div class="space-y-2">
                    <img src="{{ asset('storage/' . $idea->image_path) }}" alt="{{ $idea->title }}" 
                        class="w-full h-48 object-cover rounded-lg">
                    <button class="btn btn-outlined h-10 w-full"
                        form="delete-image-form">Remove Image
                    </button>
                </div>
                @endif
                <input type="file" name="image" accept="image/*">
                <x-form.error name="image" />
            </div>
            <div>                        
                <fieldset class="space-y-2">
                    <legend class="label">Actionable Steps</legend>
                    <template x-for="(step, index) in steps" :key="step.id || index">
                        <div class="flex gap-x-2 items-center">
                            <input 
                                :name="`steps[${index}][description]`" 
                                x-model="step.description" 
                                class="input flex-1">
                            <input 
                                type="hidden"
                                :name="`steps[${index}][completed]`" 
                                :value ="step.completed ? '1' : '0'" 
                                class="input flex-1">
                            <button 
                                type="button" 
                                aria-label="Remove step"
                                @click="steps.splice(index, 1)"
                                class="form-muted-icon"
                            >
                                &#10005;
                            </button>
                        </div>
                    </template>

                    <div class="flex gap-x-2 items-center">
                        <input 
                            x-model="newStep"                                    
                            id="new-step"
                            data-test="new-step"
                            placeholder="step to take"
                            class="input flex-1"
                            spellcheck="false"
                        >
                        <button 
                            type="button" 
                            @click="
                                steps.push({description: newStep.trim(), completed: false}); 
                                newStep = '';
                            "
                            data-test="submit-new-step-button"
                            :disabled="newStep.trim().length === 0"
                            aria-label="Add new step"
                            class="form-muted-icon"
                        >
                            &#43;
                        </button>
                    </div>
                </fieldset>
            </div>
            <div>                        
                <fieldset class="space-y-2">
                    <legend class="label">Links</legend>                            
                    <template x-for="(link, index) in links" :key="link">
                        <div class="flex gap-x-2 items-center">
                            <input 
                                name="links[]" 
                                x-model="link" 
                                class="input flex-1">
                            <button 
                                type="button" 
                                aria-label="Remove link"
                                @click="links.splice(index, 1)"
                                class="form-muted-icon"
                            >
                                &#10005;
                            </button>
                        </div>
                    </template>
                    <div class="flex gap-x-2 items-center">
                        <input 
                            x-model="newLink"
                            type="url"
                            id="new-link"
                            data-test="new-link"
                            placeholder="http://example.com"
                            autocomplete="url" 
                            class="input flex-1"
                            spellcheck="false"
                        >
                        <button type="button" 
                            @click="links.push(newLink.trim()); 
                                newLink = '';
                            "
                            data-test="submit-new-link-button"
                            :disabled="newLink.trim().length === 0"
                            aria-label="Add new link"
                            class="form-muted-icon"
                        >
                            &#43;
                        </button>
                    </div>
                </fieldset>
            </div>
            <div class="flex justify-end gap-x-5">
                <button type="button" @click="$dispatch('close-modal')">Cancel</button>
                <button class="btn" type="submit">{{ $idea->exists ? 'Update' : 'Create' }}</button>
            </div>
            <div class="flex justify-end gap-x-5">
                <x-form.error name="status" />
            </div>
        </div>
    </form>
    @if ($idea->image_path)
        <form method="POST" action="{{ route('idea.image.destroy', $idea) }}" id="delete-image-form">
            @csrf
            @method('DELETE')
        </form>
    @endif
</x-modal> 