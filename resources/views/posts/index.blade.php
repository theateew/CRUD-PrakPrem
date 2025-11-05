<x-app-layout> 
    <x-slot name="header"> 
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 
leading-tight"> 
            {{ __('Posts') }} 
        </h2> 
    </x-slot> 
 
    <div class="py-8"> 
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8"> 
 
            {{-- Notification --}} 
            @if(session('success')) 
            <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg"> 
                
✅
 {{ session('success') }} 
            </div> 
            @endif 
 
            {{-- Unread Notifications --}} 
            @foreach(auth()->user()->unreadNotifications as $notification) 
            <div class="mb-3 flex items-start justify-between bg-green-50 
border border-green-300 p-4 rounded-lg"> 
                <div> 
                    <p class="text-sm text-gray-700 font-medium"> 
                        
�
�
 {{ $notification->created_at->format('d M Y, H:i') 
}} 
                    </p> 
                    <p class="text-gray-900">{{ $notification->data['message'] 
}}</p> 
                </div> 
 
                <a href="{{ route('notifications.mark.as.read', 
$notification->id) }}" 
                    class="text-blue-600 text-sm font-medium hover:underline"> 
                    Mark as Read 
✅
 
                </a> 
            </div> 
            @endforeach 
 
            {{-- Create Post (Non-admin) --}} 
            @if(!auth()->user()->is_admin) 
            <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6 mb-6"> 
                <h3 class="text-lg font-semibold mb-4">Create New Post</h3> 
 
                <form method="POST" action="{{ route('posts.store') }}"> 
                    @csrf 
 
                    <div class="mb-4"> 
                        <label class="block text-sm font-medium 
mb-1">Title</label> 
                        <input type="text" name="title" class="w-full p-2 
border rounded-lg focus:ring focus:ring-blue-300"> 
                        @error('title') <p class="text-red-600 text-sm 
mt-1">{{ $message }}</p> @enderror 
                    </div> 
 
                    <div class="mb-4"> 
                        <label class="block text-sm font-medium 
mb-1">Body</label> 
                        <textarea name="body" rows="3" class="w-full p-2 
border rounded-lg focus:ring focus:ring-blue-300"></textarea> 
                        @error('body') <p class="text-red-600 text-sm mt-1">{{ 
$message }}</p> @enderror 
                    </div> 
 
                    <button class="w-full bg-blue-600 hover:bg-blue-700 
text-white py-2 rounded-lg font-semibold"> 
                        Submit 
�
�
 
                    </button> 
                </form> 
            </div> 
            @endif 
 
            {{-- Posts Table --}} 
            <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6"> 
                <h3 class="text-lg font-semibold mb-4">Post List</h3> 
 
                <div class="overflow-x-auto"> 
                    <table class="min-w-full border rounded-md"> 
                        <thead class="bg-gray-100 dark:bg-gray-700 
text-gray-800 dark:text-gray-200"> 
                            <tr> 
                                <th class="px-3 py-2 text-left text-sm 
font-medium">ID</th> 
                                <th class="px-3 py-2 text-left text-sm 
font-medium">Title</th> 
                                <th class="px-3 py-2 text-left text-sm 
font-medium">Body</th> 
                                <th class="px-3 py-2 text-center text-sm 
font-medium">Status</th> 
                                @if(auth()->user()->is_admin) 
                                <th class="px-3 py-2 text-center text-sm 
font-medium">Action</th> 
                                @endif 
                            </tr> 
                        </thead> 
                        <tbody class="text-sm"> 
                            @forelse($posts as $post) 
                            <tr class="border-b hover:bg-gray-50 
dark:hover:bg-gray-700"> 
                                <td class="px-3 py-2">{{ $post->id }}</td> 
                                <td class="px-3 py-2">{{ $post->title }}</td> 
                                <td class="px-3 py-2">{{ $post->body }}</td> 
                                <td class="px-3 py-2 text-center"> 
                                    @if($post->is_approved) 
                                    <span class="text-green-600 
font-medium">
 ✅
 Approved</span> 
                                    @else 
                                    <span class="text-yellow-600 
font-medium">
 ⏳
 Pending</span> 
                                    @endif 
                                </td> 
                                @if(auth()->user()->is_admin) 
                                <td class="px-3 py-2 text-center"> 
                                    @if(!$post->is_approved) 
                                    <a href="{{ route('posts.approve', 
$post->id) }}" 
                                        class="bg-green-600 hover:bg-green-700 
text-white px-3 py-1 rounded text-sm font-semibold"> 
                                        Approve 
✅
 
                                    </a> 
                                    @else 
                                    <span class="text-gray-400">—</span> 
                                    @endif 
                                </td> 
                                @endif 
                            </tr> 
                            @empty 
                            <tr> 
                                <td colspan="5" class="text-center py-4 
text-gray-500">No posts available.</td> 
                            </tr> 
                            @endforelse 
                        </tbody> 
                    </table> 
                </div> 
            </div> 
 
        </div> 
    </div> 
</x-app-layout> 