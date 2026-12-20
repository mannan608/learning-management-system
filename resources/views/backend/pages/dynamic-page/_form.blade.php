   <form action="{{ $page ? role_route('role.pages.update', ['page' => $page]) : role_route('role.pages.store') }}"
          method="POST"
          class="space-y-6">
        @csrf
        @if($page)
            @method('PUT')
        @endif

        <div class="rounded-xl border bg-white p-6 space-y-5">

            <div>
                <label class="mb-2 block text-sm font-medium">
                    Page Title
                </label>

                <input type="text"
                       name="title"
                       value="{{ old('title', $page->title ?? '') }}"
                       placeholder="Page Name"
                       class="w-full rounded-lg border-gray-300"
                       required>
            </div>        

            <div>
                <label class="mb-2 block text-sm font-medium">
                    HTML Content
                </label>

                <textarea
                    name="content"
                    rows="25"
                    placeholder="Write your HTML and Tailwind code..."
                    class="w-full rounded-lg border-gray-300 font-mono text-sm"
                >{{ old('content', $page->content ?? '') }}</textarea>
            </div>    

            

        </div>

        <div class="flex justify-end gap-3">
            <a href="{{role_route('role.pages.index')}}"
               class="rounded-lg border px-5 py-2.5">
                Cancel
            </a>

            <button type="submit"
                    class="rounded-lg bg-indigo-600 px-5 py-2.5 text-white">
                Save Page
            </button>
        </div>

    </form>
