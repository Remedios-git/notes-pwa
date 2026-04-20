<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background-color: #7b7e87; 
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding-top: 30px;
        }

        .glass {
            width: 100%;
            max-width: 420px;
            margin: 16px;
            padding: 20px;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.18);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.25);
            box-shadow: 0 8px 32px rgba(0,0,0,.2);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
            color: #141313;
        }

        .header h6 {
            margin: 0;
            font-weight: 600;
        }

        .logout-btn {
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: #141313;
            padding: 8px 12px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }

        .logout-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            border-color: rgba(255, 255, 255, 0.5);
        }

        .logout-btn i {
            font-size: 1.1rem;
        }

        .note-card {
            background: rgba(255,255,255,0.2);
            border-radius: 14px;
            padding: 14px;
            margin-bottom: 12px;
            color: #070707;
        }

        .note-title {
            font-size: 0.95rem;
            font-weight: 600;
        }

        .note-content {
            font-size: 0.8rem;
            opacity: 0.85;
        }

        .empty-message {
            color: #fff;
            text-align: center;
            opacity: 0.8;
            margin-top: 20px;
        }

        .add-note-card {
            background: rgba(255,255,255,0.25);
            border-radius: 14px;
            padding: 14px;
            margin-bottom: 12px;
            color: #fff;
        }

        .add-note-card input,
        .add-note-card textarea {
            background: rgba(255,255,255,0.15);
            border: none;
            color: #fff;
        }

        .add-note-card input::placeholder,
        .add-note-card textarea::placeholder {
            color: rgba(255,255,255,0.7);
        }

        .add-note-card input:focus,
        .add-note-card textarea:focus {
            background: rgba(255,255,255,0.25);
            color: #fff;
            box-shadow: none;
        }
    </style>
</head>
<body>

<div class="glass">

    <!-- Header -->
    <div class="header">
        <h6>
            @php $user = auth()->user(); @endphp 
            @if($user->role == 1) 
                Hello, {{ $user->name }}, these are all the notes and their authors 
            @else 
                Hello, {{ $user->name }} 
            @endif 
        </h6>

        <form method="POST" action="{{ route('logout') }}" class="m-0">
            @csrf
            <button type="submit" class="btn logout-btn">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
            </button>
        </form>
    </div>

    <!-- Add Note -->
    <div class="add-note-card">
        <form method="POST" action="/notes">
            @csrf
            <div class="mb-2">
                <input type="text" name="title" class="form-control" placeholder="Title" required>
            </div>
            <div class="mb-2">
                <textarea name="content" class="form-control" rows="3" placeholder="Content" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary w-100">Add Note</button>
        </form>
    </div>

    <!-- Notes -->
    @if(isset($notes) && count($notes) > 0)
        @foreach($notes as $note)
            <div class="note-card">
                <div class="note-title">{{ $note->title }}</div>
                <div class="note-content">{{ $note->content }}</div>

                <!-- Show author ONLY for admin -->
                @if(auth()->user()->role == 1) 
                    <small class="text-dark"> 
                        <strong>Author:</strong> {{ $note->user->name }} 
                    </small> 
                @endif

                <form method="POST" action="/notes/{{ $note->id }}" class="mt-2">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger w-100">
                        <i class="bi bi-trash"></i> Delete
                    </button>
                </form>
            </div>
        @endforeach
    @else
        <div class="empty-message">No notes yet. Add one above!</div>
    @endif

</div>

</body>
</html>