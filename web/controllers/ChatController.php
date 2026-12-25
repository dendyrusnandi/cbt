<?php

class ChatController
{
    public function ambil(Request $request)
    {
        $email = session()->get('email');
        $chats = Userchat::where('key', $request->kode)->get();

        foreach ($chats as $chat) {
            if ($chat->guru) {
                $isYou = ($chat->guru->email == $email) ? ' <span class="badge badge-primary">You</span>' : '';
                $time = $chat->created_at ? $chat->created_at->diffForHumans() : '';
                echo '
                    <div class="media">
                        <div class="avatar avatar-sm avatar-indicators avatar-online mr-0">
                            <img alt="avatar" src="' . asset('assets/user-profile/' . $chat->guru->avatar) . '" class="rounded-circle" />
                        </div>
                        <div class="media-body">
                            <h5 class="media-heading"><span class="media-title"> ' . e($chat->guru->nama_guru) . $isYou . ' <small>' . e($time) . '</small></h5>
                            <p class="media-text" style="white-space: pre-line; margin-top: -30px;">
                                ' . e($chat->chat) . '
                            </p>
                        </div>
                    </div>
                    <hr style="margin-top: -10px;">
                ';
            } elseif ($chat->siswa) {
                $isYou = ($chat->siswa->email == $email) ? ' <span class="badge badge-primary">You</span>' : '';
                $time = $chat->created_at ? $chat->created_at->diffForHumans() : '';
                echo '
                    <div class="media">
                        <div class="avatar avatar-sm avatar-indicators avatar-online mr-0">
                            <img alt="avatar" src="' . asset('assets/user-profile/' . $chat->siswa->avatar) . '" class="rounded-circle" />
                        </div>
                        <div class="media-body">
                            <h5 class="media-heading"><span class="media-title"> ' . e($chat->siswa->nama_siswa) . $isYou . ' <small>' . e($time) . '</small></h5>
                            <p class="media-text" style="white-space: pre-line; margin-top: -30px;">
                                ' . e($chat->chat) . '
                            </p>
                        </div>
                    </div>
                    <hr style="margin-top: -10px;">
                ';
            }
        }
    }

    public function simpan(Request $request)
    {
        $email = session()->get('email');
        Userchat::create([
            'key' => $request->kode,
            'email' => $email,
            'chat' => $request->chat,
        ]);
    }
}
