<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use App\Models\User;
use App\Models\ChatSession;
use App\Models\ChatMessage;
use App\Models\MessageReact;
use DB;

class CommonController extends Controller
{
    public function loginIndex()
    {
        return view('login');
    }

    public function loginPost(Request $request)
    {
        $user = Auth::attempt(['email' => $request->email, 'password' => $request->password]);
        if($user)
        {
            Auth::user()->update(['last_login' => now()]);
            return to_route('chat');
        }
    }

    public function logout()
    {
        Auth::logout();
        return to_route('login');
    }

    public function chatIndex()
    {
        // $authId = Auth::id();


        // $chatSessions = DB::table('chat_sessions')
        //     ->whereJsonContains('data->users', $authId)
        //     ->orderBy('created_at','desc')
        //     ->get();

        // $usersList = $chatSessions->map(function ($chat) use ($authId) {

        //     $data = json_decode($chat->data, true);

        //     // Remove logged-in user
        //     $otherUserIds = collect($data['users'])
        //         ->filter(fn($id) => (int)$id !== (int)$authId)
        //         ->values()
        //         ->toArray();

        //     // Archeived Users
        //     if (!empty($data['is_archeive']) &&
        //     !in_array((int)$authId, array_map('intval', $data['is_archeive'])))
        //     {
        //         return null; // mark for removal
        //     }

        //     // Get user names
        //     $users = User::whereIn('id', $otherUserIds)->get(['id', 'name']);

        //     return [
        //         'session_id' => $chat->id,
        //         'chat_type'  => $chat->chat_type,
        //         'user_ids'   => $otherUserIds,
        //         'user_names' => $users->pluck('name')->toArray(), // ["User5", "User95"]
        //         'display_name' => $users->pluck('name')->implode(', '), // "User5, User95"
        //     ];
        // })->filter()->toArray();

        $authId = Auth::id();

        $chatSessions = DB::table('chat_sessions')
            ->whereJsonContains('data->users', $authId)
            ->orderBy('created_at','desc')
            ->get();

        $activeChats = [];
        $archivedChats = [];
        $pinnedChats = [];

        foreach ($chatSessions as $chat) {

            $data = json_decode($chat->data, true);

            // Remove logged-in user
            $otherUserIds = collect($data['users'])
                ->filter(fn($id) => (int)$id !== (int)$authId)
                ->values()
                ->toArray();

            // Check archive
            $isArchived = !empty($data['is_archive']) &&
            in_array((int)$authId, array_map('intval', $data['is_archive']));

            // check pin
            $isPinned = !empty($data['is_pin']) &&
            in_array((int)$authId, array_map('intval', $data['is_pin']));

            // set mark us read
            $isMarkAsFav = !empty($data['is_mark_fav']) &&
            in_array((int)$authId, array_map('intval', $data['is_mark_fav']));

            // block Unblock
            $isBlock = !empty($data['is_block']) &&
            in_array((int)$authId, array_map('intval', $data['is_block']));

            // check delete
            $isDelete = collect($data['is_delete'] ?? [])
            ->contains(fn($item) => ((int)$item['user_id'] === (int)$authId && $item['status'] == true));

            // check admin
            $isAdmin = !empty($data['is_admin']) &&
            in_array((int)$authId, array_map('intval', $data['is_admin']));

            if ($isDelete)
            {
                continue;
            }

            // Get user names
            $users = User::whereIn('id', $otherUserIds)->get(['id', 'name']);

            $chatData = [
                'session_id' => $chat->id,
                'chat_type'  => $chat->chat_type,
                'user_ids'   => $otherUserIds,
                'user_names' => $users->pluck('name')->toArray(),
                'display_name' => empty($data['group_name']) ? $users->pluck('name')->implode(', ') : $data['group_name'],
                'markAsFav' => ($isMarkAsFav) ? 1 : 0,
                'isBlock' => ($isBlock) ? 'un_block' : 'block',
            ];

            if ($chat->chat_type == 2)
            {
                $groupChatData = [
                    'isAdmin' => ($isAdmin) ? true : false,
                ];
                $chatData = array_merge($chatData, $groupChatData);
            }

            if ($isArchived) {
                $archivedChats[] = $chatData;
            } else if($isPinned) {
                $pinnedChats[] = $chatData;
            }
            else{
                $activeChats[] = $chatData;
            }

        }
                
        return view('chat', compact('activeChats', 'archivedChats', 'pinnedChats'));
    }

    public function userAllAjax()
    {
        $users = User::where('id', '!=', auth()->user()->id)->get();
        return response()->json(['users' => $users]);
    }

    public function sessionStore(Request $request)
    {
        $chatType = $request->chatType;
        $groupName = $request->groupName;
        $users = $request->users ?? [];
        $users = array_map('intval', $users);
        
        $users[] = Auth::id();
        
        $users = array_unique($users);
        sort($users);  // output is  array:2 [ // app\Http\Controllers\CommonController.php:53 0 => "3"1 => 95 ]
        
        $query = ChatSession::where('chat_type', $chatType);

        foreach ($users as $user) {
            $query->whereJsonContains('data->users', $user);
        }
        
        $chat_session = $query->first();

        if(!$chat_session)
        {
            $getData = [];
            if ($chatType == 2 && $groupName != NULL)
            {
                $getData = [
                    'users'=> $users,
                    'group_name' => $groupName,
                    'is_admin' => [Auth::id()]
                ];
            }
            else
            {
                $getData = [
                    'users'=> $users,
                ];
            }
            $data = [
                'data' => $getData
            ];

            if ($chatType == 2)
            {
                $chatTypeStore = [
                    'chat_type' => 2,
                ];
                $data = array_merge($data,$chatTypeStore);
            }

            $chat_session = ChatSession::create($data);
            $res = 'block';
        } else
        {
            $authId = Auth::id();
        
            $data = $chat_session->data; // casted array
        
            $deleteList = $data['is_delete'] ?? [];
        
            $updated = false;
        
            foreach ($deleteList as &$item) {
        
                // Handle both formats (safe)
                if (is_array($item) && isset($item['user_id']) && (int)$item['user_id'] === (int)$authId) {
                    
                    $item['status'] = false; // enable chat again
                }
            }
        
            unset($item); // important (reference cleanup)
        
            $data['is_delete'] = array_values($deleteList);
        
            $chat_session->update([
                'data' => $data
            ]);

            $isBlock = !empty($data['is_block']) &&
            in_array((int)$authId, array_map('intval', $data['is_block']));

            if($isBlock)
            {
                $res = 'un_block';
            } else
            {
                $res = 'block';
            }
        }

        $users = User::whereIn('id', $request->users)->get();
        return response()->json(['users' => $users, 'session_id' => $chat_session->id, 'isBlock' => $res]);

    }

    public function messageStore(Request $request)
    {
        $session_id = $request->session_id;
        $message = $request->message;
        $message_type = $request->message_type;

        $data = [
            'chat_session_id' => $session_id,
            'user_id' => Auth::id(),
            'message' => $message,
            'message_type' => $message_type
        ];

        ChatMessage::create($data);

        return response()->json(['sessionId' => $session_id]);
    }

    public function loadMessage(Request $request)
    {
        $sessionId = $request->session_id;
        // $messages = DB::table('chat_messages')->select(['chat_messages.*', 'users.name as username'])->join('users', 'users.id', '=' ,'chat_messages.user_id')->where('chat_session_id', $sessionId)->get();
        $chat = DB::table('chat_sessions')->where('id', $sessionId)->first();

        $data = json_decode($chat->data, true);
        
        $authId = Auth::id();
        
        $deletedAt = collect($data['is_delete'] ?? [])
            ->first(function ($item) use ($authId) {
        
                if (is_array($item) && isset($item['user_id'])) {
                    return (int)$item['user_id'] === (int)$authId;
                }
        
                return false;
            })['deleted_at'] ?? null;

        // $messages = DB::table('chat_messages')
        // ->select(['chat_messages.*', 'users.name as username'])
        // ->join('users', 'users.id', '=', 'chat_messages.user_id')
        // ->where('chat_session_id', $sessionId)
        // ->when($deletedAt, function ($query) use ($deletedAt) {
        //     $query->where('chat_messages.created_at', '>', $deletedAt);
        // })
        // ->get();

        $messages = DB::table('chat_messages')
            ->select([
                'chat_messages.id',
                'chat_messages.chat_session_id',
                'chat_messages.user_id',
                'chat_messages.message',
                'chat_messages.created_at',
                'chat_messages.updated_at',
                'users.name as username',
                DB::raw('GROUP_CONCAT(message_reacts.react) as reacts'),
                DB::raw('GROUP_CONCAT(u.name) as reacted_users'),
                DB::raw('GROUP_CONCAT(u.id) as reacted_users_ids'),
            ])
            ->join('users', 'users.id', '=', 'chat_messages.user_id')
            ->leftJoin('message_reacts', 'chat_messages.id', '=', 'message_reacts.chat_message_id')
            ->leftJoin('users as u', 'u.id', '=', 'message_reacts.user_id')
            ->where('chat_session_id', $sessionId)
            ->when($deletedAt, fn($q) => $q->where('chat_messages.created_at', '>', $deletedAt))
            ->groupBy(
                'chat_messages.id',
                'chat_messages.chat_session_id',
                'chat_messages.user_id',
                'chat_messages.message',
                'chat_messages.created_at',
                'chat_messages.updated_at',
                'users.name'
            )
            ->get();

        return response()->json(['messages' => $messages]);
    }

    public function archiveStore(Request $request)
    {
        $type = $request->type; // it is archive, unarchive
        $sessionId = $request->session_id;
        $chat = ChatSession::find($sessionId);
        $authId = Auth::id();
        if ($type == 'archive')
        {
            $data = $chat->data; // make sure cast = array in model
        
            // Get existing archive list
            $archive = $data['is_archive'] ?? [];
            
            // Normalize + avoid duplicates
            $archive[] = $authId;
            $archive = array_unique(array_map('intval', $archive));
            
            // Update back
            $data['is_archive'] = array_values($archive);
            
            $chat->update([
                'data' => $data
            ]);
        } elseif ($type == 'unarchive')
        {
            $data = $chat->data; // casted array
        
            // Get existing archive list
            $archive = $data['is_archive'] ?? [];
        
            // Remove current user
            $archive = array_filter($archive, function ($id) use ($authId) {
                return (int)$id !== (int)$authId;
            });
        
            // Re-index array
            $data['is_archive'] = array_values($archive);
        
            // Update
            $chat->update([
                'data' => $data
            ]);
        }

        return true;
    }

    public function pinStore(Request $request)
    {
        $type = $request->type; // it is pin, unpin
        $sessionId = $request->session_id;
        $chat = ChatSession::find($sessionId);
        $authId = Auth::id();
        if ($type == 'pin')
        {
            $data = $chat->data; // make sure cast = array in model
        
            // Get existing archive list
            $pin = $data['is_pin'] ?? [];
            
            // Normalize + avoid duplicates
            $pin[] = $authId;
            $pin = array_unique(array_map('intval', $pin));
            
            // Update back
            $data['is_pin'] = array_values($pin);
            
            $chat->update([
                'data' => $data
            ]);
        } elseif ($type == 'unpin')
        {
            $data = $chat->data; // casted array
        
            // Get existing archive list
            $pin = $data['is_pin'] ?? [];
        
            // Remove current user
            $pin = array_filter($pin, function ($id) use ($authId) {
                return (int)$id !== (int)$authId;
            });
        
            // Re-index array
            $data['is_pin'] = array_values($pin);
        
            // Update
            $chat->update([
                'data' => $data
            ]);
        }

        return true;
    }

    public function favStore(Request $request)
    {
        $type = $request->type; // it is fav_set, fav_remove
        $sessionId = $request->session_id;
        $chat = ChatSession::find($sessionId);
        $authId = Auth::id();
        if ($type == 'fav_set')
        {
            $data = $chat->data; // make sure cast = array in model
        
            // Get existing archive list
            $fav = $data['is_mark_fav'] ?? [];
            
            // Normalize + avoid duplicates
            $fav[] = $authId;
            $fav = array_unique(array_map('intval', $fav));
            
            // Update back
            $data['is_mark_fav'] = array_values($fav);
            
            $chat->update([
                'data' => $data
            ]);
        } elseif ($type == 'fav_remove')
        {
            $data = $chat->data; // casted array
        
            // Get existing archive list
            $fav = $data['is_mark_fav'] ?? [];
        
            // Remove current user
            $fav = array_filter($fav, function ($id) use ($authId) {
                return (int)$id !== (int)$authId;
            });
        
            // Re-index array
            $data['is_mark_fav'] = array_values($fav);
        
            // Update
            $chat->update([
                'data' => $data
            ]);
        }

        return true;
    }

    public function blockStore(Request $request)
    {
        $type = $request->type; // it is block, unblock
        $sessionId = $request->session_id;
        $chat = ChatSession::find($sessionId);
        $authId = Auth::id();
        if ($type == 'block')
        {
            $data = $chat->data; // make sure cast = array in model
        
            // Get existing archive list
            $block = $data['is_block'] ?? [];
            
            // Normalize + avoid duplicates
            $block[] = $authId;
            $block = array_unique(array_map('intval', $block));
            
            // Update back
            $data['is_block'] = array_values($block);
            
            $chat->update([
                'data' => $data
            ]);
            $res = 'un_block';
        } elseif ($type == 'un_block')
        {
            $data = $chat->data; // casted array
        
            // Get existing archive list
            $block = $data['is_block'] ?? [];
        
            // Remove current user
            $block = array_filter($block, function ($id) use ($authId) {
                return (int)$id !== (int)$authId;
            });
        
            // Re-index array
            $data['is_block'] = array_values($block);
        
            // Update
            $chat->update([
                'data' => $data
            ]);
            $res = 'block';
        }

        return response()->json(['res' => $res]);
    }

    public function deleteChat(Request $request)
    {
        $sessionId = $request->session_id;
        $type = $request->type;
        $chat = ChatSession::find($sessionId);
        $authId = Auth::id();
        $data = $chat->data; // make sure cast = array in model
        
        // Get existing archive list
        $deleteList = $data['is_delete'] ?? [];
        
        // Remove existing entry for same user (avoid duplicates)
        $deleteList = array_filter($deleteList, function ($item) use ($authId) {
            return (int)$item['user_id'] !== (int)$authId;
        });

        // Add new delete entry
        $deleteList[] = [
            'user_id' => $authId,
            'deleted_at' => now()->toDateTimeString(),
            'status' => $type == "delete-chat" ? true : false,
        ];
        
        // Re-index
        $data['is_delete'] = array_values($deleteList);
        
        $chat->update([
            'data' => $data
        ]);
        return true;
    }

    public function reactStore(Request $request)
    {
        $emoji = $request->emoji;
        $messageId = $request->messageId;

        $react = MessageReact::updateOrCreate(
            [
                'chat_message_id' => $messageId,
                'user_id' => auth()->id()
            ],
            [
                'react' => $emoji
            ]
        );
        
        if ($react)
        {
            return response()->json(["success" => true]);
        }
        return response()->json(["success" => false]);
    }
    public function editChatName(Request $request)
    {
        $sessionId = $request->sessionId;
        $chatName = $request->chatName;

        $chat_session = ChatSession::find($sessionId);

        $data = $chat_session->data;

        $data['group_name'] = $chatName;

        $chat_session->update([
            'data' => $data,
        ]);


        return response()->json(["success" => true]);
    }
}
