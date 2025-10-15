<?php

namespace App\Http\Controllers\Server;

use phpseclib3\Net\SSH2;
use App\Http\Controllers\Controller;
use App\Models\Server\ServerCommand;
use App\Models\Server\ServerIp;
use App\Models\Server\ServerLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\Server\ServerUpdateLog;

class ServerController extends Controller
{
    public function serverUpdate()
    {
        return view('Server.server');
    }

    public function serverBashSave(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'command' => 'required|string',
        ]);

        $serverCommand = ServerCommand::create([
            'name' => $validated['name'],
            'command' => $validated['command'],
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('server-next')->with('success', 'Bash Kodu başarıyla kaydedildi!');
    }

    public function serverNext(Request $request)
    {

        $command = ServerCommand::latest()->first();

        return view('Server.server-next', compact('command'));
    }

    public function serverExecute()
    {
        $serverCommand = ServerCommand::latest()->first();
        $command = $serverCommand->command;
        $commandName = $serverCommand->name;


        if (empty($command)) {

            return view('server-update')->with('error', 'Komut boş! Lütfen geçerli bir komut ekleyin.');
        }

        $serverIps = ServerIp::all();
        $successMessages = [];
        $errorMessages = [];



        foreach ($serverIps as $serverIp) {


            try {
                $ssh = new SSH2($serverIp->ip_address);


                $sshPassword = env('SSH_PASSWORD');

                if (!$ssh->login('root', $sshPassword)) {
                    $errorMessages[] = 'Sunucuya bağlanılamadı: ' . $serverIp->name;
                    Log::error("Sunucuya bağlanırken hata: " . $serverIp->name);
                    ServerLog::create([
                        'server_ip' => $serverIp->name,
                        'message' => "Sunucuya bağlanılamadı: " . $serverIp->name
                    ]);
                    continue;
                }

                $connectedServers[] = 'Sunucuya bağlanıldı: ' . $serverIp->name;
                Log::info("Sunucuya bağlanıldı: " . $serverIp->name);
                ServerLog::create([
                    'server_ip' => $serverIp->name,
                    'message' => "Sunucuya bağlanıldı: " . $serverIp->ip_address
                ]);

                $bashFilePath = $commandName;
                $bashScript = str_replace("\r\n", "\n", $command);

                $ssh->exec("cat <<'EOF' > $bashFilePath\n$bashScript\nEOF");

                $ssh->exec("chmod +x $bashFilePath");


                $successMessages[] = 'Bash dosyası başarıyla kaydedildi ve sunucuya eklendi: ' . $serverIp->name;
                Log::info("Başarıyla kaydedildi: " . $serverIp->name);
                ServerLog::create([
                    'server_ip' => $serverIp->name,
                    'message' => "Bash dosyası başarıyla kaydedildi ve sunucuya eklendi: " . $serverIp->name . '-' . $serverIp->ip_address
                ]);

                $ssh->disconnect();
            } catch (\Exception $e) {
                $errorMessages[] = 'Sunucuya bağlanırken bir hata oluştu: ' . $serverIp->name . ' - ' . $e->getMessage();
                Log::error("Hata oluştu: " . $e->getMessage());
                ServerLog::create([
                    'server_ip' => $serverIp->name,
                    'message' => "Hata oluştu: " . $e->getMessage()
                ]);
            }
        }


        return redirect()->route('server-next')->with([
            'successMessages' => $successMessages,
            'errorMessages' => $errorMessages,
            'command' => $serverCommand
        ]);
    }

    public function fetchServerLogs()
    {
        $logs = ServerLog::orderBy('created_at', 'asc')->get();
        return response()->json($logs);
    }

    public function updateServer(Request $request)
    {
        $searchTerm = $request->input('search', '');

        if ($searchTerm) {
            $serverIps = ServerIp::where('ip_address', 'like', '%' . $searchTerm . '%')
                ->orWhere('name', 'like', '%' . $searchTerm . '%')
                ->orderBy('ip_address', 'asc')
                ->get();
        } else {
            $serverIps = ServerIp::orderBy('ip_address', 'asc')->get();
        }

        if ($request->ajax()) {
            return response()->json(view('Server.update-server', compact('serverIps', 'searchTerm'))->render());
        }

        return view('Server.update-server', compact('serverIps', 'searchTerm'));
    }



    public function showUpdateForm($id)
    {
        $serverIp = ServerIp::findOrFail($id);
        $latestCommand = ServerCommand::latest()->first();

        if (!$latestCommand) {
            return redirect()->back()->with('errorMessages', ['No server commands found.']);
        }

        $sshPassword = env('SSH_PASSWORD');

        try {
            $ssh = new SSH2($serverIp->ip_address);
            if (!$ssh->login('root', $sshPassword)) {
                return redirect()->route('server-ip-update', ['id' => $serverIp->id])
                    ->with('errorMessages', ['SSH giriş başarısız.']);
            }

            $commandOutput = $ssh->exec('./' . $latestCommand->name);

            $lines = explode("\n", $commandOutput);

            foreach ($lines as $line) {
                ServerUpdateLog::create([
                    'server_ip' => $serverIp->ip_address,
                    'message' => $line,
                    'created_at' => now()
                ]);
            }

            
            return redirect()->route('server-ip-update', ['id' => $serverIp->id])
                ->with('successMessages', ['Tüm siteler için işlemler tamamlandı.'])
                ->with('commandOutput', $commandOutput);
        } catch (\Exception $e) {
            
            Log::error('SSH bağlantı hatası: ' . $e->getMessage());

            return redirect()->route('server-ip-update', ['id' => $serverIp->id])
                ->with('errorMessages', ['SSH bağlantısı sırasında bir hata oluştu.']);
        }
    }


    public function getLogsUpdate()
    {
        $logs = ServerUpdateLog::latest()->take(10)->get();

        return response()->json([
            'logs' => $logs
        ]);
    }
}
