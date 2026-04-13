<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <meta name="description" content="Smarthr - Bootstrap Admin Template">
    <meta name="keywords" content="admin, estimates, bootstrap, business, html5, responsive, Projects">
    <meta name="author" content="Dreams technologies - Bootstrap Admin Template">
    <meta name="robots" content="noindex, nofollow">
    <title>Smarthr Admin Template</title>

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.png">

    <!-- Apple Touch Icon -->
    <link rel="apple-touch-icon" sizes="180x180" href="assets/img/apple-touch-icon.png">

    <!-- Theme Script js -->
    <script src="assets/js/theme-script.js"></script>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">

    <!-- Feather CSS -->
    <link rel="stylesheet" href="assets/plugins/icons/feather/feather.css">

    <!-- Tabler Icon CSS -->
    <link rel="stylesheet" href="assets/plugins/tabler-icons/tabler-icons.min.css">

    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <!-- Fontawesome CSS -->
    <link rel="stylesheet" href="assets/plugins/fontawesome/css/fontawesome.min.css">
    <link rel="stylesheet" href="assets/plugins/fontawesome/css/all.min.css">

    <!-- Color Picker Css -->
    <link rel="stylesheet" href="assets/plugins/flatpickr/flatpickr.min.css">
    <link rel="stylesheet" href="assets/plugins/@simonwep/pickr/themes/nano.min.css">

    <!-- Main CSS -->
    <link rel="stylesheet" href="assets/css/style.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/emoji-mart@latest/css/emoji-mart.css">

    <style>
        .message-reactions {
            position: absolute;
            /* bottom: -5px; */
            right: -5px;
            background: #fff;
            border-radius: 20px;
            padding: 2px 6px;
            display: flex;
            gap: 4px;
            font-size: 12px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        .message-reactions-right {
            position: absolute;
            /* bottom: -5px; */
            right: 60px;
            background: #fff;
            border-radius: 20px;
            padding: 2px 6px;
            display: flex;
            gap: 4px;
            font-size: 12px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
    </style>

</head>

<body>

    <div id="global-loader" style="display: none;">
        <div class="page-loader"></div>
    </div>

    <!-- Main Wrapper -->
    <div class="main-wrapper">


       @include('header')

        <!-- Page Wrapper -->
        <div class="page-wrapper">
            <div class="content">
                <div>
                    <h3 class="text-center text-primary">{{ Auth::user()->name }}</h3>
                </div>
                <!-- Breadcrumb -->
                <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
                    <div class="my-auto mb-2">
                        <h2 class="mb-1">Chat</h2>
                        <nav>
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item">
                                    <a href="index.html"><i class="ti ti-smart-home"></i></a>
                                </li>
                                <li class="breadcrumb-item">
                                    Applications
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">Chat</li>
                            </ol>
                        </nav>
                    </div>
                    <div class="head-icons">
                        <a href="javascript:void(0);" class="" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Collapse" id="collapse-header">
							<i class="ti ti-chevrons-up"></i>
						</a>
                    </div>
                </div>
                <div class="chat-wrapper">
                    <!-- Chats sidebar -->
                    <div class="sidebar-group">
                        <div id="chats" class="sidebar-content active slimscroll">

                            <div class="slimscroll">

                                <div class="chat-search-header">
                                    <div class="header-title d-flex align-items-center justify-content-between">
                                        <h4 class="mb-3">Chats</h4>
                                    </div>

                                    <!-- Chat Search -->
                                    <div class="search-wrap">
                                        <form action="chat.html">
                                            <div class="input-group">
                                                <!-- <input type="text" class="form-control" placeholder="Search For Contacts or Messages"> -->
                                                <select class="form-control user-list-ajax">
                                                    <option value="">Please select your user</option>
                                                </select>
                                                <span class="input-group-text"><i class="ti ti-search"></i></span>
                                            </div>
                                        </form>
                                    </div>
                                    <!-- /Chat Search -->

                                    <!-- group chat -->
                                    <div class="search-wrap">
                                        <form action="chat.html">
                                            <div class="input-group">
                                                <button type="button" class="input-group-text" data-toggle="modal" data-target="#groupchatmodal">Add Group Chat<i class="fa fa-users"></i></button>
                                            </div>
                                        </form>
                                    </div>
                                    <!-- /Group chat -->
                                </div>

                                <div class="sidebar-body chat-body" id="chatsidebar">

                                    @if(!empty($archivedChats))
                                    <button class="archive-btn">
                                        <i class="ti ti-archive"></i>
                                        Archive
                                    </button>
                                    @endif
                                    <div class="chat-users-wrap archeived-user-list d-none">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <h5 class="chat-title">Archived Chats</h5>
                                        </div>
                                        @foreach($archivedChats as $chat)
                                            <div class="chat-list">
                                                <a href="#" class="chat-user-list" data-session-id="@json($chat['session_id'])" data-users-name='@json($chat["user_names"])' data-is-block="{{ $chat['isBlock'] }}">
                                                    @if(!empty($chat['markAsFav']) && $chat['markAsFav'] == 1)
                                                        <h1>❤️</h1>
                                                    @endif
                                                    <div class="avatar avatar-lg online me-2">
                                                        <img src="assets/img/profiles/avatar-18.jpg" class="rounded-circle" alt="image">
                                                    </div>
                                                    <div class="chat-user-info">
                                                        <div class="chat-user-msg">
                                                            <h6>{{ $chat['display_name'] }}</h6>
                                                            <p>Hi How are you 🔥</p>
                                                        </div>
                                                        <div class="chat-user-time">
                                                            <span class="time">Sunday</span>
                                                            <div class="chat-pin">
                                                                <span class="count-message fs-12 fw-semibold">25</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </a>
                                                <div class="chat-dropdown">
                                                    <a class="#" href="#" data-bs-toggle="dropdown">
                                                    <i class="ti ti-dots-vertical"></i>
                                                </a>
                                                    <ul class="dropdown-menu dropdown-menu-end p-3">
                                                        <li class="unarchiveset-list" data-session-id="@json($chat['session_id'])"><a class="dropdown-item" href="#"><i class="ti ti-box-align-right me-2"></i>UnArchive Chat</a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                    @if(!empty($pinnedChats))
                                        <div class="chat-users-wrap">
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <h5 class="chat-title">Pinned Chats</h5>
                                            </div>
                                            @foreach($pinnedChats as $chat)
                                                <div class="chat-list">
                                                    <a href="#" class="chat-user-list" data-session-id="@json($chat['session_id'])" data-users-name='@json($chat["user_names"])' data-is-block="{{ $chat['isBlock'] }}">
                                                        @if(!empty($chat['markAsFav']) && $chat['markAsFav'] == 1)
                                                            <h1>❤️</h1>
                                                        @endif
                                                        <div class="avatar avatar-lg online me-2">
                                                            <img src="assets/img/profiles/avatar-18.jpg" class="rounded-circle" alt="image">
                                                        </div>
                                                        <div class="chat-user-info">
                                                            <div class="chat-user-msg">
                                                                <h6>{{ $chat['display_name'] }}</h6>
                                                                <p>Hi How are you 🔥</p>
                                                            </div>
                                                            <div class="chat-user-time">
                                                                <span class="time">Sunday</span>
                                                                <div class="chat-pin">
                                                                    <span class="count-message fs-12 fw-semibold">25</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </a>
                                                    <div class="chat-dropdown">
                                                        <a class="#" href="#" data-bs-toggle="dropdown">
                                                        <i class="ti ti-dots-vertical"></i>
                                                    </a>
                                                        <ul class="dropdown-menu dropdown-menu-end p-3">
                                                            <li class="unpinset-list" data-session-id="@json($chat['session_id'])"><a class="dropdown-item" href="#"><i class="ti ti-pinned me-2"></i>UnPin Chats</a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif

                                    <!-- Left Chat Title -->
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h5 class="chat-title">All Chats</h5>
                                    </div>
                                    <!-- /Left Chat Title -->

                                    <div class="chat-users-wrap">
                                        <!-- <div class="chat-list">
                                            <a href="chat.html" class="chat-user-list">
                                                <div class="avatar avatar-lg online me-2">
                                                    <img src="assets/img/profiles/avatar-29.jpg" class="rounded-circle" alt="image">
                                                </div>
                                                <div class="chat-user-info">
                                                    <div class="chat-user-msg">
                                                        <h6>Anthony Lewis</h6>
                                                        <p><span class="animate-typing">is typing
														   <span class="dot"></span>
                                                            <span class="dot"></span>
                                                            <span class="dot"></span>
                                                            </span>
                                                        </p>
                                                    </div>
                                                    <div class="chat-user-time">
                                                        <span class="time">02:40 PM</span>
                                                        <div class="chat-pin">
                                                            <i class="ti ti-pin me-2"></i>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                            <div class="chat-dropdown">
                                                <a class="#" href="#" data-bs-toggle="dropdown">
												   <i class="ti ti-dots-vertical"></i>
											   </a>
                                                <ul class="dropdown-menu dropdown-menu-end p-3">
                                                    <li><a class="dropdown-item" href="#"><i class="ti ti-box-align-right me-2"></i>Archive Chat</a></li>
                                                    <li><a class="dropdown-item" href="#"><i class="ti ti-heart me-2"></i>Mark as Favourite</a></li>
                                                    <li><a class="dropdown-item" href="#"><i class="ti ti-check me-2"></i>Mark as Unread</a></li>
                                                    <li><a class="dropdown-item" href="#"><i class="ti ti-pinned me-2"></i>Pin Chats</a></li>
                                                    <li><a class="dropdown-item" href="#"><i class="ti ti-trash me-2"></i>Delete</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="chat-list">
                                            <a href="chat.html" class="chat-user-list">
                                                <div class="avatar avatar-lg online me-2">
                                                    <img src="assets/img/profiles/avatar-01.jpg" class="rounded-circle" alt="image">
                                                </div>
                                                <div class="chat-user-info">
                                                    <div class="chat-user-msg">
                                                        <h6>Elliot Murray</h6>
                                                        <p><i class="ti ti-file me-1"></i>Document</p>
                                                    </div>
                                                    <div class="chat-user-time">
                                                        <span class="time">06:12 AM</span>
                                                        <div class="chat-pin">
                                                            <i class="ti ti-checks text-success"></i>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                            <div class="chat-dropdown">
                                                <a class="#" href="#" data-bs-toggle="dropdown">
												   <i class="ti ti-dots-vertical"></i>
											   </a>
                                                <ul class="dropdown-menu dropdown-menu-end p-3">
                                                    <li><a class="dropdown-item" href="#"><i class="ti ti-box-align-right me-2"></i>Archive Chat</a></li>
                                                    <li><a class="dropdown-item" href="#"><i class="ti ti-heart me-2"></i>Mark as Favourite</a></li>
                                                    <li><a class="dropdown-item" href="#"><i class="ti ti-check me-2"></i>Mark as Unread</a></li>
                                                    <li><a class="dropdown-item" href="#"><i class="ti ti-pinned me-2"></i>Pin Chats</a></li>
                                                    <li><a class="dropdown-item" href="#"><i class="ti ti-trash me-2"></i>Delete</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="chat-list">
                                            <a href="chat.html" class="chat-user-list">
                                                <div class="avatar avatar-lg online me-2">
                                                    <img src="assets/img/profiles/avatar-02.jpg" class="rounded-circle" alt="image">
                                                </div>
                                                <div class="chat-user-info">
                                                    <div class="chat-user-msg">
                                                        <h6>Stephan Peralt</h6>
                                                        <p class="text-danger"><i class="ti ti-video-off me-2"></i>Missed Video Call</p>
                                                    </div>
                                                    <div class="chat-user-time">
                                                        <span class="time">03:15 AM</span>
                                                        <div class="chat-pin">
                                                            <i class="ti ti-pin"></i>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                            <div class="chat-dropdown">
                                                <a class="#" href="#" data-bs-toggle="dropdown">
												   <i class="ti ti-dots-vertical"></i>
											   </a>
                                                <ul class="dropdown-menu dropdown-menu-end p-3">
                                                    <li><a class="dropdown-item" href="#"><i class="ti ti-box-align-right me-2"></i>Archive Chat</a></li>
                                                    <li><a class="dropdown-item" href="#"><i class="ti ti-heart me-2"></i>Mark as Favourite</a></li>
                                                    <li><a class="dropdown-item" href="#"><i class="ti ti-check me-2"></i>Mark as Unread</a></li>
                                                    <li><a class="dropdown-item" href="#"><i class="ti ti-pinned me-2"></i>Pin Chats</a></li>
                                                    <li><a class="dropdown-item" href="#"><i class="ti ti-trash me-2"></i>Delete</a></li>
                                                </ul>
                                            </div>
                                        </div> -->
                                        @foreach($activeChats as $chat)
                                        <div class="chat-list">
                                            <a href="#" class="chat-user-list" data-session-id="@json($chat['session_id'])" data-users-name='@json($chat["user_names"])' data-is-block="{{ $chat['isBlock'] }}">
                                                @if(!empty($chat['markAsFav']) && $chat['markAsFav'] == 1)
                                                    <h1>❤️</h1>
                                                @endif
                                                <div class="avatar avatar-lg online me-2">
                                                    <img src="assets/img/profiles/avatar-18.jpg" class="rounded-circle" alt="image">
                                                </div>
                                                <div class="chat-user-info">
                                                    <div class="chat-user-msg">
                                                        <h6 class="chat_name-{{ $chat['session_id'] }}">{{ $chat['display_name'] }}</h6>
                                                        <p>Hi How are you 🔥</p>
                                                    </div>
                                                    <div class="chat-user-time">
                                                        <span class="time">Sunday</span>
                                                        <div class="chat-pin">
                                                            <span class="count-message fs-12 fw-semibold">25</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                            <div class="chat-dropdown">
                                                <a class="#" href="#" data-bs-toggle="dropdown">
												   <i class="ti ti-dots-vertical"></i>
											   </a>
                                                <ul class="dropdown-menu dropdown-menu-end p-3">
                                                    <li class="archiveset-list" data-session-id="@json($chat['session_id'])"><a class="dropdown-item" href="#"><i class="ti ti-box-align-right me-2"></i>Archive Chat</a></li>
                                                    <li class="mark_fav_set" data-session-id="@json($chat['session_id'])" data-type="{{ (!empty($chat['markAsFav']) && $chat['markAsFav'] == 1) ? 'fav_remove' : 'fav_set' }}"><a class="dropdown-item" href="#"><i class="ti ti-heart me-2"></i> @if(!empty($chat['markAsFav']) && $chat['markAsFav'] == 1) Mark as UnFavourite @else Mark as Favourite @endif</a></li>
                                                    <li><a class="dropdown-item" href="#"><i class="ti ti-check me-2"></i>Mark as Unread</a></li>
                                                    <li class="pinset-list" data-session-id="@json($chat['session_id'])"><a class="dropdown-item" href="#"><i class="ti ti-pinned me-2"></i>Pin Chats</a></li>
                                                    @if (!empty($chat['isAdmin']) && ($chat['isAdmin']))
                                                        <li class="edit-group-name" data-session-id="@json($chat['session_id'])"><a class="dropdown-item" href="#"><i class="ti ti-edit me-2"></i>Change Group Name</a></li>                                                        
                                                    @endif
                                                    <li class="delete-chat" data-session-id="@json($chat['session_id'])"><a class="dropdown-item" href="#"><i class="ti ti-trash me-2"></i>Delete</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                        @endforeach

                                        <!-- <div class="chat-list">
                                            <a href="chat.html" class="chat-user-list">
                                                <div class="avatar avatar-lg online me-2">
                                                    <img src="assets/img/profiles/avatar-14.jpg" class="rounded-circle" alt="image">
                                                </div>
                                                <div class="chat-user-info">
                                                    <div class="chat-user-msg">
                                                        <h6>Harvey Smith</h6>
                                                        <p>Haha oh man 🔥</p>
                                                    </div>
                                                    <div class="chat-user-time">
                                                        <span class="time">03:15 AM</span>
                                                        <div class="chat-pin">
                                                            <i class="ti ti-pin me-2"></i>
                                                            <span class="count-message fs-12 fw-semibold">12</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                            <div class="chat-dropdown">
                                                <a class="#" href="#" data-bs-toggle="dropdown">
												   <i class="ti ti-dots-vertical"></i>
											   </a>
                                                <ul class="dropdown-menu dropdown-menu-end p-3">
                                                    <li><a class="dropdown-item" href="#"><i class="ti ti-box-align-right me-2"></i>Archive Chat</a></li>
                                                    <li><a class="dropdown-item" href="#"><i class="ti ti-heart me-2"></i>Mark as Favourite</a></li>
                                                    <li><a class="dropdown-item" href="#"><i class="ti ti-check me-2"></i>Mark as Unread</a></li>
                                                    <li><a class="dropdown-item" href="#"><i class="ti ti-pinned me-2"></i>Pin Chats</a></li>
                                                    <li><a class="dropdown-item" href="#"><i class="ti ti-trash me-2"></i>Delete</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="chat-list">
                                            <a href="chat.html" class="chat-user-list">
                                                <div class="avatar avatar-lg online me-2">
                                                    <img src="assets/img/profiles/avatar-03.jpg" class="rounded-circle" alt="image">
                                                </div>
                                                <div class="chat-user-info">
                                                    <div class="chat-user-msg">
                                                        <h6>Lori Broaddus</h6>
                                                        <p>Do you know which...</p>
                                                    </div>
                                                    <div class="chat-user-time">
                                                        <span class="time">02:40 PM</span>
                                                        <div class="chat-pin">
                                                            <i class="ti ti-heart-filled text-warning"></i>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                            <div class="chat-dropdown">
                                                <a class="#" href="#" data-bs-toggle="dropdown">
												   <i class="ti ti-dots-vertical"></i>
											   </a>
                                                <ul class="dropdown-menu dropdown-menu-end p-3">
                                                    <li><a class="dropdown-item" href="#"><i class="ti ti-box-align-right me-2"></i>Archive Chat</a></li>
                                                    <li><a class="dropdown-item" href="#"><i class="ti ti-heart me-2"></i>Mark as Favourite</a></li>
                                                    <li><a class="dropdown-item" href="#"><i class="ti ti-check me-2"></i>Mark as Unread</a></li>
                                                    <li><a class="dropdown-item" href="#"><i class="ti ti-pinned me-2"></i>Pin Chats</a></li>
                                                    <li><a class="dropdown-item" href="#"><i class="ti ti-trash me-2"></i>Delete</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="chat-list">
                                            <a href="chat.html" class="chat-user-list">
                                                <div class="avatar avatar-lg online me-2">
                                                    <img src="assets/img/profiles/avatar-15.jpg" class="rounded-circle" alt="image">
                                                </div>
                                                <div class="chat-user-info">
                                                    <div class="chat-user-msg">
                                                        <h6>Brian Villalobos</h6>
                                                        <p>Do you know which...</p>
                                                    </div>
                                                    <div class="chat-user-time">
                                                        <span class="time">06:12 AM</span>
                                                        <div class="chat-pin">
                                                            <i class="ti ti-pin me-2"></i>
                                                            <i class="ti ti-checks text-success"></i>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                            <div class="chat-dropdown">
                                                <a class="#" href="#" data-bs-toggle="dropdown">
												   <i class="ti ti-dots-vertical"></i>
											   </a>
                                                <ul class="dropdown-menu dropdown-menu-end p-3">
                                                    <li><a class="dropdown-item" href="#"><i class="ti ti-box-align-right me-2"></i>Archive Chat</a></li>
                                                    <li><a class="dropdown-item" href="#"><i class="ti ti-heart me-2"></i>Mark as Favourite</a></li>
                                                    <li><a class="dropdown-item" href="#"><i class="ti ti-check me-2"></i>Mark as Unread</a></li>
                                                    <li><a class="dropdown-item" href="#"><i class="ti ti-pinned me-2"></i>Pin Chats</a></li>
                                                    <li><a class="dropdown-item" href="#"><i class="ti ti-trash me-2"></i>Delete</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="chat-list">
                                            <a href="chat.html" class="chat-user-list">
                                                <div class="avatar avatar-lg online me-2">
                                                    <img src="assets/img/profiles/avatar-08.jpg" class="rounded-circle" alt="image">
                                                </div>
                                                <div class="chat-user-info">
                                                    <div class="chat-user-msg">
                                                        <h6>Linda Ray</h6>
                                                        <p><i class="ti ti-photo me-2"></i>Photo</p>
                                                    </div>
                                                    <div class="chat-user-time">
                                                        <span class="time">Wednesday</span>
                                                        <div class="chat-pin">
                                                            <span class="count-message fs-12 fw-semibold">12</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                            <div class="chat-dropdown">
                                                <a class="#" href="#" data-bs-toggle="dropdown">
												   <i class="ti ti-dots-vertical"></i>
											   </a>
                                                <ul class="dropdown-menu dropdown-menu-end p-3">
                                                    <li><a class="dropdown-item" href="#"><i class="ti ti-box-align-right me-2"></i>Archive Chat</a></li>
                                                    <li><a class="dropdown-item" href="#"><i class="ti ti-heart me-2"></i>Mark as Favourite</a></li>
                                                    <li><a class="dropdown-item" href="#"><i class="ti ti-check me-2"></i>Mark as Unread</a></li>
                                                    <li><a class="dropdown-item" href="#"><i class="ti ti-pinned me-2"></i>Pin Chats</a></li>
                                                    <li><a class="dropdown-item" href="#"><i class="ti ti-trash me-2"></i>Delete</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="chat-list">
                                            <a href="chat.html" class="chat-user-list">
                                                <div class="avatar avatar-lg online me-2">
                                                    <img src="assets/img/profiles/avatar-07.jpg" class="rounded-circle" alt="image">
                                                </div>
                                                <div class="chat-user-info">
                                                    <div class="chat-user-msg">
                                                        <h6>Doglas Martini</h6>
                                                        <p class="text-success"><i class="ti ti-video-plus text-success me-2"></i>Incoming Video Call</p>
                                                    </div>
                                                    <div class="chat-user-time">
                                                        <span class="time">02:40 PM</span>
                                                        <div class="chat-pin">
                                                            <i class="ti ti-heart-filled text-warning"></i>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                            <div class="chat-dropdown">
                                                <a class="#" href="#" data-bs-toggle="dropdown">
												   <i class="ti ti-dots-vertical"></i>
											   </a>
                                                <ul class="dropdown-menu dropdown-menu-end p-3">
                                                    <li><a class="dropdown-item" href="#"><i class="ti ti-box-align-right me-2"></i>Archive Chat</a></li>
                                                    <li><a class="dropdown-item" href="#"><i class="ti ti-heart me-2"></i>Mark as Favourite</a></li>
                                                    <li><a class="dropdown-item" href="#"><i class="ti ti-check me-2"></i>Mark as Unread</a></li>
                                                    <li><a class="dropdown-item" href="#"><i class="ti ti-pinned me-2"></i>Pin Chats</a></li>
                                                    <li><a class="dropdown-item" href="#"><i class="ti ti-trash me-2"></i>Delete</a></li>
                                                </ul>
                                            </div>
                                        </div> -->
                                    </div>
                                </div>

                            </div>

                        </div>

                    </div>
                    <!-- / Chats sidebar -->

                    <!-- Chat -->
                    <div class="chat chat-messages show" id="middle">
                        <div>
                            <div class="chat-header">
                                <div class="user-details">
                                    <div class="d-xl-none">
                                        <a class="text-muted chat-close me-2" href="#">
											<i class="fas fa-arrow-left"></i>
										</a>
                                    </div>
                                    <div class="avatar avatar-lg online flex-shrink-0">
                                        <img src="assets/img/profiles/avatar-29.jpg" class="rounded-circle" alt="image">
                                    </div>
                                    <div class="ms-2 overflow-hidden">
                                        <h6 class="header-user">Anthony Lewis</h6>
                                        <input type="text" class="header-session-id">
                                        <span class="last-seen">Online</span>
                                    </div>
                                </div>
                                <div class="chat-options">
                                    <ul>
                                        <li>
                                            <a href="javascript:void(0)" class="btn chat-search-btn" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Search">
												<i class="ti ti-search" ></i>
											</a>
                                        </li>
                                        <li>
                                            <a class="btn no-bg" href="#" data-bs-toggle="dropdown">
												<i class="ti ti-dots-vertical" ></i>
											</a>
                                            <ul class="dropdown-menu dropdown-menu-end p-3">
                                                <li><a href="#" class="dropdown-item"><i class="ti ti-volume-off me-2"></i>Mute Notification</a></li>
                                                <li><a href="#" class="dropdown-item"><i class="ti ti-clock-hour-4 me-2"></i>Disappearing Message</a></li>
                                                <li class="clear-message"><a href="#" class="dropdown-item"><i class="ti ti-clear-all me-2"></i>Clear Message</a></li>
                                                <li class="delete-chat-box"><a href="#" class="dropdown-item"><i class="ti ti-trash me-2"></i>Delete Chat</a></li>
                                                <li class="block-chat"><a href="#" class="dropdown-item"><i class="ti ti-ban me-2"></i><span class="block-text">Block</span></a></li>
                                            </ul>
                                        </li>
                                    </ul>
                                </div>
                                <!-- Chat Search -->
                                <div class="chat-search search-wrap contact-search">
                                    <form>
                                        <div class="input-group">
                                            <input type="text" class="form-control" placeholder="Search Contacts">
                                            <span class="input-group-text"><i class="ti ti-search"></i></span>
                                        </div>
                                    </form>
                                </div>
                                <!-- /Chat Search -->
                            </div>
                            <div class="chat-body chat-page-group slimscroll chat-body-main">
                            <x-chat-message />
                            </div>
                        </div>
                        <div class="chat-footer">
                            <form class="footer-form">
                                <div class="chat-footer-wrap">
                                    <div class="form-item">
                                        <a href="#" class="action-circle"><i class="ti ti-microphone"></i></a>
                                    </div>
                                    <div class="form-wrap">
                                        <input type="text" class="form-control message-text" placeholder="Type Your Message">
                                    </div>
                                    <div class="form-item emoj-action-foot">
                                        <a href="#" class="action-circle"><i class="ti ti-mood-smile"></i></a>
                                        <div class="emoj-group-list-foot down-emoji-circle">
                                            <ul>
                                                <li><a href="javascript:void(0);"><img src="assets/img/icons/emonji-02.svg"  alt="Icon"></a></li>
                                                <li><a href="javascript:void(0);"><img src="assets/img/icons/emonji-05.svg"  alt="Icon"></a></li>
                                                <li><a href="javascript:void(0);"><img src="assets/img/icons/emonji-06.svg"  alt="Icon"></a></li>
                                                <li><a href="javascript:void(0);"><img src="assets/img/icons/emonji-07.svg"  alt="Icon"></a></li>
                                                <li><a href="javascript:void(0);"><img src="assets/img/icons/emonji-08.svg"  alt="Icon"></a></li>
                                                <li class="add-emoj"><a href="javascript:void(0);"><i class="ti ti-plus"></i></a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="form-item position-relative d-flex align-items-center justify-content-center ">
                                        <a href="#" class="action-circle file-action position-absolute">
											<i class="ti ti-folder"></i>
										</a>
                                        <input type="file" class="open-file position-relative" name="files" id="files">
                                    </div>
                                    <div class="form-item">
                                        <a href="#" data-bs-toggle="dropdown">
											<i class="ti ti-dots-vertical"></i>
										</a>
                                        <div class="dropdown-menu dropdown-menu-end p-3">
                                            <a href="#" class="dropdown-item"><i class="ti ti-camera-selfie me-2"></i>Camera</a>
                                            <a href="#" class="dropdown-item"><i class="ti ti-photo-up me-2"></i>Gallery</a>
                                            <a href="#" class="dropdown-item"><i class="ti ti-music me-2"></i>Audio</a>
                                            <a href="#" class="dropdown-item"><i class="ti ti-map-pin-share me-2"></i>Location</a>
                                            <a href="#" class="dropdown-item"><i class="ti ti-user-check me-2"></i>Contact</a>
                                        </div>
                                    </div>
                                    <div class="form-btn">
                                        <button class="btn btn-primary message-send-btn" type="button">
											<i class="ti ti-send"></i>
										</button>
                                    </div>
                                </div>
                                <div class="chat-footer-wrap-block d-flex justify-content-center w-100">
                                <div class="d-flex flex-wrap gap-2 justify-content-center">
                                    <button type="button" class="btn btn-danger btn-label rounded-pill delete-chat-box">
                                        <i class="ti ti-trash label-icon align-middle rounded-pill fs-16 me-2"></i>
                                        Delete Chat
                                    </button>
                                    <button type="button" class="btn btn-success btn-label rounded-pill block-chat">
                                        <i class="ti ti-circle-off label-icon align-middle rounded-pill fs-16 me-2"></i>
                                        Unblock
                                    </button>
                                </div>
                            </div>
                            </form>
                        </div>
                    </div>
                    <!-- /Chat -->
                </div>
            </div>
        </div>
        <!-- /Page Wrapper -->

    </div>
    <!-- /Main Wrapper -->

    <!-- Group chat modal -->
    <div class="modal fade" id="groupchatmodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Add Group Chat</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-6">
                        <label for="">Group Name(Optional)</label>
                    </div>
                    <div class="col-6">
                        <input type="text" name="group_name">
                    </div>
                </div>
                <br>
                <div class="row">
                    <div class="col-6">
                        <label for="">Select Users</label>
                    </div>
                    <div class="col-6">
                        <select name="group_chat_users[]" id="group-chat-users" multiple>
                            <option value="please select multiple users"></option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="create_group_btn">Create Group</button>
            </div>
            </div>
        </div>
    </div>
    <!-- /Group chat modal -->

    <!-- jQuery -->
    <script data-cfasync="false" src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <!-- Latest compiled JavaScript -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Bootstrap Core JS -->

    <!-- Feather Icon JS -->
    <script src="assets/js/feather.min.js"></script>

    <!-- Slimscroll JS -->
    <script src="assets/js/jquery.slimscroll.min.js"></script>

    <!-- Color Picker JS -->
    <script src="assets/plugins/@simonwep/pickr/pickr.es5.min.js"></script>

    <!-- Custom JS -->
    <script src="assets/js/chat.js"></script>
    <script src="assets/js/theme-colorpicker.js"></script>
    <script src="assets/js/script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script defer src="https://static.cloudflareinsights.com/beacon.min.js/v8c78df7c7c0f484497ecbca7046644da1771523124516" integrity="sha512-8DS7rgIrAmghBFwoOTujcf6D9rXvH8xm8JQ1Ja01h9QX8EzXldiszufYa4IFfKdLUKTTrnSFXLDkUEOTrZQ8Qg==" data-cf-beacon='{"version":"2024.11.0","token":"d05194593ce14c8fa5c20a9737ff5d07","r":1,"server_timing":{"name":{"cfCacheStatus":true,"cfEdge":true,"cfExtPri":true,"cfL4":true,"cfOrigin":true,"cfSpeedBrain":true},"location_startswith":null}}'
        crossorigin="anonymous"></script>

    <script src="https://cdn.jsdelivr.net/npm/emoji-mart@latest/dist/browser.js"></script>


    <script>
        $(document).ready(function() {

            // emoji codes start
            const picker = new EmojiMart.Picker({
                onEmojiSelect: (emoji) => {
                    const messageId = picker.dataset.messageId || picker.getAttribute('data-message-id');
                    reactStore(messageId, emoji.native);
                    // let input = $('.message-text');
                    // input.val(input.val() + emoji.native);
                    // input.focus();
                }
            });

            // append to body (better than inside chat)
            document.body.appendChild(picker);

            $(document).on('click', '.emoji-btn', function (e) {
                e.preventDefault();

                let offset = $(this).offset();

                picker.style.top = (offset.top - 350) + 'px'; // adjust if needed
                picker.style.left = offset.left + 'px';

                picker.style.display = 'block';

                picker.dataset.messageId = $(this).data('message-id');
            });

            $(document).on('click', function (e) {
                if (!$(e.target).closest('.emoji-btn, em-emoji-picker').length) {
                    picker.style.display = 'none';
                }
            })

            // style it
            picker.style.position = 'absolute';
            picker.style.display = 'none';
            picker.style.zIndex = '9999';

            // emoji codes end
                        
            var initialsession_id = localStorage.getItem("session_id");
            var initialusername = localStorage.getItem("username");
            var initialis_block = localStorage.getItem("is_block");


            function valSetFunction(username,session_id,is_block)
            {
                $('.header-user').text(username);
                $('.header-session-id').val(session_id);
                $('.clear-message').attr('data-session-id', session_id);
                $('.delete-chat-box').attr('data-session-id', session_id);
                $('.block-chat').attr({
                    'data-session-id': session_id,
                    'data-type': is_block
                });
                if(initialis_block == 'block')
                {
                    $(".block-text").text('Block');
                    $('.chat-footer-wrap-block').addClass('d-none');
                } else if(initialis_block == 'un_block')
                {
                    $(".block-text").text('Unblock');
                    $('.chat-footer-wrap').addClass('d-none');
                }
            }

            function localStorageSet(session_id, name, is_block)
            {
                localStorage.setItem("session_id", session_id);
                localStorage.setItem("username", name);
                localStorage.setItem("is_block", is_block);
            }

            valSetFunction(initialusername, initialsession_id, initialis_block);
            loadMessage(initialsession_id);
            // setInterval(function () {
            //     loadMessage(initialsession_id);
            // }, 3000);
            // alert(initialsession_id);

            $('.user-list-ajax').select2({
                ajax: {
                    url: "{{ route('user.ajax.list') }}",
                    dataType: 'json',
                    processResults: function (data) {
                        return {
                            results: $.map(data.users, function (item) {
                                return {
                                    id: item.id,
                                    text: item.name
                                };
                            })
                        };
                    }
                }
            });

            $('#group-chat-users').select2({
                ajax: {
                    url: "{{ route('user.ajax.list') }}",
                    dataType: 'json',
                    processResults: function (data) {
                        return {
                            results: $.map(data.users, function (item) {
                                return {
                                    id: item.id,
                                    text: item.name
                                };
                            })
                        };
                    }
                }
            });

            function sessionCreate(chatType = 1, users = [], groupName='')
            {
                $.ajax({
                    url: "{{ route('session.store') }}",
                    type: "POST",
                    dataType: 'json',
                    data: {
                        _token: "{{ csrf_token() }}",
                        users: users,
                        chatType: chatType,
                        groupName: groupName
                    },
                    success: function (data) {
                        let names = [];

                        $.each(data.users, function (index, item) {
                            names.push(item.name);
                        });

                        valSetFunction(names.join(', '), data.session_id, data.isBlock);
                        loadMessage(data.session_id);
                        localStorageSet(data.session_id, names.join(', '), data.isBlock);

                        if (chatType ==2)
                        {
                            window.location.reload();
                        }

                    }
                });
            }

            function renderReactions(reacts) {
                if (!reacts) return '';

                // ✅ Convert string to array
                if (typeof reacts === 'string') {
                    reacts = reacts.split(',');
                }

                let counts = {};

                reacts.forEach(r => {
                    counts[r] = (counts[r] || 0) + 1;
                });

                return Object.keys(counts).map(emoji => {
                    return `<span>${emoji} ${counts[emoji]}</span>`;
                }).join('');
            }


            function loadMessage(sessionId)
            {
                let authId = "{{ auth()->id() }}"; // pass from blade

                $.ajax({
                    url: "{{ route('load.message') }}",
                    type: "GET",
                    data: {
                        session_id: sessionId,
                    },
                    success: function (data) {

                        let appendData = `<div class="messages">`;

                        $.each(data.messages, function (key, value) {

                            // LEFT SIDE (Other User)
                            if (value.user_id != authId)
                            {
                                appendData += `
                                   <div class="chats" data-message-id="${value.id}">
                                        <div class="chat-avatar">
                                            <img src="assets/img/profiles/avatar-29.jpg" class="rounded-circle" alt="image">
                                        </div>
                                        <div class="chat-content">
                                            <div class="chat-info">
                                                <div class="message-content">
                                                    ${value.message}
                                                    <div class="emoj-group">
                                                        <ul>
                                                            <li class="emoj-action emoji-btn" data-message-id="${value.id}"><a href="javascript:void(0);"><i class="ti ti-mood-smile"></i></a>
                                                            </li>
                                                            <li><a href="#"><i class="ti ti-arrow-forward-up"></i></a></li>
                                                        </ul>
                                                    </div>
                                                    <div class="message-reactions">
                                                        ${renderReactions(value.reacts)}
                                                    </div>
                                                </div>
                                                <div class="chat-actions">
                                                    <a class="#" href="#" data-bs-toggle="dropdown">
                                                        <i class="ti ti-dots-vertical"></i>
                                                    </a>
                                                    <ul class="dropdown-menu dropdown-menu-end p-3">
                                                        <li><a class="dropdown-item" href="#"><i class="ti ti-heart me-2"></i>Reply</a></li>
                                                        <li><a class="dropdown-item" href="#"><i class="ti ti-pinned me-2"></i>Forward</a></li>
                                                        <li><a class="dropdown-item" href="#"><i class="ti ti-file-export me-2"></i>Copy</a></li>
                                                        <li><a class="dropdown-item" href="#"><i class="ti ti-heart me-2"></i>Mark as Favourite</a></li>
                                                        <li><a class="dropdown-item" href="#"><i class="ti ti-trash me-2"></i>Delete</a></li>
                                                        <li><a class="dropdown-item" href="#"><i class="ti ti-check me-2"></i>Mark as Unread</a></li>
                                                        <li><a class="dropdown-item" href="#"><i class="ti ti-box-align-right me-2"></i>Archeive Chat</a></li>
                                                        <li><a class="dropdown-item" href="#"><i class="ti ti-pinned me-2"></i>Pin Chat</a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="chat-profile-name">
                                                <h6>${value.username}<i class="ti ti-circle-filled fs-7 mx-2"></i><span class="chat-time">08:00 AM</span></h6>
                                            </div>
                                        </div>
                                    </div>`;
                                                            }

                                                            // RIGHT SIDE (My Message)
                                                            else
                                                            {
                                                                appendData += `
                                                                <div class="chats chats-right" data-message-id="${value.id}">
                                        <div class="chat-content">
                                            <div class="chat-info">
                                                <div class="chat-actions">
                                                    <a class="#" href="#" data-bs-toggle="dropdown">
                                                        <i class="ti ti-dots-vertical"></i>
                                                    </a>
                                                    <ul class="dropdown-menu dropdown-menu-end p-3">
                                                        <li><a class="dropdown-item" href="#"><i class="ti ti-heart me-2"></i>Reply</a></li>
                                                        <li><a class="dropdown-item" href="#"><i class="ti ti-pinned me-2"></i>Forward</a></li>
                                                        <li><a class="dropdown-item" href="#"><i class="ti ti-file-export me-2"></i>Copy</a></li>
                                                        <li><a class="dropdown-item" href="#"><i class="ti ti-heart me-2"></i>Mark as Favourite</a></li>
                                                        <li><a class="dropdown-item" href="#"><i class="ti ti-trash me-2"></i>Delete</a></li>
                                                        <li><a class="dropdown-item" href="#"><i class="ti ti-check me-2"></i>Mark as Unread</a></li>
                                                        <li><a class="dropdown-item" href="#"><i class="ti ti-box-align-right me-2"></i>Archeive Chat</a></li>
                                                        <li><a class="dropdown-item" href="#"><i class="ti ti-pinned me-2"></i>Pin Chat</a></li>
                                                    </ul>
                                                </div>
                                                <div class="message-content">
                                                    ${value.message}
                                                    <div class="emoj-group">
                                                        <ul>
                                                            <li class="emoj-action emoji-btn" data-message-id="${value.id}"><a href="javascript:void(0);"><i class="ti ti-mood-smile"></i></a>
                                                            </li>
                                                            <li><a href="#"><i class="ti ti-arrow-forward-up"></i></a></li>
                                                        </ul>
                                                    </div>
                                                    <div class="message-reactions-right">
                                                        ${renderReactions(value.reacts)}
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="chat-profile-name text-end">
                                                <h6>You<i class="ti ti-circle-filled fs-7 mx-2"></i><span class="chat-time">08:00 AM</span><span class="msg-read success"><i class="ti ti-checks"></i></span></h6>
                                            </div>
                                        </div>
                                        <div class="chat-avatar">
                                            <img src="assets/img/profiles/avatar-14.jpg" class="rounded-circle dreams_chat" alt="image">
                                        </div>
                                    </div>`;
                            }

                        });

                        appendData += `</div>`;

                        $('.chat-body-main').empty().append(appendData);
                    }
                });
            }

            $('.user-list-ajax').on('select2:select', function (e) {

                let selectedUserId = e.params.data.id;

                sessionCreate(1, [selectedUserId]); // pass as array
                
            });

            function messageSend(message, session_id, message_type)
            {
                $.ajax({
                    url: "{{ route('message.store') }}",
                    type: "POST",
                    dataType: 'json',
                    data: {
                        _token: "{{ csrf_token() }}",
                        session_id: session_id,
                        message: message,
                        message_type: message_type
                    },
                    success: function (data) {
                        // window.location.reload();
                        loadMessage(data.sessionId);
                        $('.message-text').val('');
                    }
                });
            }
            $('.message-send-btn').click(function(){
                var session_id = $('.header-session-id').val();
                var message = $('.message-text').val();
                var message_type = 'text';
                if (message && session_id)
                {
                    messageSend(message, session_id, message_type);
                }
            });
            $('#create_group_btn').click(function(){
                var user_ids = $("select[name='group_chat_users[]']").val();
                var group_name = $("input[name='group_name']").val();
                sessionCreate(2, user_ids, group_name); // pass as array
            });

            $('.chat-user-list').click(function(){
                var session_id = $(this).data('session-id');
                var is_block = $(this).data('is-block');
                var userName = JSON.parse($(this).attr('data-users-name'));
                var nameFinal = (userName.join(', '));
                valSetFunction(nameFinal, session_id, is_block);
                loadMessage(session_id);
                localStorageSet(session_id, nameFinal, is_block);
            });

            $('.edit-group-name').click(function(){
                var session_id = $(this).data('session-id');
                var chat_name = $('.chat_name-' + session_id).text();
                $('.chat_name-' + session_id).replaceWith(`<input type="text" value="${chat_name}" data-session-id="${session_id}" class="change_chat_name" />`);
            });


            $(document).on('click', '.archive-btn', function () {
                $('.archeived-user-list').toggleClass('d-none');
            });

            function archiveStore(sessionId,type)
            {
                $.ajax({
                    url: "{{ route('archive.store') }}",
                    type: "POST",
                    dataType: 'json',
                    data: {
                        _token: "{{ csrf_token() }}",
                        session_id: sessionId,
                        type: type,
                    },
                    success: function (data) {
                        window.location.reload();
                    }
                });
            }
            $(document).on('click', '.unarchiveset-list', function () {
                archiveStore($(this).data('session-id'),'unarchive')
            });

            $(document).on('click', '.archiveset-list', function () {
                archiveStore($(this).data('session-id'),'archive')
            });

            function pinStore(sessionId,type)
            {
                $.ajax({
                    url: "{{ route('pin.store') }}",
                    type: "POST",
                    dataType: 'json',
                    data: {
                        _token: "{{ csrf_token() }}",
                        session_id: sessionId,
                        type: type,
                    },
                    success: function (data) {
                        window.location.reload();
                    }
                });
            }
            $(document).on('click', '.unpinset-list', function () {
                pinStore($(this).data('session-id'),'unpin')
            });

            $(document).on('click', '.pinset-list', function () {
                pinStore($(this).data('session-id'),'pin')
            });

            function favStore(sessionId,type)
            {
                $.ajax({
                    url: "{{ route('fav.store') }}",
                    type: "POST",
                    dataType: 'json',
                    data: {
                        _token: "{{ csrf_token() }}",
                        session_id: sessionId,
                        type: type,
                    },
                    success: function (data) {
                        window.location.reload();
                    }
                });
            }
            $(document).on('click', '.mark_fav_set', function () {
                favStore($(this).data('session-id'),$(this).data('type'))
            });
            
            function deleteChat(sessionId, type)
            {
                $.ajax({
                    url: "{{ route('delete.chat') }}",
                    type: "POST",
                    dataType: 'json',
                    data: {
                        _token: "{{ csrf_token() }}",
                        session_id: sessionId,
                        type:type
                    },
                    success: function (data) {
                        window.location.reload();
                    }
                });
            }
            function blockStore(sessionId,type)
            {
                $.ajax({
                    url: "{{ route('block.store') }}",
                    type: "POST",
                    dataType: 'json',
                    data: {
                        _token: "{{ csrf_token() }}",
                        session_id: sessionId,
                        type: type,
                    },
                    success: function (data) {
                        localStorage.setItem("is_block", data.res);
                        window.location.reload();
                    }
                });
            }
            function reactStore(messageId,emoji)
            {
                $.ajax({
                    url: "{{ route('react.store') }}",
                    type: "POST",
                    dataType: 'json',
                    data: {
                        _token: "{{ csrf_token() }}",
                        messageId: messageId,
                        emoji: emoji,
                    },
                    success: function (data) {
                        window.location.reload();
                    }
                });
            }

            function editChatName(sessionId, chatName)
            {
                $.ajax({
                    url: "{{ route('edit.chat.name') }}",
                    type: "POST",
                    dataType: 'json',
                    data: {
                        _token: "{{ csrf_token() }}",
                        sessionId: sessionId,
                        chatName: chatName,
                    },
                    success: function (data) {
                        // window.location.reload();
                    }
                });
            }

            $(document).on('click', '.delete-chat', function () {
                deleteChat($(this).data('session-id'),'delete-chat');
            });
            $(document).on('click', '.delete-chat-box', function () {
                deleteChat($(this).data('session-id'),'delete-chat');
            });
            $(document).on('click', '.clear-message', function () {
                deleteChat($(this).data('session-id'),'clear-message');
            });
            $(document).on('click', '.block-chat', function () {
                blockStore($(this).data('session-id'),$(this).data('type'));
            });

            $(document).on('keyup', '.change_chat_name', function () {
                var chatName = $(this).val();
                editChatName($(this).data('session-id'), chatName);
            });

            // $(document).not('#dialog').on('click', 'body', function () {
                // $('body').not('#dialog').on('click', {
                //     alert('clicked');
                // });
                // if($("input").hasClass("change_chat_name"))
                // {
                //     window.location.reload();
                // } else {
                //     console.log('test123');
                // }
            //     alert('test');
            // });

            // $("body:not(.edit-group-name.change_chat_name)").click(function() {
            //     if($("input").hasClass("change_chat_name"))
            //     {
            //         window.location.reload();
            //     }
            // });

            $(document).on("click", function (e) {
                // if clicked element is NOT inside these classes
                if (!$(e.target).closest(".edit-group-name, .change_chat_name").length) {

                    if ($("input.change_chat_name").length) {
                        window.location.reload();
                    }

                }
            });
            
            
        });
    </script>
</body>

</html>