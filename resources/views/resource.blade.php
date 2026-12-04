<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $title ?? 'DriftLens'}}</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-abyss-canvas text-abyss-text antialiased">
    <h1>Resources of all machines</h1>
    <table>
    <thead>
    <tr>
    <th>ID</th>
    <th>Name</th>
    <th>Status</th>
    <th>OS</th>
    <th>Provider</th>
    <th>Region</th>
    <th>CPU cores</th>
    <th>RAM</th>
    <th>Storage</th>
    </tr>
    </thead>
<tbody>
@foreach ($resources as $resource)
<tr>
    <td>{{$resource->id}}</td>
    <td>{{$resource->name}}</td>
    <td>{{$resource->status}}</td>
    <td>{{$resource->os}}</td>
    <td>{{$resource->provider}}</td>
    <td>{{$resource->region}}</td>
    <td>{{$resource->cpu_cores}}</td>
    <td>{{$resource->memory_mb}}MB</td>
    <td>{{$resource->storage_gb}}GB</td>
</tr>
    @endforeach
    </tbody>
    </table>
    </body>
    </html>
