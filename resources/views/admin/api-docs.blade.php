
@extends('layouts.admin')

@section('title', 'Flutter API Explorer')
@section('header', 'RESTful JSON API & Flutter Integration')

@section('content')

GET /api/courts/1/nearby-medical?radius=5&type=all

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Left Column: Endpoint Directory -->
        <div class="lg:col-span-5 space-y-4">
            <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 p-5 shadow-sm">
                <h2 class="text-sm font-bold uppercase tracking-wider text-slate-400 mb-1">Base API URL</h2>
                <code class="block text-sm font-mono font-bold text-emerald-600 dark:text-emerald-400 bg-slate-100 dark:bg-slate-800 px-3 py-2 rounded-lg">
                    {{ url('/api') }}
                </code>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-2">
                    Click any GET endpoint below to send a live request and inspect the formatted JSON response returned to the Flutter mobile client.
                </p>
            </div>

            <!-- Interactive GET Endpoints -->
            <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 divide-y divide-slate-200 dark:divide-slate-800 shadow-sm overflow-hidden">
                @php
                    $getEndpoints = [
                        ['path' => '/api/sessions', 'desc' => 'All open/full matches, live slot counts & participant rosters'],
                        ['path' => '/api/sessions?sport_type=Badminton', 'desc' => 'Filter sessions by sport (Futsal, Badminton, Volleyball)'],
                        ['path' => '/api/sessions?state=Selangor', 'desc' => 'Filter sessions by state (Kuala Lumpur or Selangor)'],
                        ['path' => '/api/courts', 'desc' => 'All available partner courts in KL & Selangor'],
                        ['path' => '/api/coaches', 'desc' => 'Verified & registered coaches directory'],
                        ['path' => '/api/health', 'desc' => 'API status & supported sport categories'],
                    ];
                @endphp

                @foreach ($getEndpoints as $ep)
                    <div class="p-4 flex items-center justify-between gap-3 hover:bg-slate-50 dark:hover:bg-slate-800/40 transition">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 text-[11px] font-mono font-bold rounded bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300">
                                    GET
                                </span>
                                <code class="text-xs font-mono font-semibold text-slate-800 dark:text-slate-200 truncate">
                                    {{ $ep['path'] }}
                                </code>
                            </div>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">{{ $ep['desc'] }}</p>
                        </div>

                        <button type="button" onclick="fetchEndpoint('{{ $ep['path'] }}')"
                                class="shrink-0 px-3 py-1.5 bg-slate-900 dark:bg-emerald-600 hover:bg-slate-700 dark:hover:bg-emerald-500 text-white text-xs font-semibold rounded-lg transition">
                            Test
                        </button>
                    </div>
                @endforeach

                <!-- POST Endpoints Reference -->
                <div class="p-4 bg-slate-50/70 dark:bg-slate-800/30 space-y-2.5">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Mobile Write Endpoints (POST)</p>
                    <div>
                        <span class="px-2 py-0.5 text-[11px] font-mono font-bold rounded bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300">POST</span>
                        <code class="text-xs font-mono font-semibold text-slate-700 dark:text-slate-300 ml-1">/api/login</code>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Authenticates Player or Coach credentials and returns role profile.</p>
                    </div>
                    <div>
                        <span class="px-2 py-0.5 text-[11px] font-mono font-bold rounded bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300">POST</span>
                        <code class="text-xs font-mono font-semibold text-slate-700 dark:text-slate-300 ml-1">/api/sessions/{id}/book</code>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Locks a slot in MySQL and returns a unique <code class="text-emerald-600">SC-XXXXXX</code> booking ref.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Live Pretty-Printed JSON Viewer & Flutter Dart Code -->
        <div class="lg:col-span-7 space-y-6">
            <!-- Live JSON Response Box -->
            <div class="bg-slate-900 rounded-xl border border-slate-800 shadow-md overflow-hidden">
                <div class="px-5 py-3 bg-slate-950 border-b border-slate-800 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span id="status-badge" class="px-2 py-0.5 text-xs font-mono font-bold rounded bg-emerald-500/20 text-emerald-400">
                            200 OK
                        </span>
                        <code id="active-endpoint" class="text-xs font-mono text-slate-300">/api/sessions</code>
                    </div>
                    <button type="button" onclick="copyJson()" class="text-xs text-slate-400 hover:text-white font-medium">
                        Copy JSON
                    </button>
                </div>

                <pre id="json-output" class="p-5 text-xs font-mono text-emerald-300 overflow-x-auto max-h-[420px] leading-relaxed">Loading live JSON response...</pre>
            </div>

            <!-- Flutter Dart Integration Snippet -->
            <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 p-5 shadow-sm">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-sm font-bold text-slate-800 dark:text-white">Flutter Client Consumption Example (Dart)</h3>
                    <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded-full bg-sky-100 text-sky-800 dark:bg-sky-900/40 dark:text-sky-300">
                        package:http
                    </span>
                </div>
                <pre class="bg-slate-950 text-sky-300 p-4 rounded-lg text-xs font-mono overflow-x-auto leading-relaxed">final response = await http.get(
  Uri.parse('{{ url('/api/sessions') }}'),
  headers: {'Accept': 'application/json'},
);

if (response.statusCode == 200) {
  final decoded = jsonDecode(response.body);
  final List sessions = decoded['data']; // Maps directly to Flutter ListView
}</pre>
            </div>
        </div>
    </div>

    <script>
        async function fetchEndpoint(path) {
            const outputEl = document.getElementById('json-output');
            const endpointEl = document.getElementById('active-endpoint');
            const statusEl = document.getElementById('status-badge');

            endpointEl.textContent = path;
            outputEl.textContent = 'Fetching ' + path + '...';

            try {
                const res = await fetch(path, {
                    headers: { 'Accept': 'application/json' }
                });
                const data = await res.json();

                statusEl.textContent = res.status + ' ' + (res.ok ? 'OK' : 'ERROR');
                statusEl.className = res.ok
                    ? 'px-2 py-0.5 text-xs font-mono font-bold rounded bg-emerald-500/20 text-emerald-400'
                    : 'px-2 py-0.5 text-xs font-mono font-bold rounded bg-rose-500/20 text-rose-400';

                outputEl.textContent = JSON.stringify(data, null, 2);
            } catch (err) {
                statusEl.textContent = 'NETWORK ERROR';
                outputEl.textContent = err.message;
            }
        }

        function copyJson() {
            navigator.clipboard.writeText(document.getElementById('json-output').textContent);
        }

        document.addEventListener('DOMContentLoaded', () => fetchEndpoint('/api/sessions'));
    </script>
@endsection